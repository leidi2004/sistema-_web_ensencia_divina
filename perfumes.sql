-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Servidor: localhost:3306
-- Tiempo de generación: 27-07-2026 a las 17:56:53
-- Versión del servidor: 8.4.3
-- Versión de PHP: 8.3.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `perfumes`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `carrito`
--

CREATE TABLE `carrito` (
  `id_carrito` int NOT NULL,
  `id_usuario` int NOT NULL,
  `estado` enum('activo','procesado','abandonado') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT 'activo',
  `fyh_creacion` datetime DEFAULT CURRENT_TIMESTAMP,
  `fyh_actualizacion` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categorias`
--

CREATE TABLE `categorias` (
  `id_categoria` int NOT NULL,
  `nombre_categoria` varchar(100) CHARACTER SET utf8mb3 COLLATE utf8mb3_spanish2_ci NOT NULL,
  `descripcion` text CHARACTER SET utf8mb3 COLLATE utf8mb3_spanish2_ci,
  `fyh_creacion` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_spanish2_ci;

--
-- Volcado de datos para la tabla `categorias`
--

INSERT INTO `categorias` (`id_categoria`, `nombre_categoria`, `descripcion`, `fyh_creacion`) VALUES
(1, 'Perfumes Florales', 'Fragancias suaves con notas de flores como rosa, jazmín o lavanda', '2025-12-07 21:40:06'),
(2, 'Perfumes Frutales', 'Aromas dulces y frescos basados en frutas como manzana, durazno o frutos rojos', '2025-12-07 21:40:06'),
(3, 'Perfumes Cítricos', 'Fragancias energéticas con notas de limón, naranja y bergamota', '2025-12-07 21:40:06'),
(4, 'Perfumes Amaderados', 'Aromas cálidos con notas de madera, cedro y sándalo', '2025-12-07 21:40:06'),
(5, 'Perfumes Orientales', 'Fragancias intensas y exóticas con especias dulces', '2025-12-07 21:40:06'),
(6, 'Perfumes Dulces (Gourmand)', 'Aromas caramelados con notas de vainilla, cacao y azúcar', '2025-12-07 21:40:06'),
(7, 'Perfumes Frescos', 'Fragancias limpias y ligeras, ideales para uso diario', '2025-12-07 21:40:06'),
(8, 'Perfumes Acuáticos', 'Aromas inspirados en el mar, frescos y suaves', '2025-12-07 21:40:06'),
(9, 'Perfumes Especiados', 'Fragancias intensas con especias como canela, pimienta y clavo', '2025-12-07 21:40:06'),
(10, 'Perfumes Herbales', 'Aromas naturales con notas de hierbas, menta o romero', '2025-12-07 21:40:06');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `clientes`
--

CREATE TABLE `clientes` (
  `id_cliente` int NOT NULL,
  `nombre_cliente` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_spanish2_ci NOT NULL,
  `dni_ruc_cliente` varchar(20) CHARACTER SET utf8mb3 COLLATE utf8mb3_spanish2_ci NOT NULL,
  `id_tipo_documento` int DEFAULT '1',
  `celular_cliente` varchar(20) CHARACTER SET utf8mb3 COLLATE utf8mb3_spanish2_ci DEFAULT NULL,
  `email_cliente` varchar(100) CHARACTER SET utf8mb3 COLLATE utf8mb3_spanish2_ci DEFAULT NULL,
  `foto_perfil` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_spanish2_ci DEFAULT NULL,
  `id_sexo` int DEFAULT NULL,
  `fecha_nacimiento` date DEFAULT NULL,
  `direccion` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_spanish2_ci DEFAULT NULL,
  `id_usuario` int DEFAULT NULL,
  `id_rol` int NOT NULL DEFAULT '2',
  `fyh_creacion` datetime DEFAULT CURRENT_TIMESTAMP,
  `fyh_actualizacion` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `estado` tinyint(1) DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_spanish2_ci;

--
-- Volcado de datos para la tabla `clientes`
--

INSERT INTO `clientes` (`id_cliente`, `nombre_cliente`, `dni_ruc_cliente`, `id_tipo_documento`, `celular_cliente`, `email_cliente`, `foto_perfil`, `id_sexo`, `fecha_nacimiento`, `direccion`, `id_usuario`, `id_rol`, `fyh_creacion`, `fyh_actualizacion`, `estado`) VALUES
(15, 'MARCOs', '71382046', 1, '9876543456', 'Marco@gmail.com', NULL, NULL, NULL, NULL, NULL, 2, '2025-12-11 16:15:30', '2025-12-11 18:48:27', 1),
(16, 'ROBERT', '76532434', 1, '9876543456', 'Robert@gmail.com', NULL, NULL, NULL, NULL, NULL, 2, '2025-12-11 16:16:04', '2025-12-11 16:16:04', 1),
(17, 'ARÉVALOS', '56543456', 1, '984534534', 'Arévalos@gmail.com', NULL, NULL, NULL, NULL, NULL, 2, '2025-12-11 16:16:47', '2025-12-11 16:16:47', 1),
(18, 'doris maza', '', NULL, '912837182', 'dorismaza@gmail.com', NULL, NULL, NULL, 'huayto', 26, 2, '2026-06-09 16:28:30', '2026-06-09 16:28:30', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `contacto`
--

CREATE TABLE `contacto` (
  `nombre` varchar(35) NOT NULL,
  `email` varchar(30) NOT NULL,
  `telefono` int NOT NULL,
  `mensaje` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `contacto`
--

INSERT INTO `contacto` (`nombre`, `email`, `telefono`, `mensaje`) VALUES
('marco', 'usuario@esenciadivina.com', 855535553, 'knnk'),
('marco', 'marco2026@gmail.com', 914227155, 'excelente servicio'),
('marco', 'marco2000@gmail.com', 98765432, 'asdasda');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detalle_ventas`
--

CREATE TABLE `detalle_ventas` (
  `id_detalle` int NOT NULL,
  `id_venta` int NOT NULL,
  `id_producto` int NOT NULL,
  `cantidad` decimal(10,2) NOT NULL,
  `precio_unitario` decimal(10,2) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  `fyh_creacion` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_spanish2_ci;

--
-- Volcado de datos para la tabla `detalle_ventas`
--

INSERT INTO `detalle_ventas` (`id_detalle`, `id_venta`, `id_producto`, `cantidad`, `precio_unitario`, `subtotal`, `fyh_creacion`) VALUES
(1, 10, 4, 1.00, 300.00, 300.00, '2025-12-08 22:54:41'),
(2, 11, 16, 1.00, 300.00, 300.00, '2025-12-10 12:34:50'),
(3, 14, 24, 1.00, 350.00, 350.00, '2025-12-11 00:16:36'),
(4, 15, 2, 1.00, 300.00, 300.00, '2025-12-11 01:01:20'),
(5, 16, 8, 1.00, 1.00, 1.00, '2025-12-11 01:20:08'),
(6, 17, 6, 5.00, 400.00, 2000.00, '2025-12-11 01:20:56'),
(7, 18, 2, 1.00, 300.00, 300.00, '2025-12-11 01:29:39'),
(8, 19, 2, 1.00, 300.00, 300.00, '2025-12-11 01:30:03'),
(9, 22, 2, 1.00, 300.00, 300.00, '2025-12-11 01:46:50'),
(10, 23, 4, 3.00, 238.00, 714.00, '2025-12-11 01:47:39'),
(11, 24, 5, 1.00, 350.00, 350.00, '2025-12-11 01:54:40'),
(12, 24, 4, 4.00, 238.00, 952.00, '2025-12-11 01:54:40'),
(13, 25, 2, 1.00, 350.00, 350.00, '2025-12-11 15:54:30'),
(14, 25, 5, 1.00, 900.00, 900.00, '2025-12-11 15:54:30'),
(15, 26, 2, 1.00, 350.00, 350.00, '2025-12-11 16:28:48'),
(16, 27, 8, 1.00, 550.00, 550.00, '2025-12-11 18:50:29'),
(17, 28, 12, 1.00, 200.00, 200.00, '2025-12-11 18:52:45'),
(18, 29, 10, 1.00, 390.00, 390.00, '2025-12-12 14:52:37'),
(19, 30, 6, 1.00, 490.00, 490.00, '2025-12-12 14:53:32'),
(20, 31, 2, 2.00, 350.00, 700.00, '2026-05-25 13:39:57'),
(21, 32, 5, 1.00, 900.00, 900.00, '2026-05-25 13:49:57'),
(22, 33, 5, 18.00, 900.00, 16200.00, '2026-05-27 16:55:03'),
(23, 34, 12, 6.00, 250.00, 1500.00, '2026-05-27 16:57:58'),
(24, 35, 12, 3.00, 250.00, 750.00, '2026-05-27 16:58:32'),
(25, 36, 10, 1.00, 390.00, 390.00, '2026-06-09 16:31:02'),
(26, 37, 10, 1.00, 390.00, 390.00, '2026-06-09 16:33:42'),
(27, 38, 10, 1.00, 390.00, 390.00, '2026-06-09 17:11:06'),
(28, 39, 10, 1.00, 390.00, 390.00, '2026-06-30 19:32:56'),
(29, 40, 10, 1.00, 390.00, 390.00, '2026-07-24 21:24:54'),
(30, 41, 12, 1.00, 250.00, 250.00, '2026-07-24 23:30:42');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pagos`
--

CREATE TABLE `pagos` (
  `id_pago` int NOT NULL,
  `id_pedido` int DEFAULT NULL,
  `id_venta` int DEFAULT NULL,
  `metodo_pago` enum('efectivo','tarjeta','transferencia','yape','plin','paypal') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `monto` decimal(10,2) NOT NULL,
  `estado_pago` enum('pendiente','completado','fallido','reembolsado') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT 'pendiente',
  `referencia_transaccion` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `fecha_pago` datetime DEFAULT CURRENT_TIMESTAMP,
  `fyh_creacion` datetime DEFAULT CURRENT_TIMESTAMP,
  `fyh_actualizacion` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pedidos`
--

CREATE TABLE `pedidos` (
  `id_pedido` int NOT NULL,
  `id_usuario` int NOT NULL,
  `id_cliente` int DEFAULT NULL,
  `fecha_pedido` datetime DEFAULT CURRENT_TIMESTAMP,
  `estado` enum('pendiente','procesando','enviado','entregado','cancelado') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT 'pendiente',
  `direccion_envio` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `subtotal` decimal(10,2) DEFAULT NULL,
  `igv` decimal(10,2) DEFAULT NULL,
  `total` decimal(10,2) DEFAULT NULL,
  `fyh_creacion` datetime DEFAULT CURRENT_TIMESTAMP,
  `fyh_actualizacion` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

CREATE TABLE `productos` (
  `id_producto` int NOT NULL,
  `codigo_producto` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci DEFAULT NULL,
  `nombre_producto` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci DEFAULT NULL,
  `descripcion_producto` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci DEFAULT NULL,
  `imagen_producto` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci DEFAULT NULL,
  `precio_venta` decimal(10,2) DEFAULT '0.00',
  `stock` int DEFAULT '0',
  `stock_maximo` int DEFAULT NULL,
  `stock_minimo` int DEFAULT NULL,
  `id_categoria` int DEFAULT NULL,
  `contenido` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci DEFAULT NULL COMMENT 'Ej: 50ml, 100g',
  `fyh_creacion` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `fyh_actualizacion` datetime DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Volcado de datos para la tabla `productos`
--

INSERT INTO `productos` (`id_producto`, `codigo_producto`, `nombre_producto`, `descripcion_producto`, `imagen_producto`, `precio_venta`, `stock`, `stock_maximo`, `stock_minimo`, `id_categoria`, `contenido`, `fyh_creacion`, `fyh_actualizacion`) VALUES
(2, 'PF002', 'VERSACE EROS', 'Perfume dulce y cítrico', 'prod_693a591ff189b.jpg', 350.00, 36, NULL, NULL, 6, NULL, '2025-12-11 00:39:43', '2026-05-25 13:39:57'),
(3, 'PF002', 'STRONGER WITH YOU', 'Acaramelado y Canela', 'prod_693a5bc016180.jpg', 590.00, 15, NULL, NULL, 6, NULL, '2025-12-11 00:50:56', '2025-12-11 15:36:49'),
(4, 'PF003', 'CHANEL N°5', 'Dulce y Acaremelado', 'prod_693a5beea3289.webp', 250.00, 30, NULL, NULL, 6, NULL, '2025-12-11 00:51:42', '2025-12-11 15:25:19'),
(5, 'PF004', 'ERBA PURA', 'Frutal y Fresco', 'prod_693a5c33eced4.jpg', 900.00, 0, NULL, NULL, 2, NULL, '2025-12-11 00:52:51', '2026-05-27 16:55:03'),
(6, 'PF005', 'JPG LE BEAU PARFUM', 'Dulce, Coco, Piña', 'prod_693a5c6f817e3.webp', 490.00, 24, NULL, NULL, 6, NULL, '2025-12-11 00:53:51', '2025-12-12 14:53:32'),
(8, 'PF006', 'JPG LE MALE ELIXIR', 'Super dulce, Miel', 'producto_8_1765484842.webp', 550.00, 34, NULL, NULL, 6, NULL, '2025-12-11 01:16:13', '2025-12-11 18:50:29'),
(9, 'PF007', 'TOMB FORD', 'Elegante y Fresco', 'prod_693b29979badb.webp', 350.00, 10, NULL, NULL, 9, NULL, '2025-12-11 15:29:11', '2025-12-11 16:01:20'),
(10, 'PF008', 'VERSACE EROS FLAME', 'Cítrico, pimienta, dulce', 'prod_693b44c2f3465.jpg', 390.00, 2, NULL, NULL, 3, NULL, '2025-12-11 17:25:06', '2026-07-24 21:24:54'),
(12, 'PF011', 'ACQUA DI GIO', 'Fresco, Nocturno', 'prod_693b59009f1df.jpg', 250.00, 14, NULL, NULL, 7, NULL, '2025-12-11 18:51:28', '2026-07-24 23:30:42'),
(13, 'PF012', 'CAROLINA HERRERA', 'Floral Y dulce', 'prod_693c734a82db3.jpg', 450.00, 15, NULL, NULL, 1, NULL, '2025-12-12 14:55:54', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `roles`
--

CREATE TABLE `roles` (
  `id_rol` int NOT NULL,
  `rol` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_spanish2_ci NOT NULL,
  `fyh_creacion` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `fyh_actualizacion` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_spanish2_ci;

--
-- Volcado de datos para la tabla `roles`
--

INSERT INTO `roles` (`id_rol`, `rol`, `fyh_creacion`, `fyh_actualizacion`) VALUES
(1, 'ADMINISTRADOR', '2025-12-10 12:21:17', '2025-12-10 12:21:17'),
(2, 'CLIENTE', '2025-12-10 12:21:17', '2025-12-10 12:21:17'),
(3, 'VENDEDOR', '2026-06-09 17:09:39', '2026-06-09 17:11:44');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id_usuario` int NOT NULL,
  `nombres` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_spanish2_ci NOT NULL,
  `apellidos` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_spanish2_ci DEFAULT NULL,
  `email` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_spanish2_ci NOT NULL,
  `password_user` text CHARACTER SET utf8mb3 COLLATE utf8mb3_spanish2_ci NOT NULL,
  `telefono` varchar(20) CHARACTER SET utf8mb3 COLLATE utf8mb3_spanish2_ci DEFAULT NULL,
  `direccion` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_spanish2_ci DEFAULT NULL,
  `foto_perfil` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_spanish2_ci DEFAULT NULL,
  `token_recuperacion` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_spanish2_ci DEFAULT NULL,
  `token_expira` datetime DEFAULT NULL,
  `id_rol` int NOT NULL DEFAULT '2',
  `estado` tinyint(1) DEFAULT '1',
  `fyh_creacion` datetime DEFAULT CURRENT_TIMESTAMP,
  `fyh_actualizacion` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_spanish2_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id_usuario`, `nombres`, `apellidos`, `email`, `password_user`, `telefono`, `direccion`, `foto_perfil`, `token_recuperacion`, `token_expira`, `id_rol`, `estado`, `fyh_creacion`, `fyh_actualizacion`) VALUES
(4, 'Francisco Inocente', NULL, 'francisco@gmail.com', '$2y$10$aJ8f3zxvPmxAGbuLbC7g9.3CKSjlTZoAcMp.WhvQRFzVt2pvwgfiS', NULL, NULL, NULL, NULL, NULL, 1, 1, '2025-12-08 22:21:35', '2025-12-10 12:25:15'),
(24, 'marco', NULL, 'marco@gmail.com', '$2y$10$EaaqikC4vpxG9oTZzDkwk.c9.ExQOnlxCCxjSbA/KBG4GF5x.Q5fO', NULL, NULL, NULL, NULL, NULL, 2, 1, '2025-12-11 16:47:32', '2025-12-11 16:47:32'),
(25, 'carlos', NULL, 'carlos@gmail.com', '$2y$10$EbpKJUa43wd91au0yznrn.Pcx25s9n9Z2NHTOQiox8ewWip8s.9I.', NULL, NULL, NULL, NULL, NULL, 2, 1, '2025-12-11 18:49:11', '2025-12-11 18:49:11'),
(26, 'doris', 'maza', 'dorismaza@gmail.com', '$2y$10$dK9vEw/g5wn7uzFb09Kcuu2Fdj9ftHv8mZ9jQzeVcH0oUfhgPBZTi', '912837182', 'huayto', NULL, '', NULL, 2, 1, '2026-06-09 16:28:30', '2026-06-09 16:28:30'),
(27, 'juan', NULL, 'juan@gmail.com', '$2y$10$1dyxmdtItxd4JlXEamSNH.eyb6E2rW5PHrLyUQhQxs78F5qcMv4bS', NULL, NULL, NULL, NULL, NULL, 3, 1, '2026-07-24 21:35:18', '2026-07-24 21:35:18');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ventas`
--

CREATE TABLE `ventas` (
  `id_venta` int NOT NULL,
  `id_cliente` int NOT NULL,
  `id_usuario` int NOT NULL,
  `id_pedido` int DEFAULT NULL,
  `fecha_venta` datetime DEFAULT CURRENT_TIMESTAMP,
  `subtotal` decimal(10,2) NOT NULL,
  `igv` decimal(10,2) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `fyh_creacion` datetime DEFAULT CURRENT_TIMESTAMP,
  `fyh_actualizacion` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_spanish2_ci;

--
-- Volcado de datos para la tabla `ventas`
--

INSERT INTO `ventas` (`id_venta`, `id_cliente`, `id_usuario`, `id_pedido`, `fecha_venta`, `subtotal`, `igv`, `total`, `fyh_creacion`, `fyh_actualizacion`) VALUES
(10, 2, 2, NULL, '2025-12-08 22:54:41', 300.00, 54.00, 354.00, '2025-12-08 22:54:41', '2025-12-08 22:54:41'),
(11, 1, 2, NULL, '2025-12-10 12:34:50', 300.00, 54.00, 354.00, '2025-12-10 12:34:50', '2025-12-10 12:34:50'),
(14, 12, 4, NULL, '2025-12-11 00:16:36', 350.00, 63.00, 413.00, '2025-12-11 00:16:36', '2025-12-11 00:16:36'),
(15, 1, 4, NULL, '2025-12-11 01:01:20', 300.00, 54.00, 354.00, '2025-12-11 01:01:20', '2025-12-11 01:01:20'),
(16, 1, 4, NULL, '2025-12-11 01:20:08', 1.00, 0.18, 1.18, '2025-12-11 01:20:08', '2025-12-11 01:20:08'),
(17, 1, 4, NULL, '2025-12-11 01:20:56', 2000.00, 360.00, 2360.00, '2025-12-11 01:20:56', '2025-12-11 01:20:56'),
(18, 1, 4, NULL, '2025-12-11 01:29:39', 300.00, 54.00, 354.00, '2025-12-11 01:29:39', '2025-12-11 01:29:39'),
(19, 9, 4, NULL, '2025-12-11 01:30:03', 300.00, 54.00, 354.00, '2025-12-11 01:30:03', '2025-12-11 01:30:03'),
(22, 13, 4, NULL, '2025-12-11 01:46:50', 300.00, 54.00, 354.00, '2025-12-11 01:46:50', '2025-12-11 01:46:50'),
(23, 13, 4, NULL, '2025-12-11 01:47:39', 714.00, 128.52, 842.52, '2025-12-11 01:47:39', '2025-12-11 01:47:39'),
(24, 1, 22, NULL, '2025-12-11 01:54:40', 1302.00, 234.36, 1536.36, '2025-12-11 01:54:40', '2025-12-11 01:54:40'),
(25, 1, 23, NULL, '2025-12-11 15:54:30', 1250.00, 225.00, 1475.00, '2025-12-11 15:54:30', '2025-12-11 15:54:30'),
(26, 15, 4, NULL, '2025-12-11 16:28:48', 350.00, 63.00, 413.00, '2025-12-11 16:28:48', '2025-12-11 16:28:48'),
(27, 1, 25, NULL, '2025-12-11 18:50:29', 550.00, 99.00, 649.00, '2025-12-11 18:50:29', '2025-12-11 18:50:29'),
(28, 15, 25, NULL, '2025-12-11 18:52:45', 200.00, 36.00, 236.00, '2025-12-11 18:52:45', '2025-12-11 18:52:45'),
(29, 1, 24, NULL, '2025-12-12 14:52:37', 390.00, 70.20, 460.20, '2025-12-12 14:52:37', '2025-12-12 14:52:37'),
(30, 15, 24, NULL, '2025-12-12 14:53:32', 490.00, 88.20, 578.20, '2025-12-12 14:53:32', '2025-12-12 14:53:32'),
(31, 15, 4, NULL, '2026-05-25 13:39:57', 700.00, 126.00, 826.00, '2026-05-25 13:39:57', '2026-05-25 13:39:57'),
(32, 1, 24, NULL, '2026-05-25 13:49:57', 900.00, 162.00, 1062.00, '2026-05-25 13:49:57', '2026-05-25 13:49:57'),
(33, 15, 4, NULL, '2026-05-27 16:55:03', 16200.00, 2916.00, 19116.00, '2026-05-27 16:55:03', '2026-05-27 16:55:03'),
(34, 1, 24, NULL, '2026-05-27 16:57:58', 1500.00, 270.00, 1770.00, '2026-05-27 16:57:58', '2026-05-27 16:57:58'),
(35, 1, 24, NULL, '2026-05-27 16:58:32', 750.00, 135.00, 885.00, '2026-05-27 16:58:32', '2026-05-27 16:58:32'),
(36, 1, 26, NULL, '2026-06-09 16:31:02', 390.00, 70.20, 460.20, '2026-06-09 16:31:02', '2026-06-09 16:31:02'),
(37, 1, 26, NULL, '2026-06-09 16:33:42', 390.00, 70.20, 460.20, '2026-06-09 16:33:42', '2026-06-09 16:33:42'),
(38, 18, 4, NULL, '2026-06-09 17:11:06', 390.00, 70.20, 460.20, '2026-06-09 17:11:06', '2026-06-09 17:11:06'),
(39, 1, 24, NULL, '2026-06-30 19:32:56', 390.00, 70.20, 460.20, '2026-06-30 19:32:56', '2026-06-30 19:32:56'),
(40, 15, 4, NULL, '2026-07-24 21:24:54', 390.00, 70.20, 460.20, '2026-07-24 21:24:54', '2026-07-24 21:24:54'),
(41, 15, 4, NULL, '2026-07-24 23:30:42', 250.00, 45.00, 295.00, '2026-07-24 23:30:42', '2026-07-24 23:30:42');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `carrito`
--
ALTER TABLE `carrito`
  ADD PRIMARY KEY (`id_carrito`),
  ADD KEY `id_usuario` (`id_usuario`);

--
-- Indices de la tabla `categorias`
--
ALTER TABLE `categorias`
  ADD PRIMARY KEY (`id_categoria`);

--
-- Indices de la tabla `clientes`
--
ALTER TABLE `clientes`
  ADD PRIMARY KEY (`id_cliente`);

--
-- Indices de la tabla `detalle_ventas`
--
ALTER TABLE `detalle_ventas`
  ADD PRIMARY KEY (`id_detalle`),
  ADD KEY `id_venta` (`id_venta`),
  ADD KEY `id_producto` (`id_producto`);

--
-- Indices de la tabla `pagos`
--
ALTER TABLE `pagos`
  ADD PRIMARY KEY (`id_pago`),
  ADD KEY `id_pedido` (`id_pedido`),
  ADD KEY `id_venta` (`id_venta`);

--
-- Indices de la tabla `pedidos`
--
ALTER TABLE `pedidos`
  ADD PRIMARY KEY (`id_pedido`),
  ADD KEY `id_usuario` (`id_usuario`),
  ADD KEY `id_cliente` (`id_cliente`);

--
-- Indices de la tabla `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`id_producto`);

--
-- Indices de la tabla `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id_rol`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id_usuario`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `id_rol` (`id_rol`);

--
-- Indices de la tabla `ventas`
--
ALTER TABLE `ventas`
  ADD PRIMARY KEY (`id_venta`),
  ADD KEY `id_cliente` (`id_cliente`),
  ADD KEY `id_usuario` (`id_usuario`),
  ADD KEY `id_pedido` (`id_pedido`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `carrito`
--
ALTER TABLE `carrito`
  MODIFY `id_carrito` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `categorias`
--
ALTER TABLE `categorias`
  MODIFY `id_categoria` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `clientes`
--
ALTER TABLE `clientes`
  MODIFY `id_cliente` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT de la tabla `detalle_ventas`
--
ALTER TABLE `detalle_ventas`
  MODIFY `id_detalle` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT de la tabla `pagos`
--
ALTER TABLE `pagos`
  MODIFY `id_pago` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `pedidos`
--
ALTER TABLE `pedidos`
  MODIFY `id_pedido` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `productos`
--
ALTER TABLE `productos`
  MODIFY `id_producto` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT de la tabla `roles`
--
ALTER TABLE `roles`
  MODIFY `id_rol` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id_usuario` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT de la tabla `ventas`
--
ALTER TABLE `ventas`
  MODIFY `id_venta` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `carrito`
--
ALTER TABLE `carrito`
  ADD CONSTRAINT `carrito_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `pagos`
--
ALTER TABLE `pagos`
  ADD CONSTRAINT `pagos_ibfk_1` FOREIGN KEY (`id_pedido`) REFERENCES `pedidos` (`id_pedido`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `pagos_ibfk_2` FOREIGN KEY (`id_venta`) REFERENCES `ventas` (`id_venta`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Filtros para la tabla `pedidos`
--
ALTER TABLE `pedidos`
  ADD CONSTRAINT `pedidos_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`) ON UPDATE CASCADE,
  ADD CONSTRAINT `pedidos_ibfk_2` FOREIGN KEY (`id_cliente`) REFERENCES `clientes` (`id_cliente`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Filtros para la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD CONSTRAINT `usuarios_ibfk_1` FOREIGN KEY (`id_rol`) REFERENCES `roles` (`id_rol`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
