-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 06-08-2025 a las 23:45:10
-- Versión del servidor: 11.5.2-MariaDB
-- Versión de PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `compramotos`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `compras`
--

CREATE TABLE `compras` (
  `Placa` varchar(10) NOT NULL,
  `marca_moto` varchar(50) NOT NULL,
  `tipo_moto` varchar(50) NOT NULL,
  `modelo` varchar(50) NOT NULL,
  `precio` int(12) NOT NULL,
  `fecha_compra` datetime NOT NULL,
  `documento` int(12) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `compras`
--

INSERT INTO `compras` (`Placa`, `marca_moto`, `tipo_moto`, `modelo`, `precio`, `fecha_compra`, `documento`) VALUES
('GAS09F', 'AKT', 'Enduro', '2024', 1000000, '2025-08-06 16:01:00', 222),
('GWR02G', 'Honda', 'Automatica', '2025', 9, '2025-08-05 16:00:00', 111),
('MHK45H', 'Suzuki', 'Adventure', '2026', 30000000, '2025-07-29 00:36:00', 4444),
('QRT99E', 'Yamaha', 'Cross', '2020', 15000000, '2025-08-01 09:10:00', 123322);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `propietarios`
--

CREATE TABLE `propietarios` (
  `documento` int(12) NOT NULL,
  `nombre` text NOT NULL,
  `telefono` varchar(15) DEFAULT NULL,
  `correo` varchar(90) NOT NULL,
  `contrasena` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `propietarios`
--

INSERT INTO `propietarios` (`documento`, `nombre`, `telefono`, `correo`, `contrasena`) VALUES
(111, 'andres', '310452', 'andres1@gmail.com', '12345678'),
(222, 'Didier', '321409', 'didier@gmail.com', '12345678'),
(1212, 'david', '3103527239', 'david@gmail.com', '1234'),
(3333, 'yuber', '3022609743', 'yuber@gmail.com', '1234'),
(4444, 'Cesar', '302260', 'cesar2@gmail.com', '12345678'),
(12312, 'yo', '32112', 'asd@gmail.com', '1234'),
(123322, 'Maria', '314264', 'maria12@gmail.com', '12345678');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `compras`
--
ALTER TABLE `compras`
  ADD PRIMARY KEY (`Placa`),
  ADD KEY `documento` (`documento`);

--
-- Indices de la tabla `propietarios`
--
ALTER TABLE `propietarios`
  ADD PRIMARY KEY (`documento`);

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `compras`
--
ALTER TABLE `compras`
  ADD CONSTRAINT `compras_ibfk_1` FOREIGN KEY (`documento`) REFERENCES `propietarios` (`documento`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
