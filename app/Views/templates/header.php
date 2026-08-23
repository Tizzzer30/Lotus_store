<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lotus Elegance - Panel Administrativo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Archivo+Black&family=Cormorant+Garamond:wght@500;600;700&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
    <style>
        :root {
            --lotus-rose: #f2b4c3;
            --lotus-rose-strong: #e796aa;
            --lotus-rose-soft: #fdeaf0;
            --lotus-beige: #fce8eb;
            --lotus-cream: #fff8f7;
            --lotus-gold: #f5d7c7;
            --lotus-dark: #5f3f4d;
            --lotus-dark-2: #3d2b36;
            --lotus-bg: #fff5f7;
            --lotus-card: rgba(255,255,255,0.82);
            --lotus-line: #f3dfe7;
            --lotus-text: #402d39;
            --lotus-muted: #7d6570;
            --lotus-faint: #d7b1bd;
        }

        body[data-role="Admin"] {
            --lotus-rose: #f5b8c8;
            --lotus-rose-strong: #e68aa2;
            --lotus-rose-soft: #feeaf3;
            --lotus-gold: #f7d9d2;
            --lotus-dark: #5c3f49;
            --lotus-dark-2: #3a2d34;
            --lotus-bg: #fff7f9;
        }

        body[data-role="Superadmin"] {
            --lotus-rose: #f5a9be;
            --lotus-rose-strong: #e57a98;
            --lotus-rose-soft: #ffe8f0;
            --lotus-gold: #f9d8d1;
            --lotus-dark: #4d2d3d;
            --lotus-dark-2: #2f1d2d;
            --lotus-bg: #fff4f8;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        html, body {
            min-height: 100%;
            height: 100%;
        }

        body {
            background:
                radial-gradient(circle at top right, rgba(214,168,162,0.26), transparent 34%),
                radial-gradient(circle at bottom left, rgba(243,231,220,0.9), transparent 28%),
                linear-gradient(180deg, #fffaf8 0%, var(--lotus-bg) 30%, #f8f1ee 100%);
            color: var(--lotus-text);
            min-height: 100vh;
            -webkit-font-smoothing: antialiased;
            overflow-x: hidden;
        }

        a, button, input, select, textarea {
            transition: all .2s ease;
        }

        a:focus-visible, button:focus-visible, input:focus-visible, select:focus-visible {
            outline: 2px solid var(--lotus-rose);
            outline-offset: 2px;
        }

        h1, h2, h3, h4, h5, h6, .brand-font {
            font-family: 'Cormorant Garamond', serif;
        }

        .navbar-lotus {
            background: rgba(255, 250, 247, 0.8);
            border-bottom: 1px solid rgba(234, 222, 216, 0.9);
            backdrop-filter: blur(12px);
            position: sticky;
            top: 0;
            z-index: 50;
            padding: 0.95rem 1.1rem;
            min-height: 74px;
            box-shadow: 0 12px 26px -20px rgba(71,58,53,0.2);
        }

        .navbar-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            max-width: 1400px;
            margin: 0 auto;
        }

        .nav-brand-wrap {
            display: flex;
            align-items: center;
            gap: 0.9rem;
            min-width: 0;
        }

        .hamburger-btn {
            width: 52px;
            height: 52px;
            border: 1px solid var(--lotus-line);
            border-radius: 14px;
            background: rgba(255,255,255,0.7);
            box-shadow: 0 10px 24px -18px rgba(43,36,32,0.5);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            padding: 0;
            position: relative;
            z-index: 70;
        }

        .hamburger-btn span,
        .hamburger-btn span::before,
        .hamburger-btn span::after {
            display: block;
            width: 22px;
            height: 2px;
            border-radius: 999px;
            background: var(--lotus-dark);
            position: relative;
            transition: all .25s ease;
        }

        .hamburger-btn span::before,
        .hamburger-btn span::after {
            content: "";
            position: absolute;
            left: 0;
        }

        .hamburger-btn span::before { top: -7px; }
        .hamburger-btn span::after { top: 7px; }

        .hamburger-btn.active span { background: transparent; }
        .hamburger-btn.active span::before { transform: rotate(45deg); top: 0; }
        .hamburger-btn.active span::after { transform: rotate(-45deg); top: 0; }

        .navbar-lotus .navbar-brand {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            color: var(--lotus-text);
            text-decoration: none;
            font-weight: 600;
            letter-spacing: 0.08em;
        }

        .navbar-lotus .brand-mark {
            width: 36px;
            height: 36px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--lotus-rose), var(--lotus-dark));
            color: #fff;
            font-size: 1.05rem;
            font-family: 'Cormorant Garamond', serif;
            box-shadow: 0 16px 25px -18px rgba(107,74,61,0.7);
        }

        .navbar-user {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            padding-left: 0.5rem;
        }

        .navbar-user .user-pill {
            display: flex;
            align-items: center;
            gap: 0.55rem;
            background: rgba(255,255,255,0.75);
            border: 1px solid var(--lotus-line);
            padding: 0.5rem 0.8rem;
            border-radius: 999px;
            font-size: 0.83rem;
        }

        .navbar-user .user-pill strong {
            font-weight: 600;
            color: var(--lotus-text);
        }

        .badge-rol {
            background: linear-gradient(135deg, var(--lotus-rose), var(--lotus-rose-soft));
            color: var(--lotus-dark);
            border-radius: 999px;
            padding: 0.25rem 0.6rem;
            font-size: 0.7rem;
            font-weight: 700;
        }

        .nav-overlay {
            position: fixed;
            inset: 0;
            background: rgba(23,20,18,0.28);
            backdrop-filter: blur(4px);
            opacity: 0;
            visibility: hidden;
            transition: all .25s ease;
            z-index: 55;
        }

        .nav-overlay.active {
            opacity: 1;
            visibility: visible;
        }

        .nav-drawer {
            position: fixed;
            top: 18px;
            left: 18px;
            width: min(290px, calc(100vw - 36px));
            padding: 1rem;
            background: rgba(255,255,255,0.9);
            border: 1px solid rgba(236,226,218,0.8);
            border-radius: 22px;
            box-shadow: 0 28px 52px -28px rgba(43,36,32,0.45);
            backdrop-filter: blur(18px);
            transform: translateX(-120%);
            opacity: 0;
            visibility: hidden;
            transition: all .28s ease;
            z-index: 60;
        }

        .nav-drawer.active {
            transform: translateX(0);
            opacity: 1;
            visibility: visible;
        }

        .nav-drawer-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 0.8rem;
            padding-bottom: 0.7rem;
            border-bottom: 1px solid var(--lotus-line);
        }

        .nav-drawer-title {
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.18em;
            color: var(--lotus-muted);
            font-weight: 700;
        }

        .nav-drawer-close {
            border: none;
            background: var(--lotus-rose-soft);
            color: var(--lotus-dark);
            width: 34px;
            height: 34px;
            border-radius: 10px;
            font-size: 1.1rem;
            cursor: pointer;
        }

        .nav-list {
            display: flex;
            flex-direction: column;
            gap: 0.4rem;
        }

        .nav-list a {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            padding: 0.8rem 0.9rem;
            border-radius: 12px;
            text-decoration: none;
            color: var(--lotus-text);
            font-weight: 600;
            background: transparent;
        }

        .nav-list a:hover,
        .nav-list a.active {
            background: linear-gradient(135deg, var(--lotus-rose-soft), rgba(156,109,88,0.08));
            color: var(--lotus-dark);
        }

        .nav-list a strong {
            font-size: 0.78rem;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: var(--lotus-muted);
        }

        .nav-list a i {
            width: 18px;
            text-align: center;
            font-style: normal;
            opacity: 0.8;
        }

        .nav-list .nav-separator {
            height: 1px;
            background: var(--lotus-line);
            margin: 0.35rem 0;
        }

        .btn-lotus {
            background: linear-gradient(135deg, var(--lotus-rose), var(--lotus-rose-soft));
            color: var(--lotus-dark);
            border: none;
            border-radius: 999px;
            padding: 0.7rem 1.1rem;
            font-weight: 600;
            box-shadow: 0 12px 26px -18px rgba(95, 64, 74, 0.5);
        }

        .btn-lotus:hover {
            color: var(--lotus-dark);
            filter: brightness(1.03);
            transform: translateY(-1px);
        }

        .btn-outline-lotus {
            border: 1px solid var(--lotus-line);
            color: var(--lotus-dark);
            background: rgba(255,255,255,0.6);
            border-radius: 999px;
            padding: 0.6rem 0.9rem;
            font-weight: 600;
        }

        .btn-outline-lotus:hover {
            background: var(--lotus-rose-soft);
            border-color: var(--lotus-rose);
            color: var(--lotus-dark);
        }

        .lotus-page {
            padding: 2rem 1.4rem 3rem;
            max-width: 1400px;
            margin: 0 auto;
        }

        .lotus-page .container-fluid {
            padding-left: 0;
            padding-right: 0;
        }

        .alert {
            border-radius: 14px;
            padding: 0.9rem 1rem;
            border: none;
            box-shadow: 0 12px 26px -22px rgba(43,36,32,0.4);
        }

        .alert-success {
            background: #f4efe9;
            color: #5d433a;
        }

        .alert-danger {
            background: #fff0f0;
            color: #8b3d3d;
        }

        .card-lotus {
            border: 1px solid rgba(234, 222, 216, 0.9);
            border-radius: 22px;
            background: linear-gradient(180deg, rgba(255,255,255,0.8), rgba(255,250,247,0.78));
            box-shadow: 0 18px 38px -28px rgba(71,58,53,0.22);
            overflow: hidden;
            position: relative;
        }

        .card-lotus::before {
            content: "";
            position: absolute;
            inset: 0 auto auto 0;
            width: 100%;
            height: 3px;
            background: linear-gradient(90deg, var(--lotus-rose), rgba(214,168,162,0.15));
        }

.card-lotus .table thead,
.table thead {
    background: linear-gradient(135deg, var(--lotus-dark), var(--lotus-dark-2)) !important;
    color: #fff !important;
}

.card-lotus .table thead th,
.table thead th {
    border-bottom: none;
    background: transparent !important;
    color: #fff !important;
    font-weight: 600;
    letter-spacing: 0.02em;
}

        .table tbody tr {
            transition: background .18s ease;
        }

        .table tbody tr:hover {
            background: rgba(244,233,226,0.45);
        }

        .page-header-card {
            background: rgba(255,255,255,0.76);
            border: 1px solid var(--lotus-line);
            border-radius: 18px;
            padding: 1.3rem 1.5rem;
            margin-bottom: 1.3rem;
            box-shadow: 0 18px 38px -28px rgba(43,36,32,0.22);
        }

        .page-header-card h2, .page-header-card h1 {
            margin: 0;
            font-size: clamp(2rem, 3vw, 2.4rem);
            color: var(--lotus-text);
        }

        .page-header-card .d-flex {
            gap: 1rem;
        }

        .form-select, .form-control {
            border-radius: 12px;
            border: 1px solid var(--lotus-line);
            background: rgba(255,255,255,0.7);
            color: var(--lotus-text);
            padding: 0.7rem 0.9rem;
        }

        .form-select:focus, .form-control:focus {
            border-color: var(--lotus-rose);
            box-shadow: 0 0 0 0.2rem rgba(156,109,88,0.15);
        }

        .btn-warning, .btn-danger, .btn-success, .btn-primary {
            border-radius: 10px;
            border: none;
        }

        .btn-warning {
            background: linear-gradient(135deg, #e9c175, #d0a64e);
            color: #fff;
        }

        .btn-danger {
            background: linear-gradient(135deg, #d97b7b, #b55d5d);
            color: #fff;
        }

        .btn-success {
            background: linear-gradient(135deg, #7ca877, #5f8b5f);
            color: #fff;
        }

        .badge.bg-success {
            background: #e8f4eb !important;
            color: #3d6443;
        }

        .badge.bg-danger {
            background: #ffe8e8 !important;
            color: #8b3d3d;
        }

        .product-card {
            border: 1px solid var(--lotus-line);
            border-radius: 18px;
            background: rgba(255,255,255,0.9);
            box-shadow: 0 18px 38px -28px rgba(43,36,32,0.22);
            height: 100%;
        }

        .product-card .card-body {
            padding: 1.25rem;
        }

        .product-card .badge {
            background: var(--lotus-rose-soft);
            color: var(--lotus-dark);
            margin-bottom: 0.6rem;
        }

        @media (max-width: 767.98px) {
            .navbar-lotus {
                padding-left: 0.8rem;
                padding-right: 0.8rem;
            }

            .navbar-user {
                width: 100%;
                justify-content: space-between;
                margin-top: 0.8rem;
            }

            .lotus-page {
                padding-left: 0.9rem;
                padding-right: 0.9rem;
            }
        }
    </style>
</head>
<body data-role="<?= esc(session()->get('rol') ?? 'Cliente') ?>">

<?php if (session()->get('logged_in')): ?>
<nav class="navbar-lotus">
    <div class="navbar-inner">
        <div class="nav-brand-wrap">
            <button class="hamburger-btn" type="button" aria-label="Abrir menú" aria-expanded="false">
                <span></span>
            </button>
            <a class="navbar-brand" href="<?= base_url('dashboard') ?>">
                <span class="brand-mark">L</span>
                <span class="brand-font">LOTUS ELEGANCE</span>
            </a>
        </div>

        <div class="navbar-user">
            <div class="user-pill">
                <strong><?= esc(session()->get('nombre')) ?></strong>
                <span class="badge-rol"><?= esc(session()->get('rol')) ?></span>
            </div>
            <a href="<?= base_url('login/salir') ?>" class="btn btn-outline-lotus btn-sm">Cerrar sesión</a>
        </div>
    </div>
</nav>

<div class="nav-overlay" id="navOverlay"></div>
<aside class="nav-drawer" id="navDrawer" aria-label="Menú lateral">
    <div class="nav-drawer-header">
        <span class="nav-drawer-title">Navegación</span>
        <button class="nav-drawer-close" type="button" aria-label="Cerrar menú">×</button>
    </div>

    <div class="nav-list">
        <a href="javascript:history.back()" class="active"><i>↩</i> Regresar</a>

        <?php if (session()->get('rol') === 'Cliente'): ?>
            <a href="<?= base_url('catalogo') ?>" class="<?= current_url() === base_url('catalogo') ? 'active' : '' ?>"><i>◌</i> Catálogo</a>
            <a href="<?= base_url('catalogo/comprar') ?>" class="<?= current_url() === base_url('catalogo/comprar') ? 'active' : '' ?>"><i>◍</i> Comprar</a>
            <a href="<?= base_url('catalogo/perfil') ?>" class="<?= current_url() === base_url('catalogo/perfil') ? 'active' : '' ?>"><i>◎</i> Mi Perfil</a>
        <?php else: ?>
            <a href="<?= base_url('dashboard') ?>" class="<?= current_url() === base_url('dashboard') ? 'active' : '' ?>"><i>⌂</i> Dashboard</a>
            <a href="<?= base_url('productos') ?>" class="<?= current_url() === base_url('productos') ? 'active' : '' ?>"><i>▣</i> Productos</a>
            <a href="<?= base_url('categorias') ?>" class="<?= current_url() === base_url('categorias') ? 'active' : '' ?>"><i>▤</i> Categorías</a>
            <a href="<?= base_url('usuarios') ?>" class="<?= current_url() === base_url('usuarios') ? 'active' : '' ?>"><i>◍</i> <?= session()->get('rol') === 'Admin' ? 'Clientes' : 'Usuarios' ?></a>
            <a href="<?= base_url('clientes/crear') ?>" class="<?= current_url() === base_url('clientes/crear') ? 'active' : '' ?>"><i>＋</i> Crear cliente</a>
        <?php endif; ?>

        <div class="nav-separator"></div>
        <a href="<?= base_url('login/salir') ?>"><i>⇠</i> Cerrar sesión</a>
    </div>
</aside>

<script>
    (function () {
        const btn = document.querySelector('.hamburger-btn');
        const drawer = document.getElementById('navDrawer');
        const overlay = document.getElementById('navOverlay');
        const closeBtn = document.querySelector('.nav-drawer-close');

        if (!btn || !drawer || !overlay) return;

        function setMenu(open) {
            btn.classList.toggle('active', open);
            btn.setAttribute('aria-expanded', open ? 'true' : 'false');
            drawer.classList.toggle('active', open);
            overlay.classList.toggle('active', open);
        }

        btn.addEventListener('click', function () {
            setMenu(!drawer.classList.contains('active'));
        });

        closeBtn.addEventListener('click', function () {
            setMenu(false);
        });

        overlay.addEventListener('click', function () {
            setMenu(false);
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                setMenu(false);
            }
        });
    })();
</script>
<?php endif; ?>

<div class="lotus-page">
    <?php if (session()->getFlashdata('exito')): ?>
        <div class="alert alert-success"><?= esc(session()->getFlashdata('exito')) ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>
