<?php
// Página de diagnóstico: http://localhost/ToySquad_MVC/public/index.php?r=diagnostico
// Solo funciona con 'debug' => true en config/database.php. Bórrala o pon debug=false al publicar.
if (!\App\Core\Database::debug()) { http_response_code(404); exit('No disponible.'); }
header('Content-Type: text/plain; charset=utf-8');
echo "PHP " . PHP_VERSION . " | pdo_mysql: " . (extension_loaded('pdo_mysql') ? 'SI' : 'NO (activa extension=pdo_mysql en php.ini)') . "\n";
try {
    $db = \App\Core\Database::getConnection();
    echo "Conexion a MySQL: OK\n\n";
    $tablas = $db->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);
    echo count($tablas) . " tablas en la base (se esperan 23)\n\n";
    echo "Usuarios y roles:\n";
    foreach ($db->query("SELECT u.id_usuario, u.nombre_usuario, u.correo, u.estado, r.nombre AS rol, r.estado AS estado_rol,
            LEFT(u.password_hash,7) AS hash FROM usuarios u
            LEFT JOIN usuario_roles ur ON ur.id_usuario=u.id_usuario LEFT JOIN roles r ON r.id_rol=ur.id_rol") as $f) {
        echo "  #{$f['id_usuario']} {$f['nombre_usuario']} <{$f['correo']}> estado={$f['estado']} rol=" . ($f['rol'] ?? 'SIN ROL') . " estado_rol=" . ($f['estado_rol'] ?? '-') . " hash={$f['hash']}\n";
    }
    echo "\nProductos: " . (int) $db->query('SELECT COUNT(*) FROM productos')->fetchColumn()
       . " (activos con stock: " . (int) $db->query('SELECT COUNT(*) FROM productos WHERE estado=1 AND stock>0')->fetchColumn() . ")\n";
    foreach ($db->query('SELECT p.id_producto, p.nombre, (SELECT url_imagen FROM producto_imagenes i WHERE i.id_producto=p.id_producto ORDER BY principal DESC LIMIT 1) AS img FROM productos p LIMIT 15') as $f) {
        $ok = image_src($f['img'] ?? null);
        echo "  #{$f['id_producto']} {$f['nombre']} -> " . ($f['img'] ?? 'SIN IMAGEN') . ($ok ? "  [OK: $ok]" : "  [NO ENCONTRADA]") . "\n";
    }
} catch (Throwable $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}
