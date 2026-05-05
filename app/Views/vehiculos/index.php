<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Estado de la Flota en Tiempo Real</h2>
</div>

<div class="card mb-4 shadow-sm border-0 bg-light">
    <div class="card-body">
        <form method="GET" action="/ChapaTuAuto/public/index.php" class="row g-3 align-items-end">
            <input type="hidden" name="url" value="vehiculos">
            <div class="col-md-4">
                <label class="form-label fw-bold text-secondary">🗓️ Consultar disponibilidad para el día:</label>
                <input type="date" name="fecha" value="<?= htmlspecialchars($fecha) ?>" class="form-control" required>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100 fw-bold shadow-sm">Ver Estado</button>
            </div>
        </form>
    </div>
</div>

<div class="row">
    <?php foreach ($estadoVehiculos as $v): 
        $borderColor = 'success';
        if ($v['estado_texto'] === 'EN RUTA') {
            $borderColor = 'danger';
        } elseif ($v['estado_texto'] === 'ESPERANDO PASAJEROS') {
            $borderColor = 'warning';
        }
    ?>
        <div class="col-md-6 col-lg-4 col-xl-3 mb-4">
            <div class="card h-100 shadow-sm text-center border-<?= $borderColor ?>">
                <div class="card-header bg-dark text-white fw-bold fs-5">
                    🚗 <?= htmlspecialchars($v['placa'] ?? 'Sin placa') ?>
                </div>
                <div class="card-body d-flex flex-column justify-content-center">
                    <h1 class="display-3 fw-bold text-<?= $borderColor ?> mb-0">
                        <?= $v['asientos_disponibles'] ?>
                    </h1>
                    <span class="text-muted mb-3 fw-bold">de <?= $v['capacidad'] ?> asientos libres</span>
                    
                    <?php if ($v['destino_nombre']): ?>
                        <div class="mb-3 text-secondary fw-bold" style="font-size: 0.9rem;">
                            📍 Ruta: <span class="text-dark"><?= htmlspecialchars($v['destino_nombre']) ?></span>
                        </div>
                    <?php else: ?>
                        <div class="mb-3 text-muted" style="font-size: 0.9rem;">
                            📍 Sin ruta asignada
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($v['estado_texto'] === 'EN RUTA'): ?>
                        <span class="badge bg-danger fs-6 py-2 w-100 mt-auto shadow-sm">🔴 EN RUTA</span>
                    <?php elseif ($v['estado_texto'] === 'ESPERANDO PASAJEROS'): ?>
                        <span class="badge bg-warning text-dark fs-6 py-2 w-100 mt-auto shadow-sm">🟡 ESPERANDO PASAJEROS</span>
                    <?php else: ?>
                        <span class="badge bg-success fs-6 py-2 w-100 mt-auto shadow-sm">🟢 DISPONIBLE</span>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>
