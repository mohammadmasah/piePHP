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
    "controller" => "Film",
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

Router::connect("/genres/add", [
    "controller" => "Genre",
    "action" => "add",
]);

Router::connect("/genres", [
    "controller" => "Genre",
    "action" => "index",
]);

Router::connect("/genres/update", [
    "controller" => "Genre",
    "action" => "update",
]);

Router::connect("/genres/delete", [
    "controller" => "Genre",
    "action" => "delete",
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


Router::connect("/films/show", [
    "controller" => "Film",
    "action" => "show",
]);

Router::connect("/historique", [
    "controller" => "Historique",
    "action" => "index",
]);

Router::connect("/historique/add", [
    "controller" => "Historique",
    "action" => "add",
]);

Router::connect("/historique/delete", [
    "controller" => "Historique",
    "action" => "delete",
]);

Router::connect("/profile/update", [
    "controller" => "User",
    "action" => "update",
]);

Router::connect("/profile/delete", [
    "controller" => "User",
    "action" => "delete",
]);
