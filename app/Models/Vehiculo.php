<?php
class Vehiculo {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function obtenerTodos() {
        $stmt = $this->db->query("SELECT * FROM vehiculos");
        return $stmt->fetchAll();
    }
    
    public function obtenerPorId($id) {
        $stmt = $this->db->prepare("SELECT * FROM vehiculos WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }
}
