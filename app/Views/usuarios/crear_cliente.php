<?= view('templates/header') ?>

<style>
    .client-create-shell {
        padding-top: 0.5rem;
    }

    .create-client-panel {
        background: linear-gradient(180deg, rgba(255,255,255,0.82), rgba(255,250,247,0.75));
        border: 1px solid rgba(234, 222, 216, 0.9);
        border-radius: 28px;
        box-shadow: 0 24px 44px -30px rgba(71,58,53,0.26);
        padding: 2rem;
    }

    .create-client-panel h2 {
        font-size: clamp(2rem, 3vw, 2.7rem);
        color: var(--lotus-text);
        margin-bottom: 0.4rem;
    }

    .create-client-panel .form-label {
        color: var(--lotus-text);
        font-weight: 600;
    }

    .create-client-panel .form-control,
    .create-client-panel .form-select {
        border-radius: 14px;
        border: 1px solid rgba(234, 222, 216, 0.9);
        background: rgba(255,255,255,0.72);
        padding: 0.8rem 0.95rem;
    }

    .create-client-panel .form-control:focus,
    .create-client-panel .form-select:focus {
        border-color: var(--lotus-rose);
        box-shadow: 0 0 0 0.2rem rgba(214,168,162,0.14);
    }
</style>

<div class="client-create-shell row justify-content-center">
    <div class="col-lg-7">
        <div class="create-client-panel">
            <div class="mb-4">
                <div class="eyebrow">Clientes</div>
                <h2 class="brand-font">Crear cliente</h2>
            </div>

            <form action="<?= base_url('clientes/guardar') ?>" method="POST">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Nombre completo</label>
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
                </div>

                <div class="d-flex gap-2 mt-4 flex-wrap">
                    <button type="submit" class="btn btn-lotus">Guardar cliente</button>
                    <a href="<?= base_url('usuarios') ?>" class="btn btn-outline-lotus">Volver</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?= view('templates/footer') ?>
