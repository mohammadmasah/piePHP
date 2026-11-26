<?php

define("BASE_URI", str_replace("\\", "/", substr(__DIR__, strlen($_SERVER["DOCUMENT_ROOT"]))));

ini_set('session.use_strict_mode', '1');
ini_set('session.use_only_cookies', '1');
session_name('PIEPHPSESSID');
session_set_cookie_params([
    'path' => '/',
    'httponly' => true,
    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'samesite' => 'Lax',
]);
session_start();
$_SESSION['csrf_token'] ??= bin2hex(random_bytes(32));

require_once __DIR__ . "/Core/autoload.php";

$app = new \Core\Core();
$app->run();