<?php
class Solicitud {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function crear($usuario_id, $punto_destino_id, $fecha_viaje, $asientos_requeridos, $estado = 'pendiente') {
        $stmt = $this->db->prepare("INSERT INTO solicitudes (usuario_id, punto_destino_id, fecha_solicitud, fecha_viaje, asientos_requeridos, estado) VALUES (:usuario_id, :punto_destino_id, NOW(), :fecha_viaje, :asientos_requeridos, :estado)");
        $stmt->execute([
            'usuario_id' => $usuario_id,
            'punto_destino_id' => $punto_destino_id,
            'fecha_viaje' => $fecha_viaje,
            'asientos_requeridos' => $asientos_requeridos,
            'estado' => $estado
        ]);
        return $this->db->lastInsertId();
    }

    public function obtenerPendientes() {
        $stmt = $this->db->query("SELECT s.*, u.nombre as usuario_nombre, p.nombre as destino_nombre 
            FROM solicitudes s 
            LEFT JOIN usuarios u ON s.usuario_id = u.id 
            LEFT JOIN puntos_destino p ON s.punto_destino_id = p.id 
            WHERE s.estado = 'pendiente' ORDER BY s.fecha_viaje ASC");
        return $stmt->fetchAll();
    }

    public function obtenerPorUsuario($usuario_id) {
        $stmt = $this->db->prepare("SELECT s.*, u.nombre as usuario_nombre, p.nombre as destino_nombre 
            FROM solicitudes s 
            LEFT JOIN usuarios u ON s.usuario_id = u.id 
            LEFT JOIN puntos_destino p ON s.punto_destino_id = p.id 
            WHERE s.usuario_id = :usuario_id ORDER BY s.fecha_viaje DESC");
        $stmt->execute(['usuario_id' => $usuario_id]);
        return $stmt->fetchAll();
    }

    public function obtenerTodos() {
        $stmt = $this->db->query("SELECT s.*, u.nombre as usuario_nombre, p.nombre as destino_nombre 
            FROM solicitudes s 
            LEFT JOIN usuarios u ON s.usuario_id = u.id 
            LEFT JOIN puntos_destino p ON s.punto_destino_id = p.id 
            ORDER BY s.fecha_viaje DESC");
        return $stmt->fetchAll();
    }

    public function obtenerPorId($id) {
        $stmt = $this->db->prepare("SELECT s.*, u.nombre as usuario_nombre, p.nombre as destino_nombre 
            FROM solicitudes s 
            LEFT JOIN usuarios u ON s.usuario_id = u.id 
            LEFT JOIN puntos_destino p ON s.punto_destino_id = p.id 
            WHERE s.id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    public function actualizarEstado($id, $estado) {
        $stmt = $this->db->prepare("UPDATE solicitudes SET estado = :estado WHERE id = :id");
        return $stmt->execute(['estado' => $estado, 'id' => $id]);
    }
}
