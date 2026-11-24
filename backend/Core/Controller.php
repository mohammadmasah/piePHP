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
        $controllerPath = str_replace("\\", "/", get_class($this));
        $controllerName = str_replace("Controller", "", basename($controllerPath));
        $viewPath = dirname(__DIR__)
            . "/src/View/" . $controllerName . "/" . $viewName . ".php";
            
        if (!file_exists($viewPath)) {
            http_response_code(404);
            $viewPath = dirname(__DIR__) . "/src/View/Error/404.php";
        }

        $engine = new TemplateEngine();
        $template = file_get_contents($viewPath);
        $layout = file_get_contents(dirname(__DIR__) . "/src/View/index.php");

        if ($template === false || $layout === false) {
            throw new \RuntimeException('Cannot read the view or layout.');
        }

        $viewContent = $engine->render($template, $scope);
        $this->_render = $engine->render($layout, array_merge($scope, [
            'viewContent' => $viewContent,
        ]));
    }

    public function __destruct()
    {
        if ($this->_render !== "") {
            echo $this->_render;
        }
    }

}
