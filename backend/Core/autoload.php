<?php 

spl_autoload_register(function ($className) {
    $relativePath = str_replace("\\", DIRECTORY_SEPARATOR, $className);
    $filePath = dirname(__DIR__) . DIRECTORY_SEPARATOR . $relativePath . ".php";

    if (file_exists($filePath)) {
        require_once $filePath;
    }
});