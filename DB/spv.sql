
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


-- Crear tablas base primero (sin foreign keys)
CREATE TABLE `admin` (
  `Codigo` varchar(70) COLLATE utf8_spanish2_ci NOT NULL,
  `Nombres` varchar(70) COLLATE utf8_spanish2_ci NOT NULL,
  `Apellidos` varchar(70) COLLATE utf8_spanish2_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish2_ci;

CREATE TABLE `docente` (
  `Codigo` varchar(70) COLLATE utf8_spanish2_ci NOT NULL,
  `Nombres` varchar(70) COLLATE utf8_spanish2_ci NOT NULL,
  `Apellidos` varchar(70) COLLATE utf8_spanish2_ci NOT NULL,
  `Email` varchar(70) COLLATE utf8_spanish2_ci NOT NULL,
  `Genero` varchar(15) COLLATE utf8_spanish2_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish2_ci;

CREATE TABLE `estudiante` (
  `Codigo` varchar(70) COLLATE utf8_spanish2_ci NOT NULL,
  `Nombres` varchar(70) COLLATE utf8_spanish2_ci NOT NULL,
  `Apellidos` varchar(70) COLLATE utf8_spanish2_ci NOT NULL,
  `Email` varchar(70) COLLATE utf8_spanish2_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish2_ci;

CREATE TABLE `clase` (
  `id` int(7) NOT NULL,
  `Video` text COLLATE utf8_spanish2_ci NOT NULL,
  `Fecha` date NOT NULL,
  `Titulo` varchar(535) COLLATE utf8_spanish2_ci NOT NULL,
  `Tutor` varchar(100) COLLATE utf8_spanish2_ci NOT NULL,
  `Descripcion` text COLLATE utf8_spanish2_ci NOT NULL,
  `Adjuntos` text COLLATE utf8_spanish2_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish2_ci;

CREATE TABLE `cuenta` (
  `id` int(7) NOT NULL,
  `Privilegio` int(1) NOT NULL,
  `Usuario` varchar(20) COLLATE utf8_spanish2_ci NOT NULL,
  `Clave` varchar(535) COLLATE utf8_spanish2_ci NOT NULL,
  `Tipo` varchar(20) COLLATE utf8_spanish2_ci NOT NULL,
  `Genero` varchar(15) COLLATE utf8_spanish2_ci NOT NULL,
  `Codigo` varchar(70) COLLATE utf8_spanish2_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish2_ci;

CREATE TABLE `comentarios` (
  `idc` int(17) NOT NULL,
  `id` int(7) NOT NULL,
  `Fecha` datetime NOT NULL,
  `Comentario` text COLLATE utf8_spanish2_ci NOT NULL,
  `Adjunto` varchar(150) COLLATE utf8_spanish2_ci NOT NULL,
  `Tipo` varchar(20) COLLATE utf8_spanish2_ci NOT NULL,
  `Codigo` varchar(70) COLLATE utf8_spanish2_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish2_ci;

-- Agregar PRIMARY KEYS a las tablas base
ALTER TABLE `admin`
  ADD PRIMARY KEY (`Codigo`);

ALTER TABLE `docente`
  ADD PRIMARY KEY (`Codigo`);

ALTER TABLE `estudiante`
  ADD PRIMARY KEY (`Codigo`);

ALTER TABLE `clase`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `cuenta`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `comentarios`
  ADD PRIMARY KEY (`idc`);

-- Configurar AUTO_INCREMENT
ALTER TABLE `clase`
  MODIFY `id` int(7) NOT NULL AUTO_INCREMENT;

ALTER TABLE `comentarios`
  MODIFY `idc` int(17) NOT NULL AUTO_INCREMENT;
  
ALTER TABLE `cuenta`
  MODIFY `id` int(7) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

-- Ahora crear tablas con FOREIGN KEYS (después de que existan las tablas referenciadas)
CREATE TABLE `tarea` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `Titulo` varchar(255) COLLATE utf8_spanish2_ci NOT NULL,
  `Descripcion` text COLLATE utf8_spanish2_ci NOT NULL,
  `FechaEntrega` date NOT NULL,
  `CodigoDocente` varchar(70) COLLATE utf8_spanish2_ci NOT NULL,
  `ClaseID` int(7) NOT NULL,
  `Adjuntos` text COLLATE utf8_spanish2_ci,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`CodigoDocente`) REFERENCES `docente`(`Codigo`) ON DELETE CASCADE,
  FOREIGN KEY (`ClaseID`) REFERENCES `clase`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish2_ci;

CREATE TABLE `entrega_tarea` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `TareaID` int(11) NOT NULL,
  `CodigoEstudiante` varchar(70) COLLATE utf8_spanish2_ci NOT NULL,
  `Archivo` varchar(255) COLLATE utf8_spanish2_ci,
  `FechaEntrega` datetime NOT NULL,
  `Calificacion` decimal(5,2) DEFAULT NULL,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`TareaID`) REFERENCES `tarea`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`CodigoEstudiante`) REFERENCES `estudiante`(`Codigo`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish2_ci;

CREATE TABLE `comentarios_tarea` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `TareaID` int(11) NOT NULL,
  `Codigo` varchar(70) COLLATE utf8_spanish2_ci NOT NULL,
  `Comentario` text COLLATE utf8_spanish2_ci NOT NULL,
  `Fecha` datetime NOT NULL,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`TareaID`) REFERENCES `tarea`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish2_ci;

-- Insertar datos
INSERT INTO `admin` (`Codigo`, `Nombres`, `Apellidos`) VALUES
('AC87720821', 'Administrador', 'Principal');

INSERT INTO `cuenta` (`id`, `Privilegio`, `Usuario`, `Clave`, `Tipo`, `Genero`, `Codigo`) VALUES
(1, 1, 'Administrador', 'NXVlQVZFeTRBV3pTL1R5WEFGY2dMdz09', 'Administrador', 'Masculino', 'AC87720821');

COMMIT;