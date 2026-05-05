<?php

class CapacidadService {
    private $asignacionModel;
    
    public function __construct() {
        $this->asignacionModel = new Asignacion();
    }
    
    /**
     * Devuelve la cantidad de asientos disponibles en un vehículo para una fecha específica.
     */
    public function getAsientosDisponibles(int $vehiculoId, string $fechaViaje): int {
        $appConfig = require __DIR__ . '/../../config/app.php';
        $maxPasajeros = $appConfig['MAX_PASAJEROS_POR_VEHICULO'] ?? 4;
        
        $asientosOcupados = $this->asignacionModel->obtenerPorVehiculoYFecha($vehiculoId, $fechaViaje);
        $disponibles = $maxPasajeros - $asientosOcupados;
        
        return $disponibles > 0 ? $disponibles : 0;
    }
    
    /**
     * Verifica si hay espacio suficiente para la cantidad de asientos requeridos.
     */
    public function puedeAtenderSolicitud(int $vehiculoId, string $fechaViaje, int $asientosRequeridos): bool {
        return $asientosRequeridos <= $this->getAsientosDisponibles($vehiculoId, $fechaViaje);
    }
}
