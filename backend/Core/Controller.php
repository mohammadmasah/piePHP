<?php

namespace Core;

abstract class Controller 
{
    protected string $_render = "";

    protected $request;

    public function __construct()
    {
        $this->request = new Request();
    }

    protected function render($viewName, $scope = [])
    {
        extract($scope, EXTR_SKIP);

        $controllerPath = str_replace("\\", "/", get_class($this));
        $controllerName = str_replace("Controller", "", basename($controllerPath));
        $viewPath = dirname(__DIR__)
            . "/src/View/" . $controllerName . "/" . $viewName . ".php";
            
        if (!file_exists($viewPath)) {
            http_response_code(404);
            $viewPath = dirname(__DIR__) . "/src/View/Error/404.php";
        }

        ob_start();
        include $viewPath;
        $viewContent = ob_get_clean();

        ob_start();
        include dirname(__DIR__) . "/src/View/index.php";
        $this->_render = ob_get_clean();
    }

    public function __destruct()
    {
        if ($this->_render !== "") {
            echo $this->_render;
        }
    }

}