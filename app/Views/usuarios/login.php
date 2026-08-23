<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lotus Elegance - Iniciar Sesión</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Archivo+Black&family=Cormorant+Garamond:wght@500;600;700&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
    <style>
        :root {
            --bg-color: #fff5f7;
            --card-bg: rgba(255,255,255,0.82);
            --primary-color: #f2b4c3;
            --primary-color-dark: #e77da0;
            --secondary-color: #5d3e4d;
            --secondary-color-dark: #3d2b38;
            --text-color: #402d39;
            --text-muted: #7d6570;
            --text-faint: #d7b1bd;
            --accent-tint: #fdeaf0;
            --line: #f3dfe7;
            --success-bg: #fdf0f5;
            --success-text: #5a3c4a;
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
                radial-gradient(circle at top right, rgba(214,168,162,0.28), transparent 34%),
                radial-gradient(circle at bottom left, rgba(243,231,220,0.9), transparent 28%),
                linear-gradient(180deg, #fffaf8 0%, var(--bg-color) 30%, #f8f1ee 100%);
            color: var(--text-color);
            min-height: 100vh;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
        }

        a:focus-visible, button:focus-visible, input:focus-visible {
            outline: 2px solid var(--primary-color);
            outline-offset: 2px;
        }

        .lotus-shell {
            position: relative;
            min-height: 100vh;
            isolation: isolate;
        }

        .lotus-shell::before,
        .lotus-shell::after {
            content: "";
            position: absolute;
            width: 420px;
            height: 420px;
            border-radius: 50%;
            filter: blur(80px);
            opacity: 0.24;
            z-index: -1;
            animation: floatBlob 18s ease-in-out infinite alternate;
        }

        .lotus-shell::before {
            background: rgba(156, 109, 88, 0.16);
            top: 10%;
            left: -8%;
        }

        .lotus-shell::after {
            background: rgba(115, 127, 99, 0.12);
            right: -8%;
            bottom: 10%;
            animation-delay: 2s;
        }

        @keyframes floatBlob {
            0% { transform: translate3d(0, 0, 0) scale(1); }
            100% { transform: translate3d(18px, -20px, 0) scale(1.08); }
        }

        .topbar {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 18px 24px;
            border-bottom: 1px solid rgba(234, 222, 216, 0.9);
            background: rgba(255, 250, 247, 0.8);
            backdrop-filter: blur(10px);
            position: sticky;
            top: 0;
            z-index: 30;
            box-shadow: 0 12px 26px -20px rgba(71,58,53,0.2);
        }

        .menu-toggle {
            position: absolute;
            left: 24px;
            top: 50%;
            transform: translateY(-50%);
            width: 46px;
            height: 46px;
            border: 1px solid var(--line);
            background: rgba(255,255,255,0.75);
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            color: var(--primary-color-dark);
            transition: background .2s ease, border-color .2s ease, transform .2s ease;
            box-shadow: 0 10px 24px -18px rgba(71,58,53,0.5);
        }

        .menu-toggle:hover {
            background: var(--accent-tint);
            border-color: var(--primary-color);
        }

        .menu-toggle[aria-expanded="true"] {
            background: var(--accent-tint);
            border-color: var(--primary-color);
            transform: translateY(-50%) rotate(90deg);
        }

        .card,
        .menu-panel,
        .topbar {
            transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
        }

        .card:hover {
            transform: translateY(-3px);
            box-shadow: 0 28px 52px -32px rgba(61, 43, 56, 0.28);
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-color-dark));
            box-shadow: 0 14px 26px -16px rgba(110, 74, 88, 0.55);
            transition: transform 0.2s ease, filter 0.2s ease, box-shadow 0.2s ease;
        }

        .btn-primary:hover {
            transform: translateY(-1px);
            filter: brightness(1.03);
        }

        .menu-toggle svg {
            width: 20px;
            height: 20px;
            stroke: var(--primary-color-dark);
        }

        .wordmark {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .wordmark-badge {
            width: 32px;
            height: 32px;
            border-radius: 10px;
            background: linear-gradient(135deg, var(--primary-color), var(--primary-color-dark));
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.1rem;
            font-weight: 700;
            box-shadow: 0 12px 26px -18px rgba(107, 74, 61, 0.8);
        }

        .wordmark-text {
            display: flex;
            flex-direction: column;
            line-height: 1;
        }

        .wordmark-text .name {
            font-family: 'Cormorant Garamond', serif;
            font-weight: 600;
            font-size: 1.2rem;
            letter-spacing: .1em;
            color: var(--text-color);
        }

        .wordmark-text .sub {
            font-size: .5rem;
            letter-spacing: .28em;
            color: var(--primary-color);
            margin-top: 2px;
            font-weight: 600;
        }

        .menu-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(253, 249, 246, 0.32);
            backdrop-filter: blur(6px);
            -webkit-backdrop-filter: blur(6px);
            opacity: 0;
            visibility: hidden;
            transition: opacity .25s ease, visibility .25s;
            z-index: 35;
        }

        .menu-backdrop.open {
            opacity: 1;
            visibility: visible;
        }

        .menu-panel {
            position: absolute;
            top: calc(100% + 8px);
            left: 24px;
            width: 260px;
            background: rgba(255, 253, 250, 0.84);
            backdrop-filter: blur(16px) saturate(160%);
            -webkit-backdrop-filter: blur(16px) saturate(160%);
            border: 1px solid rgba(236,226,218,.8);
            border-radius: 14px;
            box-shadow: 0 20px 44px -20px rgba(28,26,25,.28);
            padding: 10px;
            opacity: 0;
            visibility: hidden;
            transform: translateY(-6px);
            transition: opacity .2s ease, transform .2s ease, visibility .2s;
            z-index: 40;
        }

        .menu-panel.open {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .menu-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 11px 12px;
            border-radius: 9px;
            color: var(--text-color);
            text-decoration: none;
            font-size: .92rem;
            cursor: pointer;
            transition: background .18s ease, color .18s ease;
        }

        .menu-link svg {
            width: 16px;
            height: 16px;
            flex-shrink: 0;
            color: var(--text-muted);
        }

        .menu-link:hover {
            background: var(--accent-tint);
        }

        .menu-link.active {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-color-dark));
            color: #fff;
        }

        .menu-link.active svg {
            color: #fff;
        }

        .menu-link.disabled {
            color: var(--text-faint);
            cursor: not-allowed;
        }

        .menu-link.disabled svg {
            color: var(--text-faint);
        }

        .menu-link.disabled:hover {
            background: transparent;
        }

        .badge {
            margin-left: auto;
            font-size: .62rem;
            letter-spacing: .03em;
            background: var(--accent-tint);
            color: var(--primary-color-dark);
            padding: 3px 8px;
            border-radius: 999px;
            font-weight: 600;
            white-space: nowrap;
        }

        .main-content {
            padding: 52px 24px 80px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .page-head {
            text-align: center;
            margin-bottom: 30px;
            max-width: 560px;
        }

        .eyebrow {
            font-family: 'Cormorant Garamond', serif;
            font-style: italic;
            font-weight: 500;
            font-size: 1.05rem;
            color: var(--primary-color);
            margin: 0 0 6px;
        }

        .page-head h1 {
            font-family: 'Cormorant Garamond', serif;
            font-weight: 600;
            font-size: clamp(2rem, 4vw, 2.7rem);
            color: var(--text-color);
            margin: 0;
            letter-spacing: 0.02em;
        }

        .page-sub {
            font-size: .88rem;
            color: var(--text-muted);
            margin: 10px 0 0;
        }

        .dashboard-grid {
            width: 100%;
            max-width: 560px;
        }

        .card {
            background-color: var(--card-bg);
            padding: 34px 34px 32px;
            border-radius: 20px;
            border: 1px solid var(--line);
            box-shadow: 0 1px 2px rgba(28,26,25,.03), 0 20px 44px -28px rgba(28,26,25,.22);
            display: block;
            animation: cardIn .35s ease;
            position: relative;
            overflow: hidden;
        }

        .card::before {
            content: "";
            position: absolute;
            inset: 0 auto auto 0;
            width: 100%;
            height: 3px;
            background: linear-gradient(90deg, var(--primary-color), rgba(156,109,88,0.2));
        }

        @keyframes cardIn {
            from { opacity: 0; transform: translateY(8px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes shakeForm {
            0%, 100% { transform: translateX(0); }
            20% { transform: translateX(-6px); }
            40% { transform: translateX(6px); }
            60% { transform: translateX(-4px); }
            80% { transform: translateX(4px); }
        }

        .shake {
            animation: shakeForm 0.35s ease;
        }

        .card-icon {
            width: 52px;
            height: 52px;
            border-radius: 14px;
            background: linear-gradient(135deg, var(--accent-tint), rgba(156,109,88,0.1));
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 16px;
            box-shadow: inset 0 0 0 1px rgba(156,109,88,0.06);
        }

        .card-icon svg {
            width: 22px;
            height: 22px;
            stroke: var(--primary-color-dark);
        }

        .card h3 {
            font-family: 'Cormorant Garamond', serif;
            font-weight: 600;
            margin-bottom: 6px;
            font-size: clamp(1.5rem, 3vw, 1.8rem);
            color: var(--text-color);
        }

        .card p.desc {
            font-size: .86rem;
            color: var(--text-muted);
            margin: 0 0 28px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            margin-bottom: 7px;
            font-size: .8rem;
            font-weight: 600;
            color: var(--text-color);
            letter-spacing: .01em;
        }

        .form-group input {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid var(--line);
            border-radius: 12px;
            background-color: var(--bg-color);
            font-size: .96rem;
            color: var(--text-color);
            transition: border-color .18s ease, background .18s ease, box-shadow .18s ease, transform .18s ease;
        }

        .form-group input::placeholder {
            color: #c2b3a9;
        }

        .form-group input:focus {
            outline: none;
            background-color: #fff;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px var(--accent-tint);
            transform: translateY(-1px);
        }

        .btn {
            width: 100%;
            padding: 14px 18px;
            border: none;
            border-radius: 999px;
            color: #fff;
            font-weight: 600;
            font-size: .9rem;
            letter-spacing: .01em;
            cursor: pointer;
            margin-top: 8px;
            transition: opacity .2s ease, transform .15s ease, filter .15s ease, box-shadow .2s ease;
        }

        .btn:hover {
            filter: brightness(1.04);
        }

        .btn:active {
            transform: translateY(1px);
        }

        .alert {
            background-color: var(--success-bg);
            color: var(--success-text);
            padding: 13px 16px;
            border-radius: 10px;
            border-left: 3px solid var(--primary-color);
            margin-bottom: 20px;
            font-size: .9rem;
            max-width: 560px;
            width: 100%;
        }

        .helper-text {
            text-align: center;
            margin-top: 18px;
            color: var(--text-muted);
            font-size: .8rem;
        }

        .helper-text strong {
            color: var(--primary-color-dark);
        }

        @media (max-width: 520px) {
            .main-content {
                padding: 40px 16px 60px;
            }

            .card {
                padding: 28px 22px 26px;
            }

            .menu-panel {
                left: 16px;
                width: calc(100vw - 32px);
            }
        }
    </style>
</head>
<body>
    <div class="lotus-shell">
        <header class="topbar">
            <button class="menu-toggle" type="button" aria-label="Abrir menú" aria-expanded="false">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
                    <path d="M3 6h18M3 12h18M3 18h18" />
                </svg>
            </button>

            <div class="wordmark" aria-label="Lotus Elegance">
                <div class="wordmark-badge">L</div>
                <div class="wordmark-text">
                    <span class="name">LOTUS ELEGANCE</span>
                    <span class="sub">Boutique</span>
                </div>
            </div>
        </header>

        <div class="menu-backdrop" id="menuBackdrop"></div>

        <nav class="menu-panel" id="menuPanel" aria-label="Menú principal">
            <a class="menu-link active" href="#">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M3 10.5 12 3l9 7.5V20a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1v-9.5Z"/></svg>
                Inicio
            </a>
            <a class="menu-link" href="#">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M5 18V7.5A1.5 1.5 0 0 1 6.5 6H17.5A1.5 1.5 0 0 1 19 7.5V18"/><path d="M5 18h14M8 10h8M8 14h6"/></svg>
                Colección
            </a>
            <a class="menu-link" href="#">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M6 6h12v12H6z"/><path d="M9 9h6v6H9z"/></svg>
                Servicios
            </a>
            <a class="menu-link disabled" href="#">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M8 12h8M12 8v8"/><path d="M12 3a9 9 0 1 1 0 18 9 9 0 0 1 0-18Z"/></svg>
                Contacto
                <span class="badge">Soon</span>
            </a>
        </nav>

        <main class="main-content">
            <div class="page-head">
                <div class="eyebrow">Atelier boutique</div>
                <h1>Acceso al panel</h1>
                <p class="page-sub">Gestioná tu catálogo, clientes y experiencia de compra con estilo.</p>
            </div>

            <div class="dashboard-grid">
                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert"><?= esc(session()->getFlashdata('error')) ?></div>
                <?php endif; ?>
                <?php if (session()->getFlashdata('exito')): ?>
                    <div class="alert" style="background-color:#edf8eb; color:#375b38; border-left-color:#7ab77c;"><?= esc(session()->getFlashdata('exito')) ?></div>
                <?php endif; ?>

                <div class="card">
                    <div class="card-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
                            <path d="M7 9V7a5 5 0 0 1 10 0v2"/>
                            <rect x="4" y="10" width="16" height="10" rx="2"/>
                        </svg>
                    </div>
                    <h3>Iniciar sesión</h3>
                    <p class="desc">Bienvenido/a de vuelta, accedé a tu espacio.</p>

                    <form method="post" action="<?= base_url('login/autenticar') ?>" id="loginForm">
                        <div class="form-group">
                            <label for="correo">Correo</label>
                            <input id="correo" type="email" name="correo" placeholder="correo@lotuselegance.com" required>
                        </div>

                        <div class="form-group">
                            <label for="contrasena">Contraseña</label>
                            <div style="position: relative;">
                                <input id="contrasena" type="password" name="contrasena" placeholder="••••••••" required>
                                <button type="button" id="togglePassword" aria-label="Mostrar contraseña" style="position:absolute; right:12px; top:50%; transform:translateY(-50%); border:none; background:transparent; color:var(--text-muted); font-size:0.8rem; font-weight:700; letter-spacing:0.04em;">MOSTRAR</button>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary">Iniciar Sesión</button>
                    </form>

                    <p class="helper-text">
                        ¿No tienes cuenta? <a href="<?= base_url('registro') ?>" style="color: var(--primary-color-dark); font-weight: 700; text-decoration: none;">Regístrate aquí</a>
                    </p>
                    <p class="helper-text">Cuenta de prueba: <strong>superadmin@lotuselegance.com</strong> / <strong>12345</strong></p>
                </div>
            </div>
        </main>
    </div>

    <script>
        const menuToggle = document.querySelector('.menu-toggle');
        const menuPanel = document.getElementById('menuPanel');
        const menuBackdrop = document.getElementById('menuBackdrop');
        const loginForm = document.getElementById('loginForm');
        const passwordInput = document.getElementById('contrasena');
        const togglePassword = document.getElementById('togglePassword');

        function toggleMenu(forceOpen) {
            const shouldOpen = typeof forceOpen === 'boolean' ? forceOpen : !menuPanel.classList.contains('open');
            menuPanel.classList.toggle('open', shouldOpen);
            menuBackdrop.classList.toggle('open', shouldOpen);
            menuToggle.setAttribute('aria-expanded', shouldOpen ? 'true' : 'false');
        }

        if (menuToggle) {
            menuToggle.addEventListener('click', () => toggleMenu());
        }

        if (menuBackdrop) {
            menuBackdrop.addEventListener('click', () => toggleMenu(false));
        }

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') toggleMenu(false);
        });

        document.addEventListener('mousemove', (event) => {
            const shell = document.querySelector('.lotus-shell');
            if (!shell) return;
            const x = (event.clientX / window.innerWidth - 0.5) * 18;
            const y = (event.clientY / window.innerHeight - 0.5) * 18;
            shell.style.transform = `translate3d(${x * 0.4}px, ${y * 0.4}px, 0)`;
        });

        if (togglePassword && passwordInput) {
            togglePassword.addEventListener('click', () => {
                const showing = passwordInput.type === 'text';
                passwordInput.type = showing ? 'password' : 'text';
                togglePassword.textContent = showing ? 'MOSTRAR' : 'OCULTAR';
                togglePassword.setAttribute('aria-label', showing ? 'Mostrar contraseña' : 'Ocultar contraseña');
            });
        }

        if (loginForm) {
            loginForm.addEventListener('submit', function (event) {
                const email = document.getElementById('correo');
                const pass = document.getElementById('contrasena');
                const isValid = email && pass && email.value.trim() && pass.value.trim();

                if (!isValid) {
                    event.preventDefault();
                    loginForm.classList.add('shake');
                    setTimeout(() => loginForm.classList.remove('shake'), 400);
                    return;
                }

                const submitBtn = loginForm.querySelector('button[type="submit"]');
                if (submitBtn) {
                    submitBtn.textContent = 'Ingresando...';
                    submitBtn.disabled = true;
                }
            });
        }

        const cards = document.querySelectorAll('.card');
        cards.forEach((card) => {
            card.addEventListener('pointermove', (event) => {
                const rect = card.getBoundingClientRect();
                const x = (event.clientX - rect.left) / rect.width;
                const y = (event.clientY - rect.top) / rect.height;
                card.style.transform = `perspective(1000px) rotateX(${(0.5 - y) * 4}deg) rotateY(${(x - 0.5) * 6}deg)`;
            });

            card.addEventListener('pointerleave', () => {
                card.style.transform = 'perspective(1000px) rotateX(0deg) rotateY(0deg)';
            });
        });
    </script>
</body>
</html>
