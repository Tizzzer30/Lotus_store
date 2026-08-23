<?= view('templates/header') ?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card card-lotus">
            <div class="card-body p-4">
                <h4 class="brand-font mb-4">Editar Producto</h4>
                <form action="<?= base_url('productos/actualizar') ?>" method="POST">
                    <input type="hidden" name="id_producto" value="<?= $producto['id_producto'] ?>">
                    <div class="mb-3">
                        <label class="form-label">Código</label>
                        <input type="text" name="codigo" class="form-control" value="<?= esc($producto['codigo']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nombre</label>
                        <input type="text" name="nombre" class="form-control" value="<?= esc($producto['nombre']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Descripción</label>
                        <textarea name="descripcion" class="form-control" rows="3"><?= esc($producto['descripcion']) ?></textarea>
                    </div>
                    <div class="row">
                        <div class="col-6 mb-3">
                            <label class="form-label">Precio (Q)</label>
                            <input type="number" step="0.01" name="precio" class="form-control" value="<?= $producto['precio'] ?>" required>
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label">Stock</label>
                            <input type="number" name="stock" class="form-control" value="<?= $producto['stock'] ?>" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">URL de imagen</label>
                        <input type="url" name="imagen" class="form-control" value="<?= esc($producto['imagen'] ?? '') ?>" placeholder="https://images.unsplash.com/..." required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Categoría</label>
                        <select name="id_categoria" class="form-select" required>
                            <?php foreach ($categorias as $categoria): ?>
                                <option value="<?= $categoria['id_categoria'] ?>" <?= $categoria['id_categoria'] == $producto['id_categoria'] ? 'selected' : '' ?>>
                                    <?= esc($categoria['nombre']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-warning w-100">Actualizar Producto</button>
                    <a href="<?= base_url('productos') ?>" class="btn btn-secondary w-100 mt-2">Cancelar</a>
                </form>
            </div>
        </div>
    </div>
</div>

<?= view('templates/footer') ?>
