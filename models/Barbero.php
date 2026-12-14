<?php

class Barbero {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function obtenerActivos(): array {
        $stmt = $this->db->query("SELECT * FROM barberos WHERE activo = 1 ORDER BY id ASC");
        return $stmt->fetchAll();
    }

    public function puedeRealizarServicio(int $barberoId, int $servicioId): bool {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM barbero_servicios WHERE barbero_id = :b AND servicio_id = :s");
        $stmt->execute([':b' => $barberoId, ':s' => $servicioId]);
        return (int) $stmt->fetchColumn() > 0;
    }
}
