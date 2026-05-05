<h2>Asignación de Solicitudes</h2>
<p>Aquí puede asignar las solicitudes pendientes a los vehículos disponibles.</p>

<table>
    <tr>
        <th>ID Solicitud</th>
        <th>Fecha Viaje</th>
        <th>Asientos Req.</th>
        <th>Usuario</th>
        <th>Acción</th>
    </tr>
    <?php foreach ($solicitudes as $s): ?>
    <tr>
        <td><?= $s['id'] ?></td>
        <td><?= $s['fecha_viaje'] ?></td>
        <td><?= $s['asientos_requeridos'] ?></td>
        <td><?= htmlspecialchars($s['usuario_nombre']) ?></td>
        <td>
            <form method="POST" action="/ChapaTuAuto/public/index.php?url=asignaciones/index" style="margin:0;">
                <input type="hidden" name="solicitud_id" value="<?= $s['id'] ?>">
                <button type="submit" class="btn" style="background-color: #28a745;">Asignar Vehículo(s)</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
    <?php if (empty($solicitudes)): ?>
    <tr><td colspan="5">No hay solicitudes pendientes.</td></tr>
    <?php endif; ?>
</table>
