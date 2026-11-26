<?php

define("BASE_URI", "/test");
require dirname(__DIR__) . "/backend/Core/autoload.php";

ob_start();

$renderingController = new \Controller\AppController();
$emptyController = new \Controller\AppController();

$renderingController->indexAction();

unset($emptyController);
unset($renderingController);

$html = ob_get_clean();
$layoutCount = substr_count($html, "<!doctype html>");

if ($layoutCount !== 1 || !str_contains($html, "Hello Epitech")) {
    fwrite(STDERR, "Expected exactly one rendered response.\n");
    exit(1);
}

echo "Two-controller render test passed.\n";