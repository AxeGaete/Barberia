<?php

class Controller {
    private static function cookieSecret(): string {
        return getenv('APP_SECRET') ?: 'odin-barbershop-villa-devoto-2026-secret';
    }

    protected function obtenerTrabajadorActual(): ?array {
        if (isset($_SESSION['trabajador'])) {
            return $_SESSION['trabajador'];
        }
        if (!empty($_COOKIE['odin_staff'])) {
            $parts = explode('.', $_COOKIE['odin_staff'], 2);
            if (count($parts) === 2) {
                [$payload, $sig] = $parts;
                if (hash_equals(hash_hmac('sha256', $payload, self::cookieSecret()), $sig)) {
                    $data = json_decode(base64_decode($payload), true);
                    if (is_array($data) && isset($data['id'], $data['barbero_id'])) {
                        $_SESSION['trabajador'] = $data;
                        return $data;
                    }
                }
            }
        }
        return null;
    }

    protected function guardarSesionTrabajador(array $trabajador): void {
        $_SESSION['trabajador'] = $trabajador;
        $payload = base64_encode(json_encode($trabajador));
        $sig = hash_hmac('sha256', $payload, self::cookieSecret());
        setcookie('odin_staff', $payload . '.' . $sig, [
            'expires'  => time() + 86400 * 7,
            'path'     => '/',
            'httponly' => true,
            'samesite' => 'Lax'
        ]);
    }

    protected function cerrarSesionTrabajador(): void {
        unset($_SESSION['trabajador']);
        setcookie('odin_staff', '', [
            'expires'  => time() - 3600,
            'path'     => '/',
            'httponly' => true,
            'samesite' => 'Lax'
        ]);
    }

    protected function view(string $viewPath, array $data = []): void {
        $this->obtenerTrabajadorActual();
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

    protected function redirect(string $route = ''): void {
        $cleanRoute = ltrim($route, '/');
        header("Location: " . BASE_URL . $cleanRoute);
        exit;
    }

    protected function esTrabajadorLogueado(): bool {
        return $this->obtenerTrabajadorActual() !== null;
    }

    protected function requerirTrabajador(): void {
        if (!$this->esTrabajadorLogueado()) {
            $_SESSION['flash'] = [
                'tipo'    => 'error',
                'mensaje' => 'Acceso restringido: Iniciá sesión con tu cuenta de barbero o estilista para ver la agenda.'
            ];
            $this->redirect('acceso');
        }
    }

    protected function bloquearSiEsTrabajador(): void {
        if ($this->esTrabajadorLogueado()) {
            $_SESSION['flash'] = [
                'tipo'    => 'error',
                'mensaje' => 'Las cuentas del equipo no pueden reservar turnos; solo pueden gestionar su agenda.'
            ];
            $this->redirect('agenda');
        }
    }
}
