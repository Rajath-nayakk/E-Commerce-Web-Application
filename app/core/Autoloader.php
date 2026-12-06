<?php
declare(strict_types=1);

/**
 * PSR-4 compliant autoloader for App namespace
 */
spl_autoload_register(function (string $class) {
    $prefix = 'App\\';
    $baseDir = dirname(__DIR__) . DIRECTORY_SEPARATOR;

    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }

    $relativeClass = substr($class, $len);
    $exactPath = $baseDir . str_replace('\\', DIRECTORY_SEPARATOR, $relativeClass) . '.php';
    if (file_exists($exactPath)) {
        require_once $exactPath;
        return;
    }

    $parts = explode('\\', $relativeClass);
    $className = array_pop($parts);
    $lowerDir = !empty($parts)
        ? implode(DIRECTORY_SEPARATOR, array_map('strtolower', $parts)) . DIRECTORY_SEPARATOR
        : '';
    $file = $baseDir . $lowerDir . $className . '.php';

    if (file_exists($file)) {
        require_once $file;
    }
});

