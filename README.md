ElectroShop

Tecnologias usadas (PHP, Mysql(phpmyadmin), Sass, Javascript, Xampp)

[electroshop.sql](https://github.com/user-attachments/files/26863496/electroshop.sql)
-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 19-04-2026 a las 04:46:04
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
-- Base de datos: `electroshop`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `caracteristicas`
--

CREATE TABLE `caracteristicas` (
  `id` int(11) NOT NULL,
  `nombre` varchar(50) DEFAULT NULL,
  `producto_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `caracteristicas`
--

INSERT INTO `caracteristicas` (`id`, `nombre`, `producto_id`) VALUES
(1, 'Tecnología Inverter', 1),
(2, 'Control WiFi', 1),
(3, 'Modo frío y calor', 1),
(4, 'Purificador de aire integrado', 1),
(5, 'Bajo consumo energético', 1),
(6, 'Funcionamiento silencioso', 1),
(7, 'Limpieza pirolítica', 2),
(8, '8 funciones de cocción', 2),
(9, 'Display TFT táctil', 2),
(10, 'Termosonda incluida', 2),
(11, 'Puerta CoolFront', 2),
(12, 'Iluminación LED halógena', 2),
(13, 'Tecnología No Frost', 3),
(14, 'Dispensador de agua y hielo', 3),
(15, 'Control de temperatura digital', 3),
(16, 'Cajones especiales para frutas y verduras', 3),
(17, 'Iluminación LED interior', 3),
(18, 'Eficiencia energética A+++', 3),
(19, 'Tecnología EcoBubble', 5),
(20, 'Capacidad de 9 kg', 5),
(21, 'Motor Inverter silencioso', 5),
(22, '14 programas de lavado', 5),
(23, 'Inicio diferido hasta 24h', 5),
(24, 'Función vapor anti-alergias', 5),
(25, 'Tecnología bomba de calor', 6),
(26, 'Capacidad 8 kg', 6),
(27, 'Sensor de humedad', 6),
(28, 'Programa SteamCare anti-arrugas', 6),
(29, 'Filtro de pelusa autolimpiante', 6),
(30, 'Panel táctil', 6),
(31, 'Molinillo de cerámica integrado', 7),
(32, 'Sistema de leche automático', 7),
(33, 'Panel táctil TFT a color', 7),
(34, '13 recetas pre-programadas', 7),
(35, 'Doble caldera', 7),
(36, 'Sistema de limpieza automática', 7),
(37, 'Motor de 2200W', 8),
(38, 'Cuchillas de acero inoxidable', 8),
(39, 'Vaso Tritan sin BPA de 2L', 8),
(40, '10 velocidades variables', 8),
(41, 'Función pulse', 8),
(42, 'Programas automáticos', 8),
(43, 'Navegación inteligente iAdapt', 9),
(44, 'Mapeo de habitaciones', 9),
(45, 'Control por app móvil', 9),
(46, 'Compatible con Alexa y Google', 9),
(47, 'Batería de larga duración', 9),
(48, 'Sistema de limpieza en 3 fases', 9),
(49, 'Nivel de ruido: 44 dB', 10),
(50, 'Capacidad para 13 servicios', 10),
(51, 'Sistema AquaStop', 10),
(52, '6 programas de lavado', 10),
(53, 'Secado PerfectDry', 10),
(54, 'Display digital', 10);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `carrito`
--

CREATE TABLE `carrito` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) DEFAULT NULL,
  `producto_id` int(11) DEFAULT NULL,
  `cantidad` int(11) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categorias`
--

CREATE TABLE `categorias` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `categorias`
--

INSERT INTO `categorias` (`id`, `nombre`) VALUES
(1, 'Refrigeración'),
(2, 'Lavado'),
(3, 'Cocina'),
(4, 'Limpieza'),
(5, 'Climatización');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cat_estados`
--

CREATE TABLE `cat_estados` (
  `id` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `cat_estados`
--

INSERT INTO `cat_estados` (`id`, `nombre`) VALUES
(2, 'Pagado'),
(3, 'Enviado'),
(4, 'Entregado'),
(5, 'Cancelado');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detalle_pedido`
--

CREATE TABLE `detalle_pedido` (
  `id` int(11) NOT NULL,
  `pedido_id` int(11) DEFAULT NULL,
  `producto_id` int(11) DEFAULT NULL,
  `cantidad` int(11) DEFAULT NULL,
  `precio_unitario` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `detalle_pedido`
--

INSERT INTO `detalle_pedido` (`id`, `pedido_id`, `producto_id`, `cantidad`, `precio_unitario`) VALUES
(1, 1, 1, 1, 499.99),
(2, 1, 2, 1, 199.99),
(3, 2, 1, 1, 499.99),
(4, 2, 3, 1, 1299.99),
(5, 3, 1, 1, 499.99),
(6, 3, 2, 1, 199.99),
(7, 4, 1, 1, 499.99),
(8, 5, 2, 1, 199.99),
(9, 5, 1, 1, 499.99),
(10, 6, 2, 1, 199.99),
(11, 7, 2, 1, 199.99),
(12, 7, 3, 1, 1299.99),
(13, 8, 2, 1, 199.99),
(14, 8, 3, 1, 1299.99),
(15, 9, 1, 4, 499.99),
(16, 9, 2, 1, 199.99),
(17, 10, 2, 1, 199.99),
(18, 11, 2, 1, 199.99),
(19, 12, 5, 2, 549.99),
(20, 13, 8, 1, 249.99),
(21, 13, 9, 2, 449.99),
(22, 13, 10, 1, 479.99),
(23, 13, 6, 1, 899.99),
(24, 13, 5, 1, 549.99),
(25, 14, 2, 1, 199.99),
(26, 14, 3, 1, 1299.99),
(27, 14, 6, 1, 899.99),
(28, 14, 10, 2, 479.99),
(29, 15, 1, 1, 499.99),
(30, 15, 3, 1, 1299.99),
(31, 16, 2, 1, 199.99),
(32, 17, 1, 1, 499.99),
(33, 17, 3, 1, 1299.99),
(34, 17, 2, 1, 199.99),
(35, 18, 5, 1, 549.99),
(36, 18, 6, 2, 899.99),
(37, 18, 9, 1, 449.99),
(38, 18, 8, 1, 249.99),
(39, 18, 3, 1, 1299.99),
(40, 18, 1, 1, 499.99),
(41, 19, 1, 1, 499.99),
(42, 19, 3, 1, 1299.99),
(43, 19, 10, 2, 479.99),
(44, 20, 5, 1, 549.99),
(45, 20, 6, 1, 899.99),
(46, 20, 10, 1, 479.99),
(47, 21, 5, 4, 549.99),
(48, 21, 6, 1, 899.99),
(49, 21, 10, 1, 479.99),
(50, 21, 8, 1, 249.99),
(51, 22, 5, 12, 549.99),
(52, 23, 1, 3, 499.99),
(53, 23, 2, 1, 199.99),
(54, 24, 2, 1, 199.99),
(55, 24, 3, 1, 1299.99),
(56, 25, 2, 2, 199.99),
(57, 25, 3, 1, 1299.99),
(58, 25, 7, 1, 399.99),
(59, 25, 5, 1, 549.99),
(60, 26, 1, 3, 499.99),
(61, 26, 2, 2, 199.99),
(62, 26, 8, 1, 249.99),
(63, 26, 3, 1, 1299.99);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `especificaciones`
--

CREATE TABLE `especificaciones` (
  `id` int(11) NOT NULL,
  `producto_id` int(11) DEFAULT NULL,
  `clave` varchar(50) DEFAULT NULL,
  `valor` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `especificaciones`
--

INSERT INTO `especificaciones` (`id`, `producto_id`, `clave`, `valor`) VALUES
(3, 1, 'Potencia frigorífica', '3500W'),
(4, 1, 'Potencia calorífica', '4000W'),
(5, 1, 'Consumo energético', 'A+++'),
(6, 1, 'Nivel sonoro', '19-46 dB'),
(7, 1, 'Cobertura', '35m²'),
(8, 1, 'Garantía', '3 años'),
(9, 2, 'Capacidad', '71 litros'),
(10, 2, 'Consumo energético', 'A+'),
(11, 2, 'Funciones', '8 modos de cocción'),
(12, 2, 'Temperatura máxima', '300°C'),
(13, 2, 'Dimensiones', '60x60x55cm'),
(14, 2, 'Garantía', '2 años'),
(15, 3, 'Capacidad total', '520 litros'),
(16, 3, 'Consumo energético', 'A+++'),
(17, 3, 'Dimensiones', '180 x 90 x 70 cm'),
(18, 3, 'Color', 'Acero inoxidable'),
(19, 3, 'Garantía', '2 años'),
(20, 5, 'Rendimiento', '>91%'),
(21, 5, 'Dimensiones (L-H-P)', '572x892x307 mm'),
(22, 5, 'Peso Neto', '64 kg'),
(23, 5, 'Gasto horario', '0,5 - 1 kg/h'),
(24, 5, 'Dimensiones salida humos', '80 mm'),
(25, 5, 'Capacidad total depósito', '~ 10 kg'),
(26, 5, 'Etiqueta energética', 'A+'),
(27, 6, 'Capacidad', '8 kg'),
(28, 6, 'Consumo energético', 'A+++'),
(29, 6, 'Tipo', 'Condensación con bomba de calor'),
(30, 6, 'Programas', '12'),
(31, 6, 'Dimensiones', '85 x 60 x 64 cm'),
(32, 6, 'Garantía', '2 años'),
(33, 7, 'Capacidad', '8 kg'),
(34, 7, 'Consumo energético', 'A+++'),
(35, 7, 'Tipo', 'Condensación con bomba de calor'),
(36, 7, 'Programas', '12'),
(37, 7, 'Dimensiones', '85 x 60 x 64 cm'),
(38, 7, 'Garantía', '2 años'),
(39, 8, 'Potencia', '2200W'),
(40, 8, 'Capacidad', '2 litros'),
(41, 8, 'Velocidades', '10 + pulse'),
(42, 8, 'Material vaso', 'Tritan libre de BPA'),
(43, 8, 'Dimensiones', '51 x 20 x 23 cm'),
(44, 8, 'Garantía', '5 años'),
(45, 9, 'Autonomía', '120 minutos'),
(46, 9, 'Capacidad depósito', '0.6 litros'),
(47, 9, 'Altura', '9.2 cm'),
(48, 9, 'Diámetro', '34 cm'),
(49, 9, 'Recarga automática', 'Sí'),
(50, 9, 'Garantía', '2 años'),
(51, 10, 'Capacidad', '13 servicios'),
(52, 10, 'Consumo energético', 'A++'),
(53, 10, 'Consumo agua', '9.5 litros/ciclo'),
(54, 10, 'Dimensiones', '82 x 60 x 55 cm'),
(55, 10, 'Color', 'Acero inoxidable'),
(56, 10, 'Garantía', '2 años');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `marcas`
--

CREATE TABLE `marcas` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `marcas`
--

INSERT INTO `marcas` (`id`, `nombre`) VALUES
(1, 'Samsung'),
(2, 'Mabe'),
(3, 'Bosch'),
(4, 'Daikin\r\n'),
(5, '!Robot Roomba'),
(6, 'De Longhi'),
(7, 'Vitamix'),
(8, 'Smeg'),
(9, 'Siemens'),
(10, 'Miele'),
(11, 'Kitchen Aid'),
(12, 'LG');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pedidos`
--

CREATE TABLE `pedidos` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) DEFAULT NULL,
  `estado_id` int(11) DEFAULT NULL,
  `fecha_pedido` timestamp NOT NULL DEFAULT current_timestamp(),
  `total_final` decimal(10,2) DEFAULT NULL,
  `nombre` varchar(50) NOT NULL,
  `apellido` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `telefono` varchar(11) NOT NULL,
  `ciudad` text NOT NULL,
  `estado` varchar(30) NOT NULL,
  `direccion` varchar(150) NOT NULL,
  `codigo_postal` int(11) NOT NULL,
  `id_paypal` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `pedidos`
--

INSERT INTO `pedidos` (`id`, `usuario_id`, `estado_id`, `fecha_pedido`, `total_final`, `nombre`, `apellido`, `email`, `telefono`, `ciudad`, `estado`, `direccion`, `codigo_postal`, `id_paypal`) VALUES
(1, 4, 2, '2026-04-11 21:24:53', 846.98, 'Jhonatan', 'garcia', '', '04243681337', 'Aragua', '', 'La morita, santa ines', 2106, '4HE02292N5464535X'),
(2, NULL, 2, '2026-04-11 22:03:10', 2177.98, 'Jhonatan', 'garcia', 'gjhonatan841@gmail.com', '04243681337', 'Aragua', '', 'La morita, santa ines', 2106, '5CV74897KU984700J'),
(3, NULL, 2, '2026-04-11 22:13:41', 846.98, 'Jhonatan', 'garcia', 'gjhonatan841@gmail.com', '04243681337', 'Aragua', '', 'La morita, santa ines', 2106, '5H229858075335741'),
(4, NULL, 2, '2026-04-11 22:19:24', 604.99, 'Jhonatan', 'garcia', 'gjhonatan841@gmail.com', '04243681337', 'Aragua', '', 'La morita, santa ines', 2106, '11M056714N6733527'),
(5, NULL, 2, '2026-04-11 22:31:54', 846.98, 'Jhonatan', 'garcia', 'gjhonatan841@gmail.com', '04243681337', 'Aragua', '', 'La morita, santa ines', 2106, '0HF507358F3576600'),
(6, NULL, 2, '2026-04-12 17:40:08', 241.99, 'Jhonatan', 'garcia', 'gjhonatan841@gmail.com', '04243681337', 'Aragua', '', 'La morita, santa ines', 2106, '9XJ22573JM0361017'),
(7, NULL, 2, '2026-04-12 19:28:05', 1814.98, 'Jhonatan', 'garcia', 'gjhonatan841@gmail.com', '04243681337', 'Aragua', '', 'La morita, santa ines', 2106, '8L152179VR779273G'),
(8, NULL, 2, '2026-04-12 22:17:51', 1814.98, 'Jhonatan', 'garcia', 'gjhonatan841@gmail.com', '04243681337', 'Aragua', '', 'La morita, santa ines', 2106, '46W23543WS044824D'),
(9, NULL, 2, '2026-04-12 22:51:59', 846.98, 'Jhonatan', 'garcia', 'gjhonatan841@gmail.com', '04243681337', 'Aragua', '', 'La morita, santa ines', 2106, '3AX139612F1879500'),
(10, NULL, 2, '2026-04-13 23:33:01', 241.99, 'Jhonatan', 'garcia', 'gjhonatan841@gmail.com', '04243681337', 'Aragua', '', 'La morita, santa ines', 2106, '6LE58427VX673022G'),
(11, NULL, 2, '2026-04-13 23:51:35', 241.99, 'Jhonatan', 'garcia', 'gjhonatan841@gmail.com', '04243681337', 'Aragua', '', 'La morita, santa ines', 2106, '84990269DL038563T'),
(12, NULL, 2, '2026-04-14 00:16:05', 1330.98, 'Jhonatan', 'garcia', 'gjhonatan841@gmail.com', '04243681337', 'Aragua', '', 'La morita, santa ines', 2106, '3NR812267V9822155'),
(13, NULL, 2, '2026-04-14 00:55:05', 3726.73, 'Jhonatan', 'garcia', 'gjhonatan841@gmail.com', '04243681337', 'Aragua', '', 'La morita, santa ines', 2106, '87L51399VP9556544'),
(14, NULL, 2, '2026-04-14 01:37:17', 4065.54, 'Jhonatan', 'garcia', 'gjhonatan841@gmail.com', '04243681337', 'Aragua', '', 'La morita, santa ines', 2106, '3M2964159N947445N'),
(15, NULL, 2, '2026-04-14 03:15:41', 2177.98, 'Jhonatan', 'garcia', 'gjhonatan841@gmail.com', '04243681337', 'Aragua', '', 'La morita, santa ines', 2106, '1RC40378GN446560H'),
(16, NULL, 2, '2026-04-15 16:26:57', 241.99, 'Jhonatan', 'garcia', 'gjhonatan841@gmail.com', '04243681337', 'Aragua', '', 'La morita, santa ines', 2106, '83763636YH761905P'),
(17, NULL, 2, '2026-04-15 17:29:24', 2419.96, 'Jhonatan', 'garcia', 'gjhonatan841@gmail.com', '04243681337', 'Aragua', '', 'La morita, santa ines', 2106, '4YY70969EK0391705'),
(18, NULL, 2, '2026-04-15 17:51:53', 6533.90, 'Jhonatan', 'garcia', 'gjhonatan841@gmail.com', '04243681337', 'Aragua', '', 'La morita, santa ines', 2106, '75B07212XP401020C'),
(19, 3, 2, '2026-04-15 19:03:23', 3339.55, 'Jhonatan', 'garcia', 'gjhonatan841@gmail.com', '04243681337', 'Aragua', '', 'La morita, santa ines', 2106, '4F363924BF649705A'),
(20, NULL, 2, '2026-04-18 03:11:01', 2335.26, 'Jhonatan', 'Garcia', 'gjhonatan841@gmail.com', '04243681337', 'Aragua', '', 'La morita, santa ines', 2106, '8RJ595004E3810835'),
(21, NULL, 2, '2026-04-18 03:17:02', 2637.75, 'Jhonatan', 'Garcia', 'gjhonatan841@gmail.com', '04243681337', 'Aragua', '', 'La morita, santa ines', 2106, '7NG28892V07822027'),
(22, NULL, 2, '2026-04-18 03:19:40', 7985.85, 'Jhonatan', 'Garcia', 'gjhonatan841@gmail.com', '04243681337', 'Aragua', '', 'La morita, santa ines', 2106, '3X212103809774228'),
(23, NULL, 2, '2026-04-18 23:10:54', 2056.95, 'Jhonatan', 'Garcia', 'gjhonatan841@gmail.com', '04243681337', 'Aragua', '', 'La morita, santa ines', 2106, '5RM90187LU427872V'),
(24, NULL, 2, '2026-04-18 23:17:31', 1814.98, 'Jhonatan', 'Garcia', 'gjhonatan841@gmail.com', '04243681337', 'Aragua', '', 'La morita, santa ines', 2106, '1PP7287567291763D'),
(25, NULL, 2, '2026-04-18 23:20:38', 3206.44, 'Jhonatan', 'Garcia', 'gjhonatan841@gmail.com', '04243681337', 'Aragua', '', 'La morita, santa ines', 2106, '8UG54726DR4584537'),
(26, 4, 2, '2026-04-18 23:25:17', 4174.42, 'Jhonatan', 'Garcia', 'gjhonatan841@gmail.com', '04243681337', 'Aragua', '', 'La morita, santa ines', 2106, '1GH06443PF012801Y');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

CREATE TABLE `productos` (
  `id` int(11) NOT NULL,
  `categoria_id` int(11) DEFAULT NULL,
  `marca_id` int(11) DEFAULT NULL,
  `nombre` varchar(150) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `precio` decimal(10,2) NOT NULL,
  `stock` int(11) DEFAULT 0,
  `imagen` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `productos`
--

INSERT INTO `productos` (`id`, `categoria_id`, `marca_id`, `nombre`, `descripcion`, `precio`, `stock`, `imagen`) VALUES
(1, 1, 1, 'Aire acondicionado split inverter', 'Sistema de climatización inverter de alta eficiencia con control WiFi y purificación de aire integrada.', 499.99, 14, 'aire acondicionado.jpg'),
(2, 3, 2, 'Horno electrico', 'Microondas con grill integrado y tecnología inverter para un calentamiento uniforme y eficiente.', 199.99, -1, 'horno electrico.jpg'),
(3, 1, 1, 'Refrigerador French Door Premium', 'Refrigerador de última generación con tecnología No Frost y diseño French Door. Capacidad optimizada para familias grandes.', 1299.99, 27, 'refrigerador.jpg'),
(5, 2, 12, 'Lavadora Carga Frontal EcoBubble', NULL, 549.99, 83, 'lavadora.jpg'),
(6, 2, 10, 'Secadora Bomba de Calor', NULL, 899.99, 4, 'secadora.jpg'),
(7, 3, 6, 'Cafetera Espresso Profesional', 'Cafetera espresso automática con molinillo integrado y panel táctil para preparar café de calidad barista en casa.', 399.99, 19, 'maquina de cafe.jpg'),
(8, 3, 7, 'Batidora de Vaso Alta Potencia', 'Batidora profesional de alto rendimiento capaz de triturar hielo, frutas congeladas y hacer sopas calientes.', 249.99, 78, 'batidora de vaso.jpg'),
(9, 4, 5, 'Aspiradora Robot Inteligente', 'Aspiradora robot con navegación inteligente, mapeo de habitaciones y control mediante app móvil.', 449.99, 0, 'aspiradora.jpg'),
(10, 4, 3, 'Lavavajillas Integrable Silencioso', 'Lavavajillas ultra silencioso con tecnología de secado perfecto y múltiples programas de lavado.', 479.99, 14, 'lavavajillas.jpg');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `roles`
--

CREATE TABLE `roles` (
  `id` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `roles`
--

INSERT INTO `roles` (`id`, `nombre`) VALUES
(1, 'Administrador'),
(2, 'Cliente');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `rol_id` int(11) DEFAULT NULL,
  `nombre` varchar(100) NOT NULL,
  `apellido` varchar(30) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `telefono` varchar(13) DEFAULT NULL,
  `creado` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `rol_id`, `nombre`, `apellido`, `email`, `password`, `telefono`, `creado`) VALUES
(3, 1, 'Isabel', 'Zambrano', 'zambranoBuitrago@gmail.com', '$argon2id$v=19$m=19456,t=2,p=1$ZTUzZWFmOGM4NmYzZWE2MGQ2ZDNmY2MzMzQ2ZDNhODI$kSj/6/UShayR5EqWInuA5fT+k0yrJExtp8omCD8H4N0', '04243720287', '2026-04-03 20:10:12'),
(4, 2, 'Jhonatan', 'garcia', 'gjhonatan841@gmail.com', '$2y$10$ksBA4LnU5XTaDxNgr6TryOxT8R66guIE3.5SzpDN5Og/dD/2lXbNa', '04243681337', '2026-04-03 04:00:00');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `caracteristicas`
--
ALTER TABLE `caracteristicas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `FK_Producto_Caract` (`producto_id`);

--
-- Indices de la tabla `carrito`
--
ALTER TABLE `carrito`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usuario_id` (`usuario_id`),
  ADD KEY `producto_id` (`producto_id`);

--
-- Indices de la tabla `categorias`
--
ALTER TABLE `categorias`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `cat_estados`
--
ALTER TABLE `cat_estados`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `detalle_pedido`
--
ALTER TABLE `detalle_pedido`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pedido_id` (`pedido_id`),
  ADD KEY `producto_id` (`producto_id`);

--
-- Indices de la tabla `especificaciones`
--
ALTER TABLE `especificaciones`
  ADD PRIMARY KEY (`id`),
  ADD KEY `producto_id` (`producto_id`);

--
-- Indices de la tabla `marcas`
--
ALTER TABLE `marcas`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `pedidos`
--
ALTER TABLE `pedidos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usuario_id` (`usuario_id`),
  ADD KEY `estado_id` (`estado_id`);

--
-- Indices de la tabla `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `categoria_id` (`categoria_id`),
  ADD KEY `marca_id` (`marca_id`);

--
-- Indices de la tabla `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `rol_id` (`rol_id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `caracteristicas`
--
ALTER TABLE `caracteristicas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=55;

--
-- AUTO_INCREMENT de la tabla `carrito`
--
ALTER TABLE `carrito`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `categorias`
--
ALTER TABLE `categorias`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `cat_estados`
--
ALTER TABLE `cat_estados`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `detalle_pedido`
--
ALTER TABLE `detalle_pedido`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=64;

--
-- AUTO_INCREMENT de la tabla `especificaciones`
--
ALTER TABLE `especificaciones`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=57;

--
-- AUTO_INCREMENT de la tabla `marcas`
--
ALTER TABLE `marcas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT de la tabla `pedidos`
--
ALTER TABLE `pedidos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT de la tabla `productos`
--
ALTER TABLE `productos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `roles`
--
ALTER TABLE `roles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `caracteristicas`
--
ALTER TABLE `caracteristicas`
  ADD CONSTRAINT `FK_Producto_Caract` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id`);

--
-- Filtros para la tabla `carrito`
--
ALTER TABLE `carrito`
  ADD CONSTRAINT `carrito_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`),
  ADD CONSTRAINT `carrito_ibfk_2` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id`);

--
-- Filtros para la tabla `detalle_pedido`
--
ALTER TABLE `detalle_pedido`
  ADD CONSTRAINT `detalle_pedido_ibfk_1` FOREIGN KEY (`pedido_id`) REFERENCES `pedidos` (`id`),
  ADD CONSTRAINT `detalle_pedido_ibfk_2` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id`);

--
-- Filtros para la tabla `especificaciones`
--
ALTER TABLE `especificaciones`
  ADD CONSTRAINT `especificaciones_ibfk_1` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `pedidos`
--
ALTER TABLE `pedidos`
  ADD CONSTRAINT `pedidos_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`),
  ADD CONSTRAINT `pedidos_ibfk_2` FOREIGN KEY (`estado_id`) REFERENCES `cat_estados` (`id`);

--
-- Filtros para la tabla `productos`
--
ALTER TABLE `productos`
  ADD CONSTRAINT `productos_ibfk_1` FOREIGN KEY (`categoria_id`) REFERENCES `categorias` (`id`),
  ADD CONSTRAINT `productos_ibfk_2` FOREIGN KEY (`marca_id`) REFERENCES `marcas` (`id`);

--
-- Filtros para la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD CONSTRAINT `usuarios_ibfk_1` FOREIGN KEY (`rol_id`) REFERENCES `roles` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
