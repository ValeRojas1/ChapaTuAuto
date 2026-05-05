<?php
// app/Services/AsignacionService.php

class AsignacionService {
    
    const MAX_CAPACIDAD = 4;

    /**
     * Asigna asientos para una solicitud, 
     * distribuyendo en múltiples vehículos si es necesario (con confirmación del usuario).
     */
    public function asignarSolicitud(int $solicitudId, int $cantidadAsientos, string $fechaViaje, bool $aceptarSplit = false): array {
        
        // 1. Buscar vehículos con espacio disponible
        $vehiculosDisponibles = $this->getVehiculosConEspacio($fechaViaje);
        
        if (empty($vehiculosDisponibles)) {
            return ['exito' => false, 'mensaje' => 'No hay vehículos disponibles para esa fecha.'];
        }

        $asientosRestantes = $cantidadAsientos;
        $asignacionesCreadas = [];

        foreach ($vehiculosDisponibles as $vehiculo) {
            if ($asientosRestantes <= 0) break;

            $espacioEnVehiculo = self::MAX_CAPACIDAD - $vehiculo['asientos_ocupados'];

            if ($espacioEnVehiculo <= 0) continue;

            // ¿Cabe todo en este vehículo?
            if ($espacioEnVehiculo >= $asientosRestantes) {
                $asignacionesCreadas[] = [
                    'vehiculo_id' => $vehiculo['id'],
                    'asientos'    => $asientosRestantes
                ];
                $asientosRestantes = 0;

            } else {
                // No cabe todo — preguntar al usuario si acepta split
                if (!$aceptarSplit) {
                    return [
                        'exito'         => false,
                        'requiere_split' => true,
                        'mensaje'       => "Solo hay $espacioEnVehiculo asiento(s) libre(s) en el vehículo {$vehiculo['placa']}. ¿Deseas dividir tu solicitud entre varios vehículos?",
                        'vehiculo_placa' => $vehiculo['placa']
                    ];
                }
                // El usuario aceptó el split
                $asignacionesCreadas[] = [
                    'vehiculo_id' => $vehiculo['id'],
                    'asientos'    => $espacioEnVehiculo
                ];
                $asientosRestantes -= $espacioEnVehiculo;
            }
        }

        if ($asientosRestantes > 0) {
            return ['exito' => false, 'mensaje' => "Vehículo lleno. No hay suficiente espacio para {$asientosRestantes} asiento(s) adicional(es)."];
        }

        // Guardar las asignaciones en BD
        foreach ($asignacionesCreadas as $a) {
            $this->guardarAsignacion($solicitudId, $a['vehiculo_id'], $a['asientos'], $fechaViaje);
        }

        return ['exito' => true, 'asignaciones' => $asignacionesCreadas, 'mensaje' => 'Solicitud asignada correctamente.'];
    }

    private function getVehiculosConEspacio(string $fecha): array {
        // Consulta a BD: vehiculos con sum(asientos_asignados) < 4
        // retorna array de vehículos con campo 'asientos_ocupados'
    }

    private function guardarAsignacion(int $solicitudId, int $vehiculoId, int $asientos, string $fecha): void {
        // INSERT INTO asignaciones ...
    }
}