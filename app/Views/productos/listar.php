<?= view('templates/header') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="brand-font mb-0">Gestión de Productos</h2>
    <a href="<?= base_url('productos/crear') ?>" class="btn btn-lotus">+ Nuevo Producto</a>
</div>

<div class="card card-lotus">
    <div class="card-body">
        <table class="table table-hover align-middle text-center">
            <thead>
                <tr>
                    <th>Código</th>
                    <th>Nombre</th>
                    <th>Categoría</th>
                    <th>Precio</th>
                    <th>Stock</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($productos as $producto): ?>
                <tr>
                    <td><?= esc($producto['codigo']) ?></td>
                    <td><?= esc($producto['nombre']) ?></td>
                    <td><?= esc($producto['categoria_nombre']) ?></td>
                    <td>Q<?= number_format($producto['precio'], 2) ?></td>
                    <td><?= esc($producto['stock']) ?></td>
                    <td>
                        <?php if ($producto['estado'] === 'Disponible'): ?>
                            <span class="badge bg-success">Disponible</span>
                        <?php else: ?>
                            <span class="badge bg-danger">Agotado</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="<?= base_url('productos/editar/' . $producto['id_producto']) ?>" class="btn btn-warning btn-sm">Editar</a>
                        <a href="<?= base_url('productos/eliminar/' . $producto['id_producto']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Seguro que deseas eliminar este producto?');">Eliminar</a>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($productos)): ?>
                <tr><td colspan="7" class="text-muted py-4">No hay productos registrados todavía.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= view('templates/footer') ?>
