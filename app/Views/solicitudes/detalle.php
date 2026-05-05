<h2>Detalle de Solicitud #<?= $solicitud['id'] ?></h2>
<ul>
    <li><strong>Usuario:</strong> <?= htmlspecialchars($solicitud['usuario_nombre'] ?? 'N/A') ?></li>
    <li><strong>Destino:</strong> <?= htmlspecialchars($solicitud['destino_nombre'] ?? 'N/A') ?></li>
    <li><strong>Fecha y Hora de Solicitud:</strong> <?= $solicitud['fecha_solicitud'] ?></li>
    <li><strong>Fecha y Hora del Viaje (Programada):</strong> <?= $solicitud['fecha_viaje'] ?></li>
    <li><strong>Asientos Requeridos:</strong> <?= $solicitud['asientos_requeridos'] ?></li>
    <li><strong>Estado:</strong> <?= htmlspecialchars($solicitud['estado']) ?></li>
</ul>

<?php if (!empty($asignaciones)): ?>
    <h3 class="mt-4 mb-3 text-secondary">🚗 Distribución en Vehículos Asignados</h3>
    <div class="row">
        <?php foreach ($asignaciones as $a): ?>
            <div class="col-md-6 col-lg-4 mb-3">
                <div class="card border-primary shadow-sm h-100">
                    <div class="card-body">
                        <h5 class="card-title text-primary fw-bold mb-3">
                            Placa: <?= htmlspecialchars($a['placa']) ?>
                        </h5>
                        <p class="card-text mb-2">
                            <strong>Tus lugares:</strong> 
                            <span class="badge bg-dark fs-6"><?= $a['asientos_asignados'] ?> pasajero(s)</span>
                        </p>
                        <hr>
                        <div class="card-text">
                            <span class="d-block mb-1 text-muted small fw-bold">ESTADO ACTUAL DEL AUTO:</span>
                            <?php if ($a['asientos_libres_totales'] == 0): ?>
                                <span class="badge bg-danger fs-6 w-100 py-2">🔴 Lleno (0 libres)</span>
                            <?php else: ?>
                                <span class="badge bg-success fs-6 w-100 py-2">🟢 <?= $a['asientos_libres_totales'] ?> lugar(es) libre(s)</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<a href="/ChapaTuAuto/public/index.php?url=solicitudes" class="btn btn-secondary">Volver</a>

<?php if ($solicitud['estado'] !== 'cancelada'): ?>
    <form action="/ChapaTuAuto/public/index.php?url=solicitudes/cancelar/<?= $solicitud['id'] ?>" method="POST" class="d-inline float-end" onsubmit="return confirm('¿Estás seguro de cancelar esta solicitud? Se liberarán los asientos asignados.');">
        <button type="submit" class="btn btn-danger fw-bold">❌ Cancelar Solicitud</button>
    </form>
<?php endif; ?>
