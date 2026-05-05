<?php
session_start();

class VehiculoController {
    private $vehiculoModel;
    private $capacidadService;

    public function __construct() {
        $this->vehiculoModel = new Vehiculo();
        $this->capacidadService = new CapacidadService();
    }

    public function index() {
        if (!isset($_SESSION['usuario_id'])) exit(header('Location: /ChapaTuAuto/public/index.php?url=auth/login'));
        if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
            $_SESSION['flash_error'] = 'Acceso denegado. Requiere rol de administrador.';
            exit(header('Location: /ChapaTuAuto/public/index.php?url=solicitudes'));
        }

        $fecha = $_GET['fecha'] ?? date('Y-m-d');
        $vehiculos = $this->vehiculoModel->obtenerTodos();
        require_once '../app/Models/Asignacion.php';
        $asignacionModel = new Asignacion();
        
        $estadoVehiculos = [];
        
        foreach ($vehiculos as $v) {
            $disponibles = $this->capacidadService->getAsientosDisponibles($v['id'], $fecha);
            $destinoVehiculo = $asignacionModel->obtenerDestinoPorVehiculoYFecha($v['id'], $fecha);
            
            $v['asientos_disponibles'] = $disponibles;
            $v['destino_nombre'] = $destinoVehiculo ? $destinoVehiculo['destino_nombre'] : null;
            
            if ($disponibles === 0) {
                $v['estado_texto'] = 'EN RUTA';
            } elseif ($disponibles < $v['capacidad'] && $disponibles > 0) {
                $v['estado_texto'] = 'ESPERANDO PASAJEROS';
            } else {
                $v['estado_texto'] = 'DISPONIBLE';
            }
            
            $estadoVehiculos[] = $v;
        }

        ob_start();
        require '../app/Views/vehiculos/index.php';
        $content = ob_get_clean();
        require '../app/Views/layouts/main.php';
    }

    public function estado() {
        if (!isset($_SESSION['usuario_id'])) exit(header('Location: /ChapaTuAuto/public/index.php?url=auth/login'));
        if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
            $_SESSION['flash_error'] = 'Acceso denegado. Requiere rol de administrador.';
            exit(header('Location: /ChapaTuAuto/public/index.php?url=solicitudes'));
        }

        $fecha = $_GET['fecha'] ?? date('Y-m-d');
        $vehiculos = $this->vehiculoModel->obtenerTodos();
        $estadoVehiculos = [];
        
        foreach ($vehiculos as $v) {
            $disponibles = $this->capacidadService->getAsientosDisponibles($v['id'], $fecha);
            $v['asientos_disponibles'] = $disponibles;
            $v['estado_texto'] = ($disponibles === 0) ? 'VEHÍCULO LLENO' : 'DISPONIBLE';
            $estadoVehiculos[] = $v;
        }

        ob_start();
        require '../app/Views/vehiculos/estado.php';
        $content = ob_get_clean();
        require '../app/Views/layouts/main.php';
    }
}
