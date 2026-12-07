-- Roles de ToySquad: ADMINISTRADOR y COMPRADOR (el antiguo CLIENTE pasa a llamarse COMPRADOR).
-- La aplicación hace esto sola al iniciar sesión; el script sirve para dejarlo listo desde phpMyAdmin.
USE `toysquad`;

UPDATE roles
SET nombre = 'COMPRADOR', descripcion = 'Usuario que compra figuras en la tienda', estado = 1
WHERE UPPER(nombre) = 'CLIENTE';

UPDATE roles SET estado = 1 WHERE UPPER(nombre) IN ('ADMINISTRADOR', 'COMPRADOR');

-- Verificación: usuarios con su rol
SELECT u.id_usuario, u.nombre_usuario, u.correo, r.nombre AS rol
FROM usuarios u
LEFT JOIN usuario_roles ur ON ur.id_usuario = u.id_usuario
LEFT JOIN roles r ON r.id_rol = ur.id_rol
ORDER BY u.id_usuario;
