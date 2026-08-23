<?= view('templates/header') ?>

<div class="page-header-card">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <div class="eyebrow">Gestión</div>
            <h2><?= session()->get('rol') === 'Admin' ? 'Clientes' : 'Usuarios' ?></h2>
        </div>
        <a href="<?= base_url('usuarios/crear') ?>" class="btn btn-lotus">+ Nuevo</a>
    </div>
</div>

<div class="card-lotus p-3">
    <div class="table-responsive">
        <table class="table table-hover align-middle text-center mb-0">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Correo</th>
                    <th>Teléfono</th>
                    <th>Rol</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($usuarios as $usuario): ?>
                    <tr>
                        <td><?= esc($usuario['id_usuario']) ?></td>
                        <td><?= esc($usuario['nombre']) ?></td>
                        <td><?= esc($usuario['correo']) ?></td>
                        <td><?= esc($usuario['telefono'] ?? '—') ?></td>
                        <td>
                            <span class="badge rounded-pill bg-light text-dark border">
                                <?= esc($usuario['rol_nombre']) ?>
                            </span>
                        </td>
                        <td>
                            <?php if (($usuario['estado'] ?? 1) == 1): ?>
                                <span class="badge bg-success">Activo</span>
                            <?php else: ?>
                                <span class="badge bg-danger">Inactivo</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="d-flex justify-content-center gap-2 flex-wrap">
                                <a href="<?= base_url('usuarios/editar/' . $usuario['id_usuario']) ?>" class="btn btn-warning btn-sm">Editar</a>
                                <a href="<?= base_url('usuarios/eliminar/' . $usuario['id_usuario']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Seguro que deseas desactivar este usuario?');">Eliminar</a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>

                <?php if (empty($usuarios)): ?>
                    <tr>
                        <td colspan="7" class="text-muted py-4">No hay usuarios registrados.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= view('templates/footer') ?>
