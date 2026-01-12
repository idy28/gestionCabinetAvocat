<?php
/**
 * Autoloader simple pour les classes
 */

spl_autoload_register(function ($class) {
    $prefix = '';
    $base_dir = __DIR__ . '/../';
    
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }
    
    $relative_class = substr($class, $len);
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';
    
    if (file_exists($file)) {
        require $file;
    }
});

// Charger les classes du projet
$directories = [
    __DIR__ . '/../core/',
    __DIR__ . '/../models/',
    __DIR__ . '/../controllers/',
    __DIR__ . '/../helpers/',
];

foreach ($directories as $dir) {
    if (is_dir($dir)) {
        $files = glob($dir . '*.php');
        foreach ($files as $file) {
            require_once $file;
        }
    }
}

