<?php
$isAdmin = ($user['rol'] ?? '') === 'ADMINISTRADOR';
$franchises = [];
foreach ($products as $p) { $f = $p['franquicia'] ?? 'Otros'; $franchises[$f] = ($franchises[$f] ?? 0) + 1; }
ksort($franchises);
$hero = array_values(array_filter($products, fn($p) => !empty($p['imagen'])));
$hero = array_slice($hero, 0, 3);
?>
<!doctype html>
<html lang="es"><head><title>ToySquad | Tienda de figuras</title><?php require __DIR__ . '/../partials/head.php'; ?></head>
<body class="store-body">
<nav class="store-nav">
    <a class="brand" href="<?= e(url('dashboard.client')) ?>"><span class="brand-mark"><i class="bi bi-stars"></i></span><span>Toy<span class="brand-accent">Squad</span><small>FIGURAS DE COLECCIÓN</small></span></a>
    <div class="store-nav-links"><a href="#catalogo">Catálogo</a><a href="#franquicias">Franquicias</a><a href="<?= e(url('orders')) ?>">Mis pedidos</a></div>
    <div class="store-nav-right">
        <?php $cartCount = \App\Core\Cart::count(); ?><a class="cart-link" href="<?= e(url('cart')) ?>" aria-label="Carrito"><i class="bi bi-cart3"></i><?php if ($cartCount > 0): ?><span class="cart-badge"><?= (int) $cartCount ?></span><?php endif; ?></a>
        <span class="role-badge <?= $isAdmin ? 'role-admin' : 'role-buyer' ?>"><i class="bi <?= $isAdmin ? 'bi-shield-check' : 'bi-bag-heart' ?>"></i> <?= $isAdmin ? 'Administrador' : 'Comprador' ?></span>
        <span class="welcome-user">Hola, <?= e($user['nombres']) ?></span>
        <?php if ($isAdmin): ?><a class="btn btn-sm btn-toysquad" href="<?= e(url('dashboard.admin')) ?>"><i class="bi bi-speedometer2 me-1"></i>Panel admin</a><?php endif; ?>
        <form method="post" action="<?= e(url('auth.logout')) ?>"><input type="hidden" name="csrf_token" value="<?= e($csrf) ?>"><button class="btn btn-sm btn-outline-light" type="submit"><i class="bi bi-box-arrow-right me-1"></i>Salir</button></form>
    </div>
</nav>

<header class="store-hero">
    <div class="container"><div class="row align-items-center g-5">
        <div class="col-lg-6">
            <span class="eyebrow">TIENDA DE FIGURAS COLECCIONABLES</span>
            <h1>Las figuras que<br>completan tu <span>colección.</span></h1>
            <p>Figuras de acción, estatuas y ediciones especiales de Marvel, DC, anime y Star Wars. Elige tu favorita y llévala a tu repisa.</p>
            <div class="hero-actions"><a class="btn btn-toysquad btn-lg" href="#catalogo">Ver el catálogo <i class="bi bi-arrow-down ms-2"></i></a></div>
            <div class="hero-stats">
                <div><strong><?= count($products) ?></strong><span>Figuras</span></div>
                <div><strong><?= count($franchises) ?></strong><span>Franquicias</span></div>
                <div><strong><?= count(array_filter($products, fn($p) => $p['condicion'] === 'sellado')) ?></strong><span>Selladas</span></div>
            </div>
        </div>
        <div class="col-lg-6 d-none d-lg-block"><div class="hero-collage">
            <?php foreach ($hero as $i => $p): ?><figure class="hero-fig hero-fig-<?= $i + 1 ?>"><img src="<?= e(image_src($p['imagen'])) ?>" alt="<?= e($p['nombre']) ?>"></figure><?php endforeach; ?>
        </div></div>
    </div></div>
</header>

<main class="container py-5" id="catalogo">
    <?php if (!empty($message)): ?><div class="alert <?= ($message['type'] ?? '') === 'error' ? 'alert-danger' : 'alert-success' ?>"><?= e($message['text'] ?? '') ?></div><?php endif; ?>
    <div class="section-heading">
        <div><span class="eyebrow">TOYSQUAD COLLECTION</span><h2>Catálogo de figuras</h2><p>Productos activos con unidades disponibles.</p></div>
        <span class="catalog-count"><span id="visibleCount"><?= count($products) ?></span> de <?= count($products) ?> figuras</span>
    </div>

    <?php if ($products): ?>
    <div class="catalog-toolbar" id="franquicias">
        <div class="chips" id="franchiseChips">
            <button type="button" class="chip active" data-franchise="">Todas <em><?= count($products) ?></em></button>
            <?php foreach ($franchises as $name => $n): ?><button type="button" class="chip" data-franchise="<?= e($name) ?>"><?= e($name) ?> <em><?= $n ?></em></button><?php endforeach; ?>
        </div>
        <div class="toolbar-controls">
            <div class="search-box"><i class="bi bi-search"></i><input type="search" id="searchInput" placeholder="Buscar figura, personaje o marca…" aria-label="Buscar"></div>
            <select id="sortSelect" class="form-select" aria-label="Ordenar"><option value="new">Más recientes</option><option value="price-asc">Precio: menor a mayor</option><option value="price-desc">Precio: mayor a menor</option><option value="name">Nombre A-Z</option></select>
        </div>
    </div>
    <?php endif; ?>

    <div class="row g-4" id="productGrid">
    <?php if (!$products): ?>
        <div class="col-12"><div class="empty-catalog"><i class="bi bi-box-seam"></i><h3>El catálogo se está preparando</h3><p>Todavía no hay figuras publicadas con stock disponible.<?= $isAdmin ? ' Ve al panel de administración para agregar la primera.' : '' ?></p><?php if ($isAdmin): ?><form method="post" action="<?= e(url('product.seed')) ?>" class="d-inline"><input type="hidden" name="csrf_token" value="<?= e($csrf) ?>"><button class="btn btn-toysquad mt-2" type="submit"><i class="bi bi-magic me-1"></i>Cargar catálogo de ejemplo</button></form> <a class="btn btn-outline-light mt-2" href="<?= e(url('dashboard.admin')) ?>">Agregar productos</a><?php endif; ?></div></div>
    <?php else: foreach ($products as $i => $p):
        $img = image_src($p['imagen'] ?? null);
        $info = ['id' => (int) $p['id_producto'], 'nombre' => $p['nombre'], 'descripcion' => $p['descripcion'], 'precio' => money($p['precio']), 'stock' => (int) $p['stock'],
                 'condicion' => ucfirst($p['condicion']), 'rareza' => $p['rareza'], 'marca' => $p['marca_fabricante'], 'franquicia' => $p['franquicia'],
                 'personaje' => $p['personaje'], 'categoria' => $p['categoria'], 'intercambio' => (int) $p['permite_intercambio'] === 1, 'imagen' => $img];
        $search = mb_strtolower(implode(' ', [$p['nombre'], $p['franquicia'], $p['personaje'], $p['marca_fabricante'], $p['categoria']]));
    ?>
        <div class="col-sm-6 col-lg-4 col-xl-3 product-col" data-franchise="<?= e($p['franquicia'] ?? 'Otros') ?>" data-search="<?= e($search) ?>" data-price="<?= (float) $p['precio'] ?>" data-name="<?= e(mb_strtolower($p['nombre'])) ?>" data-order="<?= $i ?>">
            <article class="product-card">
                <div class="product-art">
                    <?php if ($img): ?><img src="<?= e($img) ?>" alt="<?= e($p['nombre']) ?>" loading="lazy" onerror="this.remove()"><?php endif; ?><span class="art-fallback"><i class="bi bi-box-seam"></i><b><?= e(mb_strtoupper(mb_substr($p['personaje'] ?? $p['nombre'], 0, 2))) ?></b></span>
                    <span class="badge-cond cond-<?= e($p['condicion']) ?>"><?= e(ucfirst($p['condicion'])) ?></span>
                    <?php if ((int) $p['stock'] <= 3): ?><span class="badge-low"><i class="bi bi-fire"></i> Últimas <?= (int) $p['stock'] ?></span><?php endif; ?>
                </div>
                <div class="product-info">
                    <span class="product-category"><?= e($p['franquicia'] ?? $p['categoria'] ?? 'Coleccionable') ?></span>
                    <h3><?= e($p['nombre']) ?></h3>
                    <p class="product-char"><?= e($p['personaje'] ?? $p['categoria'] ?? '') ?></p>
                    <div class="product-bottom">
                        <strong class="product-price"><?= e(money($p['precio'])) ?></strong>
                        <button type="button" class="btn btn-sm btn-detail" data-info="<?= e(json_encode($info, JSON_UNESCAPED_UNICODE)) ?>">Ver detalle</button>
                        <form method="post" action="<?= e(url('cart.add')) ?>" class="d-inline"><input type="hidden" name="csrf_token" value="<?= e($csrf) ?>"><input type="hidden" name="id_producto" value="<?= (int) $p['id_producto'] ?>"><button class="btn btn-sm btn-cart" type="submit" title="Agregar al carrito" aria-label="Agregar al carrito"><i class="bi bi-cart-plus"></i></button></form>
                    </div>
                </div>
            </article>
        </div>
    <?php endforeach; endif; ?>
    </div>
    <div class="empty-catalog d-none mt-4" id="noResults"><i class="bi bi-search"></i><h3>Sin resultados</h3><p>No encontramos figuras con ese filtro. Prueba con otra búsqueda.</p></div>
</main>

<dialog id="productDialog" class="product-dialog">
    <button type="button" class="dialog-close" data-close aria-label="Cerrar"><i class="bi bi-x-lg"></i></button>
    <div class="dialog-grid">
        <div class="dialog-art"><img id="dImg" alt=""><i class="bi bi-box-seam d-none" id="dIcon"></i></div>
        <div class="dialog-body">
            <span class="product-category" id="dFran"></span>
            <h3 id="dName"></h3>
            <p class="dialog-desc" id="dDesc"></p>
            <dl class="specs" id="dSpecs"></dl>
            <strong class="dialog-price" id="dPrice"></strong>
            <span class="exchange-note d-none" id="dExchange"><i class="bi bi-arrow-left-right"></i> Permite intercambio</span>
            <form method="post" action="<?= e(url('cart.add')) ?>" class="mt-3"><input type="hidden" name="csrf_token" value="<?= e($csrf) ?>"><input type="hidden" name="id_producto" id="dId" value=""><button class="btn btn-toysquad" type="submit"><i class="bi bi-cart-plus me-1"></i>Agregar al carrito</button></form>
        </div>
    </div>
</dialog>

<footer class="store-footer">Copyright &copy; ToySquad 2026 · Tienda de figuras coleccionables · Sesión: <?= $isAdmin ? 'administrador' : 'comprador' ?></footer>
<script src="<?= e(asset('js/store.js')) ?>"></script>
</body></html>
