<?php

class Router {
    private string $controllerName = 'TurnoController';
    private string $methodName = 'crear';
    private array $params = [];

    public function dispatch(): void {
        $url = $_GET['url'] ?? '';
        $url = rtrim($url, '/');
        $url = filter_var($url, FILTER_SANITIZE_URL);
        $segments = $url !== '' ? explode('/', $url) : [];

        if (!empty($segments[0])) {
            $candidate = ucfirst(strtolower($segments[0])) . 'Controller';
            if (file_exists(__DIR__ . "/../controllers/" . $candidate . ".php")) {
                $this->controllerName = $candidate;
                unset($segments[0]);
            }
        }

        require_once __DIR__ . "/../controllers/" . $this->controllerName . ".php";
        $controller = new $this->controllerName();

        if (!empty($segments[1])) {
            if (method_exists($controller, $segments[1])) {
                $this->methodName = $segments[1];
                unset($segments[1]);
            }
        }

        $this->params = $segments ? array_values($segments) : [];

        call_user_func_array([$controller, $this->methodName], $this->params);
    }
}
