<?php
require_once '_base.php';

$appName      = getEnvKey('APP_NAME_SHORT');
$customerName = getEnvKey('CUSTOMER_SHORT');

$modulesDir  = WWW_PATH . '/html/modules';
$packsDir    = WWW_PATH . '/_modules';
$modulePushedList = [];
$modulesChanged = [];

// Проверка незапушенных коммитов
$changedFiles = [];
runCommandSilent('git diff --name-only origin/main..HEAD', $changedFiles);

if (empty($changedFiles)) {
    // Проверяем локальные изменения
    $status = [];
    runCommandSilent('git status --porcelain', $status);

    if (empty($status)) {
        l('Working directory clean. Nothing to commit.', 'info');
        exit;
    }

    // Проверяем staged файлы (готовые к коммиту)
    $staged = [];
    runCommandSilent('git diff --name-only --cached', $staged);

    // Просим комментарий
    echo "Enter commit message: ";
    $message = trim(fgets(STDIN));

    if ($message === '') {
        l('Commit message is required. Aborted.', 'danger');
        exit;
    }

    if (empty($staged)) {
        // Надо выполнить add
        $addOutput = [];
        if (!runCommandSilent("cd ".WWW_PATH."/html && git add .", $addOutput)) {
            l('Failed to run git add', 'danger', $addOutput);
            exit;
        }
    }

    // Коммитим
    $commitOutput = [];
    if (!runCommandSilent("git commit -m " . escapeshellarg($message), $commitOutput)) {
        l('Failed to commit changes', 'danger', $commitOutput);
        exit;
    }

    // Обновляем список изменённых файлов после коммита
    runCommandSilent('git diff --name-only origin/main..HEAD', $changedFiles);
}

foreach ($changedFiles as $file) {
    $file = trim($file);
    if (str_starts_with($file, 'modules/')) {
        $parts = explode('/', $file);
        $group  = $parts[1];
        $module = $parts[2];

        $relativeFile = implode('/', array_slice($parts, 3));
        $modulesChanged[$group][$module][] = $relativeFile;
    }
}

if (empty($modulesChanged)) {
    l('No module changes detected', 'info');
    exit;
}

// Обработка изменений и пуш модулей
foreach ($modulesChanged as $group => $modules) {
    foreach ($modules as $module => $files) {
        $modulePath     = "$modulesDir/$group/$module";
        $packModulePath = "$packsDir/$group/$module";

        $moduleComposer     = json_decode(file_get_contents("$modulePath/composer.json"), true);
        $packComposer       = json_decode(file_get_contents("$packModulePath/composer.json"), true);

        $moduleVersion = $moduleComposer['version'] ?? null;
        $packVersion   = $packComposer['version'] ?? null;

        foreach ($files as $relativeFile) {
            if (!$relativeFile) continue;

            $src = "$modulePath/$relativeFile";
            $dst = "$packModulePath/$relativeFile";
            $dstDir = dirname($dst);

            if (!is_dir($dstDir)) mkdir($dstDir, 0777, true);
            copy($src, $dst);
        }

        $lastCommitMessage = [];
        $lastCommitHash    = [];
        runCommandSilent('git log -1 --pretty=%B', $lastCommitMessage);
        runCommandSilent('git rev-parse --short HEAD', $lastCommitHash);

        $msg = escapeshellarg("[$customerName/$appName {$lastCommitHash[0]}] {$lastCommitMessage[0]}");

        $addOutput = [];
        if (!runCommandSilent("cd $packModulePath && git add .", $addOutput)) {
            l("Failed git add for module $group/$module", 'danger', $addOutput);
            continue;
        }

        $output = [];
        $returnVar = 1;
        runCommandSilent("cd $packModulePath && git commit -m $msg", $output, $returnVar);

        if ($returnVar === 0) {
            $pushOutput = [];
            if (!runCommandSilent("cd $packModulePath && git push docker main", $pushOutput)) {
                l("Failed to push module $group/$module", 'danger', $pushOutput);
                continue;
            }
        } else {
            l("No changes to commit for module $group/$module", 'danger', $output);
            continue;
        }

        // Проверка версии и добавление тега
        if ($moduleVersion && $moduleVersion !== $packVersion) {
            $tagAddOutput = [];
            if (runCommandSilent("cd $packModulePath && git tag $moduleVersion", $tagAddOutput)) {
                $tagPushOutput = [];
                if (!runCommandSilent("cd $packModulePath && git push docker tag $moduleVersion", $tagPushOutput)) {
                    l("Failed pushing tag $moduleVersion for module $group/$module", 'danger', $tagPushOutput);
                }
            } else {
                l("Failed creating tag $moduleVersion for module $group/$module", 'danger', $tagAddOutput);
            }
        }

        $modulePushedList[] = "$group/$module";
    }
}

// Пуш основного проекта
$pushOutput = [];
if (!runCommandSilent('git push', $pushOutput)) {
    l("Failed to push main project", 'danger', $pushOutput);
}

l('Git modules pushed', 'success');
l('Module list:', 'info', $modulePushedList);

