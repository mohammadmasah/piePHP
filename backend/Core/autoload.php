<?php 

spl_autoload_register(function ($className) {
    $relativePath = str_replace("\\", DIRECTORY_SEPARATOR, $className);
    if (str_starts_with($className, 'Controller\\') || str_starts_with($className, 'Model\\')) {
        $relativePath = 'src' . DIRECTORY_SEPARATOR . $relativePath;
    }

    $filePath = dirname(__DIR__) . DIRECTORY_SEPARATOR . $relativePath . ".php";

    if (file_exists($filePath)) {
        require_once $filePath;
    }
});
