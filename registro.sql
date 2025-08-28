-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 25-08-2025 a las 17:15:46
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
-- Base de datos: `registro`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `asistencia_evento`
--

CREATE TABLE `asistencia_evento` (
  `id` int(11) NOT NULL,
  `cod_evento` varchar(50) DEFAULT NULL,
  `id_user` int(11) DEFAULT NULL,
  `docente_registro` int(11) DEFAULT NULL,
  `asistio` tinyint(1) DEFAULT 1,
  `fecha_registro` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ciudad`
--

CREATE TABLE `ciudad` (
  `cod_ciudad` varchar(2) NOT NULL,
  `descripcion` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `ciudad`
--

INSERT INTO `ciudad` (`cod_ciudad`, `descripcion`) VALUES
('BA', 'Barranquilla'),
('BO', 'Bogotá'),
('CA', 'Cali'),
('CU', 'Cúcuta'),
('ME', 'Medellín');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `entrada_institucion`
--

CREATE TABLE `entrada_institucion` (
  `id` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `fecha_entrada` date NOT NULL,
  `hora_entrada` time NOT NULL,
  `jornada` enum('mañana','tarde') NOT NULL,
  `tipo_entrada` enum('normal','tardanza','ausente') DEFAULT 'normal',
  `observaciones` text DEFAULT NULL,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `evento`
--

CREATE TABLE `evento` (
  `cod_evento` varchar(6) NOT NULL,
  `foto_evento` varchar(150) DEFAULT NULL,
  `nom_evento` varchar(50) DEFAULT NULL,
  `descripcion` varchar(70) DEFAULT NULL,
  `duracion` varchar(20) DEFAULT NULL,
  `fecha_inicio` date DEFAULT NULL,
  `fecha_final` date DEFAULT NULL,
  `hora` time(4) DEFAULT NULL,
  `aforo_max` int(3) DEFAULT NULL,
  `ubicacion` varchar(30) DEFAULT NULL,
  `qr` varchar(100) DEFAULT NULL,
  `tipo_jornada` varchar(6) DEFAULT NULL,
  `materia` varchar(2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `evento`
--

INSERT INTO `evento` (`cod_evento`, `foto_evento`, `nom_evento`, `descripcion`, `duracion`, `fecha_inicio`, `fecha_final`, `hora`, `aforo_max`, `ubicacion`, `qr`, `tipo_jornada`, `materia`) VALUES
('EVT001', '', 'Olimpiadas Matemáticas', 'Competencia de resolución de problemas', '4 horas', '2023-11-15', '2023-11-15', '08:00:00.0000', 100, 'Auditorio Principal', '../uploads/qr/eventos/evento_EVT001_Olimpiadas_Matem__ticas.png', 'MAÑANA', 'MA'),
('EVT002', NULL, 'Feria Científica', 'Exposición de proyectos científicos', '6 horas', '2023-11-20', '2023-11-20', '10:00:00.0000', 150, 'Cancha Deportiva', '../uploads/qr/eventos/evento_EVT002_Feria_Cient__fica.png', 'TARDE', 'CI'),
('EVT003', NULL, 'Taller de Historia', 'Charla sobre historia colonial', '2 horas', '2023-11-25', '2023-11-25', '15:00:00.0000', 50, 'Sala de Conferencias', '../uploads/qr/eventos/evento_EVT003_Taller_de_Historia.png', 'TARDE', 'HI');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `grado`
--

CREATE TABLE `grado` (
  `cod_grado` int(2) NOT NULL,
  `descripcion` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `grado`
--

INSERT INTO `grado` (`cod_grado`, `descripcion`) VALUES
(61, 'Sexto 1'),
(62, 'Sexto 2'),
(63, 'Sexto 3'),
(64, 'Sexto 4'),
(65, 'Sexto 5'),
(71, 'Séptimo 1'),
(72, 'Séptimo 2'),
(73, 'Séptimo 3'),
(74, 'Séptimo 4'),
(75, 'Séptimo 5'),
(81, 'Octavo 1'),
(82, 'Octavo 2'),
(83, 'Octavo 3'),
(84, 'Octavo 4'),
(85, 'Octavo 5'),
(91, 'Noveno 1'),
(92, 'Noveno 2'),
(93, 'Noveno 3'),
(94, 'Noveno 4'),
(95, 'Noveno 5'),
(101, 'Décimo 1'),
(102, 'Décimo 2'),
(103, 'Décimo 3'),
(104, 'Décimo 4'),
(105, 'Décimo 5'),
(111, 'Undécimo 1'),
(112, 'Undécimo 2'),
(113, 'Undécimo 3'),
(114, 'Undécimo 4'),
(115, 'Undécimo 5');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `materias`
--

CREATE TABLE `materias` (
  `cod_categoria` varchar(2) NOT NULL,
  `descripcion` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `materias`
--

INSERT INTO `materias` (`cod_categoria`, `descripcion`) VALUES
('CI', 'Ciencias'),
('ES', 'Español'),
('FC', 'Fifa'),
('HI', 'Historia'),
('IN', 'Inglés'),
('MA', 'Matemáticas');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `mensajes_contacto`
--

CREATE TABLE `mensajes_contacto` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `asunto` varchar(100) NOT NULL,
  `mensaje` text NOT NULL,
  `fecha_envio` timestamp NOT NULL DEFAULT current_timestamp(),
  `estado` enum('nuevo','leido','respondido','archivado') DEFAULT 'nuevo',
  `respuesta` text DEFAULT NULL,
  `fecha_respuesta` timestamp NULL DEFAULT NULL,
  `respondido_por` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `participante`
--

CREATE TABLE `participante` (
  `id_user` int(10) NOT NULL,
  `cod_evento` varchar(6) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `persona`
--

CREATE TABLE `persona` (
  `id_user` int(10) NOT NULL,
  `foto_persona` varchar(150) DEFAULT NULL,
  `nom_user` varchar(150) DEFAULT NULL,
  `ciudad` varchar(2) DEFAULT NULL,
  `telef_user` int(9) DEFAULT NULL,
  `correo_user` varchar(30) DEFAULT NULL,
  `contrasena_user` varchar(10) DEFAULT NULL,
  `cod_grado` int(2) DEFAULT NULL,
  `grupo` int(1) DEFAULT NULL,
  `cc_acudiente` int(10) DEFAULT NULL,
  `nom_acudiente` varchar(50) DEFAULT NULL,
  `telef_acudiente` int(10) DEFAULT NULL,
  `telef_acudiente_dos` int(10) DEFAULT NULL,
  `correo_acudiente` varchar(50) DEFAULT NULL,
  `tipo_persona` varchar(3) DEFAULT NULL,
  `fecha_creacion` datetime DEFAULT NULL,
  `fecha_edicion` datetime DEFAULT NULL,
  `codigo_qr` varchar(255) DEFAULT NULL,
  `grupo_asignado` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `persona`
--

INSERT INTO `persona` (`id_user`, `foto_persona`, `nom_user`, `ciudad`, `telef_user`, `correo_user`, `contrasena_user`, `cod_grado`, `grupo`, `cc_acudiente`, `nom_acudiente`, `telef_acudiente`, `telef_acudiente_dos`, `correo_acudiente`, `tipo_persona`, `fecha_creacion`, `fecha_edicion`, `codigo_qr`, `grupo_asignado`) VALUES
(1, 'http://localhost/img/juan.jpg', 'Juan Pérez', 'BO', 311111111, 'juan@mail.com', 'est123', 61, 1, 100, 'María Rodríguez', 312345678, 300111111, 'maria@mail.com', 'EST', '2025-07-28 08:30:33', '2025-07-27 18:24:18', 'uploads/qr/personas/sexto1/persona_1_20250728015157.png', NULL),
(2, NULL, 'Sofía Gómez', 'ME', 322222222, 'sofia@mail.com', 'est456', 62, 2, 101, 'Carlos Gómez', 315555555, 300222222, 'carlos@mail.com', 'EST', NULL, NULL, '../uploads/qr/personas/persona_2_Sof__a_G__mez.png', NULL),
(3, NULL, 'Miguel Ruiz', 'CA', 333333333, 'miguel@mail.com', 'est789', 63, 3, 102, 'Laura Pérez', 318888888, 300333333, 'laura@mail.com', 'EST', NULL, NULL, 'uploads/qr/personas/sexto3/persona_3_20250728015159.png', NULL),
(4, NULL, 'Valentina Castro', 'BA', 344444444, 'valentina@mail.com', 'est012', 64, 4, 103, 'Pedro Martínez', 320111111, 300444444, 'pedro@mail.com', 'EST', NULL, NULL, 'uploads/qr/personas/sexto4/persona_4_20250728015200.png', NULL),
(5, NULL, 'Andrés Morales', 'CU', 355555555, 'andres@mail.com', 'est345', 65, 5, 104, 'Ana López', 322222222, 300555555, 'ana@mail.com', 'EST', NULL, NULL, 'uploads/qr/personas/sexto5/persona_5_20250728015201.png', NULL),
(6, NULL, 'Isabella Martínez', 'ME', 366666666, 'isabella@mail.com', 'est678', 71, 1, 105, 'Roberto Castro', 325555555, 300666666, 'roberto@mail.com', 'EST', '2025-08-24 22:40:07', NULL, NULL, NULL),
(7, NULL, 'Diego Ramírez', 'BO', 377777777, 'diego@mail.com', 'est901', 72, 2, 106, 'Carmen Ruiz', 328888888, 300777777, 'carmen@mail.com', 'EST', '2025-08-24 22:40:07', NULL, NULL, NULL),
(8, NULL, 'Camila Torres', 'CA', 388888888, 'camila@mail.com', 'est234', 81, 1, 107, 'Fernando López', 321111111, 300888888, 'fernando@mail.com', 'EST', '2025-08-24 22:40:07', NULL, NULL, NULL),
(9, NULL, 'Santiago Herrera', 'BA', 399999999, 'santiago@mail.com', 'est567', 82, 2, 108, 'Gloria Mendoza', 324444444, 300999999, 'gloria@mail.com', 'EST', '2025-08-24 22:40:07', NULL, NULL, NULL),
(10, NULL, 'Mariana Vargas', 'CU', 310101010, 'mariana@mail.com', 'est890', 91, 1, 109, 'Javier Moreno', 327777777, 301010101, 'javier@mail.com', 'EST', '2025-08-24 22:40:07', NULL, NULL, NULL),
(11, NULL, 'Alejandro Cruz', 'ME', 321212121, 'alejandro@mail.com', 'est123', 92, 2, 110, 'Patricia Silva', 330000000, 302121212, 'patricia@mail.com', 'EST', '2025-08-24 22:40:07', NULL, NULL, NULL),
(12, NULL, 'Valeria Jiménez', 'BO', 332323232, 'valeria@mail.com', 'est456', 101, 1, 111, 'Miguel Ángel Ramos', 333333334, 303232323, 'miguel@mail.com', 'EST', '2025-08-24 22:40:07', NULL, NULL, NULL),
(13, NULL, 'Sebastián Flores', 'CA', 343434343, 'sebastian@mail.com', 'est789', 102, 2, 112, 'Lucía Guerrero', 336666666, 304343434, 'lucia@mail.com', 'EST', '2025-08-24 22:40:07', NULL, NULL, NULL),
(14, NULL, 'Natalia Rojas', 'BA', 354545454, 'natalia@mail.com', 'est012', 111, 1, 113, 'Andrés Vega', 339999999, 305454545, 'andres@mail.com', 'EST', '2025-08-24 22:40:07', NULL, NULL, NULL),
(15, NULL, 'Mateo Sánchez', 'CU', 365656565, 'mateo@mail.com', 'est345', 112, 2, 114, 'Elena Castillo', 342222222, 306565656, 'elena@mail.com', 'EST', '2025-08-24 22:40:07', NULL, NULL, NULL),
(100, NULL, 'María Rodríguez', 'BO', 312345678, 'pass123', 'pass123', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-07-27 17:49:38', NULL, '../uploads/qr/personas/persona_100_Mar__a_Rodr__guez.png', NULL),
(102, NULL, 'Laura Pérez', 'CA', 318888888, NULL, 'pass789', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', NULL, NULL, '../uploads/qr/personas/persona_102_Laura_P__rez.png', NULL),
(103, NULL, 'Pedro Martínez', 'BA', 320111111, NULL, 'pass000', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', NULL, NULL, '../uploads/qr/personas/persona_103_Pedro_Mart__nez.png', NULL),
(104, NULL, 'Ana López', 'CU', 322222222, NULL, 'pass111', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', NULL, NULL, '../uploads/qr/personas/persona_104_Ana_L__pez.png', NULL),
(105, NULL, 'Roberto Castro', 'ME', 325555555, 'roberto@mail.com', 'acu105', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:40:07', NULL, NULL, NULL),
(106, NULL, 'Carmen Ruiz', 'BO', 328888888, 'carmen@mail.com', 'acu106', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:40:07', NULL, NULL, NULL),
(107, NULL, 'Fernando López', 'CA', 321111111, 'fernando@mail.com', 'acu107', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:40:07', NULL, NULL, NULL),
(108, NULL, 'Gloria Mendoza', 'BA', 324444444, 'gloria@mail.com', 'acu108', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:40:07', NULL, NULL, NULL),
(109, NULL, 'Javier Moreno', 'CU', 327777777, 'javier@mail.com', 'acu109', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:40:07', NULL, NULL, NULL),
(110, NULL, 'Patricia Silva', 'ME', 330000000, 'patricia@mail.com', 'acu110', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:40:07', NULL, NULL, NULL),
(111, NULL, 'Miguel Ángel Ramos', 'BO', 333333334, 'miguel@mail.com', 'acu111', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:40:07', NULL, NULL, NULL),
(112, NULL, 'Lucía Guerrero', 'CA', 336666666, 'lucia@mail.com', 'acu112', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:40:07', NULL, NULL, NULL),
(113, NULL, 'Andrés Vega', 'BA', 339999999, 'andres@mail.com', 'acu113', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:40:07', NULL, NULL, NULL),
(114, NULL, 'Elena Castillo', 'CU', 342222222, 'elena@mail.com', 'acu114', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:40:07', NULL, NULL, NULL),
(200, NULL, 'Profesor Carlos', 'BO', 366666666, 'carlos@escuela.com', 'doc123', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'DOC', '2025-07-27 17:42:04', NULL, '../uploads/qr/personas/persona_200_Profesor_Carlos.png', NULL),
(201, NULL, 'Profesora Ana', 'ME', 377777777, 'ana@escuela.com', 'doc456', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'DOC', NULL, NULL, '../uploads/qr/personas/persona_201_Profesora_Ana.png', NULL),
(202, NULL, 'Profesor Luis', 'CA', 388888888, 'luis@escuela.com', 'doc789', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'DOC', '2025-07-27 18:55:54', NULL, '../uploads/qr/personas/persona_202_Profesor_Luis.png', NULL),
(300, NULL, 'Admin Pedro', 'BO', 399999999, 'pedro@escuela.com', 'adm123', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ADM', '2025-07-28 08:27:38', NULL, '../uploads/qr/personas/persona_300_Admin_Pedro.png', NULL),
(301, NULL, 'Admin Laura', 'ME', 310000000, 'laura@escuela.com', 'adm456', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ADM', NULL, NULL, '../uploads/qr/personas/persona_301_Admin_Laura.png', NULL),
(1000, NULL, 'Administrador Test', NULL, NULL, 'admin@test.com', '123456', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ADM', NULL, NULL, '../uploads/qr/personas/persona_1000_Administrador_Test.png', NULL),
(1001, NULL, 'Docente Test', NULL, NULL, 'docente@test.com', '123456', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'DOC', NULL, NULL, '../uploads/qr/personas/persona_1001_Docente_Test.png', NULL),
(1002, NULL, 'Estudiante Test', NULL, NULL, 'estudiante@test.com', '123456', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'EST', NULL, NULL, '../uploads/qr/personas/persona_1002_Estudiante_Test.png', NULL),
(1003, NULL, 'Acudiente Test', NULL, NULL, 'acudiente@test.com', '123456', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', NULL, NULL, '../uploads/qr/personas/persona_1003_Acudiente_Test.png', NULL),
(1050, NULL, 'Roberto Castro Méndez', 'ME', 325555550, 'roberto1050@mail.com', 'acu1050', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, NULL, NULL),
(1051, NULL, 'Carmen Ruiz López', 'BO', 325555551, 'carmen1051@mail.com', 'acu1051', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, NULL, NULL),
(1052, NULL, 'Fernando López Silva', 'CA', 325555552, 'fernando1052@mail.com', 'acu1052', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, NULL, NULL),
(1053, NULL, 'Gloria Mendoza Torres', 'BA', 325555553, 'gloria1053@mail.com', 'acu1053', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, NULL, NULL),
(1054, NULL, 'Javier Moreno Cruz', 'CU', 325555554, 'javier1054@mail.com', 'acu1054', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, NULL, NULL),
(1055, NULL, 'Patricia Silva Vega', 'ME', 325555555, 'patricia1055@mail.com', 'acu1055', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, NULL, NULL),
(1056, NULL, 'Miguel Ramos Jiménez', 'BO', 325555556, 'miguel1056@mail.com', 'acu1056', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, NULL, NULL),
(1057, NULL, 'Lucía Guerrero Rojas', 'CA', 325555557, 'lucia1057@mail.com', 'acu1057', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, NULL, NULL),
(1058, NULL, 'Andrés Vega Sánchez', 'BA', 325555558, 'andres1058@mail.com', 'acu1058', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, NULL, NULL),
(1059, NULL, 'Elena Castillo Herrera', 'CU', 325555559, 'elena1059@mail.com', 'acu1059', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, NULL, NULL),
(1060, NULL, 'Carlos Vargas Morales', 'ME', 325555560, 'carlos1060@mail.com', 'acu1060', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, NULL, NULL),
(1061, NULL, 'Diana Flores Ramírez', 'BO', 325555561, 'diana1061@mail.com', 'acu1061', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, NULL, NULL),
(1062, NULL, 'Ricardo Martínez Ruiz', 'CA', 325555562, 'ricardo1062@mail.com', 'acu1062', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, NULL, NULL),
(1063, NULL, 'Sofía Delgado Castro', 'BA', 325555563, 'sofia1063@mail.com', 'acu1063', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, NULL, NULL),
(1064, NULL, 'Alejandro Peña Gómez', 'CU', 325555564, 'alejandro1064@mail.com', 'acu1064', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, NULL, NULL),
(1065, NULL, 'Margarita Ortiz Díaz', 'ME', 325555565, 'margarita1065@mail.com', 'acu1065', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, NULL, NULL),
(1066, NULL, 'Jorge Acosta León', 'BO', 325555566, 'jorge1066@mail.com', 'acu1066', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, NULL, NULL),
(1067, NULL, 'Claudia Muñoz Torres', 'CA', 325555567, 'claudia1067@mail.com', 'acu1067', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, NULL, NULL),
(1068, NULL, 'Pablo Moreno Silva', 'BA', 325555568, 'pablo1068@mail.com', 'acu1068', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, NULL, NULL),
(1069, NULL, 'Beatriz Rivera Cruz', 'CU', 325555569, 'beatriz1069@mail.com', 'acu1069', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, NULL, NULL),
(1070, NULL, 'Mauricio García López', 'ME', 325555570, 'mauricio1070@mail.com', 'acu1070', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, NULL, NULL),
(1071, NULL, 'Esperanza Ruiz Vega', 'BO', 325555571, 'esperanza1071@mail.com', 'acu1071', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, NULL, NULL),
(1072, NULL, 'Alberto Mendoza Silva', 'CA', 325555572, 'alberto1072@mail.com', 'acu1072', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, NULL, NULL),
(1073, NULL, 'Liliana Castro Torres', 'BA', 325555573, 'liliana1073@mail.com', 'acu1073', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, NULL, NULL),
(1074, NULL, 'Hernán Jiménez Rojas', 'CU', 325555574, 'hernan1074@mail.com', 'acu1074', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, NULL, NULL),
(1075, NULL, 'Mónica Sánchez Cruz', 'ME', 325555575, 'monica1075@mail.com', 'acu1075', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, NULL, NULL),
(1076, NULL, 'Gonzalo Herrera Díaz', 'BO', 325555576, 'gonzalo1076@mail.com', 'acu1076', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, NULL, NULL),
(1077, NULL, 'Amparo Vargas León', 'CA', 325555577, 'amparo1077@mail.com', 'acu1077', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, NULL, NULL),
(1078, NULL, 'Guillermo Torres Morales', 'BA', 325555578, 'guillermo1078@mail.com', 'acu1078', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, NULL, NULL),
(1079, NULL, 'Rosa Delgado Gómez', 'CU', 325555579, 'rosa1079@mail.com', 'acu1079', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, NULL, NULL),
(1080, NULL, 'Enrique Flores Ruiz', 'ME', 325555580, 'enrique1080@mail.com', 'acu1080', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, NULL, NULL),
(1081, NULL, 'Teresa Martínez Silva', 'BO', 325555581, 'teresa1081@mail.com', 'acu1081', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, NULL, NULL),
(1082, NULL, 'Raúl Peña Castro', 'CA', 325555582, 'raul1082@mail.com', 'acu1082', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, NULL, NULL),
(1083, NULL, 'Graciela Ortiz Torres', 'BA', 325555583, 'graciela1083@mail.com', 'acu1083', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, NULL, NULL),
(1084, NULL, 'Francisco Acosta Vega', 'CU', 325555584, 'francisco1084@mail.com', 'acu1084', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, NULL, NULL),
(1085, NULL, 'Clemencia Muñoz López', 'ME', 325555585, 'clemencia1085@mail.com', 'acu1085', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, NULL, NULL),
(1086, NULL, 'Óscar Rivera Díaz', 'BO', 325555586, 'oscar1086@mail.com', 'acu1086', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, NULL, NULL),
(1087, NULL, 'Marlene García Cruz', 'CA', 325555587, 'marlene1087@mail.com', 'acu1087', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, NULL, NULL),
(1088, NULL, 'Armando Moreno León', 'BA', 325555588, 'armando1088@mail.com', 'acu1088', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, NULL, NULL),
(1089, NULL, 'Blanca Ruiz Morales', 'CU', 325555589, 'blanca1089@mail.com', 'acu1089', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, NULL, NULL),
(1090, NULL, 'Rodrigo Mendoza Gómez', 'ME', 325555590, 'rodrigo1090@mail.com', 'acu1090', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, NULL, NULL),
(1091, NULL, 'Gladys Castro Silva', 'BO', 325555591, 'gladys1091@mail.com', 'acu1091', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, NULL, NULL),
(1092, NULL, 'Humberto Jiménez Torres', 'CA', 325555592, 'humberto1092@mail.com', 'acu1092', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, NULL, NULL),
(1093, NULL, 'Cecilia Sánchez Rojas', 'BA', 325555593, 'cecilia1093@mail.com', 'acu1093', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, NULL, NULL),
(1094, NULL, 'Ignacio Herrera Cruz', 'CU', 325555594, 'ignacio1094@mail.com', 'acu1094', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, NULL, NULL),
(1095, NULL, 'Miriam Vargas Díaz', 'ME', 325555595, 'miriam1095@mail.com', 'acu1095', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, NULL, NULL),
(1096, NULL, 'Julio Torres León', 'BO', 325555596, 'julio1096@mail.com', 'acu1096', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, NULL, NULL),
(1097, NULL, 'Pilar Delgado Morales', 'CA', 325555597, 'pilar1097@mail.com', 'acu1097', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, NULL, NULL),
(1098, NULL, 'Esteban Flores Gómez', 'BA', 325555598, 'esteban1098@mail.com', 'acu1098', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, NULL, NULL),
(1099, NULL, 'Dolores Martínez Ruiz', 'CU', 325555599, 'dolores1099@mail.com', 'acu1099', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, NULL, NULL),
(1100, NULL, 'Víctor Peña Silva', 'ME', 325555600, 'victor1100@mail.com', 'acu1100', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, NULL, NULL),
(1101, NULL, 'Yolanda Ortiz Castro', 'BO', 325555601, 'yolanda1101@mail.com', 'acu1101', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, NULL, NULL),
(1102, NULL, 'Édgar Acosta Torres', 'CA', 325555602, 'edgar1102@mail.com', 'acu1102', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, NULL, NULL),
(1103, NULL, 'Norma Muñoz Vega', 'BA', 325555603, 'norma1103@mail.com', 'acu1103', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, NULL, NULL),
(1104, NULL, 'Arturo Rivera López', 'CU', 325555604, 'arturo1104@mail.com', 'acu1104', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, NULL, NULL),
(1105, NULL, 'Estela García Díaz', 'ME', 325555605, 'estela1105@mail.com', 'acu1105', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, NULL, NULL),
(1106, NULL, 'Rubén Moreno Cruz', 'BO', 325555606, 'ruben1106@mail.com', 'acu1106', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, NULL, NULL),
(1107, NULL, 'Carmen Ruiz León', 'CA', 325555607, 'carmen1107@mail.com', 'acu1107', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, NULL, NULL),
(1108, NULL, 'Manuel Mendoza Morales', 'BA', 325555608, 'manuel1108@mail.com', 'acu1108', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, NULL, NULL),
(1109, NULL, 'Leticia Castro Gómez', 'CU', 325555609, 'leticia1109@mail.com', 'acu1109', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, NULL, NULL),
(1110, NULL, 'Jaime Jiménez Ruiz', 'ME', 325555610, 'jaime1110@mail.com', 'acu1110', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, NULL, NULL),
(1111, NULL, 'Alicia Sánchez Silva', 'BO', 325555611, 'alicia1111@mail.com', 'acu1111', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, NULL, NULL),
(1112, NULL, 'Roberto Herrera Castro', 'CA', 325555612, 'roberto1112@mail.com', 'acu1112', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, NULL, NULL),
(1113, NULL, 'Isabel Vargas Torres', 'BA', 325555613, 'isabel1113@mail.com', 'acu1113', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, NULL, NULL),
(1114, NULL, 'Sergio Torres Rojas', 'CU', 325555614, 'sergio1114@mail.com', 'acu1114', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, NULL, NULL),
(1115, NULL, 'Marina Delgado Cruz', 'ME', 325555615, 'marina1115@mail.com', 'acu1115', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, NULL, NULL),
(1116, NULL, 'Gustavo Flores Díaz', 'BO', 325555616, 'gustavo1116@mail.com', 'acu1116', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, NULL, NULL),
(1117, NULL, 'Silvia Martínez León', 'CA', 325555617, 'silvia1117@mail.com', 'acu1117', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, NULL, NULL),
(1118, NULL, 'Álvaro Peña Morales', 'BA', 325555618, 'alvaro1118@mail.com', 'acu1118', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, NULL, NULL),
(1119, NULL, 'Consuelo Ortiz Gómez', 'CU', 325555619, 'consuelo1119@mail.com', 'acu1119', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, NULL, NULL),
(1120, NULL, 'Efraín Acosta Ruiz', 'ME', 325555620, 'efrain1120@mail.com', 'acu1120', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, NULL, NULL),
(1121, NULL, 'Luz Muñoz Silva', 'BO', 325555621, 'luz1121@mail.com', 'acu1121', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, NULL, NULL),
(1122, NULL, 'Horacio Rivera Castro', 'CA', 325555622, 'horacio1122@mail.com', 'acu1122', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, NULL, NULL),
(1123, NULL, 'Elvira García Torres', 'BA', 325555623, 'elvira1123@mail.com', 'acu1123', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, NULL, NULL),
(1124, NULL, 'Aurelio Moreno Vega', 'CU', 325555624, 'aurelio1124@mail.com', 'acu1124', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, NULL, NULL),
(1125, NULL, 'Dora Ruiz López', 'ME', 325555625, 'dora1125@mail.com', 'acu1125', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, NULL, NULL),
(1126, NULL, 'Patricio Mendoza Díaz', 'BO', 325555626, 'patricio1126@mail.com', 'acu1126', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, NULL, NULL),
(1127, NULL, 'Remedios Castro Cruz', 'CA', 325555627, 'remedios1127@mail.com', 'acu1127', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, NULL, NULL),
(1128, NULL, 'Leopoldo Jiménez León', 'BA', 325555628, 'leopoldo1128@mail.com', 'acu1128', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, NULL, NULL),
(1129, NULL, 'Encarnación Sánchez Morales', 'CU', 325555629, 'encarnacion1129@mail.com', 'acu1129', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, NULL, NULL),
(1130, NULL, 'Emilio Herrera Gómez', 'ME', 325555630, 'emilio1130@mail.com', 'acu1130', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, NULL, NULL),
(1131, NULL, 'Flor Vargas Ruiz', 'BO', 325555631, 'flor1131@mail.com', 'acu1131', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, NULL, NULL),
(1132, NULL, 'Nicolás Torres Silva', 'CA', 325555632, 'nicolas1132@mail.com', 'acu1132', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, NULL, NULL),
(1133, NULL, 'Soledad Delgado Castro', 'BA', 325555633, 'soledad1133@mail.com', 'acu1133', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, NULL, NULL),
(1134, NULL, 'Tomás Flores Torres', 'CU', 325555634, 'tomas1134@mail.com', 'acu1134', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, NULL, NULL),
(1135, NULL, 'Angelina Martínez Rojas', 'ME', 325555635, 'angelina1135@mail.com', 'acu1135', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, NULL, NULL),
(1136, NULL, 'Benito Peña Cruz', 'BO', 325555636, 'benito1136@mail.com', 'acu1136', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, NULL, NULL),
(1137, NULL, 'Esperanza Ortiz Díaz', 'CA', 325555637, 'esperanza1137@mail.com', 'acu1137', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, NULL, NULL),
(1138, NULL, 'Florencio Acosta León', 'BA', 325555638, 'florencio1138@mail.com', 'acu1138', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, NULL, NULL),
(1139, NULL, 'Remedios Muñoz Morales', 'CU', 325555639, 'remedios1139@mail.com', 'acu1139', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, NULL, NULL),
(1140, NULL, 'Gaspar Rivera Gómez', 'ME', 325555640, 'gaspar1140@mail.com', 'acu1140', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, NULL, NULL),
(1141, NULL, 'Rosario García Ruiz', 'BO', 325555641, 'rosario1141@mail.com', 'acu1141', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, NULL, NULL),
(1142, NULL, 'Leandro Moreno Silva', 'CA', 325555642, 'leandro1142@mail.com', 'acu1142', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, NULL, NULL),
(1143, NULL, 'Perfecta Ruiz Castro', 'BA', 325555643, 'perfecta1143@mail.com', 'acu1143', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, NULL, NULL),
(1144, NULL, 'Teodoro Mendoza Torres', 'CU', 325555644, 'teodoro1144@mail.com', 'acu1144', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, NULL, NULL),
(1145, NULL, 'Casimira Castro Vega', 'ME', 325555645, 'casimira1145@mail.com', 'acu1145', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, NULL, NULL),
(1146, NULL, 'Plácido Jiménez López', 'BO', 325555646, 'placido1146@mail.com', 'acu1146', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, NULL, NULL),
(1147, NULL, 'Visitación Sánchez Díaz', 'CA', 325555647, 'visitacion1147@mail.com', 'acu1147', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, NULL, NULL),
(1148, NULL, 'Crisanto Herrera Cruz', 'BA', 325555648, 'crisanto1148@mail.com', 'acu1148', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, NULL, NULL),
(1149, NULL, 'Primitiva Vargas León', 'CU', 325555649, 'primitiva1149@mail.com', 'acu1149', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, NULL, NULL),
(1150, NULL, 'Ana Sofía García', 'ME', 310000001, 'anasofia@mail.com', 'est001', 61, 1, 1050, 'Roberto Castro Méndez', 325555550, 310000001, 'roberto1050@mail.com', 'EST', '2025-08-24 23:05:37', NULL, NULL, NULL),
(1151, NULL, 'Carlos Eduardo López', 'BO', 310000002, 'carloseduardo@mail.com', 'est002', 61, 1, 1051, 'Carmen Ruiz López', 325555551, 310000002, 'carmen1051@mail.com', 'EST', '2025-08-24 23:05:37', NULL, NULL, NULL),
(1169, NULL, 'Emilio Cruz', 'CU', 310000020, 'emilio@mail.com', 'est020', 65, 5, 1069, 'Beatriz Rivera Cruz', 325555569, 310000020, 'beatriz1069@mail.com', 'EST', '2025-08-24 23:05:37', NULL, NULL, NULL),
(1170, NULL, 'Lucía López', 'ME', 310000021, 'lucia@mail.com', 'est021', 71, 1, 1070, 'Mauricio García López', 325555570, 310000021, 'mauricio1070@mail.com', 'EST', '2025-08-24 23:05:37', NULL, NULL, NULL),
(1189, NULL, 'Gonzalo Morales', 'CU', 310000040, 'gonzalo@mail.com', 'est040', 75, 5, 1089, 'Blanca Ruiz Morales', 325555589, 310000040, 'blanca1089@mail.com', 'EST', '2025-08-24 23:05:37', NULL, NULL, NULL),
(1190, NULL, 'Elena Gómez', 'ME', 310000041, 'elena@mail.com', 'est041', 81, 1, 1090, 'Rodrigo Mendoza Gómez', 325555590, 310000041, 'rodrigo1090@mail.com', 'EST', '2025-08-24 23:05:37', NULL, NULL, NULL),
(1209, NULL, 'Crisanto Gómez', 'CU', 310000060, 'crisanto@mail.com', 'est060', 85, 5, 1109, 'Leticia Castro Gómez', 325555609, 310000060, 'leticia1109@mail.com', 'EST', '2025-08-24 23:05:37', NULL, NULL, NULL),
(1210, NULL, 'Remedios Ruiz', 'ME', 310000061, 'remedios@mail.com', 'est061', 91, 1, 1110, 'Jaime Jiménez Ruiz', 325555610, 310000061, 'jaime1110@mail.com', 'EST', '2025-08-24 23:05:37', NULL, NULL, NULL),
(1229, NULL, 'Casimiro Morales', 'CU', 310000080, 'casimiro@mail.com', 'est080', 95, 5, 1129, 'Encarnación Sánchez Morales', 325555629, 310000080, 'encarnacion1129@mail.com', 'EST', '2025-08-24 23:05:37', NULL, NULL, NULL),
(1230, NULL, 'Teodora Gómez', 'ME', 310000081, 'teodora@mail.com', 'est081', 101, 1, 1130, 'Emilio Herrera Gómez', 325555630, 310000081, 'emilio1130@mail.com', 'EST', '2025-08-24 23:05:37', NULL, NULL, NULL),
(1249, NULL, 'Casimiro León', 'CU', 310000100, 'casimiroleon@mail.com', 'est100', 105, 5, 1149, 'Primitiva Vargas León', 325555649, 310000100, 'primitiva1149@mail.com', 'EST', '2025-08-24 23:05:37', NULL, NULL, NULL),
(1250, NULL, 'Felipe Silva', 'ME', 310000101, 'felipe@mail.com', 'est101', 111, 1, 2050, 'Escolástico Rivera Méndez', 325555650, 310000101, 'escolastico2050@mail.com', 'EST', '2025-08-24 23:05:37', NULL, NULL, NULL),
(1251, NULL, 'Gabriela López', 'BO', 310000102, 'gabriela@mail.com', 'est102', 111, 1, 2051, 'Esperanza García López', 325555651, 310000102, 'esperanza2051@mail.com', 'EST', '2025-08-24 23:05:37', NULL, NULL, NULL),
(1252, NULL, 'Gertrudis Silva', 'CA', 310000103, 'gertrudis@mail.com', 'est103', 111, 1, 2052, 'Feliciano López Silva', 325555652, 310000103, 'feliciano2052@mail.com', 'EST', '2025-08-24 23:05:37', NULL, NULL, NULL),
(1253, NULL, 'Hipólito Torres', 'BA', 310000104, 'hipolito@mail.com', 'est104', 111, 1, 2053, 'Gertrudis Mendoza Torres', 325555653, 310000104, 'gertrudis2053@mail.com', 'EST', '2025-08-24 23:05:37', NULL, NULL, NULL),
(1254, NULL, 'Inmaculada Cruz', 'CU', 310000105, 'inmaculada@mail.com', 'est105', 112, 2, 2054, 'Hipólito Moreno Cruz', 325555654, 310000105, 'hipolito2054@mail.com', 'EST', '2025-08-24 23:05:37', NULL, NULL, NULL),
(1255, NULL, 'Jacinto Vega', 'ME', 310000106, 'jacinto@mail.com', 'est106', 112, 2, 2055, 'Inmaculada Silva Vega', 325555655, 310000106, 'inmaculada2055@mail.com', 'EST', '2025-08-24 23:05:37', NULL, NULL, NULL),
(1256, NULL, 'Librada Jiménez', 'BO', 310000107, 'librada@mail.com', 'est107', 112, 2, 2056, 'Jacinto Ramos Jiménez', 325555656, 310000107, 'jacinto2056@mail.com', 'EST', '2025-08-24 23:05:37', NULL, NULL, NULL),
(1257, NULL, 'Modesto Rojas', 'CA', 310000108, 'modesto@mail.com', 'est108', 112, 2, 2057, 'Librada Guerrero Rojas', 325555657, 310000108, 'librada2057@mail.com', 'EST', '2025-08-24 23:05:37', NULL, NULL, NULL),
(1258, NULL, 'Nicomedes Sánchez', 'BA', 310000109, 'nicomedes@mail.com', 'est109', 113, 3, 2058, 'Modesto Vega Sánchez', 325555658, 310000109, 'modesto2058@mail.com', 'EST', '2025-08-24 23:05:37', NULL, NULL, NULL),
(1259, NULL, 'Olegario Herrera', 'CU', 310000110, 'olegario@mail.com', 'est110', 113, 3, 2059, 'Nicomedes Castillo Herrera', 325555659, 310000110, 'nicomedes2059@mail.com', 'EST', '2025-08-24 23:05:37', NULL, NULL, NULL),
(1260, NULL, 'Paloma León', 'ME', 310000111, 'paloma@mail.com', 'est111', 113, 3, 2060, 'Olegario Vargas Morales', 325555660, 310000111, 'olegario2060@mail.com', 'EST', '2025-08-24 23:05:37', NULL, NULL, NULL),
(1261, NULL, 'Quintero Morales', 'BO', 310000112, 'quintero@mail.com', 'est112', 113, 3, 2061, 'Plácida Flores Ramírez', 325555661, 310000112, 'placida2061@mail.com', 'EST', '2025-08-24 23:05:37', NULL, NULL, NULL),
(1262, NULL, 'Remedios Gómez', 'CA', 310000113, 'remedios@mail.com', 'est113', 114, 4, 2062, 'Quintero Martínez Ruiz', 325555662, 310000113, 'quintero2062@mail.com', 'EST', '2025-08-24 23:05:37', NULL, NULL, NULL),
(1263, NULL, 'Severiano Castro', 'BA', 310000114, 'severiano@mail.com', 'est114', 114, 4, 2063, 'Remedios Delgado Castro', 325555663, 310000114, 'remedios2063@mail.com', 'EST', '2025-08-24 23:05:37', NULL, NULL, NULL),
(1264, NULL, 'Teodora Gómez', 'CU', 310000115, 'teodoragomez@mail.com', 'est115', 114, 4, 2064, 'Severiano Peña Gómez', 325555664, 310000115, 'severiano2064@mail.com', 'EST', '2025-08-24 23:05:37', NULL, NULL, NULL),
(1265, NULL, 'Urbano Díaz', 'ME', 310000116, 'urbano@mail.com', 'est116', 114, 4, 2065, 'Teodora Ortiz Díaz', 325555665, 310000116, 'teodora2065@mail.com', 'EST', '2025-08-24 23:05:37', NULL, NULL, NULL),
(1266, NULL, 'Visitación Vega', 'BO', 310000117, 'visitacion@mail.com', 'est117', 115, 5, 2066, 'Urbano Acosta León', 325555666, 310000117, 'urbano2066@mail.com', 'EST', '2025-08-24 23:05:37', NULL, NULL, NULL),
(1267, NULL, 'Wenceslao López', 'CA', 310000118, 'wenceslao@mail.com', 'est118', 115, 5, 2067, 'Visitación Muñoz Torres', 325555667, 310000118, 'visitacion2067@mail.com', 'EST', '2025-08-24 23:05:37', NULL, NULL, NULL),
(1268, NULL, 'Ximena Díaz', 'BA', 310000119, 'ximena@mail.com', 'est119', 115, 5, 2068, 'Wenceslao Moreno Silva', 325555668, 310000119, 'wenceslao2068@mail.com', 'EST', '2025-08-24 23:05:37', NULL, NULL, NULL),
(1269, NULL, 'Yolanda Cruz', 'CU', 310000120, 'yolanda@mail.com', 'est120', 115, 5, 2069, 'Zenobia Rivera Cruz', 325555669, 310000120, 'zenobia2069@mail.com', 'EST', '2025-08-24 23:05:37', NULL, NULL, NULL),
(2050, NULL, 'Escolástico Rivera Méndez', 'ME', 325555650, 'escolastico2050@mail.com', 'acu2050', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 23:05:37', NULL, NULL, NULL),
(2051, NULL, 'Esperanza García López', 'BO', 325555651, 'esperanza2051@mail.com', 'acu2051', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 23:05:37', NULL, NULL, NULL),
(2069, NULL, 'Zenobia Rivera Cruz', 'CU', 325555669, 'zenobia2069@mail.com', 'acu2069', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 23:05:37', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `personal_evento`
--

CREATE TABLE `personal_evento` (
  `cod_evento` varchar(6) NOT NULL,
  `id_user` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `peticiones_evento`
--

CREATE TABLE `peticiones_evento` (
  `id` int(11) NOT NULL,
  `docente_id` int(11) DEFAULT NULL,
  `nombre_evento` varchar(255) DEFAULT NULL,
  `descripcion` text DEFAULT NULL,
  `fecha_propuesta` date DEFAULT NULL,
  `hora_propuesta` time DEFAULT NULL,
  `ubicacion` varchar(255) DEFAULT NULL,
  `materia` varchar(50) DEFAULT NULL,
  `estado` enum('PENDIENTE','APROBADA','RECHAZADA') DEFAULT 'PENDIENTE',
  `fecha_peticion` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `peticiones_evento`
--

INSERT INTO `peticiones_evento` (`id`, `docente_id`, `nombre_evento`, `descripcion`, `fecha_propuesta`, `hora_propuesta`, `ubicacion`, `materia`, `estado`, `fecha_peticion`) VALUES
(1, 1001, 'ver peliculas', 'va,ps', '2025-09-14', '05:22:00', 'patio salon ', 'HI', 'RECHAZADA', '2025-08-24 14:48:49'),
(2, 1001, 'educacion sexual', 'educar', '2025-09-14', '10:15:00', 'auditorio', 'ES', 'APROBADA', '2025-08-24 14:51:47');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `registro_participante`
--

CREATE TABLE `registro_participante` (
  `cod_evento` varchar(6) NOT NULL,
  `id_user` int(10) NOT NULL,
  `fecha_llegada` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `hora_salida` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipo_jornada`
--

CREATE TABLE `tipo_jornada` (
  `cod_jornada` varchar(6) NOT NULL,
  `descripcion` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `tipo_jornada`
--

INSERT INTO `tipo_jornada` (`cod_jornada`, `descripcion`) VALUES
('COMPL', 'Jornada Completa'),
('MAÑANA', 'Jornada Mañana'),
('NOCHE', 'Jornada Nocturna'),
('TARDE', 'Jornada Tarde');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipo_persona`
--

CREATE TABLE `tipo_persona` (
  `cod_tipo` varchar(3) NOT NULL,
  `descripcion` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `tipo_persona`
--

INSERT INTO `tipo_persona` (`cod_tipo`, `descripcion`) VALUES
('ACU', 'Acudiente'),
('ADM', 'Administrativo'),
('DOC', 'Docente'),
('EST', 'Estudiante');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `asistencia_evento`
--
ALTER TABLE `asistencia_evento`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `ciudad`
--
ALTER TABLE `ciudad`
  ADD PRIMARY KEY (`cod_ciudad`);

--
-- Indices de la tabla `entrada_institucion`
--
ALTER TABLE `entrada_institucion`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_id_user` (`id_user`),
  ADD KEY `idx_fecha_entrada` (`fecha_entrada`),
  ADD KEY `idx_jornada` (`jornada`),
  ADD KEY `idx_tipo_entrada` (`tipo_entrada`);

--
-- Indices de la tabla `evento`
--
ALTER TABLE `evento`
  ADD PRIMARY KEY (`cod_evento`),
  ADD KEY `tipo_jornada` (`tipo_jornada`),
  ADD KEY `materia` (`materia`);

--
-- Indices de la tabla `grado`
--
ALTER TABLE `grado`
  ADD PRIMARY KEY (`cod_grado`);

--
-- Indices de la tabla `materias`
--
ALTER TABLE `materias`
  ADD PRIMARY KEY (`cod_categoria`);

--
-- Indices de la tabla `mensajes_contacto`
--
ALTER TABLE `mensajes_contacto`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_email` (`email`),
  ADD KEY `idx_fecha_envio` (`fecha_envio`),
  ADD KEY `idx_estado` (`estado`),
  ADD KEY `idx_asunto` (`asunto`);

--
-- Indices de la tabla `participante`
--
ALTER TABLE `participante`
  ADD PRIMARY KEY (`id_user`,`cod_evento`),
  ADD KEY `cod_evento` (`cod_evento`);

--
-- Indices de la tabla `persona`
--
ALTER TABLE `persona`
  ADD PRIMARY KEY (`id_user`),
  ADD KEY `ciudad` (`ciudad`),
  ADD KEY `tipo_persona` (`tipo_persona`),
  ADD KEY `cod_grado` (`cod_grado`);

--
-- Indices de la tabla `personal_evento`
--
ALTER TABLE `personal_evento`
  ADD PRIMARY KEY (`cod_evento`,`id_user`),
  ADD KEY `id_user` (`id_user`);

--
-- Indices de la tabla `peticiones_evento`
--
ALTER TABLE `peticiones_evento`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `registro_participante`
--
ALTER TABLE `registro_participante`
  ADD PRIMARY KEY (`cod_evento`,`id_user`),
  ADD KEY `id_user` (`id_user`);

--
-- Indices de la tabla `tipo_jornada`
--
ALTER TABLE `tipo_jornada`
  ADD PRIMARY KEY (`cod_jornada`);

--
-- Indices de la tabla `tipo_persona`
--
ALTER TABLE `tipo_persona`
  ADD PRIMARY KEY (`cod_tipo`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `asistencia_evento`
--
ALTER TABLE `asistencia_evento`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `entrada_institucion`
--
ALTER TABLE `entrada_institucion`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `mensajes_contacto`
--
ALTER TABLE `mensajes_contacto`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `peticiones_evento`
--
ALTER TABLE `peticiones_evento`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `entrada_institucion`
--
ALTER TABLE `entrada_institucion`
  ADD CONSTRAINT `entrada_institucion_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `persona` (`id_user`) ON DELETE CASCADE;

--
-- Filtros para la tabla `evento`
--
ALTER TABLE `evento`
  ADD CONSTRAINT `evento_ibfk_1` FOREIGN KEY (`tipo_jornada`) REFERENCES `tipo_jornada` (`cod_jornada`),
  ADD CONSTRAINT `evento_ibfk_2` FOREIGN KEY (`materia`) REFERENCES `materias` (`cod_categoria`);

--
-- Filtros para la tabla `participante`
--
ALTER TABLE `participante`
  ADD CONSTRAINT `participante_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `persona` (`id_user`),
  ADD CONSTRAINT `participante_ibfk_2` FOREIGN KEY (`cod_evento`) REFERENCES `evento` (`cod_evento`);

--
-- Filtros para la tabla `persona`
--
ALTER TABLE `persona`
  ADD CONSTRAINT `persona_ibfk_1` FOREIGN KEY (`ciudad`) REFERENCES `ciudad` (`cod_ciudad`),
  ADD CONSTRAINT `persona_ibfk_2` FOREIGN KEY (`tipo_persona`) REFERENCES `tipo_persona` (`cod_tipo`),
  ADD CONSTRAINT `persona_ibfk_3` FOREIGN KEY (`cod_grado`) REFERENCES `grado` (`cod_grado`);

--
-- Filtros para la tabla `personal_evento`
--
ALTER TABLE `personal_evento`
  ADD CONSTRAINT `personal_evento_ibfk_1` FOREIGN KEY (`cod_evento`) REFERENCES `evento` (`cod_evento`),
  ADD CONSTRAINT `personal_evento_ibfk_2` FOREIGN KEY (`id_user`) REFERENCES `persona` (`id_user`);

--
-- Filtros para la tabla `registro_participante`
--
ALTER TABLE `registro_participante`
  ADD CONSTRAINT `registro_participante_ibfk_1` FOREIGN KEY (`cod_evento`) REFERENCES `evento` (`cod_evento`),
  ADD CONSTRAINT `registro_participante_ibfk_2` FOREIGN KEY (`id_user`) REFERENCES `persona` (`id_user`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
