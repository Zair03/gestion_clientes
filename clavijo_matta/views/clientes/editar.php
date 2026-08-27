<h2>Editar Cliente</h2>

<form method="POST" action="index.php?action=editar">
    <input type="hidden" name="id_cliente" value="<?= $cliente['id_cliente'] ?>">
    <div class="mb-3">
        <label for="nombre" class="form-label">Nombre</label>
        <input type="text" class="form-control" id="nombre" name="nombre" value="<?= htmlspecialchars($cliente['nombre']) ?>" required>
    </div>
    <div class="mb-3">
        <label for="apellido" class="form-label">Apellido</label>
        <input type="text" class="form-control" id="apellido" name="apellido" value="<?= htmlspecialchars($cliente['apellido']) ?>" required>
    </div>
    <div class="mb-3">
        <label for="nro_dni" class="form-label">Nro DNI</label>
        <input type="text" class="form-control" id="nro_dni" name="nro_dni" value="<?= htmlspecialchars($cliente['nro_dni']) ?>" maxlength="8" required>
    </div>
    <button type="submit" class="btn btn-primary">Actualizar</button>
    <a href="index.php" class="btn btn-secondary">Cancelar</a>
</form>