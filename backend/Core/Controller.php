<?php

namespace Core;

abstract class Controller 
{
    protected function render($viewName, $scope = [])
    {
        extract($scope, EXTR_SKIP);

        $controllerPath = str_replace("\\", "/", get_class($this));
        $controllerName = str_replace("Controller", "", basename($controllerPath));
        $viewPath = dirname(__DIR__) . "/src/View/" . $controllerName . "/" . $viewName . ".php";

        if (!file_exists($viewPath)) {
            throw new \RuntimeException("View not found: " . $viewPath);
        }

        ob_start();
        include $viewPath;
        $viewContent = ob_get_clean();

        include dirname(__DIR__) . "/src/View/index.php";
    }

    protected $request;

    public function __construct()
    {
        $this->request = new Request();
    }

}