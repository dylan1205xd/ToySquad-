<!doctype html>
<html lang="es"><head><title>Carrito | ToySquad</title><?php require __DIR__ . '/../partials/head.php'; ?></head>
<body class="store-body">
<?php require __DIR__ . '/../partials/store_nav.php'; ?>
<main class="container py-5 page-narrow">
    <div class="section-heading"><div><span class="eyebrow">TU COMPRA</span><h2>Carrito</h2><p>Revisa las figuras antes de pagar.</p></div></div>
    <?php if (!empty($message)): ?><div class="alert <?= ($message['type'] ?? '') === 'error' ? 'alert-danger' : 'alert-success' ?>"><?= e($message['text'] ?? '') ?></div><?php endif; ?>

    <?php if (!$lines): ?>
        <div class="empty-catalog"><i class="bi bi-cart-x"></i><h3>Tu carrito está vacío</h3><p>Agrega figuras desde el catálogo.</p><a class="btn btn-toysquad mt-2" href="<?= e(url('dashboard.client')) ?>">Ver catálogo</a></div>
    <?php else: ?>
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="panel-card">
            <?php foreach ($lines as $l): $p = $l['product']; $img = image_src($p['imagen'] ?? null); ?>
                <div class="cart-row">
                    <div class="cart-thumb"><?php if ($img): ?><img src="<?= e($img) ?>" alt="<?= e($p['nombre']) ?>"><?php else: ?><i class="bi bi-box-seam"></i><?php endif; ?></div>
                    <div class="cart-info">
                        <strong><?= e($p['nombre']) ?></strong>
                        <small><?= e($p['franquicia'] ?? '') ?> · <?= e(money($p['precio'])) ?> c/u · <?= (int) $p['stock'] ?> disponibles</small>
                    </div>
                    <form method="post" action="<?= e(url('cart.update')) ?>" class="cart-qty">
                        <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>"><input type="hidden" name="id_producto" value="<?= (int) $p['id_producto'] ?>">
                        <input class="form-control form-control-sm" type="number" name="cantidad" min="1" max="<?= (int) min($p['stock'], \App\Core\Cart::MAX_QTY) ?>" value="<?= (int) $l['qty'] ?>" aria-label="Cantidad">
                        <button class="btn btn-sm btn-outline-light" type="submit">Actualizar</button>
                    </form>
                    <strong class="cart-sub"><?= e(money($l['subtotal'])) ?></strong>
                    <form method="post" action="<?= e(url('cart.remove')) ?>"><input type="hidden" name="csrf_token" value="<?= e($csrf) ?>"><input type="hidden" name="id_producto" value="<?= (int) $p['id_producto'] ?>"><button class="btn btn-sm btn-outline-danger" type="submit" aria-label="Quitar"><i class="bi bi-trash"></i></button></form>
                </div>
            <?php endforeach; ?>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="panel-card summary-card">
                <h3>Resumen</h3>
                <div class="sum-line"><span>Productos</span><b><?= (int) array_sum(array_column($lines, 'qty')) ?></b></div>
                <div class="sum-line sum-total"><span>Total</span><b><?= e(money($total)) ?></b></div>
                <a class="btn btn-toysquad w-100 mt-3" href="<?= e(url('checkout')) ?>"><i class="bi bi-credit-card me-1"></i>Ir a pagar</a>
                <a class="btn btn-outline-light w-100 mt-2" href="<?= e(url('dashboard.client')) ?>">Seguir comprando</a>
            </div>
        </div>
    </div>
    <?php endif; ?>
</main>
<footer class="store-footer">Copyright &copy; ToySquad 2026 · Tienda de figuras coleccionables</footer>
</body></html>
