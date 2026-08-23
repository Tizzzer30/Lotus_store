<?= view('templates/header') ?>

<style>
    .catalog-client-shell {
        padding-top: 0.8rem;
    }

    .catalog-hero {
        display: grid;
        grid-template-columns: 1.4fr 0.9fr;
        gap: 1.5rem;
        align-items: stretch;
        background: linear-gradient(135deg, rgba(255,255,255,0.72), rgba(247,236,231,0.95));
        border: 1px solid rgba(234, 222, 216, 0.9);
        border-radius: 32px;
        padding: 1.6rem 1.6rem 1.4rem;
        margin-bottom: 2rem;
        box-shadow: 0 30px 50px -35px rgba(71,58,53,0.25);
    }

    .catalog-copy {
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: flex-start;
        padding: 0.8rem 0.2rem;
        max-width: 480px;
        text-align: left;
    }

    .catalog-copy .eyebrow {
        display: inline-flex;
        align-self: flex-start;
        padding: 0.48rem 0.8rem;
        border-radius: 999px;
        background: rgba(255,255,255,0.15);
        color: #fff;
        font-size: 0.72rem;
        letter-spacing: 0.18em;
        text-transform: uppercase;
        font-weight: 700;
    }

    .catalog-copy h2 {
        margin-top: 1.4rem;
        font-size: clamp(1.9rem, 3.2vw, 3.2rem);
        line-height: 1.05;
        color: var(--lotus-text);
        letter-spacing: -0.01em;
    }

    .catalog-copy p {
        margin: 1.1rem 0 0;
        max-width: 420px;
        color: var(--lotus-muted);
        font-size: 0.95rem;
        line-height: 1.6;
    }

    .catalog-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 0.9rem;
        margin-top: 1.8rem;
    }

    .cta-primary, .cta-secondary {
        border-radius: 999px;
        border: none;
        padding: 0.9rem 1.25rem;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: transform .2s ease, filter .2s ease;
    }

    .cta-primary {
        background: linear-gradient(135deg, var(--lotus-rose), var(--lotus-rose-soft)) !important;
        color: var(--lotus-dark) !important;
        box-shadow: 0 18px 28px -20px rgba(90, 58, 69, 0.45);
    }

    .cta-secondary {
        background: rgba(255,255,255,0.72);
        color: var(--lotus-text);
        border: 1px solid rgba(234, 222, 216, 0.9);
    }

    .cta-primary:hover, .cta-secondary:hover {
        transform: translateY(-1px);
        filter: brightness(1.02);
    }

    .hero-media {
        position: relative;
        min-height: 260px;
        border-radius: 26px;
        overflow: hidden;
        background: linear-gradient(135deg, rgba(214,168,162,0.18), rgba(243,231,220,0.7));
        border: 1px solid rgba(234,222,216,0.9);
    }

    .hero-media .slide {
        position: absolute;
        inset: 0;
        opacity: 0;
        pointer-events: none;
        background-size: cover;
        background-position: center;
        animation: heroSlide 12s infinite;
    }

    .hero-media .slide:nth-child(1) {
        background-image: url('<?= esc(base_url("assets/img/products/base1.jpg")) ?>');
        animation-delay: 0s;
    }

    .hero-media .slide:nth-child(2) {
        background-image: url('<?= esc(base_url("assets/img/products/base-2.jpg")) ?>');
        animation-delay: 4s;
    }

    .hero-media .slide:nth-child(3) {
        background-image: url('<?= esc(base_url("assets/img/products/base-3.jpg")) ?>');
        animation-delay: 8s;
    }

    @keyframes heroSlide {
        0%, 20% { opacity: 0; }
        25%, 65% { opacity: 1; }
        80%, 100% { opacity: 0; }
    }

    .hero-media::after {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(135deg, rgba(255,255,255,0.05), rgba(71,58,53,0.2));
    }

    .catalog-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 1rem;
        margin-bottom: 1.5rem;
        flex-wrap: wrap;
    }

    .catalog-toolbar h3 {
        font-size: 2.1rem;
        margin: 0;
        color: var(--lotus-text);
    }

    .catalog-toolbar .form-select {
        min-width: 220px;
        border-radius: 999px;
        border: 1px solid rgba(234, 222, 216, 0.9);
        background: rgba(255,255,255,0.7);
        padding: 0.82rem 1rem;
        color: var(--lotus-text);
    }

    .spotlight-list {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 1.1rem;
        margin-bottom: 2.2rem;
    }

    .spotlight-item {
        background: rgba(255,255,255,0.8);
        border: 1px solid rgba(234, 222, 216, 0.9);
        border-radius: 22px;
        padding: 1rem;
        box-shadow: 0 18px 38px -32px rgba(71,58,53,0.2);
    }

    .spotlight-item .mini-thumb {
        height: 110px;
        border-radius: 16px;
        background: linear-gradient(135deg, rgba(214,168,162,0.2), rgba(243,231,220,0.88));
        margin-bottom: 0.9rem;
    }

    .spotlight-item small {
        display: inline-block;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        color: var(--lotus-muted);
        font-size: 0.66rem;
        font-weight: 700;
    }

    .spotlight-item h4 {
        margin-top: 0.4rem;
        color: var(--lotus-text);
        font-size: 1.35rem;
    }

    .spotlight-item span {
        display: block;
        color: var(--lotus-muted);
        font-size: 0.82rem;
        margin-top: 0.2rem;
    }

    .new-arrivals {
        margin-bottom: 2.4rem;
        background: linear-gradient(135deg, rgba(255,255,255,0.72), rgba(247,236,231,0.92));
        border: 1px solid rgba(234, 222, 216, 0.9);
        border-radius: 32px;
        padding: 1.5rem 1.3rem 1.2rem;
        box-shadow: 0 24px 44px -28px rgba(71,58,53,0.22);
    }

    .new-arrivals-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 1rem;
        flex-wrap: wrap;
        margin-bottom: 1.1rem;
    }

    .new-arrivals-header h3 {
        margin: 0;
        font-size: clamp(2rem, 4vw, 2.6rem);
        color: var(--lotus-text);
    }

    .new-arrivals-header .pill {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.45rem 0.8rem;
        background: rgba(214,168,162,0.16);
        border: 1px solid rgba(214,168,162,0.24);
        border-radius: 999px;
        color: var(--lotus-dark);
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.12em;
        text-transform: uppercase;
    }

    .new-slider {
        overflow: hidden;
        position: relative;
    }

    .new-track {
        display: flex;
        width: 400%;
        gap: 1rem;
        animation: sliderMove 18s ease-in-out infinite;
    }

    @keyframes sliderMove {
        0%, 18% { transform: translateX(0); }
        25%, 43% { transform: translateX(-25%); }
        50%, 68% { transform: translateX(-50%); }
        75%, 93% { transform: translateX(-75%); }
        100% { transform: translateX(0); }
    }

    .new-card {
        flex: 0 0 calc(25% - 0.75rem);
        background: rgba(255, 255, 255, 0.75);
        border: 1px solid rgba(234, 222, 216, 0.9);
        border-radius: 24px;
        overflow: hidden;
        box-shadow: 0 18px 38px -30px rgba(71,58,53,0.25);
    }

.new-card .slide-visual {
    height: 260px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 3.2rem;
    color: var(--lotus-dark);
    background: #ffffff;   /* antes tenía el gradiente rosa/morado */
    position: relative;
}

    .new-card .slide-visual::after {
        content: "";
        position: absolute;
        width: 150px;
        height: 150px;
        border-radius: 50%;
        background: rgba(255,255,255,0.22);
        filter: blur(8px);
    }

    .new-card .slide-body {
        padding: 1rem 1rem 1.1rem;
    }

    .new-card .slide-kicker {
        display: inline-block;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        font-size: 0.64rem;
        color: var(--lotus-muted);
        font-weight: 700;
    }

    .new-card h4 {
        margin: 0.55rem 0 0.25rem;
        font-size: 1.6rem;
        color: var(--lotus-text);
    }

    .new-card p {
        margin: 0 0 0.9rem;
        color: var(--lotus-muted);
        font-size: 0.82rem;
    }

    .new-card .slide-meta {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 0.75rem;
    }

    .new-card .slide-meta strong {
        color: var(--lotus-dark);
        font-size: 1.05rem;
    }

    .new-card .slide-meta span {
        color: var(--lotus-muted);
        font-size: 0.75rem;
        font-weight: 600;
    }

    .product-card-client {
        border: 1px solid rgba(234, 222, 216, 0.95);
        background: rgba(255,255,255,0.78);
        border-radius: 26px;
        height: 100%;
        overflow: hidden;
        box-shadow: 0 18px 38px -32px rgba(71,58,53,0.3);
        transition: transform .22s ease, box-shadow .22s ease;
    }

    .product-card-client:hover {
        transform: translateY(-4px);
        box-shadow: 0 24px 44px -28px rgba(71,58,53,0.28);
    }

    .product-card-client .image-box {
        height: 240px;
        background: linear-gradient(135deg, rgba(214,168,162,0.22), rgba(243,231,220,0.8));
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        overflow: hidden;
    }

    .product-card-client .image-box::before {
        content: "";
        position: absolute;
        width: 150px;
        height: 150px;
        border-radius: 50%;
        background: rgba(255,255,255,0.38);
        filter: blur(8px);
    }

    .product-card-client .image-box span {
        position: relative;
        font-size: 3rem;
        opacity: 0.75;
    }

    .product-card-client .card-body {
        padding: 1.2rem 1.2rem 1.35rem;
    }

    .product-card-client .category-pill {
        display: inline-flex;
        background: rgba(214,168,162,0.12);
        border: 1px solid rgba(214,168,162,0.2);
        color: var(--lotus-dark);
        border-radius: 999px;
        padding: 0.35rem 0.7rem;
        font-size: 0.68rem;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        font-weight: 700;
    }

    .product-card-client h6 {
        margin-top: 0.8rem;
        font-size: 1.5rem;
        line-height: 1.1;
        color: var(--lotus-text);
    }

    .product-card-client p {
        margin: 0.7rem 0 1rem;
        color: var(--lotus-muted);
        font-size: 0.9rem;
        min-height: 70px;
    }

    .product-card-client .meta {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 0.75rem;
        margin-top: auto;
    }

    .product-card-client .meta strong {
        font-size: 1.1rem;
        color: var(--lotus-dark);
    }

    .product-card-client .meta span {
        font-size: 0.82rem;
        color: var(--lotus-muted);
    }

    @media (max-width: 991.98px) {
        .catalog-hero {
            grid-template-columns: 1fr;
        }
        .spotlight-list {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 575.98px) {
        .catalog-hero {
            padding: 1.2rem;
        }
        .spotlight-list {
            grid-template-columns: 1fr;
        }
    }

    :root {
        --lotus-bg: #fffaf7;
        --lotus-bg-soft: #fef1ec;
        --lotus-peach: #ffb4a2;
        --lotus-coral: #ff7d6b;
        --lotus-lilac: #d8c7ff;
        --lotus-mint: #d9f2db;
        --lotus-gold: #f5c66d;
        --lotus-rose: #f3b3ba;
        --lotus-text: #2e2342;
        --lotus-muted: #695d74;
        --lotus-border: #f1e3db;
        --lotus-card: rgba(255,255,255,0.8);
        --lotus-shadow: 0 28px 60px -38px rgba(39,31,55,0.28);
    }

    body {
        background:
            radial-gradient(circle at top left, rgba(255, 180, 162, 0.2), transparent 24%),
            radial-gradient(circle at bottom right, rgba(216, 199, 255, 0.2), transparent 24%),
            linear-gradient(180deg, #fffaf8 0%, #fff6f1 30%, #fffaf7 100%);
    }

    .brand-font,
    .catalog-copy h2,
    .new-card h4,
    .spotlight-item h4,
    .product-card-client h6,
    .catalog-toolbar h3,
    .new-arrivals-header h3,
    .promo-banner__content h2,
    .split-section__copy h2 {
        font-family: 'Archivo Black', 'Inter', sans-serif !important;
        letter-spacing: 0.02em;
        text-transform: uppercase;
    }

    .catalog-client-shell {
        padding-top: 1.2rem;
    }

    .catalog-hero {
        background:
            linear-gradient(125deg, rgba(46,35,66,0.42), rgba(46,35,66,0.16)),
            url('<?= esc(base_url("assets/img/products/portada3.jpg")) ?>') center 20% / cover no-repeat;
        border-radius: 34px;
        border: 1px solid var(--lotus-border);
        box-shadow: var(--lotus-shadow);
        padding: 1.5rem;
    }

    .catalog-copy h2 {
        color: #fff;
        text-shadow: 0 10px 28px rgba(18, 10, 24, 0.22);
    }

    .catalog-copy p {
        color: rgba(255,255,255,0.82);
        font-weight: 500;
    }

    .cta-primary,
    .cta-secondary {
        border-radius: 999px;
        font-family: 'Inter', sans-serif;
        letter-spacing: 0.14em;
        text-transform: uppercase;
        font-weight: 800;
    }

    .cta-primary {
        background: linear-gradient(135deg, var(--lotus-coral), var(--lotus-gold));
        color: #fff;
        box-shadow: 0 18px 28px -18px rgba(76, 54, 41, 0.7);
        transform: translateY(0);
    }

    .cta-primary:hover {
        transform: translateY(-2px) rotate(-1deg);
    }

    .cta-secondary {
        background: rgba(255,255,255,0.08);
        border: 1px solid rgba(255,255,255,0.45);
        color: #fff;
        backdrop-filter: blur(8px);
    }

    .hero-media {
        border-radius: 28px;
        overflow: hidden;
        box-shadow: 0 24px 46px -28px rgba(18, 10, 24, 0.18);
        border: 1px solid rgba(255,255,255,0.24);
    }

    .new-arrivals,
    .spotlight-item,
    .product-card-client,
    .new-card {
        transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
    }

    .new-card {
        background: rgba(255,255,255,0.82);
        border: 1px solid var(--lotus-border);
        border-radius: 26px;
        overflow: hidden;
    }

  .new-card .slide-visual {
    background: #ffffff;
    font-size: 2.8rem;
    color: var(--lotus-text);
}

    .new-card:hover,
    .spotlight-item:hover,
    .product-card-client:hover {
        box-shadow: 0 24px 48px -28px rgba(41,32,58,0.22);
        border-color: rgba(255, 125, 107, 0.28);
    }

    .spotlight-item {
        background: rgba(255,255,255,0.78);
        border: 1px solid var(--lotus-border);
        border-radius: 22px;
        padding: 1rem;
    }

    .spotlight-item .mini-thumb {
        height: 118px;
        border-radius: 16px;
        background: linear-gradient(135deg, rgba(255,180,162,0.38), rgba(216,199,255,0.9));
    }

    .product-card-client {
        border-radius: 28px;
        background: var(--lotus-card);
        border: 1px solid var(--lotus-border);
        overflow: hidden;
    }

    .product-card-client .image-box {
        position: relative;
        background: linear-gradient(135deg, rgba(255,180,162,0.2), rgba(216,199,255,0.8));
    }

    .product-card-client .image-box img {
        transition: transform 0.45s ease, filter 0.3s ease;
    }

    .product-card-client:hover .image-box img {
        transform: scale(1.08);
        filter: saturate(1.08);
    }

    .product-card-client .category-pill {
        background: linear-gradient(135deg, rgba(255,180,162,0.18), rgba(216,199,255,0.3));
        border: 1px solid rgba(255, 125, 107, 0.12);
        border-radius: 999px;
        color: var(--lotus-text);
    }

    .product-card-client .btn-lotus {
        background: linear-gradient(135deg, var(--lotus-peach), var(--lotus-coral));
    }

    .product-card-client .btn-lotus:hover {
        background: linear-gradient(135deg, var(--lotus-coral), var(--lotus-gold));
    }

    [data-reveal] {
        opacity: 0;
        transform: translateY(28px) scale(0.98);
        transition: opacity 0.7s ease, transform 0.7s ease;
    }

    [data-reveal].is-visible {
        opacity: 1;
        transform: translateY(0) scale(1);
    }

    @media (max-width: 991.98px) {
        .catalog-hero {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="catalog-client-shell">
    <div class="catalog-hero">
        <div class="catalog-copy">
            <span class="eyebrow">Boutique</span>
            <h2 class="brand-font">Beauty made ritual.</h2>
            <p>Formulas suaves, cuidado consciente y rituales cotidianos pensados para realzar tu belleza de forma natural, elegante y luminosa.</p>
            <div class="catalog-actions">
                <a href="#catalogo" class="cta-primary" style="background: linear-gradient(135deg, #f2b4c3, #f9dde6) !important; color: #3a2a32 !important; border: 1px solid rgba(242,180,195,0.6);">Ver colección</a>
                <a href="<?= base_url('catalogo/comprar') ?>" class="cta-secondary">Carrito</a>
            </div>
        </div>

        <div class="hero-media" aria-label="Carrusel de productos">
            <div class="slide">
                <img src="<?= base_url('assets/img/products/primer1.jpg') ?>?v=<?= time() ?>" style="width:100%;height:100%;object-fit:cover;display:block;">
            </div>
            <div class="slide">
                <img src="<?= base_url('assets/img/products/rimel1.jpg') ?>?v=<?= time() ?>" style="width:100%;height:100%;object-fit:cover;display:block;">
            </div>
            <div class="slide">
                <img src="<?= base_url('assets/img/products/delineador1.jpg') ?>?v=<?= time() ?>" style="width:100%;height:100%;object-fit:cover;display:block;">
            </div>
        </div>
    </div>

    <div class="catalog-toolbar">
        <h3 class="brand-font">Lotus Elegance</h3>
        <form method="GET" action="<?= base_url('catalogo') ?>" class="d-flex gap-2">
            <select name="categoria" class="form-select" onchange="this.form.submit()">
                <option value="">Todas las categorías</option>
                <?php foreach ($categorias as $categoria): ?>
                    <option value="<?= $categoria['id_categoria'] ?>" <?= $categoriaActual == $categoria['id_categoria'] ? 'selected' : '' ?>>
                        <?= esc($categoria['nombre']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </form>
    </div>

    <div class="new-arrivals">
        <div class="new-arrivals-header">
            <h3 class="brand-font">Novedades para ti</h3>
            <span class="pill">New drop</span>
        </div>

        <div class="new-slider" aria-label="Novedades del catálogo">
            <div class="new-track">
                <article class="new-card">
                    <div class="slide-visual">
                      <img src="<?= base_url('assets/img/products/base-2.jpg') ?>?v=<?= time() ?>"style="max-width:190%;max-height:180%;width:auto;height:auto;object-fit:contain;">
                    </div>
                    <div class="slide-body">
                        <span class="slide-kicker">Glow</span>
                        <h4 class="brand-font">Rose Veil</h4>
                        <p>Rubor con acabado luminoso y sensación ligera durante todo el día.</p>
                        <div class="slide-meta">
                            <strong>Q190.00</strong>
                            <span>Nuevo</span>
                        </div>
                    </div>
                </article>

                <article class="new-card">
                    <div class="slide-visual">
                          <img src="<?= base_url('assets/img/products/silk1.jpg') ?>?v=<?= time() ?>"style="max-width:190%;max-height:180%;width:auto;height:auto;object-fit:contain;">
                    </div>
                    <div class="slide-body">
                        <span class="slide-kicker">Care</span>
                        <h4 class="brand-font">Silk Serum</h4>
                        <p>Hidratación profunda con textura sedosa y brillo saludable.</p>
                        <div class="slide-meta">
                            <strong>Q210.00</strong>
                            <span>Top seller</span>
                        </div>
                    </div>
                </article>

                <article class="new-card">
                    <div class="slide-visual">
                          <img src="<?= base_url('assets/img/products/velvet3.jpg') ?>?v=<?= time() ?>"style="max-width:125%;max-height:125%;width:auto;height:auto;object-fit:contain;">
                    </div>
                    <div class="slide-body">
                        <span class="slide-kicker">Color</span>
                        <h4 class="brand-font">Velvet Bloom</h4>
                        <p>Labial mate con pigmentación intensa y duración prolongada.</p>
                        <div class="slide-meta">
                            <strong>Q160.00</strong>
                            <span>15% off</span>
                        </div>
                    </div>
                </article>

                <article class="new-card">
                    <div class="slide-visual">
                          <img src="<?= base_url('assets/img/products/iluminadores6.jpg') ?>?v=<?= time() ?>"style="max-width:145%;max-height:145%;width:auto;height:auto;object-fit:contain;">
                    </div>
                    <div class="slide-body">
                        <span class="slide-kicker">Finish</span>
                        <h4 class="brand-font">Soft Glow</h4>
                        <p>Set de brillo y contorneado para un look natural y refinado.</p>
                        <div class="slide-meta">
                            <strong>Q245.00</strong>
                            <span>Limited</span>
                        </div>
                    </div>
                </article>
            </div>
        </div>
    </div>

    <div class="spotlight-list">
        <div class="spotlight-item">
            <div class="mini-thumb">
                <img src="<?= base_url('assets/img/products/base6.jpg') ?>?v=<?= time() ?>" style="width:100%;height:100%;object-fit:cover;display:block;">
            </div>
            <small>Glow</small>
            <h4 class="brand-font">Radiance</h4>
            <span>Base ligera y de alto acabado.</span>
        </div>
        <div class="spotlight-item">
            <div class="mini-thumb">
                <img src="<?= base_url('assets/img/products/serum1.jpg') ?>?v=<?= time() ?>" style="width:100%;height:100%;object-fit:cover;display:block;">
            </div>
            <small>Care</small>
            <h4 class="brand-font">Nourish</h4>
            <span>Serum + humectación profunda.</span>
        </div>
        <div class="spotlight-item">
            <div class="mini-thumb">
                <img src="<?= base_url('assets/img/products/labiales1.jpg') ?>?v=<?= time() ?>" style="width:100%;height:100%;object-fit:cover;display:block;">
            </div>
            <small>Color</small>
            <h4 class="brand-font">Velvet</h4>
            <span>Labiales de largo impacto.</span>
        </div>
        <div class="spotlight-item">
            <div class="mini-thumb">
                <img src="<?= base_url('assets/img/products/sombras1.jpg') ?>?v=<?= time() ?>" style="width:100%;height:100%;object-fit:cover;display:block;">
            </div>
            <small>Finish</small>
            <h4 class="brand-font">Soft</h4>
            <span>Paletas de diversos colores.</span>
        </div>
    </div>

    <div id="catalogo" class="row g-4">
        <?php if (session()->getFlashdata('exito')): ?>
            <div class="col-12">
                <div class="alert alert-success mb-3"><?= esc(session()->getFlashdata('exito')) ?></div>
            </div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?>
            <div class="col-12">
                <div class="alert alert-danger mb-3"><?= esc(session()->getFlashdata('error')) ?></div>
            </div>
        <?php endif; ?>

        <?php foreach ($productos as $producto): ?>
        <div class="col-md-4 col-lg-3">
            <div class="product-card-client h-100">
                <div class="image-box">
                    <img src="<?= esc((isset($producto['imagen']) && preg_match('/^https?:\/\//i', $producto['imagen'])) ? $producto['imagen'] : base_url($producto['imagen'] ?? 'assets/img/products/base1.jpg')) ?>" alt="<?= esc($producto['nombre']) ?>" style="width:100%;height:100%;object-fit:cover;display:block;">
                </div>
                <div class="card-body d-flex flex-column">
                    <span class="category-pill"><?= esc($producto['categoria_nombre']) ?></span>
                    <h6 class="brand-font"><?= esc($producto['nombre']) ?></h6>
                    <p><?= esc($producto['descripcion']) ?></p>
                    <div class="meta mt-auto">
                        <strong>Q<?= number_format($producto['precio'], 2) ?></strong>
                        <span><?= (int) $producto['stock'] ?> disponibles</span>
                    </div>
                    <form method="post" action="<?= base_url('catalogo/agregarAlCarrito') ?>" class="mt-3">
                        <input type="hidden" name="id_producto" value="<?= (int) $producto['id_producto'] ?>">
                        <input type="hidden" name="cantidad" value="1">
                        <button type="submit" class="btn btn-lotus w-100" style="background: linear-gradient(135deg, #f2b4c3, #f9dde6) !important; color: #3a2a32 !important; border: 1px solid rgba(242,180,195,0.7);" <?= (int) $producto['stock'] <= 0 ? 'disabled' : '' ?>>
                            <?= (int) $producto['stock'] <= 0 ? 'Agotado' : 'Añadir al carrito' ?>
                        </button>
                    </form>
                </div>
            </div>
        </div>
        <?php endforeach; ?>

        <?php if (empty($productos)): ?>
            <div class="col-12">
                <p class="text-muted">No hay productos disponibles en esta categoría por el momento.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?= view('templates/footer') ?>
