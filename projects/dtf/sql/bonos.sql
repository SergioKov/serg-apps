-- phpMyAdmin SQL Dump
-- version 5.0.2
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 30-11-2026 a las 12:04:48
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

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `bonos`
--
ALTER TABLE `bonos`
  ADD PRIMARY KEY (`id_bono`),
  ADD KEY `fk_bono_producto` (`id_producto`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `bonos`
--
ALTER TABLE `bonos`
  MODIFY `id_bono` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `bonos`
--
ALTER TABLE `bonos`
  ADD CONSTRAINT `fk_bono_producto` FOREIGN KEY (`id_producto`) REFERENCES `productos` (`id_producto`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
