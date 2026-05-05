USE chapatu_auto;

-- Adaptar solicitudes a la lógica nueva
ALTER TABLE solicitudes CHANGE cantidad_asientos asientos_requeridos INT(11) NOT NULL;
ALTER TABLE solicitudes MODIFY fecha_solicitud DATETIME NOT NULL;
ALTER TABLE solicitudes MODIFY hora_solicitud TIME NULL;
ALTER TABLE solicitudes MODIFY atiende_siguiente_dia TINYINT(1) NULL;
ALTER TABLE solicitudes ADD fecha_viaje DATETIME NULL AFTER fecha_solicitud;

-- Asegurar que estado incluya 'aprobada' que es lo que el código actual espera
ALTER TABLE solicitudes MODIFY estado ENUM('pendiente','asignada','rechazada','completada','aprobada') DEFAULT 'pendiente';

-- Asignar una fecha_viaje a los registros antiguos para no romper nada
UPDATE solicitudes SET fecha_viaje = fecha_solicitud WHERE fecha_viaje IS NULL;

-- Adaptar asignaciones para que fecha_viaje no sea obligatoria al crear, ya que mi código no la pasa
ALTER TABLE asignaciones MODIFY fecha_viaje DATE NULL;
