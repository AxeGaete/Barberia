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
}
