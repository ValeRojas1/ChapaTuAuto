<div class="row mb-4 align-items-center">
    <div class="col-md-8">
        <h2>Dashboard Resumen</h2>
        <p class="text-muted">Vista general del sistema de transporte de la institución.</p>
    </div>
    <div class="col-md-4 text-md-end mt-3 mt-md-0">
        <a href="/ChapaTuAuto/public/index.php?url=solicitudes/crear" class="btn btn-primary btn-lg shadow fw-bold">
            🚗 Solicitar Transporte
        </a>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-4">
        <div class="card text-white bg-primary mb-3">
            <div class="card-body">
                <h5 class="card-title">Solicitudes Pendientes</h5>
                <p class="card-text display-4"><?= $pendientes ?></p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-success mb-3">
            <div class="card-body">
                <h5 class="card-title">Vehículos Libres (Hoy)</h5>
                <p class="card-text display-4"><?= $libres ?> / <?= $totalVehiculos ?></p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-warning mb-3">
            <div class="card-body">
                <h5 class="card-title">Vehículos Ocupados</h5>
                <p class="card-text display-4"><?= $ocupados ?></p>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-dark text-white">Destinos Más Solicitados</div>
            <ul class="list-group list-group-flush">
                <?php foreach ($destinosPopulares as $d): ?>
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <?= htmlspecialchars($d['nombre']) ?>
                    <span class="badge bg-primary rounded-pill"><?= $d['cantidad'] ?> viajes</span>
                </li>
                <?php endforeach; ?>
                <?php if(empty($destinosPopulares)): ?>
                <li class="list-group-item">Aún no hay solicitudes registradas.</li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</div>
