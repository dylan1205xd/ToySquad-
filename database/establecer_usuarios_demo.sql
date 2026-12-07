-- Ejecutar después de importar TOYSQUAD.sql en phpMyAdmin.
-- Contraseña temporal para ambas cuentas: ToySquad#2026
-- El valor guardado es un hash BCrypt generado con PASSWORD_BCRYPT (cost 12).
USE `toysquad`;

UPDATE `roles`
SET `estado` = 1
WHERE `nombre` IN ('ADMINISTRADOR', 'CLIENTE');

UPDATE `usuarios`
SET `password_hash` = '$2y$12$t9Ab.IKTVaHg52wlY/oe5.p27i2YYQ3aclFvyGp14Zm8c6N1gKCvO',
    `estado` = 1
WHERE `correo` IN ('admin@toysquad.com', 'cliente@toysquad.com');

-- Comprobación de cuentas y roles (no muestra contraseñas).
SELECT u.id_usuario, u.nombre_usuario, u.correo, u.estado, r.nombre AS rol, r.estado AS estado_rol
FROM usuarios u
INNER JOIN usuario_roles ur ON ur.id_usuario = u.id_usuario
INNER JOIN roles r ON r.id_rol = ur.id_rol
WHERE u.correo IN ('admin@toysquad.com', 'cliente@toysquad.com');
