-- Agrega la columna `localidad` (solo se usa cuando la ciudad es Bogotá D.C.). Seguro de repetir.
USE `toysquad`;
SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci;

ALTER TABLE `direcciones` ADD COLUMN IF NOT EXISTS `localidad` varchar(40) DEFAULT NULL AFTER `direccion`;

-- Direcciones antiguas: se normalizan a Bogotá D.C.
UPDATE `direcciones` SET `ciudad` = 'Bogotá D.C.', `departamento` = 'Bogotá D.C.' WHERE `ciudad` LIKE 'Bogot%';
