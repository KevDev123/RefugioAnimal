-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1:3306
-- Tiempo de generación: 02-06-2024 a las 22:12:50
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `animalsociety`
--
CREATE DATABASE IF NOT EXISTS `animalsociety` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_bin;
USE `animalsociety`;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `historial_adopcion`
--

DROP TABLE IF EXISTS `historial_adopcion`;
CREATE TABLE `historial_adopcion` (
  `Id_Historial_Adopcion` int(11) NOT NULL,
  `Id_Mascota` int(11) NOT NULL,
  `Nombre_Adoptante` varchar(150) NOT NULL,
  `Telefono_Adoptante` varchar(9) NOT NULL,
  `Direccion_Adoptante` varchar(150) NOT NULL,
  `Fecha_Adopcion` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Volcado de datos para la tabla `historial_adopcion`
--

INSERT INTO `historial_adopcion` (`Id_Historial_Adopcion`, `Id_Mascota`, `Nombre_Adoptante`, `Telefono_Adoptante`, `Direccion_Adoptante`, `Fecha_Adopcion`) VALUES
(1, 2, 'Tamara Duckham', '1564-8641', 'PO Box 98408', '2024-03-30');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `historial_medico`
--

DROP TABLE IF EXISTS `historial_medico`;
CREATE TABLE `historial_medico` (
  `Id_Historial` int(11) NOT NULL,
  `Id_Voluntario` int(11) NOT NULL,
  `Id_Mascota` int(11) NOT NULL,
  `Tipo_Consulta` varchar(20) NOT NULL,
  `Fecha_Consulta` date NOT NULL,
  `Descripcion` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Volcado de datos para la tabla `historial_medico`
--

INSERT INTO `historial_medico` (`Id_Historial`, `Id_Voluntario`, `Id_Mascota`, `Tipo_Consulta`, `Fecha_Consulta`, `Descripcion`) VALUES
(1, 1, 2, 'Vacunacion', '2024-03-26', 'Vacuna Rinotraqueitis'),
(2, 1, 1, 'Consulta', '2024-04-12', 'Consulta médica y desparasitación ');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `mascotas`
--

DROP TABLE IF EXISTS `mascotas`;
CREATE TABLE `mascotas` (
  `Id_Mascota` int(11) NOT NULL,
  `Nombre` varchar(20) NOT NULL,
  `Fecha_Rescate` date NOT NULL,
  `Especie` varchar(50) NOT NULL,
  `Ruta_Foto` varchar(200) NOT NULL,
  `Apto_Adopcion` varchar(20) NOT NULL,
  `Comentario` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Volcado de datos para la tabla `mascotas`
--

INSERT INTO `mascotas` (`Id_Mascota`, `Nombre`, `Fecha_Rescate`, `Especie`, `Ruta_Foto`, `Apto_Adopcion`, `Comentario`) VALUES
(1, 'Ranger', '2024-04-11', 'Perro', 'Perro.png', 'Adoptado', 'Tiene aproximadamente 3 años'),
(2, 'Copo de nieve', '2024-03-25', 'Gato', 'Gato.png', 'Recuperandose', 'Tiene aproximadamente 1 año, aun no tiene ninguna vacuna');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `solicitudes`
--

DROP TABLE IF EXISTS `solicitudes`;
CREATE TABLE `solicitudes` (
  `Id_Solicitud` int(11) NOT NULL,
  `Id_Mascota` int(11) NOT NULL,
  `Nombre_Adoptante` varchar(150) NOT NULL,
  `Telefono_Adoptante` varchar(9) NOT NULL,
  `Direccion_Adoptante` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Volcado de datos para la tabla `solicitudes`
--

INSERT INTO `solicitudes` (`Id_Solicitud`, `Id_Mascota`, `Nombre_Adoptante`, `Telefono_Adoptante`, `Direccion_Adoptante`) VALUES
(1, 1, 'Jocelin Beggi', '4268-7892', 'Apt 1562'),
(2, 2, 'Winslow Jozsef', '3469-2654', 'Room 1086');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

DROP TABLE IF EXISTS `usuarios`;
CREATE TABLE `usuarios` (
  `Usuario` varchar(20) NOT NULL,
  `Contrasena` varchar(20) NOT NULL,
  `Tipo_Usuario` varchar(150) NOT NULL,
  `Id_Voluntario` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`Usuario`, `Contrasena`, `Tipo_Usuario`, `Id_Voluntario`) VALUES
('HOliver', '6789', 'Voluntario', 2),
('Mtrinidad', '12345', 'Admin', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `voluntarios`
--

DROP TABLE IF EXISTS `voluntarios`;
CREATE TABLE `voluntarios` (
  `Id_Voluntario` int(11) NOT NULL,
  `Nombre_Voluntario` varchar(150) NOT NULL,
  `Apellido_Voluntario` varchar(150) NOT NULL,
  `DUI` varchar(15) NOT NULL,
  `Genero` varchar(20) NOT NULL,
  `Telefono` varchar(9) NOT NULL,
  `Fecha_Nacimiento` date NOT NULL,
  `Direccion` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Volcado de datos para la tabla `voluntarios`
--

INSERT INTO `voluntarios` (`Id_Voluntario`, `Nombre_Voluntario`, `Apellido_Voluntario`, `DUI`, `Genero`, `Telefono`, `Fecha_Nacimiento`, `Direccion`) VALUES
(1, 'Maria', 'Trinidad', '0238654-4', 'Femenino', '4532-6854', '2000-02-16', 'Calle ABC colonia XYZ casa 123'),
(2, 'Oliver', 'Herraiz', '7645862-9', 'Masculino', '7962-4268', '1998-07-12', 'Calle DEF colonia UVW casa 456');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `historial_adopcion`
--
ALTER TABLE `historial_adopcion`
  ADD PRIMARY KEY (`Id_Historial_Adopcion`),
  ADD KEY `Id_Mascota` (`Id_Mascota`);

--
-- Indices de la tabla `historial_medico`
--
ALTER TABLE `historial_medico`
  ADD PRIMARY KEY (`Id_Historial`),
  ADD KEY `Id_Voluntario` (`Id_Voluntario`),
  ADD KEY `Id_Mascota` (`Id_Mascota`);

--
-- Indices de la tabla `mascotas`
--
ALTER TABLE `mascotas`
  ADD PRIMARY KEY (`Id_Mascota`);

--
-- Indices de la tabla `solicitudes`
--
ALTER TABLE `solicitudes`
  ADD PRIMARY KEY (`Id_Solicitud`),
  ADD KEY `Id_Mascota` (`Id_Mascota`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`Usuario`),
  ADD KEY `Id_Voluntario` (`Id_Voluntario`);

--
-- Indices de la tabla `voluntarios`
--
ALTER TABLE `voluntarios`
  ADD PRIMARY KEY (`Id_Voluntario`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `historial_adopcion`
--
ALTER TABLE `historial_adopcion`
  MODIFY `Id_Historial_Adopcion` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `historial_medico`
--
ALTER TABLE `historial_medico`
  MODIFY `Id_Historial` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `mascotas`
--
ALTER TABLE `mascotas`
  MODIFY `Id_Mascota` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `solicitudes`
--
ALTER TABLE `solicitudes`
  MODIFY `Id_Solicitud` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `voluntarios`
--
ALTER TABLE `voluntarios`
  MODIFY `Id_Voluntario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `historial_adopcion`
--
ALTER TABLE `historial_adopcion`
  ADD CONSTRAINT `historial_adopcion_ibfk_1` FOREIGN KEY (`Id_Mascota`) REFERENCES `mascotas` (`Id_Mascota`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `historial_medico`
--
ALTER TABLE `historial_medico`
  ADD CONSTRAINT `historial_medico_ibfk_1` FOREIGN KEY (`Id_Voluntario`) REFERENCES `voluntarios` (`Id_Voluntario`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `historial_medico_ibfk_2` FOREIGN KEY (`Id_Mascota`) REFERENCES `mascotas` (`Id_Mascota`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `solicitudes`
--
ALTER TABLE `solicitudes`
  ADD CONSTRAINT `solicitudes_ibfk_1` FOREIGN KEY (`Id_Mascota`) REFERENCES `mascotas` (`Id_Mascota`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD CONSTRAINT `usuarios_ibfk_1` FOREIGN KEY (`Id_Voluntario`) REFERENCES `voluntarios` (`Id_Voluntario`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
