<?php

class Turno {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function obtenerHorariosOcupados(int $barberoId, string $fecha): array {
        $sql = "SELECT DATE_FORMAT(hora, '%H:%i') as hora 
                FROM turnos 
                WHERE barbero_id = :barbero_id 
                  AND fecha = :fecha 
                  AND estado != 'Cancelado'";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':barbero_id' => $barberoId,
            ':fecha'      => $fecha
        ]);
        return array_column($stmt->fetchAll(), 'hora');
    }

    public function registrar(array $datos): bool {
        $sql = "INSERT INTO turnos (cliente_nombre, cliente_telefono, barbero_id, servicio_id, fecha, hora, estado) 
                VALUES (:nombre, :telefono, :barbero_id, :servicio_id, :fecha, :hora, :estado)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':nombre'      => $datos['cliente_nombre'],
            ':telefono'    => $datos['cliente_telefono'],
            ':barbero_id'  => $datos['barbero_id'],
            ':servicio_id' => $datos['servicio_id'],
            ':fecha'       => $datos['fecha'],
            ':hora'        => $datos['hora'],
            ':estado'      => $datos['estado'] ?? 'Pendiente'
        ]);
    }

    public function registrarCombo(array $turnoColor, array $turnoCorte): bool {
        $this->db->beginTransaction();
        try {
            $this->registrar($turnoColor);
            $this->registrar($turnoCorte);
            $this->db->commit();
            return true;
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    public function obtenerTodos(?string $fechaFiltro = null, ?int $barberoFiltro = null): array {
        $sql = "SELECT t.*, 
                       DATE_FORMAT(t.hora, '%H:%i') as hora_formateada,
                       b.nombre AS barbero_nombre,
                       b.rol AS barbero_rol,
                       s.nombre AS servicio_nombre, 
                       s.precio AS servicio_precio,
                       s.duracion_min AS servicio_duracion,
                       s.requiere_sena AS servicio_requiere_sena
                FROM turnos t
                INNER JOIN barberos b ON t.barbero_id = b.id
                INNER JOIN servicios s ON t.servicio_id = s.id
                WHERE 1=1";
        
        $params = [];
        if (!empty($fechaFiltro)) {
            $sql .= " AND t.fecha = :fecha";
            $params[':fecha'] = $fechaFiltro;
        }
        if (!empty($barberoFiltro)) {
            $sql .= " AND t.barbero_id = :barbero_id";
            $params[':barbero_id'] = $barberoFiltro;
        }

        $sql .= " ORDER BY t.fecha DESC, t.hora ASC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function cambiarEstado(int $id, string $estado): bool {
        $estadosValidos = ['Pendiente', 'Señado', 'Completado', 'Cancelado'];
        if (!in_array($estado, $estadosValidos, true)) {
            return false;
        }
        $stmt = $this->db->prepare("UPDATE turnos SET estado = :estado WHERE id = :id");
        return $stmt->execute([':estado' => $estado, ':id' => $id]);
    }

    public function eliminar(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM turnos WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}
