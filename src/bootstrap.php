<?php

$autoloadPaths = [
    $GLOBALS['_composer_autoload_path'] ?? null,
    dirname(__DIR__) . '/vendor/autoload.php',
    dirname(__DIR__, 3) . '/autoload.php',
];

foreach ($autoloadPaths as $autoloadPath) {
    if ($autoloadPath !== null && is_file($autoloadPath)) {
        require_once $autoloadPath;
        return;
    }
}

fwrite(STDERR, "Composer autoloader not found. Run composer install.\n");
exit(1);
