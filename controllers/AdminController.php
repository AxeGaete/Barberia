<?php
require_once __DIR__ . '/../models/Turno.php';

class AdminController extends Controller {
    public function __construct() {
        // Solo barberos y estilistas logueados pueden ingresar al panel de agenda
        $this->requerirTrabajador();
    }

    public function index(): void {
        $fechaFiltro = $_GET['fecha'] ?? null;
        $trabajadorActual = $_SESSION['trabajador'];
        $barberoFiltro = (int) $trabajadorActual['barbero_id'];

        $turnoModel = new Turno();
        $turnos = $turnoModel->obtenerTodos($fechaFiltro, $barberoFiltro);

        $totalIngresos = 0;
        $pendientes = 0;
        $senados = 0;

        foreach ($turnos as $t) {
            if ($t['estado'] === 'Completado') {
                $totalIngresos += (float) $t['servicio_precio'];
            }
            if ($t['estado'] === 'Pendiente') {
                $pendientes++;
            }
            if ($t['estado'] === 'Señado') {
                $senados++;
            }
        }

        $this->view('admin/dashboard', [
            'titulo'           => 'Mi Agenda | ODIN BARBERSHOP',
            'pagina'           => 'admin',
            'turnos'           => $turnos,
            'fechaFiltro'      => $fechaFiltro,
            'trabajadorActual' => $trabajadorActual,
            'totalIngresos'    => $totalIngresos,
            'pendientes'       => $pendientes,
            'senados'          => $senados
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
        $this->redirect('agenda');
    }

    public function eliminar($id = null): void {
        $turnoId = filter_var($id, FILTER_VALIDATE_INT);
        if ($turnoId) {
            $turnoModel = new Turno();
            $turnoModel->eliminar($turnoId);
            $_SESSION['flash'] = ['tipo' => 'exito', 'mensaje' => 'Turno eliminado de la agenda.'];
        }
        $this->redirect('agenda');
    }
}
