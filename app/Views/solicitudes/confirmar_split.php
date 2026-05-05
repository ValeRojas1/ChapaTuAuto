<h2>Confirmar División de Pasajeros</h2>
<div class="alert alert-warning">
    No hay un solo vehículo con <strong><?= $asientos ?></strong> asientos disponibles para la fecha indicada.
    <br>Sin embargo, hay asientos repartidos en varios vehículos. ¿Desea dividir a los pasajeros de la siguiente manera?
</div>

<div class="card mb-4 shadow-sm border-warning">
    <div class="card-header bg-warning text-dark fw-bold">
        Distribución Propuesta
    </div>
    <ul class="list-group list-group-flush">
        <?php foreach($distribucion_propuesta as $dist): ?>
        <li class="list-group-item d-flex justify-content-between align-items-center">
            Vehículo: <?= htmlspecialchars($dist['placa']) ?>
            <span class="badge bg-secondary rounded-pill"><?= $dist['asientos'] ?> asiento(s)</span>
        </li>
        <?php endforeach; ?>
    </ul>
</div>

<form method="POST" action="/ChapaTuAuto/public/index.php?url=solicitudes/crear">
    <input type="hidden" name="punto_destino_id" value="<?= htmlspecialchars($punto_destino_id) ?>">
    <input type="hidden" name="fecha_viaje" value="<?= htmlspecialchars($fecha_viaje_input) ?>">
    <input type="hidden" name="asientos_requeridos" value="<?= htmlspecialchars($asientos) ?>">
    <input type="hidden" name="confirmar_split" value="1">
    
    <button type="submit" class="btn" style="background-color: #28a745;">Sí, dividir pasajeros</button>
    <a href="/ChapaTuAuto/public/index.php?url=solicitudes/crear" class="btn" style="background-color: #6c757d;">No, cancelar</a>
</form>
