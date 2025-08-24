-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 24-08-2025 a las 00:34:01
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
-- Base de datos: `tienda_zapatos`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `carrito`
--

CREATE TABLE `carrito` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `producto_id` int(11) NOT NULL,
  `talla` varchar(50) NOT NULL,
  `cantidad` int(11) NOT NULL DEFAULT 1 CHECK (`cantidad` > 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `compras`
--

CREATE TABLE `compras` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `nombre` varchar(150) NOT NULL,
  `telefono` varchar(50) NOT NULL,
  `email` varchar(150) NOT NULL,
  `direccion` varchar(200) NOT NULL,
  `ciudad` varchar(100) NOT NULL,
  `departamento` varchar(100) NOT NULL,
  `codigo_postal` varchar(20) NOT NULL,
  `total` decimal(12,2) NOT NULL CHECK (`total` >= 0),
  `estado` varchar(50) NOT NULL DEFAULT 'Pendiente',
  `fecha` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `compras_detalle`
--

CREATE TABLE `compras_detalle` (
  `id` int(11) NOT NULL,
  `compra_id` int(11) NOT NULL,
  `producto_id` int(11) NOT NULL,
  `talla` varchar(50) NOT NULL,
  `cantidad` int(11) NOT NULL CHECK (`cantidad` > 0),
  `precio_unitario` decimal(12,2) NOT NULL CHECK (`precio_unitario` >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

CREATE TABLE `productos` (
  `id` int(11) NOT NULL,
  `nombre` varchar(150) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `precio` decimal(12,2) NOT NULL CHECK (`precio` >= 0),
  `descuento` int(11) NOT NULL DEFAULT 0,
  `imagen` varchar(200) NOT NULL,
  `categoria` varchar(50) NOT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `material` varchar(100) DEFAULT 'N/A',
  `colores` varchar(200) DEFAULT 'Único',
  `tallas` varchar(100) DEFAULT 'Única'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `productos`
--

INSERT INTO `productos` (`id`, `nombre`, `descripcion`, `precio`, `descuento`, `imagen`, `categoria`, `activo`, `material`, `colores`, `tallas`) VALUES
(1, 'Zapatillas Niño', 'Calzado cómodo para niños', 120000.00, 0, '2.jpg', 'Niño', 1, 'N/A', 'Único', 'Única'),
(2, 'Tenis Mujer', 'Tenis ligeros y cómodos', 180000.00, 15, 'mujer1.jpg', 'Mujer', 1, 'N/A', 'Único', 'Única'),
(3, 'Calzado Hombre ', 'Comodo', 250000.00, 0, 'hombre.jpg', 'Hombre', 1, 'N/A', 'Único', 'Única'),
(4, 'Zapatillas Niño Urban', 'Zapatillas deportivas ideales para niños activos. Su diseño ligero y resistente brinda comodidad durante todo el día.', 120000.00, 0, 'nino1.jpg', 'Niño', 1, 'Textil transpirable con suela de goma antideslizante', 'Blanco con franjas negras', '30,31,32,33,34'),
(5, 'Tenis Mujer', 'Tenis modernos para mujer con estilo urbano y deportivo, perfectos para combinar con looks casuales.', 180000.00, 0, '21.jpg', 'Mujer', 1, 'Malla textil y refuerzos sintéticos', 'Rosa y blanco', '35,36,37,38,39'),
(6, 'Zapatos Hombre Casual', 'Zapatos casuales para hombre, cómodos y elegantes, ideales para uso diario o reuniones informales.', 200000.00, 0, '29.png', 'Hombre', 1, 'Cuero sintético de alta calidad', 'Negro, Marrón', '39,40,41,42'),
(7, 'Zapatos Niña Fiesta Azul', 'Zapaticos elegantes para niña, perfectos para ocasiones especiales como fiestas y ceremonias.', 95000.00, 0, '9.jpg', 'Niña', 1, 'Textil satinado con lazo decorativo', 'Azul brillante', '28,29,30,31');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nombre` varchar(150) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `rol` enum('admin','cliente') NOT NULL DEFAULT 'cliente',
  `fecha_registro` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `nombre`, `email`, `password`, `rol`, `fecha_registro`) VALUES
(1, 'Administrador', 'admin@tienda.com', 'admin123', 'admin', '2025-08-23 16:37:50'),
(2, 'Cliente Demo', 'cliente@tienda.com', 'cliente123', 'cliente', '2025-08-23 16:37:50');

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `v_compras_admin`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `v_compras_admin` (
`id` int(11)
,`fecha` datetime
,`total` decimal(12,2)
,`estado` varchar(50)
,`cliente` varchar(150)
,`email_cliente` varchar(150)
);

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `v_compras_detalle`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `v_compras_detalle` (
`compra_id` int(11)
,`fecha` datetime
,`estado` varchar(50)
,`total` decimal(12,2)
,`cliente` varchar(150)
,`producto_id` int(11)
,`producto` varchar(150)
,`talla` varchar(50)
,`cantidad` int(11)
,`precio_unitario` decimal(12,2)
,`subtotal` decimal(22,2)
);

-- --------------------------------------------------------

--
-- Estructura para la vista `v_compras_admin`
--
DROP TABLE IF EXISTS `v_compras_admin`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_compras_admin`  AS SELECT `c`.`id` AS `id`, `c`.`fecha` AS `fecha`, `c`.`total` AS `total`, `c`.`estado` AS `estado`, `u`.`nombre` AS `cliente`, `u`.`email` AS `email_cliente` FROM (`compras` `c` join `usuarios` `u` on(`u`.`id` = `c`.`usuario_id`)) ;

-- --------------------------------------------------------

--
-- Estructura para la vista `v_compras_detalle`
--
DROP TABLE IF EXISTS `v_compras_detalle`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_compras_detalle`  AS SELECT `c`.`id` AS `compra_id`, `c`.`fecha` AS `fecha`, `c`.`estado` AS `estado`, `c`.`total` AS `total`, `u`.`nombre` AS `cliente`, `d`.`producto_id` AS `producto_id`, `p`.`nombre` AS `producto`, `d`.`talla` AS `talla`, `d`.`cantidad` AS `cantidad`, `d`.`precio_unitario` AS `precio_unitario`, `d`.`cantidad`* `d`.`precio_unitario` AS `subtotal` FROM (((`compras` `c` join `usuarios` `u` on(`u`.`id` = `c`.`usuario_id`)) join `compras_detalle` `d` on(`d`.`compra_id` = `c`.`id`)) join `productos` `p` on(`p`.`id` = `d`.`producto_id`)) ;

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `carrito`
--
ALTER TABLE `carrito`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_carrito_usuario_producto_talla` (`usuario_id`,`producto_id`,`talla`),
  ADD KEY `fk_carrito_producto` (`producto_id`);

--
-- Indices de la tabla `compras`
--
ALTER TABLE `compras`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_compras_usuario` (`usuario_id`);

--
-- Indices de la tabla `compras_detalle`
--
ALTER TABLE `compras_detalle`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_detalle_compra` (`compra_id`),
  ADD KEY `fk_detalle_producto` (`producto_id`);

--
-- Indices de la tabla `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `carrito`
--
ALTER TABLE `carrito`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `compras`
--
ALTER TABLE `compras`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `compras_detalle`
--
ALTER TABLE `compras_detalle`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `productos`
--
ALTER TABLE `productos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `carrito`
--
ALTER TABLE `carrito`
  ADD CONSTRAINT `fk_carrito_producto` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_carrito_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `compras`
--
ALTER TABLE `compras`
  ADD CONSTRAINT `fk_compras_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`);

--
-- Filtros para la tabla `compras_detalle`
--
ALTER TABLE `compras_detalle`
  ADD CONSTRAINT `fk_detalle_compra` FOREIGN KEY (`compra_id`) REFERENCES `compras` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_detalle_producto` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
