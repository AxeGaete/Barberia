<?php
require_once __DIR__ . '/../models/Barbero.php';
require_once __DIR__ . '/../models/Servicio.php';
require_once __DIR__ . '/../models/Turno.php';

class TurnoController extends Controller {
    private array $grillaHoraria = [
        '10:00', '10:30', '11:00', '11:30', '12:00', '12:30',
        '14:00', '14:30', '15:00', '15:30', '16:00', '16:30',
        '17:00', '17:30', '18:00', '18:30', '19:00', '19:30', '20:00'
    ];

    public function crear(): void {
        $barberoModel = new Barbero();
        $servicioModel = new Servicio();

        $this->view('turnos/crear', [
            'titulo'     => 'ODIN BARBER SHOP | Turnos Online',
            'pagina'     => 'home',
            'barberos'   => $barberoModel->obtenerActivos(),
            'servicios'  => $servicioModel->obtenerTodos()
        ]);
    }

    public function disponibilidad(): void {
        $barberoId = filter_input(INPUT_GET, 'barbero_id', FILTER_VALIDATE_INT);
        $fecha = $_GET['fecha'] ?? '';

        if (!$barberoId || empty($fecha)) {
            $this->json(['error' => 'Parámetros inválidos'], 400);
        }

        $turnoModel = new Turno();
        $ocupados = $turnoModel->obtenerHorariosOcupados($barberoId, $fecha);

        $horarios = [];
        foreach ($this->grillaHoraria as $hora) {
            $horarios[] = [
                'hora'       => $hora,
                'disponible' => !in_array($hora, $ocupados, true)
            ];
        }

        $this->json(['horarios' => $horarios]);
    }

    public function guardar(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('turno/crear');
        }

        $nombre     = trim($_POST['cliente_nombre'] ?? '');
        $telefono   = trim($_POST['cliente_telefono'] ?? '');
        $barberoId  = filter_input(INPUT_POST, 'barbero_id', FILTER_VALIDATE_INT);
        $servicioId = filter_input(INPUT_POST, 'servicio_id', FILTER_VALIDATE_INT);
        $fecha      = $_POST['fecha'] ?? '';
        $hora       = $_POST['hora'] ?? '';

        if (empty($nombre) || empty($telefono) || !$barberoId || !$servicioId || empty($fecha) || empty($hora)) {
            $_SESSION['flash'] = ['tipo' => 'error', 'mensaje' => 'Completá todos los campos y seleccioná un bloque horario antes de confirmar.'];
            $this->redirect('turno/crear#reservar');
        }

        if ($fecha < date('Y-m-d')) {
            $_SESSION['flash'] = ['tipo' => 'error', 'mensaje' => 'No es posible agendar turnos en fechas pasadas.'];
            $this->redirect('turno/crear#reservar');
        }

        $turnoModel = new Turno();
        try {
            $turnoModel->registrar([
                'cliente_nombre'   => htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8'),
                'cliente_telefono' => htmlspecialchars($telefono, ENT_QUOTES, 'UTF-8'),
                'barbero_id'       => $barberoId,
                'servicio_id'      => $servicioId,
                'fecha'            => $fecha,
                'hora'             => $hora
            ]);
            $_SESSION['flash'] = [
                'tipo'    => 'exito',
                'mensaje' => "¡Turno confirmado en ODIN BARBER SHOP! Te esperamos el " . date('d/m/Y', strtotime($fecha)) . " a las $hora hs."
            ];
        } catch (PDOException $e) {
            $_SESSION['flash'] = ['tipo' => 'error', 'mensaje' => 'Ese horario acaba de ser reservado. Por favor elegí otro bloque disponible.'];
        }

        $this->redirect('turno/crear');
    }
}
