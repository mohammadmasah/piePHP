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