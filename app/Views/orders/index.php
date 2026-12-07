<?php
$pill = static fn(string $s): string => match ($s) {
    'pagado', 'enviado', 'entregado', 'aprobado' => 'status-active',
    'pendiente' => 'status-pending',
    default => 'status-inactive',
};
?>
<!doctype html>
<html lang="es"><head><title>Mis pedidos | ToySquad</title><?php require __DIR__ . '/../partials/head.php'; ?></head>
<body class="store-body">
<?php require __DIR__ . '/../partials/store_nav.php'; ?>
<main class="container py-5 page-narrow">
    <div class="section-heading"><div><span class="eyebrow">HISTORIAL</span><h2>Mis pedidos</h2><p>Compras hechas con pagos de prueba.</p></div></div>
    <?php if (!empty($message)): ?><div class="alert <?= ($message['type'] ?? '') === 'error' ? 'alert-danger' : 'alert-success' ?>"><?= e($message['text'] ?? '') ?></div><?php endif; ?>

    <?php if (!$orders): ?>
        <div class="empty-catalog"><i class="bi bi-receipt"></i><h3>Aún no tienes pedidos</h3><p>Cuando completes una compra aparecerá aquí.</p><a class="btn btn-toysquad mt-2" href="<?= e(url('dashboard.client')) ?>">Ver catálogo</a></div>
    <?php else: foreach ($orders as $o): ?>
        <article class="panel-card order-card mb-3">
            <header class="order-head">
                <div><strong><?= e($o['numero_pedido']) ?></strong><small><?= e(date('d/m/Y H:i', strtotime((string) $o['fecha_pedido']))) ?></small></div>
                <div class="order-pills">
                    <span class="status-pill <?= $pill((string) $o['estado']) ?>">Pedido: <?= e(ucfirst((string) $o['estado'])) ?></span>
                    <?php if ($o['estado_pago']): ?><span class="status-pill <?= $pill((string) $o['estado_pago']) ?>">Pago: <?= e(ucfirst((string) $o['estado_pago'])) ?></span><?php endif; ?>
                </div>
            </header>
            <ul class="order-items">
                <?php foreach ($o['items'] as $it): ?><li><span><?= e($it['nombre']) ?> <em>× <?= (int) $it['cantidad'] ?></em></span><b><?= e(money((float) $it['precio_unitario'] * (int) $it['cantidad'])) ?></b></li><?php endforeach; ?>
            </ul>
            <footer class="order-foot"><span><?= e($o['metodo'] ?? '—') ?><?= $o['referencia'] ? ' · Ref. ' . e($o['referencia']) : '' ?></span><strong><?= e(money($o['total'])) ?></strong></footer>
        </article>
    <?php endforeach; endif; ?>
</main>
<footer class="store-footer">Copyright &copy; ToySquad 2026 · Tienda de figuras coleccionables</footer>
</body></html>
