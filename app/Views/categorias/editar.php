<?= view('templates/header') ?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card card-lotus">
            <div class="card-body p-4">
                <h4 class="brand-font mb-4">Editar Categoría</h4>
                <form action="<?= base_url('categorias/actualizar') ?>" method="POST">
                    <input type="hidden" name="id_categoria" value="<?= $categoria['id_categoria'] ?>">
                    <div class="mb-3">
                        <label class="form-label">Nombre</label>
                        <input type="text" name="nombre" class="form-control" value="<?= esc($categoria['nombre']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Descripción</label>
                        <textarea name="descripcion" class="form-control" rows="3"><?= esc($categoria['descripcion']) ?></textarea>
                    </div>
                    <button type="submit" class="btn btn-warning w-100">Actualizar Categoría</button>
                    <a href="<?= base_url('categorias') ?>" class="btn btn-secondary w-100 mt-2">Cancelar</a>
                </form>
            </div>
        </div>
    </div>
</div>

<?= view('templates/footer') ?>
