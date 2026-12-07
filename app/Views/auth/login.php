<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ingresar | ToySquad</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" href="<?= e(asset('css/app.css')) ?>">
</head>
<body class="auth-body">
<main class="auth-shell">
    <a class="brand brand-auth" href="<?= e(url('login')) ?>"><span class="brand-mark"><i class="bi bi-stars"></i></span><span>Toy<span class="brand-accent">Squad</span><small>FIGURAS DE COLECCIÓN</small></span></a>
    <section class="auth-card">
        <div class="auth-intro"><span class="eyebrow">TIENDA DE FIGURAS COLECCIONABLES</span><h1>¡Qué bueno tenerte de vuelta!</h1><p>Ingresa para descubrir figuras de acción, estatuas y ediciones de colección.</p></div>
        <?php if (!empty($message)): ?><div class="alert <?= ($message['type'] ?? '') === 'error' ? 'alert-danger' : 'alert-success' ?>" role="alert"><?= e($message['text'] ?? '') ?></div><?php endif; ?>
        <div class="auth-tabs" role="tablist" aria-label="Opciones de cuenta">
            <button class="nav-link active" id="tab-login" type="button" role="tab" aria-selected="true" aria-controls="login-panel" data-auth-tab="login-panel">Iniciar sesión</button>
            <button class="nav-link" id="tab-register" type="button" role="tab" aria-selected="false" aria-controls="register-panel" data-auth-tab="register-panel">Crear cuenta</button>
        </div>
        <div class="tab-content pt-4">
            <div class="tab-pane active" id="login-panel" role="tabpanel" aria-labelledby="tab-login">
                <form method="post" action="<?= e(url('auth.login')) ?>" autocomplete="on" data-auth-form>
                    <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
                    <span class="form-label d-block">Ingresar como</span>
                    <div class="role-picker" role="radiogroup" aria-label="Rol">
                        <label class="role-option"><input type="radio" name="rol" value="COMPRADOR" checked><span><i class="bi bi-bag-heart"></i><b>Comprador</b><small>Explora y compra figuras</small></span></label>
                        <label class="role-option"><input type="radio" name="rol" value="ADMINISTRADOR"><span><i class="bi bi-shield-check"></i><b>Administrador</b><small>Gestiona productos y usuarios</small></span></label>
                    </div>
                    <label class="form-label" for="login-correo">Correo electrónico o nombre de usuario</label>
                    <input class="form-control form-control-lg mb-3" id="login-correo" name="identificador" type="text" maxlength="100" placeholder="correo o nombre de usuario" autocomplete="username" autocapitalize="none" spellcheck="false" required>
                    <label class="form-label" for="login-password">Contraseña</label>
                    <div class="input-group mb-4"><input class="form-control form-control-lg" id="login-password" name="password" type="password" autocomplete="current-password" required><button class="btn btn-outline-secondary" type="button" data-toggle-password="login-password" aria-label="Mostrar contraseña"><i class="bi bi-eye"></i></button></div>
                    <button class="btn btn-toysquad btn-lg w-100" type="submit">Entrar <i class="bi bi-arrow-right ms-2"></i></button>
                </form>
            </div>
            <div class="tab-pane" id="register-panel" role="tabpanel" aria-labelledby="tab-register" hidden>
                <form method="post" action="<?= e(url('auth.register')) ?>" autocomplete="on" data-auth-form>
                    <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
                    <div class="row g-3"><div class="col-md-6"><label class="form-label" for="reg-nombres">Nombres</label><input class="form-control" id="reg-nombres" name="nombres" maxlength="60" required></div><div class="col-md-6"><label class="form-label" for="reg-apellidos">Apellidos</label><input class="form-control" id="reg-apellidos" name="apellidos" maxlength="60" required></div></div>
                    <label class="form-label mt-3" for="reg-usuario">Nombre de usuario</label><input class="form-control" id="reg-usuario" name="nombre_usuario" minlength="3" maxlength="30" pattern="[A-Za-z0-9_.]+" required>
                    <label class="form-label mt-3" for="reg-correo">Correo electrónico</label><input class="form-control" id="reg-correo" name="correo" type="email" maxlength="100" required>
                    <label class="form-label mt-3" for="reg-telefono">Teléfono (opcional)</label><input class="form-control" id="reg-telefono" name="telefono" maxlength="20">
                    <label class="form-label mt-3" for="reg-password">Contraseña (mínimo 8 caracteres)</label><input class="form-control" id="reg-password" name="password" type="password" minlength="8" maxlength="72" required>
                    <label class="form-label mt-3" for="reg-password2">Repite la contraseña</label><input class="form-control" id="reg-password2" name="password_confirm" type="password" minlength="8" maxlength="72" required>
                    <button class="btn btn-toysquad btn-lg w-100 mt-4" type="submit">Crear cuenta <i class="bi bi-arrow-right ms-2"></i></button>
                    <p class="form-text mt-3">Las cuentas nuevas se crean con el rol COMPRADOR. Un administrador puede cambiar el rol después.</p>
                </form>
            </div>
        </div>
    </section>
    <a class="auth-back" href="<?= e(url('login')) ?>">ToySquad · Acceso seguro</a>
</main>
<script src="<?= e(asset('js/app.js')) ?>"></script>
</body></html>
