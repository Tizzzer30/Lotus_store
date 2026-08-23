<?= view('templates/header') ?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card card-lotus">
            <div class="card-body p-4">
                <h4 class="brand-font mb-4">Nueva Categoría</h4>
                <form action="<?= base_url('categorias/guardar') ?>" method="POST">
                    <div class="mb-3">
                        <label class="form-label">Nombre</label>
                        <input type="text" name="nombre" class="form-control" placeholder="Ej. Labios" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Descripción</label>
                        <textarea name="descripcion" class="form-control" rows="3"></textarea>
                    </div>
                    <button type="submit" class="btn btn-lotus w-100">Guardar Categoría</button>
                    <a href="<?= base_url('categorias') ?>" class="btn btn-secondary w-100 mt-2">Cancelar</a>
                </form>
            </div>
        </div>
    </div>
</div>

<?= view('templates/footer') ?>
