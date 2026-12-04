-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Jun 05, 2025 at 07:45 PM
-- Server version: 11.7.2-MariaDB
-- PHP Version: 8.4.5

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `proyecto_final`
--

-- --------------------------------------------------------

--
-- Table structure for table `categoria`
--

CREATE TABLE `categoria` (
  `Id_categoria` int(10) NOT NULL DEFAULT 0,
  `NombreCategoria` enum('Frutas y verduras','Productos orgánicos o especiales','Granos, semillas y legumbres','Productos procesados o derivados','Bebidas y líquidos','Empacados y preparados','Productos lacteos','Carnicería') NOT NULL,
  `Descripcion` varchar(512) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `categoria`
--

INSERT INTO `categoria` (`Id_categoria`, `NombreCategoria`, `Descripcion`) VALUES
(1, 'Frutas y verduras', 'asd'),
(2, 'Productos orgánicos o especiales', 'Organicos'),
(3, 'Granos, semillas y legumbres', 'Semillas'),
(4, 'Productos procesados o derivados', 'procesados'),
(5, 'Bebidas y líquidos', 'liquid'),
(6, 'Empacados y preparados', 'empaque'),
(7, 'Productos lacteos', 'lacteos'),
(8, 'Carnicería', 'carnes'),
(9, 'Bebidas y líquidos', 'Soda');

-- --------------------------------------------------------

--
-- Table structure for table `empleado`
--

CREATE TABLE `empleado` (
  `Id_empleado` int(10) NOT NULL DEFAULT 0,
  `NombreEmpleado` varchar(30) NOT NULL,
  `Apellidos` varchar(30) NOT NULL DEFAULT '',
  `Rol` enum('Gerente','Encargado de almacén') NOT NULL DEFAULT 'Gerente',
  `Contraseña` varchar(256) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `empleado`
--

INSERT INTO `empleado` (`Id_empleado`, `NombreEmpleado`, `Apellidos`, `Rol`, `Contraseña`) VALUES
(1, 'Gerente', 'Apellido', 'Gerente', '!DISABLED!');

-- --------------------------------------------------------

--
-- Table structure for table `producto`
--

CREATE TABLE `producto` (
  `Id_producto` int(10) NOT NULL DEFAULT 0,
  `Nombre` varchar(30) NOT NULL DEFAULT '',
  `unidad_medida` enum('Kg','g','lb','u','Docena','Media docena','L','ml','Caja','Bolsa','Saco','Canastilla','Bulto','Mazo','Bandeja') NOT NULL DEFAULT 'u',
  `Descripcion` varchar(30) NOT NULL DEFAULT '',
  `Precio_venta` decimal(10,2) NOT NULL DEFAULT 0.00,
  `Precio_costo` decimal(10,2) NOT NULL DEFAULT 0.00,
  `Id_categoria` int(10) NOT NULL DEFAULT 0,
  `CantidadDisponible` int(10) NOT NULL,
  `proveedor` varchar(40) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `producto`
--

INSERT INTO `producto` (`Id_producto`, `Nombre`, `unidad_medida`, `Descripcion`, `Precio_venta`, `Precio_costo`, `Id_categoria`, `CantidadDisponible`, `proveedor`) VALUES
(5, 'Arroz', 'Bolsa', 'Arroz blanco granos', 10.00, 5.00, 1, 6, 'ABSA'),
(7, 'Sandía', 'u', 'Melones', 80.00, 1.00, 1, 100, 'Rancho'),
(13, 'Sprite', 'u', 'Soda sprite', 20.00, 25.00, 9, 5, 'Sprite'),
(15, 'Ritz', 'u', 'Galletas', 20.00, 30.00, 6, 8, 'Galletas Inc.'),
(17, 'Oreo', 'Bolsa', 'Adios Mexico', 1.00, 16.00, 2, 9, 'Oreo Inc.'),
(20, 'Cheetos', 'Bolsa', 'Papitas', 20.00, 35.00, 6, 500, 'Tostitos Inc.');

-- --------------------------------------------------------

--
-- Table structure for table `registrar`
--

CREATE TABLE `registrar` (
  `ID` int(10) NOT NULL,
  `Id_producto` int(10) NOT NULL,
  `Id_empleado` int(10) NOT NULL,
  `FechaUA` date NOT NULL,
  `Observacion` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `registrar`
--

INSERT INTO `registrar` (`ID`, `Id_producto`, `Id_empleado`, `FechaUA`, `Observacion`) VALUES
(2, 5, 1, '2025-06-04', 'Registrado'),
(4, 7, 1, '2025-06-04', 'Registrado'),
(11, 13, 1, '2025-06-05', 'Registrado\r\n'),
(12, 15, 1, '2025-06-05', 'Registrado roto'),
(13, 17, 1, '2025-06-05', 'Registrado'),
(14, 20, 1, '2025-06-05', 'Se compraron demasiado');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categoria`
--
ALTER TABLE `categoria`
  ADD PRIMARY KEY (`Id_categoria`);

--
-- Indexes for table `empleado`
--
ALTER TABLE `empleado`
  ADD PRIMARY KEY (`Id_empleado`);

--
-- Indexes for table `producto`
--
ALTER TABLE `producto`
  ADD PRIMARY KEY (`Id_producto`),
  ADD KEY `Id_categoria` (`Id_categoria`);

--
-- Indexes for table `registrar`
--
ALTER TABLE `registrar`
  ADD PRIMARY KEY (`ID`),
  ADD KEY `Id_producto` (`Id_producto`),
  ADD KEY `Id_empleado` (`Id_empleado`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `registrar`
--
ALTER TABLE `registrar`
  MODIFY `ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `producto`
--
ALTER TABLE `producto`
  ADD CONSTRAINT `Id_categoria_producto` FOREIGN KEY (`Id_categoria`) REFERENCES `categoria` (`Id_categoria`) ON UPDATE CASCADE;

--
-- Constraints for table `registrar`
--
ALTER TABLE `registrar`
  ADD CONSTRAINT `Id_empleado_registrar` FOREIGN KEY (`Id_empleado`) REFERENCES `empleado` (`Id_empleado`) ON DELETE NO ACTION ON UPDATE CASCADE,
  ADD CONSTRAINT `Id_producto_registrar` FOREIGN KEY (`Id_producto`) REFERENCES `producto` (`Id_producto`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
