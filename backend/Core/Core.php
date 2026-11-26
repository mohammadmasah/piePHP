<?php

namespace Core;

class Core
{
    /** Resolves the request path and dispatches its configured route. */
    public function run()
    {
        require_once dirname(__DIR__) . "/src/routes.php";

        $requestPath = rawurldecode(parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH));
        $path = substr($requestPath, strlen(BASE_URI));
        $path = "/" . trim($path, "/");
        $route = Router::get($path);

        if ($route !== null) {
            $controllerClass = 'Controller\\' . $route['controller'] . 'Controller';
            $action = $route['action'] . 'Action';

            if (class_exists($controllerClass)) {
                $controller = new $controllerClass();

                if (is_callable([$controller, $action])) {
                    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
                        $token = $_POST['csrf_token'] ?? null;

                        if (!is_string($token) || !hash_equals($_SESSION['csrf_token'], $token)) {
                            http_response_code(403);
                            echo 'Invalid request. Reload the form and try again.';
                            return;
                        }
                    }
                    $controller->$action();
                    return;
                }
            }
        }

        http_response_code(404);
        require dirname(__DIR__) . "/src/View/Error/404.php";
    }
}
