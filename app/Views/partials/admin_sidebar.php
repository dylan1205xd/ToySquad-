<?php /** Menú lateral del administrador. Variable opcional: $active = 'resumen' | 'reportes'. */ $active = $active ?? 'resumen'; ?>
<aside class="admin-sidebar">
    <a class="brand" href="<?= e(url('dashboard.admin')) ?>"><span class="brand-mark"><i class="bi bi-stars"></i></span><span>Toy<span class="brand-accent">Squad</span></span></a>
    <div class="sidebar-caption">MENÚ PRINCIPAL</div>
    <a class="side-link <?= $active === 'resumen' ? 'active' : '' ?>" href="<?= e(url('dashboard.admin')) ?>#resumen"><i class="bi bi-grid-1x2"></i> Resumen</a>
    <a class="side-link" href="<?= e(url('dashboard.admin')) ?>#inventario"><i class="bi bi-box-seam"></i> Productos</a>
    <a class="side-link" href="<?= e(url('dashboard.admin')) ?>#pagos"><i class="bi bi-credit-card"></i> Métodos de pago</a>
    <a class="side-link <?= $active === 'reportes' ? 'active' : '' ?>" href="<?= e(url('report')) ?>"><i class="bi bi-bar-chart-line"></i> Reportes</a>
    <a class="side-link" href="<?= e(url('dashboard.admin')) ?>#usuarios"><i class="bi bi-people"></i> Usuarios y roles</a>
    <a class="side-link" href="<?= e(url('dashboard.client')) ?>"><i class="bi bi-shop"></i> Ver tienda</a>
    <div class="sidebar-bottom"><div class="avatar"><i class="bi bi-person-fill"></i></div><div><strong><?= e($user['nombres'] . ' ' . $user['apellidos']) ?></strong><small><span class="role-badge role-admin"><i class="bi bi-shield-check"></i> Administrador</span></small></div></div>
</aside>
