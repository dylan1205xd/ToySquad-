-- Ejecutar en phpMyAdmin (base `toysquad` seleccionada) si el login dice "Correo o contraseña incorrectos".
-- Deja activos los roles y las dos cuentas de prueba con la contraseña: ToySquad#2026
USE `toysquad`;

UPDATE roles SET estado = 1 WHERE nombre IN ('ADMINISTRADOR','CLIENTE');

UPDATE usuarios
SET password_hash = '$2y$12$t9Ab.IKTVaHg52wlY/oe5.p27i2YYQ3aclFvyGp14Zm8c6N1gKCvO',
    estado = 1
WHERE correo IN ('admin@toysquad.com','cliente@toysquad.com');

INSERT IGNORE INTO usuario_roles (id_usuario, id_rol)
SELECT u.id_usuario, r.id_rol FROM usuarios u, roles r
WHERE (u.correo = 'admin@toysquad.com'   AND r.nombre = 'ADMINISTRADOR')
   OR (u.correo = 'cliente@toysquad.com' AND r.nombre = 'CLIENTE');
