<?php
$isAdmin = ($user['rol'] ?? '') === 'ADMINISTRADOR';
$cartCount = \App\Core\Cart::count();
?>
<nav class="store-nav">
    <a class="brand" href="<?= e(url('dashboard.client')) ?>"><span class="brand-mark"><i class="bi bi-stars"></i></span><span>Toy<span class="brand-accent">Squad</span><small>FIGURAS DE COLECCIÓN</small></span></a>
    <div class="store-nav-links"><a href="<?= e(url('dashboard.client')) ?>">Catálogo</a><a href="<?= e(url('orders')) ?>">Mis pedidos</a></div>
    <div class="store-nav-right">
        <a class="cart-link" href="<?= e(url('cart')) ?>" aria-label="Carrito"><i class="bi bi-cart3"></i><?php if ($cartCount > 0): ?><span class="cart-badge"><?= (int) $cartCount ?></span><?php endif; ?></a>
        <span class="role-badge <?= $isAdmin ? 'role-admin' : 'role-buyer' ?>"><i class="bi <?= $isAdmin ? 'bi-shield-check' : 'bi-bag-heart' ?>"></i> <?= $isAdmin ? 'Administrador' : 'Comprador' ?></span>
        <span class="welcome-user">Hola, <?= e($user['nombres']) ?></span>
        <?php if ($isAdmin): ?><a class="btn btn-sm btn-toysquad" href="<?= e(url('dashboard.admin')) ?>"><i class="bi bi-speedometer2 me-1"></i>Panel admin</a><?php endif; ?>
        <form method="post" action="<?= e(url('auth.logout')) ?>"><input type="hidden" name="csrf_token" value="<?= e($csrf) ?>"><button class="btn btn-sm btn-outline-light" type="submit"><i class="bi bi-box-arrow-right me-1"></i>Salir</button></form>
    </div>
</nav>
