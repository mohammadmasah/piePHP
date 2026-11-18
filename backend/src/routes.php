<?php

use Core\Router;

Router::connect("/register", [
    "controller" => "User",
    "action" => "register",
]);

Router::connect("/", [
    "controller" => "App",
    "action" => "index",
]);

Router::connect("/login", [
    "controller" => "User",
    "action" => "login",
]);

Router::connect("/profile", [
    "controller" => "User",
    "action" => "show",
]);

Router::connect("/logout", [
    "controller" => "User",
    "action" => "logout",
]);