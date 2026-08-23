<?= view('templates/header') ?>

<style>
    .profile-client-shell {
        padding-top: 0.5rem;
    }

    .profile-panel {
        background: linear-gradient(180deg, rgba(255,255,255,0.82), rgba(255,250,247,0.75));
        border: 1px solid rgba(234, 222, 216, 0.9);
        border-radius: 28px;
        box-shadow: 0 24px 44px -30px rgba(71,58,53,0.26);
        padding: 2rem;
    }

    .profile-panel h4 {
        font-size: clamp(2rem, 3vw, 2.7rem);
        color: var(--lotus-text);
        margin-bottom: 0.3rem;
    }

    .profile-panel .points {
        color: var(--lotus-muted);
        margin-bottom: 1.5rem;
        font-size: 0.98rem;
    }

    .profile-panel .form-label {
        color: var(--lotus-text);
        font-weight: 600;
    }

    .profile-panel .form-control {
        border-radius: 14px;
        border: 1px solid rgba(234, 222, 216, 0.9);
        background: rgba(255,255,255,0.72);
        padding: 0.8rem 0.95rem;
    }

    .profile-panel .form-control:focus {
        border-color: var(--lotus-rose);
        box-shadow: 0 0 0 0.2rem rgba(214,168,162,0.14);
    }

    .profile-panel .btn-lotus {
        border-radius: 999px;
        padding: 0.9rem 1.2rem;
        margin-top: 0.7rem;
    }
</style>

<div class="profile-client-shell row justify-content-center">
    <div class="col-lg-6">
        <div class="profile-panel">
            <h4 class="brand-font">Mi Perfil</h4>
            <p class="points">Puntos acumulados: <strong><?= esc($usuario['puntos']) ?> pts</strong></p>

            <form action="<?= base_url('catalogo/actualizarPerfil') ?>" method="POST">
                <div class="mb-3">
                    <label class="form-label">Nombre completo</label>
                    <input type="text" name="nombre" class="form-control" value="<?= esc($usuario['nombre']) ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Correo</label>
                    <input type="email" class="form-control" value="<?= esc($usuario['correo']) ?>" disabled>
                    <small class="text-muted">El correo no se puede modificar.</small>
                </div>
                <div class="mb-3">
                    <label class="form-label">Nueva contraseña</label>
                    <input type="password" name="contrasena" class="form-control" placeholder="Dejar en blanco para no cambiarla">
                </div>
                <div class="mb-3">
                    <label class="form-label">Teléfono</label>
                    <input type="text" name="telefono" class="form-control" value="<?= esc($usuario['telefono']) ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Dirección</label>
                    <input type="text" name="direccion" class="form-control" value="<?= esc($usuario['direccion']) ?>">
                </div>
                <button type="submit" class="btn btn-lotus w-100">Guardar cambios</button>
            </form>
        </div>
    </div>
</div>

<?= view('templates/footer') ?>
