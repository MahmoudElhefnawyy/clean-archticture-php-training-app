<?php

class Router {
    private $routes = [];

    public function add($method, $uri, $action) {
        $this->routes[] = [
            'method' => $method,
            'uri' => ltrim($uri, '/'),
            'action' => $action
        ];
    }

    public function dispatch() {
        $uri = isset($_GET['url']) ? rtrim($_GET['url'], '/') : '';
        $method = $_SERVER['REQUEST_METHOD'];

        foreach ($this->routes as $route) {
            if ($route['uri'] === $uri && $route['method'] === $method) {
                $actionParts = explode('@', $route['action']);
                $controllerName = $actionParts[0];
                $methodName = $actionParts[1];

                require_once APP_ROOT . '/app/Controllers/' . $controllerName . '.php';

                $controller = new $controllerName();
                $controller->$methodName();
                return;
            }
        }

        header("HTTP/1.0 404 Not Found");
        echo "404 Not Found";
    }
}
