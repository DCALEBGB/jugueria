-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Versión del servidor:         8.0.30 - MySQL Community Server - GPL
-- SO del servidor:              Win64
-- HeidiSQL Versión:             12.1.0.6537
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Volcando estructura de base de datos para jugueria_db
CREATE DATABASE IF NOT EXISTS `jugueria_db` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `jugueria_db`;

-- Volcando estructura para tabla jugueria_db.categorias
CREATE TABLE IF NOT EXISTS `categorias` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `icono` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT '?',
  `creado_en` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla jugueria_db.categorias: ~4 rows (aproximadamente)
INSERT INTO `categorias` (`id`, `nombre`, `descripcion`, `icono`, `creado_en`) VALUES
	(1, 'Jugos Naturales', 'Jugos frescos preparados al momento', '🍊', '2026-06-27 14:18:34'),
	(2, 'Batidos', 'Batidos cremosos con leche o yogurt', '🥤', '2026-06-27 14:18:34'),
	(3, 'Ensaladas de Fruta', 'Mezclas de frutas frescas de temporada', '🍓', '2026-06-27 14:18:34'),
	(4, 'Especiales del Día', 'Preparaciones especiales con ingredientes del día', '⭐', '2026-06-27 14:18:34');

-- Volcando estructura para tabla jugueria_db.menu
CREATE TABLE IF NOT EXISTS `menu` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` text COLLATE utf8mb4_unicode_ci,
  `precio` decimal(6,2) NOT NULL,
  `categoria_id` int DEFAULT NULL,
  `disponible` tinyint(1) DEFAULT '1',
  `imagen` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `creado_en` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `categoria_id` (`categoria_id`),
  CONSTRAINT `menu_ibfk_1` FOREIGN KEY (`categoria_id`) REFERENCES `categorias` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla jugueria_db.menu: ~8 rows (aproximadamente)
INSERT INTO `menu` (`id`, `nombre`, `descripcion`, `precio`, `categoria_id`, `disponible`, `imagen`, `creado_en`) VALUES
	(1, 'Jugo de Naranja', 'Naranja fresca exprimida al momento', 5.00, 1, 1, NULL, '2026-06-27 14:18:34'),
	(2, 'Jugo de Maracuyá', 'Maracuyá natural con un toque de azúcar', 5.50, 1, 1, NULL, '2026-06-27 14:18:34'),
	(3, 'Jugo Mixto Verde', 'Espinaca, manzana verde y pepino', 6.00, 1, 1, NULL, '2026-06-27 14:18:34'),
	(4, 'Batido de Fresa', 'Fresa fresca con leche y miel', 6.50, 2, 1, NULL, '2026-06-27 14:18:34'),
	(5, 'Batido de Lúcuma', 'Lúcuma peruana con leche evaporada', 7.00, 2, 1, NULL, '2026-06-27 14:18:34'),
	(6, 'Ensalada Tropical', 'Mango, papaya, piña y plátano', 5.00, 3, 1, NULL, '2026-06-27 14:18:34'),
	(7, 'Ensalada Clásica', 'Manzana, pera, uva y naranja', 4.50, 3, 1, '', '2026-06-27 14:18:34'),
	(8, 'Especial del Día', 'Consultar con el personal disponibilidad', 8.50, 4, 1, 'img_6a3fdf8f300fb.png', '2026-06-27 14:18:34');

-- Volcando estructura para tabla jugueria_db.usuarios
CREATE TABLE IF NOT EXISTS `usuarios` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `rol` enum('admin','empleado') COLLATE utf8mb4_unicode_ci DEFAULT 'empleado',
  `activo` tinyint(1) DEFAULT '1',
  `creado_en` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla jugueria_db.usuarios: ~0 rows (aproximadamente)
INSERT INTO `usuarios` (`id`, `nombre`, `email`, `password`, `rol`, `activo`, `creado_en`) VALUES
	(1, 'Administrador', 'admin@jugueria.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 1, '2026-06-27 14:18:34');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
