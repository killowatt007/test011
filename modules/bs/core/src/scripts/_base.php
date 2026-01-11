<?php

define('WWW_PATH', dirname(__DIR__, 6));
define('ROOT_PATH', dirname(__DIR__, 5));

// Цвета консоли
$__colors = [
    'default' => ["\033[0m", "\033[0m"],
    'success' => ["\033[92m", "\033[0m"],
    'info'    => ["\033[96m", "\033[0m"],
    'danger'  => ["\033[91m", "\033[0m"]
];

function dd($arr)
{
    print_r($arr);
    exit;
}

function getPathWww(): false|string
{
    return realpath(__DIR__ . '/../../../../../../');
}

/**
 * Вывод сообщения в консоль
 */
function l(string $mess, string $colorKey = null, array $data = null): void
{
    global $__colors;

    $colorKey = $colorKey ?? 'default';
    $color    = $__colors[$colorKey];

    if ($colorKey === 'success') {
        $mess = "✓ $mess";
    }

    echo "{$color[0]}{$mess}{$color[1]}\n";

    if ($data) {
        foreach ($data as $item) {
            echo "\033[96m - {$item}\033[0m\n";
        }
    }
}

/**
 * Получить ключ из .env
 */
function getEnvKey(string $key): ?string
{
    $file = getPathWww() . '/html/.env';
    $lines = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#')) {
            continue;
        }

        [$k, $v] = explode('=', $line, 2) + [null, null];

        if ($k === $key) {
            return trim($v, " \t\n\r\0\x0B\"'");
        }
    }

    return null;
}

/**
 * Выполнить команду и получить stdout/stderr
 */
function runCommandSilent(string $cmd, array &$output = null, int &$returnVar = null): bool
{
    exec($cmd . ' 2>&1', $output, $returnVar);
    return $returnVar === 0;
}
