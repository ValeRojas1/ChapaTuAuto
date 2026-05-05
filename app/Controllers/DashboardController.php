<?php
session_start();

class DashboardController {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function index() {
        if (!isset($_SESSION['usuario_id'])) exit(header('Location: /ChapaTuAuto/public/index.php?url=auth/login'));
        if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
            $_SESSION['flash_error'] = 'Acceso denegado. Requiere rol de administrador.';
            exit(header('Location: /ChapaTuAuto/public/index.php?url=solicitudes'));
        }

        // 1. Solicitudes pendientes hoy
        $stmtPendientes = $this->db->query("SELECT COUNT(*) as total FROM solicitudes WHERE estado = 'pendiente'");
        $pendientes = $stmtPendientes->fetch()['total'];

        // 2. Vehículos libres/ocupados hoy
        $fechaHoy = date('Y-m-d');
        $stmtOcupados = $this->db->prepare("SELECT COUNT(DISTINCT vehiculo_id) as ocupados FROM asignaciones a JOIN solicitudes s ON a.solicitud_id = s.id WHERE DATE(s.fecha_viaje) = :fecha");
        $stmtOcupados->execute(['fecha' => $fechaHoy]);
        $ocupados = $stmtOcupados->fetch()['ocupados'];
        
        $totalVehiculos = 10;
        $libres = $totalVehiculos - $ocupados;

        // 3. Destinos más usados
        $stmtDestinos = $this->db->query("
            SELECT p.nombre, COUNT(s.id) as cantidad 
            FROM solicitudes s
            JOIN puntos_destino p ON s.punto_destino_id = p.id
            GROUP BY p.id
            ORDER BY cantidad DESC
            LIMIT 4
        ");
        $destinosPopulares = $stmtDestinos->fetchAll();

        ob_start();
        require '../app/Views/dashboard/index.php';
        $content = ob_get_clean();
        require '../app/Views/layouts/main.php';
    }
}
