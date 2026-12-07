<!doctype html>
<html lang="es"><head><title>Administración | ToySquad</title><?php require __DIR__ . '/../partials/head.php'; ?></head>
<body class="admin-body">
<div class="admin-layout">
    <?php $active = 'resumen'; require __DIR__ . '/../partials/admin_sidebar.php'; ?>
    <main class="admin-main">
        <header class="admin-topbar">
            <div><span class="eyebrow">TOYSQUAD / ADMIN</span><h1>Panel de administración</h1><p>Agrega, edita y publica las figuras de la tienda.</p></div>
            <div class="topbar-actions">
                <button class="btn btn-toysquad" type="button" id="btnNew"><i class="bi bi-plus-lg me-1"></i>Nuevo producto</button>
                <a class="btn btn-outline-light" href="<?= e(url('report')) ?>"><i class="bi bi-bar-chart-line me-1"></i>Reportes</a>
                <a class="btn btn-outline-light" href="<?= e(url('dashboard.client')) ?>"><i class="bi bi-shop me-1"></i>Ver tienda</a>
                <form method="post" action="<?= e(url('auth.logout')) ?>"><input type="hidden" name="csrf_token" value="<?= e($csrf) ?>"><button class="btn btn-outline-light" type="submit"><i class="bi bi-box-arrow-right me-1"></i>Salir</button></form>
            </div>
        </header>

        <?php if (!empty($message)): ?><div class="alert <?= ($message['type'] ?? '') === 'error' ? 'alert-danger' : 'alert-success' ?>" role="alert"><?= e($message['text'] ?? '') ?></div><?php endif; ?>

        <section id="resumen" class="stats-grid">
            <article class="stat-card"><span class="stat-icon purple"><i class="bi bi-box-seam"></i></span><span class="stat-label">Productos activos</span><strong><?= (int) $summary['productos'] ?></strong><small>Visibles en la tienda</small></article>
            <article class="stat-card"><span class="stat-icon blue"><i class="bi bi-tags"></i></span><span class="stat-label">Categorías activas</span><strong><?= (int) $summary['categorias'] ?></strong><small>Registradas en la base de datos</small></article>
            <article class="stat-card"><span class="stat-icon green"><i class="bi bi-currency-dollar"></i></span><span class="stat-label">Valor del inventario</span><strong class="stat-money"><?= e(money($summary['valor_inventario'])) ?></strong><small>Precio × unidades en stock</small></article>
            <article class="stat-card"><span class="stat-icon orange"><i class="bi bi-people"></i></span><span class="stat-label">Usuarios activos</span><strong><?= (int) $summary['usuarios'] ?></strong><small>Compradores y administradores</small></article>
            <article class="stat-card"><span class="stat-icon green"><i class="bi bi-cash-stack"></i></span><span class="stat-label">Ventas confirmadas</span><strong class="stat-money"><?= e(money($summary['ventas'])) ?></strong><small>Pedidos pagados, enviados o entregados</small></article>
            <article class="stat-card"><span class="stat-icon blue"><i class="bi bi-receipt"></i></span><span class="stat-label">Pedidos</span><strong><?= (int) $summary['pedidos'] ?></strong><small>Incluye pendientes y cancelados · <a href="<?= e(url('report')) ?>">ver reportes</a></small></article>
        </section>

        <section id="inventario" class="inventory-panel">
            <div class="panel-heading"><div><h2>Inventario de productos</h2><p>Crea, edita o desactiva productos. Lo desactivado deja de verse en la tienda.</p></div><span class="read-only-tag"><i class="bi bi-database-check"></i> <?= count($products) ?> registros</span></div>
            <div class="table-responsive"><table class="table admin-table align-middle"><thead><tr><th></th><th>PRODUCTO</th><th>FRANQUICIA</th><th>CATEGORÍA</th><th>PRECIO</th><th>STOCK</th><th>ESTADO</th><th class="text-end">ACCIONES</th></tr></thead><tbody>
            <?php if (!$products): ?><tr><td colspan="8" class="text-center py-5 text-secondary">Aún no hay productos. Pulsa «Nuevo producto» o <form method="post" action="<?= e(url('product.seed')) ?>" class="d-inline"><input type="hidden" name="csrf_token" value="<?= e($csrf) ?>"><button class="btn btn-sm btn-toysquad" type="submit">cargar el catálogo de ejemplo</button></form>.</td></tr>
            <?php else: foreach ($products as $p): $img = image_src($p['imagen'] ?? null);
                $edit = ['id_producto' => (int) $p['id_producto'], 'nombre' => $p['nombre'], 'descripcion' => $p['descripcion'], 'precio' => (float) $p['precio'], 'stock' => (int) $p['stock'],
                         'condicion' => $p['condicion'], 'rareza' => $p['rareza'], 'marca_fabricante' => $p['marca_fabricante'], 'id_categoria' => (int) $p['id_categoria'],
                         'id_franquicia' => (int) $p['id_franquicia'], 'id_personaje' => $p['id_personaje'] !== null ? (int) $p['id_personaje'] : '', 'permite_intercambio' => (int) $p['permite_intercambio']]; ?>
                <tr>
                    <td><div class="thumb"><?php if ($img): ?><img src="<?= e($img) ?>" alt=""><?php else: ?><i class="bi bi-image"></i><?php endif; ?></div></td>
                    <td><strong><?= e($p['nombre']) ?></strong><small><?= e(ucfirst($p['condicion'])) ?><?= $p['personaje'] ? ' · ' . e($p['personaje']) : '' ?></small></td>
                    <td><?= e($p['franquicia'] ?? '—') ?></td><td><?= e($p['categoria'] ?? '—') ?></td><td><?= e(money($p['precio'])) ?></td><td><?= (int) $p['stock'] ?></td>
                    <td><span class="status-pill <?= (int) $p['estado'] === 1 ? 'status-active' : 'status-inactive' ?>"><?= (int) $p['estado'] === 1 ? 'Activo' : 'Inactivo' ?></span></td>
                    <td class="text-end text-nowrap">
                        <button type="button" class="btn btn-sm btn-outline-light btn-edit" data-product="<?= e(json_encode($edit, JSON_UNESCAPED_UNICODE)) ?>"><i class="bi bi-pencil"></i> Editar</button>
                        <form method="post" action="<?= e(url('product.toggle')) ?>" class="d-inline"><input type="hidden" name="csrf_token" value="<?= e($csrf) ?>"><input type="hidden" name="id_producto" value="<?= (int) $p['id_producto'] ?>"><button class="btn btn-sm <?= (int) $p['estado'] === 1 ? 'btn-outline-danger' : 'btn-outline-success' ?>" type="submit"><?= (int) $p['estado'] === 1 ? '<i class="bi bi-eye-slash"></i> Desactivar' : '<i class="bi bi-eye"></i> Activar' ?></button></form>
                    </td>
                </tr>
            <?php endforeach; endif; ?>
            </tbody></table></div>
        </section>

        <section id="pagos" class="inventory-panel mt-4">
            <div class="panel-heading"><div><h2>Métodos de pago (demo)</h2><p>Simulación para pruebas: no hay pasarela real ni se cobra dinero. Lo desactivado deja de aparecer al pagar.</p></div><span class="read-only-tag"><i class="bi bi-credit-card"></i> <?= count($paymentMethods) ?> métodos</span></div>
            <div class="table-responsive"><table class="table admin-table align-middle"><thead><tr><th>MÉTODO</th><th>DESCRIPCIÓN</th><th>PAGOS</th><th>ESTADO</th><th class="text-end">ACCIÓN</th></tr></thead><tbody>
            <?php if (!$paymentMethods): ?><tr><td colspan="5" class="text-center py-4 text-secondary">No hay métodos. Importa <code>database/05_metodos_pago_demo.sql</code> o crea uno abajo.</td></tr>
            <?php else: foreach ($paymentMethods as $m): ?>
                <tr><td><strong><?= e($m['nombre']) ?></strong></td><td><?= e($m['descripcion'] ?? '—') ?></td><td><?= (int) $m['usos'] ?></td>
                    <td><span class="status-pill <?= (int) $m['estado'] === 1 ? 'status-active' : 'status-inactive' ?>"><?= (int) $m['estado'] === 1 ? 'Activo' : 'Inactivo' ?></span></td>
                    <td class="text-end"><form method="post" action="<?= e(url('payment.toggle')) ?>" class="d-inline"><input type="hidden" name="csrf_token" value="<?= e($csrf) ?>"><input type="hidden" name="id_metodo_pago" value="<?= (int) $m['id_metodo_pago'] ?>"><button class="btn btn-sm <?= (int) $m['estado'] === 1 ? 'btn-outline-danger' : 'btn-outline-success' ?>" type="submit"><?= (int) $m['estado'] === 1 ? '<i class="bi bi-eye-slash"></i> Desactivar' : '<i class="bi bi-eye"></i> Activar' ?></button></form></td></tr>
            <?php endforeach; endif; ?>
            </tbody></table></div>
            <form method="post" action="<?= e(url('payment.store')) ?>" class="pm-add">
                <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
                <input class="form-control form-control-sm" name="nombre" maxlength="45" placeholder="Nuevo método (ej. Daviplata)" required>
                <input class="form-control form-control-sm" name="descripcion" maxlength="150" placeholder="Descripción (opcional)">
                <button class="btn btn-sm btn-toysquad" type="submit"><i class="bi bi-plus-lg me-1"></i>Agregar</button>
            </form>
            <small class="form-hint d-block mt-2">Los nombres con «tarjeta», «PSE», «Nequi/Daviplata» o «contra entrega» usan su formulario de prueba; cualquier otro se aprueba automáticamente.</small>
        </section>

        <section id="usuarios" class="inventory-panel mt-4">
            <div class="panel-heading"><div><h2>Usuarios y roles</h2><p>El rol de cada cuenta se guarda en la base de datos (tablas <code>roles</code> y <code>usuario_roles</code>). Aquí puedes cambiarlo.</p></div><span class="read-only-tag"><i class="bi bi-people"></i> <?= count($users) ?> usuarios</span></div>
            <div class="table-responsive"><table class="table admin-table align-middle"><thead><tr><th>USUARIO</th><th>CORREO</th><th>ROL ACTUAL</th><th>ESTADO</th><th class="text-end">CAMBIAR ROL</th></tr></thead><tbody>
            <?php foreach ($users as $u): $isMe = (int) $u['id_usuario'] === (int) $user['id_usuario']; $current = $u['roles'][0] ?? ''; ?>
                <tr>
                    <td><strong><?= e($u['nombres'] . ' ' . $u['apellidos']) ?></strong><small>@<?= e($u['nombre_usuario']) ?><?= $isMe ? ' · tú' : '' ?></small></td>
                    <td><?= e($u['correo']) ?></td>
                    <td><?php if ($u['roles']): foreach ($u['roles'] as $r): ?><span class="role-badge <?= $r === 'ADMINISTRADOR' ? 'role-admin' : 'role-buyer' ?>"><i class="bi <?= $r === 'ADMINISTRADOR' ? 'bi-shield-check' : 'bi-bag-heart' ?>"></i> <?= $r === 'ADMINISTRADOR' ? 'Administrador' : 'Comprador' ?></span> <?php endforeach; else: ?><span class="text-secondary">Sin rol</span><?php endif; ?></td>
                    <td><span class="status-pill <?= (int) $u['estado'] === 1 ? 'status-active' : 'status-inactive' ?>"><?= (int) $u['estado'] === 1 ? 'Activo' : 'Inactivo' ?></span></td>
                    <td class="text-end">
                        <?php if ($isMe): ?><small class="text-secondary">No puedes cambiar tu propio rol</small>
                        <?php else: ?><form method="post" action="<?= e(url('user.role')) ?>" class="role-form"><input type="hidden" name="csrf_token" value="<?= e($csrf) ?>"><input type="hidden" name="id_usuario" value="<?= (int) $u['id_usuario'] ?>">
                            <select name="rol" class="form-select form-select-sm" aria-label="Rol"><option value="COMPRADOR" <?= $current === 'COMPRADOR' ? 'selected' : '' ?>>Comprador</option><option value="ADMINISTRADOR" <?= $current === 'ADMINISTRADOR' ? 'selected' : '' ?>>Administrador</option></select>
                            <button class="btn btn-sm btn-outline-light" type="submit">Guardar</button></form><?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody></table></div>
        </section>
    </main>
</div>

<dialog id="productForm" class="form-dialog">
    <form method="post" enctype="multipart/form-data" id="pForm" data-action-new="<?= e(url('product.store')) ?>" data-action-edit="<?= e(url('product.update')) ?>">
        <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
        <input type="hidden" name="id_producto" id="fId" value="">
        <div class="form-head"><h3 id="fTitle">Nuevo producto</h3><button type="button" class="dialog-close static" data-close aria-label="Cerrar"><i class="bi bi-x-lg"></i></button></div>
        <div class="row g-3">
            <div class="col-md-8"><label class="form-label" for="fNombre">Nombre *</label><input class="form-control" id="fNombre" name="nombre" maxlength="100" required></div>
            <div class="col-md-4"><label class="form-label" for="fCondicion">Condición *</label><select class="form-select" id="fCondicion" name="condicion" required><option value="nuevo">Nuevo</option><option value="sellado">Sellado</option><option value="usado">Usado</option></select></div>
            <div class="col-md-4"><label class="form-label" for="fCategoria">Categoría *</label><select class="form-select" id="fCategoria" name="id_categoria" required><option value="">Selecciona…</option><?php foreach ($categories as $c): ?><option value="<?= (int) $c['id_categoria'] ?>"><?= e($c['nombre']) ?></option><?php endforeach; ?></select></div>
            <div class="col-md-4"><label class="form-label" for="fFranquicia">Franquicia *</label><select class="form-select" id="fFranquicia" name="id_franquicia" required><option value="">Selecciona…</option><?php foreach ($franchises as $f): ?><option value="<?= (int) $f['id_franquicia'] ?>"><?= e($f['nombre']) ?></option><?php endforeach; ?></select></div>
            <div class="col-md-4"><label class="form-label" for="fPersonaje">Personaje</label><select class="form-select" id="fPersonaje" name="id_personaje"><option value="">— Ninguno —</option><?php foreach ($characters as $c): ?><option value="<?= (int) $c['id_personaje'] ?>" data-franchise="<?= (int) $c['id_franquicia'] ?>"><?= e($c['nombre']) ?></option><?php endforeach; ?></select></div>
            <div class="col-md-4"><label class="form-label" for="fPrecio">Precio (COP) *</label><input class="form-control" id="fPrecio" name="precio" inputmode="decimal" placeholder="159900" required></div>
            <div class="col-md-4"><label class="form-label" for="fStock">Stock *</label><input class="form-control" id="fStock" name="stock" type="number" min="0" max="99999" value="1" required></div>
            <div class="col-md-4"><label class="form-label" for="fMarca">Marca / fabricante</label><input class="form-control" id="fMarca" name="marca_fabricante" maxlength="60"></div>
            <div class="col-md-6"><label class="form-label" for="fRareza">Rareza</label><input class="form-control" id="fRareza" name="rareza" maxlength="30" placeholder="Común, Rara, Edición limitada…"></div>
            <div class="col-md-6 d-flex align-items-end"><div class="form-check"><input class="form-check-input" type="checkbox" id="fInter" name="permite_intercambio" value="1"><label class="form-check-label" for="fInter">Permite intercambio</label></div></div>
            <div class="col-12"><label class="form-label" for="fDesc">Descripción</label><textarea class="form-control" id="fDesc" name="descripcion" rows="3" maxlength="1000"></textarea></div>
            <div class="col-md-6"><label class="form-label" for="fImg">Imagen (JPG, PNG, WEBP · máx. 3 MB)</label><input class="form-control" id="fImg" name="imagen" type="file" accept="image/jpeg,image/png,image/webp,image/gif"></div>
            <div class="col-md-6"><label class="form-label" for="fUrl">…o dirección de la imagen</label><input class="form-control" id="fUrl" name="imagen_url" type="url" maxlength="255" placeholder="https://…"></div>
            <div class="col-12"><small class="form-hint" id="fHint">Si no subes imagen, se muestra un icono. Al editar, deja vacío para conservar la actual.</small></div>
        </div>
        <div class="form-foot"><button type="button" class="btn btn-outline-light" data-close>Cancelar</button><button type="submit" class="btn btn-toysquad" id="fSubmit">Guardar producto</button></div>
    </form>
</dialog>
<script src="<?= e(asset('js/admin.js')) ?>"></script>
</body></html>
