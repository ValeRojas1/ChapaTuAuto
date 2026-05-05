<h2>Estado de Vehículos</h2>
<form method="GET" action="/ChapaTuAuto/public/index.php">
    <input type="hidden" name="url" value="vehiculos/estado">
    <div class="form-group" style="display:flex; gap:10px; align-items: flex-end;">
        <div>
            <label>Fecha de consulta:</label>
            <input type="date" name="fecha" value="<?= htmlspecialchars($fecha) ?>" required>
        </div>
        <button type="submit" class="btn">Consultar</button>
    </div>
</form>

<table>
    <tr>
        <th>ID</th>
        <th>Placa</th>
        <th>Asientos Disponibles</th>
        <th>Estado</th>
    </tr>
    <?php foreach ($estadoVehiculos as $v): ?>
    <tr>
        <td><?= $v['id'] ?></td>
        <td><?= htmlspecialchars($v['placa'] ?? 'Sin placa') ?></td>
        <td><?= $v['asientos_disponibles'] ?> / <?= $v['capacidad'] ?></td>
        <td style="color: <?= $v['asientos_disponibles'] == 0 ? 'red' : 'green' ?>; font-weight: bold;">
            <?= $v['estado_texto'] ?>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
