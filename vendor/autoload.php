<?php

// Simple autoloader for the pastry shop project
spl_autoload_register(function ($class) {
    // Convert namespace separators to directory separators
    $file = str_replace('\\', DIRECTORY_SEPARATOR, $class) . '.php';
    
    // Map namespaces to directories
    if (strpos($class, 'App\\') === 0) {
        $file = __DIR__ . '/../app/' . substr($file, 4);
    } elseif (strpos($class, 'Core\\') === 0) {
        $file = __DIR__ . '/../core/' . substr($file, 5);
    }
    
    // Load the file if it exists
    if (file_exists($file)) {
        require_once $file;
    }
});
