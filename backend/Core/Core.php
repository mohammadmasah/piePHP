<?php

namespace Core;

class Core 
{
    public function run()
    {
        require_once dirname(__DIR__) . "/src/routes.php";

        $requestPath = rawurldecode(parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH));
        $path = substr($requestPath, strlen(BASE_URI));
        $path = "/" . trim($path, "/");
        $route = Router::get($path);

        if ($route === null) {
            echo "404";
            return;
        }

        $controllerClass = "src\\Controller\\" . $route["controller"] . "Controller";
        $actionName = $route["action"] . "Action";

        if (!class_exists($controllerClass) || !method_exists($controllerClass, $actionName)) {
            echo "404";
            return;
        }

        $controller = new $controllerClass();
        $controller->$actionName();
    }
}