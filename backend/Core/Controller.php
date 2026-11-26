<?php

namespace Core;

abstract class Controller 
{
    protected string $_render = "";

    protected $request;

    /**
     * Initializes the request object shared by controller actions.
     * 
     * Emits the buffered response created by render().
     */

    public function __construct()
    {
        $this->request = new Request();
    }

    /**
     * Renders a controller view inside the shared layout.
     * 
     * The response is buffered and emitted when the controller is destroyed.
     * 
     * @param string $viewName View filename without its extension.
     * @param array<string, mixed> $scope Variables made available to the view.
     * @return void
     */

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
            'controllerName' => $controllerName,
            'viewName' => $viewName,
            'navbarPath' => dirname(__DIR__) . '/src/View/partials/navbar.php',
        ]));
    }

    /**
     * Initializes the request object shared by controller actions.
     * 
     * Emits the buffered response created by render().
     */

    public function __destruct()
    {
        if ($this->_render !== "") {
            echo $this->_render;
        }
    }

}
