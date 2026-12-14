<?php

class Servicio {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function obtenerTodos(): array {
        $stmt = $this->db->query("SELECT * FROM servicios ORDER BY id ASC");
        return $stmt->fetchAll();
    }
}
