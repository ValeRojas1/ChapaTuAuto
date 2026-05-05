<?php
class Asignacion {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function crear($solicitud_id, $vehiculo_id, $asientos_asignados) {
        $stmt = $this->db->prepare("INSERT INTO asignaciones (solicitud_id, vehiculo_id, asientos_asignados) VALUES (:solicitud_id, :vehiculo_id, :asientos_asignados)");
        $stmt->execute([
            'solicitud_id' => $solicitud_id,
            'vehiculo_id' => $vehiculo_id,
            'asientos_asignados' => $asientos_asignados
        ]);
        return $this->db->lastInsertId();
    }

    public function obtenerPorVehiculoYFecha($vehiculo_id, $fecha_viaje) {
        $stmt = $this->db->prepare("
            SELECT SUM(a.asientos_asignados) as total_ocupados 
            FROM asignaciones a
            JOIN solicitudes s ON a.solicitud_id = s.id
            WHERE a.vehiculo_id = :vehiculo_id 
              AND DATE(s.fecha_viaje) = DATE(:fecha_viaje)
              AND a.estado != 'cancelada'
              AND s.estado != 'cancelada'
        ");
        $stmt->execute(['vehiculo_id' => $vehiculo_id, 'fecha_viaje' => $fecha_viaje]);
        $row = $stmt->fetch();
        return $row['total_ocupados'] ? (int) $row['total_ocupados'] : 0;
    }

    public function obtenerDestinoPorVehiculoYFecha($vehiculo_id, $fecha_viaje) {
        $stmt = $this->db->prepare("
            SELECT s.punto_destino_id, p.nombre as destino_nombre
            FROM asignaciones a
            JOIN solicitudes s ON a.solicitud_id = s.id
            JOIN puntos_destino p ON s.punto_destino_id = p.id
            WHERE a.vehiculo_id = :vehiculo_id 
              AND DATE(s.fecha_viaje) = DATE(:fecha_viaje)
              AND a.estado != 'cancelada'
              AND s.estado != 'cancelada'
            LIMIT 1
        ");
        $stmt->execute(['vehiculo_id' => $vehiculo_id, 'fecha_viaje' => $fecha_viaje]);
        return $stmt->fetch();
    }

    public function obtenerPorSolicitud($solicitud_id) {
        $stmt = $this->db->prepare("
            SELECT a.*, v.placa 
            FROM asignaciones a
            JOIN vehiculos v ON a.vehiculo_id = v.id
            WHERE a.solicitud_id = :solicitud_id
        ");
        $stmt->execute(['solicitud_id' => $solicitud_id]);
        return $stmt->fetchAll();
    }

    public function cancelarPorSolicitud($solicitud_id) {
        $stmt = $this->db->prepare("UPDATE asignaciones SET estado = 'cancelada' WHERE solicitud_id = :solicitud_id");
        $stmt->execute(['solicitud_id' => $solicitud_id]);
    }
}
