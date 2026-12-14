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

    public function obtenerPorBarbero(int $barberoId): array {
        $sql = "SELECT s.* 
                FROM servicios s
                INNER JOIN barbero_servicios bs ON s.id = bs.servicio_id
                WHERE bs.barbero_id = :barbero_id
                ORDER BY s.id ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':barbero_id' => $barberoId]);
        return $stmt->fetchAll();
    }

    public function obtenerPorId(int $id): ?array {
        $stmt = $this->db->prepare("SELECT * FROM servicios WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }
}
