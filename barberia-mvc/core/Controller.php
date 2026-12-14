<?php

class Controller {
    protected function view(string $viewPath, array $data = []): void {
        extract($data);
        $file = __DIR__ . "/../views/" . $viewPath . ".php";
        
        if (file_exists($file)) {
            require_once __DIR__ . "/../views/layouts/header.php";
            require_once $file;
            require_once __DIR__ . "/../views/layouts/footer.php";
        } else {
            die("La vista '$viewPath' no existe.");
        }
    }

    protected function json(array $data, int $statusCode = 200): void {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data);
        exit;
    }

    protected function redirect(string $route): void {
        header("Location: " . BASE_URL . $route);
        exit;
    }
}
