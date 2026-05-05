<?php
session_start();

class SolicitudController {
    private $solicitudModel;
    private $puntoDestinoModel;
    private $horarioService;
    private $vehiculoModel;
    
    public function __construct() {
        $this->solicitudModel = new Solicitud();
        $this->puntoDestinoModel = new PuntoDestino();
        $this->horarioService = new HorarioService();
        $this->vehiculoModel = new Vehiculo();
    }

    public function index() {
        if (!isset($_SESSION['usuario_id'])) exit(header('Location: /ChapaTuAuto/public/index.php?url=auth/login'));
        
        if (isset($_SESSION['rol']) && $_SESSION['rol'] === 'admin') {
            $solicitudes = $this->solicitudModel->obtenerTodos();
        } else {
            $solicitudes = $this->solicitudModel->obtenerPorUsuario($_SESSION['usuario_id']); 
        }

        ob_start();
        require '../app/Views/solicitudes/index.php';
        $content = ob_get_clean();
        require '../app/Views/layouts/main.php';
    }

    public function crear() {
        if (!isset($_SESSION['usuario_id'])) exit(header('Location: /ChapaTuAuto/public/index.php?url=auth/login'));

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $punto_destino_id = $_POST['punto_destino_id'];
            $asientos = (int) $_POST['asientos_requeridos'];
            $fecha_viaje_input = $_POST['fecha_viaje'];
            $acepta_split = isset($_POST['permitir_split']) || isset($_POST['confirmar_split']);
            
            // Validar horario
            $validacion = $this->horarioService->procesarHorario($fecha_viaje_input);
            $fecha_viaje_final = $validacion['fecha_viaje'];
            
            // Verificar disponibilidad total y máxima por auto (compatibles con la ruta)
            $capacidadService = new CapacidadService();
            $vehiculos = $this->vehiculoModel->obtenerTodos();
            
            require_once '../app/Models/Asignacion.php';
            $asignacionModel = new Asignacion();
            $fecha_para_asignacion = substr($fecha_viaje_final, 0, 10);
            
            $max_espacio_un_vehiculo = 0;
            $espacio_total = 0;
            
            foreach ($vehiculos as $v) {
                $destinoVehiculo = $asignacionModel->obtenerDestinoPorVehiculoYFecha($v['id'], $fecha_para_asignacion);
                if ($destinoVehiculo && $destinoVehiculo['punto_destino_id'] != $punto_destino_id) {
                    continue; // Ignorar vehículos asignados a otra ruta
                }
                
                $disp = $capacidadService->getAsientosDisponibles($v['id'], $fecha_para_asignacion);
                $espacio_total += $disp;
                if ($disp > $max_espacio_un_vehiculo) {
                    $max_espacio_un_vehiculo = $disp;
                }
            }
            
            if ($asientos > $espacio_total) {
                $_SESSION['flash_error'] = 'VEHÍCULO LLENO. No hay suficientes asientos en total (' . $espacio_total . ' disponibles).';
            } elseif ($asientos > $max_espacio_un_vehiculo && !$acepta_split) {
                $_SESSION['flash_error'] = 'No hay un solo auto con ' . $asientos . ' lugares contiguos para tu ruta. Si deseas viajar, marca la casilla "Acepto dividir mi grupo" antes de solicitar.';
            } else {
                $solicitud_id = $this->solicitudModel->crear($_SESSION['usuario_id'], $punto_destino_id, $fecha_viaje_final, $asientos, 'pendiente');
                
                // Asignar automáticamente el vehículo al terminar la solicitud
                $asignacion = new AsignacionController();
                $asignacion->asignarSolicitud($solicitud_id, $acepta_split);
                
                if (!$validacion['valido']) {
                    $_SESSION['flash_warning'] = $validacion['mensaje'];
                }
                header('Location: /ChapaTuAuto/public/index.php?url=solicitudes');
                exit;
            }
        }

        $destinos = $this->puntoDestinoModel->obtenerTodos();
        ob_start();
        require '../app/Views/solicitudes/crear.php';
        $content = ob_get_clean();
        require '../app/Views/layouts/main.php';
    }

    public function detalle($id = null) {
        if (!isset($_SESSION['usuario_id'])) exit(header('Location: /ChapaTuAuto/public/index.php?url=auth/login'));
        if (!$id) {
            header('Location: /ChapaTuAuto/public/index.php?url=solicitudes');
            exit;
        }
        
        $solicitud = $this->solicitudModel->obtenerPorId($id);
        
        require_once '../app/Models/Asignacion.php';
        $asignacionModel = new Asignacion();
        $asignaciones = $asignacionModel->obtenerPorSolicitud($id);
        
        $capacidadService = new CapacidadService();
        $fecha = substr($solicitud['fecha_viaje'], 0, 10);
        foreach ($asignaciones as &$a) {
            $a['asientos_libres_totales'] = $capacidadService->getAsientosDisponibles($a['vehiculo_id'], $fecha);
        }
        
        ob_start();
        require '../app/Views/solicitudes/detalle.php';
        $content = ob_get_clean();
        require '../app/Views/layouts/main.php';
    }

    public function cancelar($id) {
        if (!isset($_SESSION['usuario_id'])) exit(header('Location: /ChapaTuAuto/public/index.php?url=auth/login'));
        
        $solicitud = $this->solicitudModel->obtenerPorId($id);
        
        if ($solicitud && ($solicitud['usuario_id'] == $_SESSION['usuario_id'] || (isset($_SESSION['rol']) && $_SESSION['rol'] === 'admin'))) {
            if ($solicitud['estado'] !== 'cancelada') {
                $this->solicitudModel->actualizarEstado($id, 'cancelada');
                require_once '../app/Models/Asignacion.php';
                $asignacionModel = new Asignacion();
                $asignacionModel->cancelarPorSolicitud($id);
                $_SESSION['flash_success'] = 'Solicitud cancelada correctamente. Los asientos han sido liberados.';
            }
        }
        
        header('Location: /ChapaTuAuto/public/index.php?url=solicitudes');
        exit;
    }
}
