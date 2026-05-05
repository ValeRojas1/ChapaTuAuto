<?php

class HorarioService {
    /**
     * Valida si una fecha y hora está dentro del horario de 8am a 4pm.
     * Si no lo está, retorna la fecha reprogramada (ej. día siguiente).
     */
    public function procesarHorario(string $fechaHoraSolicitud): array {
        $appConfig = require __DIR__ . '/../../config/app.php';
        
        $horaInicioStr = $appConfig['HORA_INICIO'] ?? '08:00:00';
        $horaFinStr = $appConfig['HORA_FIN'] ?? '16:00:00';
        
        $timestamp = strtotime($fechaHoraSolicitud);
        $horaSolicitud = date('H:i:s', $timestamp);
        $fechaActual = date('Y-m-d', $timestamp);
        
        // Si está en horario (8:00 - 16:00)
        if ($horaSolicitud >= $horaInicioStr && $horaSolicitud <= $horaFinStr) {
            return [
                'valido' => true,
                'fecha_viaje' => date('Y-m-d H:i:s', $timestamp)
            ];
        }
        
        // Si es antes de las 8:00am, se atiende hoy a las 8:00am
        if ($horaSolicitud < $horaInicioStr) {
            $nuevaFecha = $fechaActual . ' ' . $horaInicioStr;
            $mensaje = 'Solicitud recibida antes del horario. Programada para hoy a las ' . $horaInicioStr;
        } else {
            // Si es después de las 4:00pm, se atiende al día siguiente a las 8:00am
            $diaSiguiente = date('Y-m-d', strtotime('+1 day', $timestamp));
            $nuevaFecha = $diaSiguiente . ' ' . $horaInicioStr;
            $mensaje = 'Solicitud fuera de horario (después de 4 PM). Programada para el día siguiente a las ' . $horaInicioStr;
        }
        
        return [
            'valido' => false,
            'fecha_viaje' => $nuevaFecha,
            'mensaje' => $mensaje
        ];
    }
}
