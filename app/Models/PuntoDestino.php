<?php
class PuntoDestino {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function obtenerTodos() {
        $stmt = $this->db->query("SELECT * FROM puntos_destino");
        return $stmt->fetchAll();
    }
}
