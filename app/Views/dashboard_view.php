<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Lotus Elegance</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('css/styles.css') ?>">
</head>
<body>

    <header class="topbar">
        <button class="menu-toggle" id="menu-toggle" aria-label="Abrir menu" aria-expanded="false">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
        </button>

        <div class="wordmark">
            <img src="<?= base_url('css/imagenes/logo-lotus.png') ?>" alt="Lotus Elegance" onerror="this.style.display='none'">
            <div class="wordmark-text">
                <span class="name">Lotus</span>
                <span class="sub">ELEGANCE</span>
            </div>
        </div>

        <span class="topbar-spacer"></span>

        <div class="menu-backdrop" id="menu-backdrop"></div>

        <div class="menu-panel" id="menu-panel">
            <a href="#" class="menu-link active" data-target="ingreso-datos">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"><path d="M4 6h16M4 12h16M4 18h10"/></svg>
                Ingreso de Datos
            </a>

            <div class="menu-group">
                <button type="button" class="menu-group-toggle" id="registros-toggle" aria-expanded="false">
                    <span>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
                        Registros
                    </span>
                    <svg class="chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
                </button>

                <div class="menu-submenu" id="registros-submenu">
                    <a href="#" class="menu-link" data-target="ingreso-usuarios">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"><circle cx="12" cy="8" r="3.2"/><path d="M5 20c1.2-4 4-6 7-6s5.8 2 7 6"/></svg>
                        Usuarios
                    </a>
                    <span class="menu-link disabled">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"><rect x="4" y="7" width="16" height="13" rx="1.5"/><path d="M9 7V5a3 3 0 0 1 6 0v2"/></svg>
                        Productos
                        <span class="badge">Proximamente</span>
                    </span>
                </div>
            </div>
        </div>
    </header>

    <main class="main-content">
        <div class="page-head">
            <p class="eyebrow">Casa de maquillaje</p>
            <h1 id="header-title">Ingreso de Datos</h1>
            <p class="page-sub">Elige que quieres registrar hoy.</p>
        </div>

        <?php if (session()->getFlashdata('msg')): ?>
            <div class="alert">
                <?= session()->getFlashdata('msg') ?>
            </div>
        <?php endif; ?>

        <div class="dashboard-grid">
            <section id="ingreso-datos" class="card active">
                <div class="card-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="1.5" stroke-linecap="round"><path d="M4 6h16M4 12h16M4 18h10"/></svg>
                </div>
                <h3>Ingreso de Datos</h3>
                <p class="desc">Registra un movimiento o reporte con su descripcion y valor.</p>
                <form action="<?= base_url('dashboard/guardarDatos') ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="form-group">
                        <label for="descripcion">Descripcion</label>
                        <input type="text" id="descripcion" name="descripcion" required placeholder="Ej. Reporte mensual">
                    </div>
                    <div class="form-group">
                        <label for="monto">Monto / Valor</label>
                        <input type="number" step="0.01" id="monto" name="monto" required placeholder="0.00">
                    </div>
                    <button type="submit" class="btn btn-primary">Guardar Dato</button>
                </form>
            </section>

            <section id="ingreso-usuarios" class="card">
                <div class="card-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="1.5" stroke-linecap="round"><circle cx="12" cy="8" r="3.4"/><path d="M5 20c1.2-4.2 4-6.4 7-6.4s5.8 2.2 7 6.4"/></svg>
                </div>
                <h3>Registro de Usuarios</h3>
                <p class="desc">Crea un nuevo acceso para el equipo administrativo.</p>
                <form action="<?= base_url('dashboard/registrarUsuario') ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="form-group">
                        <label for="nombre">Nombre Completo</label>
                        <input type="text" id="nombre" name="nombre" required placeholder="Juan Perez">
                    </div>
                    <div class="form-group">
                        <label for="email">Correo Electronico</label>
                        <input type="email" id="email" name="email" required placeholder="usuario@correo.com">
                    </div>
                    <div class="form-group">
                        <label for="password">Contrasena</label>
                        <input type="password" id="password" name="password" required placeholder="********">
                    </div>
                    <button type="submit" class="btn btn-secondary">Registrar Usuario</button>
                </form>
            </section>
        </div>
    </main>

    <script>
        const menuToggle = document.getElementById('menu-toggle');
        const menuPanel = document.getElementById('menu-panel');
        const menuBackdrop = document.getElementById('menu-backdrop');
        const registrosToggle = document.getElementById('registros-toggle');
        const registrosSubmenu = document.getElementById('registros-submenu');
        const menuLinks = document.querySelectorAll('.menu-link:not(.disabled)');
        const cards = document.querySelectorAll('.dashboard-grid .card');
        const headerTitle = document.getElementById('header-title');

        const fullTitles = {
            'ingreso-datos': 'Ingreso de Datos',
            'ingreso-usuarios': 'Registro de Usuarios'
        };

        function openMenu() {
            menuPanel.classList.add('open');
            menuBackdrop.classList.add('open');
            menuToggle.setAttribute('aria-expanded', 'true');
        }

        function closeMenu() {
            menuPanel.classList.remove('open');
            menuBackdrop.classList.remove('open');
            menuToggle.setAttribute('aria-expanded', 'false');
        }

        menuToggle.addEventListener('click', (e) => {
            e.stopPropagation();
            menuPanel.classList.contains('open') ? closeMenu() : openMenu();
        });

        menuBackdrop.addEventListener('click', closeMenu);

        registrosToggle.addEventListener('click', () => {
            const isOpen = registrosSubmenu.classList.toggle('open');
            registrosToggle.classList.toggle('open', isOpen);
            registrosToggle.setAttribute('aria-expanded', isOpen);
        });

        document.addEventListener('click', (e) => {
            if (!menuPanel.contains(e.target) && e.target !== menuToggle && !menuToggle.contains(e.target)) {
                closeMenu();
            }
        });

        menuLinks.forEach(link => {
            link.addEventListener('click', (e) => {
                e.preventDefault();
                menuLinks.forEach(l => l.classList.remove('active'));
                link.classList.add('active');

                const targetId = link.dataset.target;
                cards.forEach(c => c.classList.toggle('active', c.id === targetId));
                headerTitle.textContent = fullTitles[targetId] || link.textContent.trim();

                closeMenu();
            });
        });
    </script>

</body>
</html>