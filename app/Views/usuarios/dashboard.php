<?= view('templates/header') ?>

<h2 class="mb-1">Bienvenida, <?= esc(session()->get('nombre')) ?></h2>
<p class="text-muted mb-4">Rol: <strong><?= esc(session()->get('rol')) ?></strong></p>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card card-lotus p-4">
            <h5 class="brand-font">Productos</h5>
            <p class="text-muted">Gestiona el catálogo, precios y existencias.</p>
            <a href="<?= base_url('productos') ?>" class="btn btn-lotus btn-sm">Ir a Productos</a>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card card-lotus p-4">
            <h5 class="brand-font">Categorías</h5>
            <p class="text-muted">Organiza los productos por secciones.</p>
            <a href="<?= base_url('categorias') ?>" class="btn btn-lotus btn-sm">Ir a Categorías</a>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card card-lotus p-4">
            <?php if (session()->get('rol') === 'Superadmin'): ?>
                <h5 class="brand-font">Usuarios</h5>
                <p class="text-muted">Administra todas las cuentas, roles y permisos.</p>
                <a href="<?= base_url('usuarios') ?>" class="btn btn-lotus btn-sm">Ir a Usuarios</a>
            <?php else: ?>
                <h5 class="brand-font">Clientes</h5>
                <p class="text-muted">Registra y gestiona las cuentas de Cliente.</p>
                <a href="<?= base_url('usuarios') ?>" class="btn btn-lotus btn-sm">Ir a Clientes</a>
            <?php endif; ?>
        </div>
    </div>
</div>

<?= view('templates/footer') ?>
