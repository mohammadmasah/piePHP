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
