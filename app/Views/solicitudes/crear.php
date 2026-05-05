<h2>Registrar Solicitud de Transporte</h2>
<div class="card shadow-sm mt-4">
    <div class="card-body">
        <form id="form-solicitud" method="POST" action="/ChapaTuAuto/public/index.php?url=solicitudes/crear">
            <div class="mb-3">
                <label class="form-label fw-bold">📍 Destino</label>
                <select class="form-select" name="punto_destino_id" required>
                    <option value="">-- Seleccione un destino --</option>
                    <?php foreach ($destinos as $d): ?>
                        <option value="<?= $d['id'] ?>"><?= htmlspecialchars($d['nombre']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">🗓️ Fecha y Hora del Viaje</label>
                <input type="datetime-local" class="form-control" name="fecha_viaje" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">👥 Asientos Requeridos</label>
                <input type="number" class="form-control" name="asientos_requeridos" min="1" max="4" required>
            </div>
            
            <div class="form-check mb-4 p-3 bg-light border rounded">
                <input class="form-check-input ms-1" type="checkbox" name="permitir_split" id="permitir_split" value="1">
                <label class="form-check-label ms-2 fw-bold text-primary" for="permitir_split">
                    Acepto que mi grupo sea dividido en diferentes autos si es necesario para completar lugares y salir más rápido.
                </label>
            </div>
            
            <button type="submit" class="btn btn-primary w-100 fw-bold">Registrar Solicitud</button>
        </form>
    </div>
</div>
