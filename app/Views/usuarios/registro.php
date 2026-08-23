<?= view('templates/header') ?>

<style>
    .register-shell {
        padding-top: 1.5rem;
    }

    .register-panel {
        max-width: 760px;
        margin: 0 auto;
        background: linear-gradient(180deg, rgba(255,255,255,0.82), rgba(255,250,247,0.78));
        border: 1px solid rgba(234, 222, 216, 0.9);
        border-radius: 28px;
        box-shadow: 0 24px 44px -30px rgba(71,58,53,0.26);
        padding: 2rem;
    }

    .register-panel h2 {
        font-size: clamp(2.2rem, 4vw, 3rem);
        color: var(--lotus-text);
        margin-bottom: 0.5rem;
    }

    .register-panel .form-label {
        color: var(--lotus-text);
        font-weight: 600;
    }

    .register-panel .form-control {
        border-radius: 14px;
        border: 1px solid rgba(234, 222, 216, 0.9);
        background: rgba(255,255,255,0.72);
        padding: 0.82rem 0.95rem;
    }

    .register-panel .form-control:focus {
        border-color: var(--lotus-rose);
        box-shadow: 0 0 0 0.2rem rgba(214,168,162,0.14);
    }

    .alert {
        max-width: 760px;
        margin: 0 auto 1rem;
        background: rgba(240, 249, 242, 0.9);
        color: #305b36;
        border-left: 4px solid #7ab77c;
        border-radius: 12px;
        padding: 0.9rem 1rem;
    }
</style>

<div class="register-shell">
    <div class="container">
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert"><?= esc(session()->getFlashdata('error')) ?></div>
        <?php endif; ?>

        <div class="register-panel">
            <div class="mb-4 text-center">
                <div class="eyebrow">Nuevo cliente</div>
                <h2 class="brand-font">Crear cuenta</h2>
            </div>

            <form action="<?= base_url('registro/guardar') ?>" method="POST">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Nombre completo</label>
                        <input type="text" name="nombre" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Correo electrónico</label>
                        <input type="email" name="correo" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Contraseña</label>
                        <input type="password" name="contrasena" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Teléfono</label>
                        <input type="text" name="telefono" class="form-control" placeholder="Opcional">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Dirección</label>
                        <textarea name="direccion" rows="3" class="form-control" placeholder="Opcional"></textarea>
                    </div>
                </div>

                <div class="d-flex gap-2 mt-4 flex-wrap justify-content-center">
                    <button type="submit" class="btn btn-lotus">Registrarme</button>
                    <a href="<?= base_url('/') ?>" class="btn btn-outline-lotus">Volver al inicio</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?= view('templates/footer') ?>
