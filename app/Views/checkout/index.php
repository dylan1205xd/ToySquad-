<?php
$a = static fn(string $k): string => (string) ($address[$k] ?? '');
$icons = ['card' => 'bi-credit-card-2-front', 'pse' => 'bi-bank', 'wallet' => 'bi-phone', 'cod' => 'bi-truck', 'generic' => 'bi-cash-coin'];
$firstId = $methods ? (int) $methods[0]['id_metodo_pago'] : 0;
$selected = $selected ?: $firstId;
?>
<!doctype html>
<html lang="es"><head><title>Pagar | ToySquad</title><?php require __DIR__ . '/../partials/head.php'; ?></head>
<body class="store-body">
<?php require __DIR__ . '/../partials/store_nav.php'; ?>
<main class="container py-5 page-narrow">
    <div class="section-heading"><div><span class="eyebrow">PAGO DE PRUEBA</span><h2>Finalizar compra</h2><p>Esto es una simulación: no se realiza ningún cobro real ni se guardan datos de tarjeta.</p></div></div>
    <div class="demo-banner"><i class="bi bi-info-circle"></i><div><strong>Modo demostración.</strong> Tarjeta que aprueba: <code>4242 4242 4242 4242</code> · que rechaza: <code>4000 0000 0000 0002</code> · fecha futura y CVV cualquiera (ej. 12/30, 123).</div></div>
    <?php if (!empty($message)): ?><div class="alert <?= ($message['type'] ?? '') === 'error' ? 'alert-danger' : 'alert-success' ?>"><?= e($message['text'] ?? '') ?></div><?php endif; ?>

    <?php if (!$methods): ?>
        <div class="empty-catalog"><i class="bi bi-credit-card"></i><h3>No hay métodos de pago activos</h3><p>El administrador debe activar al menos uno en el panel.</p></div>
    <?php else: ?>
    <form method="post" action="<?= e(url('checkout.pay')) ?>" id="checkoutForm" autocomplete="off" novalidate data-geo="<?= e(json_encode($geo, JSON_UNESCAPED_UNICODE)) ?>">
        <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
        <div class="row g-4">
            <div class="col-lg-8">
                <section class="panel-card mb-4">
                    <h3><i class="bi bi-geo-alt me-2"></i>Dirección de envío</h3>
                    <div class="row g-3">
                        <div class="col-12"><label class="form-label" for="direccion">Dirección *</label><input class="form-control" id="direccion" name="direccion" maxlength="150" value="<?= e($a('direccion')) ?>" placeholder="Calle 45 # 12-30, apto 301"></div>
                        <div class="col-md-6"><label class="form-label" for="departamento">Departamento *</label>
                            <select class="form-select" id="departamento" name="departamento" required>
                                <option value="">Selecciona…</option>
                                <?php foreach ($geo as $dep => $cities): ?><option value="<?= e($dep) ?>" <?= $a('departamento') === $dep ? 'selected' : '' ?>><?= e($dep) ?></option><?php endforeach; ?>
                            </select></div>
                        <div class="col-md-6"><label class="form-label" for="ciudad">Ciudad *</label>
                            <select class="form-select" id="ciudad" name="ciudad" required data-selected="<?= e($a('ciudad')) ?>"><option value="">Primero elige el departamento</option></select></div>
                        <div class="col-md-6" id="localidadWrap" hidden><label class="form-label" for="localidad">Localidad (Bogotá) *</label>
                            <select class="form-select" id="localidad" name="localidad">
                                <option value="">Selecciona tu localidad…</option>
                                <?php foreach ($localidades as $loc): ?><option value="<?= e($loc) ?>" <?= $a('localidad') === $loc ? 'selected' : '' ?>><?= e($loc) ?></option><?php endforeach; ?>
                            </select></div>
                        <div class="col-md-6" id="barrioWrap"><label class="form-label" for="barrio">Barrio *</label><input class="form-control" id="barrio" name="barrio" maxlength="60" value="<?= e($a('barrio')) ?>"></div>
                        <div class="col-12"><label class="form-label" for="referencia">Referencia (opcional)</label><input class="form-control" id="referencia" name="referencia" maxlength="150" value="<?= e($a('referencia')) ?>" placeholder="Portería, torre, punto de referencia…"></div>
                    </div>
                </section>

                <section class="panel-card">
                    <h3><i class="bi bi-credit-card me-2"></i>Método de pago</h3>
                    <div class="pay-options">
                    <?php foreach ($methods as $m): $mid = (int) $m['id_metodo_pago']; ?>
                        <label class="pay-option">
                            <input type="radio" name="id_metodo_pago" value="<?= $mid ?>" data-kind="<?= e($m['kind']) ?>" <?= $mid === $selected ? 'checked' : '' ?>>
                            <span class="pay-card"><i class="bi <?= e($icons[$m['kind']] ?? 'bi-cash-coin') ?>"></i><b><?= e($m['nombre']) ?></b><small><?= e($m['descripcion'] ?? '') ?></small></span>
                        </label>
                    <?php endforeach; ?>
                    </div>

                    <div class="pay-fields" data-kind="card" hidden>
                        <div class="row g-3">
                            <div class="col-12"><label class="form-label" for="card_number">Número de tarjeta</label><input class="form-control" id="card_number" name="card_number" inputmode="numeric" maxlength="23" placeholder="4242 4242 4242 4242"></div>
                            <div class="col-12"><label class="form-label" for="card_name">Nombre en la tarjeta</label><input class="form-control" id="card_name" name="card_name" maxlength="60" placeholder="NOMBRE APELLIDO"></div>
                            <div class="col-6"><label class="form-label" for="card_expiry">Vencimiento (MM/AA)</label><input class="form-control" id="card_expiry" name="card_expiry" maxlength="5" inputmode="numeric" placeholder="12/30"></div>
                            <div class="col-6"><label class="form-label" for="card_cvv">CVV</label><input class="form-control" id="card_cvv" name="card_cvv" maxlength="4" inputmode="numeric" placeholder="123"></div>
                        </div>
                    </div>
                    <div class="pay-fields" data-kind="pse" hidden>
                        <div class="row g-3">
                            <div class="col-md-6"><label class="form-label" for="pse_bank">Banco</label><select class="form-select" id="pse_bank" name="pse_bank"><option value="">Selecciona…</option><?php foreach ($banks as $k => $label): ?><option value="<?= e($k) ?>"><?= e($label) ?></option><?php endforeach; ?></select></div>
                            <div class="col-md-3"><label class="form-label" for="pse_person">Tipo de persona</label><select class="form-select" id="pse_person" name="pse_person"><option value="natural">Natural</option><option value="juridica">Jurídica</option></select></div>
                            <div class="col-md-3"><label class="form-label" for="pse_doc">Documento</label><input class="form-control" id="pse_doc" name="pse_doc" inputmode="numeric" maxlength="12" placeholder="1012345678"></div>
                        </div>
                    </div>
                    <div class="pay-fields" data-kind="wallet" hidden>
                        <label class="form-label" for="wallet_phone">Celular de la billetera</label><input class="form-control" id="wallet_phone" name="wallet_phone" inputmode="numeric" maxlength="10" placeholder="3001234567">
                        <small class="form-hint">Si termina en 0000 el pago se rechaza (para probar).</small>
                    </div>
                    <div class="pay-fields" data-kind="cod" hidden><p class="pay-note"><i class="bi bi-truck me-1"></i>No pagas ahora: el pedido queda <b>pendiente</b> y el pago se registra al recibirlo.</p></div>
                    <div class="pay-fields" data-kind="generic" hidden><p class="pay-note"><i class="bi bi-check2-circle me-1"></i>Método de prueba: se aprobará automáticamente.</p></div>
                </section>
            </div>

            <div class="col-lg-4">
                <aside class="panel-card summary-card">
                    <h3>Tu pedido</h3>
                    <?php foreach ($lines as $l): ?>
                        <div class="sum-item"><span><?= e($l['product']['nombre']) ?> <em>× <?= (int) $l['qty'] ?></em></span><b><?= e(money($l['subtotal'])) ?></b></div>
                    <?php endforeach; ?>
                    <div class="sum-line sum-total"><span>Total</span><b><?= e(money($total)) ?></b></div>
                    <button class="btn btn-toysquad w-100 mt-3" type="submit" id="payBtn"><i class="bi bi-lock me-1"></i>Pagar <?= e(money($total)) ?></button>
                    <a class="btn btn-outline-light w-100 mt-2" href="<?= e(url('cart')) ?>">Volver al carrito</a>
                </aside>
            </div>
        </div>
    </form>
    <?php endif; ?>
</main>
<footer class="store-footer">Copyright &copy; ToySquad 2026 · Pagos de prueba, sin pasarela real</footer>
<script src="<?= e(asset('js/checkout.js')) ?>"></script>
</body></html>
