<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><?= (isset($_SESSION['rol']) && $_SESSION['rol'] === 'admin') ? 'Todas las Solicitudes' : 'Historial de Mis Solicitudes' ?></h2>
    <a href="/ChapaTuAuto/public/index.php?url=solicitudes/crear" class="btn btn-primary fw-bold shadow-sm">
        + Nueva Solicitud
    </a>
</div>

<div class="table-responsive">
    <table class="table table-hover table-striped shadow-sm bg-white rounded">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <?php if (isset($_SESSION['rol']) && $_SESSION['rol'] === 'admin'): ?>
                <th>Usuario</th>
                <?php endif; ?>
                <th>Fecha Viaje</th>
                <th>Destino</th>
                <th>Asientos</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($solicitudes as $s): ?>
            <tr>
                <td><?= $s['id'] ?></td>
                <?php if (isset($_SESSION['rol']) && $_SESSION['rol'] === 'admin'): ?>
                <td><?= htmlspecialchars($s['usuario_nombre'] ?? 'Desconocido') ?></td>
                <?php endif; ?>
                <td><?= htmlspecialchars(date('d/m/Y H:i', strtotime($s['fecha_viaje']))) ?></td>
                <td><?= htmlspecialchars($s['destino_nombre'] ?? 'N/A') ?></td>
                <td><?= $s['asientos_requeridos'] ?></td>
                <td>
                    <?php 
                        $badgeClass = 'bg-secondary';
                        if ($s['estado'] === 'aprobada' || $s['estado'] === 'asignada') $badgeClass = 'bg-success';
                        if ($s['estado'] === 'cancelada') $badgeClass = 'bg-danger';
                        if ($s['estado'] === 'pendiente') $badgeClass = 'bg-warning text-dark';
                    ?>
                    <span class="badge <?= $badgeClass ?> fs-6"><?= strtoupper(htmlspecialchars($s['estado'])) ?></span>
                </td>
                <td>
                    <a href="/ChapaTuAuto/public/index.php?url=solicitudes/detalle/<?= $s['id'] ?>" class="btn btn-info btn-sm text-dark fw-bold">Ver Detalles</a>
                    <?php if ($s['estado'] !== 'cancelada'): ?>
                        <form action="/ChapaTuAuto/public/index.php?url=solicitudes/cancelar/<?= $s['id'] ?>" method="POST" class="d-inline" onsubmit="return confirm('¿Estás seguro de cancelar esta solicitud? Los asientos serán liberados.');">
                            <button type="submit" class="btn btn-outline-danger btn-sm fw-bold">Cancelar</button>
                        </form>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
            
            <?php if (empty($solicitudes)): ?>
            <tr>
                <td colspan="6" class="text-center py-4 text-muted">
                    No tienes ninguna solicitud en tu historial.
                </td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
