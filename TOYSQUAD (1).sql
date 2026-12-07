-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 22-11-2026 a las 21:16:31
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `toysquad`
--
CREATE DATABASE IF NOT EXISTS `toysquad` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `toysquad`;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `auditoria`
--

CREATE TABLE `auditoria` (
  `id_auditoria` bigint(20) NOT NULL,
  `tabla` varchar(60) NOT NULL,
  `operacion` enum('INSERT','UPDATE','DELETE') NOT NULL,
  `id_registro` int(11) NOT NULL,
  `datos_anteriores` longtext DEFAULT NULL,
  `datos_nuevos` longtext DEFAULT NULL,
  `usuario_bd` varchar(100) DEFAULT NULL,
  `fecha` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `auditoria`
--

INSERT INTO `auditoria` (`id_auditoria`, `tabla`, `operacion`, `id_registro`, `datos_anteriores`, `datos_nuevos`, `usuario_bd`, `fecha`) VALUES
(1, 'usuarios', 'INSERT', 1, NULL, '{\"nombres\": \"Administrador\", \"apellidos\": \"Principal\", \"nombre_usuario\": \"admin\", \"correo\": \"admin@toysquad.com\", \"telefono\": \"3001234567\", \"estado\": 1}', 'root@localhost', '2026-11-22 14:02:30'),
(2, 'usuarios', 'INSERT', 2, NULL, '{\"nombres\": \"Cliente\", \"apellidos\": \"Prueba\", \"nombre_usuario\": \"cliente\", \"correo\": \"cliente@toysquad.com\", \"telefono\": \"3007654321\", \"estado\": 1}', 'root@localhost', '2026-11-22 14:02:30'),
(3, 'usuarios', 'UPDATE', 1, '{\"nombres\": \"Administrador\", \"apellidos\": \"Principal\", \"correo\": \"admin@toysquad.com\", \"telefono\": \"3001234567\", \"estado\": 1}', '{\"nombres\": \"Alfonso\", \"apellidos\": \"Principal\", \"correo\": \"admin@toysquad.com\", \"telefono\": \"3001234567\", \"estado\": 1}', 'root@localhost', '2026-11-22 14:02:52'),
(4, 'usuarios', 'UPDATE', 1, '{\"nombres\": \"Alfonso\", \"apellidos\": \"Principal\", \"correo\": \"admin@toysquad.com\", \"telefono\": \"3001234567\", \"estado\": 1}', '{\"nombres\": \"Alfonso\", \"apellidos\": \"Sanchez\", \"correo\": \"admin@toysquad.com\", \"telefono\": \"3001234567\", \"estado\": 1}', 'root@localhost', '2026-11-22 14:02:57'),
(5, 'usuarios', 'UPDATE', 2, '{\"nombres\": \"Cliente\", \"apellidos\": \"Prueba\", \"correo\": \"cliente@toysquad.com\", \"telefono\": \"3007654321\", \"estado\": 1}', '{\"nombres\": \"Ronaldo\", \"apellidos\": \"Prueba\", \"correo\": \"cliente@toysquad.com\", \"telefono\": \"3007654321\", \"estado\": 1}', 'root@localhost', '2026-11-22 14:03:05'),
(6, 'usuarios', 'UPDATE', 2, '{\"nombres\": \"Ronaldo\", \"apellidos\": \"Prueba\", \"correo\": \"cliente@toysquad.com\", \"telefono\": \"3007654321\", \"estado\": 1}', '{\"nombres\": \"Ronaldo\", \"apellidos\": \"Mendoza\", \"correo\": \"cliente@toysquad.com\", \"telefono\": \"3007654321\", \"estado\": 1}', 'root@localhost', '2026-11-22 14:03:10'),
(7, 'usuarios', 'UPDATE', 1, '{\"nombres\": \"Alfonso\", \"apellidos\": \"Sanchez\", \"correo\": \"admin@toysquad.com\", \"telefono\": \"3001234567\", \"estado\": 1}', '{\"nombres\": \"Alfonso\", \"apellidos\": \"Sanchez\", \"correo\": \"admin@toysquad.com\", \"telefono\": \"3001234567\", \"estado\": 1}', 'root@localhost', '2026-11-22 14:27:56'),
(8, 'usuarios', 'UPDATE', 2, '{\"nombres\": \"Ronaldo\", \"apellidos\": \"Mendoza\", \"correo\": \"cliente@toysquad.com\", \"telefono\": \"3007654321\", \"estado\": 1}', '{\"nombres\": \"Ronaldo\", \"apellidos\": \"Mendoza\", \"correo\": \"cliente@toysquad.com\", \"telefono\": \"3007654321\", \"estado\": 1}', 'root@localhost', '2026-11-22 14:27:56');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categorias`
--

CREATE TABLE `categorias` (
  `id_categoria` int(11) NOT NULL,
  `nombre` varchar(45) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `estado` tinyint(4) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `conversaciones`
--

CREATE TABLE `conversaciones` (
  `id_conversacion` int(11) NOT NULL,
  `id_usuario_origen` int(11) NOT NULL,
  `id_usuario_destino` int(11) NOT NULL,
  `id_producto` int(11) DEFAULT NULL,
  `id_intercambio` int(11) DEFAULT NULL,
  `fecha_creacion` datetime NOT NULL DEFAULT current_timestamp(),
  `estado` tinyint(4) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detalle_intercambio`
--

CREATE TABLE `detalle_intercambio` (
  `id_detalle_intercambio` int(11) NOT NULL,
  `id_intercambio` int(11) NOT NULL,
  `id_producto` int(11) NOT NULL,
  `tipo` enum('ofrecido','solicitado') NOT NULL,
  `cantidad` int(11) NOT NULL DEFAULT 1,
  `observaciones` varchar(150) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detalle_pedido`
--

CREATE TABLE `detalle_pedido` (
  `id_detalle` int(11) NOT NULL,
  `id_pedido` int(11) NOT NULL,
  `id_producto` int(11) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `precio_unitario` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `direcciones`
--

CREATE TABLE `direcciones` (
  `id_direccion` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `alias` varchar(30) NOT NULL,
  `direccion` varchar(150) NOT NULL,
  `localidad` varchar(40) DEFAULT NULL,
  `barrio` varchar(60) NOT NULL,
  `ciudad` varchar(60) NOT NULL,
  `departamento` varchar(60) NOT NULL,
  `codigo_postal` varchar(10) DEFAULT NULL,
  `referencia` varchar(150) DEFAULT NULL,
  `principal` tinyint(4) NOT NULL DEFAULT 0,
  `estado` tinyint(4) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `envios`
--

CREATE TABLE `envios` (
  `id_envio` int(11) NOT NULL,
  `id_pedido` int(11) NOT NULL,
  `transportadora` varchar(60) NOT NULL,
  `numero_guia` varchar(60) DEFAULT NULL,
  `fecha_envio` datetime DEFAULT NULL,
  `fecha_entrega` datetime DEFAULT NULL,
  `costo` decimal(10,2) NOT NULL DEFAULT 0.00,
  `estado` enum('preparando','en_transito','entregado','devuelto') NOT NULL DEFAULT 'preparando'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `favoritos`
--

CREATE TABLE `favoritos` (
  `id_favorito` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `id_producto` int(11) NOT NULL,
  `fecha_agregado` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `franquicias`
--

CREATE TABLE `franquicias` (
  `id_franquicia` int(11) NOT NULL,
  `nombre` varchar(60) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `anio_lanzamiento` year(4) DEFAULT NULL,
  `imagen` varchar(255) DEFAULT NULL,
  `estado` tinyint(4) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `intercambios`
--

CREATE TABLE `intercambios` (
  `id_intercambio` int(11) NOT NULL,
  `id_usuario_proponente` int(11) NOT NULL,
  `id_usuario_receptor` int(11) NOT NULL,
  `fecha_propuesta` datetime NOT NULL DEFAULT current_timestamp(),
  `mensaje` text DEFAULT NULL,
  `estado` enum('pendiente','aceptado','rechazado','cancelado','completado') NOT NULL DEFAULT 'pendiente',
  `fecha_respuesta` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `mensajes`
--

CREATE TABLE `mensajes` (
  `id_mensaje` int(11) NOT NULL,
  `id_conversacion` int(11) NOT NULL,
  `id_usuario_emisor` int(11) NOT NULL,
  `mensaje` text NOT NULL,
  `fecha_envio` datetime NOT NULL DEFAULT current_timestamp(),
  `leido` tinyint(4) NOT NULL DEFAULT 0,
  `tipo_mensaje` enum('texto','imagen','oferta') NOT NULL DEFAULT 'texto'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `metodos_pago`
--

CREATE TABLE `metodos_pago` (
  `id_metodo_pago` int(11) NOT NULL,
  `nombre` varchar(45) NOT NULL,
  `descripcion` varchar(150) DEFAULT NULL,
  `estado` tinyint(4) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `notificaciones`
--

CREATE TABLE `notificaciones` (
  `id_notificacion` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `titulo` varchar(60) NOT NULL,
  `mensaje` text NOT NULL,
  `tipo` enum('pedido','intercambio','mensaje','sistema') NOT NULL,
  `leida` tinyint(4) NOT NULL DEFAULT 0,
  `fecha` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pagos`
--

CREATE TABLE `pagos` (
  `id_pago` int(11) NOT NULL,
  `id_pedido` int(11) NOT NULL,
  `id_metodo_pago` int(11) NOT NULL,
  `referencia` varchar(60) NOT NULL,
  `monto` decimal(10,2) NOT NULL,
  `fecha_pago` datetime NOT NULL DEFAULT current_timestamp(),
  `estado` enum('pendiente','aprobado','rechazado') NOT NULL DEFAULT 'pendiente'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pedidos`
--

CREATE TABLE `pedidos` (
  `id_pedido` int(11) NOT NULL,
  `id_usuario_comprador` int(11) NOT NULL,
  `id_usuario_vendedor` int(11) NOT NULL,
  `id_direccion` int(11) NOT NULL,
  `numero_pedido` varchar(20) NOT NULL,
  `fecha_pedido` datetime NOT NULL DEFAULT current_timestamp(),
  `descuento` decimal(10,2) NOT NULL DEFAULT 0.00,
  `estado` enum('pendiente','pagado','enviado','entregado','cancelado') NOT NULL DEFAULT 'pendiente',
  `observaciones` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Disparadores `pedidos`
--
DELIMITER $$
CREATE TRIGGER `trg_pedidos_ad` AFTER DELETE ON `pedidos` FOR EACH ROW INSERT INTO auditoria (tabla, operacion, id_registro, datos_anteriores, usuario_bd)
  VALUES ('pedidos', 'DELETE', OLD.id_pedido,
    JSON_OBJECT('numero_pedido', OLD.numero_pedido, 'comprador', OLD.id_usuario_comprador,
                'vendedor', OLD.id_usuario_vendedor, 'descuento', OLD.descuento,
                'estado', OLD.estado),
    CURRENT_USER())
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `trg_pedidos_ai` AFTER INSERT ON `pedidos` FOR EACH ROW INSERT INTO auditoria (tabla, operacion, id_registro, datos_nuevos, usuario_bd)
  VALUES ('pedidos', 'INSERT', NEW.id_pedido,
    JSON_OBJECT('numero_pedido', NEW.numero_pedido, 'comprador', NEW.id_usuario_comprador,
                'vendedor', NEW.id_usuario_vendedor, 'descuento', NEW.descuento,
                'estado', NEW.estado),
    CURRENT_USER())
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `trg_pedidos_au` AFTER UPDATE ON `pedidos` FOR EACH ROW INSERT INTO auditoria (tabla, operacion, id_registro, datos_anteriores, datos_nuevos, usuario_bd)
  VALUES ('pedidos', 'UPDATE', NEW.id_pedido,
    JSON_OBJECT('estado', OLD.estado, 'descuento', OLD.descuento, 'id_direccion', OLD.id_direccion),
    JSON_OBJECT('estado', NEW.estado, 'descuento', NEW.descuento, 'id_direccion', NEW.id_direccion),
    CURRENT_USER())
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `personajes`
--

CREATE TABLE `personajes` (
  `id_personaje` int(11) NOT NULL,
  `id_franquicia` int(11) NOT NULL,
  `nombre` varchar(60) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `imagen` varchar(255) DEFAULT NULL,
  `estado` tinyint(4) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

CREATE TABLE `productos` (
  `id_producto` int(11) NOT NULL,
  `id_usuario_vendedor` int(11) NOT NULL,
  `id_categoria` int(11) NOT NULL,
  `id_franquicia` int(11) NOT NULL,
  `id_personaje` int(11) DEFAULT NULL,
  `nombre` varchar(100) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `precio` decimal(10,2) NOT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  `condicion` enum('nuevo','sellado','usado') NOT NULL,
  `rareza` varchar(30) DEFAULT NULL,
  `marca_fabricante` varchar(60) DEFAULT NULL,
  `edicion` varchar(60) DEFAULT NULL,
  `idioma` varchar(30) DEFAULT NULL,
  `permite_intercambio` tinyint(4) NOT NULL DEFAULT 0,
  `estado` tinyint(4) NOT NULL DEFAULT 1,
  `fecha_publicacion` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Disparadores `productos`
--
DELIMITER $$
CREATE TRIGGER `trg_productos_ad` AFTER DELETE ON `productos` FOR EACH ROW INSERT INTO auditoria (tabla, operacion, id_registro, datos_anteriores, usuario_bd)
  VALUES ('productos', 'DELETE', OLD.id_producto,
    JSON_OBJECT('nombre', OLD.nombre, 'precio', OLD.precio, 'stock', OLD.stock,
                'condicion', OLD.condicion, 'id_usuario_vendedor', OLD.id_usuario_vendedor,
                'estado', OLD.estado),
    CURRENT_USER())
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `trg_productos_ai` AFTER INSERT ON `productos` FOR EACH ROW INSERT INTO auditoria (tabla, operacion, id_registro, datos_nuevos, usuario_bd)
  VALUES ('productos', 'INSERT', NEW.id_producto,
    JSON_OBJECT('nombre', NEW.nombre, 'precio', NEW.precio, 'stock', NEW.stock,
                'condicion', NEW.condicion, 'id_usuario_vendedor', NEW.id_usuario_vendedor,
                'estado', NEW.estado),
    CURRENT_USER())
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `trg_productos_au` AFTER UPDATE ON `productos` FOR EACH ROW INSERT INTO auditoria (tabla, operacion, id_registro, datos_anteriores, datos_nuevos, usuario_bd)
  VALUES ('productos', 'UPDATE', NEW.id_producto,
    JSON_OBJECT('nombre', OLD.nombre, 'precio', OLD.precio, 'stock', OLD.stock,
                'condicion', OLD.condicion, 'estado', OLD.estado),
    JSON_OBJECT('nombre', NEW.nombre, 'precio', NEW.precio, 'stock', NEW.stock,
                'condicion', NEW.condicion, 'estado', NEW.estado),
    CURRENT_USER())
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `producto_imagenes`
--

CREATE TABLE `producto_imagenes` (
  `id_imagen` int(11) NOT NULL,
  `id_producto` int(11) NOT NULL,
  `url_imagen` varchar(255) NOT NULL,
  `descripcion` varchar(150) DEFAULT NULL,
  `principal` tinyint(4) NOT NULL DEFAULT 0,
  `orden` tinyint(4) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `resenas_productos`
--

CREATE TABLE `resenas_productos` (
  `id_resena` int(11) NOT NULL,
  `id_detalle` int(11) NOT NULL,
  `calificacion` tinyint(4) NOT NULL,
  `comentario` text DEFAULT NULL,
  `fecha` datetime NOT NULL DEFAULT current_timestamp(),
  `estado` tinyint(4) NOT NULL DEFAULT 1
) ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `resenas_vendedores`
--

CREATE TABLE `resenas_vendedores` (
  `id_resena_vendedor` int(11) NOT NULL,
  `id_pedido` int(11) NOT NULL,
  `calificacion` tinyint(4) NOT NULL,
  `comentario` text DEFAULT NULL,
  `fecha` datetime NOT NULL DEFAULT current_timestamp(),
  `estado` tinyint(4) NOT NULL DEFAULT 1
) ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `roles`
--

CREATE TABLE `roles` (
  `id_rol` int(11) NOT NULL,
  `nombre` varchar(30) NOT NULL,
  `descripcion` varchar(150) DEFAULT NULL,
  `estado` tinyint(4) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `roles`
--

INSERT INTO `roles` (`id_rol`, `nombre`, `descripcion`, `estado`) VALUES
(1, 'ADMINISTRADOR', 'Usuario con acceso al panel administrativo del sistema', 1),
(2, 'CLIENTE', 'Usuario que puede comprar, vender e intercambiar productos', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id_usuario` int(11) NOT NULL,
  `nombres` varchar(60) NOT NULL,
  `apellidos` varchar(60) NOT NULL,
  `nombre_usuario` varchar(30) NOT NULL,
  `correo` varchar(100) NOT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `password_hash` varchar(255) NOT NULL,
  `foto_perfil` varchar(255) DEFAULT NULL,
  `estado` tinyint(4) NOT NULL DEFAULT 1,
  `fecha_registro` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id_usuario`, `nombres`, `apellidos`, `nombre_usuario`, `correo`, `telefono`, `password_hash`, `foto_perfil`, `estado`, `fecha_registro`) VALUES
(1, 'Alfonso', 'Sanchez', 'admin', 'admin@toysquad.com', '3001234567', '$2y$12$t9Ab.IKTVaHg52wlY/oe5.p27i2YYQ3aclFvyGp14Zm8c6N1gKCvO', NULL, 1, '2026-11-22 14:02:30'),
(2, 'Ronaldo', 'Mendoza', 'cliente', 'cliente@toysquad.com', '3007654321', '$2y$12$t9Ab.IKTVaHg52wlY/oe5.p27i2YYQ3aclFvyGp14Zm8c6N1gKCvO', NULL, 1, '2026-11-22 14:02:30');

--
-- Disparadores `usuarios`
--
DELIMITER $$
CREATE TRIGGER `trg_usuarios_ad` AFTER DELETE ON `usuarios` FOR EACH ROW INSERT INTO auditoria (tabla, operacion, id_registro, datos_anteriores, usuario_bd)
  VALUES ('usuarios', 'DELETE', OLD.id_usuario,
    JSON_OBJECT('nombres', OLD.nombres, 'apellidos', OLD.apellidos,
                'nombre_usuario', OLD.nombre_usuario, 'correo', OLD.correo,
                'telefono', OLD.telefono, 'estado', OLD.estado),
    CURRENT_USER())
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `trg_usuarios_ai` AFTER INSERT ON `usuarios` FOR EACH ROW INSERT INTO auditoria (tabla, operacion, id_registro, datos_nuevos, usuario_bd)
  VALUES ('usuarios', 'INSERT', NEW.id_usuario,
    JSON_OBJECT('nombres', NEW.nombres, 'apellidos', NEW.apellidos,
                'nombre_usuario', NEW.nombre_usuario, 'correo', NEW.correo,
                'telefono', NEW.telefono, 'estado', NEW.estado),
    CURRENT_USER())
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `trg_usuarios_au` AFTER UPDATE ON `usuarios` FOR EACH ROW INSERT INTO auditoria (tabla, operacion, id_registro, datos_anteriores, datos_nuevos, usuario_bd)
  VALUES ('usuarios', 'UPDATE', NEW.id_usuario,
    JSON_OBJECT('nombres', OLD.nombres, 'apellidos', OLD.apellidos, 'correo', OLD.correo,
                'telefono', OLD.telefono, 'estado', OLD.estado),
    JSON_OBJECT('nombres', NEW.nombres, 'apellidos', NEW.apellidos, 'correo', NEW.correo,
                'telefono', NEW.telefono, 'estado', NEW.estado),
    CURRENT_USER())
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuario_roles`
--

CREATE TABLE `usuario_roles` (
  `id_usuario_rol` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `id_rol` int(11) NOT NULL,
  `fecha_asignacion` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `usuario_roles`
--

INSERT INTO `usuario_roles` (`id_usuario_rol`, `id_usuario`, `id_rol`, `fecha_asignacion`) VALUES
(1, 1, 1, '2026-11-22 14:02:30'),
(2, 2, 2, '2026-11-22 14:02:30');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `auditoria`
--
ALTER TABLE `auditoria`
  ADD PRIMARY KEY (`id_auditoria`),
  ADD KEY `idx_auditoria_registro` (`tabla`,`id_registro`),
  ADD KEY `idx_auditoria_fecha` (`fecha`);

--
-- Indices de la tabla `categorias`
--
ALTER TABLE `categorias`
  ADD PRIMARY KEY (`id_categoria`),
  ADD UNIQUE KEY `uq_categorias_nombre` (`nombre`);

--
-- Indices de la tabla `conversaciones`
--
ALTER TABLE `conversaciones`
  ADD PRIMARY KEY (`id_conversacion`),
  ADD KEY `fk_conversaciones_origen` (`id_usuario_origen`),
  ADD KEY `fk_conversaciones_destino` (`id_usuario_destino`),
  ADD KEY `fk_conversaciones_producto` (`id_producto`),
  ADD KEY `fk_conversaciones_intercambio` (`id_intercambio`);

--
-- Indices de la tabla `detalle_intercambio`
--
ALTER TABLE `detalle_intercambio`
  ADD PRIMARY KEY (`id_detalle_intercambio`),
  ADD KEY `fk_detalle_intercambio_intercambio` (`id_intercambio`),
  ADD KEY `fk_detalle_intercambio_producto` (`id_producto`);

--
-- Indices de la tabla `detalle_pedido`
--
ALTER TABLE `detalle_pedido`
  ADD PRIMARY KEY (`id_detalle`),
  ADD KEY `fk_detalle_pedido_pedido` (`id_pedido`),
  ADD KEY `fk_detalle_pedido_producto` (`id_producto`);

--
-- Indices de la tabla `direcciones`
--
ALTER TABLE `direcciones`
  ADD PRIMARY KEY (`id_direccion`),
  ADD KEY `fk_direcciones_usuario` (`id_usuario`);

--
-- Indices de la tabla `envios`
--
ALTER TABLE `envios`
  ADD PRIMARY KEY (`id_envio`),
  ADD UNIQUE KEY `uq_envios_pedido` (`id_pedido`);

--
-- Indices de la tabla `favoritos`
--
ALTER TABLE `favoritos`
  ADD PRIMARY KEY (`id_favorito`),
  ADD UNIQUE KEY `uq_favorito` (`id_usuario`,`id_producto`),
  ADD KEY `fk_favoritos_producto` (`id_producto`);

--
-- Indices de la tabla `franquicias`
--
ALTER TABLE `franquicias`
  ADD PRIMARY KEY (`id_franquicia`),
  ADD UNIQUE KEY `uq_franquicias_nombre` (`nombre`);

--
-- Indices de la tabla `intercambios`
--
ALTER TABLE `intercambios`
  ADD PRIMARY KEY (`id_intercambio`),
  ADD KEY `fk_intercambios_proponente` (`id_usuario_proponente`),
  ADD KEY `fk_intercambios_receptor` (`id_usuario_receptor`);

--
-- Indices de la tabla `mensajes`
--
ALTER TABLE `mensajes`
  ADD PRIMARY KEY (`id_mensaje`),
  ADD KEY `fk_mensajes_conversacion` (`id_conversacion`),
  ADD KEY `fk_mensajes_emisor` (`id_usuario_emisor`);

--
-- Indices de la tabla `metodos_pago`
--
ALTER TABLE `metodos_pago`
  ADD PRIMARY KEY (`id_metodo_pago`),
  ADD UNIQUE KEY `uq_metodos_pago_nombre` (`nombre`);

--
-- Indices de la tabla `notificaciones`
--
ALTER TABLE `notificaciones`
  ADD PRIMARY KEY (`id_notificacion`),
  ADD KEY `fk_notificaciones_usuario` (`id_usuario`);

--
-- Indices de la tabla `pagos`
--
ALTER TABLE `pagos`
  ADD PRIMARY KEY (`id_pago`),
  ADD UNIQUE KEY `uq_pagos_referencia` (`referencia`),
  ADD KEY `fk_pagos_pedido` (`id_pedido`),
  ADD KEY `fk_pagos_metodo` (`id_metodo_pago`);

--
-- Indices de la tabla `pedidos`
--
ALTER TABLE `pedidos`
  ADD PRIMARY KEY (`id_pedido`),
  ADD UNIQUE KEY `uq_pedidos_numero` (`numero_pedido`),
  ADD KEY `fk_pedidos_comprador` (`id_usuario_comprador`),
  ADD KEY `fk_pedidos_vendedor` (`id_usuario_vendedor`),
  ADD KEY `fk_pedidos_direccion` (`id_direccion`);

--
-- Indices de la tabla `personajes`
--
ALTER TABLE `personajes`
  ADD PRIMARY KEY (`id_personaje`),
  ADD KEY `fk_personajes_franquicia` (`id_franquicia`);

--
-- Indices de la tabla `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`id_producto`),
  ADD KEY `fk_productos_vendedor` (`id_usuario_vendedor`),
  ADD KEY `fk_productos_categoria` (`id_categoria`),
  ADD KEY `fk_productos_franquicia` (`id_franquicia`),
  ADD KEY `fk_productos_personaje` (`id_personaje`);

--
-- Indices de la tabla `producto_imagenes`
--
ALTER TABLE `producto_imagenes`
  ADD PRIMARY KEY (`id_imagen`),
  ADD KEY `fk_producto_imagenes_producto` (`id_producto`);

--
-- Indices de la tabla `resenas_productos`
--
ALTER TABLE `resenas_productos`
  ADD PRIMARY KEY (`id_resena`),
  ADD UNIQUE KEY `uq_resenas_productos_detalle` (`id_detalle`);

--
-- Indices de la tabla `resenas_vendedores`
--
ALTER TABLE `resenas_vendedores`
  ADD PRIMARY KEY (`id_resena_vendedor`),
  ADD UNIQUE KEY `uq_resenas_vendedores_pedido` (`id_pedido`);

--
-- Indices de la tabla `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id_rol`),
  ADD UNIQUE KEY `uq_roles_nombre` (`nombre`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id_usuario`),
  ADD UNIQUE KEY `uq_usuarios_nombre_usuario` (`nombre_usuario`),
  ADD UNIQUE KEY `uq_usuarios_correo` (`correo`);

--
-- Indices de la tabla `usuario_roles`
--
ALTER TABLE `usuario_roles`
  ADD PRIMARY KEY (`id_usuario_rol`),
  ADD UNIQUE KEY `uq_usuario_rol` (`id_usuario`,`id_rol`),
  ADD KEY `fk_usuario_roles_rol` (`id_rol`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `auditoria`
--
ALTER TABLE `auditoria`
  MODIFY `id_auditoria` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `categorias`
--
ALTER TABLE `categorias`
  MODIFY `id_categoria` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `conversaciones`
--
ALTER TABLE `conversaciones`
  MODIFY `id_conversacion` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `detalle_intercambio`
--
ALTER TABLE `detalle_intercambio`
  MODIFY `id_detalle_intercambio` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `detalle_pedido`
--
ALTER TABLE `detalle_pedido`
  MODIFY `id_detalle` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `direcciones`
--
ALTER TABLE `direcciones`
  MODIFY `id_direccion` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `envios`
--
ALTER TABLE `envios`
  MODIFY `id_envio` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `favoritos`
--
ALTER TABLE `favoritos`
  MODIFY `id_favorito` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `franquicias`
--
ALTER TABLE `franquicias`
  MODIFY `id_franquicia` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `intercambios`
--
ALTER TABLE `intercambios`
  MODIFY `id_intercambio` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `mensajes`
--
ALTER TABLE `mensajes`
  MODIFY `id_mensaje` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `metodos_pago`
--
ALTER TABLE `metodos_pago`
  MODIFY `id_metodo_pago` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `notificaciones`
--
ALTER TABLE `notificaciones`
  MODIFY `id_notificacion` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `pagos`
--
ALTER TABLE `pagos`
  MODIFY `id_pago` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `pedidos`
--
ALTER TABLE `pedidos`
  MODIFY `id_pedido` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `personajes`
--
ALTER TABLE `personajes`
  MODIFY `id_personaje` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `productos`
--
ALTER TABLE `productos`
  MODIFY `id_producto` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `producto_imagenes`
--
ALTER TABLE `producto_imagenes`
  MODIFY `id_imagen` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `resenas_productos`
--
ALTER TABLE `resenas_productos`
  MODIFY `id_resena` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `resenas_vendedores`
--
ALTER TABLE `resenas_vendedores`
  MODIFY `id_resena_vendedor` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `roles`
--
ALTER TABLE `roles`
  MODIFY `id_rol` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `usuario_roles`
--
ALTER TABLE `usuario_roles`
  MODIFY `id_usuario_rol` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `conversaciones`
--
ALTER TABLE `conversaciones`
  ADD CONSTRAINT `fk_conversaciones_destino` FOREIGN KEY (`id_usuario_destino`) REFERENCES `usuarios` (`id_usuario`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_conversaciones_intercambio` FOREIGN KEY (`id_intercambio`) REFERENCES `intercambios` (`id_intercambio`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_conversaciones_origen` FOREIGN KEY (`id_usuario_origen`) REFERENCES `usuarios` (`id_usuario`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_conversaciones_producto` FOREIGN KEY (`id_producto`) REFERENCES `productos` (`id_producto`) ON UPDATE CASCADE;

--
-- Filtros para la tabla `detalle_intercambio`
--
ALTER TABLE `detalle_intercambio`
  ADD CONSTRAINT `fk_detalle_intercambio_intercambio` FOREIGN KEY (`id_intercambio`) REFERENCES `intercambios` (`id_intercambio`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_detalle_intercambio_producto` FOREIGN KEY (`id_producto`) REFERENCES `productos` (`id_producto`) ON UPDATE CASCADE;

--
-- Filtros para la tabla `detalle_pedido`
--
ALTER TABLE `detalle_pedido`
  ADD CONSTRAINT `fk_detalle_pedido_pedido` FOREIGN KEY (`id_pedido`) REFERENCES `pedidos` (`id_pedido`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_detalle_pedido_producto` FOREIGN KEY (`id_producto`) REFERENCES `productos` (`id_producto`) ON UPDATE CASCADE;

--
-- Filtros para la tabla `direcciones`
--
ALTER TABLE `direcciones`
  ADD CONSTRAINT `fk_direcciones_usuario` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`) ON UPDATE CASCADE;

--
-- Filtros para la tabla `envios`
--
ALTER TABLE `envios`
  ADD CONSTRAINT `fk_envios_pedido` FOREIGN KEY (`id_pedido`) REFERENCES `pedidos` (`id_pedido`) ON UPDATE CASCADE;

--
-- Filtros para la tabla `favoritos`
--
ALTER TABLE `favoritos`
  ADD CONSTRAINT `fk_favoritos_producto` FOREIGN KEY (`id_producto`) REFERENCES `productos` (`id_producto`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_favoritos_usuario` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`) ON UPDATE CASCADE;

--
-- Filtros para la tabla `intercambios`
--
ALTER TABLE `intercambios`
  ADD CONSTRAINT `fk_intercambios_proponente` FOREIGN KEY (`id_usuario_proponente`) REFERENCES `usuarios` (`id_usuario`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_intercambios_receptor` FOREIGN KEY (`id_usuario_receptor`) REFERENCES `usuarios` (`id_usuario`) ON UPDATE CASCADE;

--
-- Filtros para la tabla `mensajes`
--
ALTER TABLE `mensajes`
  ADD CONSTRAINT `fk_mensajes_conversacion` FOREIGN KEY (`id_conversacion`) REFERENCES `conversaciones` (`id_conversacion`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_mensajes_emisor` FOREIGN KEY (`id_usuario_emisor`) REFERENCES `usuarios` (`id_usuario`) ON UPDATE CASCADE;

--
-- Filtros para la tabla `notificaciones`
--
ALTER TABLE `notificaciones`
  ADD CONSTRAINT `fk_notificaciones_usuario` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`) ON UPDATE CASCADE;

--
-- Filtros para la tabla `pagos`
--
ALTER TABLE `pagos`
  ADD CONSTRAINT `fk_pagos_metodo` FOREIGN KEY (`id_metodo_pago`) REFERENCES `metodos_pago` (`id_metodo_pago`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_pagos_pedido` FOREIGN KEY (`id_pedido`) REFERENCES `pedidos` (`id_pedido`) ON UPDATE CASCADE;

--
-- Filtros para la tabla `pedidos`
--
ALTER TABLE `pedidos`
  ADD CONSTRAINT `fk_pedidos_comprador` FOREIGN KEY (`id_usuario_comprador`) REFERENCES `usuarios` (`id_usuario`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_pedidos_direccion` FOREIGN KEY (`id_direccion`) REFERENCES `direcciones` (`id_direccion`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_pedidos_vendedor` FOREIGN KEY (`id_usuario_vendedor`) REFERENCES `usuarios` (`id_usuario`) ON UPDATE CASCADE;

--
-- Filtros para la tabla `personajes`
--
ALTER TABLE `personajes`
  ADD CONSTRAINT `fk_personajes_franquicia` FOREIGN KEY (`id_franquicia`) REFERENCES `franquicias` (`id_franquicia`) ON UPDATE CASCADE;

--
-- Filtros para la tabla `productos`
--
ALTER TABLE `productos`
  ADD CONSTRAINT `fk_productos_categoria` FOREIGN KEY (`id_categoria`) REFERENCES `categorias` (`id_categoria`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_productos_franquicia` FOREIGN KEY (`id_franquicia`) REFERENCES `franquicias` (`id_franquicia`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_productos_personaje` FOREIGN KEY (`id_personaje`) REFERENCES `personajes` (`id_personaje`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_productos_vendedor` FOREIGN KEY (`id_usuario_vendedor`) REFERENCES `usuarios` (`id_usuario`) ON UPDATE CASCADE;

--
-- Filtros para la tabla `producto_imagenes`
--
ALTER TABLE `producto_imagenes`
  ADD CONSTRAINT `fk_producto_imagenes_producto` FOREIGN KEY (`id_producto`) REFERENCES `productos` (`id_producto`) ON UPDATE CASCADE;

--
-- Filtros para la tabla `resenas_productos`
--
ALTER TABLE `resenas_productos`
  ADD CONSTRAINT `fk_resenas_productos_detalle` FOREIGN KEY (`id_detalle`) REFERENCES `detalle_pedido` (`id_detalle`) ON UPDATE CASCADE;

--
-- Filtros para la tabla `resenas_vendedores`
--
ALTER TABLE `resenas_vendedores`
  ADD CONSTRAINT `fk_resenas_vendedores_pedido` FOREIGN KEY (`id_pedido`) REFERENCES `pedidos` (`id_pedido`) ON UPDATE CASCADE;

--
-- Filtros para la tabla `usuario_roles`
--
ALTER TABLE `usuario_roles`
  ADD CONSTRAINT `fk_usuario_roles_rol` FOREIGN KEY (`id_rol`) REFERENCES `roles` (`id_rol`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_usuario_roles_usuario` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
