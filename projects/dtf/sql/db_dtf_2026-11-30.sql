-- phpMyAdmin SQL Dump
-- version 5.0.2
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 30-11-2026 a las 12:10:56
-- Versión del servidor: 10.4.11-MariaDB
-- Versión de PHP: 7.4.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `db_dtf`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `almacenes`
--

CREATE TABLE `almacenes` (
  `id_almacen` int(10) UNSIGNED NOT NULL,
  `nombre` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `direccion` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `comentario` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `almacen_search` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_deleted` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `almacenes`
--

INSERT INTO `almacenes` (`id_almacen`, `nombre`, `direccion`, `comentario`, `almacen_search`, `is_deleted`, `created_at`, `updated_at`) VALUES
(1, 'Alcorcón', 'C. Porto Cristo, 1 posterior, Local 16, 28924 Alcorcón, Madrid', 'Almacén principal!', 'alcorcon __|__ c porto cristo 1 posterior local 16 28924 alcorcon madrid __|__ almacen principal', 0, '2026-10-09 16:51:01', '2026-11-18 15:16:25'),
(2, 'Fuenlabrada', 'Carretera A-42', 'Almacén secundario', 'fuenlabrada __|__ carretera a 42 __|__ almacen secundario', 0, '2026-10-09 16:56:15', '2026-11-18 14:24:44'),
(17, 'Otro almacén', 'sagasgsdg', 'asddgasdgsdg', 'otro almacen __|__ sagasgsdg __|__ asddgasdgsdg', 0, '2026-11-02 13:37:29', '2026-11-18 14:12:51'),
(19, 'JaJaJa-3000', 'sdfh', 'sdfh', 'jajaja 3000 __|__ sdfh __|__ sdfh', 0, '2026-11-03 14:29:19', '2026-11-04 09:33:52');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `almacen_materiales`
--

CREATE TABLE `almacen_materiales` (
  `id_material` int(10) UNSIGNED NOT NULL,
  `id_almacen` int(10) UNSIGNED NOT NULL,
  `stock` decimal(10,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `almacen_productos`
--

CREATE TABLE `almacen_productos` (
  `id_almacen` int(10) UNSIGNED NOT NULL,
  `id_producto` int(10) UNSIGNED NOT NULL,
  `stock` decimal(10,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `bonos`
--

CREATE TABLE `bonos` (
  `id_bono` int(10) UNSIGNED NOT NULL,
  `id_producto` int(10) UNSIGNED DEFAULT NULL,
  `nombre` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `descripcion` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cantidad` int(5) DEFAULT 0,
  `cantidad_bonificada` int(5) DEFAULT 0,
  `envio_gratis` tinyint(1) DEFAULT 0,
  `precio` decimal(10,2) DEFAULT 0.00,
  `is_deleted` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `bonos`
--

INSERT INTO `bonos` (`id_bono`, `id_producto`, `nombre`, `descripcion`, `cantidad`, `cantidad_bonificada`, `envio_gratis`, `precio`, `is_deleted`, `created_at`, `updated_at`) VALUES
(1, 1, 'Bono 5m', 'sin envío!', 5, 0, NULL, '45.00', 0, '2026-10-15 19:49:31', '2026-10-27 13:48:02'),
(2, 1, 'Bono 10m', '+1m y envío GRATIS', 10, 1, 1, '90.00', 0, '2026-10-15 19:50:49', '2026-10-27 13:48:07'),
(3, 1, 'Bono 30m', '+3m y envío GRATIS', 30, 3, 1, '260.00', 0, '2026-10-15 20:19:39', '2026-10-27 13:48:12'),
(4, 1, 'Bono 50m', '+5m y envío GRATIS', 50, 5, 1, '400.00', 0, '2026-10-15 20:20:16', '2026-10-27 13:48:17'),
(5, 1, 'Bono 100m', '+10m y envío GRATIS', 100, 10, 1, '750.00', 0, '2026-10-15 20:21:03', '2026-10-28 13:03:33'),
(6, 1, 'Bono 100 ACUMULABLE', 'ACUMULABLE', 100, 0, 1, '700.00', 0, '2026-10-15 20:22:45', '2026-10-28 13:02:47');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `clientes`
--

CREATE TABLE `clientes` (
  `id_cliente` int(10) UNSIGNED NOT NULL,
  `nombre` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `telefono` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `codigo_cliente` int(4) DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `direccion` varchar(250) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `comentario` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `taquilla` int(2) DEFAULT NULL,
  `descuento` int(3) DEFAULT NULL,
  `precio_fijo_dtf` float DEFAULT NULL,
  `precio_fijo_uv` float DEFAULT NULL,
  `cliente_search` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_deleted` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `clientes`
--

INSERT INTO `clientes` (`id_cliente`, `nombre`, `telefono`, `codigo_cliente`, `email`, `direccion`, `comentario`, `taquilla`, `descuento`, `precio_fijo_dtf`, `precio_fijo_uv`, `cliente_search`, `is_deleted`, `created_at`, `updated_at`) VALUES
(1, 'Slavik Demko - papá', '622315345', 5555, 'bbb@bbb.bbb', 'ewyherwty nwetry ewrtuyerwtuertyuertuertuieru', 'pastor evangélico', 1, 10, 10.99, 20.99, 'slavik demko papa __|__ 622315345 __|__ pastor evangelico', 0, '2026-09-30 18:28:13', '2026-11-19 13:08:45'),
(2, 'Roman Demko', '+34 612 22 64 36', 6436, '', 'asfha sdfs dfhs dfh sdfh sdfgh sdfgh sdh sdfgh sdfh sdfh sdfh sdfh sdfh sdfhs dfhs dfh sdfh sdfhs dfhs dfhs dfhs dfhsd fhs dfhsdfh sdfh sdfhs dfhsdfh sdfhsdfhs dfhs dfh sdfh', 'hermano menor', 2, 0, 0, 0, 'roman demko __|__ 34 612 22 64 36 __|__ hermano menor', 0, '2026-10-01 07:49:17', '2026-11-24 01:27:36'),
(3, 'Nazar Demko', '(+34) 643 32 64 51', 6451, 'aaa@aaa.aaa', 'calle Francisco de Goya 77, portal 10, 88A, Seseña , 456456, España', 'hermano mayor. JeJe ;¬)', 8, 15, 20, 66, 'nazar demko __|__ 34 643 32 64 51 __|__ hermano mayor jeje', 0, '2026-10-01 08:00:53', '2026-10-30 11:25:10'),
(6, 'Vitaliy Demko', '+34 622315345', 777, NULL, NULL, 'jdjdhfgj dhjdhfgj', 8, 55, 0, 0, 'vitaliy demko __|__ 34 622315345 __|__ jdjdhfgj dhjdhfgj', 0, '2026-10-01 08:21:48', '2026-10-02 17:18:39'),
(12, '', '234523452435', 0, NULL, '', 'zaza', 0, 0, 0, 0, ' __|__ 234523452435 __|__ zaza', 0, '2026-10-02 17:18:58', '2026-10-19 18:08:33'),
(14, 'bbb', '435345345', 0, NULL, NULL, '', 0, 0, 0, 0, 'bbb __|__ 435345345', 0, '2026-10-02 17:45:53', NULL),
(15, 'ccc', '123123123', NULL, NULL, NULL, '\"lalala\" <b', NULL, NULL, NULL, NULL, 'ccc __|__ 123123123 __|__ lalala b', 0, '2026-10-02 17:47:37', '2026-10-06 17:24:43'),
(23, 'aaa', '45345345', NULL, NULL, NULL, 'adfhdfhdfhfhd', NULL, NULL, NULL, NULL, 'aaa __|__ 45345345 __|__ adfhdfhdfhfhd', 0, '2026-10-07 11:07:12', '2026-10-08 07:33:32'),
(26, 'otro Nazar', '234234', NULL, '', '', 'comentario: Roman', NULL, NULL, NULL, NULL, 'otro nazar __|__ 234234 __|__ comentario roman', 0, '2026-10-08 17:06:31', '2026-10-30 11:26:50'),
(27, 'otro Roman', '678678678768', NULL, '', '', 'comentario: Nazar', NULL, NULL, NULL, NULL, 'otro roman __|__ 678678678768 __|__ comentario nazar', 0, '2026-10-08 17:06:54', '2026-10-30 11:27:01'),
(28, 'nazik', '345345345', NULL, NULL, NULL, '345345345', 4, NULL, NULL, NULL, 'nazik __|__ 345345345 __|__ 345345345', 0, '2026-10-13 13:08:46', NULL),
(29, 'romik-2', '34333444555', NULL, '', '', '', NULL, NULL, NULL, NULL, 'romik 2 __|__ 34333444555', 0, '2026-10-13 13:08:59', '2026-11-25 01:38:42'),
(30, 'xbzxcbzxcbzxcb', '2346234623462346', NULL, '', '', '', NULL, NULL, NULL, NULL, 'xbzxcbzxcbzxcb __|__ 2346234623462346', 0, '2026-11-03 14:29:39', NULL),
(31, '20gdhdfghdfghdfgh', '(+34) 643 32 64 51', 6436, '', '', '', NULL, NULL, NULL, NULL, '20gdhdfghdfghdfgh __|__ 34 643 32 64 51', 0, '2026-11-24 01:38:09', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `conceptos`
--

CREATE TABLE `conceptos` (
  `id_concepto` int(10) UNSIGNED NOT NULL,
  `id_concepto_padre` int(10) UNSIGNED DEFAULT NULL,
  `tipo_concepto` enum('ingreso','gasto') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nombre` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tipo_uso` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `comentario` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `orden` int(2) NOT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `is_deleted` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `conceptos`
--

INSERT INTO `conceptos` (`id_concepto`, `id_concepto_padre`, `tipo_concepto`, `nombre`, `tipo_uso`, `comentario`, `orden`, `activo`, `is_deleted`, `created_at`, `updated_at`) VALUES
(1, NULL, 'ingreso', 'INGRESO - PADRE', NULL, 'es concepto general. no puede tener padre. porque si se le al asigna un concepto padre, este mismo concepto se convertirá en  hijo ya que tendría un padre.', 0, 1, 0, '2026-11-10 15:27:47', '2026-11-27 12:05:36'),
(2, NULL, 'gasto', 'GASTO - PADRE', NULL, 'categoria padre', 0, 1, 0, '2026-11-10 15:56:33', '2026-11-13 20:34:25'),
(21, 1, 'ingreso', 'hijo1 de ingreso', NULL, '', 0, 1, 0, '2026-11-14 12:00:03', '2026-11-14 12:27:48'),
(22, 1, 'ingreso', 'hijo2 de ingreso', NULL, '', 0, 1, 0, '2026-11-14 12:26:55', NULL),
(23, 21, 'ingreso', 'nieto1 de hijo1 de padre ingreso', NULL, '', 0, 1, 0, '2026-11-14 12:27:22', '2026-11-14 12:28:27'),
(24, 2, 'gasto', 'hijo1 de padre gasto', NULL, '', 0, 1, 0, '2026-11-14 12:29:18', '2026-11-18 18:35:25'),
(25, 24, 'gasto', 'nieto1 de hijo1 de padre gasto', NULL, '', 0, 1, 0, '2026-11-14 12:29:49', '2026-11-18 18:11:22'),
(26, 23, 'ingreso', 'bisnieto1 de nieto1 de hijo1 de padre ingreso', NULL, '', 0, 1, 0, '2026-11-14 12:32:09', '2026-11-14 12:33:02'),
(27, 1, 'ingreso', 'Pago de pedido', 'pago_pedido', 'aaaaaaaaaaaaaaaa', 0, 1, 0, '2026-11-18 16:35:38', '2026-11-18 19:02:09'),
(28, NULL, 'ingreso', 'wsgjgfjsfgj', NULL, '', 0, 1, 0, '2026-11-18 19:01:46', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `materiales`
--

CREATE TABLE `materiales` (
  `id_material` int(10) UNSIGNED NOT NULL,
  `nombre` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `unidad_medida` enum('metro','litro','unidad') COLLATE utf8mb4_unicode_ci NOT NULL,
  `precio_compra` decimal(10,4) NOT NULL DEFAULT 0.0000,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `movimientos`
--

CREATE TABLE `movimientos` (
  `id_movimiento` int(10) UNSIGNED NOT NULL,
  `tipo_movimiento` enum('ingreso','gasto') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `id_concepto` int(10) UNSIGNED DEFAULT NULL,
  `id_cliente` int(10) UNSIGNED DEFAULT NULL,
  `id_pedido` int(10) UNSIGNED DEFAULT NULL,
  `fecha_movimiento` datetime NOT NULL DEFAULT current_timestamp(),
  `importe` decimal(10,2) DEFAULT NULL,
  `metodo_pago` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `titulo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `comentario` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `confirmado` tinyint(1) NOT NULL DEFAULT 1,
  `is_deleted` tinyint(4) NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `movimientos`
--

INSERT INTO `movimientos` (`id_movimiento`, `tipo_movimiento`, `id_concepto`, `id_cliente`, `id_pedido`, `fecha_movimiento`, `importe`, `metodo_pago`, `titulo`, `comentario`, `confirmado`, `is_deleted`, `created_at`, `updated_at`) VALUES
(10, 'ingreso', 1, 1, NULL, '2026-11-14 12:33:00', '1000.00', 'efectivo', '', '', 1, 0, '2026-11-14 12:34:06', '2026-11-19 13:09:37'),
(68, 'ingreso', 27, 2, 44, '2026-11-25 00:59:00', '10.00', 'efectivo', 'Pago fraccionado de pedido nuevo', '', 1, 0, '2026-11-25 00:59:35', '2026-11-25 00:59:35'),
(69, 'ingreso', 27, 2, 44, '2026-11-25 00:59:00', '44.00', 'transferencia', 'Pago fraccionado', '', 1, 0, '2026-11-25 00:59:35', '2026-11-25 00:59:35'),
(72, 'ingreso', 27, 29, 45, '2026-11-25 01:27:00', '100.00', 'efectivo', '', 'hhh', 1, 0, '2026-11-25 01:27:49', '2026-11-25 01:37:35'),
(73, 'ingreso', 27, 29, 46, '2026-11-26 12:46:00', '0.00', 'efectivo', '', '', 1, 0, '2026-11-26 12:49:43', '2026-11-26 12:49:43'),
(74, 'ingreso', 27, 29, 46, '2026-11-26 12:46:00', '22.00', 'efectivo', '', '', 1, 0, '2026-11-26 12:49:43', '2026-11-26 12:49:43'),
(75, 'gasto', 2, 29, NULL, '2026-11-26 13:07:00', '-55.00', 'efectivo', 'dhgkdkh', 'dghkdghkdk', 1, 0, '2026-11-26 13:07:51', '2026-11-26 13:07:51'),
(76, 'ingreso', 27, 28, 47, '2026-11-26 17:27:00', '1000.00', 'efectivo', '', '', 1, 0, '2026-11-26 17:28:08', '2026-11-26 17:28:08'),
(77, 'ingreso', 26, 3, NULL, '2026-11-27 12:20:00', '1000.00', 'bizum', 'sdgjsgjsfgj', 'sfgjsfggj', 1, 0, '2026-11-27 12:20:52', '2026-11-27 12:20:52'),
(78, 'ingreso', 27, 29, 43, '2026-11-27 14:31:00', '333.00', 'efectivo', '', '', 1, 0, '2026-11-27 14:32:00', '2026-11-27 14:32:00'),
(79, 'ingreso', 27, 29, 48, '2026-11-27 17:53:00', '66.00', 'efectivo', '', '', 1, 0, '2026-11-27 17:54:04', '2026-11-27 17:54:04'),
(80, 'ingreso', 27, 29, 49, '2026-11-30 11:00:00', '666.00', 'tarjeta', '', '', 1, 0, '2026-11-30 11:00:40', '2026-11-30 11:00:40'),
(81, 'ingreso', 27, 29, 50, '2026-11-30 11:03:00', '33.00', 'efectivo', '', '', 1, 0, '2026-11-30 11:03:28', '2026-11-30 11:03:28'),
(82, 'ingreso', 27, 29, 45, '2026-11-30 11:54:00', '1000.00', 'bizum', '', '', 1, 0, '2026-11-30 11:55:05', '2026-11-30 11:55:05');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pedidos`
--

CREATE TABLE `pedidos` (
  `id_pedido` int(10) UNSIGNED NOT NULL,
  `id_almacen` int(10) UNSIGNED DEFAULT NULL,
  `id_cliente` int(10) UNSIGNED DEFAULT NULL,
  `id_taquilla` int(10) UNSIGNED DEFAULT NULL,
  `fecha_pedido` datetime NOT NULL DEFAULT current_timestamp(),
  `comentario` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `canal_venta` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `estado_pedido` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pendiente',
  `tipo_pago` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT 'normal',
  `estado_pago` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pendiente',
  `canal_aviso` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subtotal` decimal(10,2) DEFAULT 0.00,
  `iva_incluido` tinyint(1) NOT NULL DEFAULT 1,
  `iva_total` decimal(10,2) DEFAULT 0.00,
  `total` decimal(10,2) DEFAULT 0.00,
  `is_deleted` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `pedidos`
--

INSERT INTO `pedidos` (`id_pedido`, `id_almacen`, `id_cliente`, `id_taquilla`, `fecha_pedido`, `comentario`, `canal_venta`, `estado_pedido`, `tipo_pago`, `estado_pago`, `canal_aviso`, `subtotal`, `iva_incluido`, `iva_total`, `total`, `is_deleted`, `created_at`, `updated_at`) VALUES
(43, 1, 29, 23, '2026-11-25 00:44:00', 'zzz', 'whatsapp', '', 'normal', 'pagado', 'whatsapp', '30.00', 1, '6.30', '36.30', 0, '2026-11-25 00:51:07', '2026-11-27 14:32:35'),
(44, 1, 2, 25, '2026-11-25 00:58:00', 'gugu', 'mail', 'en_preparacion', 'normal', 'parcial', 'whatsapp', '50.00', 1, '10.50', '60.50', 0, '2026-11-25 00:59:35', '2026-11-25 01:03:07'),
(45, 1, 29, 23, '2026-11-23 03:09:00', 'eee', 'whatsapp', '', 'normal', 'pagado', 'mail', '66.00', 1, '13.86', '79.86', 0, '2026-11-25 01:07:56', '2026-11-30 11:55:05'),
(46, 1, 29, 23, '2026-11-10 12:45:00', '', 'whatsapp', 'impreso', 'normal', 'parcial', 'whatsapp', '5525.98', 1, '1160.46', '6686.44', 0, '2026-11-26 12:49:43', '2026-11-27 16:08:11'),
(47, 1, 28, NULL, '2026-11-26 17:27:00', 'sgjsgjfgj', 'whatsapp', 'entregado', 'normal', 'pagado', 'mail', '30.00', 1, '6.30', '36.30', 0, '2026-11-26 17:28:08', '2026-11-26 17:29:32'),
(48, 1, 29, 84, '2026-11-27 17:53:00', 'sdfsdfyhsdy', 'mail', '', 'normal', 'pagado', 'mail', '48.00', 1, '10.08', '58.08', 0, '2026-11-27 17:54:04', '2026-11-27 17:54:32'),
(49, 19, 29, 84, '2026-11-30 10:59:00', '', 'whatsapp', '', 'normal', 'pendiente', 'mail', '0.00', 1, '0.00', '0.00', 0, '2026-11-30 11:00:40', '2026-11-30 11:00:40'),
(50, 19, 29, 84, '2026-11-30 11:02:00', '', 'whatsapp', '', 'normal', 'parcial', 'whatsapp', '66.00', 1, '13.86', '79.86', 0, '2026-11-30 11:03:28', '2026-11-30 11:03:28');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pedido_items`
--

CREATE TABLE `pedido_items` (
  `id_pedido_item` int(10) UNSIGNED NOT NULL,
  `id_pedido` int(10) UNSIGNED NOT NULL,
  `tipo_item` enum('producto','bono','servicio') NOT NULL,
  `id_producto` int(10) UNSIGNED DEFAULT NULL,
  `id_bono` int(10) DEFAULT NULL,
  `id_servicio` int(10) UNSIGNED DEFAULT NULL,
  `nombre` varchar(250) NOT NULL,
  `cantidad` decimal(10,2) NOT NULL DEFAULT 1.00,
  `precio` decimal(10,2) NOT NULL,
  `importe` decimal(10,2) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `pedido_items`
--

INSERT INTO `pedido_items` (`id_pedido_item`, `id_pedido`, `tipo_item`, `id_producto`, `id_bono`, `id_servicio`, `nombre`, `cantidad`, `precio`, `importe`, `created_at`) VALUES
(121, 44, 'producto', 1, NULL, NULL, 'DTF Textil', '5.00', '10.00', '50.00', '2026-11-25 00:59:35'),
(127, 46, 'producto', 1, NULL, NULL, 'DTF Textil', '6.00', '10.00', '60.00', '2026-11-26 15:18:45'),
(128, 47, 'producto', 1, NULL, NULL, 'DTF Textil', '3.00', '10.00', '30.00', '2026-11-26 17:28:08'),
(129, 46, 'bono', NULL, 5, NULL, 'Bono 100m', '3.00', '750.00', '2250.00', '2026-11-27 08:04:11'),
(130, 46, 'servicio', NULL, NULL, 5, 'Otro servicio', '2.00', '10.00', '20.00', '2026-11-27 08:04:11'),
(131, 46, 'servicio', NULL, NULL, 3, 'Envío Económico', '2.00', '2.99', '5.98', '2026-11-27 08:04:11'),
(132, 46, 'servicio', NULL, NULL, 2, 'Envío Express', '2.00', '15.00', '30.00', '2026-11-27 08:04:11'),
(133, 46, 'servicio', NULL, NULL, 6, 'otro servicio mas', '2.00', '456.00', '912.00', '2026-11-27 08:04:11'),
(134, 46, 'bono', NULL, 6, NULL, 'Bono 100 ACUMULABLE', '2.00', '700.00', '1400.00', '2026-11-27 08:04:11'),
(135, 46, 'bono', NULL, 4, NULL, 'Bono 50m', '2.00', '400.00', '800.00', '2026-11-27 08:04:11'),
(136, 46, 'producto', 6, NULL, NULL, 'Materiales', '3.00', '16.00', '48.00', '2026-11-27 08:04:11'),
(137, 43, 'producto', 1, NULL, NULL, 'DTF Textil', '3.00', '10.00', '30.00', '2026-11-27 14:32:35'),
(138, 48, 'producto', 6, NULL, NULL, 'Materiales', '3.00', '16.00', '48.00', '2026-11-27 17:54:04'),
(139, 50, 'producto', 2, NULL, NULL, 'DTF UV', '3.00', '22.00', '66.00', '2026-11-30 11:03:28'),
(140, 45, 'producto', 2, NULL, NULL, 'DTF UV', '3.00', '22.00', '66.00', '2026-11-30 11:55:05');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

CREATE TABLE `productos` (
  `id_producto` int(10) UNSIGNED NOT NULL,
  `nombre` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `descripcion` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `precio_compra` decimal(10,2) DEFAULT 0.00,
  `precio_venta` decimal(10,2) DEFAULT 0.00,
  `producto_search` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_deleted` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `productos`
--

INSERT INTO `productos` (`id_producto`, `nombre`, `descripcion`, `precio_compra`, `precio_venta`, `producto_search`, `is_deleted`, `created_at`, `updated_at`) VALUES
(1, 'DTF Textil', 'DTF Textil por metros', '5.00', '10.00', 'dtf textil __|__ dtf textil por metros', 0, '2026-10-13 11:49:12', '2026-10-13 12:04:19'),
(2, 'DTF UV', 'DTF UV por metros', '24.00', '34.00', 'dtf uv __|__ dtf uv por metros', 0, '2026-10-13 12:02:32', NULL),
(6, 'Materiales', 'afhg hadhfadhf adfh', '11.00', '16.00', 'materiales __|__ afhg hadhfadhf adfh', 0, '2026-10-13 12:32:13', '2026-10-28 13:05:14');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `servicios`
--

CREATE TABLE `servicios` (
  `id_servicio` int(10) UNSIGNED NOT NULL,
  `nombre` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `descripcion` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `precio` decimal(10,2) DEFAULT 0.00,
  `servicio_search` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_deleted` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `servicios`
--

INSERT INTO `servicios` (`id_servicio`, `nombre`, `descripcion`, `precio`, `servicio_search`, `is_deleted`, `created_at`, `updated_at`) VALUES
(1, 'Montaje del archivos', 'servicio a medida bajo encargo', '6.00', 'montaje del archivos __|__ servicio a medida bajo encargo', 0, '2026-10-16 18:00:30', '2026-10-16 18:11:31'),
(2, 'Envío Express', 'sdgfhsgdfhj sgfdh sgdfh sghassag asfgasfdga sg', '15.00', 'envio express __|__ sdgfhsgdfhj sgfdh sgdfh sghassag asfgasfdga sg', 0, '2026-10-16 18:02:04', '2026-10-16 18:04:16'),
(3, 'Envío Económico', 'dafhad adfh adfh fdhad h', '2.99', 'envio economico __|__ dafhad adfh adfh fdhad h', 0, '2026-10-16 18:02:23', NULL),
(5, 'Otro servicio', 'dhsdh sdfhsdfhsdf', '10.00', 'otro servicio __|__ dhsdh sdfhsdfhsdf', 0, '2026-10-16 18:12:55', NULL),
(6, 'otro servicio mas', '463245324572347', '456.00', 'otro servicio mas __|__ 463245324572347', 0, '2026-11-03 14:30:59', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `taquillas`
--

CREATE TABLE `taquillas` (
  `id_taquilla` int(10) UNSIGNED NOT NULL,
  `id_almacen` int(10) UNSIGNED DEFAULT NULL,
  `id_cliente` int(10) UNSIGNED DEFAULT NULL,
  `nombre` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `codigo_taquilla` int(4) DEFAULT NULL,
  `codigo_apertura_old` varchar(5) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `codigo_apertura` varchar(5) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `estado_taquilla` enum('libre','ocupado') COLLATE utf8mb4_unicode_ci DEFAULT 'libre',
  `comentario` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `taquilla_search` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_deleted` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `taquillas`
--

INSERT INTO `taquillas` (`id_taquilla`, `id_almacen`, `id_cliente`, `nombre`, `codigo_taquilla`, `codigo_apertura_old`, `codigo_apertura`, `estado_taquilla`, `comentario`, `taquilla_search`, `is_deleted`, `created_at`, `updated_at`) VALUES
(1, 2, NULL, 'F1', 6546, '8888B', '3333B', 'libre', ',bnv,mbvf,mnbvc,mnbc,nbc', 'f1 __|__ bnv mbvf mnbvc mnbc nbc', 0, '2026-10-13 15:49:25', '2026-11-27 16:48:42'),
(2, 2, NULL, 'F2', 234, '4566B', '8909B', 'libre', '234erasdgfasgasgf', '2 __|__ 234erasdgfasgasgf', 0, '2026-10-13 15:52:36', '2026-10-30 14:02:21'),
(3, 2, NULL, 'F3', NULL, NULL, '1111B', 'libre', '', '3', 0, '2026-10-13 15:54:39', '2026-10-30 13:30:48'),
(4, 2, NULL, 'F4', NULL, NULL, '6666B', 'libre', 'gasgsdgasdg', '4 __|__ gasgsdgasdg', 0, '2026-10-13 15:54:44', '2026-10-30 13:33:47'),
(5, 2, NULL, 'F5', NULL, NULL, '8888B', 'libre', '', '5', 0, '2026-10-13 15:54:49', '2026-10-30 13:41:50'),
(6, 2, NULL, 'F6', NULL, NULL, '1111B', 'libre', '', '6', 0, '2026-10-13 15:54:54', '2026-10-30 13:57:25'),
(7, 2, NULL, 'F7', NULL, NULL, '1111B', 'libre', '', '7', 0, '2026-10-13 15:54:59', '2026-10-30 13:57:31'),
(8, 2, NULL, 'F8', NULL, NULL, '1111B', 'libre', '', '8', 0, '2026-10-13 15:55:03', '2026-10-30 13:57:38'),
(9, 2, NULL, 'F9', NULL, NULL, '1111B', 'libre', '', '9', 0, '2026-10-13 15:55:08', '2026-10-30 13:57:43'),
(10, 2, NULL, 'F10', NULL, NULL, '5555B', 'libre', '', '10', 0, '2026-10-13 15:55:14', '2026-10-30 13:55:49'),
(11, 2, NULL, 'F11', NULL, NULL, '1231B', 'libre', '', 'f11', 0, '2026-10-13 15:55:23', '2026-11-03 12:38:01'),
(12, 2, NULL, 'F12', NULL, NULL, NULL, 'libre', '', '12', 0, '2026-10-13 15:55:28', '0000-00-00 00:00:00'),
(13, 2, NULL, 'F13', NULL, NULL, NULL, 'libre', '', '13', 0, '2026-10-13 15:55:36', '2026-10-30 14:27:17'),
(14, 2, NULL, 'F14', NULL, NULL, NULL, 'libre', '', '14', 0, '2026-10-13 15:55:41', '0000-00-00 00:00:00'),
(15, 2, NULL, 'F15', NULL, NULL, NULL, 'libre', '', 'f15', 0, '2026-10-13 15:55:46', '2026-11-27 17:04:35'),
(16, 2, NULL, 'F16', NULL, NULL, NULL, 'libre', '', 'f16', 0, '2026-10-13 15:55:52', '2026-11-27 16:48:56'),
(17, 2, NULL, 'F17', NULL, NULL, NULL, 'libre', '', '17', 0, '2026-10-13 15:55:57', '2026-10-13 18:18:23'),
(18, 2, NULL, 'F18', NULL, NULL, NULL, 'libre', '', '18', 0, '2026-10-13 15:56:03', '2026-10-19 23:42:47'),
(21, 2, NULL, 'F19', 1919, NULL, '9879B', 'libre', '', '19', 0, '2026-10-13 18:21:40', '2026-10-30 13:23:03'),
(22, 2, NULL, 'F20', 3455, NULL, '1111B', 'libre', '', '20', 0, '2026-10-13 18:21:58', '2026-10-30 13:27:03'),
(23, 1, 29, 'A1', NULL, NULL, '1111B', 'ocupado', '', 'a1', 0, '2026-10-30 18:04:13', '2026-11-27 16:47:47'),
(24, 1, NULL, 'A2', NULL, NULL, NULL, 'libre', '', 'a2', 0, '2026-10-30 18:11:16', '2026-10-30 18:52:51'),
(25, 1, NULL, 'A3', NULL, NULL, '3333B', 'ocupado', '', 'a3', 0, '2026-10-30 18:11:29', '2026-11-16 15:40:54'),
(26, 1, NULL, 'A4', NULL, NULL, NULL, 'libre', NULL, NULL, 0, '2026-10-30 18:13:20', NULL),
(27, 1, NULL, 'A5', NULL, NULL, NULL, 'libre', NULL, NULL, 0, '2026-10-30 18:13:47', NULL),
(28, 1, NULL, 'A6', NULL, NULL, NULL, 'libre', NULL, NULL, 0, '2026-10-30 18:14:14', NULL),
(29, 1, NULL, 'A7', NULL, NULL, NULL, 'libre', NULL, NULL, 0, '2026-10-30 18:14:19', NULL),
(30, 1, NULL, 'A8', NULL, NULL, NULL, 'libre', NULL, NULL, 0, '2026-10-30 18:14:23', NULL),
(31, 1, NULL, 'A9', NULL, NULL, NULL, 'libre', NULL, NULL, 0, '2026-10-30 18:16:48', NULL),
(32, 1, NULL, 'A10', NULL, NULL, NULL, 'libre', NULL, NULL, 0, '2026-10-30 18:19:01', NULL),
(33, 1, NULL, 'A11', NULL, NULL, NULL, 'libre', NULL, NULL, 0, '2026-10-30 18:19:01', NULL),
(34, 1, NULL, 'A12', NULL, NULL, NULL, 'libre', NULL, NULL, 0, '2026-10-30 18:19:01', NULL),
(35, 1, NULL, 'A13', NULL, NULL, NULL, 'libre', NULL, NULL, 0, '2026-10-30 18:19:01', NULL),
(36, 1, NULL, 'A14', NULL, NULL, NULL, 'libre', NULL, NULL, 0, '2026-10-30 18:19:01', NULL),
(37, 1, NULL, 'A15', NULL, NULL, NULL, 'libre', NULL, NULL, 0, '2026-10-30 18:19:01', NULL),
(38, 1, NULL, 'A16', NULL, NULL, NULL, 'libre', NULL, NULL, 0, '2026-10-30 18:19:01', NULL),
(39, 1, NULL, 'A17', NULL, NULL, NULL, 'libre', NULL, NULL, 0, '2026-10-30 18:19:01', NULL),
(40, 1, NULL, 'A18', NULL, NULL, NULL, 'libre', NULL, NULL, 0, '2026-10-30 18:19:01', NULL),
(41, 1, NULL, 'A19', NULL, NULL, NULL, 'libre', NULL, NULL, 0, '2026-10-30 18:19:01', NULL),
(42, 1, NULL, 'A20', NULL, NULL, NULL, 'libre', NULL, NULL, 0, '2026-10-30 18:19:01', NULL),
(43, 1, NULL, 'A21', NULL, NULL, NULL, 'libre', NULL, NULL, 0, '2026-10-30 18:19:01', NULL),
(44, 1, NULL, 'A22', NULL, NULL, NULL, 'libre', NULL, NULL, 0, '2026-10-30 18:19:01', NULL),
(45, 1, NULL, 'A23', NULL, NULL, NULL, 'libre', NULL, NULL, 0, '2026-10-30 18:19:01', NULL),
(46, 1, NULL, 'A24', NULL, NULL, NULL, 'libre', NULL, NULL, 0, '2026-10-30 18:19:01', NULL),
(47, 1, NULL, 'A25', NULL, NULL, NULL, 'libre', NULL, NULL, 0, '2026-10-30 18:19:01', NULL),
(48, 1, NULL, 'A26', NULL, NULL, NULL, 'libre', NULL, NULL, 0, '2026-10-30 18:19:01', NULL),
(49, 1, NULL, 'A27', NULL, NULL, NULL, 'libre', NULL, NULL, 0, '2026-10-30 18:19:01', NULL),
(50, 1, NULL, 'A28', NULL, NULL, NULL, 'libre', NULL, NULL, 0, '2026-10-30 18:19:01', NULL),
(51, 1, NULL, 'A29', NULL, NULL, NULL, 'libre', NULL, NULL, 0, '2026-10-30 18:19:02', NULL),
(52, 1, NULL, 'A30', NULL, NULL, NULL, 'libre', NULL, NULL, 0, '2026-10-30 18:19:02', NULL),
(53, 1, NULL, 'A31', NULL, NULL, NULL, 'libre', NULL, NULL, 0, '2026-10-30 18:19:02', NULL),
(54, 1, NULL, 'A32', NULL, NULL, NULL, 'libre', NULL, NULL, 0, '2026-10-30 18:19:02', NULL),
(55, 1, NULL, 'A33', NULL, NULL, NULL, 'libre', NULL, NULL, 0, '2026-10-30 18:19:02', NULL),
(56, 1, NULL, 'A34', NULL, NULL, NULL, 'libre', NULL, NULL, 0, '2026-10-30 18:19:02', NULL),
(57, 1, NULL, 'A35', NULL, NULL, NULL, 'libre', NULL, NULL, 0, '2026-10-30 18:19:02', NULL),
(58, 1, NULL, 'A36', NULL, NULL, NULL, 'libre', NULL, NULL, 0, '2026-10-30 18:19:02', NULL),
(59, 1, NULL, 'A37', NULL, NULL, NULL, 'libre', NULL, NULL, 0, '2026-10-30 18:19:02', NULL),
(60, 1, NULL, 'A38', NULL, NULL, NULL, 'libre', NULL, NULL, 0, '2026-10-30 18:19:02', NULL),
(61, 1, NULL, 'A39', NULL, NULL, NULL, 'libre', NULL, NULL, 0, '2026-10-30 18:19:02', NULL),
(62, 1, NULL, 'A40', NULL, NULL, NULL, 'libre', NULL, NULL, 0, '2026-10-30 18:19:02', NULL),
(63, 1, NULL, 'A41', NULL, NULL, NULL, 'libre', NULL, NULL, 0, '2026-10-30 18:19:02', NULL),
(64, 1, NULL, 'A42', NULL, NULL, '4242B', 'libre', '', 'a42', 0, '2026-10-30 18:19:02', '2026-11-16 15:41:18'),
(65, 1, NULL, 'A43', NULL, NULL, NULL, 'libre', NULL, NULL, 0, '2026-10-30 18:19:02', NULL),
(66, 1, NULL, 'A44', NULL, NULL, NULL, 'libre', NULL, NULL, 0, '2026-10-30 18:19:02', NULL),
(67, 1, NULL, 'A45', NULL, NULL, NULL, 'libre', NULL, NULL, 0, '2026-10-30 18:19:02', NULL),
(68, 1, NULL, 'A46', NULL, NULL, NULL, 'libre', NULL, NULL, 0, '2026-10-30 18:19:02', NULL),
(69, 1, NULL, 'A47', NULL, NULL, NULL, 'libre', NULL, NULL, 0, '2026-10-30 18:19:02', NULL),
(70, 1, NULL, 'A48', NULL, NULL, NULL, 'libre', NULL, NULL, 0, '2026-10-30 18:19:02', NULL),
(71, 1, NULL, 'A49', NULL, NULL, NULL, 'libre', NULL, NULL, 0, '2026-10-30 18:19:02', NULL),
(72, 1, NULL, 'A50', NULL, NULL, NULL, 'libre', NULL, NULL, 0, '2026-10-30 18:19:02', NULL),
(73, 1, NULL, 'A51', NULL, NULL, NULL, 'libre', NULL, NULL, 0, '2026-10-30 18:19:02', NULL),
(74, 17, NULL, 'o1', NULL, NULL, NULL, 'libre', '', 'o1', 0, '2026-11-02 13:43:51', '2026-11-02 13:53:48'),
(75, 17, NULL, 'o2', NULL, NULL, NULL, 'libre', '', 'o2', 0, '2026-11-02 13:44:05', '2026-11-02 14:40:08'),
(76, 17, NULL, 'o3', NULL, NULL, NULL, 'libre', '', 'o3', 0, '2026-11-02 13:49:43', '2026-11-02 14:40:20'),
(77, 17, NULL, 'o4', NULL, NULL, NULL, 'libre', '', 'o4', 0, '2026-11-02 13:51:13', '2026-11-02 14:40:56'),
(78, 17, NULL, 'o5', NULL, NULL, NULL, 'libre', '', 'o5', 0, '2026-11-02 13:51:24', '2026-11-02 14:41:13'),
(79, 17, NULL, 'o6', NULL, NULL, NULL, 'libre', '', 'o6', 0, '2026-11-02 13:53:09', '2026-11-02 14:41:09'),
(80, 17, NULL, 'o7', NULL, NULL, NULL, 'libre', '', 'o7', 0, '2026-11-02 13:53:23', '2026-11-02 14:41:02'),
(81, 17, NULL, 'o8', NULL, NULL, NULL, 'libre', '', 'o8', 0, '2026-11-02 14:39:51', NULL),
(82, 17, NULL, 'o9', NULL, NULL, NULL, 'libre', '', 'o9', 0, '2026-11-02 14:41:34', NULL),
(84, 19, 29, 'JA-1', 6546, '8888B', '3333B', 'ocupado', 'aehsdfhdahafdh', 'ja 1 __|__ aehsdfhdahafdh', 0, '2026-11-27 17:53:08', '2026-11-30 11:53:48'),
(85, 19, NULL, 'JA-2', NULL, NULL, NULL, 'libre', '', 'ja 2', 0, '2026-11-30 09:49:29', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tarifas`
--

CREATE TABLE `tarifas` (
  `id_tarifa` int(10) UNSIGNED NOT NULL,
  `id_producto` int(10) UNSIGNED DEFAULT NULL,
  `nombre` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `descripcion` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cantidad_desde` int(5) DEFAULT 0,
  `cantidad_hasta` int(5) DEFAULT NULL,
  `precio` decimal(10,2) DEFAULT 0.00,
  `is_deleted` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `tarifas`
--

INSERT INTO `tarifas` (`id_tarifa`, `id_producto`, `nombre`, `descripcion`, `cantidad_desde`, `cantidad_hasta`, `precio`, `is_deleted`, `created_at`, `updated_at`) VALUES
(2, 1, 'DTF TEXTIL 1-10', '(metro lineal 55x100cm)', 1, 10, '10.00', 0, '2026-10-16 09:39:03', '2026-10-16 09:42:26'),
(3, 1, 'DTF TEXTIL 11-30', '...', 11, 30, '9.50', 0, '2026-10-16 09:39:52', '2026-10-16 09:42:10'),
(4, 1, 'DTF TEXTIL 31-50', 'gasgsdg', 31, 50, '9.00', 0, '2026-10-16 09:43:10', NULL),
(5, 1, 'DTF TEXTIL 51-100', '', 51, 100, '8.50', 0, '2026-10-16 09:43:49', NULL),
(6, 1, 'DTF TEXTIL 100+', '', 100, NULL, '7.50', 0, '2026-10-16 09:44:26', NULL),
(7, 2, 'DTF UV 1', 'swthwtrbbrf', 1, 0, '24.00', 0, '2026-10-16 11:41:19', '2026-10-29 10:30:02'),
(8, 2, 'DTF UV 2-5', '', 2, 5, '22.00', 0, '2026-10-16 12:00:27', '2026-10-29 10:29:56'),
(9, 2, 'DTF UV 6-10', '', 6, 10, '21.00', 0, '2026-10-16 12:00:59', NULL),
(10, 2, 'DTF UV 11-30', '', 11, 30, '19.00', 0, '2026-10-16 12:02:00', '2026-10-29 10:29:42'),
(11, 2, 'DTF UV 31+', '', 31, 0, '18.00', 0, '2026-10-16 12:03:21', '2026-10-29 10:29:34');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `users`
--

CREATE TABLE `users` (
  `id_user` int(10) UNSIGNED NOT NULL,
  `username` varchar(50) NOT NULL,
  `password_text` varchar(255) CHARACTER SET utf8mb4 DEFAULT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 NOT NULL,
  `salt` varchar(50) CHARACTER SET utf8mb4 NOT NULL,
  `email` varchar(50) CHARACTER SET utf8mb4 NOT NULL,
  `is_email_verified` tinyint(1) DEFAULT 0,
  `email_token` varchar(255) DEFAULT NULL,
  `email_token_expiry` datetime DEFAULT NULL,
  `last_login` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `reset_token` varchar(255) CHARACTER SET utf8mb4 DEFAULT NULL,
  `reset_token_expiry` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Volcado de datos para la tabla `users`
--

INSERT INTO `users` (`id_user`, `username`, `password_text`, `password`, `salt`, `email`, `is_email_verified`, `email_token`, `email_token_expiry`, `last_login`, `created_at`, `updated_at`, `reset_token`, `reset_token_expiry`) VALUES
(1, 'Sergio DTF TEST', '123123', '$2y$10$WWNm1kdEj8dgrp.gUnuKZup9oNkYUD.JevCAlGKqkfNj/PEL1mZdy', '', 'sergiokovalchuk@gmail.com', 1, NULL, NULL, '2026-11-27 09:43:55', '2023-12-13 13:08:15', '2026-05-26 16:59:32', NULL, NULL),
(5, 'user_test_no_borrar', '123456', '$2y$10$p6g6ja/i.JqC7b/vYI2y/OSsqfy5yDulOrFuqa0yBGNfZaZTYl9dS', '32303030', 'oldsergbas2001@gmail.com', 1, NULL, NULL, NULL, '2024-01-01 23:35:06', NULL, 'a22ed7e7d81097d248020517366232069c248059683e7adc3be0cb5b83b386ce', '2024-01-02 01:10:57'),
(84, 'Роман Демко', '123456', '$2y$10$LYzqtSDTfS.HJ75.9U/iXOcJBiXLWEBniTD/Fle9xzoBgD/a0GwMm', '', 'romandemko08@gmail.com', 1, NULL, NULL, '2026-10-03 19:27:50', '2026-10-03 19:23:26', NULL, NULL, NULL),
(85, 'Назар Демко', '123456', '$2y$10$RgmfqtVKTRefHnGqTapv8eHmaY7xfoAOCHOfkv3lobIw1DRjLRuxG', '', 'nazardemko0@gmail.com', 1, NULL, NULL, '2026-10-03 19:27:31', '2026-10-03 19:25:39', NULL, NULL, NULL);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `almacenes`
--
ALTER TABLE `almacenes`
  ADD PRIMARY KEY (`id_almacen`);
ALTER TABLE `almacenes` ADD FULLTEXT KEY `ft_almacen_search` (`almacen_search`);

--
-- Indices de la tabla `almacen_materiales`
--
ALTER TABLE `almacen_materiales`
  ADD PRIMARY KEY (`id_almacen`,`id_material`),
  ADD KEY `fk_am_material` (`id_material`);

--
-- Indices de la tabla `almacen_productos`
--
ALTER TABLE `almacen_productos`
  ADD PRIMARY KEY (`id_almacen`,`id_producto`),
  ADD KEY `fk_ap_producto` (`id_producto`);

--
-- Indices de la tabla `bonos`
--
ALTER TABLE `bonos`
  ADD PRIMARY KEY (`id_bono`),
  ADD KEY `fk_bono_producto` (`id_producto`);

--
-- Indices de la tabla `clientes`
--
ALTER TABLE `clientes`
  ADD PRIMARY KEY (`id_cliente`);
ALTER TABLE `clientes` ADD FULLTEXT KEY `ft_cliente_search` (`cliente_search`);

--
-- Indices de la tabla `conceptos`
--
ALTER TABLE `conceptos`
  ADD PRIMARY KEY (`id_concepto`),
  ADD KEY `fk_conceptos_padre` (`id_concepto_padre`);

--
-- Indices de la tabla `materiales`
--
ALTER TABLE `materiales`
  ADD PRIMARY KEY (`id_material`);

--
-- Indices de la tabla `movimientos`
--
ALTER TABLE `movimientos`
  ADD PRIMARY KEY (`id_movimiento`),
  ADD KEY `fk_movimientos_clientes` (`id_cliente`),
  ADD KEY `fk_movimientos_conceptos` (`id_concepto`),
  ADD KEY `fk_movimientos_pedidos` (`id_pedido`);

--
-- Indices de la tabla `pedidos`
--
ALTER TABLE `pedidos`
  ADD PRIMARY KEY (`id_pedido`),
  ADD KEY `idx_pedidos_cliente` (`id_cliente`),
  ADD KEY `idx_pedidos_fecha` (`fecha_pedido`),
  ADD KEY `idx_pedidos_estado` (`estado_pedido`),
  ADD KEY `fk_pedido_taquilla` (`id_taquilla`),
  ADD KEY `fk_pedido_almacen` (`id_almacen`);

--
-- Indices de la tabla `pedido_items`
--
ALTER TABLE `pedido_items`
  ADD PRIMARY KEY (`id_pedido_item`),
  ADD KEY `idx_pedido` (`id_pedido`),
  ADD KEY `idx_producto` (`id_producto`),
  ADD KEY `idx_servicio` (`id_servicio`);

--
-- Indices de la tabla `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`id_producto`);
ALTER TABLE `productos` ADD FULLTEXT KEY `ft_producto_search` (`producto_search`);

--
-- Indices de la tabla `servicios`
--
ALTER TABLE `servicios`
  ADD PRIMARY KEY (`id_servicio`);
ALTER TABLE `servicios` ADD FULLTEXT KEY `ft_servicio_search` (`servicio_search`);

--
-- Indices de la tabla `taquillas`
--
ALTER TABLE `taquillas`
  ADD PRIMARY KEY (`id_taquilla`),
  ADD KEY `fk_taquillas_almacen` (`id_almacen`),
  ADD KEY `fk_taquillas_clientes` (`id_cliente`);
ALTER TABLE `taquillas` ADD FULLTEXT KEY `ft_taquilla_search` (`taquilla_search`);

--
-- Indices de la tabla `tarifas`
--
ALTER TABLE `tarifas`
  ADD PRIMARY KEY (`id_tarifa`),
  ADD KEY `fk_tarifas_producto` (`id_producto`);

--
-- Indices de la tabla `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `almacenes`
--
ALTER TABLE `almacenes`
  MODIFY `id_almacen` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT de la tabla `bonos`
--
ALTER TABLE `bonos`
  MODIFY `id_bono` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `clientes`
--
ALTER TABLE `clientes`
  MODIFY `id_cliente` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT de la tabla `conceptos`
--
ALTER TABLE `conceptos`
  MODIFY `id_concepto` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT de la tabla `materiales`
--
ALTER TABLE `materiales`
  MODIFY `id_material` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `movimientos`
--
ALTER TABLE `movimientos`
  MODIFY `id_movimiento` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=83;

--
-- AUTO_INCREMENT de la tabla `pedidos`
--
ALTER TABLE `pedidos`
  MODIFY `id_pedido` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT de la tabla `pedido_items`
--
ALTER TABLE `pedido_items`
  MODIFY `id_pedido_item` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=141;

--
-- AUTO_INCREMENT de la tabla `productos`
--
ALTER TABLE `productos`
  MODIFY `id_producto` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT de la tabla `servicios`
--
ALTER TABLE `servicios`
  MODIFY `id_servicio` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `taquillas`
--
ALTER TABLE `taquillas`
  MODIFY `id_taquilla` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=86;

--
-- AUTO_INCREMENT de la tabla `tarifas`
--
ALTER TABLE `tarifas`
  MODIFY `id_tarifa` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT de la tabla `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=86;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `almacen_materiales`
--
ALTER TABLE `almacen_materiales`
  ADD CONSTRAINT `fk_am_almacen` FOREIGN KEY (`id_almacen`) REFERENCES `almacenes` (`id_almacen`),
  ADD CONSTRAINT `fk_am_material` FOREIGN KEY (`id_material`) REFERENCES `materiales` (`id_material`);

--
-- Filtros para la tabla `almacen_productos`
--
ALTER TABLE `almacen_productos`
  ADD CONSTRAINT `fk_ap_almacen` FOREIGN KEY (`id_almacen`) REFERENCES `almacenes` (`id_almacen`),
  ADD CONSTRAINT `fk_ap_producto` FOREIGN KEY (`id_producto`) REFERENCES `productos` (`id_producto`);

--
-- Filtros para la tabla `bonos`
--
ALTER TABLE `bonos`
  ADD CONSTRAINT `fk_bono_producto` FOREIGN KEY (`id_producto`) REFERENCES `productos` (`id_producto`);

--
-- Filtros para la tabla `conceptos`
--
ALTER TABLE `conceptos`
  ADD CONSTRAINT `fk_conceptos_padre` FOREIGN KEY (`id_concepto_padre`) REFERENCES `conceptos` (`id_concepto`) ON UPDATE CASCADE;

--
-- Filtros para la tabla `movimientos`
--
ALTER TABLE `movimientos`
  ADD CONSTRAINT `fk_movimientos_clientes` FOREIGN KEY (`id_cliente`) REFERENCES `clientes` (`id_cliente`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_movimientos_conceptos` FOREIGN KEY (`id_concepto`) REFERENCES `conceptos` (`id_concepto`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_movimientos_pedidos` FOREIGN KEY (`id_pedido`) REFERENCES `pedidos` (`id_pedido`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `pedidos`
--
ALTER TABLE `pedidos`
  ADD CONSTRAINT `fk_pedido_almacen` FOREIGN KEY (`id_almacen`) REFERENCES `almacenes` (`id_almacen`),
  ADD CONSTRAINT `fk_pedido_taquilla` FOREIGN KEY (`id_taquilla`) REFERENCES `taquillas` (`id_taquilla`),
  ADD CONSTRAINT `fk_pedidos_cliente` FOREIGN KEY (`id_cliente`) REFERENCES `clientes` (`id_cliente`);

--
-- Filtros para la tabla `pedido_items`
--
ALTER TABLE `pedido_items`
  ADD CONSTRAINT `fk_pedido_items_pedido` FOREIGN KEY (`id_pedido`) REFERENCES `pedidos` (`id_pedido`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_pedido_items_producto` FOREIGN KEY (`id_producto`) REFERENCES `productos` (`id_producto`),
  ADD CONSTRAINT `fk_pedido_items_servicio` FOREIGN KEY (`id_servicio`) REFERENCES `servicios` (`id_servicio`);

--
-- Filtros para la tabla `taquillas`
--
ALTER TABLE `taquillas`
  ADD CONSTRAINT `fk_taquillas_almacen` FOREIGN KEY (`id_almacen`) REFERENCES `almacenes` (`id_almacen`),
  ADD CONSTRAINT `fk_taquillas_clientes` FOREIGN KEY (`id_cliente`) REFERENCES `clientes` (`id_cliente`) ON UPDATE CASCADE;

--
-- Filtros para la tabla `tarifas`
--
ALTER TABLE `tarifas`
  ADD CONSTRAINT `fk_tarifas_producto` FOREIGN KEY (`id_producto`) REFERENCES `productos` (`id_producto`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
