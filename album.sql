-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 13-07-2026 a las 02:56:58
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
-- Base de datos: `album_db`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `albumes`
--

CREATE TABLE `albumes` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `color` varchar(20) DEFAULT '#ede4ff',
  `emoji` varchar(10) DEFAULT '?',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `albumes`
--

INSERT INTO `albumes` (`id`, `usuario_id`, `nombre`, `color`, `emoji`, `created_at`, `updated_at`) VALUES
(1, 1, 'Mis Favoritos', '#ede4ff', '⭐', '2026-07-13 00:54:00', '2026-07-13 00:54:00'),
(2, 1, 'Vacaciones 2024', '#dcc8f8', '📸', '2026-07-13 00:54:00', '2026-07-13 00:54:00'),
(3, 1, 'Familia', '#fce7f3', '👨‍👩‍👧‍👦', '2026-07-13 00:54:00', '2026-07-13 00:54:00'),
(4, 1, 'Naturaleza', '#d1fae5', '🌿', '2026-07-13 00:54:00', '2026-07-13 00:54:00');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `fotos`
--

CREATE TABLE `fotos` (
  `id` int(11) NOT NULL,
  `album_id` int(11) NOT NULL,
  `url` longtext NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `fecha` datetime DEFAULT current_timestamp(),
  `favorita` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `fotos`
--

INSERT INTO `fotos` (`id`, `album_id`, `url`, `nombre`, `fecha`, `favorita`, `created_at`) VALUES
(1, 1, 'data:image/svg+xml,%3Csvg xmlns=\"http://www.w3.org/2000/svg\" width=\"200\" height=\"200\" viewBox=\"0 0 200 200\"%3E%3Crect width=\"200\" height=\"200\" fill=\"%23ede4ff\"/%3E%3Ctext x=\"50\" y=\"110\" font-family=\"Arial\" font-size=\"24\" fill=\"%234c1d95\"%3E📸 Foto 1%3C/text%3E%3C/svg%3E', 'Atardecer en la playa', '2026-07-12 19:54:00', 1, '2026-07-13 00:54:00'),
(2, 1, 'data:image/svg+xml,%3Csvg xmlns=\"http://www.w3.org/2000/svg\" width=\"200\" height=\"200\" viewBox=\"0 0 200 200\"%3E%3Crect width=\"200\" height=\"200\" fill=\"%23dcc8f8\"/%3E%3Ctext x=\"50\" y=\"110\" font-family=\"Arial\" font-size=\"24\" fill=\"%234c1d95\"%3E📸 Foto 2%3C/text%3E%3C/svg%3E', 'Montañas nevadas', '2026-07-12 19:54:00', 0, '2026-07-13 00:54:00'),
(3, 1, 'data:image/svg+xml,%3Csvg xmlns=\"http://www.w3.org/2000/svg\" width=\"200\" height=\"200\" viewBox=\"0 0 200 200\"%3E%3Crect width=\"200\" height=\"200\" fill=\"%23c8b0f0\"/%3E%3Ctext x=\"50\" y=\"110\" font-family=\"Arial\" font-size=\"24\" fill=\"%234c1d95\"%3E📸 Foto 3%3C/text%3E%3C/svg%3E', 'Ciudad de noche', '2026-07-12 19:54:00', 1, '2026-07-13 00:54:00'),
(4, 2, 'data:image/svg+xml,%3Csvg xmlns=\"http://www.w3.org/2000/svg\" width=\"200\" height=\"200\" viewBox=\"0 0 200 200\"%3E%3Crect width=\"200\" height=\"200\" fill=\"%23b094e8\"/%3E%3Ctext x=\"50\" y=\"110\" font-family=\"Arial\" font-size=\"24\" fill=\"white\"%3E🏖️ Vacaciones%3C/text%3E%3C/svg%3E', 'Playa paradisíaca', '2026-07-12 19:54:00', 0, '2026-07-13 00:54:00'),
(5, 2, 'data:image/svg+xml,%3Csvg xmlns=\"http://www.w3.org/2000/svg\" width=\"200\" height=\"200\" viewBox=\"0 0 200 200\"%3E%3Crect width=\"200\" height=\"200\" fill=\"%239a78e0\"/%3E%3Ctext x=\"50\" y=\"110\" font-family=\"Arial\" font-size=\"24\" fill=\"white\"%3E🌅 Atardecer%3C/text%3E%3C/svg%3E', 'Atardecer en la playa', '2026-07-12 19:54:00', 0, '2026-07-13 00:54:00'),
(6, 3, 'data:image/svg+xml,%3Csvg xmlns=\"http://www.w3.org/2000/svg\" width=\"200\" height=\"200\" viewBox=\"0 0 200 200\"%3E%3Crect width=\"200\" height=\"200\" fill=\"%23fce7f3\"/%3E%3Ctext x=\"50\" y=\"110\" font-family=\"Arial\" font-size=\"24\" fill=\"%234c1d95\"%3E👨‍👩‍👧‍👦 Familia%3C/text%3E%3C/svg%3E', 'Reunión familiar', '2026-07-12 19:54:00', 0, '2026-07-13 00:54:00'),
(7, 3, 'data:image/svg+xml,%3Csvg xmlns=\"http://www.w3.org/2000/svg\" width=\"200\" height=\"200\" viewBox=\"0 0 200 200\"%3E%3Crect width=\"200\" height=\"200\" fill=\"%23fbcfe8\"/%3E%3Ctext x=\"50\" y=\"110\" font-family=\"Arial\" font-size=\"24\" fill=\"%234c1d95\"%3E🎂 Cumpleaños%3C/text%3E%3C/svg%3E', 'Cumpleaños de mamá', '2026-07-12 19:54:00', 0, '2026-07-13 00:54:00'),
(8, 4, 'data:image/svg+xml,%3Csvg xmlns=\"http://www.w3.org/2000/svg\" width=\"200\" height=\"200\" viewBox=\"0 0 200 200\"%3E%3Crect width=\"200\" height=\"200\" fill=\"%23d1fae5\"/%3E%3Ctext x=\"50\" y=\"110\" font-family=\"Arial\" font-size=\"24\" fill=\"%23059369\"%3E🌳 Bosque%3C/text%3E%3C/svg%3E', 'Bosque encantado', '2026-07-12 19:54:00', 0, '2026-07-13 00:54:00'),
(9, 4, 'data:image/svg+xml,%3Csvg xmlns=\"http://www.w3.org/2000/svg\" width=\"200\" height=\"200\" viewBox=\"0 0 200 200\"%3E%3Crect width=\"200\" height=\"200\" fill=\"%23a7f3d0\"/%3E%3Ctext x=\"50\" y=\"110\" font-family=\"Arial\" font-size=\"24\" fill=\"%23059369\"%3E🌸 Flores%3C/text%3E%3C/svg%3E', 'Jardín de flores', '2026-07-12 19:54:00', 0, '2026-07-13 00:54:00');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `nombre`, `email`, `password`, `created_at`, `updated_at`) VALUES
(1, 'Usuario Demo', 'demo@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-07-13 00:54:00', '2026-07-13 00:54:00');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `albumes`
--
ALTER TABLE `albumes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_usuario` (`usuario_id`);

--
-- Indices de la tabla `fotos`
--
ALTER TABLE `fotos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_album` (`album_id`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_email` (`email`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `albumes`
--
ALTER TABLE `albumes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `fotos`
--
ALTER TABLE `fotos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `albumes`
--
ALTER TABLE `albumes`
  ADD CONSTRAINT `albumes_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `fotos`
--
ALTER TABLE `fotos`
  ADD CONSTRAINT `fotos_ibfk_1` FOREIGN KEY (`album_id`) REFERENCES `albumes` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
