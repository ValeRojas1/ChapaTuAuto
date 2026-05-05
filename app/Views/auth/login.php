<h2>Iniciar Sesión</h2>
<form method="POST" action="/ChapaTuAuto/public/index.php?url=auth/login">
    <div class="form-group">
        <label>Seleccionar Usuario (Simulación de login)</label>
        <select name="usuario_id" required>
            <option value="">-- Seleccione un trabajador --</option>
            <?php foreach ($usuarios as $u): ?>
                <option value="<?= $u['id'] ?>"><?= htmlspecialchars($u['nombre']) ?> (<?= htmlspecialchars($u['rol'] ?? 'trabajador') ?>)</option>
            <?php endforeach; ?>
        </select>
    </div>
    <button type="submit" class="btn">Ingresar</button>
</form>
