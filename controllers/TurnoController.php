<?php
require_once __DIR__ . '/../models/Barbero.php';
require_once __DIR__ . '/../models/Servicio.php';
require_once __DIR__ . '/../models/Turno.php';

class TurnoController extends Controller {
    private array $grillaHoraria = [
        '10:00', '10:30', '11:00', '11:30', '12:00', '12:30',
        '13:00', '13:30', '14:00', '14:30', '15:00', '15:30',
        '16:00', '16:30', '17:00', '17:30', '18:00', '18:30'
    ];

    public function crear(): void {
        $barberoModel = new Barbero();
        $servicioModel = new Servicio();

        $fechaSugerida = date('Y-m-d');
        $diaSemana = (int) date('w', strtotime($fechaSugerida));
        if ($diaSemana === 0) {
            $fechaSugerida = date('Y-m-d', strtotime('+2 days'));
        } elseif ($diaSemana === 1) {
            $fechaSugerida = date('Y-m-d', strtotime('+1 day'));
        }

        $scrollSeccion = $_SESSION['scroll_seccion'] ?? '';
        unset($_SESSION['scroll_seccion']);

        $this->view('turnos/crear', [
            'titulo'        => 'ODIN BARBERSHOP | Turnos Online',
            'pagina'        => 'home',
            'barberos'      => $barberoModel->obtenerActivos(),
            'servicios'     => $servicioModel->obtenerTodos(),
            'fechaSugerida' => $fechaSugerida,
            'scrollSeccion' => $scrollSeccion
        ]);
    }

    public function reservar(): void {
        $_SESSION['scroll_seccion'] = 'reservar';
        $this->crear();
    }

    public function serviciosPorBarbero(): void {
        $barberoId = filter_input(INPUT_GET, 'barbero_id', FILTER_VALIDATE_INT);
        if (!$barberoId) {
            $this->json(['servicios' => []]);
        }

        $servicioModel = new Servicio();
        $servicios = $servicioModel->obtenerPorBarbero($barberoId);
        $this->json(['servicios' => $servicios]);
    }

    public function disponibilidad(): void {
        $barberoId = filter_input(INPUT_GET, 'barbero_id', FILTER_VALIDATE_INT);
        $fecha = $_GET['fecha'] ?? '';

        if (!$barberoId || empty($fecha)) {
            $this->json(['error' => 'Parámetros inválidos'], 400);
        }

        $diaSemana = (int) date('w', strtotime($fecha));
        if ($diaSemana === 0 || $diaSemana === 1) {
            $this->json([
                'cerrado'  => true,
                'mensaje'  => 'El salón permanece cerrado Domingos y Lunes. Atendemos de Martes a Sábados de 10:00 a 19:00 hs.',
                'horarios' => []
            ]);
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

        $this->json(['cerrado' => false, 'horarios' => $horarios]);
    }

    private function sumarMinutos(string $hora, int $minutos): string {
        [$h, $m] = array_map('intval', explode(':', $hora));
        $totalMin = ($h * 60) + $m + $minutos;
        $nuevaH = intdiv($totalMin, 60);
        $nuevaM = $totalMin % 60;
        return sprintf('%02d:%02d', $nuevaH, $nuevaM);
    }

    public function guardar(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('');
        }

        // Los clientes reservan directo sin cuenta; los trabajadores tienen bloqueada la reserva
        $this->bloquearSiEsTrabajador();

        $nombre        = trim($_POST['cliente_nombre'] ?? '');
        $telefono      = trim($_POST['cliente_telefono'] ?? '');
        $barberoId     = filter_input(INPUT_POST, 'barbero_id', FILTER_VALIDATE_INT);
        $servicioId    = filter_input(INPUT_POST, 'servicio_id', FILTER_VALIDATE_INT);
        $fecha         = $_POST['fecha'] ?? '';
        $hora          = $_POST['hora'] ?? '';
        $combinarCorte = isset($_POST['combinar_corte']) && $_POST['combinar_corte'] === '1';

        if (empty($nombre) || empty($telefono) || !$barberoId || !$servicioId || empty($fecha) || empty($hora)) {
            $_SESSION['flash'] = ['tipo' => 'error', 'mensaje' => 'Elegí el profesional, el servicio de su especialidad, la fecha, el horario y completá tus datos.'];
            $_SESSION['scroll_seccion'] = 'reservar';
            $this->redirect('');
        }

        $barberoModel = new Barbero();
        if (!$barberoModel->puedeRealizarServicio($barberoId, $servicioId)) {
            $_SESSION['flash'] = ['tipo' => 'error', 'mensaje' => 'El profesional elegido no realiza ese servicio.'];
            $_SESSION['scroll_seccion'] = 'reservar';
            $this->redirect('');
        }

        if ($fecha < date('Y-m-d')) {
            $_SESSION['flash'] = ['tipo' => 'error', 'mensaje' => 'No es posible reservar en una fecha pasada.'];
            $_SESSION['scroll_seccion'] = 'reservar';
            $this->redirect('');
        }

        $diaSemana = (int) date('w', strtotime($fecha));
        if ($diaSemana === 0 || $diaSemana === 1) {
            $_SESSION['flash'] = ['tipo' => 'error', 'mensaje' => 'Atendemos de Martes a Sábados de 10:00 a 19:00 hs.'];
            $_SESSION['scroll_seccion'] = 'reservar';
            $this->redirect('');
        }

        $servicioModel = new Servicio();
        $servicio = $servicioModel->obtenerPorId($servicioId);
        if (!$servicio) {
            $_SESSION['flash'] = ['tipo' => 'error', 'mensaje' => 'El servicio seleccionado no es válido.'];
            $_SESSION['scroll_seccion'] = 'reservar';
            $this->redirect('');
        }

        $requiereSena = (int) $servicio['requiere_sena'] === 1;
        $turnoModel = new Turno();

        // Caso combinado: Estilismo con Agustina + Corte seguido con Axel o Jonathan
        if ($combinarCorte && $barberoId === 3) {
            $corteBarberoId  = filter_input(INPUT_POST, 'corte_barbero_id', FILTER_VALIDATE_INT);
            $corteServicioId = filter_input(INPUT_POST, 'corte_servicio_id', FILTER_VALIDATE_INT);

            if (!$corteBarberoId || !$corteServicioId || !in_array($corteBarberoId, [1, 2], true)) {
                $_SESSION['flash'] = ['tipo' => 'error', 'mensaje' => 'Si combinás color/permanente con corte, elegí con qué barbero querés cortarte y el tipo de corte.'];
                $_SESSION['scroll_seccion'] = 'reservar';
            $this->redirect('');
            }

            if (!$barberoModel->puedeRealizarServicio($corteBarberoId, $corteServicioId)) {
                $_SESSION['flash'] = ['tipo' => 'error', 'mensaje' => 'El barbero seleccionado para el corte no realiza ese servicio.'];
                $_SESSION['scroll_seccion'] = 'reservar';
            $this->redirect('');
            }

            $duracionColor = (int) $servicio['duracion_min'];
            $horaCorte = $this->sumarMinutos($hora, $duracionColor);

            if (!in_array($horaCorte, $this->grillaHoraria, true)) {
                $_SESSION['flash'] = ['tipo' => 'error', 'mensaje' => 'El horario elegido termina demasiado tarde para sumar un corte después. Probá un turno más temprano.'];
                $_SESSION['scroll_seccion'] = 'reservar';
            $this->redirect('');
            }

            $ocupadosBarbero = $turnoModel->obtenerHorariosOcupados($corteBarberoId, $fecha);
            if (in_array($horaCorte, $ocupadosBarbero, true)) {
                $nombreBarberoCorte = $corteBarberoId === 1 ? 'Axel' : 'Jonathan';
                $_SESSION['flash'] = ['tipo' => 'error', 'mensaje' => "$nombreBarberoCorte ya tiene un turno ocupado a las $horaCorte hs. Elegí otro barbero o cambiá el horario."];
                $_SESSION['scroll_seccion'] = 'reservar';
            $this->redirect('');
            }

            $nombreBarberoCorte = $corteBarberoId === 1 ? 'Axel' : 'Jonathan';
            $clienteNombreSafe = htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8');
            $clienteTelSafe    = htmlspecialchars($telefono, ENT_QUOTES, 'UTF-8');

            try {
                $turnoModel->registrarCombo(
                    [
                        'cliente_nombre'   => $clienteNombreSafe . " (Combo + Corte c/ $nombreBarberoCorte)",
                        'cliente_telefono' => $clienteTelSafe,
                        'barbero_id'       => $barberoId,
                        'servicio_id'      => $servicioId,
                        'fecha'            => $fecha,
                        'hora'             => $hora,
                        'estado'           => 'Pendiente'
                    ],
                    [
                        'cliente_nombre'   => $clienteNombreSafe . ' (Post-Color Agustina)',
                        'cliente_telefono' => $clienteTelSafe,
                        'barbero_id'       => $corteBarberoId,
                        'servicio_id'      => $corteServicioId,
                        'fecha'            => $fecha,
                        'hora'             => $horaCorte,
                        'estado'           => 'Pendiente'
                    ]
                );

                $fechaFmt = date('d/m/Y', strtotime($fecha));
                $_SESSION['flash'] = [
                    'tipo'    => 'exito',
                    'mensaje' => "¡Combo reservado para el $fechaFmt! Primero con Agustina a las $hora hs y luego corte con $nombreBarberoCorte a las $horaCorte hs. Recordá confirmar la seña por WhatsApp al 11 2330-6346."
                ];
            } catch (PDOException $e) {
                $_SESSION['flash'] = ['tipo' => 'error', 'mensaje' => 'Uno de los dos horarios acaba de ser ocupado. Por favor elegí otro bloque disponible.'];
            }

            $this->redirect('');
        }

        // Caso turno individual estándar
        try {
            $turnoModel->registrar([
                'cliente_nombre'   => htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8'),
                'cliente_telefono' => htmlspecialchars($telefono, ENT_QUOTES, 'UTF-8'),
                'barbero_id'       => $barberoId,
                'servicio_id'      => $servicioId,
                'fecha'            => $fecha,
                'hora'             => $hora,
                'estado'           => 'Pendiente'
            ]);

            $fechaFmt = date('d/m/Y', strtotime($fecha));
            if ($requiereSena) {
                $_SESSION['flash'] = [
                    'tipo'    => 'exito',
                    'mensaje' => "¡Pre-reserva registrada para el $fechaFmt a las $hora hs! Recordá que los turnos de color, mechas y permanente se confirman con seña previa al WhatsApp 11 2330-6346."
                ];
            } else {
                $_SESSION['flash'] = [
                    'tipo'    => 'exito',
                    'mensaje' => "¡Turno confirmado en ODIN BARBERSHOP! Te esperamos el $fechaFmt a las $hora hs en Av. Lope de Vega 3406, Villa Devoto."
                ];
            }
        } catch (PDOException $e) {
            $_SESSION['flash'] = ['tipo' => 'error', 'mensaje' => 'Ese horario acaba de ser reservado. Por favor elegí otro bloque disponible.'];
        }

        $this->redirect('');
    }
}
