<?php

use Core\Router;

Router::connect("/", [   // home page -> App/index
    "controller" => "App",
    "action" => "index",
]);

Router::connect("/login", [   // login page -> User/login
    "controller" => "User",
    "action" => "login",
]);