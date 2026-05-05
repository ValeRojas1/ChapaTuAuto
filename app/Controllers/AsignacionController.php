<?php
session_start();

class AsignacionController {
    private $solicitudModel;
    private $vehiculoModel;
    private $asignacionModel;
    private $capacidadService;

    public function __construct() {
        $this->solicitudModel = new Solicitud();
        $this->vehiculoModel = new Vehiculo();
        $this->asignacionModel = new Asignacion();
        $this->capacidadService = new CapacidadService();
    }

    public function index() {
        if (!isset($_SESSION['usuario_id'])) exit(header('Location: /ChapaTuAuto/public/index.php?url=auth/login'));
        if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
            $_SESSION['flash_error'] = 'Acceso denegado. Requiere rol de administrador.';
            exit(header('Location: /ChapaTuAuto/public/index.php?url=solicitudes'));
        }

        $solicitudes = $this->solicitudModel->obtenerPendientes();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $solicitud_id = $_POST['solicitud_id'];
            $this->asignarSolicitud($solicitud_id);
            header('Location: /ChapaTuAuto/public/index.php?url=asignaciones');
            exit;
        }

        ob_start();
        require '../app/Views/asignaciones/index.php';
        $content = ob_get_clean();
        require '../app/Views/layouts/main.php';
    }

    public function asignarSolicitud($solicitud_id, $permitir_split = false) {
        $solicitud = $this->solicitudModel->obtenerPorId($solicitud_id);
        if (!$solicitud || $solicitud['estado'] !== 'pendiente') return;

        $asientos_restantes = (int) $solicitud['asientos_requeridos'];
        // Tomamos solo la parte de la fecha (YYYY-MM-DD) para la asignación diaria
        $fecha = substr($solicitud['fecha_viaje'], 0, 10);
        $punto_destino_id = $solicitud['punto_destino_id'];
        
        $vehiculos = $this->vehiculoModel->obtenerTodos();
        
        // Obtener solo los vehículos compatibles (vacíos o con la misma ruta) y con espacio
        $vehiculos_disp = [];
        foreach ($vehiculos as $v) {
            $destinoVehiculo = $this->asignacionModel->obtenerDestinoPorVehiculoYFecha($v['id'], $fecha);
            if ($destinoVehiculo && $destinoVehiculo['punto_destino_id'] != $punto_destino_id) continue;
            
            $disp = $this->capacidadService->getAsientosDisponibles($v['id'], $fecha);
            if ($disp > 0) {
                $v['disp'] = $disp;
                $vehiculos_disp[] = $v;
            }
        }
        
        // Ordenar vehículos: los que tienen menos asientos disponibles van primero.
        // Así logramos completar vehículos parcialmente llenos y enviarlos "EN RUTA".
        usort($vehiculos_disp, function($a, $b) {
            return $a['disp'] <=> $b['disp'];
        });
        
        // Si el usuario no permitió explícitamente dividir, buscamos un solo auto que tenga el espacio completo
        if (!$permitir_split) {
            foreach ($vehiculos_disp as $v) {
                if ($v['disp'] >= $asientos_restantes) {
                    $this->asignacionModel->crear($solicitud_id, $v['id'], $asientos_restantes);
                    $this->solicitudModel->actualizarEstado($solicitud_id, 'aprobada');
                    $_SESSION['flash_success'] = "Solicitud #$solicitud_id asignada completamente al Vehículo {$v['placa']}.";
                    return;
                }
            }
        }
        
        // Si llegamos aquí (porque permitió split, o porque no había un solo auto con espacio), dividimos
        $asignaciones = [];
        foreach ($vehiculos_disp as $v) {
            if ($asientos_restantes <= 0) break;
            
            $a_asignar = min($v['disp'], $asientos_restantes);
            $this->asignacionModel->crear($solicitud_id, $v['id'], $a_asignar);
            $asientos_restantes -= $a_asignar;
            $asignaciones[] = "Vehículo " . $v['placa'] . " ($a_asignar asientos)";
        }
        
        if ($asientos_restantes == 0) {
            $this->solicitudModel->actualizarEstado($solicitud_id, 'aprobada');
            $_SESSION['flash_success'] = "Solicitud #$solicitud_id procesada: " . implode(', ', $asignaciones);
        } else {
            $_SESSION['flash_error'] = "VEHÍCULO LLENO. No se pudo asignar completamente la solicitud #$solicitud_id.";
        }
    }
}
