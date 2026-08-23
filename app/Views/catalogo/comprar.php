<?= view('templates/header') ?>

<style>
    .cart-shell {
        padding-top: 0.8rem;
    }

    .cart-header {
        background: linear-gradient(135deg, rgba(255,255,255,0.72), rgba(247,236,231,0.95));
        border: 1px solid rgba(234, 222, 216, 0.9);
        border-radius: 30px;
        padding: 1.6rem 1.7rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 1rem;
        flex-wrap: wrap;
        box-shadow: 0 24px 44px -32px rgba(71,58,53,0.24);
    }

    .cart-header h2 {
        margin: 0;
        font-size: clamp(2.2rem, 4vw, 3rem);
        color: var(--lotus-text);
    }

    .header-actions {
        display: flex;
        align-items: center;
        gap: 0.8rem;
        flex-wrap: wrap;
    }

    .cart-header .badge-rol {
        font-size: 0.8rem;
        padding: 0.5rem 0.8rem;
    }

    .cart-grid {
        display: grid;
        grid-template-columns: 1.3fr 0.7fr;
        gap: 1.5rem;
        margin-top: 1.8rem;
    }

    .cart-items {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    .cart-item {
        display: grid;
        grid-template-columns: 110px 1fr auto;
        gap: 1rem;
        align-items: center;
        background: rgba(255,255,255,0.8);
        border: 1px solid rgba(234, 222, 216, 0.9);
        border-radius: 24px;
        padding: 1rem;
        box-shadow: 0 18px 38px -32px rgba(71,58,53,0.22);
    }

    .cart-thumb {
        height: 110px;
        border-radius: 18px;
        overflow: hidden;
        background: linear-gradient(135deg, rgba(214,168,162,0.22), rgba(243,231,220,0.85));
    }

    .cart-item h5 {
        font-size: 1.5rem;
        margin: 0.2rem 0;
        color: var(--lotus-text);
    }

    .cart-item p {
        margin: 0;
        color: var(--lotus-muted);
        font-size: 0.9rem;
    }

    .item-meta {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        margin-top: 0.9rem;
        flex-wrap: wrap;
    }

    .qty-box {
        display: inline-flex;
        align-items: center;
        border: 1px solid rgba(234,222,216,0.9);
        border-radius: 999px;
        overflow: hidden;
        background: rgba(255,255,255,0.7);
        padding: 0.35rem 0.8rem;
    }

    .qty-box span {
        min-width: 30px;
        text-align: center;
        font-weight: 600;
        color: var(--lotus-text);
    }

    .price-tag {
        font-weight: 700;
        color: var(--lotus-dark);
        font-size: 1.05rem;
    }

    .summary-card {
        background: rgba(255,255,255,0.8);
        border: 1px solid rgba(234, 222, 216, 0.9);
        border-radius: 26px;
        padding: 1.3rem;
        box-shadow: 0 18px 38px -28px rgba(71,58,53,0.22);
        height: fit-content;
    }

    .summary-card h3 {
        font-size: 2rem;
        margin-bottom: 1.2rem;
        color: var(--lotus-text);
    }

    .summary-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0.6rem 0;
        color: var(--lotus-muted);
    }

    .summary-row.total {
        margin-top: 0.8rem;
        padding-top: 1rem;
        border-top: 1px solid var(--lotus-line);
        color: var(--lotus-text);
        font-weight: 700;
        font-size: 1.08rem;
    }

    .checkout-btn {
        width: 100%;
        border: none;
        border-radius: 999px;
        background: linear-gradient(135deg, var(--lotus-rose), var(--lotus-rose-soft));
        color: var(--lotus-dark);
        padding: 0.95rem 1rem;
        font-weight: 700;
        margin-top: 1rem;
    }

    .checkout-panel,
    .success-panel {
        margin-top: 1.5rem;
        background: rgba(255,255,255,0.82);
        border: 1px solid rgba(234, 222, 216, 0.9);
        border-radius: 28px;
        padding: 1.5rem;
        box-shadow: 0 18px 38px -30px rgba(71,58,53,0.22);
    }

    .checkout-panel h3,
    .success-panel h3 {
        margin-bottom: 1rem;
        color: var(--lotus-text);
        font-size: clamp(2rem, 4vw, 2.5rem);
    }

    .checkout-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 1rem 1.2rem;
    }

    .field-group {
        display: flex;
        flex-direction: column;
        gap: 0.45rem;
    }

    .field-group label {
        font-size: 0.8rem;
        font-weight: 700;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        color: var(--lotus-muted);
    }

    .field-group input,
    .field-group select {
        width: 100%;
        border: 1px solid rgba(234,222,216,0.9);
        border-radius: 14px;
        background: rgba(255,255,255,0.82);
        padding: 0.8rem 0.9rem;
        color: var(--lotus-text);
    }

    .points-row {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        flex-wrap: wrap;
        margin-top: 0.6rem;
    }

    .points-row input[type="number"] {
        width: 110px;
    }

    .inline-check {
        display: inline-flex;
        align-items: center;
        gap: 0.55rem;
        margin-top: 0.75rem;
        color: var(--lotus-text);
        font-weight: 600;
    }

    .pay-actions {
        display: flex;
        justify-content: flex-end;
        margin-top: 1.5rem;
    }

    .success-panel {
        text-align: center;
    }

    .success-icon {
        width: 72px;
        height: 72px;
        border-radius: 50%;
        background: linear-gradient(135deg, rgba(130, 182, 126, 0.22), rgba(96, 162, 110, 0.38));
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        color: #2f6d3b;
        margin-bottom: 0.75rem;
    }

    .rating-box {
        display: inline-flex;
        align-items: center;
        gap: 0.8rem;
        flex-wrap: wrap;
        justify-content: center;
        margin: 1rem 0 0.7rem;
    }

    .star-rating {
        display: inline-flex;
        gap: 0.35rem;
    }

    .star-btn {
        border: 1px solid rgba(234,222,216,0.9);
        background: rgba(255,255,255,0.86);
        width: 42px;
        height: 42px;
        border-radius: 50%;
        font-size: 1.35rem;
        color: #d3c2b8;
    }

    .star-btn.active {
        background: rgba(214,168,162,0.18);
        color: #d49a39;
        border-color: rgba(214,168,162,0.45);
    }

    .empty-state {
        background: rgba(255,255,255,0.8);
        border: 1px solid rgba(234, 222, 216, 0.9);
        border-radius: 22px;
        padding: 2rem 1.2rem;
        text-align: center;
        color: var(--lotus-muted);
        margin-top: 1.5rem;
    }

    .alert-box {
        margin-top: 0.75rem;
        padding: 0.8rem 1rem;
        border-radius: 12px;
        background: rgba(255, 233, 233, 0.9);
        color: #983939;
        border: 1px solid rgba(196, 111, 111, 0.26);
    }

    .alert-box.success {
        background: rgba(232, 247, 236, 0.9);
        color: #2b6d45;
        border-color: rgba(116, 174, 129, 0.4);
    }

    @media (max-width: 900px) {
        .cart-grid,
        .checkout-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 520px) {
        .cart-item {
            grid-template-columns: 1fr;
            text-align: center;
        }
        .item-meta {
            justify-content: center;
        }
        .pay-actions {
            justify-content: stretch;
        }
        .pay-actions .btn {
            width: 100%;
        }
    }
</style>

<div class="cart-shell">
    <div class="cart-header">
        <h2 class="brand-font">Carrito de compra</h2>
        <div class="header-actions">
            <a href="<?= base_url('catalogo') ?>" class="btn btn-outline-lotus btn-sm">Seguir comprando</a>
            <span class="badge-rol">Puntos: <?= esc($usuario['puntos']) ?></span>
        </div>
    </div>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert-box"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('exito')): ?>
        <div class="alert-box success"><?= esc(session()->getFlashdata('exito')) ?></div>
    <?php endif; ?>

    <?php if (empty($items)): ?>
        <div class="empty-state">
            <h4 class="brand-font">Tu carrito está vacío</h4>
            <p>Agrega productos desde el catálogo para continuar con tu compra.</p>
            <a href="<?= base_url('catalogo') ?>" class="btn btn-lotus btn-sm" style="background: linear-gradient(135deg, #f2b4c3, #f9dde6) !important; color: #3a2a32 !important; border: 1px solid rgba(242,180,195,0.7);">Ver catálogo</a>
        </div>
    <?php else: ?>
        <div class="cart-grid">
            <div class="cart-items">
                <?php foreach ($items as $item): ?>
                    <article class="cart-item">
                        <div class="cart-thumb">
                            <img src="<?= esc((isset($item['imagen']) && preg_match('/^https?:\/\//i', $item['imagen'])) ? $item['imagen'] : base_url($item['imagen'] ?? 'assets/img/products/base1.jpg')) ?>" alt="<?= esc($item['nombre']) ?>" style="width:100%;height:100%;object-fit:cover;display:block;">
                        </div>
                        <div>
                            <small class="text-muted text-uppercase" style="letter-spacing:.14em; font-size:.68rem;"><?= esc($item['categoria']) ?></small>
                            <h5 class="brand-font"><?= esc($item['nombre']) ?></h5>
                            <p>Stock disponible: <?= (int) $item['stock_disponible'] ?> · precio unitario Q<?= number_format($item['precio'], 2) ?></p>
                            <div class="item-meta">
                                <div class="qty-box">
                                    <span><?= (int) $item['cantidad'] ?></span>
                                </div>
                                <span class="price-tag">Q<?= number_format($item['precio'] * $item['cantidad'], 2) ?></span>
                            </div>
                        </div>
                        <form method="post" action="<?= base_url('catalogo/quitarDelCarrito/' . $item['id_producto']) ?>">
                            <button type="submit" class="btn btn-outline-lotus btn-sm">Quitar</button>
                        </form>
                    </article>
                <?php endforeach; ?>
            </div>

            <aside class="summary-card">
                <h3 class="brand-font">Resumen</h3>
                <div class="summary-row"><span>Subtotal</span><span>Q<?= number_format($subtotal, 2) ?></span></div>
                <div class="summary-row"><span>Envío</span><span>Q<?= number_format($envio, 2) ?></span></div>
                <div class="summary-row"><span>Descuento</span><span>-Q<?= number_format($puntosUsados, 2) ?></span></div>
                <div class="summary-row total"><span>Total</span><span>Q<?= number_format(max(0, $subtotal + $envio - $puntosUsados), 2) ?></span></div>
                <button class="checkout-btn" type="button" id="goToCheckout">Ir a pagar</button>
            </aside>
        </div>
    <?php endif; ?>

    <div id="checkoutPanel" class="checkout-panel" <?= empty($items) ? 'hidden' : '' ?>>
        <h3 class="brand-font">Confirmar pago</h3>
        <form method="post" action="<?= base_url('catalogo/confirmarCompra') ?>">
            <div class="checkout-grid">
                <div class="field-group">
                    <label for="nombreCompleto">Nombre completo</label>
                    <input id="nombreCompleto" name="nombre" type="text" value="<?= esc(session()->get('nombre') ?? '') ?>" required>
                </div>
                <div class="field-group">
                    <label for="correoPagar">Correo</label>
                    <input id="correoPagar" name="correo" type="email" value="<?= esc(session()->get('correo') ?? '') ?>" required>
                </div>
                <div class="field-group">
                    <label for="telefonoPagar">Teléfono</label>
                    <input id="telefonoPagar" name="telefono" type="tel" placeholder="Ej: 5555-1234" required>
                </div>
                <div class="field-group">
                    <label for="direccionPagar">Dirección</label>
                    <input id="direccionPagar" name="direccion" type="text" placeholder="Tu dirección" required>
                </div>
                <div class="field-group">
                    <label for="metodoPago">Método de pago</label>
                    <select id="metodoPago" name="metodo_pago" required>
                        <option value="">Selecciona</option>
                        <option value="Tarjeta de crédito">Tarjeta de crédito</option>
                        <option value="Tarjeta de débito">Tarjeta de débito</option>
                        <option value="Transferencia bancaria">Transferencia bancaria</option>
                        <option value="Pago en efectivo">Pago en efectivo</option>
                    </select>
                </div>
                <div class="field-group">
                    <label for="nombreTarjeta">Nombre del titular</label>
                    <input id="nombreTarjeta" name="titular" type="text" required>
                </div>
                <div class="field-group">
                    <label for="numeroTarjeta">Número de tarjeta</label>
                    <input id="numeroTarjeta" name="numero_tarjeta" type="text" inputmode="numeric" placeholder="1234 5678 9012 3456" required>
                </div>
                <div class="field-group">
                    <label for="vencimientoTarjeta">Vencimiento</label>
                    <input id="vencimientoTarjeta" name="vencimiento" type="text" placeholder="MM/AA" required>
                </div>
                <div class="field-group">
                    <label for="cvvTarjeta">CVV</label>
                    <input id="cvvTarjeta" name="cvv" type="password" inputmode="numeric" maxlength="4" required>
                </div>
                <div class="field-group" style="grid-column: 1 / -1;">
                    <label>Usar puntos</label>
                    <div class="points-row">
                        <label class="inline-check"><input id="usarPuntos" name="usar_puntos" type="checkbox" value="1"> Aplicar descuento con puntos</label>
                        <input id="pointsInput" name="puntos_usados" type="number" min="0" max="<?= (int) ($maximosPuntos ?? 0) ?>" value="0" step="1" placeholder="0">
                        <small class="text-muted">Máximo <?= (int) ($maximosPuntos ?? 0) ?> puntos</small>
                    </div>
                </div>
            </div>

            <div class="pay-actions">
                <button type="submit" class="btn btn-lotus" style="background: linear-gradient(135deg, #f2b4c3, #f9dde6) !important; color: #3a2a32 !important; border: 1px solid rgba(242,180,195,0.7);">Confirmar pago</button>
            </div>
        </form>
    </div>

    <?php if (session()->getFlashdata('exito')): ?>
        <div class="success-panel" style="display:block;">
            <div class="success-icon">✓</div>
            <h3 class="brand-font">¡Compra finalizada!</h3>
            <p>Gracias por tu compra en Lotus Elegance.</p>
            <div class="rating-box">
                <span>Califica el proceso de compra</span>
                <div class="star-rating" aria-label="Calificación del pedido">
                    <button type="button" class="star-btn" data-value="1" aria-label="1 estrella">★</button>
                    <button type="button" class="star-btn" data-value="2" aria-label="2 estrellas">★</button>
                    <button type="button" class="star-btn" data-value="3" aria-label="3 estrellas">★</button>
                    <button type="button" class="star-btn" data-value="4" aria-label="4 estrellas">★</button>
                    <button type="button" class="star-btn" data-value="5" aria-label="5 estrellas">★</button>
                </div>
            </div>
            <div class="success-actions">
                <a href="<?= base_url('catalogo') ?>" class="btn btn-lotus">Seguir comprando</a>
            </div>
        </div>
    <?php endif; ?>
</div>

<script>
    const pointsCheckbox = document.getElementById('usarPuntos');
    const pointsInput = document.getElementById('pointsInput');
    if (pointsCheckbox && pointsInput) {
        const updatePointsStatus = () => {
            pointsInput.disabled = !pointsCheckbox.checked;
            if (!pointsCheckbox.checked) {
                pointsInput.value = 0;
            }
        };
        pointsCheckbox.addEventListener('change', updatePointsStatus);
        updatePointsStatus();
    }

    document.getElementById('goToCheckout')?.addEventListener('click', () => {
        const panel = document.getElementById('checkoutPanel');
        if (panel) {
            panel.hidden = false;
            panel.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    });

    document.querySelectorAll('.star-btn').forEach((button) => {
        button.addEventListener('click', () => {
            const value = Number(button.dataset.value);
            document.querySelectorAll('.star-btn').forEach((star) => {
                star.classList.toggle('active', Number(star.dataset.value) <= value);
            });
        });
    });
</script>

<?= view('templates/footer') ?>
