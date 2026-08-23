<?= view('templates/header') ?>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card-lotus p-4">
            <div class="mb-4">
                <div class="eyebrow">Nuevo registro</div>
                <h2 class="mb-0">Crear <?= session()->get('rol') === 'Admin' ? 'Cliente' : 'Usuario' ?></h2>
            </div>

            <form action="<?= base_url('usuarios/guardar') ?>" method="POST">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Nombre</label>
                        <input type="text" name="nombre" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Correo</label>
                        <input type="email" name="correo" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Contraseña</label>
                        <input type="password" name="contrasena" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Teléfono</label>
                        <input type="text" name="telefono" class="form-control">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Dirección</label>
                        <textarea name="direccion" class="form-control" rows="3"></textarea>
                    </div>

                    <?php if (!$esAdminLimitado): ?>
                        <div class="col-12">
                            <label class="form-label">Rol</label>
                            <select name="id_rol" class="form-select" required>
                                <option value="">Selecciona un rol</option>
                                <option value="1">Superadmin</option>
                                <option value="2">Admin</option>
                                <option value="3">Cliente</option>
                            </select>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="d-flex gap-2 mt-4 flex-wrap">
                    <button type="submit" class="btn btn-lotus">Guardar</button>
                    <a href="<?= base_url('usuarios') ?>" class="btn btn-outline-lotus">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?= view('templates/footer') ?>
