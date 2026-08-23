<?= view('templates/header') ?>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card-lotus p-4">
            <div class="mb-4">
                <div class="eyebrow">Actualizar</div>
                <h2 class="mb-0">Editar usuario</h2>
            </div>

            <form action="<?= base_url('usuarios/actualizar') ?>" method="POST">
                <input type="hidden" name="id_usuario" value="<?= esc($usuario['id_usuario']) ?>">

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Nombre</label>
                        <input type="text" name="nombre" class="form-control" value="<?= esc($usuario['nombre']) ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Correo</label>
                        <input type="email" name="correo" class="form-control" value="<?= esc($usuario['correo']) ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Nueva contraseña</label>
                        <input type="password" name="contrasena" class="form-control" placeholder="Dejar en blanco para conservar la actual">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Teléfono</label>
                        <input type="text" name="telefono" class="form-control" value="<?= esc($usuario['telefono'] ?? '') ?>">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Dirección</label>
                        <textarea name="direccion" class="form-control" rows="3"><?= esc($usuario['direccion'] ?? '') ?></textarea>
                    </div>

                    <?php if (!$esAdminLimitado): ?>
                        <div class="col-md-6">
                            <label class="form-label">Rol</label>
                            <select name="id_rol" class="form-select" required>
                                <option value="1" <?= ($usuario['id_rol'] == 1) ? 'selected' : '' ?>>Superadmin</option>
                                <option value="2" <?= ($usuario['id_rol'] == 2) ? 'selected' : '' ?>>Admin</option>
                                <option value="3" <?= ($usuario['id_rol'] == 3) ? 'selected' : '' ?>>Cliente</option>
                            </select>
                        </div>
                    <?php endif; ?>

                    <div class="col-md-6">
                        <label class="form-label">Estado</label>
                        <select name="estado" class="form-select" required>
                            <option value="1" <?= ($usuario['estado'] == 1) ? 'selected' : '' ?>>Activo</option>
                            <option value="0" <?= ($usuario['estado'] == 0) ? 'selected' : '' ?>>Inactivo</option>
                        </select>
                    </div>
                </div>

                <div class="d-flex gap-2 mt-4 flex-wrap">
                    <button type="submit" class="btn btn-lotus">Actualizar</button>
                    <a href="<?= base_url('usuarios') ?>" class="btn btn-outline-lotus">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?= view('templates/footer') ?>
