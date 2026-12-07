<?php
$pill = static fn(string $s): string => match ($s) {
    'pagado', 'enviado', 'entregado', 'aprobado' => 'status-active',
    'pendiente' => 'status-pending',
    default => 'status-inactive',
};
$maxDay = 0.0;
foreach ($daily as $d) { $maxDay = max($maxDay, (float) $d['ventas']); }
$active = 'reportes';
$qs = static fn(string $tipo): string => url('report.csv') . '&tipo=' . $tipo . '&desde=' . rawurlencode($from) . '&hasta=' . rawurlencode($to);
?>
<!doctype html>
<html lang="es"><head><title>Reportes | ToySquad</title><?php require __DIR__ . '/../partials/head.php'; ?></head>
<body class="admin-body">
<div class="admin-layout">
    <?php require __DIR__ . '/../partials/admin_sidebar.php'; ?>
    <main class="admin-main">
        <header class="admin-topbar">
            <div><span class="eyebrow">TOYSQUAD / ADMIN</span><h1>Reportes</h1><p>Ventas, productos, métodos de pago e inventario. Periodo: <?= e(date('d/m/Y', strtotime($from))) ?> – <?= e(date('d/m/Y', strtotime($to))) ?></p></div>
            <div class="topbar-actions no-print">
                <button class="btn btn-toysquad" type="button" onclick="window.print()"><i class="bi bi-printer me-1"></i>Imprimir / PDF</button>
                <a class="btn btn-outline-light" href="<?= e(url('dashboard.admin')) ?>"><i class="bi bi-arrow-left me-1"></i>Panel</a>
            </div>
        </header>

        <form method="get" action="<?= e(url('report')) ?>" class="report-filter no-print">
            <input type="hidden" name="r" value="report">
            <div><label class="form-label" for="desde">Desde</label><input class="form-control" type="date" id="desde" name="desde" value="<?= e($from) ?>"></div>
            <div><label class="form-label" for="hasta">Hasta</label><input class="form-control" type="date" id="hasta" name="hasta" value="<?= e($to) ?>"></div>
            <button class="btn btn-toysquad" type="submit"><i class="bi bi-funnel me-1"></i>Aplicar</button>
        </form>

        <section class="stats-grid">
            <article class="stat-card"><span class="stat-icon green"><i class="bi bi-cash-stack"></i></span><span class="stat-label">Ventas confirmadas</span><strong class="stat-money"><?= e(money($summary['ventas'])) ?></strong><small><?= (int) $summary['confirmados'] ?> pedidos pagados, enviados o entregados</small></article>
            <article class="stat-card"><span class="stat-icon blue"><i class="bi bi-receipt"></i></span><span class="stat-label">Pedidos del periodo</span><strong><?= (int) $summary['pedidos'] ?></strong><small><?= (int) $summary['cancelados'] ?> cancelados (pago rechazado)</small></article>
            <article class="stat-card"><span class="stat-icon purple"><i class="bi bi-graph-up"></i></span><span class="stat-label">Ticket promedio</span><strong class="stat-money"><?= e(money($summary['ticket'])) ?></strong><small><?= (int) $summary['unidades'] ?> unidades vendidas</small></article>
            <article class="stat-card"><span class="stat-icon orange"><i class="bi bi-hourglass-split"></i></span><span class="stat-label">Por cobrar</span><strong class="stat-money"><?= e(money($summary['por_cobrar'])) ?></strong><small>Pedidos pendientes (contra entrega)</small></article>
        </section>

        <section class="inventory-panel mb-4">
            <div class="panel-heading"><div><h2>Ventas por día</h2><p>Solo ventas confirmadas.</p></div></div>
            <?php if (!$daily): ?><p class="text-secondary mb-0">No hay ventas confirmadas en este periodo.</p>
            <?php else: foreach ($daily as $d): $pct = $maxDay > 0 ? max(2, round((float) $d['ventas'] / $maxDay * 100)) : 0; ?>
                <div class="bar-row"><span class="bar-label"><?= e(date('d/m', strtotime((string) $d['dia']))) ?></span><div class="bar-track"><div class="bar-fill" style="width:<?= (int) $pct ?>%"></div></div><span class="bar-value"><?= e(money($d['ventas'])) ?> <small>(<?= (int) $d['pedidos'] ?>)</small></span></div>
            <?php endforeach; endif; ?>
        </section>

        <section class="inventory-panel mb-4">
            <div class="panel-heading"><div><h2><?= e($types['ventas']) ?></h2><p>Un renglón por pedido (máx. 500 en pantalla; el CSV trae todos).</p></div><a class="btn btn-sm btn-outline-light no-print" href="<?= e($qs('ventas')) ?>"><i class="bi bi-filetype-csv me-1"></i>Exportar CSV</a></div>
            <div class="table-responsive"><table class="table admin-table align-middle"><thead><tr><th>PEDIDO</th><th>FECHA</th><th>COMPRADOR</th><th>MÉTODO</th><th>PAGO</th><th>ESTADO</th><th class="text-end">TOTAL</th></tr></thead><tbody>
            <?php if (!$sales): ?><tr><td colspan="7" class="text-center py-4 text-secondary">Sin pedidos en este periodo.</td></tr>
            <?php else: foreach ($sales as $s): ?>
                <tr><td><strong><?= e($s['numero_pedido']) ?></strong></td><td><?= e(date('d/m/Y H:i', strtotime((string) $s['fecha_pedido']))) ?></td><td><?= e($s['comprador']) ?><small><?= e($s['correo']) ?></small></td><td><?= e($s['metodo']) ?></td>
                    <td><span class="status-pill <?= $pill((string) $s['estado_pago']) ?>"><?= e(ucfirst((string) $s['estado_pago'])) ?></span></td>
                    <td><span class="status-pill <?= $pill((string) $s['estado']) ?>"><?= e(ucfirst((string) $s['estado'])) ?></span></td>
                    <td class="text-end"><?= e(money($s['total'])) ?></td></tr>
            <?php endforeach; endif; ?>
            </tbody></table></div>
        </section>

        <div class="row g-4 mb-4">
            <div class="col-xl-6"><section class="inventory-panel h-100">
                <div class="panel-heading"><div><h2><?= e($types['productos']) ?></h2><p>Top 10 por unidades.</p></div><a class="btn btn-sm btn-outline-light no-print" href="<?= e($qs('productos')) ?>"><i class="bi bi-filetype-csv me-1"></i>CSV</a></div>
                <div class="table-responsive"><table class="table admin-table align-middle"><thead><tr><th>PRODUCTO</th><th class="text-end">UNIDADES</th><th class="text-end">INGRESOS</th></tr></thead><tbody>
                <?php if (!$top): ?><tr><td colspan="3" class="text-center py-4 text-secondary">Sin ventas en este periodo.</td></tr>
                <?php else: foreach ($top as $t): ?><tr><td><strong><?= e($t['nombre']) ?></strong><small><?= e($t['franquicia']) ?></small></td><td class="text-end"><?= (int) $t['unidades'] ?></td><td class="text-end"><?= e(money($t['ingresos'])) ?></td></tr><?php endforeach; endif; ?>
                </tbody></table></div>
            </section></div>
            <div class="col-xl-6"><section class="inventory-panel h-100">
                <div class="panel-heading"><div><h2><?= e($types['metodos']) ?></h2><p>Intentos de pago por método.</p></div><a class="btn btn-sm btn-outline-light no-print" href="<?= e($qs('metodos')) ?>"><i class="bi bi-filetype-csv me-1"></i>CSV</a></div>
                <div class="table-responsive"><table class="table admin-table align-middle"><thead><tr><th>MÉTODO</th><th class="text-end">OK</th><th class="text-end">PEND.</th><th class="text-end">RECH.</th><th class="text-end">MONTO APROBADO</th></tr></thead><tbody>
                <?php if (!$methods): ?><tr><td colspan="5" class="text-center py-4 text-secondary">Sin pagos en este periodo.</td></tr>
                <?php else: foreach ($methods as $m): ?><tr><td><strong><?= e($m['metodo']) ?></strong></td><td class="text-end"><?= (int) $m['aprobados'] ?></td><td class="text-end"><?= (int) $m['pendientes'] ?></td><td class="text-end"><?= (int) $m['rechazados'] ?></td><td class="text-end"><?= e(money($m['monto_aprobado'])) ?></td></tr><?php endforeach; endif; ?>
                </tbody></table></div>
            </section></div>
        </div>

        <section class="inventory-panel mb-4">
            <div class="panel-heading"><div><h2><?= e($types['inventario']) ?></h2><p>Estado actual del stock (no depende de las fechas). En rojo: 3 unidades o menos.</p></div><a class="btn btn-sm btn-outline-light no-print" href="<?= e($qs('inventario')) ?>"><i class="bi bi-filetype-csv me-1"></i>Exportar CSV</a></div>
            <div class="table-responsive"><table class="table admin-table align-middle"><thead><tr><th>PRODUCTO</th><th>FRANQUICIA</th><th>CATEGORÍA</th><th class="text-end">PRECIO</th><th class="text-end">STOCK</th><th class="text-end">VALOR</th><th>ESTADO</th></tr></thead><tbody>
            <?php foreach ($inventory as $p): $low = (int) $p['stock'] <= 3; ?>
                <tr><td><strong><?= e($p['nombre']) ?></strong></td><td><?= e($p['franquicia']) ?></td><td><?= e($p['categoria']) ?></td><td class="text-end"><?= e(money($p['precio'])) ?></td>
                    <td class="text-end <?= $low ? 'stock-low' : '' ?>"><?= (int) $p['stock'] ?></td><td class="text-end"><?= e(money($p['valor'])) ?></td>
                    <td><span class="status-pill <?= (int) $p['estado'] === 1 ? 'status-active' : 'status-inactive' ?>"><?= (int) $p['estado'] === 1 ? 'Activo' : 'Inactivo' ?></span></td></tr>
            <?php endforeach; ?>
            </tbody></table></div>
        </section>
    </main>
</div>
</body></html>
