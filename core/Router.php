<?php

class Router {
    private string $controllerName = 'TurnoController';
    private string $methodName = 'crear';
    private array $params = [];

    // Mapa de rutas limpias amigables
    private array $rutasLimpias = [
        ''          => ['TurnoController', 'crear'],
        'inicio'    => ['TurnoController', 'crear'],
        'reservar'  => ['TurnoController', 'reservar'],
        'acceso'    => ['AuthController', 'login'],
        'ingresar'  => ['AuthController', 'autenticar'],
        'salir'     => ['AuthController', 'logout'],
        'agenda'    => ['AdminController', 'index'],
    ];

    public function dispatch(): void {
        $rawUrl = $_GET['url'] ?? '';
        $url = trim($rawUrl, '/');
        $url = filter_var($url, FILTER_SANITIZE_URL);
        $urlLower = strtolower($url);

        // Redirigir rutas técnicas antiguas a sus URLs limpias
        if ($urlLower === 'turno/crear' || $urlLower === 'inicio') {
            header("Location: " . BASE_URL, true, 301);
            exit;
        }
        if ($urlLower === 'auth/login') {
            header("Location: " . BASE_URL . "acceso", true, 301);
            exit;
        }
        if ($urlLower === 'admin/index' || $urlLower === 'admin') {
            header("Location: " . BASE_URL . "agenda", true, 301);
            exit;
        }

        if (isset($this->rutasLimpias[$urlLower])) {
            [$this->controllerName, $this->methodName] = $this->rutasLimpias[$urlLower];
            require_once __DIR__ . "/../controllers/" . $this->controllerName . ".php";
            $controller = new $this->controllerName();
            call_user_func([$controller, $this->methodName]);
            return;
        }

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
