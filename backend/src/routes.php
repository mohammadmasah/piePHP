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

Router::connect("/films", [
    "controller" => "Film",
    "action" => "index",
]);

Router::connect("/film", [
    "controller" => "Film",
    "action" => "show",
]);

Router::connect("/films/add", [
    "controller" => "Film",
    "action" => "add",
]);

Router::connect("/films/update", [
    "controller" => "Film",
    "action" => "update",
]);

Router::connect("/films/delete", [
    "controller" => "Film",
    "action" => "delete",
]);

Router::connect("/films/add", [
    "controller" => "Film",
    "action" => "add",
]);