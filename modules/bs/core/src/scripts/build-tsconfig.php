<?php
require_once '_base.php';

$modulesDir = ROOT_PATH . '/modules';
$tsconfigFile = ROOT_PATH . '/tsconfig.json';

$tsconfig = json_decode(file_get_contents($tsconfigFile), true);

// Удалить paths начинающиеся с @dl/
$tsconfig['compilerOptions']['paths'] = array_filter(
    $tsconfig['compilerOptions']['paths'],
    fn($v, $k) => !str_starts_with($v[0], 'modules/'),
    ARRAY_FILTER_USE_BOTH
);

// Удалить include начинающиеся с modules/dl/
$tsconfig['include'] = array_values(array_filter(
    $tsconfig['include'],
    fn($path) => !str_starts_with($path, 'modules/')
));

$paths = [];
$includePaths = [];
foreach (glob("$modulesDir/*/*/src/resources/js", GLOB_ONLYDIR) as $dir) {
    $relative = str_replace($modulesDir . '/', '', $dir);
    [$category, $name] = explode('/', $relative);

    // paths
    $alias = "@$category/{$name}/*";
    $target = "modules/{$category}/{$name}/src/resources/js/*";
    $paths[$alias] = [$target];

    // include
    $includePaths[] = "modules/{$category}/{$name}/src/resources/js/**/*";
}

$tsconfig['compilerOptions']['paths'] = array_merge($tsconfig['compilerOptions']['paths'], $paths);
$tsconfig['include'] = array_merge($tsconfig['include'], $includePaths);

file_put_contents(
    $tsconfigFile,
    json_encode($tsconfig, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)
);

l('tsconfig.json updated with module paths and include.', 'success');
l('Module list:', 'info', array_keys($paths));
