<?php
require_once __DIR__ . '/../models/Turno.php';

class AdminController extends Controller {
    public function index(): void {
        $fechaFiltro = $_GET['fecha'] ?? null;
        $turnoModel = new Turno();
        $turnos = $turnoModel->obtenerTodos($fechaFiltro);

        $totalIngresos = 0;
        $pendientes = 0;
        $completados = 0;

        foreach ($turnos as $t) {
            if ($t['estado'] === 'Completado') {
                $totalIngresos += (float) $t['servicio_precio'];
                $completados++;
            }
            if ($t['estado'] === 'Pendiente') {
                $pendientes++;
            }
        }

        $this->view('admin/dashboard', [
            'titulo'        => 'Panel Admin | ODIN BARBER SHOP',
            'pagina'        => 'admin',
            'turnos'        => $turnos,
            'fechaFiltro'   => $fechaFiltro,
            'totalIngresos' => $totalIngresos,
            'pendientes'    => $pendientes,
            'completados'   => $completados
        ]);
    }

    public function estado(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
            $estado = $_POST['estado'] ?? '';

            if ($id && $estado) {
                $turnoModel = new Turno();
                $turnoModel->cambiarEstado($id, $estado);
                $_SESSION['flash'] = ['tipo' => 'exito', 'mensaje' => 'Estado del turno actualizado.'];
            }
        }
        $this->redirect('admin/index');
    }

    public function eliminar($id = null): void {
        $turnoId = filter_var($id, FILTER_VALIDATE_INT);
        if ($turnoId) {
            $turnoModel = new Turno();
            $turnoModel->eliminar($turnoId);
            $_SESSION['flash'] = ['tipo' => 'exito', 'mensaje' => 'Turno eliminado de la agenda.'];
        }
        $this->redirect('admin/index');
    }
}
