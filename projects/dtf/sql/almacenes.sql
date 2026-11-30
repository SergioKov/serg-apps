-- phpMyAdmin SQL Dump
-- version 5.0.2
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 30-11-2026 a las 12:01:24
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
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `almacenes`
--
ALTER TABLE `almacenes`
  MODIFY `id_almacen` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
