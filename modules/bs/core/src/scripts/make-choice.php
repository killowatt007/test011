<?php

$commands = [
    'modules-update',
    'build-tsconfig',
    'generate-module-components',
    'git-modules-push'
];

// Выводим список
foreach ($commands as $index => $command) {
    $num = $index + 1;
    echo "\033[34m[$num] $command\033[0m\n";
}

// Чтение ввода пользователя
echo "Enter numbers (separated by space): ";
$handle = fopen("php://stdin","r");
$input = fgets($handle);
$input = trim($input);

// Разделяем ввод по пробелам
$choices = preg_split('/\s+/', $input);

$selectedCommands = [];
foreach ($choices as $choice) {
    if (!is_numeric($choice) || $choice < 1 || $choice > count($commands)) {
        echo "\033[91mInvalid choice: $choice\033[0m\n";
        exit;
    }
    $selectedCommands[] = $commands[$choice - 1];
}

// Выполняем выбранные команды
echo "\n";
foreach ($selectedCommands as $cmd) {
    echo "\033[93mExecuting: $cmd\033[0m\n";
    passthru("make $cmd");
    echo "\n";
}
