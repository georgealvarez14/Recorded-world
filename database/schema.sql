-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 02-10-2025 a las 08:06:09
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
  `cod_evento` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `id_user` int(11) DEFAULT NULL,
  `docente_registro` int(11) DEFAULT NULL,
  `asistio` tinyint(1) DEFAULT 1,
  `fecha_registro` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `asistencia_evento`
--

INSERT INTO `asistencia_evento` (`id`, `cod_evento`, `id_user`, `docente_registro`, `asistio`, `fecha_registro`) VALUES
(1, 'EVT003', 1151, 1001, 1, '2025-08-28 11:53:21');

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

--
-- Volcado de datos para la tabla `entrada_institucion`
--

INSERT INTO `entrada_institucion` (`id`, `id_user`, `fecha_entrada`, `hora_entrada`, `jornada`, `tipo_entrada`, `observaciones`, `fecha_registro`) VALUES
(1, 0, '2025-09-15', '07:33:54', 'mañana', 'normal', 'Registrado por QR - Test', '2025-09-15 05:33:54');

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
('', NULL, 'Dia de la independcia', 'nnada', NULL, '2026-09-14', '2026-09-14', NULL, NULL, 'patio salon ', 'uploads/qr/eventos/evento__Dia_de_la_independcia_20251002_074720.png', NULL, 'HI'),
('EVT001', '', 'Olimpiadas Matemáticas', 'Competencia de resolución de problemas', '4 horas', '2023-11-15', '2023-11-15', '08:00:00.0000', 100, 'Auditorio Principal', 'uploads/qr/eventos/evento_EVT001_Olimpiadas_Matematicas_20251002_064508.png', 'MAÑANA', 'MA'),
('EVT002', NULL, 'Feria Científica', 'Exposición de proyectos científicos', '6 horas', '2023-11-20', '2023-11-20', '10:00:00.0000', 150, 'Cancha Deportiva', 'uploads/qr/eventos/evento_EVT002_Feria_Cientifica_20251002_064505.png', 'TARDE', 'CI'),
('EVT003', NULL, 'Taller de Historia', 'Charla sobre historia colonial', '2 horas', '2023-11-25', '2023-11-25', '15:00:00.0000', 50, 'Sala de Conferencias', 'uploads/qr/eventos/evento_EVT003_Taller_de_Historia_20251002_064507.png', 'TARDE', 'HI'),
('EVT506', NULL, 'Dia de la independcia', 'na', NULL, '2026-09-14', '2026-09-14', NULL, NULL, 'patio salon ', 'uploads/qr/eventos/evento_EVT506_Dia_de_la_independcia_20251002_075256.png', NULL, 'HI');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `evento_responsable`
--

CREATE TABLE `evento_responsable` (
  `id` int(11) NOT NULL,
  `cod_evento` varchar(6) NOT NULL,
  `id_responsable` int(10) NOT NULL,
  `tipo_responsabilidad` enum('RESPONSABLE_PRINCIPAL','CO_ORGANIZADOR','APOYO_LOGISTICO','APOYO_TECNICO') NOT NULL DEFAULT 'APOYO_LOGISTICO',
  `fecha_asignacion` timestamp NOT NULL DEFAULT current_timestamp(),
  `activo` tinyint(1) DEFAULT 1,
  `observaciones` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `evento_responsable`
--

INSERT INTO `evento_responsable` (`id`, `cod_evento`, `id_responsable`, `tipo_responsabilidad`, `fecha_asignacion`, `activo`, `observaciones`) VALUES
(1, 'EVT001', 200, 'RESPONSABLE_PRINCIPAL', '2025-10-02 06:05:36', 1, 'Docente de matemáticas encargado principal'),
(2, 'EVT001', 201, 'CO_ORGANIZADOR', '2025-10-02 06:05:36', 1, 'Apoyo en organización de jurados'),
(3, 'EVT002', 202, 'RESPONSABLE_PRINCIPAL', '2025-10-02 06:05:36', 1, 'Coordinador de feria científica'),
(4, 'EVT003', 201, 'RESPONSABLE_PRINCIPAL', '2025-10-02 06:05:36', 1, 'Docente de historia responsable del taller');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `grado`
--

CREATE TABLE `grado` (
  `cod_grado` int(2) NOT NULL,
  `descripcion` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL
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
(0, NULL, 'Test QR Individual', 'BO', 123456789, 'test@qr.com', 'test123', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'EST', NULL, NULL, 'uploads/qr/personas/persona_0_Test_QR_Individual_20251002_064241.png', NULL),
(1, 'http://localhost/img/juan.jpg', 'Juan Pérez', 'BO', 311111111, 'juan@mail.com', 'est123', 61, 1, 100, 'María Rodríguez', 312345678, 300111111, 'maria@mail.com', 'EST', '2025-07-28 08:30:33', '2025-07-27 18:24:18', 'uploads/qr/personas/persona_1_Juan_Perez_20251002_064243.png', NULL),
(2, NULL, 'Sofía Gómez', 'ME', 322222222, 'sofia@mail.com', 'est456', 62, 2, 101, 'Carlos Gómez', 315555555, 300222222, 'carlos@mail.com', 'EST', NULL, NULL, 'uploads/qr/personas/persona_2_Sofia_Gomez_20251002_064244.png', NULL),
(3, NULL, 'Miguel Ruiz', 'CA', 333333333, 'miguel@mail.com', 'est789', 63, 3, 102, 'Laura Pérez', 318888888, 300333333, 'laura@mail.com', 'EST', NULL, NULL, 'uploads/qr/personas/persona_3_Miguel_Ruiz_20251002_064245.png', NULL),
(4, NULL, 'Valentina Castro', 'BA', 344444444, 'valentina@mail.com', 'est012', 64, 4, 103, 'Pedro Martínez', 320111111, 300444444, 'pedro@mail.com', 'EST', NULL, NULL, 'uploads/qr/personas/persona_4_Valentina_Castro_20251002_064246.png', NULL),
(5, NULL, 'Andrés Morales', 'CU', 355555555, 'andres@mail.com', 'est345', 65, 5, 104, 'Ana López', 322222222, 300555555, 'ana@mail.com', 'EST', NULL, NULL, 'uploads/qr/personas/persona_5_Andres_Morales_20251002_064247.png', NULL),
(6, NULL, 'Isabella Martínez', 'ME', 366666666, 'isabella@mail.com', 'est678', 71, 1, 105, 'Roberto Castro', 325555555, 300666666, 'roberto@mail.com', 'EST', '2025-08-24 22:40:07', NULL, 'uploads/qr/personas/persona_6_Isabella_Martinez_20251002_064249.png', NULL),
(7, NULL, 'Diego Ramírez', 'BO', 377777777, 'diego@mail.com', 'est901', 72, 2, 106, 'Carmen Ruiz', 328888888, 300777777, 'carmen@mail.com', 'EST', '2025-08-24 22:40:07', NULL, 'uploads/qr/personas/persona_7_Diego_Ramirez_20251002_064250.png', NULL),
(8, NULL, 'Camila Torres', 'CA', 388888888, 'camila@mail.com', 'est234', 81, 1, 107, 'Fernando López', 321111111, 300888888, 'fernando@mail.com', 'EST', '2025-08-24 22:40:07', NULL, 'uploads/qr/personas/persona_8_Camila_Torres_20251002_064251.png', NULL),
(9, NULL, 'Santiago Herrera', 'BA', 399999999, 'santiago@mail.com', 'est567', 82, 2, 108, 'Gloria Mendoza', 324444444, 300999999, 'gloria@mail.com', 'EST', '2025-08-24 22:40:07', NULL, 'uploads/qr/personas/persona_9_Santiago_Herrera_20251002_064253.png', NULL),
(10, NULL, 'Mariana Vargas', 'CU', 310101010, 'mariana@mail.com', 'est890', 91, 1, 109, 'Javier Moreno', 327777777, 301010101, 'javier@mail.com', 'EST', '2025-08-24 22:40:07', NULL, 'uploads/qr/personas/persona_10_Mariana_Vargas_20251002_064254.png', NULL),
(11, NULL, 'Alejandro Cruz', 'ME', 321212121, 'alejandro@mail.com', 'est123', 92, 2, 110, 'Patricia Silva', 330000000, 302121212, 'patricia@mail.com', 'EST', '2025-08-24 22:40:07', NULL, 'uploads/qr/personas/persona_11_Alejandro_Cruz_20251002_070426.png', NULL),
(12, NULL, 'Valeria Jiménez', 'BO', 332323232, 'valeria@mail.com', 'est456', 101, 1, 111, 'Miguel Ángel Ramos', 333333334, 303232323, 'miguel@mail.com', 'EST', '2025-08-24 22:40:07', NULL, 'uploads/qr/personas/persona_12_Valeria_Jimenez_20251002_064256.png', NULL),
(13, NULL, 'Sebastián Flores', 'CA', 343434343, 'sebastian@mail.com', 'est789', 102, 2, 112, 'Lucía Guerrero', 336666666, 304343434, 'lucia@mail.com', 'EST', '2025-08-24 22:40:07', NULL, 'uploads/qr/personas/persona_13_Sebastian_Flores_20251002_064258.png', NULL),
(14, NULL, 'Natalia Rojas', 'BA', 354545454, 'natalia@mail.com', 'est012', 111, 1, 113, 'Andrés Vega', 339999999, 305454545, 'andres@mail.com', 'EST', '2025-08-24 22:40:07', NULL, 'uploads/qr/personas/persona_14_Natalia_Rojas_20251002_064259.png', NULL),
(15, NULL, 'Mateo Sánchez', 'CU', 365656565, 'mateo@mail.com', 'est345', 112, 2, 114, 'Elena Castillo', 342222222, 306565656, 'elena@mail.com', 'EST', '2025-08-24 22:40:07', NULL, 'uploads/qr/personas/persona_15_Mateo_Sanchez_20251002_064300.png', NULL),
(100, NULL, 'María Rodríguez', 'BO', 312345678, 'maria@mail.com', 'pass123', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-07-27 17:49:38', NULL, 'uploads/qr/personas/persona_100_Maria_Rodriguez_20251002_065056.png', NULL),
(102, NULL, 'Laura Pérez', 'CA', 318888888, 'lauraperez102@mail.com', 'pass789', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', NULL, NULL, 'uploads/qr/personas/persona_102_Laura_Perez_20251002_065042.png', NULL),
(103, NULL, 'Pedro Martínez', 'BA', 320111111, 'pedromartinez103@mail.com', 'pass000', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', NULL, NULL, 'uploads/qr/personas/persona_103_Pedro_Martinez_20251002_065117.png', NULL),
(104, NULL, 'Ana López', 'CU', 322222222, 'analopez104@mail.com', 'pass111', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', NULL, NULL, 'uploads/qr/personas/persona_104_Ana_Lopez_20251002_064921.png', NULL),
(105, NULL, 'Roberto Castro', 'ME', 325555555, 'roberto@mail.com', 'acu105', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:40:07', NULL, 'uploads/qr/personas/persona_105_Roberto_Castro_20251002_065130.png', NULL),
(106, NULL, 'Carmen Ruiz', 'BO', 328888888, 'carmen@mail.com', 'acu106', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:40:07', NULL, 'uploads/qr/personas/persona_106_Carmen_Ruiz_20251002_064935.png', NULL),
(107, NULL, 'Fernando López', 'CA', 321111111, 'fernando@mail.com', 'acu107', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:40:07', NULL, 'uploads/qr/personas/persona_107_Fernando_Lopez_20251002_065011.png', NULL),
(108, NULL, 'Gloria Mendoza', 'BA', 324444444, 'gloria@mail.com', 'acu108', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:40:07', NULL, 'uploads/qr/personas/persona_108_Gloria_Mendoza_20251002_065020.png', NULL),
(109, NULL, 'Javier Moreno', 'CU', 327777777, 'javier@mail.com', 'acu109', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:40:07', NULL, 'uploads/qr/personas/persona_109_Javier_Moreno_20251002_065037.png', NULL),
(110, NULL, 'Patricia Silva', 'ME', 330000000, 'patricia@mail.com', 'acu110', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:40:07', NULL, 'uploads/qr/personas/persona_110_Patricia_Silva_20251002_065112.png', NULL),
(111, NULL, 'Miguel Ángel Ramos', 'BO', 333333334, 'miguel@mail.com', 'acu111', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:40:07', NULL, 'uploads/qr/personas/persona_111_Miguel_ngel_Ramos_20251002_065101.png', NULL),
(112, NULL, 'Lucía Guerrero', 'CA', 336666666, 'lucia@mail.com', 'acu112', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:40:07', NULL, 'uploads/qr/personas/persona_112_Lucia_Guerrero_20251002_065049.png', NULL),
(113, NULL, 'Andrés Vega', 'BA', 339999999, 'andres@mail.com', 'acu113', 85, 3, NULL, NULL, NULL, NULL, NULL, 'EST', '2025-08-24 22:40:07', NULL, 'uploads/qr/personas/persona_113_Andres_Vega_20251002_064301.png', NULL),
(114, NULL, 'Elena Castillo', 'CU', 342222222, 'elena@mail.com', 'acu114', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:40:07', NULL, 'uploads/qr/personas/persona_114_Elena_Castillo_20251002_064954.png', NULL),
(200, NULL, 'Profesor Carlos', 'BO', 366666666, 'carlos@escuela.com', 'doc123', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'DOC', '2025-07-27 17:42:04', NULL, 'uploads/qr/personas/persona_200_Profesor_Carlos_20251002_064532.png', NULL),
(201, NULL, 'Profesora Ana', 'ME', 377777777, 'ana@escuela.com', 'doc456', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'DOC', NULL, NULL, 'uploads/qr/personas/persona_201_Profesora_Ana_20251002_064535.png', NULL),
(202, NULL, 'Profesor Luis', 'CA', 388888888, 'luis@escuela.com', 'doc789', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'DOC', '2025-07-27 18:55:54', NULL, 'uploads/qr/personas/persona_202_Profesor_Luis_20251002_064533.png', NULL),
(1000, NULL, 'Administrador Test', NULL, NULL, 'admin@test.com', '123456', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ADM', NULL, NULL, 'uploads/qr/personas/persona_1000_Administrador_Test_20251002_071017.png', NULL),
(1001, NULL, 'Docente Test', NULL, NULL, 'docente@test.com', '123456', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'DOC', NULL, NULL, 'uploads/qr/personas/persona_1001_Docente_Test_20251002_064529.png', NULL),
(1002, NULL, 'Estudiante Test', NULL, NULL, 'estudiante@test.com', '123456', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'EST', NULL, NULL, 'uploads/qr/personas/persona_1002_Estudiante_Test_20251002_064303.png', NULL),
(1050, NULL, 'Roberto Castro Méndez', 'ME', 325555550, 'roberto1050@mail.com', 'acu1050', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, 'uploads/qr/personas/persona_1050_Roberto_Castro_Mendez_20251002_065131.png', NULL),
(1051, NULL, 'Carmen Ruiz López', 'BO', 325555551, 'carmen1051@mail.com', 'acu1051', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, 'uploads/qr/personas/persona_1051_Carmen_Ruiz_Lopez_20251002_064937.png', NULL),
(1052, NULL, 'Fernando López Silva', 'CA', 325555552, 'fernando1052@mail.com', 'acu1052', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, 'uploads/qr/personas/persona_1052_Fernando_Lopez_Silva_20251002_065012.png', NULL),
(1053, NULL, 'Gloria Mendoza Torres', 'BA', 325555553, 'gloria1053@mail.com', 'acu1053', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, 'uploads/qr/personas/persona_1053_Gloria_Mendoza_Torres_20251002_065022.png', NULL),
(1054, NULL, 'Javier Moreno Cruz', 'CU', 325555554, 'javier1054@mail.com', 'acu1054', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, 'uploads/qr/personas/persona_1054_Javier_Moreno_Cruz_20251002_065038.png', NULL),
(1055, NULL, 'Patricia Silva Vega', 'ME', 325555555, 'patricia1055@mail.com', 'acu1055', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, 'uploads/qr/personas/persona_1055_Patricia_Silva_Vega_20251002_065114.png', NULL),
(1056, NULL, 'Miguel Ramos Jiménez', 'BO', 325555556, 'miguel1056@mail.com', 'acu1056', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, 'uploads/qr/personas/persona_1056_Miguel_Ramos_Jimenez_20251002_065103.png', NULL),
(1057, NULL, 'Lucía Guerrero Rojas', 'CA', 325555557, 'lucia1057@mail.com', 'acu1057', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, 'uploads/qr/personas/persona_1057_Lucia_Guerrero_Rojas_20251002_065051.png', NULL),
(1058, NULL, 'Andrés Vega Sánchez', 'BA', 325555558, 'andres1058@mail.com', 'acu1058', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, 'uploads/qr/personas/persona_1058_Andres_Vega_Sanchez_20251002_064923.png', NULL),
(1059, NULL, 'Elena Castillo Herrera', 'CU', 325555559, 'elena1059@mail.com', 'acu1059', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, 'uploads/qr/personas/persona_1059_Elena_Castillo_Herrera_20251002_064955.png', NULL),
(1060, NULL, 'Carlos Vargas Morales', 'ME', 325555560, 'carlos1060@mail.com', 'acu1060', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, 'uploads/qr/personas/persona_1060_Carlos_Vargas_Morales_20251002_064933.png', NULL),
(1061, NULL, 'Diana Flores Ramírez', 'BO', 325555561, 'diana1061@mail.com', 'acu1061', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, 'uploads/qr/personas/persona_1061_Diana_Flores_Ramirez_20251002_064947.png', NULL),
(1062, NULL, 'Ricardo Martínez Ruiz', 'CA', 325555562, 'ricardo1062@mail.com', 'acu1062', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, 'uploads/qr/personas/persona_1062_Ricardo_Martinez_Ruiz_20251002_065128.png', NULL),
(1063, NULL, 'Sofía Delgado Castro', 'BA', 325555563, 'sofia1063@mail.com', 'acu1063', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, 'uploads/qr/personas/persona_1063_Sofia_Delgado_Castro_20251002_065143.png', NULL),
(1064, NULL, 'Alejandro Peña Gómez', 'CU', 325555564, 'alejandro1064@mail.com', 'acu1064', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, 'uploads/qr/personas/persona_1064_Alejandro_Pena_Gomez_20251002_064917.png', NULL),
(1065, NULL, 'Margarita Ortiz Díaz', 'ME', 325555565, 'margarita1065@mail.com', 'acu1065', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, 'uploads/qr/personas/persona_1065_Margarita_Ortiz_Diaz_20251002_070733.png', NULL),
(1066, NULL, 'Jorge Acosta León', 'BO', 325555566, 'jorge1066@mail.com', 'acu1066', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, 'uploads/qr/personas/persona_1066_Jorge_Acosta_Leon_20251002_065040.png', NULL),
(1067, NULL, 'Claudia Muñoz Torres', 'CA', 325555567, 'claudia1067@mail.com', 'acu1067', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, 'uploads/qr/personas/persona_1067_Claudia_Munoz_Torres_20251002_064941.png', NULL),
(1068, NULL, 'Pablo Moreno Silva', 'BA', 325555568, 'pablo1068@mail.com', 'acu1068', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, 'uploads/qr/personas/persona_1068_Pablo_Moreno_Silva_20251002_065111.png', NULL),
(1069, NULL, 'Beatriz Rivera Cruz', 'CU', 325555569, 'beatriz1069@mail.com', 'acu1069', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, 'uploads/qr/personas/persona_1069_Beatriz_Rivera_Cruz_20251002_064929.png', NULL),
(1070, NULL, 'Mauricio García López', 'ME', 325555570, 'mauricio1070@mail.com', 'acu1070', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, 'uploads/qr/personas/persona_1070_Mauricio_Garcia_Lopez_20251002_065100.png', NULL),
(1071, NULL, 'Esperanza Ruiz Vega', 'BO', 325555571, 'esperanza1071@mail.com', 'acu1071', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, 'uploads/qr/personas/persona_1071_Esperanza_Ruiz_Vega_20251002_065006.png', NULL),
(1073, NULL, 'Liliana Castro Torres', 'BA', 325555573, 'liliana1073@mail.com', 'acu1073', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, 'uploads/qr/personas/persona_1073_Liliana_Castro_Torres_20251002_065048.png', NULL),
(1074, NULL, 'Hernán Jiménez Rojas', 'CU', 325555574, 'hernan1074@mail.com', 'acu1074', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, 'uploads/qr/personas/persona_1074_Hernan_Jimenez_Rojas_20251002_065028.png', NULL),
(1075, NULL, 'Mónica Sánchez Cruz', 'ME', 325555575, 'monica1075@mail.com', 'acu1075', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, 'uploads/qr/personas/persona_1075_Monica_Sanchez_Cruz_20251002_065106.png', NULL),
(1076, NULL, 'Gonzalo Herrera Díaz', 'BO', 325555576, 'gonzalo1076@mail.com', 'acu1076', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, 'uploads/qr/personas/persona_1076_Gonzalo_Herrera_Diaz_20251002_065023.png', NULL),
(1077, NULL, 'Amparo Vargas León', 'CA', 325555577, 'amparo1077@mail.com', 'acu1077', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, 'uploads/qr/personas/persona_1077_Amparo_Vargas_Leon_20251002_064920.png', NULL),
(1078, NULL, 'Guillermo Torres Morales', 'BA', 325555578, 'guillermo1078@mail.com', 'acu1078', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, 'uploads/qr/personas/persona_1078_Guillermo_Torres_Morales_20251002_065026.png', NULL),
(1079, NULL, 'Rosa Delgado Gómez', 'CU', 325555579, 'rosa1079@mail.com', 'acu1079', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, 'uploads/qr/personas/persona_1079_Rosa_Delgado_Gomez_20251002_065135.png', NULL),
(1080, NULL, 'Enrique Flores Ruiz', 'ME', 325555580, 'enrique1080@mail.com', 'acu1080', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, 'uploads/qr/personas/persona_1080_Enrique_Flores_Ruiz_20251002_065001.png', NULL),
(1081, NULL, 'Teresa Martínez Silva', 'BO', 325555581, 'teresa1081@mail.com', 'acu1081', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, 'uploads/qr/personas/persona_1081_Teresa_Martinez_Silva_20251002_065147.png', NULL),
(1082, NULL, 'Raúl Peña Castro', 'CA', 325555582, 'raul1082@mail.com', 'acu1082', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, 'uploads/qr/personas/persona_1082_Raul_Pena_Castro_20251002_065124.png', NULL),
(1083, NULL, 'Graciela Ortiz Torres', 'BA', 325555583, 'graciela1083@mail.com', 'acu1083', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, 'uploads/qr/personas/persona_1083_Graciela_Ortiz_Torres_20251002_065024.png', NULL),
(1084, NULL, 'Francisco Acosta Vega', 'CU', 325555584, 'francisco1084@mail.com', 'acu1084', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, 'uploads/qr/personas/persona_1084_Francisco_Acosta_Vega_20251002_065016.png', NULL),
(1085, NULL, 'Clemencia Muñoz López', 'ME', 325555585, 'clemencia1085@mail.com', 'acu1085', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, 'uploads/qr/personas/persona_1085_Clemencia_Munoz_Lopez_20251002_064943.png', NULL),
(1086, NULL, 'Óscar Rivera Díaz', 'BO', 325555586, 'oscar1086@mail.com', 'acu1086', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, 'uploads/qr/personas/persona_1086_scar_Rivera_Diaz_20251002_065110.png', NULL),
(1087, NULL, 'Marlene García Cruz', 'CA', 325555587, 'marlene1087@mail.com', 'acu1087', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, 'uploads/qr/personas/persona_1087_Marlene_Garcia_Cruz_20251002_065059.png', NULL),
(1088, NULL, 'Armando Moreno León', 'BA', 325555588, 'armando1088@mail.com', 'acu1088', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, 'uploads/qr/personas/persona_1088_Armando_Moreno_Leon_20251002_064925.png', NULL),
(1089, NULL, 'Blanca Ruiz Morales', 'CU', 325555589, 'blanca1089@mail.com', 'acu1089', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, 'uploads/qr/personas/persona_1089_Blanca_Ruiz_Morales_20251002_064932.png', NULL),
(1090, NULL, 'Rodrigo Mendoza Gómez', 'ME', 325555590, 'rodrigo1090@mail.com', 'acu1090', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, 'uploads/qr/personas/persona_1090_Rodrigo_Mendoza_Gomez_20251002_065134.png', NULL),
(1091, NULL, 'Gladys Castro Silva', 'BO', 325555591, 'gladys1091@mail.com', 'acu1091', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, 'uploads/qr/personas/persona_1091_Gladys_Castro_Silva_20251002_065019.png', NULL),
(1092, NULL, 'Humberto Jiménez Torres', 'CA', 325555592, 'humberto1092@mail.com', 'acu1092', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, 'uploads/qr/personas/persona_1092_Humberto_Jimenez_Torres_20251002_065031.png', NULL),
(1093, NULL, 'Cecilia Sánchez Rojas', 'BA', 325555593, 'cecilia1093@mail.com', 'acu1093', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, 'uploads/qr/personas/persona_1093_Cecilia_Sanchez_Rojas_20251002_064940.png', NULL),
(1094, NULL, 'Ignacio Herrera Cruz', 'CU', 325555594, 'ignacio1094@mail.com', 'acu1094', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, 'uploads/qr/personas/persona_1094_Ignacio_Herrera_Cruz_20251002_065033.png', NULL),
(1095, NULL, 'Miriam Vargas Díaz', 'ME', 325555595, 'miriam1095@mail.com', 'acu1095', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, 'uploads/qr/personas/persona_1095_Miriam_Vargas_Diaz_20251002_065104.png', NULL),
(1096, NULL, 'Julio Torres León', 'BO', 325555596, 'julio1096@mail.com', 'acu1096', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, 'uploads/qr/personas/persona_1096_Julio_Torres_Leon_20251002_065041.png', NULL),
(1097, NULL, 'Pilar Delgado Morales', 'CA', 325555597, 'pilar1097@mail.com', 'acu1097', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, 'uploads/qr/personas/persona_1097_Pilar_Delgado_Morales_20251002_065119.png', NULL),
(1098, NULL, 'Esteban Flores Gómez', 'BA', 325555598, 'esteban1098@mail.com', 'acu1098', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, 'uploads/qr/personas/persona_1098_Esteban_Flores_Gomez_20251002_065008.png', NULL),
(1099, NULL, 'Dolores Martínez Ruiz', 'CU', 325555599, 'dolores1099@mail.com', 'acu1099', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, 'uploads/qr/personas/persona_1099_Dolores_Martinez_Ruiz_20251002_064948.png', NULL),
(1100, NULL, 'Víctor Peña Silva', 'ME', 325555600, 'victor1100@mail.com', 'acu1100', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, 'uploads/qr/personas/persona_1100_Victor_Pena_Silva_20251002_065150.png', NULL),
(1101, NULL, 'Yolanda Ortiz Castro', 'BO', 325555601, 'yolanda1101@mail.com', 'acu1101', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, 'uploads/qr/personas/persona_1101_Yolanda_Ortiz_Castro_20251002_065153.png', NULL),
(1102, NULL, 'Édgar Acosta Torres', 'CA', 325555602, 'edgar1102@mail.com', 'acu1102', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, 'uploads/qr/personas/persona_1102_dgar_Acosta_Torres_20251002_064951.png', NULL),
(1103, NULL, 'Norma Muñoz Vega', 'BA', 325555603, 'norma1103@mail.com', 'acu1103', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, 'uploads/qr/personas/persona_1103_Norma_Munoz_Vega_20251002_065108.png', NULL),
(1104, NULL, 'Arturo Rivera López', 'CU', 325555604, 'arturo1104@mail.com', 'acu1104', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, 'uploads/qr/personas/persona_1104_Arturo_Rivera_Lopez_20251002_064927.png', NULL),
(1105, NULL, 'Estela García Díaz', 'ME', 325555605, 'estela1105@mail.com', 'acu1105', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, 'uploads/qr/personas/persona_1105_Estela_Garcia_Diaz_20251002_065009.png', NULL),
(1106, NULL, 'Rubén Moreno Cruz', 'BO', 325555606, 'ruben1106@mail.com', 'acu1106', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, 'uploads/qr/personas/persona_1106_Ruben_Moreno_Cruz_20251002_065139.png', NULL),
(1107, NULL, 'Carmen Ruiz León', 'CA', 325555607, 'carmen1107@mail.com', 'acu1107', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, 'uploads/qr/personas/persona_1107_Carmen_Ruiz_Leon_20251002_064936.png', NULL),
(1108, NULL, 'Manuel Mendoza Morales', 'BA', 325555608, 'manuel1108@mail.com', 'acu1108', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, 'uploads/qr/personas/persona_1108_Manuel_Mendoza_Morales_20251002_065053.png', NULL),
(1109, NULL, 'Leticia Castro Gómez', 'CU', 325555609, 'leticia1109@mail.com', 'acu1109', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, 'uploads/qr/personas/persona_1109_Leticia_Castro_Gomez_20251002_065047.png', NULL),
(1110, NULL, 'Jaime Jiménez Ruiz', 'ME', 325555610, 'jaime1110@mail.com', 'acu1110', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, 'uploads/qr/personas/persona_1110_Jaime_Jimenez_Ruiz_20251002_065035.png', NULL),
(1112, NULL, 'Roberto Herrera Castro', 'CA', 325555612, 'roberto1112@mail.com', 'acu1112', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, 'uploads/qr/personas/persona_1112_Roberto_Herrera_Castro_20251002_065132.png', NULL),
(1113, NULL, 'Isabel Vargas Torres', 'BA', 325555613, 'isabel1113@mail.com', 'acu1113', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, 'uploads/qr/personas/persona_1113_Isabel_Vargas_Torres_20251002_065034.png', NULL),
(1114, NULL, 'Sergio Torres Rojas', 'CU', 325555614, 'sergio1114@mail.com', 'acu1114', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, 'uploads/qr/personas/persona_1114_Sergio_Torres_Rojas_20251002_065140.png', NULL),
(1115, NULL, 'Marina Delgado Cruz', 'ME', 325555615, 'marina1115@mail.com', 'acu1115', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, 'uploads/qr/personas/persona_1115_Marina_Delgado_Cruz_20251002_065057.png', NULL),
(1116, NULL, 'Gustavo Flores Díaz', 'BO', 325555616, 'gustavo1116@mail.com', 'acu1116', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, 'uploads/qr/personas/persona_1116_Gustavo_Flores_Diaz_20251002_065027.png', NULL),
(1117, NULL, 'Silvia Martínez León', 'CA', 325555617, 'silvia1117@mail.com', 'acu1117', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, 'uploads/qr/personas/persona_1117_Silvia_Martinez_Leon_20251002_065141.png', NULL),
(1118, NULL, 'Álvaro Peña Morales', 'BA', 325555618, 'alvaro1118@mail.com', 'acu1118', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, 'uploads/qr/personas/persona_1118_lvaro_Pena_Morales_20251002_064919.png', NULL),
(1119, NULL, 'Consuelo Ortiz Gómez', 'CU', 325555619, 'consuelo1119@mail.com', 'acu1119', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, 'uploads/qr/personas/persona_1119_Consuelo_Ortiz_Gomez_20251002_064944.png', NULL),
(1120, NULL, 'Efraín Acosta Ruiz', 'ME', 325555620, 'efrain1120@mail.com', 'acu1120', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, 'uploads/qr/personas/persona_1120_Efrain_Acosta_Ruiz_20251002_064952.png', NULL),
(1121, NULL, 'Luz Muñoz Silva', 'BO', 325555621, 'luz1121@mail.com', 'acu1121', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, 'uploads/qr/personas/persona_1121_Luz_Munoz_Silva_20251002_065052.png', NULL),
(1122, NULL, 'Horacio Rivera Castro', 'CA', 325555622, 'horacio1122@mail.com', 'acu1122', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, 'uploads/qr/personas/persona_1122_Horacio_Rivera_Castro_20251002_065030.png', NULL),
(1123, NULL, 'Elvira García Torres', 'BA', 325555623, 'elvira1123@mail.com', 'acu1123', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, 'uploads/qr/personas/persona_1123_Elvira_Garcia_Torres_20251002_064957.png', NULL),
(1124, NULL, 'Aurelio Moreno Vega', 'CU', 325555624, 'aurelio1124@mail.com', 'acu1124', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, 'uploads/qr/personas/persona_1124_Aurelio_Moreno_Vega_20251002_064928.png', NULL),
(1125, NULL, 'Dora Ruiz López', 'ME', 325555625, 'dora1125@mail.com', 'acu1125', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, 'uploads/qr/personas/persona_1125_Dora_Ruiz_Lopez_20251002_064950.png', NULL),
(1126, NULL, 'Patricio Mendoza Díaz', 'BO', 325555626, 'patricio1126@mail.com', 'acu1126', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, 'uploads/qr/personas/persona_1126_Patricio_Mendoza_Diaz_20251002_065115.png', NULL),
(1127, NULL, 'Remedios Castro Cruz', 'CA', 325555627, 'remedios1127@mail.com', 'acu1127', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, 'uploads/qr/personas/persona_1127_Remedios_Castro_Cruz_20251002_065125.png', NULL),
(1128, NULL, 'Leopoldo Jiménez León', 'BA', 325555628, 'leopoldo1128@mail.com', 'acu1128', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, 'uploads/qr/personas/persona_1128_Leopoldo_Jimenez_Leon_20251002_065045.png', NULL),
(1129, NULL, 'Encarnación Sánchez Morales', 'CU', 325555629, 'encarnacion1129@mail.com', 'acu1129', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, 'uploads/qr/personas/persona_1129_Encarnacion_Sanchez_Morales_20251002_064959.png', NULL),
(1130, NULL, 'Emilio Herrera Gómez', 'ME', 325555630, 'emilio1130@mail.com', 'acu1130', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, 'uploads/qr/personas/persona_1130_Emilio_Herrera_Gomez_20251002_064958.png', NULL),
(1131, NULL, 'Flor Vargas Ruiz', 'BO', 325555631, 'flor1131@mail.com', 'acu1131', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, 'uploads/qr/personas/persona_1131_Flor_Vargas_Ruiz_20251002_065013.png', NULL),
(1132, NULL, 'Nicolás Torres Silva', 'CA', 325555632, 'nicolas1132@mail.com', 'acu1132', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, 'uploads/qr/personas/persona_1132_Nicolas_Torres_Silva_20251002_065107.png', NULL),
(1133, NULL, 'Soledad Delgado Castro', 'BA', 325555633, 'soledad1133@mail.com', 'acu1133', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, 'uploads/qr/personas/persona_1133_Soledad_Delgado_Castro_20251002_065144.png', NULL),
(1134, NULL, 'Tomás Flores Torres', 'CU', 325555634, 'tomas1134@mail.com', 'acu1134', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, 'uploads/qr/personas/persona_1134_Tomas_Flores_Torres_20251002_065148.png', NULL),
(1135, NULL, 'Angelina Martínez Rojas', 'ME', 325555635, 'angelina1135@mail.com', 'acu1135', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, 'uploads/qr/personas/persona_1135_Angelina_Martinez_Rojas_20251002_064924.png', NULL),
(1136, NULL, 'Benito Peña Cruz', 'BO', 325555636, 'benito1136@mail.com', 'acu1136', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, 'uploads/qr/personas/persona_1136_Benito_Pena_Cruz_20251002_064931.png', NULL),
(1137, NULL, 'Esperanza Ortiz Díaz', 'CA', 325555637, 'esperanza1137@mail.com', 'acu1137', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, 'uploads/qr/personas/persona_1137_Esperanza_Ortiz_Diaz_20251002_065005.png', NULL),
(1138, NULL, 'Florencio Acosta León', 'BA', 325555638, 'florencio1138@mail.com', 'acu1138', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, 'uploads/qr/personas/persona_1138_Florencio_Acosta_Leon_20251002_065015.png', NULL),
(1139, NULL, 'Remedios Muñoz Morales', 'CU', 325555639, 'remedios1139@mail.com', 'acu1139', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, 'uploads/qr/personas/persona_1139_Remedios_Munoz_Morales_20251002_065127.png', NULL),
(1140, NULL, 'Gaspar Rivera Gómez', 'ME', 325555640, 'gaspar1140@mail.com', 'acu1140', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, 'uploads/qr/personas/persona_1140_Gaspar_Rivera_Gomez_20251002_065018.png', NULL),
(1141, NULL, 'Rosario García Ruiz', 'BO', 325555641, 'rosario1141@mail.com', 'acu1141', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, 'uploads/qr/personas/persona_1141_Rosario_Garcia_Ruiz_20251002_065137.png', NULL),
(1142, NULL, 'Leandro Moreno Silva', 'CA', 325555642, 'leandro1142@mail.com', 'acu1142', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, 'uploads/qr/personas/persona_1142_Leandro_Moreno_Silva_20251002_065044.png', NULL),
(1143, NULL, 'Perfecta Ruiz Castro', 'BA', 325555643, 'perfecta1143@mail.com', 'acu1143', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, 'uploads/qr/personas/persona_1143_Perfecta_Ruiz_Castro_20251002_065118.png', NULL),
(1144, NULL, 'Teodoro Mendoza Torres', 'CU', 325555644, 'teodoro1144@mail.com', 'acu1144', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, 'uploads/qr/personas/persona_1144_Teodoro_Mendoza_Torres_20251002_065145.png', NULL),
(1145, NULL, 'Casimira Castro Vega', 'ME', 325555645, 'casimira1145@mail.com', 'acu1145', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, 'uploads/qr/personas/persona_1145_Casimira_Castro_Vega_20251002_064939.png', NULL),
(1146, NULL, 'Plácido Jiménez López', 'BO', 325555646, 'placido1146@mail.com', 'acu1146', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, 'uploads/qr/personas/persona_1146_Placido_Jimenez_Lopez_20251002_065121.png', NULL),
(1147, NULL, 'Visitación Sánchez Díaz', 'CA', 325555647, 'visitacion1147@mail.com', 'acu1147', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, 'uploads/qr/personas/persona_1147_Visitacion_Sanchez_Diaz_20251002_065151.png', NULL),
(1148, NULL, 'Crisanto Herrera Cruz', 'BA', 325555648, 'crisanto1148@mail.com', 'acu1148', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, 'uploads/qr/personas/persona_1148_Crisanto_Herrera_Cruz_20251002_064946.png', NULL),
(1149, NULL, 'Primitiva Vargas León', 'CU', 325555649, 'primitiva1149@mail.com', 'acu1149', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 22:47:55', NULL, 'uploads/qr/personas/persona_1149_Primitiva_Vargas_Leon_20251002_065122.png', NULL),
(1150, NULL, 'Ana Sofía García', 'ME', 310000001, 'anasofia@mail.com', 'est001', 61, 1, 1050, 'Roberto Castro Méndez', 325555550, 310000001, 'roberto1050@mail.com', 'EST', '2025-08-24 23:05:37', NULL, 'uploads/qr/personas/persona_1150_Ana_Sofia_Garcia_20251002_064304.png', NULL),
(1151, NULL, 'Carlos Eduardo López', 'BO', 310000002, 'carloseduardo@mail.com', 'est002', 61, 1, 1051, 'Carmen Ruiz López', 325555551, 310000002, 'carmen1051@mail.com', 'EST', '2025-08-24 23:05:37', NULL, 'uploads/qr/personas/persona_1151_Carlos_Eduardo_Lopez_20251002_064305.png', NULL),
(1169, NULL, 'Emilio Cruz', 'CU', 310000020, 'emilio@mail.com', 'est020', 65, 5, 1069, 'Beatriz Rivera Cruz', 325555569, 310000020, 'beatriz1069@mail.com', 'EST', '2025-08-24 23:05:37', NULL, 'uploads/qr/personas/persona_1169_Emilio_Cruz_20251002_064306.png', NULL),
(1170, NULL, 'Lucía López', 'ME', 310000021, 'lucia@mail.com', 'est021', 71, 1, 1070, 'Mauricio García López', 325555570, 310000021, 'mauricio1070@mail.com', 'EST', '2025-08-24 23:05:37', NULL, 'uploads/qr/personas/persona_1170_Lucia_Lopez_20251002_064308.png', NULL),
(1189, NULL, 'Gonzalo Morales', 'CU', 310000040, 'gonzalo@mail.com', 'est040', 75, 5, 1089, 'Blanca Ruiz Morales', 325555589, 310000040, 'blanca1089@mail.com', 'EST', '2025-08-24 23:05:37', NULL, 'uploads/qr/personas/persona_1189_Gonzalo_Morales_20251002_064309.png', NULL),
(1190, NULL, 'Elena Gómez', 'ME', 310000041, 'elena@mail.com', 'est041', 81, 1, 1090, 'Rodrigo Mendoza Gómez', 325555590, 310000041, 'rodrigo1090@mail.com', 'EST', '2025-08-24 23:05:37', NULL, 'uploads/qr/personas/persona_1190_Elena_Gomez_20251002_064310.png', NULL),
(1209, NULL, 'Crisanto Gómez', 'CU', 310000060, 'crisanto@mail.com', 'est060', 85, 5, 1109, 'Leticia Castro Gómez', 325555609, 310000060, 'leticia1109@mail.com', 'EST', '2025-08-24 23:05:37', NULL, 'uploads/qr/personas/persona_1209_Crisanto_Gomez_20251002_064312.png', NULL),
(1210, NULL, 'Remedios Ruiz', 'ME', 310000061, 'remedios@mail.com', 'est061', 91, 1, 1110, 'Jaime Jiménez Ruiz', 325555610, 310000061, 'jaime1110@mail.com', 'EST', '2025-08-24 23:05:37', NULL, 'uploads/qr/personas/persona_1210_Remedios_Ruiz_20251002_064313.png', NULL),
(1229, NULL, 'Casimiro Morales', 'CU', 310000080, 'casimiro@mail.com', 'est080', 95, 5, 1129, 'Encarnación Sánchez Morales', 325555629, 310000080, 'encarnacion1129@mail.com', 'EST', '2025-08-24 23:05:37', NULL, 'uploads/qr/personas/persona_1229_Casimiro_Morales_20251002_064314.png', NULL),
(1230, NULL, 'Teodora Gómez', 'ME', 310000081, 'teodora@mail.com', 'est081', 101, 1, 1130, 'Emilio Herrera Gómez', 325555630, 310000081, 'emilio1130@mail.com', 'EST', '2025-08-24 23:05:37', NULL, 'uploads/qr/personas/persona_1230_Teodora_Gomez_20251002_064315.png', NULL),
(1249, NULL, 'Casimiro León', 'CU', 310000100, 'casimiroleon@mail.com', 'est100', 105, 5, 1149, 'Primitiva Vargas León', 325555649, 310000100, 'primitiva1149@mail.com', 'EST', '2025-08-24 23:05:37', NULL, 'uploads/qr/personas/persona_1249_Casimiro_Leon_20251002_064317.png', NULL),
(1250, NULL, 'Felipe Silva', 'ME', 310000101, 'felipe@mail.com', 'est101', 111, 1, 2050, 'Escolástico Rivera Méndez', 325555650, 310000101, 'escolastico2050@mail.com', 'EST', '2025-08-24 23:05:37', NULL, 'uploads/qr/personas/persona_1250_Felipe_Silva_20251002_064318.png', NULL),
(1251, NULL, 'Gabriela López', 'BO', 310000102, 'gabriela@mail.com', 'est102', 111, 1, 2051, 'Esperanza García López', 325555651, 310000102, 'esperanza2051@mail.com', 'EST', '2025-08-24 23:05:37', NULL, 'uploads/qr/personas/persona_1251_Gabriela_Lopez_20251002_064319.png', NULL),
(1252, NULL, 'Gertrudis Silva', 'CA', 310000103, 'gertrudis@mail.com', 'est103', 111, 1, 2052, 'Feliciano López Silva', 325555652, 310000103, 'feliciano2052@mail.com', 'EST', '2025-08-24 23:05:37', NULL, 'uploads/qr/personas/persona_1252_Gertrudis_Silva_20251002_064320.png', NULL),
(1253, NULL, 'Hipólito Torres', 'BA', 310000104, 'hipolito@mail.com', 'est104', 111, 1, 2053, 'Gertrudis Mendoza Torres', 325555653, 310000104, 'gertrudis2053@mail.com', 'EST', '2025-08-24 23:05:37', NULL, 'uploads/qr/personas/persona_1253_Hipolito_Torres_20251002_064322.png', NULL),
(1254, NULL, 'Inmaculada Cruz', 'CU', 310000105, 'inmaculada@mail.com', 'est105', 112, 2, 2054, 'Hipólito Moreno Cruz', 325555654, 310000105, 'hipolito2054@mail.com', 'EST', '2025-08-24 23:05:37', NULL, 'uploads/qr/personas/persona_1254_Inmaculada_Cruz_20251002_064323.png', NULL),
(1255, NULL, 'Jacinto Vega', 'ME', 310000106, 'jacinto@mail.com', 'est106', 112, 2, 2055, 'Inmaculada Silva Vega', 325555655, 310000106, 'inmaculada2055@mail.com', 'EST', '2025-08-24 23:05:37', NULL, 'uploads/qr/personas/persona_1255_Jacinto_Vega_20251002_064324.png', NULL),
(1256, NULL, 'Librada Jiménez', 'BO', 310000107, 'librada@mail.com', 'est107', 112, 2, 2056, 'Jacinto Ramos Jiménez', 325555656, 310000107, 'jacinto2056@mail.com', 'EST', '2025-08-24 23:05:37', NULL, 'uploads/qr/personas/persona_1256_Librada_Jimenez_20251002_064325.png', NULL),
(1257, NULL, 'Modesto Rojas', 'CA', 310000108, 'modesto@mail.com', 'est108', 112, 2, 2057, 'Librada Guerrero Rojas', 325555657, 310000108, 'librada2057@mail.com', 'EST', '2025-08-24 23:05:37', NULL, 'uploads/qr/personas/persona_1257_Modesto_Rojas_20251002_064327.png', NULL),
(1258, NULL, 'Nicomedes Sánchez', 'BA', 310000109, 'nicomedes@mail.com', 'est109', 113, 3, 2058, 'Modesto Vega Sánchez', 325555658, 310000109, 'modesto2058@mail.com', 'EST', '2025-08-24 23:05:37', NULL, 'uploads/qr/personas/persona_1258_Nicomedes_Sanchez_20251002_064328.png', NULL),
(1259, NULL, 'Olegario Herrera', 'CU', 310000110, 'olegario@mail.com', 'est110', 113, 3, 2059, 'Nicomedes Castillo Herrera', 325555659, 310000110, 'nicomedes2059@mail.com', 'EST', '2025-08-24 23:05:37', NULL, 'uploads/qr/personas/persona_1259_Olegario_Herrera_20251002_064329.png', NULL),
(1260, NULL, 'Paloma León', 'ME', 310000111, 'paloma@mail.com', 'est111', 113, 3, 2060, 'Olegario Vargas Morales', 325555660, 310000111, 'olegario2060@mail.com', 'EST', '2025-08-24 23:05:37', NULL, 'uploads/qr/personas/persona_1260_Paloma_Leon_20251002_064330.png', NULL),
(1261, NULL, 'Quintero Morales', 'BO', 310000112, 'quintero@mail.com', 'est112', 113, 3, 2061, 'Plácida Flores Ramírez', 325555661, 310000112, 'placida2061@mail.com', 'EST', '2025-08-24 23:05:37', NULL, 'uploads/qr/personas/persona_1261_Quintero_Morales_20251002_064332.png', NULL),
(1262, NULL, 'Remedios Gómez', 'CA', 310000113, 'remedios@mail.com', 'est113', 114, 4, 2062, 'Quintero Martínez Ruiz', 325555662, 310000113, 'quintero2062@mail.com', 'EST', '2025-08-24 23:05:37', NULL, 'uploads/qr/personas/persona_1262_Remedios_Gomez_20251002_064333.png', NULL),
(1263, NULL, 'Severiano Castro', 'BA', 310000114, 'severiano@mail.com', 'est114', 114, 4, 2063, 'Remedios Delgado Castro', 325555663, 310000114, 'remedios2063@mail.com', 'EST', '2025-08-24 23:05:37', NULL, 'uploads/qr/personas/persona_1263_Severiano_Castro_20251002_064334.png', NULL),
(1264, NULL, 'Teodora Gómez', 'CU', 310000115, 'teodoragomez@mail.com', 'est115', 114, 4, 2064, 'Severiano Peña Gómez', 325555664, 310000115, 'severiano2064@mail.com', 'EST', '2025-08-24 23:05:37', NULL, 'uploads/qr/personas/persona_1264_Teodora_Gomez_20251002_064335.png', NULL),
(1265, NULL, 'Urbano Díaz', 'ME', 310000116, 'urbano@mail.com', 'est116', 114, 4, 2065, 'Teodora Ortiz Díaz', 325555665, 310000116, 'teodora2065@mail.com', 'EST', '2025-08-24 23:05:37', NULL, 'uploads/qr/personas/persona_1265_Urbano_Diaz_20251002_064336.png', NULL),
(1266, NULL, 'Visitación Vega', 'BO', 310000117, 'visitacion@mail.com', 'est117', 115, 5, 2066, 'Urbano Acosta León', 325555666, 310000117, 'urbano2066@mail.com', 'EST', '2025-08-24 23:05:37', NULL, 'uploads/qr/personas/persona_1266_Visitacion_Vega_20251002_064338.png', NULL),
(1267, NULL, 'Wenceslao López', 'CA', 310000118, 'wenceslao@mail.com', 'est118', 115, 5, 2067, 'Visitación Muñoz Torres', 325555667, 310000118, 'visitacion2067@mail.com', 'EST', '2025-08-24 23:05:37', NULL, 'uploads/qr/personas/persona_1267_Wenceslao_Lopez_20251002_064339.png', NULL),
(1268, NULL, 'Ximena Díaz', 'BA', 310000119, 'ximena@mail.com', 'est119', 115, 5, 2068, 'Wenceslao Moreno Silva', 325555668, 310000119, 'wenceslao2068@mail.com', 'EST', '2025-08-24 23:05:37', NULL, 'uploads/qr/personas/persona_1268_Ximena_Diaz_20251002_064340.png', NULL),
(1269, NULL, 'Yolanda Cruz', 'CU', 310000120, 'yolanda@mail.com', 'est120', 115, 5, 2069, 'Zenobia Rivera Cruz', 325555669, 310000120, 'zenobia2069@mail.com', 'EST', '2025-08-24 23:05:37', NULL, 'uploads/qr/personas/persona_1269_Yolanda_Cruz_20251002_064341.png', NULL),
(2050, NULL, 'Escolástico Rivera Méndez', 'ME', 325555650, 'escolastico2050@mail.com', 'acu2050', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 23:05:37', NULL, 'uploads/qr/personas/persona_2050_Escolastico_Rivera_Mendez_20251002_065002.png', NULL),
(2051, NULL, 'Esperanza García López', 'BO', 325555651, 'esperanza2051@mail.com', 'acu2051', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 23:05:37', NULL, 'uploads/qr/personas/persona_2051_Esperanza_Garcia_Lopez_20251002_065004.png', NULL),
(2069, NULL, 'Zenobia Rivera Cruz', 'CU', 325555669, 'zenobia2069@mail.com', 'acu2069', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ACU', '2025-08-24 23:05:37', NULL, 'uploads/qr/personas/persona_2069_Zenobia_Rivera_Cruz_20251002_065154.png', NULL),
(2070, NULL, 'Bri', 'ME', 5824815, 'baenaandres765@gmail.com', '123456', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'DOC', NULL, NULL, 'uploads/qr/personas/persona_2070_Bri_20251002_064528.png', NULL),
(2071, NULL, 'Jorge', 'ME', 2147483647, 'admiusnddid@gmail.com', '123456858', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'DOC', NULL, NULL, 'uploads/qr/personas/persona_2071_Jorge_20251002_064531.png', NULL),
(2072, NULL, 'Carlota', 'BO', 34567890, 'carlota@gmail.com', '12376', 65, 3, NULL, NULL, NULL, NULL, NULL, 'EST', '2025-10-02 00:26:25', NULL, 'uploads/qr/personas/persona_2072_Carlota_20251002_072641.png', NULL);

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
  `nombre_evento` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `descripcion` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `fecha_propuesta` date DEFAULT NULL,
  `hora_propuesta` time DEFAULT NULL,
  `ubicacion` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `materia` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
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
-- Indices de la tabla `evento_responsable`
--
ALTER TABLE `evento_responsable`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_evento_responsable` (`cod_evento`,`id_responsable`),
  ADD KEY `idx_cod_evento` (`cod_evento`),
  ADD KEY `idx_responsable` (`id_responsable`),
  ADD KEY `idx_tipo` (`tipo_responsabilidad`),
  ADD KEY `idx_activo` (`activo`);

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `entrada_institucion`
--
ALTER TABLE `entrada_institucion`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `evento_responsable`
--
ALTER TABLE `evento_responsable`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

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
-- Filtros para la tabla `evento_responsable`
--
ALTER TABLE `evento_responsable`
  ADD CONSTRAINT `fk_er_evento` FOREIGN KEY (`cod_evento`) REFERENCES `evento` (`cod_evento`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_er_responsable` FOREIGN KEY (`id_responsable`) REFERENCES `persona` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE;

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
