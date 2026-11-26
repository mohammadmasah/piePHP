<?php

use Core\Router;

Router::connect("/register", [
    "controller" => "User",
    "action" => "register",
]);

Router::connect("/user/add", [
    "controller" => "User",
    "action" => "add",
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

Router::connect("/profile/update", [
    "controller" => "User",
    "action" => "update",
]);

Router::connect("/profile/delete", [
    "controller" => "User",
    "action" => "delete",
]);