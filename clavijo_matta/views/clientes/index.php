<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Listado de Clientes SENATI</h2>
    <a href="index.php?action=crear" class="btn btn-primary">Nuevo Cliente</a>
</div>

<table class="table table-striped table-bordered">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Apellido</th>
            <th>Nro_DNI</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($clientes as $cliente): ?>
        <tr>
            <td><?= $cliente['id_cliente'] ?></td>
            <td><?= htmlspecialchars($cliente['nombre']) ?></td>
            <td><?= htmlspecialchars($cliente['apellido']) ?></td>
            <td><?= htmlspecialchars($cliente['nro_dni']) ?></td>
            <td>
                <a href="index.php?action=editar&id=<?= $cliente['id_cliente'] ?>" class="btn btn-warning btn-sm">Editar</a>
                <a href="index.php?action=eliminar&id=<?= $cliente['id_cliente'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Está seguro de eliminar este cliente?')">Eliminar</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>