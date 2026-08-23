<?= view('templates/header') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="brand-font mb-0">Gestión de Categorías</h2>
    <a href="<?= base_url('categorias/crear') ?>" class="btn btn-lotus">+ Nueva Categoría</a>
</div>

<div class="card card-lotus">
    <div class="card-body">
        <table class="table table-hover align-middle text-center">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Descripción</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($categorias as $categoria): ?>
                <tr>
                    <td><?= $categoria['id_categoria'] ?></td>
                    <td><?= esc($categoria['nombre']) ?></td>
                    <td><?= esc($categoria['descripcion']) ?></td>
                    <td>
                        <a href="<?= base_url('categorias/editar/' . $categoria['id_categoria']) ?>" class="btn btn-warning btn-sm">Editar</a>
                        <a href="<?= base_url('categorias/eliminar/' . $categoria['id_categoria']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Seguro que deseas eliminar esta categoría?');">Eliminar</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?= view('templates/footer') ?>
