-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 28-03-2026 a las 01:57:53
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
-- Base de datos: `laravel`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `alumnos`
--

CREATE TABLE `alumnos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `apellido_paterno` varchar(255) NOT NULL,
  `apellido_materno` varchar(255) DEFAULT NULL,
  `correo` varchar(255) NOT NULL,
  `matricula` varchar(255) NOT NULL,
  `estado` enum('activo','inactivo') NOT NULL DEFAULT 'activo',
  `fecha_nacimiento` date DEFAULT NULL,
  `descripcion` text DEFAULT NULL,
  `carrera_id` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `alumnos`
--

INSERT INTO `alumnos` (`id`, `nombre`, `apellido_paterno`, `apellido_materno`, `correo`, `matricula`, `estado`, `fecha_nacimiento`, `descripcion`, `carrera_id`, `deleted_at`, `created_at`, `updated_at`, `user_id`) VALUES
(191, 'NAYEON', 'TWICE', 'ORTIZ', 'NAYEON@gmail.com', '2021452111', 'activo', '0222-02-02', NULL, 5, NULL, '2026-02-04 10:21:59', '2026-02-04 10:21:59', 167),
(192, 'JOEL ABRAHAM', 'OLIVERA', 'ORTIZ', 'kokoko@gmail.com', '34353534', 'activo', '0333-03-31', NULL, 3, NULL, '2026-02-05 07:57:20', '2026-02-05 09:12:38', 170),
(194, 'HUGO', 'HUGO', 'HUGO', 'hugohugSDSDSDo@gmail.com', '2021456323', 'activo', '2323-03-23', NULL, 3, NULL, '2026-02-05 08:33:16', '2026-02-05 10:57:31', 173),
(195, 'wicho', 'hernan', 'Hernandez', 'wichinhernandez@gmail.com', '236546675', 'activo', '0222-02-02', NULL, 1, NULL, '2026-02-05 09:12:13', '2026-02-05 09:12:13', 181),
(196, 'JOEL ABRAHAM', 'OLIVERA', 'ORTIZ', 'ko32323koko@gmail.com', '20214563545', 'activo', '0323-02-23', NULL, 5, NULL, '2026-02-05 10:47:49', '2026-02-05 11:10:31', 182),
(197, 'Carlitos', 'Cristobal', 'Valle', 'Carlitos1@gmail.com', '20214500', 'activo', '2003-11-02', NULL, 1, NULL, '2026-02-07 04:43:23', '2026-02-07 20:23:38', 186),
(198, 'JOEL ABRAHAM', 'OLIVERA', 'ORTIZ', 'fswrewrwrdfsdfsd@gmail.com', 'r3254354535', 'activo', '2001-01-13', NULL, 3, NULL, '2026-02-13 02:03:49', '2026-02-13 02:03:49', 188);

--
-- Disparadores `alumnos`
--
DELIMITER $$
CREATE TRIGGER `after_alumno_insert` AFTER INSERT ON `alumnos` FOR EACH ROW BEGIN
    -- Asignar automáticamente los 3 tests al nuevo alumno
    INSERT INTO alumno_test_asignacion (
        alumno_id,
        test_numero,
        fecha_asignacion,
        created_at,
        updated_at
    ) VALUES 
    (NEW.id, 'test_bigfive', NOW(), NOW(), NOW()),
    (NEW.id, 'test_tmms24', NOW(), NOW(), NOW()),
    (NEW.id, 'test_terman', NOW(), NOW(), NOW());
END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `trg_auto_create_user_for_alumno` BEFORE INSERT ON `alumnos` FOR EACH ROW BEGIN
    DECLARE v_user_id BIGINT UNSIGNED;
    DECLARE v_user_exists INT DEFAULT 0;
    
    -- Verificar si ya existe un usuario con ese correo
    SELECT COUNT(*) INTO v_user_exists 
    FROM users 
    WHERE email = NEW.correo;
    
    -- Si NO existe usuario, crearlo
    IF v_user_exists = 0 THEN
        INSERT INTO users (
            name,
            email,
            password,
            rol_id,
            email_verified_at,
            created_at,
            updated_at
        ) VALUES (
            -- Concatenar nombre completo igual que en PHP
            CONCAT(
                NEW.nombre, 
                ' ', 
                NEW.apellido_paterno, 
                IF(NEW.apellido_materno IS NOT NULL AND NEW.apellido_materno != '', 
                   CONCAT(' ', NEW.apellido_materno), 
                   '')
            ),
            NEW.correo,
            -- La matrícula como contraseña (hasheada con SHA2 como ejemplo)
            -- NOTA: Laravel usa bcrypt, pero en MySQL usamos SHA2
            SHA2(CONCAT(NEW.matricula, 'salt'), 256),
            4, -- rol_id para ALUMNO
            NOW(), -- email_verified_at = now()
            NOW(), -- created_at
            NOW()  -- updated_at
        );
        
        SET v_user_id = LAST_INSERT_ID();
    ELSE
        -- Si ya existe, obtener el ID
        SELECT id INTO v_user_id 
        FROM users 
        WHERE email = NEW.correo 
        LIMIT 1;
    END IF;
    
    -- Asignar el user_id al alumno
    SET NEW.user_id = v_user_id;
    
    -- Establecer valores por defecto si son NULL
    IF NEW.estado IS NULL THEN
        SET NEW.estado = 'activo';
    END IF;
    
    IF NEW.created_at IS NULL THEN
        SET NEW.created_at = NOW();
    END IF;
    
    IF NEW.updated_at IS NULL THEN
        SET NEW.updated_at = NOW();
    END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `alumno_test_asignacion`
--

CREATE TABLE `alumno_test_asignacion` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `alumno_id` bigint(20) UNSIGNED NOT NULL,
  `test_numero` varchar(255) NOT NULL,
  `fecha_asignacion` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `estado` enum('pendiente','completado','bloqueado') DEFAULT 'pendiente',
  `intentos` int(11) DEFAULT 0,
  `ultimo_intento` timestamp NULL DEFAULT NULL,
  `puede_reintentar` tinyint(1) DEFAULT 1,
  `completado` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `alumno_test_asignacion`
--

INSERT INTO `alumno_test_asignacion` (`id`, `alumno_id`, `test_numero`, `fecha_asignacion`, `created_at`, `updated_at`, `estado`, `intentos`, `ultimo_intento`, `puede_reintentar`, `completado`) VALUES
(446, 191, 'test_bigfive', '2026-02-04 04:21:59', '2026-02-04 04:21:59', '2026-02-07 20:39:09', 'pendiente', 1, '2026-02-07 20:39:09', 1, 0),
(447, 191, 'test_tmms24', '2026-02-04 04:21:59', '2026-02-04 04:21:59', '2026-02-07 20:35:50', 'completado', 1, '2026-02-07 20:35:18', 0, 1),
(449, 192, 'test_bigfive', '2026-02-05 01:57:20', '2026-02-05 01:57:20', '2026-02-05 01:57:20', 'pendiente', 0, NULL, 1, 0),
(450, 192, 'test_tmms24', '2026-02-05 01:57:20', '2026-02-05 01:57:20', '2026-02-05 01:57:20', 'pendiente', 0, NULL, 1, 0),
(451, 192, 'test_tmms24', '2026-02-05 01:57:20', '2026-02-05 01:57:20', '2026-02-05 01:57:20', 'pendiente', 0, NULL, 1, 0),
(455, 194, 'test_bigfive', '2026-02-05 02:33:16', '2026-02-05 02:33:16', '2026-02-05 02:33:16', 'pendiente', 0, NULL, 1, 0),
(456, 194, 'test_tmms24', '2026-02-05 02:33:16', '2026-02-05 02:33:16', '2026-02-05 02:33:16', 'pendiente', 0, NULL, 1, 0),
(457, 194, 'test_tmms24', '2026-02-05 02:33:16', '2026-02-05 02:33:16', '2026-02-05 02:33:16', 'pendiente', 0, NULL, 1, 0),
(458, 195, 'test_bigfive', '2026-02-05 03:12:13', '2026-02-05 03:12:13', '2026-02-05 03:12:13', 'pendiente', 0, NULL, 1, 0),
(461, 196, 'test_bigfive', '2026-02-05 04:47:49', '2026-02-05 04:47:49', '2026-02-05 04:47:49', 'pendiente', 0, NULL, 1, 0),
(462, 196, 'test_tmms24', '2026-02-05 04:47:49', '2026-02-05 04:47:49', '2026-02-05 04:47:49', 'pendiente', 0, NULL, 1, 0),
(463, 196, 'test_tmms24', '2026-02-05 04:47:49', '2026-02-05 04:47:49', '2026-02-05 04:47:49', 'pendiente', 0, NULL, 1, 0),
(464, 191, 'test_terman', '2026-02-05 05:31:27', '2026-02-05 05:31:27', '2026-02-07 20:39:02', 'pendiente', 1, '2026-02-07 20:39:02', 1, 0),
(465, 195, 'test_terman', '2026-02-05 08:22:02', '2026-02-05 08:22:02', '2026-02-05 08:22:02', 'pendiente', 0, NULL, 1, 0),
(466, 195, 'test_tmms24', '2026-02-06 01:53:03', '2026-02-06 01:53:03', '2026-02-06 01:53:03', 'pendiente', 0, NULL, 1, 0),
(467, 197, 'test_bigfive', '2026-02-07 04:43:23', '2026-02-07 04:43:23', '2026-02-23 04:39:26', 'completado', 6, '2026-02-23 04:39:01', 0, 1),
(470, 197, 'test_tmms24', '2026-02-07 20:19:28', '2026-02-07 20:19:28', '2026-02-23 04:43:20', 'completado', 5, '2026-02-23 04:40:39', 0, 1),
(471, 197, 'test_terman', '2026-02-07 20:31:56', '2026-02-07 20:31:56', '2026-02-23 04:50:41', 'completado', 7, '2026-02-23 04:45:24', 0, 1),
(472, 198, 'test_bigfive', '2026-02-13 02:03:49', '2026-02-13 02:03:49', '2026-02-13 02:03:49', 'pendiente', 0, NULL, 1, 0),
(473, 198, 'test_tmms24', '2026-02-13 02:03:49', '2026-02-13 02:03:49', '2026-02-13 02:03:49', 'pendiente', 0, NULL, 1, 0),
(474, 198, 'test_terman', '2026-02-13 02:03:49', '2026-02-13 02:03:49', '2026-02-13 02:03:49', 'pendiente', 0, NULL, 1, 0);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `anamnesis`
--

CREATE TABLE `anamnesis` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `alumno_id` bigint(20) UNSIGNED NOT NULL,
  `fecha_cuestionario` date NOT NULL,
  `curso_actual` varchar(100) DEFAULT NULL,
  `repitencia` enum('si','no') DEFAULT 'no',
  `repitencia_curso` varchar(100) DEFAULT NULL,
  `repitencia_anio` varchar(10) DEFAULT NULL,
  `numero_hijos` int(11) DEFAULT NULL,
  `lugar_ocupado` varchar(50) DEFAULT NULL,
  `personas_vive` text DEFAULT NULL,
  `persona_responsable` varchar(255) DEFAULT NULL,
  `padre_nombre` varchar(255) DEFAULT NULL,
  `padre_edad` int(11) DEFAULT NULL,
  `padre_escolaridad` varchar(100) DEFAULT NULL,
  `padre_ocupacion` varchar(100) DEFAULT NULL,
  `madre_nombre` varchar(255) DEFAULT NULL,
  `madre_edad` int(11) DEFAULT NULL,
  `madre_escolaridad` varchar(100) DEFAULT NULL,
  `madre_ocupacion` varchar(100) DEFAULT NULL,
  `relacion_madre` enum('excelente','buena','regular','mala') DEFAULT NULL,
  `relacion_padre` enum('excelente','buena','regular','mala') DEFAULT NULL,
  `relacion_hermanos` enum('excelente','buena','regular','mala') DEFAULT NULL,
  `relacion_otros` enum('excelente','buena','regular','mala') DEFAULT NULL,
  `sala_cuna` text DEFAULT NULL,
  `edad_ingreso_sala` varchar(50) DEFAULT NULL,
  `prebasica` text DEFAULT NULL,
  `edad_ingreso_prebasica` varchar(50) DEFAULT NULL,
  `basica` text DEFAULT NULL,
  `edad_ingreso_basica` varchar(50) DEFAULT NULL,
  `cambios_colegio` text DEFAULT NULL,
  `colegio_anterior` text DEFAULT NULL,
  `embarazo_enfermedades` text DEFAULT NULL,
  `embarazo_medicamentos` text DEFAULT NULL,
  `embarazo_perdida` text DEFAULT NULL,
  `embarazo_nutricional` text DEFAULT NULL,
  `embarazo_emocional` text DEFAULT NULL,
  `parto_semanas` varchar(20) DEFAULT NULL,
  `parto_peso` varchar(20) DEFAULT NULL,
  `parto_talla` varchar(20) DEFAULT NULL,
  `parto_apgar` varchar(20) DEFAULT NULL,
  `parto_problemas` text DEFAULT NULL,
  `postnatal_tratamientos` text DEFAULT NULL,
  `postnatal_encefalitis` enum('si','no') DEFAULT 'no',
  `postnatal_meningitis` enum('si','no') DEFAULT 'no',
  `postnatal_poliomielitis` enum('si','no') DEFAULT 'no',
  `postnatal_tuberculosis` enum('si','no') DEFAULT 'no',
  `postnatal_hepatitis` enum('si','no') DEFAULT 'no',
  `postnatal_perdida_conciencia` enum('si','no') DEFAULT 'no',
  `postnatal_operaciones` text DEFAULT NULL,
  `postnatal_problemas_vision` enum('si','no') DEFAULT 'no',
  `postnatal_anteojos` enum('si','no') DEFAULT 'no',
  `postnatal_tipo_anteojos` varchar(100) DEFAULT NULL,
  `postnatal_problemas_audicion` enum('si','no') DEFAULT 'no',
  `postnatal_tipo_audicion` varchar(100) DEFAULT NULL,
  `controlo_cabeza` varchar(50) DEFAULT NULL,
  `se_sento` varchar(50) DEFAULT NULL,
  `se_paro` varchar(50) DEFAULT NULL,
  `camino` varchar(50) DEFAULT NULL,
  `controlo_esfinter` varchar(50) DEFAULT NULL,
  `durmiro_solo` varchar(50) DEFAULT NULL,
  `primeras_palabras` varchar(50) DEFAULT NULL,
  `oraciones` varchar(50) DEFAULT NULL,
  `comprendio_instrucciones` varchar(50) DEFAULT NULL,
  `eval_neurologica` enum('si','no') DEFAULT 'no',
  `eval_neurologica_fecha` varchar(50) DEFAULT NULL,
  `eval_psicologica` enum('si','no') DEFAULT 'no',
  `eval_psicologica_fecha` varchar(50) DEFAULT NULL,
  `eval_psiquiatrica` enum('si','no') DEFAULT 'no',
  `eval_psiquiatrica_fecha` varchar(50) DEFAULT NULL,
  `eval_psicopedagogica` enum('si','no') DEFAULT 'no',
  `eval_psicopedagogica_fecha` varchar(50) DEFAULT NULL,
  `problemas_dormir` enum('si','no') DEFAULT 'no',
  `horas_sueno` varchar(20) DEFAULT NULL,
  `habitos_estudio` enum('si','no') DEFAULT 'no',
  `cuales_habitos` text DEFAULT NULL,
  `actividades_intereses` text DEFAULT NULL,
  `autoestima_tolerancia` text DEFAULT NULL,
  `observaciones` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `anamnesis`
--

INSERT INTO `anamnesis` (`id`, `alumno_id`, `fecha_cuestionario`, `curso_actual`, `repitencia`, `repitencia_curso`, `repitencia_anio`, `numero_hijos`, `lugar_ocupado`, `personas_vive`, `persona_responsable`, `padre_nombre`, `padre_edad`, `padre_escolaridad`, `padre_ocupacion`, `madre_nombre`, `madre_edad`, `madre_escolaridad`, `madre_ocupacion`, `relacion_madre`, `relacion_padre`, `relacion_hermanos`, `relacion_otros`, `sala_cuna`, `edad_ingreso_sala`, `prebasica`, `edad_ingreso_prebasica`, `basica`, `edad_ingreso_basica`, `cambios_colegio`, `colegio_anterior`, `embarazo_enfermedades`, `embarazo_medicamentos`, `embarazo_perdida`, `embarazo_nutricional`, `embarazo_emocional`, `parto_semanas`, `parto_peso`, `parto_talla`, `parto_apgar`, `parto_problemas`, `postnatal_tratamientos`, `postnatal_encefalitis`, `postnatal_meningitis`, `postnatal_poliomielitis`, `postnatal_tuberculosis`, `postnatal_hepatitis`, `postnatal_perdida_conciencia`, `postnatal_operaciones`, `postnatal_problemas_vision`, `postnatal_anteojos`, `postnatal_tipo_anteojos`, `postnatal_problemas_audicion`, `postnatal_tipo_audicion`, `controlo_cabeza`, `se_sento`, `se_paro`, `camino`, `controlo_esfinter`, `durmiro_solo`, `primeras_palabras`, `oraciones`, `comprendio_instrucciones`, `eval_neurologica`, `eval_neurologica_fecha`, `eval_psicologica`, `eval_psicologica_fecha`, `eval_psiquiatrica`, `eval_psiquiatrica_fecha`, `eval_psicopedagogica`, `eval_psicopedagogica_fecha`, `problemas_dormir`, `horas_sueno`, `habitos_estudio`, `cuales_habitos`, `actividades_intereses`, `autoestima_tolerancia`, `observaciones`, `created_at`, `updated_at`) VALUES
(12, 191, '2026-02-05', '6° Básico', 'no', 'No aplica', 'No aplica', 2, 'Hijo mayor', 'Madre, padre y hermana menor', 'Madre', 'Juan Carlos Pérez Soto', 42, 'Educación media completa', 'Técnico en mantenimiento', 'María Fernanda López Díaz', 39, 'Educación superior completa', 'Enfermera', 'excelente', 'buena', 'buena', 'buena', 'SI', 'Desde 1 año hasta 4 años', 'SI', '5 a 6 años', 'Completa hasta la fecha', 'Desde los 6 años', 'Cambio en 3° Básico por traslado de domicilio. Buena adaptación social y académica.', 'Buen rendimiento académico y adecuada conducta.', 'Ninguna relevante', 'Vitaminas prenatales', 'No presenta', 'Adecuado', 'Estable', '39 semanas', '3.200 g', '50 cm', '9/9', 'Ninguno', 'Ninguno', 'no', 'no', 'no', 'no', 'no', 'no', 'Hospitalización por bronquitis a los 3 años (3 días).', 'no', 'no', NULL, 'no', NULL, '3 meses', '6 meses', '10 meses', '12 meses', '2 años', '3 años', '1 año', '2 años', '1 año y 6 meses', 'no', NULL, 'no', NULL, 'no', NULL, 'no', NULL, 'no', '9 horas', 'si', 'estudiar por las noches y talleres de ingles', 'Jugar fútbol, videojuegos moderados, ver series infantiles y compartir con amigos.', 'Autoestima adecuada, tolera la frustración con apoyo adulto.', 'Alumno participativo, respetuoso y con buena disposición para el aprendizaje.', '2026-02-05 07:20:48', '2026-02-05 07:20:48'),
(13, 191, '2026-02-05', '6° Básico', 'no', 'No aplica', 'No aplica', 2, 'Hijo mayor', 'sd', 'Madre', 'Juan Carlos Pérez Soto', 42, 'Educación media completa', 'Técnico en mantenimiento', 'María Fernanda López Díaz', 39, 'Educación superior completa', 'Enfermera', 'regular', 'buena', 'mala', 'regular', 'sd', 'Desde 1 año hasta 4 años', 'sds', '5 a 6 años', 'dsd', 'Desde los 6 años', 'sd', 'dsd', 'sds', 'ds', 'No presenta', 'sd', 'ds', '39 semanas', '3.200 g', '50 cm', '9/9', 'dsd', 'sd', 'no', 'no', 'no', 'no', 'no', 'no', 'dsdsd', 'no', 'no', NULL, 'no', NULL, '3 meses', '6 meses', '10 meses', '12 meses', '2 años', '3 años', '1 año', '2 años', '1 año y 6 meses', 'no', NULL, 'no', NULL, 'no', NULL, 'no', NULL, 'no', '9 horas', 'no', NULL, 'sdsd', 'sds', 'dsdsd', '2026-02-05 07:31:03', '2026-02-05 07:31:03'),
(14, 191, '2026-02-07', '6° Básico', 'no', 'No aplica', 'No aplica', 2, 'Hijo mayor', 'erwr', 'Madre', 'Juan Carlos Pérez Soto', 42, 'Educación media completa', 'Técnico en mantenimiento', 'María Fernanda López Díaz', 39, 'Educación superior completa', 'Enfermera', 'buena', 'regular', 'buena', 'regular', 'wr', 'Desde 1 año hasta 4 años', 'wrwr', '5 a 6 años', 'wrwwr', 'Desde los 6 años', 'wrw', 'rwrw', 'wrwr', 'wr', 'No presenta', 'wrwr', 'wrwr', '39 semanas', '3.200 g', '50 cm', '9/9', 'wrwr', 'wrwr', 'no', 'no', 'no', 'no', 'no', 'no', 'wrwr', 'no', 'no', NULL, 'no', NULL, '3 meses', '6 meses', '10 meses', '12 meses', '2 años', '3 años', '1 año', '2 años', '1 año y 6 meses', 'no', NULL, 'no', NULL, 'no', NULL, 'no', NULL, 'no', '9 horas', 'no', NULL, 'wrwrwrwr', 'wrwrwrwrwrw', 'rwrwrwwrwwtgrfgrawg', '2026-02-07 20:34:07', '2026-02-07 20:34:07');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `bigfive_preguntas`
--

CREATE TABLE `bigfive_preguntas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `enunciado` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `bigfive_preguntas`
--

INSERT INTO `bigfive_preguntas` (`id`, `enunciado`, `created_at`, `updated_at`) VALUES
(1, 'Soy el alma de la fiesta.', '2025-12-01 23:46:29', '2025-12-01 23:46:29'),
(2, 'Me solidarizo con los sentimientos de los demás.', '2025-12-01 23:46:29', '2025-12-01 23:46:29'),
(3, 'Hago las tareas de inmediato.', '2025-12-01 23:46:29', '2025-12-01 23:46:29'),
(4, 'Tengo frecuentes cambios de humor.', '2025-12-01 23:46:29', '2025-12-01 23:46:29'),
(5, 'Tengo la imaginación vívida.', '2025-12-01 23:46:29', '2025-12-01 23:46:29'),
(6, 'No hablo demasiado.', '2025-12-01 23:46:29', '2025-12-01 23:46:29'),
(7, 'No me intereso en los problemas de los demás.', '2025-12-01 23:46:29', '2025-12-01 23:46:29'),
(8, 'Con frecuencia olvido colocar las cosas de vuelta a donde pertenecen.', '2025-12-01 23:46:29', '2025-12-01 23:46:29'),
(9, 'La mayor parte del tiempo estoy relajado(a).', '2025-12-01 23:46:29', '2025-12-01 23:46:29'),
(10, 'No estoy interesado(a) en las ideas abstractas.', '2025-12-01 23:46:29', '2025-12-01 23:46:29'),
(11, 'Hablo con muchas personas distintas en las fiestas.', '2025-12-01 23:46:29', '2025-12-01 23:46:29'),
(12, 'Siento las emociones de los demás.', '2025-12-01 23:46:29', '2025-12-01 23:46:29'),
(13, 'Me gusta el orden.', '2025-12-01 23:46:29', '2025-12-01 23:46:29'),
(14, 'Me enojo con facilidad.', '2025-12-01 23:46:29', '2025-12-01 23:46:29'),
(15, 'Tengo dificultad para entender las ideas abstractas.', '2025-12-01 23:46:29', '2025-12-01 23:46:29'),
(16, 'Me mantengo en segundo plano.', '2025-12-01 23:46:29', '2025-12-01 23:46:29'),
(17, 'En realidad no estoy interesado(a) en los demás.', '2025-12-01 23:46:29', '2025-12-01 23:46:29'),
(18, 'Hago un desorden con las cosas.', '2025-12-01 23:46:29', '2025-12-01 23:46:29'),
(19, 'Rara vez me siento triste.', '2025-12-01 23:46:29', '2025-12-01 23:46:29'),
(20, 'No tengo una buena imaginación.', '2025-12-01 23:46:29', '2025-12-01 23:46:29'),
(21, 'No me importa ser el centro de atención.', '2025-12-01 23:46:29', '2025-12-01 23:46:29'),
(22, 'Hago que las personas se sientan cómodas.', '2025-12-01 23:46:29', '2025-12-01 23:46:29'),
(23, 'Presto atención a los detalles.', '2025-12-01 23:46:29', '2025-12-01 23:46:29'),
(24, 'Con facilidad me molesto.', '2025-12-01 23:46:29', '2025-12-01 23:46:29'),
(25, 'Estoy lleno(a) de ideas.', '2025-12-01 23:46:29', '2025-12-01 23:46:29');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `bigfive_respuestas`
--

CREATE TABLE `bigfive_respuestas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `test_id` bigint(20) UNSIGNED NOT NULL,
  `pregunta_id` bigint(20) UNSIGNED NOT NULL,
  `alumno_id` bigint(20) UNSIGNED NOT NULL,
  `respuesta` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `bigfive_respuestas`
--

INSERT INTO `bigfive_respuestas` (`id`, `test_id`, `pregunta_id`, `alumno_id`, `respuesta`, `created_at`, `updated_at`) VALUES
(327, 15, 1, 195, 2, '2026-02-05 07:20:05', '2026-02-05 07:20:05'),
(328, 15, 2, 195, 4, '2026-02-05 07:20:06', '2026-02-05 07:20:06'),
(329, 15, 3, 195, 3, '2026-02-05 07:20:06', '2026-02-05 07:20:06'),
(330, 15, 4, 195, 1, '2026-02-05 07:20:07', '2026-02-05 07:20:07'),
(331, 15, 5, 195, 5, '2026-02-05 07:20:10', '2026-02-05 07:20:10'),
(332, 15, 6, 195, 2, '2026-02-05 07:20:10', '2026-02-05 07:20:10'),
(333, 15, 7, 195, 5, '2026-02-05 07:20:11', '2026-02-05 07:20:11'),
(334, 15, 8, 195, 1, '2026-02-05 07:20:14', '2026-02-05 07:20:14'),
(335, 15, 9, 195, 3, '2026-02-05 07:20:15', '2026-02-05 07:20:15'),
(336, 15, 10, 195, 5, '2026-02-05 07:20:16', '2026-02-05 07:20:16'),
(337, 15, 11, 195, 3, '2026-02-05 07:20:16', '2026-02-05 07:20:16'),
(338, 15, 12, 195, 2, '2026-02-05 07:20:17', '2026-02-05 07:20:17'),
(339, 15, 13, 195, 2, '2026-02-05 07:20:18', '2026-02-05 07:20:18'),
(340, 15, 14, 195, 4, '2026-02-05 07:20:19', '2026-02-05 07:20:19'),
(341, 15, 15, 195, 1, '2026-02-05 07:20:19', '2026-02-05 07:20:19'),
(342, 15, 16, 195, 2, '2026-02-05 07:20:20', '2026-02-05 07:20:20'),
(343, 15, 17, 195, 4, '2026-02-05 07:20:21', '2026-02-05 07:20:21'),
(344, 15, 18, 195, 3, '2026-02-05 07:20:21', '2026-02-05 07:20:21'),
(345, 15, 19, 195, 5, '2026-02-05 07:20:22', '2026-02-05 07:20:22'),
(346, 15, 20, 195, 2, '2026-02-05 07:20:23', '2026-02-05 07:20:23'),
(347, 15, 21, 195, 3, '2026-02-05 07:20:24', '2026-02-05 07:20:24'),
(348, 15, 22, 195, 4, '2026-02-05 07:20:24', '2026-02-05 07:20:24'),
(349, 15, 23, 195, 2, '2026-02-05 07:20:25', '2026-02-05 07:20:25'),
(350, 15, 24, 195, 5, '2026-02-05 07:20:26', '2026-02-05 07:20:26'),
(351, 15, 25, 195, 1, '2026-02-05 07:20:26', '2026-02-05 07:20:26'),
(352, 16, 1, 195, 3, '2026-02-06 01:39:06', '2026-02-06 01:39:06'),
(353, 16, 2, 195, 2, '2026-02-06 01:39:07', '2026-02-06 01:39:07'),
(354, 16, 3, 195, 4, '2026-02-06 01:39:07', '2026-02-06 01:39:07'),
(355, 16, 4, 195, 1, '2026-02-06 01:39:08', '2026-02-06 01:39:08'),
(356, 16, 5, 195, 5, '2026-02-06 01:39:09', '2026-02-06 01:39:09'),
(357, 16, 6, 195, 4, '2026-02-06 01:39:10', '2026-02-06 01:39:10'),
(358, 16, 7, 195, 2, '2026-02-06 01:39:10', '2026-02-06 01:39:10'),
(359, 16, 8, 195, 3, '2026-02-06 01:39:11', '2026-02-06 01:39:11'),
(360, 16, 9, 195, 4, '2026-02-06 01:39:11', '2026-02-06 01:39:11'),
(361, 16, 10, 195, 1, '2026-02-06 01:39:12', '2026-02-06 01:39:12'),
(362, 16, 11, 195, 4, '2026-02-06 01:39:13', '2026-02-06 01:39:13'),
(363, 16, 12, 195, 2, '2026-02-06 01:39:13', '2026-02-06 01:39:13'),
(364, 16, 13, 195, 5, '2026-02-06 01:39:14', '2026-02-06 01:39:14'),
(365, 16, 14, 195, 4, '2026-02-06 01:39:15', '2026-02-06 01:39:15'),
(366, 16, 15, 195, 2, '2026-02-06 01:39:15', '2026-02-06 01:39:15'),
(367, 16, 16, 195, 1, '2026-02-06 01:39:16', '2026-02-06 01:39:16'),
(368, 16, 17, 195, 3, '2026-02-06 01:39:17', '2026-02-06 01:39:17'),
(369, 16, 18, 195, 2, '2026-02-06 01:39:17', '2026-02-06 01:39:17'),
(370, 16, 19, 195, 4, '2026-02-06 01:39:18', '2026-02-06 01:39:18'),
(371, 16, 20, 195, 3, '2026-02-06 01:39:19', '2026-02-06 01:39:19'),
(372, 16, 21, 195, 5, '2026-02-06 01:39:20', '2026-02-06 01:39:20'),
(373, 16, 22, 195, 4, '2026-02-06 01:39:20', '2026-02-06 01:39:20'),
(374, 16, 23, 195, 2, '2026-02-06 01:39:21', '2026-02-06 01:39:21'),
(375, 16, 24, 195, 1, '2026-02-06 01:39:22', '2026-02-06 01:39:22'),
(376, 16, 25, 195, 3, '2026-02-06 01:39:23', '2026-02-06 01:39:23'),
(377, 17, 1, 195, 2, '2026-02-06 01:44:49', '2026-02-06 01:44:49'),
(378, 17, 2, 195, 3, '2026-02-06 01:44:49', '2026-02-06 01:44:49'),
(379, 17, 3, 195, 4, '2026-02-06 01:44:50', '2026-02-06 01:44:50'),
(380, 17, 4, 195, 5, '2026-02-06 01:44:50', '2026-02-06 01:44:50'),
(381, 17, 5, 195, 1, '2026-02-06 01:44:51', '2026-02-06 01:44:51'),
(382, 17, 6, 195, 2, '2026-02-06 01:44:52', '2026-02-06 01:44:52'),
(383, 17, 7, 195, 3, '2026-02-06 01:44:53', '2026-02-06 01:44:53'),
(384, 17, 8, 195, 4, '2026-02-06 01:44:53', '2026-02-06 01:44:53'),
(385, 17, 9, 195, 5, '2026-02-06 01:44:54', '2026-02-06 01:44:54'),
(386, 17, 10, 195, 3, '2026-02-06 01:44:55', '2026-02-06 01:44:55'),
(387, 17, 11, 195, 2, '2026-02-06 01:44:55', '2026-02-06 01:44:55'),
(388, 17, 12, 195, 1, '2026-02-06 01:44:56', '2026-02-06 01:44:56'),
(389, 17, 13, 195, 3, '2026-02-06 01:44:57', '2026-02-06 01:44:57'),
(390, 17, 14, 195, 4, '2026-02-06 01:44:57', '2026-02-06 01:44:57'),
(391, 17, 15, 195, 2, '2026-02-06 01:44:58', '2026-02-06 01:44:58'),
(392, 17, 16, 195, 5, '2026-02-06 01:44:58', '2026-02-06 01:44:58'),
(393, 17, 17, 195, 1, '2026-02-06 01:44:59', '2026-02-06 01:44:59'),
(394, 17, 18, 195, 2, '2026-02-06 01:45:00', '2026-02-06 01:45:00'),
(395, 17, 19, 195, 3, '2026-02-06 01:45:00', '2026-02-06 01:45:00'),
(396, 17, 20, 195, 4, '2026-02-06 01:45:01', '2026-02-06 01:45:01'),
(397, 17, 21, 195, 2, '2026-02-06 01:45:02', '2026-02-06 01:45:02'),
(398, 17, 22, 195, 4, '2026-02-06 01:45:03', '2026-02-06 01:45:03'),
(399, 17, 23, 195, 2, '2026-02-06 01:45:04', '2026-02-06 01:45:04'),
(400, 17, 24, 195, 5, '2026-02-06 01:45:05', '2026-02-06 01:45:05'),
(401, 17, 25, 195, 4, '2026-02-06 01:45:05', '2026-02-06 01:45:05'),
(402, 18, 1, 195, 2, '2026-02-06 02:03:20', '2026-02-06 02:03:20'),
(403, 18, 2, 195, 3, '2026-02-06 02:03:21', '2026-02-06 02:03:21'),
(404, 18, 3, 195, 4, '2026-02-06 02:03:21', '2026-02-06 02:03:21'),
(405, 18, 4, 195, 2, '2026-02-06 02:03:22', '2026-02-06 02:03:22'),
(406, 18, 5, 195, 5, '2026-02-06 02:03:23', '2026-02-06 02:03:23'),
(407, 18, 6, 195, 4, '2026-02-06 02:03:23', '2026-02-06 02:03:23'),
(408, 18, 7, 195, 1, '2026-02-06 02:03:24', '2026-02-06 02:03:24'),
(409, 18, 8, 195, 2, '2026-02-06 02:03:24', '2026-02-06 02:03:24'),
(410, 18, 9, 195, 3, '2026-02-06 02:03:25', '2026-02-06 02:03:25'),
(411, 18, 10, 195, 4, '2026-02-06 02:03:26', '2026-02-06 02:03:26'),
(412, 18, 11, 195, 2, '2026-02-06 02:03:26', '2026-02-06 02:03:26'),
(413, 18, 12, 195, 5, '2026-02-06 02:03:27', '2026-02-06 02:03:27'),
(414, 18, 13, 195, 4, '2026-02-06 02:03:28', '2026-02-06 02:03:28'),
(415, 18, 14, 195, 2, '2026-02-06 02:03:29', '2026-02-06 02:03:29'),
(416, 18, 15, 195, 3, '2026-02-06 02:03:30', '2026-02-06 02:03:30'),
(417, 18, 16, 195, 1, '2026-02-06 02:03:30', '2026-02-06 02:03:30'),
(418, 18, 17, 195, 2, '2026-02-06 02:03:31', '2026-02-06 02:03:31'),
(419, 18, 18, 195, 3, '2026-02-06 02:03:32', '2026-02-06 02:03:32'),
(420, 18, 19, 195, 4, '2026-02-06 02:03:32', '2026-02-06 02:03:32'),
(421, 18, 20, 195, 5, '2026-02-06 02:03:33', '2026-02-06 02:03:33'),
(422, 18, 21, 195, 3, '2026-02-06 02:03:34', '2026-02-06 02:03:34'),
(423, 18, 22, 195, 2, '2026-02-06 02:03:35', '2026-02-06 02:03:35'),
(424, 18, 23, 195, 1, '2026-02-06 02:03:35', '2026-02-06 02:03:35'),
(425, 18, 24, 195, 3, '2026-02-06 02:03:36', '2026-02-06 02:03:36'),
(426, 18, 25, 195, 4, '2026-02-06 02:03:37', '2026-02-06 02:03:37'),
(427, 19, 1, 197, 1, '2026-02-07 05:04:14', '2026-02-07 05:04:14'),
(428, 19, 2, 197, 2, '2026-02-07 05:04:14', '2026-02-07 05:04:14'),
(429, 19, 3, 197, 3, '2026-02-07 05:04:15', '2026-02-07 05:04:15'),
(430, 19, 4, 197, 4, '2026-02-07 05:04:16', '2026-02-07 05:04:16'),
(431, 19, 5, 197, 2, '2026-02-07 05:04:16', '2026-02-07 05:04:16'),
(432, 19, 6, 197, 5, '2026-02-07 05:04:17', '2026-02-07 05:04:17'),
(433, 19, 7, 197, 4, '2026-02-07 05:04:18', '2026-02-07 05:04:18'),
(434, 19, 8, 197, 1, '2026-02-07 05:04:19', '2026-02-07 05:04:19'),
(435, 19, 9, 197, 2, '2026-02-07 05:04:20', '2026-02-07 05:04:20'),
(436, 19, 10, 197, 3, '2026-02-07 05:04:21', '2026-02-07 05:04:21'),
(437, 19, 11, 197, 4, '2026-02-07 05:04:21', '2026-02-07 05:04:21'),
(438, 19, 12, 197, 2, '2026-02-07 05:04:22', '2026-02-07 05:04:22'),
(439, 19, 13, 197, 3, '2026-02-07 05:04:23', '2026-02-07 05:04:23'),
(440, 19, 14, 197, 1, '2026-02-07 05:04:24', '2026-02-07 05:04:24'),
(441, 19, 15, 197, 5, '2026-02-07 05:04:24', '2026-02-07 05:04:24'),
(442, 19, 16, 197, 4, '2026-02-07 05:04:25', '2026-02-07 05:04:25'),
(443, 19, 17, 197, 3, '2026-02-07 05:04:26', '2026-02-07 05:04:26'),
(444, 19, 18, 197, 2, '2026-02-07 05:04:27', '2026-02-07 05:04:27'),
(445, 19, 19, 197, 1, '2026-02-07 05:04:27', '2026-02-07 05:04:27'),
(446, 19, 20, 197, 2, '2026-02-07 05:04:29', '2026-02-07 05:04:29'),
(447, 19, 21, 197, 3, '2026-02-07 05:04:30', '2026-02-07 05:04:30'),
(448, 19, 22, 197, 4, '2026-02-07 05:04:31', '2026-02-07 05:04:31'),
(449, 19, 23, 197, 5, '2026-02-07 05:04:31', '2026-02-07 05:04:31'),
(450, 19, 24, 197, 3, '2026-02-07 05:04:33', '2026-02-07 05:04:33'),
(451, 19, 25, 197, 1, '2026-02-07 05:04:34', '2026-02-07 05:04:34'),
(452, 20, 1, 197, 1, '2026-02-07 05:07:13', '2026-02-07 05:07:13'),
(453, 20, 2, 197, 2, '2026-02-07 05:07:14', '2026-02-07 05:07:14'),
(454, 20, 3, 197, 3, '2026-02-07 05:07:14', '2026-02-07 05:07:14'),
(455, 20, 4, 197, 4, '2026-02-07 05:07:15', '2026-02-07 05:07:15'),
(456, 20, 5, 197, 5, '2026-02-07 05:07:16', '2026-02-07 05:07:16'),
(457, 20, 6, 197, 3, '2026-02-07 05:07:16', '2026-02-07 05:07:16'),
(458, 20, 7, 197, 2, '2026-02-07 05:07:17', '2026-02-07 05:07:17'),
(459, 20, 8, 197, 1, '2026-02-07 05:07:18', '2026-02-07 05:07:18'),
(460, 20, 9, 197, 3, '2026-02-07 05:07:19', '2026-02-07 05:07:19'),
(461, 20, 10, 197, 4, '2026-02-07 05:07:19', '2026-02-07 05:07:19'),
(462, 20, 11, 197, 2, '2026-02-07 05:07:20', '2026-02-07 05:07:20'),
(463, 20, 12, 197, 3, '2026-02-07 05:07:21', '2026-02-07 05:07:21'),
(464, 20, 13, 197, 4, '2026-02-07 05:07:21', '2026-02-07 05:07:21'),
(465, 20, 14, 197, 1, '2026-02-07 05:07:22', '2026-02-07 05:07:22'),
(466, 20, 15, 197, 2, '2026-02-07 05:07:23', '2026-02-07 05:07:23'),
(467, 20, 16, 197, 3, '2026-02-07 05:07:23', '2026-02-07 05:07:23'),
(468, 20, 17, 197, 4, '2026-02-07 05:07:24', '2026-02-07 05:07:24'),
(469, 20, 18, 197, 5, '2026-02-07 05:07:25', '2026-02-07 05:07:25'),
(470, 20, 19, 197, 3, '2026-02-07 05:07:25', '2026-02-07 05:07:25'),
(471, 20, 20, 197, 2, '2026-02-07 05:07:26', '2026-02-07 05:07:26'),
(472, 20, 21, 197, 1, '2026-02-07 05:07:27', '2026-02-07 05:07:27'),
(473, 20, 22, 197, 2, '2026-02-07 05:07:27', '2026-02-07 05:07:27'),
(474, 20, 23, 197, 3, '2026-02-07 05:07:28', '2026-02-07 05:07:28'),
(475, 20, 24, 197, 4, '2026-02-07 05:07:28', '2026-02-07 05:07:28'),
(476, 20, 25, 197, 5, '2026-02-07 05:07:29', '2026-02-07 05:07:29'),
(477, 21, 1, 197, 1, '2026-02-07 05:10:01', '2026-02-07 05:10:01'),
(478, 21, 2, 197, 2, '2026-02-07 05:10:02', '2026-02-07 05:10:02'),
(479, 21, 3, 197, 3, '2026-02-07 05:10:03', '2026-02-07 05:10:03'),
(480, 21, 4, 197, 4, '2026-02-07 05:10:03', '2026-02-07 05:10:03'),
(481, 21, 5, 197, 5, '2026-02-07 05:10:04', '2026-02-07 05:10:04'),
(482, 21, 6, 197, 3, '2026-02-07 05:10:05', '2026-02-07 05:10:05'),
(483, 21, 7, 197, 2, '2026-02-07 05:10:05', '2026-02-07 05:10:05'),
(484, 21, 8, 197, 1, '2026-02-07 05:10:06', '2026-02-07 05:10:06'),
(485, 21, 9, 197, 2, '2026-02-07 05:10:07', '2026-02-07 05:10:07'),
(486, 21, 10, 197, 3, '2026-02-07 05:10:07', '2026-02-07 05:10:07'),
(487, 21, 11, 197, 4, '2026-02-07 05:10:08', '2026-02-07 05:10:08'),
(488, 21, 12, 197, 5, '2026-02-07 05:10:09', '2026-02-07 05:10:09'),
(489, 21, 13, 197, 3, '2026-02-07 05:10:09', '2026-02-07 05:10:09'),
(490, 21, 14, 197, 2, '2026-02-07 05:10:10', '2026-02-07 05:10:10'),
(491, 21, 15, 197, 1, '2026-02-07 05:10:11', '2026-02-07 05:10:11'),
(492, 21, 16, 197, 2, '2026-02-07 05:10:11', '2026-02-07 05:10:11'),
(493, 21, 17, 197, 3, '2026-02-07 05:10:12', '2026-02-07 05:10:12'),
(494, 21, 18, 197, 4, '2026-02-07 05:10:13', '2026-02-07 05:10:13'),
(495, 21, 19, 197, 5, '2026-02-07 05:10:13', '2026-02-07 05:10:13'),
(496, 21, 20, 197, 4, '2026-02-07 05:10:14', '2026-02-07 05:10:14'),
(497, 21, 21, 197, 3, '2026-02-07 05:10:15', '2026-02-07 05:10:15'),
(498, 21, 22, 197, 2, '2026-02-07 05:10:15', '2026-02-07 05:10:15'),
(499, 21, 23, 197, 1, '2026-02-07 05:10:16', '2026-02-07 05:10:16'),
(500, 21, 24, 197, 2, '2026-02-07 05:10:17', '2026-02-07 05:10:17'),
(501, 21, 25, 197, 3, '2026-02-07 05:10:17', '2026-02-07 05:10:17'),
(502, 22, 1, 197, 1, '2026-02-23 00:13:47', '2026-02-23 00:13:47'),
(503, 22, 2, 197, 1, '2026-02-23 00:14:06', '2026-02-23 00:14:06'),
(504, 22, 3, 197, NULL, '2026-02-23 00:15:07', '2026-02-23 00:15:07'),
(505, 22, 4, 197, NULL, '2026-02-23 00:16:08', '2026-02-23 00:16:08'),
(506, 22, 5, 197, 4, '2026-02-23 00:17:01', '2026-02-23 00:17:01'),
(507, 22, 6, 197, 4, '2026-02-23 00:17:42', '2026-02-23 00:17:42'),
(508, 22, 7, 197, 1, '2026-02-23 00:18:16', '2026-02-23 00:18:16'),
(509, 22, 8, 197, 4, '2026-02-23 00:18:22', '2026-02-23 00:18:22'),
(510, 22, 9, 197, 2, '2026-02-23 00:18:24', '2026-02-23 00:18:24'),
(511, 22, 10, 197, 5, '2026-02-23 00:18:25', '2026-02-23 00:18:25'),
(512, 22, 11, 197, 3, '2026-02-23 00:18:26', '2026-02-23 00:18:26'),
(513, 22, 12, 197, 1, '2026-02-23 00:18:27', '2026-02-23 00:18:27'),
(514, 22, 13, 197, 3, '2026-02-23 00:18:28', '2026-02-23 00:18:28'),
(515, 22, 14, 197, 4, '2026-02-23 00:18:29', '2026-02-23 00:18:29'),
(516, 22, 15, 197, 3, '2026-02-23 00:18:30', '2026-02-23 00:18:30'),
(517, 22, 16, 197, 2, '2026-02-23 00:18:31', '2026-02-23 00:18:31'),
(518, 22, 17, 197, 1, '2026-02-23 00:18:32', '2026-02-23 00:18:32'),
(519, 22, 18, 197, 4, '2026-02-23 00:18:33', '2026-02-23 00:18:33'),
(520, 22, 19, 197, 3, '2026-02-23 00:18:37', '2026-02-23 00:18:37'),
(521, 22, 20, 197, 5, '2026-02-23 00:18:40', '2026-02-23 00:18:40'),
(522, 22, 21, 197, 2, '2026-02-23 00:18:42', '2026-02-23 00:18:42'),
(523, 22, 22, 197, 4, '2026-02-23 00:18:44', '2026-02-23 00:18:44'),
(524, 22, 23, 197, 1, '2026-02-23 00:18:45', '2026-02-23 00:18:45'),
(525, 22, 24, 197, 3, '2026-02-23 00:18:48', '2026-02-23 00:18:48'),
(526, 22, 25, 197, 1, '2026-02-23 00:18:50', '2026-02-23 00:18:50'),
(527, 23, 1, 197, 2, '2026-02-23 04:39:05', '2026-02-23 04:39:05'),
(528, 23, 2, 197, 3, '2026-02-23 04:39:06', '2026-02-23 04:39:06'),
(529, 23, 3, 197, 4, '2026-02-23 04:39:06', '2026-02-23 04:39:06'),
(530, 23, 4, 197, 5, '2026-02-23 04:39:07', '2026-02-23 04:39:07'),
(531, 23, 5, 197, 4, '2026-02-23 04:39:08', '2026-02-23 04:39:08'),
(532, 23, 6, 197, 4, '2026-02-23 04:39:08', '2026-02-23 04:39:08'),
(533, 23, 7, 197, 3, '2026-02-23 04:39:09', '2026-02-23 04:39:09'),
(534, 23, 8, 197, 1, '2026-02-23 04:39:09', '2026-02-23 04:39:09'),
(535, 23, 9, 197, 3, '2026-02-23 04:39:10', '2026-02-23 04:39:10'),
(536, 23, 10, 197, 2, '2026-02-23 04:39:11', '2026-02-23 04:39:11'),
(537, 23, 11, 197, 4, '2026-02-23 04:39:12', '2026-02-23 04:39:12'),
(538, 23, 12, 197, 3, '2026-02-23 04:39:12', '2026-02-23 04:39:12'),
(539, 23, 13, 197, 2, '2026-02-23 04:39:13', '2026-02-23 04:39:13'),
(540, 23, 14, 197, 4, '2026-02-23 04:39:14', '2026-02-23 04:39:14'),
(541, 23, 15, 197, 3, '2026-02-23 04:39:15', '2026-02-23 04:39:15'),
(542, 23, 16, 197, 4, '2026-02-23 04:39:16', '2026-02-23 04:39:16'),
(543, 23, 17, 197, 2, '2026-02-23 04:39:17', '2026-02-23 04:39:17'),
(544, 23, 18, 197, 3, '2026-02-23 04:39:18', '2026-02-23 04:39:18'),
(545, 23, 19, 197, 1, '2026-02-23 04:39:19', '2026-02-23 04:39:19'),
(546, 23, 20, 197, 4, '2026-02-23 04:39:20', '2026-02-23 04:39:20'),
(547, 23, 21, 197, 2, '2026-02-23 04:39:21', '2026-02-23 04:39:21'),
(548, 23, 22, 197, 3, '2026-02-23 04:39:22', '2026-02-23 04:39:22'),
(549, 23, 23, 197, 5, '2026-02-23 04:39:23', '2026-02-23 04:39:23'),
(550, 23, 24, 197, 3, '2026-02-23 04:39:24', '2026-02-23 04:39:24'),
(551, 23, 25, 197, 1, '2026-02-23 04:39:25', '2026-02-23 04:39:25');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `bigfive_respuestas_profesor`
--

CREATE TABLE `bigfive_respuestas_profesor` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `profesor_id` bigint(20) UNSIGNED NOT NULL,
  `test_id` bigint(20) UNSIGNED NOT NULL,
  `pregunta_id` bigint(20) UNSIGNED NOT NULL,
  `respuesta` tinyint(3) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `bigfive_respuestas_profesor`
--

INSERT INTO `bigfive_respuestas_profesor` (`id`, `profesor_id`, `test_id`, `pregunta_id`, `respuesta`, `created_at`, `updated_at`) VALUES
(51, 16, 3, 1, 4, '2026-02-06 05:39:30', '2026-02-06 05:39:30'),
(52, 16, 3, 2, 3, '2026-02-06 05:39:31', '2026-02-06 05:39:31'),
(53, 16, 3, 3, 2, '2026-02-06 05:39:32', '2026-02-06 05:39:32'),
(54, 16, 3, 4, 1, '2026-02-06 05:39:32', '2026-02-06 05:39:32'),
(55, 16, 3, 5, 4, '2026-02-06 05:39:33', '2026-02-06 05:39:33'),
(56, 16, 3, 6, 5, '2026-02-06 05:39:34', '2026-02-06 05:39:34'),
(57, 16, 3, 7, 2, '2026-02-06 05:39:35', '2026-02-06 05:39:35'),
(58, 16, 3, 8, 3, '2026-02-06 05:39:35', '2026-02-06 05:39:35'),
(59, 16, 3, 9, 4, '2026-02-06 05:39:36', '2026-02-06 05:39:36'),
(60, 16, 3, 10, 1, '2026-02-06 05:39:37', '2026-02-06 05:39:37'),
(61, 16, 3, 11, 2, '2026-02-06 05:39:38', '2026-02-06 05:39:38'),
(62, 16, 3, 12, 3, '2026-02-06 05:39:38', '2026-02-06 05:39:38'),
(63, 16, 3, 13, 4, '2026-02-06 05:39:39', '2026-02-06 05:39:39'),
(64, 16, 3, 14, 5, '2026-02-06 05:39:40', '2026-02-06 05:39:40'),
(65, 16, 3, 15, 3, '2026-02-06 05:39:41', '2026-02-06 05:39:41'),
(66, 16, 3, 16, 2, '2026-02-06 05:39:41', '2026-02-06 05:39:41'),
(67, 16, 3, 17, 1, '2026-02-06 05:39:42', '2026-02-06 05:39:42'),
(68, 16, 3, 18, 2, '2026-02-06 05:39:43', '2026-02-06 05:39:43'),
(69, 16, 3, 19, 3, '2026-02-06 05:39:44', '2026-02-06 05:39:44'),
(70, 16, 3, 20, 4, '2026-02-06 05:39:44', '2026-02-06 05:39:44'),
(71, 16, 3, 21, 5, '2026-02-06 05:39:45', '2026-02-06 05:39:45'),
(72, 16, 3, 22, 3, '2026-02-06 05:39:46', '2026-02-06 05:39:46'),
(73, 16, 3, 23, 2, '2026-02-06 05:39:46', '2026-02-06 05:39:46'),
(74, 16, 3, 24, 1, '2026-02-06 05:39:47', '2026-02-06 05:39:47'),
(75, 16, 3, 25, 2, '2026-02-06 05:39:48', '2026-02-06 05:39:48'),
(76, 16, 4, 1, 1, '2026-02-06 05:46:17', '2026-02-06 05:46:17'),
(77, 16, 4, 2, 2, '2026-02-06 05:46:18', '2026-02-06 05:46:18'),
(78, 16, 4, 3, 3, '2026-02-06 05:46:19', '2026-02-06 05:46:19'),
(79, 16, 4, 4, 4, '2026-02-06 05:46:19', '2026-02-06 05:46:19'),
(80, 16, 4, 5, 5, '2026-02-06 05:46:20', '2026-02-06 05:46:20'),
(81, 16, 4, 6, 5, '2026-02-06 05:46:20', '2026-02-06 05:46:20'),
(82, 16, 4, 7, 4, '2026-02-06 05:46:21', '2026-02-06 05:46:21'),
(83, 16, 4, 8, 3, '2026-02-06 05:46:22', '2026-02-06 05:46:22'),
(84, 16, 4, 9, 2, '2026-02-06 05:46:22', '2026-02-06 05:46:22'),
(85, 16, 4, 10, 1, '2026-02-06 05:46:23', '2026-02-06 05:46:23'),
(86, 16, 4, 11, 1, '2026-02-06 05:46:23', '2026-02-06 05:46:23'),
(87, 16, 4, 12, 2, '2026-02-06 05:46:24', '2026-02-06 05:46:24'),
(88, 16, 4, 13, 3, '2026-02-06 05:46:25', '2026-02-06 05:46:25'),
(89, 16, 4, 14, 4, '2026-02-06 05:46:25', '2026-02-06 05:46:25'),
(90, 16, 4, 15, 5, '2026-02-06 05:46:26', '2026-02-06 05:46:26'),
(91, 16, 4, 16, 5, '2026-02-06 05:46:26', '2026-02-06 05:46:26'),
(92, 16, 4, 17, 4, '2026-02-06 05:46:27', '2026-02-06 05:46:27'),
(93, 16, 4, 18, 3, '2026-02-06 05:46:27', '2026-02-06 05:46:27'),
(94, 16, 4, 19, 2, '2026-02-06 05:46:28', '2026-02-06 05:46:28'),
(95, 16, 4, 20, 1, '2026-02-06 05:46:29', '2026-02-06 05:46:29'),
(96, 16, 4, 21, 1, '2026-02-06 05:46:29', '2026-02-06 05:46:29'),
(97, 16, 4, 22, 2, '2026-02-06 05:46:30', '2026-02-06 05:46:30'),
(98, 16, 4, 23, 3, '2026-02-06 05:46:31', '2026-02-06 05:46:31'),
(99, 16, 4, 24, 4, '2026-02-06 05:46:32', '2026-02-06 05:46:32'),
(100, 16, 4, 25, 5, '2026-02-06 05:46:33', '2026-02-06 05:46:33'),
(101, 16, 5, 1, 1, '2026-02-06 05:49:27', '2026-02-06 05:49:27'),
(102, 16, 5, 2, 2, '2026-02-06 05:49:27', '2026-02-06 05:49:27'),
(103, 16, 5, 3, 3, '2026-02-06 05:49:28', '2026-02-06 05:49:28'),
(104, 16, 5, 4, 4, '2026-02-06 05:49:29', '2026-02-06 05:49:29'),
(105, 16, 5, 5, 4, '2026-02-06 05:49:32', '2026-02-06 05:49:32'),
(106, 16, 5, 6, 5, '2026-02-06 05:49:32', '2026-02-06 05:49:32'),
(107, 16, 5, 7, 1, '2026-02-06 05:49:33', '2026-02-06 05:49:33'),
(108, 16, 5, 8, 2, '2026-02-06 05:49:34', '2026-02-06 05:49:34'),
(109, 16, 5, 9, 3, '2026-02-06 05:49:34', '2026-02-06 05:49:34'),
(110, 16, 5, 10, 4, '2026-02-06 05:49:35', '2026-02-06 05:49:35'),
(111, 16, 5, 11, 5, '2026-02-06 05:49:35', '2026-02-06 05:49:35'),
(112, 16, 5, 12, 5, '2026-02-06 05:49:36', '2026-02-06 05:49:36'),
(113, 16, 5, 13, 4, '2026-02-06 05:49:37', '2026-02-06 05:49:37'),
(114, 16, 5, 14, 3, '2026-02-06 05:49:37', '2026-02-06 05:49:37'),
(115, 16, 5, 15, 2, '2026-02-06 05:49:38', '2026-02-06 05:49:38'),
(116, 16, 5, 16, 1, '2026-02-06 05:49:38', '2026-02-06 05:49:38'),
(117, 16, 5, 17, 2, '2026-02-06 05:49:39', '2026-02-06 05:49:39'),
(118, 16, 5, 18, 1, '2026-02-06 05:49:39', '2026-02-06 05:49:39'),
(119, 16, 5, 19, 4, '2026-02-06 05:49:40', '2026-02-06 05:49:40'),
(120, 16, 5, 20, 3, '2026-02-06 05:49:41', '2026-02-06 05:49:41'),
(121, 16, 5, 21, 5, '2026-02-06 05:49:41', '2026-02-06 05:49:41'),
(122, 16, 5, 22, 3, '2026-02-06 05:49:43', '2026-02-06 05:49:43'),
(123, 16, 5, 23, 2, '2026-02-06 05:49:43', '2026-02-06 05:49:43'),
(124, 16, 5, 24, 1, '2026-02-06 05:49:44', '2026-02-06 05:49:44'),
(125, 16, 5, 25, 4, '2026-02-06 05:49:45', '2026-02-06 05:49:45'),
(126, 16, 6, 1, 4, '2026-02-06 05:59:03', '2026-02-06 05:59:03'),
(127, 16, 6, 2, 3, '2026-02-06 05:59:04', '2026-02-06 05:59:04'),
(128, 16, 6, 3, 5, '2026-02-06 05:59:05', '2026-02-06 05:59:05'),
(129, 16, 6, 4, 2, '2026-02-06 05:59:06', '2026-02-06 05:59:06'),
(130, 16, 6, 5, 3, '2026-02-06 05:59:07', '2026-02-06 05:59:07'),
(131, 16, 6, 6, 1, '2026-02-06 05:59:07', '2026-02-06 05:59:07'),
(132, 16, 6, 7, 3, '2026-02-06 05:59:08', '2026-02-06 05:59:08'),
(133, 16, 6, 8, 4, '2026-02-06 05:59:08', '2026-02-06 05:59:08'),
(134, 16, 6, 9, 2, '2026-02-06 05:59:09', '2026-02-06 05:59:09'),
(135, 16, 6, 10, 5, '2026-02-06 05:59:10', '2026-02-06 05:59:10'),
(136, 16, 6, 11, 4, '2026-02-06 05:59:10', '2026-02-06 05:59:10'),
(137, 16, 6, 12, 2, '2026-02-06 05:59:11', '2026-02-06 05:59:11'),
(138, 16, 6, 13, 3, '2026-02-06 05:59:12', '2026-02-06 05:59:12'),
(139, 16, 6, 14, 4, '2026-02-06 05:59:13', '2026-02-06 05:59:13'),
(140, 16, 6, 15, 5, '2026-02-06 05:59:14', '2026-02-06 05:59:14'),
(141, 16, 6, 16, 3, '2026-02-06 05:59:14', '2026-02-06 05:59:14'),
(142, 16, 6, 17, 2, '2026-02-06 05:59:15', '2026-02-06 05:59:15'),
(143, 16, 6, 18, 1, '2026-02-06 05:59:16', '2026-02-06 05:59:16'),
(144, 16, 6, 19, 2, '2026-02-06 05:59:16', '2026-02-06 05:59:16'),
(145, 16, 6, 20, 3, '2026-02-06 05:59:17', '2026-02-06 05:59:17'),
(146, 16, 6, 21, 4, '2026-02-06 05:59:18', '2026-02-06 05:59:18'),
(147, 16, 6, 22, 5, '2026-02-06 05:59:18', '2026-02-06 05:59:18'),
(148, 16, 6, 23, 4, '2026-02-06 05:59:19', '2026-02-06 05:59:19'),
(149, 16, 6, 24, 3, '2026-02-06 05:59:20', '2026-02-06 05:59:20'),
(150, 16, 6, 25, 2, '2026-02-06 05:59:20', '2026-02-06 05:59:20'),
(151, 16, 7, 1, 1, '2026-02-06 06:05:06', '2026-02-06 06:05:06'),
(152, 16, 7, 2, 2, '2026-02-06 06:05:07', '2026-02-06 06:05:07'),
(153, 16, 7, 3, 3, '2026-02-06 06:05:08', '2026-02-06 06:05:08'),
(154, 16, 7, 4, 4, '2026-02-06 06:05:08', '2026-02-06 06:05:08'),
(155, 16, 7, 5, 5, '2026-02-06 06:05:09', '2026-02-06 06:05:09'),
(156, 16, 7, 6, 1, '2026-02-06 06:05:10', '2026-02-06 06:05:10'),
(157, 16, 7, 7, 2, '2026-02-06 06:05:10', '2026-02-06 06:05:10'),
(158, 16, 7, 8, 3, '2026-02-06 06:05:11', '2026-02-06 06:05:11'),
(159, 16, 7, 9, 4, '2026-02-06 06:05:12', '2026-02-06 06:05:12'),
(160, 16, 7, 10, 3, '2026-02-06 06:05:12', '2026-02-06 06:05:12'),
(161, 16, 7, 11, 2, '2026-02-06 06:05:13', '2026-02-06 06:05:13'),
(162, 16, 7, 12, 1, '2026-02-06 06:05:14', '2026-02-06 06:05:14'),
(163, 16, 7, 13, 4, '2026-02-06 06:05:14', '2026-02-06 06:05:14'),
(164, 16, 7, 14, 5, '2026-02-06 06:05:15', '2026-02-06 06:05:15'),
(165, 16, 7, 15, 3, '2026-02-06 06:05:16', '2026-02-06 06:05:16'),
(166, 16, 7, 16, 2, '2026-02-06 06:05:16', '2026-02-06 06:05:16'),
(167, 16, 7, 17, 1, '2026-02-06 06:05:17', '2026-02-06 06:05:17'),
(168, 16, 7, 18, 2, '2026-02-06 06:05:18', '2026-02-06 06:05:18'),
(169, 16, 7, 19, 3, '2026-02-06 06:05:18', '2026-02-06 06:05:18'),
(170, 16, 7, 20, 4, '2026-02-06 06:05:19', '2026-02-06 06:05:19'),
(171, 16, 7, 21, 5, '2026-02-06 06:05:20', '2026-02-06 06:05:20'),
(172, 16, 7, 22, 3, '2026-02-06 06:05:20', '2026-02-06 06:05:20'),
(173, 16, 7, 23, 2, '2026-02-06 06:05:21', '2026-02-06 06:05:21'),
(174, 16, 7, 24, 1, '2026-02-06 06:05:22', '2026-02-06 06:05:22'),
(175, 16, 7, 25, 2, '2026-02-06 06:05:23', '2026-02-06 06:05:23'),
(176, 16, 8, 1, 1, '2026-02-06 06:09:03', '2026-02-06 06:09:03'),
(177, 16, 8, 2, 2, '2026-02-06 06:09:04', '2026-02-06 06:09:04'),
(178, 16, 8, 3, 3, '2026-02-06 06:09:04', '2026-02-06 06:09:04'),
(179, 16, 8, 4, 4, '2026-02-06 06:09:05', '2026-02-06 06:09:05'),
(180, 16, 8, 5, 5, '2026-02-06 06:09:06', '2026-02-06 06:09:06'),
(181, 16, 8, 6, 4, '2026-02-06 06:09:07', '2026-02-06 06:09:07'),
(182, 16, 8, 7, 3, '2026-02-06 06:09:07', '2026-02-06 06:09:07'),
(183, 16, 8, 8, 2, '2026-02-06 06:09:08', '2026-02-06 06:09:08'),
(184, 16, 8, 9, 1, '2026-02-06 06:09:09', '2026-02-06 06:09:09'),
(185, 16, 8, 10, 2, '2026-02-06 06:09:09', '2026-02-06 06:09:09'),
(186, 16, 8, 11, 3, '2026-02-06 06:09:11', '2026-02-06 06:09:11'),
(187, 16, 8, 12, 4, '2026-02-06 06:09:11', '2026-02-06 06:09:11'),
(188, 16, 8, 13, 5, '2026-02-06 06:09:12', '2026-02-06 06:09:12'),
(189, 16, 8, 14, 3, '2026-02-06 06:09:13', '2026-02-06 06:09:13'),
(190, 16, 8, 15, 2, '2026-02-06 06:09:14', '2026-02-06 06:09:14'),
(191, 16, 8, 16, 1, '2026-02-06 06:09:14', '2026-02-06 06:09:14'),
(192, 16, 8, 17, 2, '2026-02-06 06:09:15', '2026-02-06 06:09:15'),
(193, 16, 8, 18, 3, '2026-02-06 06:09:16', '2026-02-06 06:09:16'),
(194, 16, 8, 19, 4, '2026-02-06 06:09:16', '2026-02-06 06:09:16'),
(195, 16, 8, 20, 5, '2026-02-06 06:09:17', '2026-02-06 06:09:17'),
(196, 16, 8, 21, 3, '2026-02-06 06:09:18', '2026-02-06 06:09:18'),
(197, 16, 8, 22, 2, '2026-02-06 06:09:19', '2026-02-06 06:09:19'),
(198, 16, 8, 23, 1, '2026-02-06 06:09:19', '2026-02-06 06:09:19'),
(199, 16, 8, 24, 2, '2026-02-06 06:09:20', '2026-02-06 06:09:20'),
(200, 16, 8, 25, 3, '2026-02-06 06:09:21', '2026-02-06 06:09:21'),
(201, 16, 9, 1, 2, '2026-02-06 06:28:10', '2026-02-06 06:28:10'),
(202, 16, 9, 2, 1, '2026-02-06 06:28:11', '2026-02-06 06:28:11'),
(203, 16, 9, 3, 3, '2026-02-06 06:28:11', '2026-02-06 06:28:11'),
(204, 16, 9, 4, 4, '2026-02-06 06:28:12', '2026-02-06 06:28:12'),
(205, 16, 9, 5, 5, '2026-02-06 06:28:13', '2026-02-06 06:28:13'),
(206, 16, 9, 6, 3, '2026-02-06 06:28:13', '2026-02-06 06:28:13'),
(207, 16, 9, 7, 2, '2026-02-06 06:28:14', '2026-02-06 06:28:14'),
(208, 16, 9, 8, 1, '2026-02-06 06:28:15', '2026-02-06 06:28:15'),
(209, 16, 9, 9, 2, '2026-02-06 06:28:16', '2026-02-06 06:28:16'),
(210, 16, 9, 10, 3, '2026-02-06 06:28:16', '2026-02-06 06:28:16'),
(211, 16, 9, 11, 4, '2026-02-06 06:28:17', '2026-02-06 06:28:17'),
(212, 16, 9, 12, 5, '2026-02-06 06:28:18', '2026-02-06 06:28:18'),
(213, 16, 9, 13, 3, '2026-02-06 06:28:18', '2026-02-06 06:28:18'),
(214, 16, 9, 14, 2, '2026-02-06 06:28:19', '2026-02-06 06:28:19'),
(215, 16, 9, 15, 1, '2026-02-06 06:28:20', '2026-02-06 06:28:20'),
(216, 16, 9, 16, 2, '2026-02-06 06:28:20', '2026-02-06 06:28:20'),
(217, 16, 9, 17, 3, '2026-02-06 06:28:21', '2026-02-06 06:28:21'),
(218, 16, 9, 18, 4, '2026-02-06 06:28:22', '2026-02-06 06:28:22'),
(219, 16, 9, 19, 5, '2026-02-06 06:28:22', '2026-02-06 06:28:22'),
(220, 16, 9, 20, 3, '2026-02-06 06:28:23', '2026-02-06 06:28:23'),
(221, 16, 9, 21, 2, '2026-02-06 06:28:24', '2026-02-06 06:28:24'),
(222, 16, 9, 22, 1, '2026-02-06 06:28:24', '2026-02-06 06:28:24'),
(223, 16, 9, 23, 2, '2026-02-06 06:28:25', '2026-02-06 06:28:25'),
(224, 16, 9, 24, 3, '2026-02-06 06:28:26', '2026-02-06 06:28:26'),
(225, 16, 9, 25, 4, '2026-02-06 06:28:27', '2026-02-06 06:28:27'),
(226, 16, 10, 1, 1, '2026-02-06 06:34:08', '2026-02-06 06:34:08'),
(227, 16, 10, 2, 2, '2026-02-06 06:34:10', '2026-02-06 06:34:10'),
(228, 16, 10, 3, 3, '2026-02-06 06:34:10', '2026-02-06 06:34:10'),
(229, 16, 10, 4, 4, '2026-02-06 06:34:11', '2026-02-06 06:34:11'),
(230, 16, 10, 5, 5, '2026-02-06 06:34:12', '2026-02-06 06:34:12'),
(231, 16, 10, 6, 1, '2026-02-06 06:34:46', '2026-02-06 06:34:46'),
(232, 16, 10, 7, 2, '2026-02-06 06:34:47', '2026-02-06 06:34:47'),
(233, 16, 10, 8, 3, '2026-02-06 06:34:48', '2026-02-06 06:34:48'),
(234, 16, 10, 9, 4, '2026-02-06 06:34:48', '2026-02-06 06:34:48'),
(235, 16, 10, 10, 5, '2026-02-06 06:34:49', '2026-02-06 06:34:49'),
(236, 16, 10, 11, 5, '2026-02-06 06:35:01', '2026-02-06 06:35:01'),
(237, 16, 10, 12, 4, '2026-02-06 06:35:02', '2026-02-06 06:35:02'),
(238, 16, 10, 13, 3, '2026-02-06 06:35:02', '2026-02-06 06:35:02'),
(239, 16, 10, 14, 2, '2026-02-06 06:35:03', '2026-02-06 06:35:03'),
(240, 16, 10, 15, 1, '2026-02-06 06:35:03', '2026-02-06 06:35:03'),
(241, 16, 10, 16, 2, '2026-02-06 06:35:04', '2026-02-06 06:35:04'),
(242, 16, 10, 17, 3, '2026-02-06 06:35:04', '2026-02-06 06:35:04'),
(243, 16, 10, 18, 4, '2026-02-06 06:35:05', '2026-02-06 06:35:05'),
(244, 16, 10, 19, 5, '2026-02-06 06:35:06', '2026-02-06 06:35:06'),
(245, 16, 10, 20, 4, '2026-02-06 06:35:06', '2026-02-06 06:35:06'),
(246, 16, 10, 21, 3, '2026-02-06 06:35:07', '2026-02-06 06:35:07'),
(247, 16, 10, 22, 2, '2026-02-06 06:35:07', '2026-02-06 06:35:07'),
(248, 16, 10, 23, 1, '2026-02-06 06:35:08', '2026-02-06 06:35:08'),
(249, 16, 10, 24, 2, '2026-02-06 06:35:09', '2026-02-06 06:35:09'),
(250, 16, 10, 25, 3, '2026-02-06 06:35:09', '2026-02-06 06:35:09'),
(251, 16, 11, 1, 2, '2026-02-23 00:23:49', '2026-02-23 00:23:49'),
(252, 16, 11, 2, 4, '2026-02-23 00:23:51', '2026-02-23 00:23:51'),
(253, 16, 11, 3, 3, '2026-02-23 00:23:51', '2026-02-23 00:23:51'),
(254, 16, 11, 4, 4, '2026-02-23 00:23:54', '2026-02-23 00:23:54'),
(255, 16, 11, 5, 5, '2026-02-23 00:23:55', '2026-02-23 00:23:55'),
(256, 16, 11, 6, 2, '2026-02-23 00:24:17', '2026-02-23 00:24:17'),
(257, 16, 11, 7, 1, '2026-02-23 00:24:19', '2026-02-23 00:24:19'),
(258, 16, 11, 8, 4, '2026-02-23 00:24:20', '2026-02-23 00:24:20'),
(259, 16, 11, 9, 3, '2026-02-23 00:24:33', '2026-02-23 00:24:33'),
(260, 16, 11, 10, 4, '2026-02-23 00:24:35', '2026-02-23 00:24:35'),
(261, 16, 11, 11, 1, '2026-02-23 00:24:40', '2026-02-23 00:24:40'),
(262, 16, 11, 12, 3, '2026-02-23 00:24:41', '2026-02-23 00:24:41'),
(263, 16, 11, 13, 4, '2026-02-23 00:24:42', '2026-02-23 00:24:42'),
(264, 16, 11, 14, 2, '2026-02-23 00:24:43', '2026-02-23 00:24:43'),
(265, 16, 11, 15, 1, '2026-02-23 00:24:44', '2026-02-23 00:24:44'),
(266, 16, 11, 16, 5, '2026-02-23 00:24:45', '2026-02-23 00:24:45'),
(267, 16, 11, 17, 3, '2026-02-23 00:24:47', '2026-02-23 00:24:47'),
(268, 16, 11, 18, 2, '2026-02-23 00:24:48', '2026-02-23 00:24:48'),
(269, 16, 11, 19, 1, '2026-02-23 00:24:49', '2026-02-23 00:24:49'),
(270, 16, 11, 20, 4, '2026-02-23 00:24:50', '2026-02-23 00:24:50'),
(271, 16, 11, 21, 5, '2026-02-23 00:24:51', '2026-02-23 00:24:51'),
(272, 16, 11, 22, 2, '2026-02-23 00:24:52', '2026-02-23 00:24:52'),
(273, 16, 11, 23, 1, '2026-02-23 00:24:53', '2026-02-23 00:24:53'),
(274, 16, 11, 24, 5, '2026-02-23 00:24:54', '2026-02-23 00:24:54'),
(275, 16, 11, 25, 3, '2026-02-23 00:24:56', '2026-02-23 00:24:56'),
(276, 16, 12, 1, 1, '2026-02-23 05:07:07', '2026-02-23 05:07:07'),
(277, 16, 12, 2, 2, '2026-02-23 05:07:08', '2026-02-23 05:07:08'),
(278, 16, 12, 3, 3, '2026-02-23 05:07:08', '2026-02-23 05:07:08'),
(279, 16, 12, 4, 4, '2026-02-23 05:07:09', '2026-02-23 05:07:09'),
(280, 16, 12, 5, 5, '2026-02-23 05:07:10', '2026-02-23 05:07:10'),
(281, 16, 12, 6, 3, '2026-02-23 05:07:10', '2026-02-23 05:07:10'),
(282, 16, 12, 7, 2, '2026-02-23 05:07:11', '2026-02-23 05:07:11'),
(283, 16, 12, 8, 1, '2026-02-23 05:07:12', '2026-02-23 05:07:12'),
(284, 16, 12, 9, 3, '2026-02-23 05:07:13', '2026-02-23 05:07:13'),
(285, 16, 12, 10, 4, '2026-02-23 05:07:14', '2026-02-23 05:07:14'),
(286, 16, 12, 11, 5, '2026-02-23 05:07:14', '2026-02-23 05:07:14'),
(287, 16, 12, 12, 3, '2026-02-23 05:07:15', '2026-02-23 05:07:15'),
(288, 16, 12, 13, 2, '2026-02-23 05:07:16', '2026-02-23 05:07:16'),
(289, 16, 12, 14, 1, '2026-02-23 05:07:16', '2026-02-23 05:07:16'),
(290, 16, 12, 15, 4, '2026-02-23 05:07:17', '2026-02-23 05:07:17'),
(291, 16, 12, 16, 3, '2026-02-23 05:07:18', '2026-02-23 05:07:18'),
(292, 16, 12, 17, 5, '2026-02-23 05:07:19', '2026-02-23 05:07:19'),
(293, 16, 12, 18, 2, '2026-02-23 05:07:20', '2026-02-23 05:07:20'),
(294, 16, 12, 19, 3, '2026-02-23 05:07:21', '2026-02-23 05:07:21'),
(295, 16, 12, 20, 1, '2026-02-23 05:07:21', '2026-02-23 05:07:21'),
(296, 16, 12, 21, 4, '2026-02-23 05:07:22', '2026-02-23 05:07:22'),
(297, 16, 12, 22, 2, '2026-02-23 05:07:23', '2026-02-23 05:07:23'),
(298, 16, 12, 23, 5, '2026-02-23 05:07:23', '2026-02-23 05:07:23'),
(299, 16, 12, 24, 3, '2026-02-23 05:07:25', '2026-02-23 05:07:25'),
(300, 16, 12, 25, 1, '2026-02-23 05:07:26', '2026-02-23 05:07:26');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `bigfive_tests`
--

CREATE TABLE `bigfive_tests` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `alumno_id` bigint(20) UNSIGNED NOT NULL,
  `started_at` timestamp NULL DEFAULT NULL,
  `finished_at` timestamp NULL DEFAULT NULL,
  `tiempo_total_minutos` int(11) NOT NULL DEFAULT 25,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `bigfive_tests`
--

INSERT INTO `bigfive_tests` (`id`, `alumno_id`, `started_at`, `finished_at`, `tiempo_total_minutos`, `created_at`, `updated_at`) VALUES
(15, 195, '2026-02-05 07:20:04', '2026-02-05 07:20:26', 25, '2026-02-05 07:20:04', '2026-02-05 07:20:26'),
(16, 195, '2026-02-06 01:39:05', '2026-02-06 01:39:23', 25, '2026-02-06 01:39:05', '2026-02-06 01:39:23'),
(17, 195, '2026-02-06 01:44:48', '2026-02-06 01:45:05', 25, '2026-02-06 01:44:48', '2026-02-06 01:45:05'),
(18, 195, '2026-02-06 02:03:19', '2026-02-06 02:03:37', 25, '2026-02-06 02:03:19', '2026-02-06 02:03:37'),
(19, 197, '2026-02-07 05:04:13', '2026-02-07 05:04:34', 25, '2026-02-07 05:04:13', '2026-02-07 05:04:34'),
(20, 197, '2026-02-07 05:07:12', '2026-02-07 05:07:29', 25, '2026-02-07 05:07:12', '2026-02-07 05:07:29'),
(21, 197, '2026-02-07 05:10:00', '2026-02-07 05:10:17', 25, '2026-02-07 05:10:00', '2026-02-07 05:10:17'),
(22, 197, '2026-02-23 00:12:56', '2026-02-23 00:18:50', 25, '2026-02-23 00:12:56', '2026-02-23 00:18:50'),
(23, 197, '2026-02-23 04:39:03', '2026-02-23 04:39:25', 25, '2026-02-23 04:39:03', '2026-02-23 04:39:25');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `bigfive_test_profesor`
--

CREATE TABLE `bigfive_test_profesor` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `profesor_id` bigint(20) UNSIGNED NOT NULL,
  `test_asignado_id` bigint(20) UNSIGNED NOT NULL,
  `started_at` timestamp NULL DEFAULT NULL,
  `finished_at` timestamp NULL DEFAULT NULL,
  `tiempo_total_minutos` int(11) DEFAULT 25,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `bigfive_test_profesor`
--

INSERT INTO `bigfive_test_profesor` (`id`, `profesor_id`, `test_asignado_id`, `started_at`, `finished_at`, `tiempo_total_minutos`, `created_at`, `updated_at`) VALUES
(3, 16, 23, '2026-02-06 05:39:29', '2026-02-06 05:39:48', 25, '2026-02-06 05:39:29', '2026-02-06 05:39:48'),
(4, 16, 23, '2026-02-06 05:46:16', '2026-02-06 05:46:33', 25, '2026-02-06 05:46:16', '2026-02-06 05:46:33'),
(5, 16, 23, '2026-02-06 05:49:25', '2026-02-06 05:49:45', 25, '2026-02-06 05:49:25', '2026-02-06 05:49:45'),
(6, 16, 23, '2026-02-06 05:59:03', '2026-02-06 05:59:20', 25, '2026-02-06 05:59:03', '2026-02-06 05:59:20'),
(7, 16, 23, '2026-02-06 06:05:05', '2026-02-06 06:05:23', 25, '2026-02-06 06:05:05', '2026-02-06 06:05:23'),
(8, 16, 23, '2026-02-06 06:09:01', '2026-02-06 06:09:21', 25, '2026-02-06 06:09:01', '2026-02-06 06:09:21'),
(9, 16, 23, '2026-02-06 06:28:09', '2026-02-06 06:28:27', 25, '2026-02-06 06:28:09', '2026-02-06 06:28:27'),
(10, 16, 23, '2026-02-06 06:34:07', '2026-02-06 06:35:09', 25, '2026-02-06 06:34:07', '2026-02-06 06:35:09'),
(11, 16, 23, '2026-02-23 00:23:36', '2026-02-23 00:24:56', 25, '2026-02-23 00:23:36', '2026-02-23 00:24:56'),
(12, 16, 23, '2026-02-23 05:07:05', '2026-02-23 05:07:26', 25, '2026-02-23 05:07:05', '2026-02-23 05:07:26');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `bitacora`
--

CREATE TABLE `bitacora` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `usuario_id` bigint(20) UNSIGNED NOT NULL,
  `usuario_nombre` varchar(255) NOT NULL,
  `accion` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `bitacora`
--

INSERT INTO `bitacora` (`id`, `usuario_id`, `usuario_nombre`, `accion`, `created_at`) VALUES
(1, 1, 'JOEL ABRAHAM OLIVERA ORTIZ', 'CREÓ ALUMNO: r3254354535 - JOEL ABRAHAM OLIVERA', '2026-02-13 02:03:49'),
(2, 1, 'JOEL ABRAHAM OLIVERA ORTIZ', 'CREÓ PROFESOR: 78787979 - el pepe el pepe', '2026-02-13 02:07:19'),
(3, 1, 'JOEL ABRAHAM OLIVERA ORTIZ', 'EDITÓ USUARIO: joelc3434oki82@gmail.com - coki (rol: Psicopedagogo → Psicólogo)', '2026-02-13 02:07:53'),
(4, 1, 'JOEL ABRAHAM OLIVERA ORTIZ', 'DIO DE BAJA PROFESOR: 78787979 - el pepe el pepe', '2026-02-13 02:08:05'),
(5, 1, 'JOEL ABRAHAM OLIVERA ORTIZ', 'EDITÓ PROFESOR: 342444324 - Hugo OLIVERA', '2026-02-13 02:08:16'),
(6, 1, 'JOEL ABRAHAM OLIVERA ORTIZ', 'EDITÓ PROFESOR: 5363633 - HUGO EVERARDO', '2026-02-13 02:17:13'),
(7, 1, 'JOEL ABRAHAM OLIVERA ORTIZ', 'REACTIVÓ PROFESOR: 78787979 - el pepe el pepe', '2026-02-13 02:17:15');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `carreras`
--

CREATE TABLE `carreras` (
  `idcarrera` bigint(20) UNSIGNED NOT NULL,
  `descripcion` varchar(60) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `carreras`
--

INSERT INTO `carreras` (`idcarrera`, `descripcion`, `created_at`, `updated_at`) VALUES
(1, 'Ingeniería en Sistemas Electrónicos', NULL, NULL),
(2, 'Ingeniería en Mecatrónica', NULL, NULL),
(3, 'Ingeniería en Tecnologías de la Información e Innovación Dig', NULL, NULL),
(4, 'Ingeniería en Logística', NULL, NULL),
(5, 'Licenciatura en Administración', NULL, NULL),
(6, 'Licenciatura en Comercio Internacional y Aduanas', NULL, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_resets_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2025_09_21_232540_create_alumnos_table', 2),
(6, '2025_09_21_232635_create_profesores_table', 2),
(7, '2025_09_22_005415_create_alumnos_table', 3),
(8, '2025_09_22_020229_create_profesores_table', 4),
(9, '2025_09_22_025815_add_deleted_at_to_profesores_table', 5),
(10, '2025_10_08_043820_create_preguntas_and_tests_tables', 6),
(11, '2025_10_22_144443_create_carreras_table', 7),
(12, '2025_10_22_144834_create_alumnos_table', 8),
(13, '2025_10_27_184239_create_alumno_test_asignacion_table', 9),
(14, '2025_10_27_185413_create_alumno_test_asignacion_table', 10),
(15, '2025_10_27_204403_create_observaciones_table', 11),
(16, '2025_10_29_020419_add_descripcion_to_profesores_table', 12),
(17, '2025_10_29_021303_create_profesores_table', 13),
(18, '2025_10_29_024522_create_profesor_test_asignacion_table', 14),
(19, '2025_11_17_160749_create_rol_table', 15),
(20, '2025_11_17_162519_create_users_table', 16),
(21, '2025_12_01_173535_create_bigfive_tests_table', 17),
(22, '2025_12_01_173540_create_bigfive_preguntas_table', 17),
(23, '2025_12_01_173548_create_bigfive_respuestas_table', 17),
(24, '2025_12_01_175507_create_tmms24_preguntas_table', 18),
(25, '2025_12_01_175512_create_tmms24_respuestas_table', 18),
(26, '2025_12_01_175521_create_tmms24_tests_table', 18),
(27, '2025_12_01_180338_create_terman_preguntas_table', 19),
(28, '2025_12_01_180343_create_terman_tests_table', 19),
(29, '2025_12_01_180405_create_terman_respuestas_table', 19),
(30, '2025_12_03_040342_create_terman_tests_table', 20),
(31, '2025_12_03_041029_create_terman_preguntas_table', 21),
(32, '2025_12_03_041037_create_terman_respuestas_table', 21),
(33, '2025_12_03_043201_create_terman_tests_table', 22),
(34, '2025_12_03_043723_create_terman_tests_table', 23),
(35, '2025_12_03_044855_create_terman_tests_table', 24),
(36, '2025_12_03_044906_create_terman_preguntas_table', 24),
(37, '2025_12_03_044914_create_terman_respuestas_table', 24),
(38, '2025_12_03_045422_create_terman_opciones_table', 25);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `observaciones`
--

CREATE TABLE `observaciones` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `alumno_id` bigint(20) UNSIGNED NOT NULL,
  `contenido` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `observaciones`
--

INSERT INTO `observaciones` (`id`, `alumno_id`, `contenido`, `created_at`, `updated_at`, `user_id`) VALUES
(33, 191, 'webos perra', '2026-02-05 06:22:57', '2026-02-05 06:22:57', 168),
(34, 191, 'wbvos nya', '2026-02-05 06:23:19', '2026-02-05 06:23:19', 3),
(35, 191, 'wwebos', '2026-02-05 06:28:22', '2026-02-05 06:28:22', 3),
(38, 191, 'hola miagos', '2026-02-05 05:23:02', '2026-02-05 05:23:02', 3);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `observaciones_profesores`
--

CREATE TABLE `observaciones_profesores` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `profesor_id` bigint(20) UNSIGNED NOT NULL,
  `contenido` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `observaciones_profesores`
--

INSERT INTO `observaciones_profesores` (`id`, `profesor_id`, `contenido`, `created_at`, `updated_at`, `user_id`) VALUES
(6, 6, 'sdsdsd', '2026-02-05 07:07:02', '2026-02-05 07:07:02', 168);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `password_resets`
--

INSERT INTO `password_resets` (`email`, `token`, `created_at`) VALUES
('fernando.ortega@uptex.edu.mx', '$2y$10$HwUWiF7/H6P5evHhqaHGk.xvfXQI0L.ZiCSjYgateeWYlYdjsGiCi', '2026-02-04 10:17:16');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `preguntas`
--

CREATE TABLE `preguntas` (
  `ID` int(10) UNSIGNED NOT NULL,
  `Pregunta` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `preguntas`
--

INSERT INTO `preguntas` (`ID`, `Pregunta`) VALUES
(3, 'Explica el patrón MVC.'),
(4, 'Como te sientes hoy'),
(6, 'El jamón es carne de'),
(7, 'La laringe está en'),
(8, 'La guillotina causa'),
(9, 'La grúa se usa para'),
(10, 'Una figura de seis lados se llama'),
(11, 'El kilowatt mide'),
(12, 'La pauta se usa en'),
(13, 'Las esmeraldas son'),
(14, 'El metro es aproximadamente igual a'),
(15, 'Las esponjas se obtienen de'),
(16, 'Fraude es un término usado en'),
(17, 'Si la Tierra estuviera más cerca del Sol'),
(18, 'Los rayos de una rueda están frecuentemente hechos de nogal porque'),
(19, 'Un tren se detiene con más dificultad que un automóvil porque'),
(20, 'El dicho \"A golpecitos se derriba un roble\" quiere decir'),
(21, 'El dicho \"Una olla vigilada nunca hierve\" quiere decir'),
(22, 'El dicho \"Siembra pasto mientras haya sol\" quiere decir'),
(23, 'El dicho \"Zapatero a tus zapatos\" quiere decir'),
(24, 'El dicho \"La cuña para que apriete tiene que ser del mismo palo\" quiere decir'),
(25, 'Un acorazado de acero flota porque'),
(26, 'Las plumas de las alas ayudan al pájaro a volar porque'),
(27, 'El dicho \"Una golondrina no hace verano\" quiere decir'),
(28, 'salado - dulce'),
(29, 'alegrarse - regocijarse'),
(30, 'mayor - menor'),
(31, 'sentarse - pararse'),
(32, 'desperdiciar - aprovechar'),
(33, 'conceder - negar'),
(34, 'tónico - estimulante'),
(35, 'rebajar - denigrar'),
(36, 'prohibir - permitir'),
(37, 'osado - audaz'),
(38, 'arrebatado - prudente'),
(39, 'obtuso - agudo'),
(40, 'inepto - experto'),
(41, 'esquivar - huir'),
(42, 'rebelarse - someterse'),
(43, 'monotonía - variedad'),
(44, 'confrontar - consolar'),
(45, 'expeler - retener'),
(46, 'dócil - sumiso'),
(47, 'transitorio - permanente'),
(48, 'seguridad - riesgo'),
(49, 'aprobar - objetar'),
(50, 'expeler - arrojar'),
(51, 'engaño - impostura'),
(52, 'mitigar - apaciguar'),
(53, 'incitar - aplacar'),
(54, 'reverencia - veneración'),
(55, 'sobriedad - frugalidad'),
(56, 'aumentar - menguar'),
(57, 'incitar - instigar'),
(58, 'Un CIRCULO tiene siempre'),
(59, 'Un PAJARO tiene siempre'),
(60, 'La MUSICA tiene siempre'),
(61, 'Un BANQUETE tiene siempre'),
(62, 'Un CABALLO tiene siempre'),
(63, 'Un JUEGO tiene siempre'),
(64, 'Un OBJETO tiene siempre'),
(65, 'Una CONVERSACIÓN tiene siempre'),
(66, 'Una DEUDA tiene siempre'),
(67, 'Un CIUDADANO tiene siempre'),
(68, 'Un MUSEO tiene siempre'),
(69, 'Un COMPROMISO implica siempre'),
(70, 'Un BOSQUE tiene siempre'),
(71, 'Los OBSTÁCULOS tienen siempre'),
(72, 'El ABORRECIMIENTO tiene siempre'),
(73, 'Una REVISTA tiene siempre'),
(74, 'La CONTROVERSIA implica siempre'),
(75, 'Un BARCO tiene siempre'),
(76, 'A 2 por 5 pesos ¿Cuántos lápices pueden comprarse con 50 pesos?'),
(77, '¿Cuántas horas tardaría un automóvil en recorrer 660 kilómetros a la velocidad de 60 kilómetros por hora?'),
(78, 'Si un hombre gana $200.00 diarios y gasta $140.00 ¿Cuántos días tardará en ahorrar $3,000.00?'),
(79, 'Si dos pasteles cuestan $600 ¿Cuántos pesos cuesta la sexta parte de un pastel?'),
(80, '¿Cuántas veces más es 2 x 3 x 4 x 6, que 3 x 4?'),
(81, '¿Cuánto es el 15% de $120.00?'),
(82, 'El cuatro por ciento de $1,000.00 es igual al ocho por ciento ¿de qué cantidad?'),
(83, 'La capacidad de un refrigerador rectangular es de 48 metros cúbicos. Si tiene seis metros de largo por cuatro de ancho ¿cuál es su altura?'),
(84, 'Si 7 hombres hacen un pozo de 40 metros en 2 días ¿cuántos hombres se necesitan para hacerlo en medio día?'),
(85, 'A tiene $180.00; B tiene 2/3 de lo que tiene A y C 1/2 de lo que tiene B, ¿cuánto tienen todos juntos?'),
(86, 'Si un hombre corre 100 metros en 10 segundos ¿cuántos metros correrá como promedio 1/5 de segundo?'),
(87, 'Un hombre gasta 1/4 de su sueldo en casa y alimentos y 4/8 en otros gastos ¿qué tanto por ciento de su sueldo ahorra?'),
(88, 'La higiene es esencial para la salud'),
(89, 'Los taquígrafos usan el microscopio'),
(90, 'Los tiranos son justos con sus inferiores'),
(91, 'Las personas desamparadas están sujetas con frecuencia a la caridad'),
(92, 'Las personas venerables son por lo común respetadas'),
(93, 'Es el escorbuto un medicamento'),
(94, 'Es la amonestación una clase de instrumento musical'),
(95, 'Son los colores opacos preferidos para las banderas nacionales'),
(96, 'Las cosas misteriosas son a veces pavorosas'),
(97, 'Personas conscientes cometen alguna vez errores'),
(98, 'Son carnívoros los carneros'),
(99, 'Se dan asignaturas a los caballos'),
(100, 'Las cartas anónimas llevan alguna vez firma de quien las escribe'),
(101, 'Son discontinuos los sonidos intermitentes'),
(102, 'Las enfermedades estimulan el buen juicio'),
(103, 'Son siempre perversos los hechos premeditados'),
(104, 'El contacto social tiende a reducir la timidez'),
(105, 'Son enfermas las personas que tienen mal carácter'),
(106, 'Se caracteriza generalmente el rencor por la persistencia'),
(107, 'Meticuloso quiere decir lo mismo que cuidadoso'),
(108, 'ABRIGO es a USAR como PAN es a'),
(109, 'SEMANA es a MES como MES es a'),
(110, 'LEÓN es a ANIMAL como ROSA es a'),
(111, 'LIBERTAD es a INDEPENDENCIA como CAUTIVERIO es a'),
(112, 'DECIR es a DIJO como ESTAR es a'),
(113, 'LUNES es a MARTES como VIERNES es a'),
(114, 'PLOMO es a PESADO como CORCHO es a'),
(115, 'ÉXITO es a ALEGRÍA como FRACASO es a'),
(116, 'GATO es a TIGRE como PERRO es a'),
(117, '4 es a 16 como 5 es a'),
(118, 'LLORAR es a REÍR como TRISTE es a'),
(119, 'VENENO es a MUERTE como ALIMENTO es a'),
(120, '1 es a 3 como 9 es a'),
(121, 'ALIMENTO es a HAMBRE como AGUA es a'),
(122, 'AQUÍ es a ALLÍ como ESTE es a'),
(123, 'TIGRE es a PELO como TRUCHA es a'),
(124, 'PERVERTIDO es a DEPRAVADO como INCORRUPTO es a'),
(125, 'B es a D como SEGUNDO es a'),
(126, 'ESTADO es a GOBERNADOR como EJERCITO es a'),
(127, 'SUJETO es a predicado como NOMBRE es a'),
(128, 'con crecen los niños edad la'),
(129, 'buena mar beber el para agua de es'),
(130, 'lo es paz la guerra opuesto la a'),
(131, 'caballos automóvil un que caminan los despacio más'),
(132, 'consejo a veces es buen seguir un difícil'),
(133, 'cuatrocientas todos páginas contienen libros los'),
(134, 'crecen las que fresas el más roble'),
(135, 'verdadera comparada no puede amistad ser la'),
(136, 'envidia la perjudiciales gula son y la'),
(137, 'nunca acciones premiadas las deben buenas ser'),
(138, 'exteriores engañan nunca apariencias las nos'),
(139, 'nunca es hombre las que acciones demuestran un lo'),
(140, 'ciertas siempre la muerte de causan clases enfermedades'),
(141, 'odio indeseables aversión sentimientos el son y la'),
(142, 'frecuentemente por juzgar podemos acciones hombres nosotros sus a los'),
(143, 'una es sábana sarapes tan nunca los calientes como'),
(144, 'nunca que descuidados los tropiezan son'),
(145, 'a) saltar b) correr c) brincar d) pararse e) caminar'),
(146, 'a) monarquía b) comunista c) demócrata d) anarquista e) católico'),
(147, 'a) muerte b) duelo c) paseo d) pobreza e) tristeza'),
(148, 'a) carpintero b) doctor c) abogado d) ingeniero e) profesor'),
(149, 'a) cama b) silla c) plato d) sofá e) mesa'),
(150, 'a) Francisco b) Santiago c) Juan d) Sara e) Guillermo'),
(151, 'a) duro b) áspero c) liso d) suave e) dulce'),
(152, 'a) digestión b) oído c) vista d) olfato e) tacto'),
(153, 'a) automóvil b) bicicleta c) guayín d) telégrafo e) tren'),
(154, 'a) abajo b) acá c) reciente d) arriba e) allá'),
(155, 'a) Hidalgo b) Morelos c) Bravo d) Matamoros e) Bolívar'),
(156, 'a) danés b) galgo c) buldog d) pequinés e) longhorm'),
(157, 'a) tela b) algodón c) lino d) seda e) lana'),
(158, 'a) ira b) odio c) alegría d) piedad e) razonamiento'),
(159, 'a) Edison b) Franklin c) Marconi d) Fulton e) Shakespeare'),
(160, 'a) mariposa b) halcón c) avestruz d) petirrojo e) golondrina'),
(161, 'a) dar b) prestar c) perder d) ahorrar e) derrochar'),
(162, 'a) Australia b) Cuba c) Córcega d) Irlanda e) España'),
(163, '8 7 6 5 4 3'),
(164, '3 8 13 18 23 28'),
(165, '1 2 4 8 16 32'),
(166, '8 8 6 6 4 4'),
(167, '11 3/4 12 12 1/4 12 1/2 12 3/4'),
(168, '8 9 12 13 16 17'),
(169, '16 8 4 2 1 1/2'),
(170, '31.3 40.3 49.3 58.3 67.3 76.3'),
(171, '3 5 4 6 5 7'),
(172, '7 11 15 16 20 24 25 29'),
(173, '1/25 1/5 1 5'),
(174, 'Presto mucha atención a los sentimientos.'),
(175, 'Normalmente me preocupo mucho por lo que siento.'),
(176, 'Normalmente dedico tiempo a pensar en mis emociones.'),
(177, 'Pienso que merece la pena prestar atención a mis emociones y estado de ánimo.'),
(178, 'Dejo que mis sentimientos afecten a mis pensamientos.'),
(179, 'Pienso en mi estado de ánimo constantemente.'),
(180, 'A menudo pienso en mis sentimientos.'),
(181, 'Presto mucha atención a cómo me siento.'),
(182, 'Tengo claros mis sentimientos.'),
(183, 'Frecuentemente puedo definir mis sentimientos.'),
(184, 'Casi siempre sé cómo me siento.'),
(185, 'Normalmente conozco mis sentimientos sobre las personas.'),
(186, 'A menudo me doy cuenta de mis sentimientos en diferentes situaciones.'),
(187, 'Siempre puedo decir cómo me siento.'),
(188, 'A veces puedo decir cuáles son mis emociones.'),
(189, 'Puedo llegar a comprender mis sentimientos.'),
(190, 'Aunque a veces me siento triste, suelo tener una visión optimista.'),
(191, 'Aunque me sienta mal, procuro pensar en cosas agradables.'),
(192, 'Cuando estoy triste, pienso en todos los placeres de la vida.'),
(193, 'Intento tener pensamientos positivos aunque me sienta mal.'),
(194, 'Si doy demasiadas vueltas a las cosas, complicándolas, trato de calmarme.'),
(195, 'Me preocupo por tener un buen estado de ánimo.'),
(196, 'Tengo mucha energía cuando me siento feliz.'),
(197, 'Cuando estoy enfadado intento cambiar mi estado de ánimo.'),
(198, 'Soy el alma de la fiesta.'),
(199, 'Me solidarizo con los sentimientos de los demás.'),
(200, 'Hago las tareas de inmediato.'),
(201, 'Tengo frecuentes cambios de humor.'),
(202, 'Tengo la imaginación vívida.'),
(203, 'No hablo demasiado.'),
(204, 'No me intereso en los problemas de los demás.'),
(205, 'Con frecuencia olvido colocar las cosas de vuelta a donde pertenecen.'),
(206, 'La mayor parte del tiempo estoy relajado (a).'),
(207, 'No estoy interesado (a) en las ideas abstractas.'),
(208, 'Hablo con muchas personas distintas en las fiestas.'),
(209, 'Siento las emociones de los demás.'),
(210, 'Me gusta el orden.'),
(211, 'Me enojo con facilidad.'),
(212, 'Tengo dificultad para entender las ideas abstractas.'),
(213, 'Me mantengo en segundo plano.'),
(214, 'En realidad no estoy interesado (a) en los demás.'),
(215, 'Hago un desorden con las cosas.'),
(216, 'Rara vez me siento triste.'),
(217, 'No tengo una buena imaginación.'),
(218, 'No me importa ser el centro de atención.'),
(219, 'Hago que las personas se sientan cómodas.'),
(220, 'Presto atención a los detalles.'),
(221, 'Con facilidad me molesto.'),
(222, 'Estoy lleno(a) de ideas.'),
(223, 'Lo opuesto al odio es.'),
(224, 'Si tres lápices cuestan cinco pesos ¿Cuántos lápices podré comprar con cincuenta pesos?'),
(225, 'Un pájaro no siempre tiene.'),
(226, 'Lo opuesto a honor es.'),
(227, 'El zorro se parece más a.'),
(228, 'El silencio tiene la misma relación con el sonido que la oscuridad con.'),
(229, 'Un grupo consistía en dos matrimonios, dos hermanos y dos hermanas ¿Cuál es el número mínimo de personas que podrían componer el grupo?'),
(230, 'Un árbol siempre tiene.'),
(231, 'Lo opuesto de lo económico es.'),
(232, 'La plata es más cara que el hierro porque es.'),
(233, '¿Cuál de las seis razones expresa el significado del refrán: \"Comida hecha compañía desecha\"?'),
(234, '¿Cuál de las seis razones dadas en el No. 11 expresa el significado de este proverbio: \"Obra empezada, medio acabada\"?'),
(235, '¿Cuál de las seis razones, dadas en el No. 11, explica el proverbio \"Antes son mis dientes que mis parientes\"?'),
(236, 'Una luz eléctrica se relaciona con la bujía (vela de alumbrar) como un automóvil se relaciona con.'),
(237, 'Si un caballo puede correr a la velocidad de 6 metros en un ¼ de segundo ¿Cuántos metros corre en 10 segundos?'),
(238, 'Una comida siempre supone.'),
(239, 'De las cinco palabras siguientes cuatro son parecidas ¿Cuál es la que no es parecida a esas cuatro?'),
(240, 'Lo opuesto a nunca es.'),
(241, 'Un reloj tiene con el tiempo la misma relación que un termómetro con.'),
(242, '¿Cuál de las siguientes palabras debería ponerse en el espacio en blanco para que sea cierta la afirmación \"_____________ los hombres son más bajos que sus esposas\"?'),
(243, 'En la siguiente serie hay un número equivocado ¿Cuál debería ocupar su lugar?'),
(244, 'Si las dos primeras proposiciones son ciertas la tercera es: \"Todos los miembros de este club son Argentinos\", \"González no es Argentino\", \"González es miembro de este club\".'),
(245, 'Una lucha siempre tiene.'),
(246, '¿Cuál de los números de esta serie aparece antes por segunda vez?'),
(247, 'La luna se relaciona con la tierra como la tierra con.'),
(248, '¿Qué palabra hace falta para que sea verdadera la siguiente proposición? \"Los padres son ____________ más prudentes que los hijos\".'),
(249, 'Lo opuesto a torpe es.'),
(250, '\"Una madre siempre es___________ que su hija\".'),
(251, 'Cuál de las cinco proposiciones indica el significado del proverbio \"Haz bien y guárdate\"?'),
(252, '¿Cuál de las proposiciones del No. 29 explica el proverbio: \"Haz bien y no mires a quien\"?'),
(253, '¿Cuál de las proposiciones del No. 29 explica el proverbio: \"Haz buena harina y no toques bocina\"?'),
(254, 'Cuando un individuo enajena su propiedad es porque.'),
(255, '¿Qué se relaciona con enfermedad, como cuidado se relaciona con accidente?'),
(256, 'De estas cinco cosas, cuatro son parecidas en algo. ¿Cuál es la que no pertenece a ese grupo?'),
(257, 'Si diez cajas llenas de manzanas pesan cuatrocientos kilogramos ¿Cuánto pesan sólo las manzanas, si cada caja pesa 4 kilogramos vacía?'),
(258, 'Lo opuesto de esperanza es.'),
(259, 'Si todas las letras que ocupan números impares se cruzaran ¿Cuál sería la décima letra no cruzada?'),
(260, '¿Qué letra en la palabra METACRÓMICO, ocupa el mismo lugar, contando desde el principio en dicha palabra y en el alfabeto?'),
(261, 'Lo que la gente dice de una persona constituye su.'),
(262, 'Si 2 ½ mts. de tela cuestan 30 pesos ¿Cuánto cuestan 10 metros?'),
(263, 'Si las palabras siguientes se ordenaran para formar una oración ¿Con qué letra comenzaría la tercera palabra de dicha proposición?'),
(264, 'Si las primeras dos proposiciones son verdaderas, la tercera es: \"Jorge es mayor que Paco\", \"Jaime es mayor que Jorge\", \"Paco es menor que Jaime\".'),
(265, 'Suponiendo que en la palabra CONSTITUCIONAL, la primera y la segunda letras se intercambiara y también la 3ª con la 4ª y la 5ª con la 6ª, etc. escriba la letra que en el caso sería la 12ª contando de izquierda a derecha.'),
(266, 'Un número está equivocado en la siguiente serie ¿Cuál debe ir en su lugar? 0 -1 - 3 -6 - 10 -15 - 21 - 28 - 34.'),
(267, 'Si cuatro y medio metros de tela cuestan 90 pesos ¿Cuántos pesos costarán 2 ½ metros?'),
(268, 'La influencia de un hombre en la comunidad en que vive debe depender de su.'),
(269, '¿Cuál de las siguientes palabras tiene la misma relación con \"poco\" que ordinario tiene con respecto a \"excepcional\"?'),
(270, 'Lo opuesto a traidor es.'),
(271, '¿Cuál de las cinco siguientes palabras tiene menos relación con las otras cuatro?'),
(272, 'Si las dos primeras proposiciones son verdaderas, la tercera es: \"Algunos de los amigos de López son cordobeses\", \"Algunos de los amigos de López son dentistas\", \"Algunos de los amigos de López son dentistas cordobeses\".'),
(273, '¿Cuántas de las siguientes palabras pueden formarse con la palabra MURCIÉLAGO, usando las letras cualquier número de veces?'),
(274, 'La afirmación de que la luna es un queso es.'),
(275, 'De las cinco cosas que se nombran en seguida, cuatro se parecen ¿Cuál no se relaciona con las otras?'),
(276, '¿Qué cosa se relaciona con un cubo, como un círculo con un cuadrado?'),
(277, 'Si las palabras siguientes se vieran por reflexión en un espejo lateral, ¿Cuál de ellas se vería exactamente igual a como está escrita?'),
(278, 'Si una cinta de 24 cms. de largo, mide 22 cms. después de lavada ¿Qué longitud tendrá una cinta de 36 cms. después de lavada?'),
(279, '¿Cuál de las siguientes palabras indica un rasgo de carácter?'),
(280, 'Encuentre dos letras en la palabra DOMINGO que tiene tantas letras entre ambas como las mismas letras que tiene el alfabeto.'),
(281, 'Revolución se relaciona con evolución como aviación se relaciona con.'),
(282, 'En la siguiente serie hay un número equivocado ¿Con qué otro debe reemplazarse?'),
(283, 'Si Juan puede andar en bicicleta 30 metros, mientras Pedro anda 20 ¿Cuántos puede andar Juan mientras Pedro anda 30 metros?'),
(284, 'En la siguiente serie cuente cada N que está seguida inmediatamente por una O, siempre que la O no esté seguida por una T. Diga cuántas N en estas condiciones se encuentra.'),
(285, 'Se dice que un hombre adverso a los cambios es.'),
(286, 'Indique la letra que es la cuarta a la izquierda de la letra que está a la mitad del camino entre la O y la S en el alfabeto.'),
(287, '¿Qué número está en el espacio que pertenece al rectángulo y al triángulo pero no al círculo?'),
(288, '¿Qué número está en las mismas figuras geométricas que el número 8?'),
(289, '¿Cuántos espacios hay que están sólo en dos de las figuras geométricas?'),
(290, 'Una superficie se relaciona con una línea, como una línea se relaciona con.'),
(291, 'Si las proposiciones que siguen son verdaderas, la tercera es: \"No se puede llegar a ser buen violinista sin mucha práctica\", \"Carlos practica mucho en el violín\", \"Carlos será un gran violinista\".'),
(292, 'Si las siguientes palabras se ordenaran a modo de formar una oración con sentido ¿Con qué letra terminaría la última palabra?'),
(293, 'Se dice que un hombre que al tomar una decisión está influenciado por opiniones preconcebidas es.'),
(294, 'En una confitería se sirve una mezcla de dos partes de crema y tres de leche ¿Cuántos litros de crema serán necesarios para hacer 15 litros de mezcla?'),
(295, '¿Qué cosa tiene la misma relación con la sangre que la física con el movimiento?'),
(296, 'Un juicio cuyo significado no es definido se dice que es.'),
(297, 'Si se corta un alambre de 20 cms. de largo de modo que un pedazo sea 2/3 del otro ¿Cuántos centímetros más corto será el menor?'),
(298, 'El último mes del año es.'),
(299, 'CAPTURAR es lo contrario de.'),
(300, 'Todas las palabras abajo citadas se parecen entre sí ¿Cuál es la que menos parecido tiene con las otras?'),
(301, 'Conteste SI o NO: R.I.P. significa \"ruegue a Dios por él\".'),
(302, 'En el siguientes conjunto de palabras ¿cuál es diferente de las otras?'),
(303, 'USUAL es lo contrario de.'),
(304, '¿Cuál figura puede hacerse de esas dos partes?'),
(305, 'Vea la fila de números abajo indicados. ¿Cuál número debe venir después? 8 4 2 1 ½ ¼.'),
(306, 'CLIENTE-CONSUMIDOR. Estas palabras tienen.'),
(307, '¿Cuál de las palabras citadas abajo está relacionada con oler, como los dientes se relacionan con la acción de masticar?'),
(308, 'VERANO es lo contrario de.'),
(309, 'Un avión vuela 300 metros en ½ segundo. A esta misma velocidad ¿Cuántos metros recorrerá en 10 segundos?'),
(310, 'Suponga que las dos primeras afirmaciones son ciertas. La última es: \"Estos niños son normales. Todos los niños normales son activos. Estos niños son activos.\"'),
(311, 'REMOTO es lo contrario de.'),
(312, 'Los dulces de limón se venden a 3 por 10 pesos. ¿Cuánto costará una docena y media?'),
(313, '¿Cuántas de las 5 cantidades abajo indicadas son idénticas una a la otra?'),
(314, 'Imagine Ud. que acomoda las siguientes palabras de modo que hagan una afirmación cierta. Luego escriba la última letra de la última palabra como respuesta a este problema.'),
(315, 'Un niño tiene 5 años y su hermana el doble de edad que él. Cuando el niño tenga 8 años, ¿Cuál será la edad de su hermana?'),
(316, 'BAZO-VASO. Estas palabras tienen.'),
(317, 'Suponga que las dos primeras afirmaciones son verdaderas. La última es: \"Juan tiene la misma edad que María. María es menor que Guillermo. Juan es más joven que Guillermo.\"'),
(318, 'Un negociante compró varios cuadros por $4,000.ºº. Los vendió en $5,000.ºº, ganando $50.ºº en cada cuadro. ¿Cuántos cuadros compró?'),
(319, 'Suponga que arregla las siguientes palabras de manera que hagan una oración completa. Si es un razonamiento verdadero ponga una (v) en el paréntesis correspondiente; si es falsa ponga una (f): \"huevos ponen todas las gallinas\".'),
(320, 'Dos de los siguientes proverbios tienen igual significado. ¿Cuáles son?'),
(321, 'Un reloj se atrasa un minuto 18 segundos en 39 días. ¿Cuántos segundos se atrasa por día?'),
(322, 'HASTA-ASTA. Estas palabras tienen.'),
(323, 'Suponga que las dos primeras afirmaciones son correctas. La última es: \"Todos los cuákeros son pacifistas. Algunas personas en este cuarto son cuákeros. Algunas personas en este cuarto son pacifistas.\"'),
(324, 'En 30 días un niño ahorró $100.ºº ¿Cuál fue su promedio de ahorro diario?'),
(325, 'INGENIOSO-INGENUO. Estas palabras tienen.'),
(326, 'Dos hombres pescaron 36 pescados: X pescó 5 veces más lo que Y ¿Cuántos pescó Y?'),
(327, 'Un depósito rectangular, completamente lleno, contiene 800 metros cúbicos de granos. Si el depósito tiene 8 mts. de ancho y 10 mts. de largo ¿Qué profundidad tiene?'),
(328, 'Uno de los siguientes números no encaja en la serie ¿Cuál debe estar en su lugar? ½ ¼ 1/6 1/8 1/9 1/12.'),
(329, 'Conteste a esta pregunta SI ó NO: A.C. significa \"Antes de Cristo\".'),
(330, 'CREYENTE-CRÉDULO. Estas palabras tienen.'),
(331, 'Una falda necesita 2 ¼ mts. de tela ¿Cuántas faldas pueden hacerse de 45 mts?'),
(332, 'Un reloj estaba exacto al mediodía del lunes. A las 2 p.m. del miércoles tenía un retraso de 25 segundos. A la misma velocidad ¿Cuánto se retrasó en media hora?'),
(333, 'Nuestro equipo de Base-ball perdió 9 juegos en esta temporada. Esto fue 3/8 de lo que jugaron. ¿Cuántos juegos jugaron en esa temporada?'),
(334, '¿Cuál es el número que continúa a los siguientes? 1 .5 .25 .125.'),
(335, 'Esta figura geométrica puede dividirse por una línea recta en dos partes que unidas en cierto modo hacen un cuadrado perfecto. Dibuje dicha línea juntando dos de los números. Después escriba los números que den el resultado correcto.'),
(336, 'Los significados de las siguientes oraciones son.'),
(337, 'De los cinco nombres citados abajo. ¿Cuántos son idénticos el uno del otro?'),
(338, 'Dos de los proverbios abajo citados tienen igual significado. ¿Cuáles son?'),
(339, 'Esta figura geométrica puede dividirse por una línea recta en dos partes de tal manera que al unirla de cierto modo hace un cuadrado perfecto. Dibuje dicha línea juntando dos de los números. Después escriba los números que den el resultado correcto.'),
(340, '¿Cuál de los números de este grupo representa la cantidad más pequeña? 10 1 .999 .33 11.'),
(341, 'Los significados de las siguientes oraciones son.'),
(342, 'Un vendedor compra un cajón de naranjas que contiene 12 docenas a $1.80. Sabe que dos docenas se pudrirán antes de que las venda ¿A qué precio por docena deberá vender las buenas para ganar 1/3 del costo total?'),
(343, 'En las siguientes palabras ¿Cuál de ellas es diferente a las demás?'),
(344, 'Suponga que las dos primeras afirmaciones son ciertas. La última es: \"Algunos grandes hombres son ridiculizados. Yo he sido ridiculizado. Yo soy un gran hombre.\"'),
(345, 'Tres hombres forman una sociedad y acuerdan dividir las ganancias por igual. X invierte $4,500.ºº, Y invierte $3,500.ºº y Z invierte $2,000.ºº. Si las ganancias son de $1,500.00 ¿Cuánto menos recibe X de lo que debería haber recibido si las ganancias hubieran sido proporcionales a lo que invirtió cada uno?'),
(346, 'Cuatro de las siguientes 5 partes pueden colocarse juntas de tal manera que formen un triángulo ¿Cuáles 4 son?'),
(347, 'Al imprimir un artículo de 30,000 palabras, el impresor decide usar dos tamaños de letra. Al usar la letra más grande, una página impresa contiene 1200 palabras. Al usar la letra más pequeña, una página contiene 1500 palabras. Se le permite en la revista al ya mencionado artículo 22 páginas ¿Cuántas páginas deberán usarse para la letra pequeña?'),
(348, 'Es más probable que un automóvil tenga'),
(349, 'Para indicar el movimiento de un eje se usa la palabra'),
(350, 'El pájaro carpintero dio al árbol muchos picotazos en rápida'),
(351, 'Un caballo no siempre tiene'),
(352, 'Lo opuesto a generoso es'),
(353, 'Un hombre siempre es más que su hija'),
(354, 'Una suegra es a un yerno como un suegro es a una'),
(355, 'El primer dibujo de abajo se relaciona con el segundo en la misma forma que el tercero se relaciona con uno de los cuatro que siguen ¿Con cuál se relaciona?'),
(356, 'Lo opuesto a extraño es'),
(357, 'En un juego de fútbol siempre hay'),
(358, 'Una aspiradora es a una escoba lo que un refrigerador es a'),
(359, 'En una fiesta estaban un hombre y su esposa, sus tres hijos con sus respectivas esposas y cuatro niños de cada una de las familias de los hijos. ¿Cuántas personas había en la fiesta?'),
(360, 'La lana es generalmente más cara que el algodón porque es más'),
(361, 'Lo contrario de natural es'),
(362, '¿Qué letra de la palabra \"confidencial\" ocupa en ésta (contando desde el principio) la misma posición del alfabeto?'),
(363, '¿Cuál de las cinco palabras de abajo se parece menos a las otras cuatro?'),
(364, 'Es más probable que una iglesia tenga'),
(365, '¿Cuál de las cinco palabras de abajo se parece menos a las otras cuatro?'),
(367, '¿Cuál de las cinco palabras de abajo aparecería por último en el diccionario?'),
(368, 'En la siguiente serie hay un número errado ¿Cuál debería ser el número correcto?'),
(369, 'Una cinta métrica es a distancia lo que un reloj es a'),
(370, 'Si con 3 1/3 metros de listón se hacen 25 insignias, con 10 metros ¿Cuántas se harán?'),
(371, 'Médico es a doctor lo que abogado es a'),
(372, 'Todos los jóvenes que están en este salón son miembros del Club. Francisco está en este salón. Francisco no es miembro del club. Si las dos primeras afirmaciones son verdaderas, la tercera es'),
(373, 'Si las siguientes palabras se ordenaran para formar la mejor oración que es posible construir con ellas, ¿con qué letra comenzaría la segunda palabra de la oración?'),
(374, 'Si 10 cajas de manzanas valen $20 y cada caja vale 15 c, ¿Cuánto valen las manzanas sin las cajas?'),
(375, 'Si aceptamos el derecho de otras personas a pensar u opinar en distinta forma a la nuestra, somos'),
(376, 'Un rosal debe tener'),
(377, 'Si los lápices se venden a 3 por 10 centavos, ¿Cuántos pueden comprarse con 90 centavos?'),
(378, '\"Pongo\" es a \"opongo\" como (?) es a \"ocaso\"'),
(379, 'Transportar significa llevar a través, transmitir significa mandar a través. Por lo tanto, \"trans\" significa'),
(380, '-'),
(381, 'Si una cámara de cine puede tomar 6 fotos en ¼ de segundo, ¿Cuántas fotos puede tomar en 10 segundos?'),
(382, '¿Cuál de los siguientes pares de palabras se parece menos a los otros pares?'),
(383, '\"Iré\" es a \"fui\" como \"mañana\" es a'),
(384, 'Todas las personas que viven en este apartamento son conservadoras. Pérez no es conservador. Pérez vive en este departamento. Si las dos primeras afirmaciones son ciertas, la tercera es'),
(385, '\"Franco\" es a \"flanco\" como (?) es a \"blindo\"'),
(386, '¿Cuál de las palabras de abajo se parece más a amor, enojo y esperanza?'),
(387, 'Lo contrario de general es'),
(388, '¿Qué letra ocupa el tercer lugar hacia la izquierda de la letra que está en medio de la R y la M en la palabra \"expresamente\"?'),
(389, 'Pensar que las rosas pueden sentir tristeza es'),
(390, 'Carlos es más joven que Enrique. Pedro es más joven que Carlos. Enrique es más viejo que Pedro. Si las dos primeras afirmaciones son ciertas, la tercera es'),
(391, '¿Cuál de los siguientes términos describe un rasgo de carácter?'),
(392, 'De un club que acepta como miembros sólo a personas muy ricas, se dice que es'),
(393, 'Consejo municipal es a ciudad lo que (?) es a país'),
(394, 'De una cosa que se ajusta a las normas establecidas se dice que es'),
(395, 'Un lago es a la tierra lo que (?) es al océano'),
(396, 'Encuentre en la palabra \"mater\", las dos letras que estén separadas por un número de letras igual al que las separa en el alfabeto. ¿Cuál de estas dos letras aparece primero en el alfabeto?'),
(397, '-'),
(398, 'Algunos miembros de este club son metodistas. Algunos miembros son músicos. Algunos miembros son músicos metodistas. Si las dos primeras afirmaciones son ciertas, la tercera es'),
(399, 'Lo opuesto a sincero es'),
(400, 'Si el sentido de una oración no está claro, se dice que la oración es'),
(401, 'Si las letras minúsculas de abajo se colocaran en orden opuesto al que tienen en el alfabeto, ¿Cuál sería la cuarta letra?'),
(402, '¿Cuántas palabras de las que aparecen abajo pueden formarse tomando letras de la palabra \"navegar\", usando dos veces cualquier letra si es necesario?'),
(403, '¿Cuál de las cuatro palabras de abajo se parece menos a las otras tres?'),
(404, 'Si las sílabas NAN, NON, DAD, PEP y TOT se imprimieran en un cartel y se leyeran las respectivas imágenes en un espejo, ¿Cuántas de ellas se verían igual que si se leyeran directamente del cartel?'),
(405, 'En la siguiente serie hay un número errado ¿Cuál debería ser el número correcto?'),
(406, 'Si 4 ¼ metros de listón cuestan $9, ¿cuánto costarán 3 ½ metros?'),
(407, '¿Con cuál de las cinco expresiones de abajo se puede comenzar la siguiente oración? \"Está nublado, la luna se verá esta noche\"'),
(408, '-'),
(409, 'Si las siguientes palabras se ordenaran para formar la mejor oración que es posible construir con ellas, ¿con qué letra comenzaría la sexta palabra de la oración?'),
(410, 'Una palabra que significa rehusar, rechazar, descartar o negar es'),
(411, 'Lo opuesto a efecto es'),
(412, 'De un costo que está mucho más alto que lo acostumbrado o razonable se dice que es'),
(413, '¿Cuál de las cinco cosas de abajo se parece más a carbón, alquitrán y carbón de piedra?'),
(414, 'En la siguiente serie hay un número errado ¿Cuál debería ser el número correcto?'),
(415, 'Un refresco está hecho de una mezcla de 2 partes de jugo de toronja y 3 partes de jugo de naranja. ¿Cuántos litros de jugo de naranja se necesitarán para hacer 15 litros de esta mezcla?'),
(416, 'Si usted invierte mucho tiempo en hacer un trabajo, se dice que usted lo hace'),
(417, 'Tomás puede leer 30 páginas de un libro, mientras Raúl lee 20 páginas. ¿Cuántas páginas leerá Tomás mientras Raúl lee 30 páginas?'),
(418, 'La astronomía es al sol y a las estrellas como (?) es a la respiración y a la digestión'),
(419, 'Si una banda de hule de 24 cms. de largo se estira hasta una longitud de 30 cms, ¿qué longitud, así estirada, tendría una sección de 18 cms de la misma banda?'),
(420, '-'),
(421, 'No se puede llegar a ser una buena taquígrafa sin practicar diligentemente. Alicia practica taquigrafía diligentemente. Alicia será una buena taquígrafa. Si las dos primeras afirmaciones son ciertas, la tercera es'),
(422, '¿Cuál de los siguientes cuatro pares de palabras se parecen menos a los otros tres?'),
(423, 'Si las siguientes palabras se ordenaran para formar la mejor oración que es posible construir con ellas, ¿con qué letra comenzaría la segunda palabra de la oración?'),
(424, '¿Qué número está en el espacio más pequeño que está en el círculo y en el triángulo, pero no en el cuadrado?'),
(425, '¿Qué número está en la misma, o las mismas figuras geométricas (y no en otras) que el número 3? (Las figuras geométricas son el círculo, el triángulo y el cuadrado)'),
(426, '¿Cuántos espacios hay que se encuentran en dos y sólo dos de las figuras geométricas?'),
(427, 'Si una cuerda de 20 metros de largo se corta en 2 partes, de modo que una de ellas tenga los 2/3 de la longitud de la otra, ¿de qué longitud será la parte más larga?'),
(428, 'Cuál es la capital de Francia?'),
(429, 'En qué año llegó Cristóbal Colón a América?'),
(430, 'Cuál es el elemento químico con símbolo O?'),
(431, 'Cuál es el río más largo del mundo?'),
(432, 'Quién escribió “Cien años de soledad”?'),
(433, 'Cuánto es 12 x 8?'),
(434, 'Qué planeta es conocido como el planeta rojo?'),
(435, 'Cuál es la fórmula del agua?'),
(436, 'Quién pintó la Mona Lisa?'),
(437, 'Cuál es la velocidad de la luz en el vacío (aprox.)?'),
(438, 'Cuál es la capital de Francia?'),
(439, 'En qué año llegó Cristóbal Colón a América?'),
(440, 'Cuál es el elemento químico con símbolo O?'),
(441, 'Cuál es el río más largo del mundo?'),
(442, 'Quién escribió “Cien años de soledad”?'),
(443, 'Cuánto es 12 x 8?'),
(444, 'Qué planeta es conocido como el planeta rojo?'),
(445, 'Cuál es la fórmula del agua?'),
(446, 'Quién pintó la Mona Lisa?'),
(447, 'Cuál es la velocidad de la luz en el vacío (aprox.)?'),
(448, 'dad'),
(449, 'asd'),
(450, 'sadad'),
(451, 'asd'),
(452, 'dadadadada'),
(453, 'd'),
(454, 'ad'),
(455, 'ad');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `profesores`
--

CREATE TABLE `profesores` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `apellido_paterno` varchar(255) NOT NULL,
  `apellido_materno` varchar(255) DEFAULT NULL,
  `correo` varchar(255) NOT NULL,
  `numero_empleado` varchar(255) NOT NULL,
  `estado` enum('activo','inactivo') NOT NULL DEFAULT 'activo',
  `fecha_nacimiento` date NOT NULL,
  `descripcion` text DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `profesores`
--

INSERT INTO `profesores` (`id`, `nombre`, `apellido_paterno`, `apellido_materno`, `correo`, `numero_empleado`, `estado`, `fecha_nacimiento`, `descripcion`, `deleted_at`, `created_at`, `updated_at`, `user_id`) VALUES
(5, 'HUGO', 'EVERARDO', 'SIMON', 'fsdfsdfsd@gmail.com', '5363633', 'activo', '1998-03-02', 'LOCO', NULL, '2025-11-18 02:07:37', '2026-02-13 02:17:13', NULL),
(6, 'SEÑOR', 'ELECTRICO', 'MESSI', 'MESSI@gmail.com', '565656', 'activo', '1980-09-08', '....', NULL, '2025-11-18 02:15:40', '2026-01-29 23:17:05', NULL),
(15, 'JOEL ABRAHAM', 'OLIVERA', 'ORTIZ', 'fsdfsdf3sd@gmail.com', 'EREWRW', 'activo', '0033-03-31', NULL, NULL, '2026-02-02 11:09:20', '2026-02-05 10:57:56', 177),
(16, 'Hugo', 'OLIVERA', 'ORTIZ', 'hugohugo@gmail.com', '342444324', 'activo', '0023-03-31', 'el loco', NULL, '2026-02-05 09:03:09', '2026-02-13 02:08:16', 179),
(17, 'Valeria', 'Sanchez', 'Mendez', 'valeriasanchez@gmail.com', '53636332323', 'activo', '2222-02-02', NULL, NULL, '2026-02-05 10:48:41', '2026-02-05 10:58:08', 183),
(18, 'Emanuel', 'Agiñiga', 'Canto', 'emma@gmail.com', '20184511', 'activo', '2002-05-15', NULL, NULL, '2026-02-07 05:29:37', '2026-02-07 05:29:37', 187),
(19, 'el pepe', 'el pepe', 'el pepe', 'elpepe@gmail.com', '78787979', 'activo', '1997-12-30', NULL, NULL, '2026-02-13 02:07:19', '2026-02-13 02:17:15', 189);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `profesor_test_asignacion`
--

CREATE TABLE `profesor_test_asignacion` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `profesor_id` bigint(20) UNSIGNED NOT NULL,
  `test_numero` varchar(255) NOT NULL,
  `fecha_asignacion` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `estado` enum('pendiente','completado','bloqueado') DEFAULT 'pendiente',
  `intentos` int(11) DEFAULT 0,
  `ultimo_intento` timestamp NULL DEFAULT NULL,
  `puede_reintentar` tinyint(1) DEFAULT 1,
  `completado` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `profesor_test_asignacion`
--

INSERT INTO `profesor_test_asignacion` (`id`, `profesor_id`, `test_numero`, `fecha_asignacion`, `created_at`, `updated_at`, `estado`, `intentos`, `ultimo_intento`, `puede_reintentar`, `completado`) VALUES
(19, 5, 'test_tmms24', '2026-02-05 06:15:32', '2026-02-05 06:15:32', '2026-02-06 05:12:02', 'bloqueado', 0, NULL, 0, 0),
(20, 16, 'test_tmms24', '2026-02-05 06:15:58', '2026-02-05 06:15:58', '2026-02-23 05:11:16', 'completado', 6, '2026-02-23 05:08:57', 0, 1),
(22, 16, 'test_terman', '2026-02-05 08:24:48', '2026-02-05 08:24:48', '2026-02-23 05:13:10', 'completado', 17, '2026-02-23 05:11:20', 0, 1),
(23, 16, 'test_bigfive', '2026-02-06 05:37:23', '2026-02-06 05:37:23', '2026-02-23 05:07:26', 'completado', 17, '2026-02-23 05:07:02', 0, 1),
(24, 18, 'test_tmms24', '2026-02-07 05:32:31', '2026-02-07 05:32:31', '2026-02-07 17:20:13', 'bloqueado', 1, '2026-02-07 17:18:52', 0, 1),
(25, 18, 'test_terman', '2026-02-07 17:18:12', '2026-02-07 17:18:12', '2026-02-07 17:18:45', 'pendiente', 0, NULL, 1, 0),
(26, 18, 'test_bigfive', '2026-02-20 17:30:44', '2026-02-20 17:30:44', '2026-02-20 17:30:44', 'pendiente', 0, NULL, 1, 0);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `rol`
--

CREATE TABLE `rol` (
  `idrol` bigint(20) UNSIGNED NOT NULL,
  `descripcion` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `rol`
--

INSERT INTO `rol` (`idrol`, `descripcion`, `created_at`, `updated_at`) VALUES
(1, 'PSICOLOGA', NULL, NULL),
(2, 'PSICOPEDAGOGA', '2025-11-17 16:10:24', NULL),
(3, 'ADMINISTRADOR', '2025-11-17 16:10:38', NULL),
(4, 'ALUMNO', NULL, NULL),
(5, 'PROFESOR', NULL, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `terman_opciones`
--

CREATE TABLE `terman_opciones` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `pregunta_id` bigint(20) UNSIGNED NOT NULL,
  `letra` varchar(255) NOT NULL,
  `texto` varchar(255) NOT NULL,
  `es_correcta` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `terman_opciones`
--

INSERT INTO `terman_opciones` (`id`, `pregunta_id`, `letra`, `texto`, `es_correcta`, `created_at`, `updated_at`) VALUES
(777, 226, 'a', 'Granos', 0, '2025-12-03 11:27:22', '2025-12-03 11:27:22'),
(778, 226, 'b', 'Petróleo', 1, '2025-12-03 11:27:22', '2025-12-03 11:27:22'),
(779, 226, 'c', 'Trementina', 0, '2025-12-03 11:27:22', '2025-12-03 11:27:22'),
(780, 226, 'd', 'Semilla', 0, '2025-12-03 11:27:22', '2025-12-03 11:27:22'),
(781, 227, 'a', '1000 Kg', 1, '2025-12-03 11:27:22', '2025-12-03 11:27:22'),
(782, 227, 'b', '2000 Kg', 0, '2025-12-03 11:27:22', '2025-12-03 11:27:22'),
(783, 227, 'c', '3000 Kg', 0, '2025-12-03 11:27:22', '2025-12-03 11:27:22'),
(784, 227, 'd', '4000 Kg', 0, '2025-12-03 11:27:22', '2025-12-03 11:27:22'),
(785, 228, 'a', 'Mazatlán', 0, '2025-12-03 11:27:22', '2025-12-03 11:27:22'),
(786, 228, 'b', 'Acapulco', 0, '2025-12-03 11:27:22', '2025-12-03 11:27:22'),
(787, 228, 'c', 'Progreso', 0, '2025-12-03 11:27:22', '2025-12-03 11:27:22'),
(788, 228, 'd', 'Veracruz', 1, '2025-12-03 11:27:22', '2025-12-03 11:27:22'),
(789, 229, 'a', 'Ver', 1, '2025-12-03 11:27:22', '2025-12-03 11:27:22'),
(790, 229, 'b', 'Oír', 0, '2025-12-03 11:27:22', '2025-12-03 11:27:22'),
(791, 229, 'c', 'Probar', 0, '2025-12-03 11:27:22', '2025-12-03 11:27:22'),
(792, 229, 'd', 'Sentir', 0, '2025-12-03 11:27:22', '2025-12-03 11:27:22'),
(793, 230, 'a', 'Corteza', 0, '2025-12-03 11:27:22', '2025-12-03 11:27:22'),
(794, 230, 'b', 'Fruto', 1, '2025-12-03 11:27:22', '2025-12-03 11:27:22'),
(795, 230, 'c', 'Hojas', 0, '2025-12-03 11:27:22', '2025-12-03 11:27:22'),
(796, 230, 'd', 'Raíz', 0, '2025-12-03 11:27:22', '2025-12-03 11:27:22'),
(797, 231, 'a', 'Carnero', 0, '2025-12-03 11:27:22', '2025-12-03 11:27:22'),
(798, 231, 'b', 'Vaca', 0, '2025-12-03 11:27:22', '2025-12-03 11:27:22'),
(799, 231, 'c', 'Gallina', 0, '2025-12-03 11:27:22', '2025-12-03 11:27:22'),
(800, 231, 'd', 'Cerdo', 1, '2025-12-03 11:27:22', '2025-12-03 11:27:22'),
(801, 232, 'a', 'Abdomen', 0, '2025-12-03 11:27:22', '2025-12-03 11:27:22'),
(802, 232, 'b', 'Cabeza', 0, '2025-12-03 11:27:22', '2025-12-03 11:27:22'),
(803, 232, 'c', 'Garganta', 1, '2025-12-03 11:27:22', '2025-12-03 11:27:22'),
(804, 232, 'd', 'Espalda', 0, '2025-12-03 11:27:22', '2025-12-03 11:27:22'),
(805, 233, 'a', 'Muerte', 1, '2025-12-03 11:27:22', '2025-12-03 11:27:22'),
(806, 233, 'b', 'Enfermedad', 0, '2025-12-03 11:27:22', '2025-12-03 11:27:22'),
(807, 233, 'c', 'Fiebre', 0, '2025-12-03 11:27:22', '2025-12-03 11:27:22'),
(808, 233, 'd', 'Malestar', 0, '2025-12-03 11:27:22', '2025-12-03 11:27:22'),
(809, 234, 'a', 'Perforar', 0, '2025-12-03 11:27:22', '2025-12-03 11:27:22'),
(810, 234, 'b', 'Cortar', 0, '2025-12-03 11:27:22', '2025-12-03 11:27:22'),
(811, 234, 'c', 'Levantar', 1, '2025-12-03 11:27:22', '2025-12-03 11:27:22'),
(812, 234, 'd', 'Exprimir', 0, '2025-12-03 11:27:22', '2025-12-03 11:27:22'),
(813, 235, 'a', 'Pentágono', 0, '2025-12-03 11:27:22', '2025-12-03 11:27:22'),
(814, 235, 'b', 'Paralelogramo', 0, '2025-12-03 11:27:22', '2025-12-03 11:27:22'),
(815, 235, 'c', 'Hexágono', 1, '2025-12-03 11:27:22', '2025-12-03 11:27:22'),
(816, 235, 'd', 'Trapecio', 0, '2025-12-03 11:27:22', '2025-12-03 11:27:22'),
(817, 236, 'a', 'Lluvia', 0, '2025-12-03 11:27:22', '2025-12-03 11:27:22'),
(818, 236, 'b', 'Viento', 0, '2025-12-03 11:27:22', '2025-12-03 11:27:22'),
(819, 236, 'c', 'Electricidad', 1, '2025-12-03 11:27:22', '2025-12-03 11:27:22'),
(820, 236, 'd', 'Presión', 0, '2025-12-03 11:27:22', '2025-12-03 11:27:22'),
(821, 237, 'a', 'Agricultura', 0, '2025-12-03 11:27:22', '2025-12-03 11:27:22'),
(822, 237, 'b', 'Música', 1, '2025-12-03 11:27:22', '2025-12-03 11:27:22'),
(823, 237, 'c', 'Fotografía', 0, '2025-12-03 11:27:22', '2025-12-03 11:27:22'),
(824, 237, 'd', 'Escenografía', 0, '2025-12-03 11:27:22', '2025-12-03 11:27:22'),
(825, 238, 'a', 'Azules', 0, '2025-12-03 11:27:22', '2025-12-03 11:27:22'),
(826, 238, 'b', 'Verdes', 1, '2025-12-03 11:27:22', '2025-12-03 11:27:22'),
(827, 238, 'c', 'Rojas', 0, '2025-12-03 11:27:22', '2025-12-03 11:27:22'),
(828, 238, 'd', 'Amarillas', 0, '2025-12-03 11:27:22', '2025-12-03 11:27:22'),
(829, 239, 'a', 'Pie', 0, '2025-12-03 11:27:22', '2025-12-03 11:27:22'),
(830, 239, 'b', 'Pulgada', 0, '2025-12-03 11:27:22', '2025-12-03 11:27:22'),
(831, 239, 'c', 'Yarda', 1, '2025-12-03 11:27:22', '2025-12-03 11:27:22'),
(832, 239, 'd', 'Milla', 0, '2025-12-03 11:27:22', '2025-12-03 11:27:22'),
(833, 240, 'a', 'Animales', 1, '2025-12-03 11:27:22', '2025-12-03 11:27:22'),
(834, 240, 'b', 'Hierbas', 0, '2025-12-03 11:27:22', '2025-12-03 11:27:22'),
(835, 240, 'c', 'Bosques', 0, '2025-12-03 11:27:22', '2025-12-03 11:27:22'),
(836, 240, 'd', 'Minas', 0, '2025-12-03 11:27:22', '2025-12-03 11:27:22'),
(837, 241, 'a', 'Medicina', 0, '2025-12-03 11:27:22', '2025-12-03 11:27:22'),
(838, 241, 'b', 'Teología', 0, '2025-12-03 11:27:22', '2025-12-03 11:27:22'),
(839, 241, 'c', 'Leyes', 1, '2025-12-03 11:27:22', '2025-12-03 11:27:22'),
(840, 241, 'd', 'Pedagogía', 0, '2025-12-03 11:27:22', '2025-12-03 11:27:22'),
(841, 242, 'a', 'Las estrellas desaparecerían', 0, '2025-12-03 11:27:22', '2025-12-03 11:27:22'),
(842, 242, 'b', 'Los meses serían más largos', 0, '2025-12-03 11:27:22', '2025-12-03 11:27:22'),
(843, 242, 'c', 'La Tierra estaría más caliente', 1, '2025-12-03 11:27:22', '2025-12-03 11:27:22'),
(844, 243, 'a', 'El nogal es fuerte', 1, '2025-12-03 11:27:22', '2025-12-03 11:27:22'),
(845, 243, 'b', 'Se corta fácilmente', 0, '2025-12-03 11:27:22', '2025-12-03 11:27:22'),
(846, 243, 'c', 'Coge bien la pintura', 0, '2025-12-03 11:27:22', '2025-12-03 11:27:22'),
(847, 244, 'a', 'Tiene más ruedas', 0, '2025-12-03 11:27:22', '2025-12-03 11:27:22'),
(848, 244, 'b', 'Es más pesado', 1, '2025-12-03 11:27:22', '2025-12-03 11:27:22'),
(849, 244, 'c', 'Sus frenos no son buenos', 0, '2025-12-03 11:27:22', '2025-12-03 11:27:22'),
(850, 245, 'a', 'Que los robles son débiles', 0, '2025-12-03 11:27:22', '2025-12-03 11:27:22'),
(851, 245, 'b', 'Que son mejores los golpes pequeños', 0, '2025-12-03 11:27:22', '2025-12-03 11:27:22'),
(852, 245, 'c', 'Que el esfuerzo constante logra resultados sorprendentes', 1, '2025-12-03 11:27:22', '2025-12-03 11:27:22'),
(853, 246, 'a', 'Que no debemos vigilarla cuando está en el fuego', 0, '2025-12-03 11:27:22', '2025-12-03 11:27:22'),
(854, 246, 'b', 'Que tarda en hervir', 0, '2025-12-03 11:27:22', '2025-12-03 11:27:22'),
(855, 246, 'c', 'Que el tiempo se alarga cuando esperamos algo', 1, '2025-12-03 11:27:22', '2025-12-03 11:27:22'),
(856, 247, 'a', 'Que el pasto se siembra en verano', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(857, 247, 'b', 'Que debemos aprovechar nuestras oportunidades', 1, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(858, 247, 'c', 'Que el pasto no debe cortarse en la noche', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(859, 248, 'a', 'Que un zapatero no debe abandonar sus zapatos', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(860, 248, 'b', 'Que los zapateros no deben estar ociosos', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(861, 248, 'c', 'Que debemos trabajar en lo que podamos hacer mejor', 1, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(862, 249, 'a', 'Que el palo sirve para apretar', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(863, 249, 'b', 'Que las cuñas siempre son de manera', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(864, 249, 'c', 'Nos exigen más las personas que nos conocen', 1, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(865, 250, 'a', 'La máquina lo hace flotar', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(866, 250, 'b', 'Porque tiene grandes espacios huecos', 1, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(867, 250, 'c', 'Contiene algo de madera', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(868, 251, 'a', 'Las alas ofrecen una amplia superficie ligera', 1, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(869, 251, 'b', 'Mantiene el aire fuera del cuerpo', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(870, 251, 'c', 'Disminuyen su peso', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(871, 252, 'a', 'Que las golondrinas regresan', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(872, 252, 'b', 'Que un simple dato no es suficiente', 1, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(873, 252, 'c', 'Que los pájaros se agregan a nuestros placeres del verano', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(874, 253, 'i', 'Igual', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(875, 253, 'o', 'Opuesto', 1, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(876, 254, 'i', 'Igual', 1, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(877, 254, 'o', 'Opuesto', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(878, 255, 'i', 'Igual', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(879, 255, 'o', 'Opuesto', 1, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(880, 256, 'i', 'Igual', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(881, 256, 'o', 'Opuesto', 1, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(882, 257, 'i', 'Igual', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(883, 257, 'o', 'Opuesto', 1, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(884, 258, 'i', 'Igual', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(885, 258, 'o', 'Opuesto', 1, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(886, 259, 'i', 'Igual', 1, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(887, 259, 'o', 'Opuesto', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(888, 260, 'i', 'Igual', 1, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(889, 260, 'o', 'Opuesto', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(890, 261, 'i', 'Igual', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(891, 261, 'o', 'Opuesto', 1, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(892, 262, 'i', 'Igual', 1, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(893, 262, 'o', 'Opuesto', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(894, 263, 'i', 'Igual', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(895, 263, 'o', 'Opuesto', 1, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(896, 264, 'i', 'Igual', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(897, 264, 'o', 'Opuesto', 1, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(898, 265, 'i', 'Igual', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(899, 265, 'o', 'Opuesto', 1, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(900, 266, 'i', 'Igual', 1, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(901, 266, 'o', 'Opuesto', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(902, 267, 'i', 'Igual', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(903, 267, 'o', 'Opuesto', 1, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(904, 268, 'i', 'Igual', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(905, 268, 'o', 'Opuesto', 1, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(906, 269, 'i', 'Igual', 1, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(907, 269, 'o', 'Opuesto', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(908, 270, 'i', 'Igual', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(909, 270, 'o', 'Opuesto', 1, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(910, 271, 'i', 'Igual', 1, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(911, 271, 'o', 'Opuesto', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(912, 272, 'i', 'Igual', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(913, 272, 'o', 'Opuesto', 1, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(914, 273, 'i', 'Igual', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(915, 273, 'o', 'Opuesto', 1, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(916, 274, 'i', 'Igual', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(917, 274, 'o', 'Opuesto', 1, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(918, 275, 'i', 'Igual', 1, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(919, 275, 'o', 'Opuesto', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(920, 276, 'i', 'Igual', 1, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(921, 276, 'o', 'Opuesto', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(922, 277, 'i', 'Igual', 1, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(923, 277, 'o', 'Opuesto', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(924, 278, 'i', 'Igual', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(925, 278, 'o', 'Opuesto', 1, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(926, 279, 'i', 'Igual', 1, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(927, 279, 'o', 'Opuesto', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(928, 280, 'i', 'Igual', 1, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(929, 280, 'o', 'Opuesto', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(930, 281, 'i', 'Igual', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(931, 281, 'o', 'Opuesto', 1, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(932, 282, 'i', 'Igual', 1, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(933, 282, 'o', 'Opuesto', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(934, 283, 'a', 'Altura', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(935, 283, 'b', 'Circunferencia', 1, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(936, 283, 'c', 'Latitud', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(937, 283, 'd', 'Longitud', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(938, 283, 'e', 'Radio', 1, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(939, 284, 'a', 'Huesos', 1, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(940, 284, 'b', 'Huevos', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(941, 284, 'c', 'Pico', 1, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(942, 284, 'd', 'Nido', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(943, 284, 'e', 'Canto', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(944, 285, 'a', 'Oyente', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(945, 285, 'b', 'Piano', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(946, 285, 'c', 'Ritmo', 1, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(947, 285, 'd', 'Sonido', 1, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(948, 285, 'e', 'Violín', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(949, 286, 'a', 'Alimentos', 1, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(950, 286, 'b', 'Música', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(951, 286, 'c', 'Personas', 1, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(952, 286, 'd', 'Discursos', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(953, 286, 'e', 'Anfitrión', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(954, 287, 'a', 'Arnés', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(955, 287, 'b', 'Casco', 1, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(956, 287, 'c', 'Herradura', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(957, 287, 'd', 'Establo', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(958, 287, 'e', 'Cola', 1, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(959, 288, 'a', 'Cartas', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(960, 288, 'b', 'Multas', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(961, 288, 'c', 'Jugadores', 1, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(962, 288, 'd', 'Castigos', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(963, 288, 'e', 'Reglas', 1, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(964, 289, 'a', 'Calor', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(965, 289, 'b', 'Tamaño', 1, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(966, 289, 'c', 'Sabor', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(967, 289, 'd', 'Valor', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(968, 289, 'e', 'Peso', 1, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(969, 290, 'a', 'Acuerdos', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(970, 290, 'b', 'Personas', 1, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(971, 290, 'c', 'Preguntas', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(972, 290, 'd', 'Ingenio', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(973, 290, 'e', 'Palabras', 1, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(974, 291, 'a', 'Acreedor', 1, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(975, 291, 'b', 'Deudor', 1, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(976, 291, 'c', 'Interés', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(977, 291, 'd', 'Hipoteca', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(978, 291, 'e', 'Pago', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(979, 292, 'a', 'País', 1, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(980, 292, 'b', 'Ocupación', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(981, 292, 'c', 'Derechos', 1, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(982, 292, 'd', 'Propiedad', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(983, 292, 'e', 'Voto', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(984, 293, 'a', 'Animales', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(985, 293, 'b', 'Orden', 1, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(986, 293, 'c', 'Colecciones', 1, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(987, 293, 'd', 'Minerales', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(988, 293, 'e', 'Visitantes', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(989, 294, 'a', 'Obligación', 1, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(990, 294, 'b', 'Acuerdo', 1, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(991, 294, 'c', 'Amistad', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(992, 294, 'd', 'Respeto', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(993, 294, 'e', 'Satisfacción', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(994, 295, 'a', 'Animales', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(995, 295, 'b', 'Flores', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(996, 295, 'c', 'Sombras', 1, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(997, 295, 'd', 'Maleza', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(998, 295, 'e', 'Árboles', 1, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(999, 296, 'a', 'Dificultad', 1, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1000, 296, 'b', 'Desaliento', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1001, 296, 'c', 'Fracaso', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1002, 296, 'd', 'Impedimento', 1, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1003, 296, 'e', 'Estímulo', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1004, 297, 'a', 'Aversión', 1, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1005, 297, 'b', 'Desagrado', 1, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1006, 297, 'c', 'Temor', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1007, 297, 'd', 'Ira', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1008, 297, 'e', 'Timidez', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1009, 298, 'a', 'Anuncios', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1010, 298, 'b', 'Papel', 1, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1011, 298, 'c', 'Fotografías', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1012, 298, 'd', 'Grabados', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1013, 298, 'e', 'Impresión', 1, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1014, 299, 'a', 'Argumentos', 1, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1015, 299, 'b', 'Desacuerdos', 1, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1016, 299, 'c', 'Aversión', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1017, 299, 'd', 'Gritos', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1018, 299, 'e', 'Derrota', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1019, 300, 'a', 'maquinaria', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1020, 300, 'b', 'cañones', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1021, 300, 'c', 'quilla', 1, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1022, 300, 'd', 'timón', 1, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1023, 300, 'e', 'velas', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1024, 301, 'a', '10', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1025, 301, 'b', '20', 1, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1026, 301, 'c', '40', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1027, 301, 'd', '50', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1028, 302, 'a', '9', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1029, 302, 'b', '11', 1, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1030, 302, 'c', '12', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1031, 302, 'd', '15', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1032, 303, 'a', '25', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1033, 303, 'b', '30', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1034, 303, 'c', '50', 1, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1035, 303, 'd', '60', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1036, 304, 'a', '50', 1, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1037, 304, 'b', '60', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1038, 304, 'c', '75', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1039, 304, 'd', '100', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1040, 305, 'a', '6', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1041, 305, 'b', '8', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1042, 305, 'c', '10', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1043, 305, 'd', '12', 1, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1044, 306, 'a', '15', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1045, 306, 'b', '18', 1, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1046, 306, 'c', '20', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1047, 306, 'd', '25', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1048, 307, 'a', '400', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1049, 307, 'b', '800', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1050, 307, 'c', '1,000', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1051, 307, 'd', '500', 1, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1052, 308, 'a', '2', 1, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1053, 308, 'b', '3', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1054, 308, 'c', '4', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1055, 308, 'd', '6', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1056, 309, 'a', '14', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1057, 309, 'b', '28', 1, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1058, 309, 'c', '21', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1059, 309, 'd', '35', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1060, 310, 'a', '270', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1061, 310, 'b', '300', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1062, 310, 'c', '330', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1063, 310, 'd', '360', 1, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1064, 311, 'a', '2', 1, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1065, 311, 'b', '5', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1066, 311, 'c', '10', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1067, 311, 'd', '20', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1068, 312, 'a', '75%', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1069, 312, 'b', '50%', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1070, 312, 'c', '12.5%', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1071, 312, 'd', '25%', 1, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1072, 313, 'a', 'Sí', 1, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1073, 313, 'b', 'No', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1074, 314, 'a', 'Sí', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1075, 314, 'b', 'No', 1, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1076, 315, 'a', 'Sí', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1077, 315, 'b', 'No', 1, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1078, 316, 'a', 'Sí', 1, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1079, 316, 'b', 'No', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1080, 317, 'a', 'Sí', 1, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1081, 317, 'b', 'No', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1082, 318, 'a', 'Sí', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1083, 318, 'b', 'No', 1, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1084, 319, 'a', 'Sí', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1085, 319, 'b', 'No', 1, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1086, 320, 'a', 'Sí', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1087, 320, 'b', 'No', 1, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1088, 321, 'a', 'Sí', 1, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1089, 321, 'b', 'No', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1090, 322, 'a', 'Sí', 1, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1091, 322, 'b', 'No', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1092, 323, 'a', 'Sí', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1093, 323, 'b', 'No', 1, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1094, 324, 'a', 'Sí', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1095, 324, 'b', 'No', 1, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1096, 325, 'a', 'Sí', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1097, 325, 'b', 'No', 1, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1098, 326, 'a', 'Sí', 1, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1099, 326, 'b', 'No', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1100, 327, 'a', 'Sí', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1101, 327, 'b', 'No', 1, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1102, 328, 'a', 'Sí', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1103, 328, 'b', 'No', 1, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1104, 329, 'a', 'Sí', 1, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1105, 329, 'b', 'No', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1106, 330, 'a', 'Sí', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1107, 330, 'b', 'No', 1, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1108, 331, 'a', 'Sí', 1, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1109, 331, 'b', 'No', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1110, 332, 'a', 'Sí', 1, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1111, 332, 'b', 'No', 0, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1112, 333, 'a', 'Comer', 1, '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(1113, 333, 'b', 'Hambre', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1114, 333, 'c', 'Agua', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1115, 333, 'd', 'Cocinar', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1116, 334, 'a', 'Año', 1, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1117, 334, 'b', 'Hora', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1118, 334, 'c', 'Minuto', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1119, 334, 'd', 'Siglo', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1120, 335, 'a', 'Olor', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1121, 335, 'b', 'Hoja', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1122, 335, 'c', 'Planta', 1, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1123, 335, 'd', 'Espina', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1124, 336, 'a', 'Negro', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1125, 336, 'b', 'Esclavitud', 1, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1126, 336, 'c', 'Libre', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1127, 336, 'd', 'Sufrir', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1128, 337, 'a', 'Cantar', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1129, 337, 'b', 'Estuvo', 1, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1130, 337, 'c', 'Hablando', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1131, 337, 'd', 'Cantó', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1132, 338, 'a', 'Semana', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1133, 338, 'b', 'Jueves', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1134, 338, 'c', 'Día', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1135, 338, 'd', 'Sábado', 1, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1136, 339, 'a', 'Botella', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1137, 339, 'b', 'Peso', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1138, 339, 'c', 'Ligero', 1, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1139, 339, 'd', 'Flotar', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1140, 340, 'a', 'Tristeza', 1, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1141, 340, 'b', 'Suerte', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1142, 340, 'c', 'Fracasar', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1143, 340, 'd', 'Trabajo', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1144, 341, 'a', 'Lobo', 1, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1145, 341, 'b', 'Ladrido', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1146, 341, 'c', 'Mordida', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1147, 341, 'd', 'Agarrar', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1148, 342, 'a', '7', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1149, 342, 'b', '45', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1150, 342, 'c', '35', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1151, 342, 'd', '25', 1, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1152, 343, 'a', 'Muerte', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1153, 343, 'b', 'Alegre', 1, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1154, 343, 'c', 'Mortaja', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1155, 343, 'd', 'Doctor', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1156, 344, 'a', 'Comer', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1157, 344, 'b', 'Pájaro', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1158, 344, 'c', 'Vida', 1, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1159, 344, 'd', 'Malo', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1160, 345, 'a', '18', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1161, 345, 'b', '27', 1, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1162, 345, 'c', '36', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1163, 345, 'd', '45', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1164, 346, 'a', 'Beber', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1165, 346, 'b', 'Claro', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1166, 346, 'c', 'Sed', 1, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1167, 346, 'd', 'Puro', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1168, 347, 'a', 'Estos', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1169, 347, 'b', 'Aquel', 1, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1170, 347, 'c', 'Ese', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1171, 347, 'd', 'Entonces', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1172, 348, 'a', 'Agua', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1173, 348, 'b', 'Pez', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1174, 348, 'c', 'Escama', 1, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1175, 348, 'd', 'Nadar', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1176, 349, 'a', 'Patria', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1177, 349, 'b', 'Honrado', 1, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1178, 349, 'c', 'Canción', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1179, 349, 'd', 'Estudio', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1180, 350, 'a', 'Tercero', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1181, 350, 'b', 'Último', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1182, 350, 'c', 'Cuarto', 1, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1183, 350, 'd', 'Posterior', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1184, 351, 'a', 'Marina', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1185, 351, 'b', 'Soldado', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1186, 351, 'c', 'General', 1, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1187, 351, 'd', 'Sargento', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1188, 352, 'a', 'Preonombre', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1189, 352, 'b', 'Adverbio', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1190, 352, 'c', 'Verbo', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1191, 352, 'd', 'Adjetivo', 1, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1192, 353, 'a', 'Verdadero', 1, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1193, 353, 'b', 'Falso', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1194, 354, 'a', 'Verdadero', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1195, 354, 'b', 'Falso', 1, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1196, 355, 'a', 'Verdadero', 1, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1197, 355, 'b', 'Falso', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1198, 356, 'a', 'Verdadero', 1, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1199, 356, 'b', 'Falso', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1200, 357, 'a', 'Verdadero', 1, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1201, 357, 'b', 'Falso', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1202, 358, 'a', 'Verdadero', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1203, 358, 'b', 'Falso', 1, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1204, 359, 'a', 'Verdadero', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1205, 359, 'b', 'Falso', 1, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1206, 360, 'a', 'Verdadero', 1, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1207, 360, 'b', 'Falso', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1208, 361, 'a', 'Verdadero', 1, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1209, 361, 'b', 'Falso', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1210, 362, 'a', 'Verdadero', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1211, 362, 'b', 'Falso', 1, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1212, 363, 'a', 'Verdadero', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1213, 363, 'b', 'Falso', 1, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1214, 364, 'a', 'Verdadero', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1215, 364, 'b', 'Falso', 1, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1216, 365, 'a', 'Verdadero', 1, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1217, 365, 'b', 'Falso', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1218, 366, 'a', 'Verdadero', 1, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1219, 366, 'b', 'Falso', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1220, 367, 'a', 'Verdadero', 1, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1221, 367, 'b', 'Falso', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1222, 368, 'a', 'Verdadero', 1, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1223, 368, 'b', 'Falso', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1224, 369, 'a', 'Verdadero', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1225, 369, 'b', 'Falso', 1, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1226, 370, 'a', 'Saltar', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1227, 370, 'b', 'Correr', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1228, 370, 'c', 'Brincar', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1229, 370, 'd', 'Pararse', 1, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1230, 370, 'e', 'Caminar', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1231, 371, 'a', 'Monarquía', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1232, 371, 'b', 'Comunista', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1233, 371, 'c', 'Demócrata', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1234, 371, 'd', 'Anarquista', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1235, 371, 'e', 'Católico', 1, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1236, 372, 'a', 'Muerte', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1237, 372, 'b', 'Duelo', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1238, 372, 'c', 'Paseo', 1, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1239, 372, 'd', 'Pobreza', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1240, 372, 'e', 'Tristeza', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1241, 373, 'a', 'Carpintero', 1, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1242, 373, 'b', 'Doctor', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1243, 373, 'c', 'Abogado', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1244, 373, 'd', 'Ingeniero', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1245, 373, 'e', 'Profesor', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1246, 374, 'a', 'Cama', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1247, 374, 'b', 'Silla', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1248, 374, 'c', 'Plato', 1, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1249, 374, 'd', 'Sofá', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1250, 374, 'e', 'Mesa', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1251, 375, 'a', 'Francisco', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1252, 375, 'b', 'Santiago', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1253, 375, 'c', 'Juan', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1254, 375, 'd', 'Sara', 1, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1255, 375, 'e', 'Guillermo', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1256, 376, 'a', 'Duro', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1257, 376, 'b', 'Áspero', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1258, 376, 'c', 'Liso', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1259, 376, 'd', 'Suave', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1260, 376, 'e', 'Dulce', 1, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1261, 377, 'a', 'Digestión', 1, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1262, 377, 'b', 'Oído', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1263, 377, 'c', 'Vista', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1264, 377, 'd', 'Olfato', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1265, 377, 'e', 'Tacto', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1266, 378, 'a', 'Automóvil', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1267, 378, 'b', 'Bicicleta', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1268, 378, 'c', 'Guayín', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1269, 378, 'd', 'Telégrafo', 1, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1270, 378, 'e', 'Tren', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1271, 379, 'a', 'Abajo', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1272, 379, 'b', 'Acá', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1273, 379, 'c', 'Reciente', 1, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1274, 379, 'd', 'Arriba', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1275, 379, 'e', 'Allá', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1276, 380, 'a', 'Hidalgo', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1277, 380, 'b', 'Morelos', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1278, 380, 'c', 'Bravo', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1279, 380, 'd', 'Matamoros', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1280, 380, 'e', 'Bolívar', 1, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1281, 381, 'a', 'Danés', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1282, 381, 'b', 'Galgo', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1283, 381, 'c', 'Buldog', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1284, 381, 'd', 'Pequinés', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1285, 381, 'e', 'Longhorn', 1, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1286, 382, 'a', 'Tela', 1, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1287, 382, 'b', 'Algodón', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1288, 382, 'c', 'Lino', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1289, 382, 'd', 'Seda', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1290, 382, 'e', 'Lana', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1291, 383, 'a', 'Ira', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1292, 383, 'b', 'Odio', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1293, 383, 'c', 'Alegría', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1294, 383, 'd', 'Piedad', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1295, 383, 'e', 'Razonamiento', 1, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1296, 384, 'a', 'Edison', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1297, 384, 'b', 'Franklin', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1298, 384, 'c', 'Marconi', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1299, 384, 'd', 'Fulton', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1300, 384, 'e', 'Shakespeare', 1, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1301, 385, 'a', 'mariposa', 1, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1302, 385, 'b', 'halcón', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1303, 385, 'c', 'avestruz', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1304, 385, 'd', 'petirrojo', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1305, 385, 'e', 'golondrina', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1306, 386, 'a', 'dar', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1307, 386, 'b', 'prestar', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1308, 386, 'c', 'perder', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1309, 386, 'd', 'ahorrar', 1, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1310, 386, 'e', 'derrochar', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1311, 387, 'a', 'Australia', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1312, 387, 'b', 'Cuba', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1313, 387, 'c', 'Córcega', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1314, 387, 'd', 'Irlanda', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1315, 387, 'e', 'España', 1, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1316, 388, 'a', '2, 1', 1, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1317, 388, 'b', '4, 5', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1318, 388, 'c', '9, 8', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1319, 388, 'd', '0, -1', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1320, 389, 'a', '33, 38', 1, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1321, 389, 'b', '30, 32', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1322, 389, 'c', '35, 40', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1323, 389, 'd', '36, 42', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1324, 390, 'a', '60, 120', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1325, 390, 'b', '48, 96', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1326, 390, 'c', '64, 128', 1, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1327, 390, 'd', '100, 200', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1328, 391, 'a', '0, 0', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1329, 391, 'b', '3, 3', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1330, 391, 'c', '2, 2', 1, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1331, 391, 'd', '1, 1', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1332, 392, 'a', '12 1/2, 12 3/4', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1333, 392, 'b', '12 7/8, 13 1/8', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1334, 392, 'c', '13 1/2, 13 3/4', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1335, 392, 'd', '13, 13 1/4', 1, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1336, 393, 'a', '18, 19', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1337, 393, 'b', '20, 21', 1, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1338, 393, 'c', '22, 23', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1339, 393, 'd', '24, 25', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1340, 394, 'a', '1/4, 1/8', 1, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1341, 394, 'b', '1/3, 1/6', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1342, 394, 'c', '1/5, 1/10', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1343, 394, 'd', '2, 1', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1344, 395, 'a', '85.3, 94.3', 1, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1345, 395, 'b', '80.3, 90.3', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1346, 395, 'c', '95.3, 104.3', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1347, 395, 'd', '100.3, 110.3', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1348, 396, 'a', '8, 10', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1349, 396, 'b', '7, 9', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1350, 396, 'c', '6, 8', 1, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1351, 396, 'd', '5, 7', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1352, 397, 'a', '30, 34', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1353, 397, 'b', '33, 37', 1, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1354, 397, 'c', '35, 39', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1355, 397, 'd', '40, 44', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1356, 398, 'a', '30, 150', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1357, 398, 'b', '10, 50', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1358, 398, 'c', '20, 100', 0, '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(1359, 398, 'd', '25, 125', 1, '2025-12-03 11:27:24', '2025-12-03 11:27:24');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `terman_preguntas`
--

CREATE TABLE `terman_preguntas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `test_id` bigint(20) UNSIGNED NOT NULL,
  `serie` varchar(255) NOT NULL,
  `tipo` varchar(255) NOT NULL,
  `texto` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `terman_preguntas`
--

INSERT INTO `terman_preguntas` (`id`, `test_id`, `serie`, `tipo`, `texto`, `created_at`, `updated_at`) VALUES
(226, 10, 'I', 'multiple_choice', 'La gasolina se extrae de', '2025-12-03 11:27:22', '2025-12-03 11:27:22'),
(227, 10, 'I', 'multiple_choice', 'Una tonelada tiene:', '2025-12-03 11:27:22', '2025-12-03 11:27:22'),
(228, 10, 'I', 'multiple_choice', 'La mayoría de nuestras exportaciones salen por:', '2025-12-03 11:27:22', '2025-12-03 11:27:22'),
(229, 10, 'I', 'multiple_choice', 'El nervio óptico sirve para:', '2025-12-03 11:27:22', '2025-12-03 11:27:22'),
(230, 10, 'I', 'multiple_choice', 'El café es una especie de:', '2025-12-03 11:27:22', '2025-12-03 11:27:22'),
(231, 10, 'I', 'multiple_choice', 'El jamón es carne de:', '2025-12-03 11:27:22', '2025-12-03 11:27:22'),
(232, 10, 'I', 'multiple_choice', 'La laringe está en:', '2025-12-03 11:27:22', '2025-12-03 11:27:22'),
(233, 10, 'I', 'multiple_choice', 'La guillotina causa:', '2025-12-03 11:27:22', '2025-12-03 11:27:22'),
(234, 10, 'I', 'multiple_choice', 'La grúa se usa para:', '2025-12-03 11:27:22', '2025-12-03 11:27:22'),
(235, 10, 'I', 'multiple_choice', 'Una figura de seis lados se llama:', '2025-12-03 11:27:22', '2025-12-03 11:27:22'),
(236, 10, 'I', 'multiple_choice', 'El kilowatt mide:', '2025-12-03 11:27:22', '2025-12-03 11:27:22'),
(237, 10, 'I', 'multiple_choice', 'La pauta se usa en:', '2025-12-03 11:27:22', '2025-12-03 11:27:22'),
(238, 10, 'I', 'multiple_choice', 'Las esmeraldas son:', '2025-12-03 11:27:22', '2025-12-03 11:27:22'),
(239, 10, 'I', 'multiple_choice', 'El metro es aproximadamente igual a:', '2025-12-03 11:27:22', '2025-12-03 11:27:22'),
(240, 10, 'I', 'multiple_choice', 'Las esponjas se obtienen de:', '2025-12-03 11:27:22', '2025-12-03 11:27:22'),
(241, 10, 'I', 'multiple_choice', 'Fraude es un término usado en:', '2025-12-03 11:27:22', '2025-12-03 11:27:22'),
(242, 10, 'II', 'multiple_choice', 'Si la Tierra estuviera más cerca del Sol:', '2025-12-03 11:27:22', '2025-12-03 11:27:22'),
(243, 10, 'II', 'multiple_choice', 'Los rayos de una rueda están frecuentemente hechos de nogal porque:', '2025-12-03 11:27:22', '2025-12-03 11:27:22'),
(244, 10, 'II', 'multiple_choice', 'Un tren se detiene con más dificultad que un automóvil porque:', '2025-12-03 11:27:22', '2025-12-03 11:27:22'),
(245, 10, 'II', 'multiple_choice', 'El dicho “A golpecitos se derriba un roble” quiere decir:', '2025-12-03 11:27:22', '2025-12-03 11:27:22'),
(246, 10, 'II', 'multiple_choice', 'El dicho “Una olla vigilada nunca hierve” quiere decir:', '2025-12-03 11:27:22', '2025-12-03 11:27:22'),
(247, 10, 'II', 'multiple_choice', 'El dicho “Siembra pasto mientras haya sol” quiere decir:', '2025-12-03 11:27:22', '2025-12-03 11:27:22'),
(248, 10, 'II', 'multiple_choice', 'El dicho “Zapatero a tus zapatos” quiere decir:', '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(249, 10, 'II', 'multiple_choice', 'El dicho “La cuña para que apriete tiene que ser del mismo palo” quiere decir:', '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(250, 10, 'II', 'multiple_choice', 'Un acorazado de acero flota porque:', '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(251, 10, 'II', 'multiple_choice', 'Las plumas de las alas ayudan al pájaro a volar porque:', '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(252, 10, 'II', 'multiple_choice', 'El dicho “Una golondrina no hace verano” quiere decir:', '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(253, 10, 'III', 'same_opposite', 'salado – dulce', '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(254, 10, 'III', 'same_opposite', 'alegrarse – regocijarse', '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(255, 10, 'III', 'same_opposite', 'mayor – menor', '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(256, 10, 'III', 'same_opposite', 'sentarse – pararse', '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(257, 10, 'III', 'same_opposite', 'desperdiciar – aprovechar', '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(258, 10, 'III', 'same_opposite', 'conceder – negar', '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(259, 10, 'III', 'same_opposite', 'tónico – estimulante', '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(260, 10, 'III', 'same_opposite', 'rebajar – denigrar', '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(261, 10, 'III', 'same_opposite', 'prohibir – permitir', '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(262, 10, 'III', 'same_opposite', 'osado – audaz', '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(263, 10, 'III', 'same_opposite', 'arrebatado – prudente', '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(264, 10, 'III', 'same_opposite', 'obtuso – agudo', '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(265, 10, 'III', 'same_opposite', 'inepto – experto', '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(266, 10, 'III', 'same_opposite', 'esquivar – huir', '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(267, 10, 'III', 'same_opposite', 'rebelarse – someterse', '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(268, 10, 'III', 'same_opposite', 'monotonía – variedad', '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(269, 10, 'III', 'same_opposite', 'confrontar – consolar', '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(270, 10, 'III', 'same_opposite', 'expeler – retener', '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(271, 10, 'III', 'same_opposite', 'dócil – sumiso', '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(272, 10, 'III', 'same_opposite', 'transitorio – permanente', '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(273, 10, 'III', 'same_opposite', 'seguridad – riesgo', '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(274, 10, 'III', 'same_opposite', 'aprobar – objetar', '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(275, 10, 'III', 'same_opposite', 'expeler – arrojar', '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(276, 10, 'III', 'same_opposite', 'engaño – impostura', '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(277, 10, 'III', 'same_opposite', 'mitigar – apaciguar', '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(278, 10, 'III', 'same_opposite', 'incitar – aplacar', '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(279, 10, 'III', 'same_opposite', 'reverencia – veneración', '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(280, 10, 'III', 'same_opposite', 'sobriedad – frugalidad', '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(281, 10, 'III', 'same_opposite', 'aumentar – menguar', '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(282, 10, 'III', 'same_opposite', 'isitar – instigar', '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(283, 10, 'IV', 'multiple_two_correct', 'Un CÍRCULO tiene siempre:', '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(284, 10, 'IV', 'multiple_two_correct', 'Un PÁJARO tiene siempre:', '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(285, 10, 'IV', 'multiple_two_correct', 'La MÚSICA tiene siempre:', '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(286, 10, 'IV', 'multiple_two_correct', 'Un BANQUETE tiene siempre:', '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(287, 10, 'IV', 'multiple_two_correct', 'Un CABALLO tiene siempre:', '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(288, 10, 'IV', 'multiple_two_correct', 'Un JUEGO tiene siempre:', '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(289, 10, 'IV', 'multiple_two_correct', 'Un OBJETO tiene siempre:', '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(290, 10, 'IV', 'multiple_two_correct', 'Una CONVERSACIÓN tiene siempre:', '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(291, 10, 'IV', 'multiple_two_correct', 'Una DEUDA tiene siempre:', '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(292, 10, 'IV', 'multiple_two_correct', 'Un CIUDADANO tiene siempre:', '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(293, 10, 'IV', 'multiple_two_correct', 'Un MUSEO tiene siempre:', '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(294, 10, 'IV', 'multiple_two_correct', 'Un COMPROMISO implica siempre:', '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(295, 10, 'IV', 'multiple_two_correct', 'Un BOSQUE tiene siempre:', '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(296, 10, 'IV', 'multiple_two_correct', 'Los OBSTÁCULOS tienen siempre:', '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(297, 10, 'IV', 'multiple_two_correct', 'El ABORRECIMIENTO tiene siempre:', '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(298, 10, 'IV', 'multiple_two_correct', 'Una REVISTA tiene siempre:', '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(299, 10, 'IV', 'multiple_two_correct', 'La CONTROVERSIA implica siempre:', '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(300, 10, 'IV', 'multiple_two_correct', 'Un BARCO tiene siempre:', '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(301, 10, 'V', 'operation', 'A 2 por 5 pesos ¿Cuántos lápices pueden comprarse con 50 pesos?', '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(302, 10, 'V', 'operation', '¿Cuántas horas tardaría un automóvil en recorrer 660 kilómetros a la velocidad de 60 kilómetros por hora?', '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(303, 10, 'V', 'operation', 'Si un hombre gana $200.00 diarios y gasta $140.00 ¿Cuántos días tardará en ahorrar $3,000.00?', '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(304, 10, 'V', 'operation', 'Si dos pasteles cuestan $600 ¿Cuántos pesos cuesta la sexta parte de un pastel?', '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(305, 10, 'V', 'operation', '¿Cuántas veces más es 2 x 3 x 4 x 6, que 3 x 4?', '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(306, 10, 'V', 'operation', '¿Cuánto es el 15% de $120.00?', '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(307, 10, 'V', 'operation', 'El cuatro por ciento de $1,000.00 es igual al ocho por ciento ¿de qué cantidad?', '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(308, 10, 'V', 'operation', 'La capacidad de un refrigerador rectangular es de 48 metros cúbicos. Si tiene seis metros de largo por cuatro de ancho ¿cuál es su altura?', '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(309, 10, 'V', 'operation', 'Si 7 hombres hacen un pozo de 40 metros en 2 días ¿cuántos hombres se necesitan para hacerlo en medio día?', '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(310, 10, 'V', 'operation', 'A tiene $180.00; B tiene 2/3 de lo que tiene A y C 1/2 de lo que tiene B, ¿cuánto tienen todos juntos?', '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(311, 10, 'V', 'operation', 'Si un hombre corre 100 metros en 10 segundos ¿cuántos metros correrá como promedio 1/5 de segundo?', '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(312, 10, 'V', 'operation', 'Un hombre gasta 1/4 de su sueldo en casa y alimentos y 4/8 en otros gastos ¿qué tanto por ciento de su sueldo ahorra?', '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(313, 10, 'VI', 'true_false', 'La higiene es esencial para la salud.', '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(314, 10, 'VI', 'true_false', 'Los taquígrafos usan el microscopio.', '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(315, 10, 'VI', 'true_false', 'Los tiranos son justos con sus inferiores.', '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(316, 10, 'VI', 'true_false', 'Las personas desamparadas están sujetas con frecuencia a la caridad.', '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(317, 10, 'VI', 'true_false', 'Las personas venerables son por lo común respetadas.', '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(318, 10, 'VI', 'true_false', 'Es el escorbuto un medicamento.', '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(319, 10, 'VI', 'true_false', 'Es la amonestación una clase de instrumento musical.', '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(320, 10, 'VI', 'true_false', 'Son los colores opacos preferidos para las banderas nacionales.', '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(321, 10, 'VI', 'true_false', 'Las cosas misteriosas son a veces pavorosas.', '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(322, 10, 'VI', 'true_false', 'Personas conscientes cometen alguna vez errores.', '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(323, 10, 'VI', 'true_false', 'Son carnívoros los carneros.', '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(324, 10, 'VI', 'true_false', 'Se dan asignaturas a los caballos.', '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(325, 10, 'VI', 'true_false', 'Las cartas anónimas llevan alguna vez firma de quien las escribe.', '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(326, 10, 'VI', 'true_false', 'Son discontinuos los sonidos intermitentes.', '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(327, 10, 'VI', 'true_false', 'Las enfermedades estimulan el buen juicio.', '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(328, 10, 'VI', 'true_false', 'Son siempre perversos los hechos premeditados.', '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(329, 10, 'VI', 'true_false', 'El contacto social tiende a reducir la timidez.', '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(330, 10, 'VI', 'true_false', 'Son enfermas las personas que tienen mal carácter.', '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(331, 10, 'VI', 'true_false', 'Se caracteriza generalmente el rencor por la persistencia.', '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(332, 10, 'VI', 'true_false', 'Meticuloso quiere decir lo mismo que cuidadoso.', '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(333, 10, 'VII', 'analogy', 'ABRIGO es a USAR como PAN es a:', '2025-12-03 11:27:23', '2025-12-03 11:27:23'),
(334, 10, 'VII', 'analogy', 'SEMANA es a MES como MES es a:', '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(335, 10, 'VII', 'analogy', 'LEÓN es a ANIMAL como ROSA es a:', '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(336, 10, 'VII', 'analogy', 'LIBERTAD es a INDEPENDENCIA como CAUTIVERIO es a:', '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(337, 10, 'VII', 'analogy', 'DECIR es a DIJO como ESTAR es a:', '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(338, 10, 'VII', 'analogy', 'LUNES es a MARTES como VIERNES es a:', '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(339, 10, 'VII', 'analogy', 'PLOMO es a PESADO como CORCHO es a:', '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(340, 10, 'VII', 'analogy', 'ÉXITO es a ALEGRÍA como FRACASO es a:', '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(341, 10, 'VII', 'analogy', 'GATO es a TIGRE como PERRO es a:', '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(342, 10, 'VII', 'analogy', '4 es a 16 como 5 es a:', '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(343, 10, 'VII', 'analogy', 'LLORAR es a REÍR como TRISTE es a:', '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(344, 10, 'VII', 'analogy', 'VENENO es a MUERTE como ALIMENTO es a:', '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(345, 10, 'VII', 'analogy', '1 es a 3 como 9 es a:', '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(346, 10, 'VII', 'analogy', 'ALIMENTO es a HAMBRE como AGUA es a:', '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(347, 10, 'VII', 'analogy', 'AQUÍ es a ALLÍ como ESTE es a:', '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(348, 10, 'VII', 'analogy', 'TIGRE es a PELO como TRUCHA es a:', '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(349, 10, 'VII', 'analogy', 'PERVERTIDO es a DEPRAVADO como INCORRUPTO es a:', '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(350, 10, 'VII', 'analogy', 'B es a D como SEGUNDO es a:', '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(351, 10, 'VII', 'analogy', 'ESTADO es a GOBERNADOR como EJÉRCITO es a:', '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(352, 10, 'VII', 'analogy', 'SUJETO es a predicado como NOMBRE es a:', '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(353, 10, 'VIII', 'true_false', 'con crecen los niños edad la', '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(354, 10, 'VIII', 'true_false', 'buena mar beber el para agua de es', '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(355, 10, 'VIII', 'true_false', 'lo es paz la guerra opuesto la a', '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(356, 10, 'VIII', 'true_false', 'caballos automóvil un que caminan los despacio más', '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(357, 10, 'VIII', 'true_false', 'consejo a veces es buen seguir un difícil', '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(358, 10, 'VIII', 'true_false', 'cuatrocientas todos páginas contienen libros los', '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(359, 10, 'VIII', 'true_false', 'crecen las que fresas el más roble', '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(360, 10, 'VIII', 'true_false', 'verdadera comparada no puede amistad ser la', '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(361, 10, 'VIII', 'true_false', 'envidia la perjudiciales gula son y la', '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(362, 10, 'VIII', 'true_false', 'nunca acciones premiadas las deben buenas ser', '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(363, 10, 'VIII', 'true_false', 'exteriores engañan nunca apariencias las nos', '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(364, 10, 'VIII', 'true_false', 'nunca es hombre las que acciones demuestran un lo', '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(365, 10, 'VIII', 'true_false', 'ciertas siempre la muerte de causan clases enfermedades', '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(366, 10, 'VIII', 'true_false', 'odio indeseables aversión sentimientos el son y la', '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(367, 10, 'VIII', 'true_false', 'frecuentemente por juzgar podemos acciones hombres nosotros sus a los', '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(368, 10, 'VIII', 'true_false', 'una es sábana sarapes tan nunca los calientes como', '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(369, 10, 'VIII', 'true_false', 'nunca que descuidados los tropiezan son', '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(370, 10, 'IX', 'odd_one_out', 'saltar, correr, brincar, pararse, caminar', '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(371, 10, 'IX', 'odd_one_out', 'monarquía, comunista, demócrata, anarquista, católico', '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(372, 10, 'IX', 'odd_one_out', 'muerte, duelo, paseo, pobreza, tristeza', '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(373, 10, 'IX', 'odd_one_out', 'carpintero, doctor, abogado, ingeniero, profesor', '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(374, 10, 'IX', 'odd_one_out', 'cama, silla, plato, sofá, mesa', '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(375, 10, 'IX', 'odd_one_out', 'Francisco, Santiago, Juan, Sara, Guillermo', '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(376, 10, 'IX', 'odd_one_out', 'duro, áspero, liso, suave, dulce', '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(377, 10, 'IX', 'odd_one_out', 'digestión, oído, vista, olfato, tacto', '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(378, 10, 'IX', 'odd_one_out', 'automóvil, bicicleta, guayín, telégrafo, tren', '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(379, 10, 'IX', 'odd_one_out', 'abajo, acá, reciente, arriba, allá', '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(380, 10, 'IX', 'odd_one_out', 'Hidalgo, Morelos, Bravo, Matamoros, Bolívar', '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(381, 10, 'IX', 'odd_one_out', 'danés, galgo, buldog, pequinés, longhorn', '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(382, 10, 'IX', 'odd_one_out', 'tela, algodón, lino, seda, lana', '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(383, 10, 'IX', 'odd_one_out', 'ira, odio, alegría, piedad, razonamiento', '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(384, 10, 'IX', 'odd_one_out', 'Edison, Franklin, Marconi, Fulton, Shakespeare', '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(385, 10, 'IX', 'odd_one_out', 'mariposa, halcón, avestruz, petirrojo, golondrina', '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(386, 10, 'IX', 'odd_one_out', 'dar, prestar, perder, ahorrar, derrochar', '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(387, 10, 'IX', 'odd_one_out', 'Australia, Cuba, Córcega, Irlanda, España', '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(388, 10, 'X', 'sequence', '8, 7, 6, 5, 4, 3, ...', '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(389, 10, 'X', 'sequence', '3, 8, 13, 18, 23, 28, ...', '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(390, 10, 'X', 'sequence', '1, 2, 4, 8, 16, 32, ...', '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(391, 10, 'X', 'sequence', '8, 8, 6, 6, 4, 4, ...', '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(392, 10, 'X', 'sequence', '11 3/4, 12, 12 1/4, 12 1/2, 12 3/4, ...', '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(393, 10, 'X', 'sequence', '8, 9, 12, 13, 16, 17, ...', '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(394, 10, 'X', 'sequence', '16, 8, 4, 2, 1, 1/2, ...', '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(395, 10, 'X', 'sequence', '31.3, 40.3, 49.3, 58.3, 67.3, 76.3, ...', '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(396, 10, 'X', 'sequence', '3, 5, 4, 6, 5, 7, ...', '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(397, 10, 'X', 'sequence', '7, 11, 15, 16, 20, 24, 25, 29, ...', '2025-12-03 11:27:24', '2025-12-03 11:27:24'),
(398, 10, 'X', 'sequence', '1/25, 1/5, 1, 5, ...', '2025-12-03 11:27:24', '2025-12-03 11:27:24');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `terman_respuestas`
--

CREATE TABLE `terman_respuestas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `test_id` bigint(20) UNSIGNED NOT NULL,
  `alumno_id` bigint(20) UNSIGNED NOT NULL,
  `pregunta_id` bigint(20) UNSIGNED NOT NULL,
  `respuesta` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `terman_respuestas`
--

INSERT INTO `terman_respuestas` (`id`, `test_id`, `alumno_id`, `pregunta_id`, `respuesta`, `created_at`, `updated_at`) VALUES
(1990, 35, 197, 226, 'a', '2026-02-10 06:04:05', '2026-02-10 06:04:05'),
(1991, 35, 197, 227, 'b', '2026-02-10 06:04:06', '2026-02-10 06:04:06'),
(1992, 35, 197, 228, 'c', '2026-02-10 06:04:07', '2026-02-10 06:04:07'),
(1993, 35, 197, 229, 'a', '2026-02-10 06:04:08', '2026-02-10 06:04:08'),
(1994, 35, 197, 230, 'b', '2026-02-10 06:04:08', '2026-02-10 06:04:08'),
(1995, 35, 197, 231, 'c', '2026-02-10 06:04:09', '2026-02-10 06:04:09'),
(1996, 35, 197, 232, 'a', '2026-02-10 06:04:09', '2026-02-10 06:04:09'),
(1997, 35, 197, 233, 'b', '2026-02-10 06:04:10', '2026-02-10 06:04:10'),
(1998, 35, 197, 234, 'c', '2026-02-10 06:04:10', '2026-02-10 06:04:10'),
(1999, 35, 197, 235, 'b', '2026-02-10 06:04:11', '2026-02-10 06:04:11'),
(2000, 35, 197, 236, 'a', '2026-02-10 06:04:11', '2026-02-10 06:04:11'),
(2001, 35, 197, 237, 'b', '2026-02-10 06:04:12', '2026-02-10 06:04:12'),
(2002, 35, 197, 238, 'c', '2026-02-10 06:04:13', '2026-02-10 06:04:13'),
(2003, 35, 197, 239, 'b', '2026-02-10 06:04:13', '2026-02-10 06:04:13'),
(2004, 35, 197, 240, 'a', '2026-02-10 06:04:14', '2026-02-10 06:04:14'),
(2005, 35, 197, 241, 'b', '2026-02-10 06:04:15', '2026-02-10 06:04:15'),
(2006, 35, 197, 242, 'c', '2026-02-10 06:04:16', '2026-02-10 06:04:16'),
(2007, 35, 197, 243, 'b', '2026-02-10 06:04:16', '2026-02-10 06:04:16'),
(2008, 35, 197, 244, 'a', '2026-02-10 06:04:17', '2026-02-10 06:04:17'),
(2009, 35, 197, 245, 'b', '2026-02-10 06:04:17', '2026-02-10 06:04:17'),
(2010, 35, 197, 246, 'c', '2026-02-10 06:04:18', '2026-02-10 06:04:18'),
(2011, 35, 197, 247, 'b', '2026-02-10 06:04:19', '2026-02-10 06:04:19'),
(2012, 35, 197, 248, 'a', '2026-02-10 06:04:35', '2026-02-10 06:04:35'),
(2013, 35, 197, 249, 'b', '2026-02-10 06:04:36', '2026-02-10 06:04:36'),
(2014, 35, 197, 250, 'c', '2026-02-10 06:04:36', '2026-02-10 06:04:36'),
(2015, 35, 197, 251, 'a', '2026-02-10 06:04:37', '2026-02-10 06:04:37'),
(2016, 35, 197, 252, 'b', '2026-02-10 06:04:37', '2026-02-10 06:04:37'),
(2017, 35, 197, 253, 'o', '2026-02-10 06:04:38', '2026-02-10 06:04:38'),
(2018, 35, 197, 254, 'i', '2026-02-10 06:04:39', '2026-02-10 06:04:39'),
(2019, 35, 197, 255, 'o', '2026-02-10 06:04:39', '2026-02-10 06:04:39'),
(2020, 35, 197, 256, 'i', '2026-02-10 06:04:40', '2026-02-10 06:04:40'),
(2021, 35, 197, 257, 'o', '2026-02-10 06:04:40', '2026-02-10 06:04:40'),
(2022, 35, 197, 258, 'i', '2026-02-10 06:04:41', '2026-02-10 06:04:41'),
(2023, 35, 197, 259, 'o', '2026-02-10 06:04:41', '2026-02-10 06:04:41'),
(2024, 35, 197, 260, 'i', '2026-02-10 06:04:41', '2026-02-10 06:04:41'),
(2025, 35, 197, 261, 'o', '2026-02-10 06:04:42', '2026-02-10 06:04:42'),
(2026, 35, 197, 262, 'i', '2026-02-10 06:04:42', '2026-02-10 06:04:42'),
(2027, 35, 197, 263, 'o', '2026-02-10 06:04:42', '2026-02-10 06:04:42'),
(2028, 35, 197, 264, 'i', '2026-02-10 06:04:43', '2026-02-10 06:04:43'),
(2029, 35, 197, 265, 'o', '2026-02-10 06:04:43', '2026-02-10 06:04:43'),
(2030, 35, 197, 266, 'i', '2026-02-10 06:04:44', '2026-02-10 06:04:44'),
(2031, 35, 197, 267, 'o', '2026-02-10 06:04:45', '2026-02-10 06:04:45'),
(2032, 35, 197, 268, 'i', '2026-02-10 06:04:45', '2026-02-10 06:04:45'),
(2033, 35, 197, 269, 'o', '2026-02-10 06:04:45', '2026-02-10 06:04:45'),
(2034, 35, 197, 270, 'i', '2026-02-10 06:04:46', '2026-02-10 06:04:46'),
(2035, 35, 197, 271, 'o', '2026-02-10 06:04:46', '2026-02-10 06:04:46'),
(2036, 35, 197, 272, 'i', '2026-02-10 06:04:47', '2026-02-10 06:04:47'),
(2037, 35, 197, 273, 'o', '2026-02-10 06:04:48', '2026-02-10 06:04:48'),
(2038, 35, 197, 274, 'i', '2026-02-10 06:04:48', '2026-02-10 06:04:48'),
(2039, 35, 197, 275, 'i', '2026-02-10 06:04:49', '2026-02-10 06:04:49'),
(2040, 35, 197, 276, 'i', '2026-02-10 06:04:49', '2026-02-10 06:04:49'),
(2041, 35, 197, 277, 'i', '2026-02-10 06:04:50', '2026-02-10 06:04:50'),
(2042, 35, 197, 278, 'o', '2026-02-10 06:04:50', '2026-02-10 06:04:50'),
(2043, 35, 197, 279, 'i', '2026-02-10 06:04:51', '2026-02-10 06:04:51'),
(2044, 35, 197, 280, 'o', '2026-02-10 06:04:51', '2026-02-10 06:04:51'),
(2045, 35, 197, 281, 'i', '2026-02-10 06:04:52', '2026-02-10 06:04:52'),
(2046, 35, 197, 282, 'o', '2026-02-10 06:04:52', '2026-02-10 06:04:52'),
(2047, 35, 197, 283, 'a,b', '2026-02-10 06:04:53', '2026-02-10 06:04:53'),
(2048, 35, 197, 284, 'c,d', '2026-02-10 06:04:54', '2026-02-10 06:04:54'),
(2049, 35, 197, 285, 'b,c', '2026-02-10 06:04:55', '2026-02-10 06:04:55'),
(2050, 35, 197, 286, 'b,d', '2026-02-10 06:04:57', '2026-02-10 06:04:57'),
(2051, 35, 197, 287, 'a,e', '2026-02-10 06:04:58', '2026-02-10 06:04:58'),
(2052, 35, 197, 288, 'c,e', '2026-02-10 06:05:05', '2026-02-10 06:05:05'),
(2053, 35, 197, 289, 'b,e', '2026-02-10 06:05:14', '2026-02-10 06:05:14'),
(2054, 35, 197, 290, 'b,e', '2026-02-10 06:05:18', '2026-02-10 06:05:18'),
(2055, 35, 197, 291, 'a,b', '2026-02-10 06:05:22', '2026-02-10 06:05:22'),
(2056, 35, 197, 292, 'b,c', '2026-02-10 06:05:26', '2026-02-10 06:05:26'),
(2057, 35, 197, 293, 'c,e', '2026-02-10 06:05:33', '2026-02-10 06:05:33'),
(2058, 35, 197, 294, 'a,b', '2026-02-10 06:05:40', '2026-02-10 06:05:40'),
(2059, 35, 197, 295, 'a,e', '2026-02-10 06:05:59', '2026-02-10 06:05:59'),
(2060, 35, 197, 296, 'a,c', '2026-02-10 06:06:09', '2026-02-10 06:06:09'),
(2061, 35, 197, 297, 'b,c', '2026-02-10 06:06:12', '2026-02-10 06:06:12'),
(2062, 35, 197, 298, 'b,c', '2026-02-10 06:06:13', '2026-02-10 06:06:13'),
(2063, 35, 197, 299, 'c,d', '2026-02-10 06:06:14', '2026-02-10 06:06:14'),
(2064, 35, 197, 300, 'b,c', '2026-02-10 06:06:15', '2026-02-10 06:06:15'),
(2065, 35, 197, 301, 'b', '2026-02-10 06:06:16', '2026-02-10 06:06:16'),
(2066, 35, 197, 302, 'c', '2026-02-10 06:06:16', '2026-02-10 06:06:16'),
(2067, 35, 197, 303, 'b', '2026-02-10 06:06:17', '2026-02-10 06:06:17'),
(2068, 35, 197, 304, 'a', '2026-02-10 06:06:18', '2026-02-10 06:06:18'),
(2069, 35, 197, 305, 'b', '2026-02-10 06:06:19', '2026-02-10 06:06:19'),
(2070, 35, 197, 306, 'c', '2026-02-10 06:06:19', '2026-02-10 06:06:19'),
(2071, 35, 197, 307, 'b', '2026-02-10 06:06:20', '2026-02-10 06:06:20'),
(2072, 35, 197, 308, 'a', '2026-02-10 06:06:21', '2026-02-10 06:06:21'),
(2073, 35, 197, 309, 'b', '2026-02-10 06:06:21', '2026-02-10 06:06:21'),
(2074, 35, 197, 310, 'c', '2026-02-10 06:06:22', '2026-02-10 06:06:22'),
(2075, 35, 197, 311, 'b', '2026-02-10 06:06:22', '2026-02-10 06:06:22'),
(2076, 35, 197, 312, 'a', '2026-02-10 06:06:23', '2026-02-10 06:06:23'),
(2077, 35, 197, 313, 'b', '2026-02-10 06:06:24', '2026-02-10 06:06:24'),
(2078, 35, 197, 314, 'a', '2026-02-10 06:06:24', '2026-02-10 06:06:24'),
(2079, 35, 197, 315, 'b', '2026-02-10 06:06:25', '2026-02-10 06:06:25'),
(2080, 35, 197, 316, 'a', '2026-02-10 06:06:25', '2026-02-10 06:06:25'),
(2081, 35, 197, 317, 'b', '2026-02-10 06:06:25', '2026-02-10 06:06:25'),
(2082, 35, 197, 318, 'a', '2026-02-10 06:06:26', '2026-02-10 06:06:26'),
(2083, 35, 197, 319, 'b', '2026-02-10 06:06:26', '2026-02-10 06:06:26'),
(2084, 35, 197, 320, 'a', '2026-02-10 06:06:27', '2026-02-10 06:06:27'),
(2085, 35, 197, 321, 'b', '2026-02-10 06:06:27', '2026-02-10 06:06:27'),
(2086, 35, 197, 322, 'a', '2026-02-10 06:06:27', '2026-02-10 06:06:27'),
(2087, 35, 197, 323, 'b', '2026-02-10 06:06:28', '2026-02-10 06:06:28'),
(2088, 35, 197, 324, 'a', '2026-02-10 06:06:28', '2026-02-10 06:06:28'),
(2089, 35, 197, 325, 'b', '2026-02-10 06:06:28', '2026-02-10 06:06:28'),
(2090, 35, 197, 326, 'a', '2026-02-10 06:06:29', '2026-02-10 06:06:29'),
(2091, 35, 197, 327, 'b', '2026-02-10 06:06:29', '2026-02-10 06:06:29'),
(2092, 35, 197, 328, 'a', '2026-02-10 06:06:30', '2026-02-10 06:06:30'),
(2093, 35, 197, 329, 'b', '2026-02-10 06:06:30', '2026-02-10 06:06:30'),
(2094, 35, 197, 330, 'a', '2026-02-10 06:06:31', '2026-02-10 06:06:31'),
(2095, 35, 197, 331, 'b', '2026-02-10 06:06:31', '2026-02-10 06:06:31'),
(2096, 35, 197, 332, 'a', '2026-02-10 06:06:31', '2026-02-10 06:06:31'),
(2097, 35, 197, 333, 'b', '2026-02-10 06:06:32', '2026-02-10 06:06:32'),
(2098, 35, 197, 334, 'c', '2026-02-10 06:06:32', '2026-02-10 06:06:32'),
(2099, 35, 197, 335, 'd', '2026-02-10 06:06:33', '2026-02-10 06:06:33'),
(2100, 35, 197, 336, 'c', '2026-02-10 06:06:33', '2026-02-10 06:06:33'),
(2101, 35, 197, 337, 'b', '2026-02-10 06:06:34', '2026-02-10 06:06:34'),
(2102, 35, 197, 338, 'c', '2026-02-10 06:06:34', '2026-02-10 06:06:34'),
(2103, 35, 197, 339, 'b', '2026-02-10 06:06:35', '2026-02-10 06:06:35'),
(2104, 35, 197, 340, 'a', '2026-02-10 06:06:35', '2026-02-10 06:06:35'),
(2105, 35, 197, 341, 'b', '2026-02-10 06:06:36', '2026-02-10 06:06:36'),
(2106, 35, 197, 342, 'c', '2026-02-10 06:06:36', '2026-02-10 06:06:36'),
(2107, 35, 197, 343, 'd', '2026-02-10 06:06:37', '2026-02-10 06:06:37'),
(2108, 35, 197, 344, 'c', '2026-02-10 06:06:37', '2026-02-10 06:06:37'),
(2109, 35, 197, 345, 'b', '2026-02-10 06:06:38', '2026-02-10 06:06:38'),
(2110, 35, 197, 346, 'a', '2026-02-10 06:06:38', '2026-02-10 06:06:38'),
(2111, 35, 197, 347, 'b', '2026-02-10 06:06:38', '2026-02-10 06:06:38'),
(2112, 35, 197, 348, 'c', '2026-02-10 06:06:39', '2026-02-10 06:06:39'),
(2113, 35, 197, 349, 'd', '2026-02-10 06:06:39', '2026-02-10 06:06:39'),
(2114, 35, 197, 350, 'c', '2026-02-10 06:06:40', '2026-02-10 06:06:40'),
(2115, 35, 197, 351, 'b', '2026-02-10 06:06:40', '2026-02-10 06:06:40'),
(2116, 35, 197, 352, 'a', '2026-02-10 06:06:41', '2026-02-10 06:06:41'),
(2117, 35, 197, 353, 'b', '2026-02-10 06:06:41', '2026-02-10 06:06:41'),
(2118, 35, 197, 354, 'a', '2026-02-10 06:06:42', '2026-02-10 06:06:42'),
(2119, 35, 197, 355, 'b', '2026-02-10 06:06:42', '2026-02-10 06:06:42'),
(2120, 35, 197, 356, 'a', '2026-02-10 06:06:42', '2026-02-10 06:06:42'),
(2121, 35, 197, 357, 'b', '2026-02-10 06:06:43', '2026-02-10 06:06:43'),
(2122, 35, 197, 358, 'a', '2026-02-10 06:06:43', '2026-02-10 06:06:43'),
(2123, 35, 197, 359, 'b', '2026-02-10 06:06:44', '2026-02-10 06:06:44'),
(2124, 35, 197, 360, 'a', '2026-02-10 06:06:44', '2026-02-10 06:06:44'),
(2125, 35, 197, 361, 'b', '2026-02-10 06:06:44', '2026-02-10 06:06:44'),
(2126, 35, 197, 362, 'a', '2026-02-10 06:06:45', '2026-02-10 06:06:45'),
(2127, 35, 197, 363, 'b', '2026-02-10 06:06:45', '2026-02-10 06:06:45'),
(2128, 35, 197, 364, 'a', '2026-02-10 06:06:46', '2026-02-10 06:06:46'),
(2129, 35, 197, 365, 'b', '2026-02-10 06:06:46', '2026-02-10 06:06:46'),
(2130, 35, 197, 366, 'a', '2026-02-10 06:06:46', '2026-02-10 06:06:46'),
(2131, 35, 197, 367, 'b', '2026-02-10 06:06:47', '2026-02-10 06:06:47'),
(2132, 35, 197, 368, 'a', '2026-02-10 06:06:47', '2026-02-10 06:06:47'),
(2133, 35, 197, 369, 'b', '2026-02-10 06:06:48', '2026-02-10 06:06:48'),
(2134, 35, 197, 370, 'a', '2026-02-10 06:06:48', '2026-02-10 06:06:48'),
(2135, 35, 197, 371, 'b', '2026-02-10 06:06:49', '2026-02-10 06:06:49'),
(2136, 35, 197, 372, 'c', '2026-02-10 06:06:49', '2026-02-10 06:06:49'),
(2137, 35, 197, 373, 'd', '2026-02-10 06:06:50', '2026-02-10 06:06:50'),
(2138, 35, 197, 374, 'e', '2026-02-10 06:06:50', '2026-02-10 06:06:50'),
(2139, 35, 197, 375, 'c', '2026-02-10 06:06:51', '2026-02-10 06:06:51'),
(2140, 35, 197, 376, 'b', '2026-02-10 06:06:51', '2026-02-10 06:06:51'),
(2141, 35, 197, 377, 'a', '2026-02-10 06:06:52', '2026-02-10 06:06:52'),
(2142, 35, 197, 378, 'b', '2026-02-10 06:06:52', '2026-02-10 06:06:52'),
(2143, 35, 197, 379, 'c', '2026-02-10 06:06:53', '2026-02-10 06:06:53'),
(2144, 35, 197, 380, 'c', '2026-02-10 06:06:53', '2026-02-10 06:06:53'),
(2145, 35, 197, 381, 'd', '2026-02-10 06:06:54', '2026-02-10 06:06:54'),
(2146, 35, 197, 382, 'b', '2026-02-10 06:06:54', '2026-02-10 06:06:54'),
(2147, 35, 197, 383, 'c', '2026-02-10 06:06:55', '2026-02-10 06:06:55'),
(2148, 35, 197, 384, 'a', '2026-02-10 06:06:55', '2026-02-10 06:06:55'),
(2149, 35, 197, 385, 'b', '2026-02-10 06:06:56', '2026-02-10 06:06:56'),
(2150, 35, 197, 386, 'c', '2026-02-10 06:06:56', '2026-02-10 06:06:56'),
(2151, 35, 197, 387, 'd', '2026-02-10 06:06:57', '2026-02-10 06:06:57'),
(2152, 35, 197, 388, 'c', '2026-02-10 06:06:58', '2026-02-10 06:06:58'),
(2153, 35, 197, 389, 'b', '2026-02-10 06:06:58', '2026-02-10 06:06:58'),
(2154, 35, 197, 390, 'a', '2026-02-10 06:06:58', '2026-02-10 06:06:58'),
(2155, 35, 197, 391, 'b', '2026-02-10 06:06:59', '2026-02-10 06:06:59'),
(2156, 35, 197, 392, 'c', '2026-02-10 06:06:59', '2026-02-10 06:06:59'),
(2157, 35, 197, 393, 'b', '2026-02-10 06:07:00', '2026-02-10 06:07:00'),
(2158, 35, 197, 394, 'a', '2026-02-10 06:07:00', '2026-02-10 06:07:00'),
(2159, 35, 197, 395, 'b', '2026-02-10 06:07:01', '2026-02-10 06:07:01'),
(2160, 35, 197, 396, 'b', '2026-02-10 06:07:02', '2026-02-10 06:07:02'),
(2161, 35, 197, 397, 'c', '2026-02-10 06:07:02', '2026-02-10 06:07:02'),
(2162, 35, 197, 398, 'b', '2026-02-10 06:07:03', '2026-02-10 06:07:03'),
(2163, 36, 197, 226, 'a', '2026-02-20 10:01:13', '2026-02-20 10:01:13'),
(2164, 36, 197, 227, 'b', '2026-02-20 10:01:15', '2026-02-20 10:01:15'),
(2165, 36, 197, 228, 'a', '2026-02-20 10:01:15', '2026-02-20 10:01:15'),
(2166, 36, 197, 229, 'c', '2026-02-20 10:01:16', '2026-02-20 10:01:16'),
(2167, 36, 197, 230, 'b', '2026-02-20 10:01:17', '2026-02-20 10:01:17'),
(2168, 36, 197, 231, 'a', '2026-02-20 10:01:17', '2026-02-20 10:01:17'),
(2169, 36, 197, 232, 'b', '2026-02-20 10:01:19', '2026-02-20 10:01:19'),
(2170, 36, 197, 233, 'a', '2026-02-20 10:01:19', '2026-02-20 10:01:19'),
(2171, 36, 197, 234, 'b', '2026-02-20 10:01:20', '2026-02-20 10:01:20'),
(2172, 36, 197, 235, 'a', '2026-02-20 10:01:20', '2026-02-20 10:01:20'),
(2173, 36, 197, 236, 'b', '2026-02-20 10:01:21', '2026-02-20 10:01:21'),
(2174, 36, 197, 237, 'c', '2026-02-20 10:01:22', '2026-02-20 10:01:22'),
(2175, 36, 197, 238, 'b', '2026-02-20 10:01:23', '2026-02-20 10:01:23'),
(2176, 36, 197, 239, 'a', '2026-02-20 10:01:24', '2026-02-20 10:01:24'),
(2177, 36, 197, 240, 'b', '2026-02-20 10:01:24', '2026-02-20 10:01:24'),
(2178, 36, 197, 241, 'b', '2026-02-20 10:01:26', '2026-02-20 10:01:26'),
(2179, 36, 197, 242, 'c', '2026-02-20 10:01:48', '2026-02-20 10:01:48'),
(2180, 36, 197, 243, 'a', '2026-02-20 10:01:49', '2026-02-20 10:01:49'),
(2181, 36, 197, 244, 'b', '2026-02-20 10:01:53', '2026-02-20 10:01:53'),
(2182, 36, 197, 245, 'c', '2026-02-20 10:01:53', '2026-02-20 10:01:53'),
(2183, 36, 197, 246, 'c', '2026-02-20 10:01:58', '2026-02-20 10:01:58'),
(2184, 36, 197, 247, 'b', '2026-02-20 10:01:59', '2026-02-20 10:01:59'),
(2185, 36, 197, 248, 'c', '2026-02-20 10:02:02', '2026-02-20 10:02:02'),
(2186, 36, 197, 249, 'c', '2026-02-20 10:02:03', '2026-02-20 10:02:03'),
(2187, 36, 197, 250, 'b', '2026-02-20 10:02:06', '2026-02-20 10:02:06'),
(2188, 36, 197, 251, 'a', '2026-02-20 10:02:07', '2026-02-20 10:02:07'),
(2189, 36, 197, 252, 'b', '2026-02-20 10:02:10', '2026-02-20 10:02:10'),
(2190, 36, 197, 253, 'o', '2026-02-20 10:02:13', '2026-02-20 10:02:13'),
(2191, 36, 197, 254, 'i', '2026-02-20 10:02:14', '2026-02-20 10:02:14'),
(2192, 36, 197, 255, 'o', '2026-02-20 10:02:22', '2026-02-20 10:02:22'),
(2193, 36, 197, 256, 'o', '2026-02-20 10:02:23', '2026-02-20 10:02:23'),
(2194, 36, 197, 257, 'o', '2026-02-20 10:02:23', '2026-02-20 10:02:23'),
(2195, 36, 197, 258, 'o', '2026-02-20 10:02:24', '2026-02-20 10:02:24'),
(2196, 36, 197, 259, 'i', '2026-02-20 10:02:28', '2026-02-20 10:02:28'),
(2197, 36, 197, 260, 'i', '2026-02-20 10:02:29', '2026-02-20 10:02:29'),
(2198, 36, 197, 261, 'o', '2026-02-20 10:02:35', '2026-02-20 10:02:35'),
(2199, 36, 197, 262, 'i', '2026-02-20 10:02:36', '2026-02-20 10:02:36'),
(2200, 36, 197, 263, 'o', '2026-02-20 10:02:43', '2026-02-20 10:02:43'),
(2201, 36, 197, 264, 'o', '2026-02-20 10:02:44', '2026-02-20 10:02:44'),
(2202, 36, 197, 265, 'o', '2026-02-20 10:02:45', '2026-02-20 10:02:45'),
(2203, 36, 197, 266, 'i', '2026-02-20 10:02:48', '2026-02-20 10:02:48'),
(2204, 36, 197, 267, 'o', '2026-02-20 10:02:51', '2026-02-20 10:02:51'),
(2205, 36, 197, 268, 'o', '2026-02-20 10:02:52', '2026-02-20 10:02:52'),
(2206, 36, 197, 269, 'i', '2026-02-20 10:02:54', '2026-02-20 10:02:54'),
(2207, 36, 197, 270, 'o', '2026-02-20 10:02:55', '2026-02-20 10:02:55'),
(2208, 36, 197, 271, 'o', '2026-02-20 10:02:59', '2026-02-20 10:02:59'),
(2209, 36, 197, 272, 'o', '2026-02-20 10:02:59', '2026-02-20 10:02:59'),
(2210, 36, 197, 273, 'o', '2026-02-20 10:03:00', '2026-02-20 10:03:00'),
(2211, 36, 197, 274, 'i', '2026-02-20 10:03:07', '2026-02-20 10:03:07'),
(2212, 36, 197, 275, 'i', '2026-02-20 10:03:07', '2026-02-20 10:03:07'),
(2213, 36, 197, 276, 'i', '2026-02-20 10:03:08', '2026-02-20 10:03:08'),
(2214, 36, 197, 277, 'o', '2026-02-20 10:03:10', '2026-02-20 10:03:10'),
(2215, 36, 197, 278, 'i', '2026-02-20 10:03:13', '2026-02-20 10:03:13'),
(2216, 36, 197, 279, 'i', '2026-02-20 10:03:14', '2026-02-20 10:03:14'),
(2217, 36, 197, 280, 'o', '2026-02-20 10:03:16', '2026-02-20 10:03:16'),
(2218, 36, 197, 281, 'i', '2026-02-20 10:03:18', '2026-02-20 10:03:18'),
(2219, 36, 197, 282, 'i', '2026-02-20 10:03:21', '2026-02-20 10:03:21'),
(2220, 36, 197, 283, 'b,e', '2026-02-20 10:03:35', '2026-02-20 10:03:35'),
(2221, 36, 197, 284, 'a,c', '2026-02-20 10:03:38', '2026-02-20 10:03:38'),
(2222, 36, 197, 285, 'c,d', '2026-02-20 10:03:42', '2026-02-20 10:03:42'),
(2223, 36, 197, 286, 'a,c', '2026-02-20 10:03:47', '2026-02-20 10:03:47'),
(2224, 36, 197, 287, 'b,e', '2026-02-20 10:03:54', '2026-02-20 10:03:54'),
(2225, 36, 197, 288, 'c,e', '2026-02-20 10:03:57', '2026-02-20 10:03:57'),
(2226, 36, 197, 289, 'b,e', '2026-02-20 10:04:01', '2026-02-20 10:04:01'),
(2227, 36, 197, 290, 'b,e', '2026-02-20 10:04:05', '2026-02-20 10:04:05'),
(2228, 36, 197, 291, 'a,b', '2026-02-20 10:04:11', '2026-02-20 10:04:11'),
(2229, 36, 197, 292, 'a,c', '2026-02-20 10:04:15', '2026-02-20 10:04:15'),
(2230, 36, 197, 293, 'b,c', '2026-02-20 10:04:19', '2026-02-20 10:04:19'),
(2231, 36, 197, 294, 'a,b', '2026-02-20 10:04:27', '2026-02-20 10:04:27'),
(2232, 36, 197, 295, 'c,e', '2026-02-20 10:04:33', '2026-02-20 10:04:33'),
(2233, 36, 197, 296, 'a,d', '2026-02-20 10:04:38', '2026-02-20 10:04:38'),
(2234, 36, 197, 297, 'a,b', '2026-02-20 10:04:46', '2026-02-20 10:04:46'),
(2235, 36, 197, 298, 'b,e', '2026-02-20 10:04:50', '2026-02-20 10:04:50'),
(2236, 36, 197, 299, 'a,b', '2026-02-20 10:04:54', '2026-02-20 10:04:54'),
(2237, 36, 197, 300, 'c,d', '2026-02-20 10:05:00', '2026-02-20 10:05:00'),
(2238, 36, 197, 301, 'b', '2026-02-20 10:05:04', '2026-02-20 10:05:04'),
(2239, 36, 197, 302, 'b', '2026-02-20 10:05:06', '2026-02-20 10:05:06'),
(2240, 36, 197, 303, 'c', '2026-02-20 10:05:08', '2026-02-20 10:05:08'),
(2241, 36, 197, 304, 'a', '2026-02-20 10:05:12', '2026-02-20 10:05:12'),
(2242, 36, 197, 305, 'd', '2026-02-20 10:05:15', '2026-02-20 10:05:15'),
(2243, 36, 197, 306, 'b', '2026-02-20 10:05:18', '2026-02-20 10:05:18'),
(2244, 36, 197, 307, 'd', '2026-02-20 10:05:20', '2026-02-20 10:05:20'),
(2245, 36, 197, 308, 'a', '2026-02-20 10:05:23', '2026-02-20 10:05:23'),
(2246, 36, 197, 309, 'b', '2026-02-20 10:05:25', '2026-02-20 10:05:25'),
(2247, 36, 197, 310, 'd', '2026-02-20 10:05:28', '2026-02-20 10:05:28'),
(2248, 36, 197, 311, 'a', '2026-02-20 10:05:30', '2026-02-20 10:05:30'),
(2249, 36, 197, 312, 'd', '2026-02-20 10:05:34', '2026-02-20 10:05:34'),
(2250, 36, 197, 313, 'a', '2026-02-20 10:05:36', '2026-02-20 10:05:36'),
(2251, 36, 197, 314, 'b', '2026-02-20 10:05:37', '2026-02-20 10:05:37'),
(2252, 36, 197, 315, 'b', '2026-02-20 10:05:40', '2026-02-20 10:05:40'),
(2253, 36, 197, 316, 'a', '2026-02-20 10:05:42', '2026-02-20 10:05:42'),
(2254, 36, 197, 317, 'a', '2026-02-20 10:05:44', '2026-02-20 10:05:44'),
(2255, 36, 197, 318, 'b', '2026-02-20 10:05:46', '2026-02-20 10:05:46'),
(2256, 36, 197, 319, 'b', '2026-02-20 10:05:48', '2026-02-20 10:05:48'),
(2257, 36, 197, 320, 'b', '2026-02-20 10:05:49', '2026-02-20 10:05:49'),
(2258, 36, 197, 321, 'a', '2026-02-20 10:05:51', '2026-02-20 10:05:51'),
(2259, 36, 197, 322, 'a', '2026-02-20 10:05:53', '2026-02-20 10:05:53'),
(2260, 36, 197, 323, 'b', '2026-02-20 10:05:55', '2026-02-20 10:05:55'),
(2261, 36, 197, 324, 'b', '2026-02-20 10:05:57', '2026-02-20 10:05:57'),
(2262, 36, 197, 325, 'b', '2026-02-20 10:05:59', '2026-02-20 10:05:59'),
(2263, 36, 197, 326, 'a', '2026-02-20 10:06:01', '2026-02-20 10:06:01'),
(2264, 36, 197, 327, 'b', '2026-02-20 10:06:04', '2026-02-20 10:06:04'),
(2265, 36, 197, 328, 'b', '2026-02-20 10:06:06', '2026-02-20 10:06:06'),
(2266, 36, 197, 329, 'a', '2026-02-20 10:06:08', '2026-02-20 10:06:08'),
(2267, 36, 197, 330, 'b', '2026-02-20 10:06:10', '2026-02-20 10:06:10'),
(2268, 36, 197, 331, 'a', '2026-02-20 10:06:12', '2026-02-20 10:06:12'),
(2269, 36, 197, 332, 'a', '2026-02-20 10:06:13', '2026-02-20 10:06:13'),
(2270, 36, 197, 333, 'a', '2026-02-20 10:06:18', '2026-02-20 10:06:18'),
(2271, 36, 197, 334, 'a', '2026-02-20 10:06:19', '2026-02-20 10:06:19'),
(2272, 36, 197, 335, 'c', '2026-02-20 10:06:22', '2026-02-20 10:06:22'),
(2273, 36, 197, 336, 'b', '2026-02-20 10:06:22', '2026-02-20 10:06:22'),
(2274, 36, 197, 337, 'b', '2026-02-20 10:06:26', '2026-02-20 10:06:26'),
(2275, 36, 197, 338, 'd', '2026-02-20 10:06:28', '2026-02-20 10:06:28'),
(2276, 36, 197, 339, 'c', '2026-02-20 10:06:30', '2026-02-20 10:06:30'),
(2277, 36, 197, 340, 'a', '2026-02-20 10:06:33', '2026-02-20 10:06:33'),
(2278, 36, 197, 341, 'a', '2026-02-20 10:06:35', '2026-02-20 10:06:35'),
(2279, 36, 197, 342, 'd', '2026-02-20 10:06:38', '2026-02-20 10:06:38'),
(2280, 36, 197, 343, 'b', '2026-02-20 10:06:40', '2026-02-20 10:06:40'),
(2281, 36, 197, 344, 'c', '2026-02-20 10:06:42', '2026-02-20 10:06:42'),
(2282, 36, 197, 345, 'b', '2026-02-20 10:06:43', '2026-02-20 10:06:43'),
(2283, 36, 197, 346, 'c', '2026-02-20 10:06:45', '2026-02-20 10:06:45'),
(2284, 36, 197, 347, 'b', '2026-02-20 10:06:48', '2026-02-20 10:06:48'),
(2285, 36, 197, 348, 'c', '2026-02-20 10:06:50', '2026-02-20 10:06:50'),
(2286, 36, 197, 349, 'b', '2026-02-20 10:06:52', '2026-02-20 10:06:52'),
(2287, 36, 197, 350, 'c', '2026-02-20 10:06:55', '2026-02-20 10:06:55'),
(2288, 36, 197, 351, 'c', '2026-02-20 10:06:57', '2026-02-20 10:06:57'),
(2289, 36, 197, 352, 'd', '2026-02-20 10:06:59', '2026-02-20 10:06:59'),
(2290, 36, 197, 353, 'a', '2026-02-20 10:07:06', '2026-02-20 10:07:06'),
(2291, 36, 197, 354, 'b', '2026-02-20 10:07:10', '2026-02-20 10:07:10'),
(2292, 36, 197, 355, 'a', '2026-02-20 10:07:12', '2026-02-20 10:07:12'),
(2293, 36, 197, 356, 'a', '2026-02-20 10:07:17', '2026-02-20 10:07:17'),
(2294, 36, 197, 357, 'a', '2026-02-20 10:07:18', '2026-02-20 10:07:18'),
(2295, 36, 197, 358, 'b', '2026-02-20 10:07:20', '2026-02-20 10:07:20'),
(2296, 36, 197, 359, 'b', '2026-02-20 10:07:22', '2026-02-20 10:07:22'),
(2297, 36, 197, 360, 'a', '2026-02-20 10:07:24', '2026-02-20 10:07:24'),
(2298, 36, 197, 361, 'a', '2026-02-20 10:07:26', '2026-02-20 10:07:26'),
(2299, 36, 197, 362, 'b', '2026-02-20 10:07:29', '2026-02-20 10:07:29'),
(2300, 36, 197, 363, 'b', '2026-02-20 10:07:31', '2026-02-20 10:07:31'),
(2301, 36, 197, 364, 'b', '2026-02-20 10:07:35', '2026-02-20 10:07:35'),
(2302, 36, 197, 365, 'a', '2026-02-20 10:07:37', '2026-02-20 10:07:37'),
(2303, 36, 197, 366, 'a', '2026-02-20 10:07:39', '2026-02-20 10:07:39'),
(2304, 36, 197, 367, 'a', '2026-02-20 10:07:40', '2026-02-20 10:07:40'),
(2305, 36, 197, 368, 'a', '2026-02-20 10:07:42', '2026-02-20 10:07:42'),
(2306, 36, 197, 369, 'b', '2026-02-20 10:07:44', '2026-02-20 10:07:44'),
(2307, 36, 197, 370, 'd', '2026-02-20 10:07:52', '2026-02-20 10:07:52'),
(2308, 36, 197, 371, 'e', '2026-02-20 10:07:55', '2026-02-20 10:07:55'),
(2309, 36, 197, 372, 'c', '2026-02-20 10:07:57', '2026-02-20 10:07:57'),
(2310, 36, 197, 373, 'a', '2026-02-20 10:07:59', '2026-02-20 10:07:59'),
(2311, 36, 197, 374, 'c', '2026-02-20 10:08:01', '2026-02-20 10:08:01'),
(2312, 36, 197, 375, 'd', '2026-02-20 10:08:05', '2026-02-20 10:08:05'),
(2313, 36, 197, 376, 'e', '2026-02-20 10:08:06', '2026-02-20 10:08:06'),
(2314, 36, 197, 377, 'a', '2026-02-20 10:08:09', '2026-02-20 10:08:09'),
(2315, 36, 197, 378, 'd', '2026-02-20 10:08:10', '2026-02-20 10:08:10'),
(2316, 36, 197, 379, 'c', '2026-02-20 10:08:13', '2026-02-20 10:08:13'),
(2317, 36, 197, 380, 'e', '2026-02-20 10:08:14', '2026-02-20 10:08:14'),
(2318, 36, 197, 381, 'e', '2026-02-20 10:08:18', '2026-02-20 10:08:18'),
(2319, 36, 197, 382, 'a', '2026-02-20 10:08:18', '2026-02-20 10:08:18'),
(2320, 36, 197, 383, 'e', '2026-02-20 10:08:21', '2026-02-20 10:08:21'),
(2321, 36, 197, 384, 'e', '2026-02-20 10:08:22', '2026-02-20 10:08:22'),
(2322, 36, 197, 385, 'a', '2026-02-20 10:08:25', '2026-02-20 10:08:25'),
(2323, 36, 197, 386, 'd', '2026-02-20 10:08:26', '2026-02-20 10:08:26'),
(2324, 36, 197, 387, 'e', '2026-02-20 10:08:27', '2026-02-20 10:08:27'),
(2325, 36, 197, 388, 'a', '2026-02-20 10:08:30', '2026-02-20 10:08:30'),
(2326, 36, 197, 389, 'a', '2026-02-20 10:08:31', '2026-02-20 10:08:31'),
(2327, 36, 197, 390, 'a', '2026-02-20 10:08:32', '2026-02-20 10:08:32'),
(2328, 36, 197, 391, 'a', '2026-02-20 10:08:34', '2026-02-20 10:08:34'),
(2329, 36, 197, 392, 'a', '2026-02-20 10:08:34', '2026-02-20 10:08:34'),
(2330, 36, 197, 393, 'a', '2026-02-20 10:08:35', '2026-02-20 10:08:35'),
(2331, 36, 197, 394, 'a', '2026-02-20 10:08:35', '2026-02-20 10:08:35'),
(2332, 36, 197, 395, 'a', '2026-02-20 10:08:36', '2026-02-20 10:08:36'),
(2333, 36, 197, 396, 'a', '2026-02-20 10:08:37', '2026-02-20 10:08:37'),
(2334, 36, 197, 397, 'a', '2026-02-20 10:08:37', '2026-02-20 10:08:37'),
(2335, 36, 197, 398, 'a', '2026-02-20 10:08:38', '2026-02-20 10:08:38'),
(2336, 37, 197, 226, 'b', '2026-02-23 03:06:20', '2026-02-23 03:06:20'),
(2337, 37, 197, 227, 'a', '2026-02-23 03:06:22', '2026-02-23 03:06:22'),
(2338, 37, 197, 228, 'd', '2026-02-23 03:06:25', '2026-02-23 03:06:25'),
(2339, 37, 197, 229, 'a', '2026-02-23 03:06:31', '2026-02-23 03:06:31'),
(2340, 37, 197, 230, 'b', '2026-02-23 03:06:34', '2026-02-23 03:06:34'),
(2341, 37, 197, 231, 'd', '2026-02-23 03:06:35', '2026-02-23 03:06:35'),
(2342, 37, 197, 232, 'c', '2026-02-23 03:06:38', '2026-02-23 03:06:38'),
(2343, 37, 197, 233, 'a', '2026-02-23 03:06:39', '2026-02-23 03:06:39'),
(2344, 37, 197, 234, 'c', '2026-02-23 03:06:43', '2026-02-23 03:06:43'),
(2345, 37, 197, 235, 'c', '2026-02-23 03:06:44', '2026-02-23 03:06:44'),
(2346, 37, 197, 236, 'c', '2026-02-23 03:06:47', '2026-02-23 03:06:47'),
(2347, 37, 197, 237, 'b', '2026-02-23 03:06:47', '2026-02-23 03:06:47'),
(2348, 37, 197, 238, 'b', '2026-02-23 03:06:51', '2026-02-23 03:06:51'),
(2349, 37, 197, 239, 'c', '2026-02-23 03:06:52', '2026-02-23 03:06:52'),
(2350, 37, 197, 240, 'a', '2026-02-23 03:06:54', '2026-02-23 03:06:54'),
(2351, 37, 197, 241, 'c', '2026-02-23 03:06:56', '2026-02-23 03:06:56'),
(2352, 37, 197, 242, 'c', '2026-02-23 03:06:59', '2026-02-23 03:06:59'),
(2353, 37, 197, 243, 'a', '2026-02-23 03:07:00', '2026-02-23 03:07:00'),
(2354, 37, 197, 244, 'b', '2026-02-23 03:07:03', '2026-02-23 03:07:03'),
(2355, 37, 197, 245, 'c', '2026-02-23 03:07:04', '2026-02-23 03:07:04'),
(2356, 37, 197, 246, 'c', '2026-02-23 03:07:08', '2026-02-23 03:07:08'),
(2357, 37, 197, 247, 'b', '2026-02-23 03:07:10', '2026-02-23 03:07:10'),
(2358, 37, 197, 248, 'c', '2026-02-23 03:07:14', '2026-02-23 03:07:14'),
(2359, 37, 197, 249, 'c', '2026-02-23 03:07:15', '2026-02-23 03:07:15'),
(2360, 37, 197, 250, 'b', '2026-02-23 03:07:18', '2026-02-23 03:07:18'),
(2361, 37, 197, 251, 'a', '2026-02-23 03:07:19', '2026-02-23 03:07:19'),
(2362, 37, 197, 252, 'b', '2026-02-23 03:07:22', '2026-02-23 03:07:22'),
(2363, 37, 197, 253, 'o', '2026-02-23 03:07:26', '2026-02-23 03:07:26'),
(2364, 37, 197, 254, 'i', '2026-02-23 03:07:28', '2026-02-23 03:07:28'),
(2365, 37, 197, 255, 'o', '2026-02-23 03:07:35', '2026-02-23 03:07:35'),
(2366, 37, 197, 256, 'o', '2026-02-23 03:07:35', '2026-02-23 03:07:35'),
(2367, 37, 197, 257, 'o', '2026-02-23 03:07:36', '2026-02-23 03:07:36'),
(2368, 37, 197, 258, 'o', '2026-02-23 03:07:37', '2026-02-23 03:07:37'),
(2369, 37, 197, 259, 'i', '2026-02-23 03:07:38', '2026-02-23 03:07:38'),
(2370, 37, 197, 260, 'i', '2026-02-23 03:07:39', '2026-02-23 03:07:39'),
(2371, 37, 197, 261, 'o', '2026-02-23 03:07:43', '2026-02-23 03:07:43'),
(2372, 37, 197, 262, 'i', '2026-02-23 03:07:44', '2026-02-23 03:07:44'),
(2373, 37, 197, 263, 'o', '2026-02-23 03:07:51', '2026-02-23 03:07:51'),
(2374, 37, 197, 264, 'o', '2026-02-23 03:07:52', '2026-02-23 03:07:52'),
(2375, 37, 197, 265, 'o', '2026-02-23 03:07:53', '2026-02-23 03:07:53'),
(2376, 37, 197, 266, 'i', '2026-02-23 03:07:53', '2026-02-23 03:07:53'),
(2377, 37, 197, 267, 'o', '2026-02-23 03:07:58', '2026-02-23 03:07:58'),
(2378, 37, 197, 268, 'o', '2026-02-23 03:07:59', '2026-02-23 03:07:59'),
(2379, 37, 197, 269, 'i', '2026-02-23 03:08:03', '2026-02-23 03:08:03'),
(2380, 37, 197, 270, 'o', '2026-02-23 03:08:04', '2026-02-23 03:08:04'),
(2381, 37, 197, 271, 'i', '2026-02-23 03:08:12', '2026-02-23 03:08:12'),
(2382, 37, 197, 272, 'o', '2026-02-23 03:08:13', '2026-02-23 03:08:13'),
(2383, 37, 197, 273, 'o', '2026-02-23 03:08:14', '2026-02-23 03:08:14'),
(2384, 37, 197, 274, 'o', '2026-02-23 03:08:14', '2026-02-23 03:08:14'),
(2385, 37, 197, 275, 'i', '2026-02-23 03:08:24', '2026-02-23 03:08:24'),
(2386, 37, 197, 276, 'i', '2026-02-23 03:08:25', '2026-02-23 03:08:25'),
(2387, 37, 197, 277, 'i', '2026-02-23 03:08:26', '2026-02-23 03:08:26'),
(2388, 37, 197, 278, 'o', '2026-02-23 03:08:28', '2026-02-23 03:08:28'),
(2389, 37, 197, 279, 'i', '2026-02-23 03:08:33', '2026-02-23 03:08:33'),
(2390, 37, 197, 280, 'i', '2026-02-23 03:08:34', '2026-02-23 03:08:34'),
(2391, 37, 197, 281, 'o', '2026-02-23 03:08:36', '2026-02-23 03:08:36'),
(2392, 37, 197, 282, 'i', '2026-02-23 03:08:38', '2026-02-23 03:08:38'),
(2393, 37, 197, 283, 'b,e', '2026-02-23 03:08:48', '2026-02-23 03:08:48'),
(2394, 37, 197, 284, 'a,c', '2026-02-23 03:08:54', '2026-02-23 03:08:54'),
(2395, 37, 197, 285, 'c,d', '2026-02-23 03:09:01', '2026-02-23 03:09:01'),
(2396, 37, 197, 286, 'a,c', '2026-02-23 03:09:06', '2026-02-23 03:09:06'),
(2397, 37, 197, 287, 'b,e', '2026-02-23 03:09:16', '2026-02-23 03:09:16'),
(2398, 37, 197, 288, 'c,e', '2026-02-23 03:09:21', '2026-02-23 03:09:21'),
(2399, 37, 197, 289, 'b,e', '2026-02-23 03:09:27', '2026-02-23 03:09:27'),
(2400, 37, 197, 290, 'b,e', '2026-02-23 03:09:29', '2026-02-23 03:09:29'),
(2401, 37, 197, 291, 'a,b', '2026-02-23 03:09:34', '2026-02-23 03:09:34'),
(2402, 37, 197, 292, 'a,c', '2026-02-23 03:09:38', '2026-02-23 03:09:38'),
(2403, 37, 197, 293, 'b,d', '2026-02-23 03:09:42', '2026-02-23 03:09:42'),
(2404, 37, 197, 294, 'a,b', '2026-02-23 03:09:50', '2026-02-23 03:09:50'),
(2405, 37, 197, 295, 'c,e', '2026-02-23 03:09:55', '2026-02-23 03:09:55'),
(2406, 37, 197, 296, 'a,d', '2026-02-23 03:10:00', '2026-02-23 03:10:00'),
(2407, 37, 197, 297, 'a,b', '2026-02-23 03:10:03', '2026-02-23 03:10:03'),
(2408, 37, 197, 298, 'b,e', '2026-02-23 03:10:08', '2026-02-23 03:10:08'),
(2409, 37, 197, 299, 'a,b', '2026-02-23 03:10:13', '2026-02-23 03:10:13'),
(2410, 37, 197, 300, 'c,d', '2026-02-23 03:10:18', '2026-02-23 03:10:18'),
(2411, 37, 197, 301, 'b', '2026-02-23 03:10:21', '2026-02-23 03:10:21'),
(2412, 37, 197, 302, 'b', '2026-02-23 03:10:26', '2026-02-23 03:10:26'),
(2413, 37, 197, 303, 'c', '2026-02-23 03:10:27', '2026-02-23 03:10:27'),
(2414, 37, 197, 304, 'a', '2026-02-23 03:10:32', '2026-02-23 03:10:32'),
(2415, 37, 197, 305, 'd', '2026-02-23 03:10:34', '2026-02-23 03:10:34'),
(2416, 37, 197, 306, 'b', '2026-02-23 03:10:35', '2026-02-23 03:10:35'),
(2417, 37, 197, 307, 'd', '2026-02-23 03:10:41', '2026-02-23 03:10:41'),
(2418, 37, 197, 308, 'a', '2026-02-23 03:10:42', '2026-02-23 03:10:42'),
(2419, 37, 197, 309, 'b', '2026-02-23 03:10:43', '2026-02-23 03:10:43'),
(2420, 37, 197, 310, 'd', '2026-02-23 03:10:48', '2026-02-23 03:10:48'),
(2421, 37, 197, 311, 'a', '2026-02-23 03:10:52', '2026-02-23 03:10:52'),
(2422, 37, 197, 312, 'd', '2026-02-23 03:10:54', '2026-02-23 03:10:54'),
(2423, 37, 197, 313, 'a', '2026-02-23 03:11:00', '2026-02-23 03:11:00'),
(2424, 37, 197, 314, 'b', '2026-02-23 03:11:01', '2026-02-23 03:11:01'),
(2425, 37, 197, 315, 'b', '2026-02-23 03:11:01', '2026-02-23 03:11:01'),
(2426, 37, 197, 316, 'a', '2026-02-23 03:11:03', '2026-02-23 03:11:03'),
(2427, 37, 197, 317, 'a', '2026-02-23 03:11:04', '2026-02-23 03:11:04'),
(2428, 37, 197, 318, 'b', '2026-02-23 03:11:15', '2026-02-23 03:11:15'),
(2429, 37, 197, 319, 'b', '2026-02-23 03:11:16', '2026-02-23 03:11:16'),
(2430, 37, 197, 320, 'b', '2026-02-23 03:11:17', '2026-02-23 03:11:17'),
(2431, 37, 197, 321, 'a', '2026-02-23 03:11:18', '2026-02-23 03:11:18'),
(2432, 37, 197, 322, 'a', '2026-02-23 03:11:19', '2026-02-23 03:11:19'),
(2433, 37, 197, 323, 'b', '2026-02-23 03:11:20', '2026-02-23 03:11:20'),
(2434, 37, 197, 324, 'b', '2026-02-23 03:11:21', '2026-02-23 03:11:21'),
(2435, 37, 197, 325, 'b', '2026-02-23 03:11:22', '2026-02-23 03:11:22'),
(2436, 37, 197, 326, 'a', '2026-02-23 03:11:28', '2026-02-23 03:11:28'),
(2437, 37, 197, 327, 'b', '2026-02-23 03:11:29', '2026-02-23 03:11:29'),
(2438, 37, 197, 328, 'b', '2026-02-23 03:11:29', '2026-02-23 03:11:29'),
(2439, 37, 197, 329, 'a', '2026-02-23 03:11:35', '2026-02-23 03:11:35'),
(2440, 37, 197, 330, 'b', '2026-02-23 03:11:39', '2026-02-23 03:11:39'),
(2441, 37, 197, 331, 'a', '2026-02-23 03:11:40', '2026-02-23 03:11:40'),
(2442, 37, 197, 332, 'a', '2026-02-23 03:11:41', '2026-02-23 03:11:41'),
(2443, 37, 197, 333, 'a', '2026-02-23 03:11:45', '2026-02-23 03:11:45'),
(2444, 37, 197, 334, 'a', '2026-02-23 03:11:46', '2026-02-23 03:11:46'),
(2445, 37, 197, 335, 'c', '2026-02-23 03:11:51', '2026-02-23 03:11:51'),
(2446, 37, 197, 336, 'b', '2026-02-23 03:11:52', '2026-02-23 03:11:52'),
(2447, 37, 197, 337, 'b', '2026-02-23 03:11:53', '2026-02-23 03:11:53'),
(2448, 37, 197, 338, 'd', '2026-02-23 03:12:00', '2026-02-23 03:12:00'),
(2449, 37, 197, 339, 'c', '2026-02-23 03:12:02', '2026-02-23 03:12:02'),
(2450, 37, 197, 340, 'a', '2026-02-23 03:12:02', '2026-02-23 03:12:02'),
(2451, 37, 197, 341, 'a', '2026-02-23 03:12:08', '2026-02-23 03:12:08'),
(2452, 37, 197, 342, 'd', '2026-02-23 03:12:09', '2026-02-23 03:12:09'),
(2453, 37, 197, 343, 'b', '2026-02-23 03:12:10', '2026-02-23 03:12:10'),
(2454, 37, 197, 344, 'c', '2026-02-23 03:12:15', '2026-02-23 03:12:15'),
(2455, 37, 197, 345, 'b', '2026-02-23 03:12:16', '2026-02-23 03:12:16'),
(2456, 37, 197, 346, 'c', '2026-02-23 03:12:17', '2026-02-23 03:12:17'),
(2457, 37, 197, 347, 'b', '2026-02-23 03:12:22', '2026-02-23 03:12:22'),
(2458, 37, 197, 348, 'c', '2026-02-23 03:12:23', '2026-02-23 03:12:23'),
(2459, 37, 197, 349, 'b', '2026-02-23 03:12:24', '2026-02-23 03:12:24'),
(2460, 37, 197, 350, 'c', '2026-02-23 03:12:28', '2026-02-23 03:12:28'),
(2461, 37, 197, 351, 'c', '2026-02-23 03:12:29', '2026-02-23 03:12:29'),
(2462, 37, 197, 352, 'd', '2026-02-23 03:12:30', '2026-02-23 03:12:30'),
(2463, 37, 197, 353, 'a', '2026-02-23 03:12:36', '2026-02-23 03:12:36'),
(2464, 37, 197, 354, 'b', '2026-02-23 03:12:45', '2026-02-23 03:12:45'),
(2465, 37, 197, 355, 'a', '2026-02-23 03:12:51', '2026-02-23 03:12:51'),
(2466, 37, 197, 356, 'a', '2026-02-23 03:12:52', '2026-02-23 03:12:52'),
(2467, 37, 197, 357, 'a', '2026-02-23 03:12:52', '2026-02-23 03:12:52'),
(2468, 37, 197, 358, 'b', '2026-02-23 03:12:56', '2026-02-23 03:12:56'),
(2469, 37, 197, 359, 'b', '2026-02-23 03:12:57', '2026-02-23 03:12:57'),
(2470, 37, 197, 360, 'a', '2026-02-23 03:12:58', '2026-02-23 03:12:58'),
(2471, 37, 197, 361, 'a', '2026-02-23 03:12:59', '2026-02-23 03:12:59'),
(2472, 37, 197, 362, 'b', '2026-02-23 03:13:04', '2026-02-23 03:13:04'),
(2473, 37, 197, 363, 'b', '2026-02-23 03:13:04', '2026-02-23 03:13:04'),
(2474, 37, 197, 364, 'b', '2026-02-23 03:13:05', '2026-02-23 03:13:05'),
(2475, 37, 197, 365, 'a', '2026-02-23 03:13:09', '2026-02-23 03:13:09'),
(2476, 37, 197, 366, 'a', '2026-02-23 03:13:09', '2026-02-23 03:13:09'),
(2477, 37, 197, 367, 'a', '2026-02-23 03:13:11', '2026-02-23 03:13:11'),
(2478, 37, 197, 368, 'a', '2026-02-23 03:13:12', '2026-02-23 03:13:12'),
(2479, 37, 197, 369, 'b', '2026-02-23 03:13:14', '2026-02-23 03:13:14'),
(2480, 37, 197, 370, 'd', '2026-02-23 03:13:19', '2026-02-23 03:13:19'),
(2481, 37, 197, 371, 'e', '2026-02-23 03:13:21', '2026-02-23 03:13:21'),
(2482, 37, 197, 372, 'c', '2026-02-23 03:13:28', '2026-02-23 03:13:28'),
(2483, 37, 197, 373, 'a', '2026-02-23 03:13:29', '2026-02-23 03:13:29'),
(2484, 37, 197, 374, 'c', '2026-02-23 03:13:34', '2026-02-23 03:13:34'),
(2485, 37, 197, 375, 'd', '2026-02-23 03:13:35', '2026-02-23 03:13:35'),
(2486, 37, 197, 376, 'e', '2026-02-23 03:13:39', '2026-02-23 03:13:39'),
(2487, 37, 197, 377, 'a', '2026-02-23 03:13:40', '2026-02-23 03:13:40'),
(2488, 37, 197, 378, 'd', '2026-02-23 03:13:45', '2026-02-23 03:13:45'),
(2489, 37, 197, 379, 'c', '2026-02-23 03:13:46', '2026-02-23 03:13:46'),
(2490, 37, 197, 380, 'e', '2026-02-23 03:13:52', '2026-02-23 03:13:52'),
(2491, 37, 197, 381, 'e', '2026-02-23 03:13:52', '2026-02-23 03:13:52'),
(2492, 37, 197, 382, 'a', '2026-02-23 03:13:53', '2026-02-23 03:13:53'),
(2493, 37, 197, 383, 'e', '2026-02-23 03:13:59', '2026-02-23 03:13:59'),
(2494, 37, 197, 384, 'e', '2026-02-23 03:13:59', '2026-02-23 03:13:59'),
(2495, 37, 197, 385, 'a', '2026-02-23 03:14:00', '2026-02-23 03:14:00'),
(2496, 37, 197, 386, 'd', '2026-02-23 03:14:04', '2026-02-23 03:14:04'),
(2497, 37, 197, 387, 'e', '2026-02-23 03:14:05', '2026-02-23 03:14:05'),
(2498, 37, 197, 388, 'a', '2026-02-23 03:14:08', '2026-02-23 03:14:08'),
(2499, 37, 197, 389, 'a', '2026-02-23 03:14:10', '2026-02-23 03:14:10'),
(2500, 37, 197, 390, 'a', '2026-02-23 03:14:12', '2026-02-23 03:14:12'),
(2501, 37, 197, 391, 'a', '2026-02-23 03:14:13', '2026-02-23 03:14:13'),
(2502, 37, 197, 392, 'a', '2026-02-23 03:14:18', '2026-02-23 03:14:18'),
(2503, 37, 197, 393, 'a', '2026-02-23 03:14:20', '2026-02-23 03:14:20'),
(2504, 37, 197, 394, 'a', '2026-02-23 03:14:21', '2026-02-23 03:14:21'),
(2505, 37, 197, 395, 'a', '2026-02-23 03:14:25', '2026-02-23 03:14:25'),
(2506, 37, 197, 396, 'a', '2026-02-23 03:14:26', '2026-02-23 03:14:26'),
(2507, 37, 197, 397, 'a', '2026-02-23 03:14:29', '2026-02-23 03:14:29'),
(2508, 37, 197, 398, 'a', '2026-02-23 03:14:30', '2026-02-23 03:14:30'),
(2509, 38, 197, 226, 'a', '2026-02-23 04:45:28', '2026-02-23 04:45:28'),
(2510, 38, 197, 227, 'a', '2026-02-23 04:45:29', '2026-02-23 04:45:29'),
(2511, 38, 197, 228, 'b', '2026-02-23 04:45:29', '2026-02-23 04:45:29'),
(2512, 38, 197, 229, 'c', '2026-02-23 04:45:30', '2026-02-23 04:45:30'),
(2513, 38, 197, 230, 'b', '2026-02-23 04:45:30', '2026-02-23 04:45:30'),
(2514, 38, 197, 231, 'c', '2026-02-23 04:45:31', '2026-02-23 04:45:31'),
(2515, 38, 197, 232, 'd', '2026-02-23 04:45:31', '2026-02-23 04:45:31'),
(2516, 38, 197, 233, 'c', '2026-02-23 04:45:32', '2026-02-23 04:45:32'),
(2517, 38, 197, 234, 'b', '2026-02-23 04:45:32', '2026-02-23 04:45:32'),
(2518, 38, 197, 235, 'a', '2026-02-23 04:45:33', '2026-02-23 04:45:33'),
(2519, 38, 197, 236, 'b', '2026-02-23 04:45:33', '2026-02-23 04:45:33'),
(2520, 38, 197, 237, 'c', '2026-02-23 04:45:34', '2026-02-23 04:45:34'),
(2521, 38, 197, 238, 'd', '2026-02-23 04:45:34', '2026-02-23 04:45:34'),
(2522, 38, 197, 239, 'c', '2026-02-23 04:45:35', '2026-02-23 04:45:35'),
(2523, 38, 197, 240, 'b', '2026-02-23 04:45:35', '2026-02-23 04:45:35'),
(2524, 38, 197, 241, 'c', '2026-02-23 04:45:35', '2026-02-23 04:45:35'),
(2525, 38, 197, 242, 'b', '2026-02-23 04:45:36', '2026-02-23 04:45:36'),
(2526, 38, 197, 243, 'a', '2026-02-23 04:45:36', '2026-02-23 04:45:36'),
(2527, 38, 197, 244, 'b', '2026-02-23 04:45:37', '2026-02-23 04:45:37'),
(2528, 38, 197, 245, 'c', '2026-02-23 04:45:37', '2026-02-23 04:45:37'),
(2529, 38, 197, 246, 'b', '2026-02-23 04:45:38', '2026-02-23 04:45:38'),
(2530, 38, 197, 247, 'a', '2026-02-23 04:45:38', '2026-02-23 04:45:38'),
(2531, 38, 197, 248, 'b', '2026-02-23 04:45:38', '2026-02-23 04:45:38'),
(2532, 38, 197, 249, 'b', '2026-02-23 04:45:39', '2026-02-23 04:45:39'),
(2533, 38, 197, 250, 'b', '2026-02-23 04:45:39', '2026-02-23 04:45:39'),
(2534, 38, 197, 251, 'c', '2026-02-23 04:45:40', '2026-02-23 04:45:40'),
(2535, 38, 197, 252, 'a', '2026-02-23 04:45:40', '2026-02-23 04:45:40'),
(2536, 38, 197, 253, 'i', '2026-02-23 04:45:41', '2026-02-23 04:45:41'),
(2537, 38, 197, 254, 'o', '2026-02-23 04:45:41', '2026-02-23 04:45:41'),
(2538, 38, 197, 255, 'i', '2026-02-23 04:45:42', '2026-02-23 04:45:42'),
(2539, 38, 197, 256, 'o', '2026-02-23 04:45:42', '2026-02-23 04:45:42'),
(2540, 38, 197, 257, 'o', '2026-02-23 04:45:42', '2026-02-23 04:45:42'),
(2541, 38, 197, 258, 'o', '2026-02-23 04:45:43', '2026-02-23 04:45:43'),
(2542, 38, 197, 259, 'i', '2026-02-23 04:45:43', '2026-02-23 04:45:43'),
(2543, 38, 197, 260, 'i', '2026-02-23 04:45:43', '2026-02-23 04:45:43'),
(2544, 38, 197, 261, 'i', '2026-02-23 04:45:43', '2026-02-23 04:45:43'),
(2545, 38, 197, 262, 'o', '2026-02-23 04:45:44', '2026-02-23 04:45:44'),
(2546, 38, 197, 263, 'i', '2026-02-23 04:45:44', '2026-02-23 04:45:44'),
(2547, 38, 197, 264, 'o', '2026-02-23 04:45:44', '2026-02-23 04:45:44'),
(2548, 38, 197, 265, 'o', '2026-02-23 04:45:45', '2026-02-23 04:45:45'),
(2549, 38, 197, 266, 'o', '2026-02-23 04:45:45', '2026-02-23 04:45:45'),
(2550, 38, 197, 267, 'i', '2026-02-23 04:45:45', '2026-02-23 04:45:45'),
(2551, 38, 197, 268, 'i', '2026-02-23 04:45:46', '2026-02-23 04:45:46'),
(2552, 38, 197, 269, 'i', '2026-02-23 04:45:46', '2026-02-23 04:45:46'),
(2553, 38, 197, 270, 'o', '2026-02-23 04:45:46', '2026-02-23 04:45:46'),
(2554, 38, 197, 271, 'i', '2026-02-23 04:45:47', '2026-02-23 04:45:47'),
(2555, 38, 197, 272, 'o', '2026-02-23 04:45:47', '2026-02-23 04:45:47'),
(2556, 38, 197, 273, 'i', '2026-02-23 04:45:47', '2026-02-23 04:45:47'),
(2557, 38, 197, 274, 'o', '2026-02-23 04:45:48', '2026-02-23 04:45:48'),
(2558, 38, 197, 275, 'i', '2026-02-23 04:45:48', '2026-02-23 04:45:48'),
(2559, 38, 197, 276, 'i', '2026-02-23 04:45:48', '2026-02-23 04:45:48'),
(2560, 38, 197, 277, 'o', '2026-02-23 04:45:49', '2026-02-23 04:45:49'),
(2561, 38, 197, 278, 'i', '2026-02-23 04:45:49', '2026-02-23 04:45:49'),
(2562, 38, 197, 279, 'o', '2026-02-23 04:45:50', '2026-02-23 04:45:50'),
(2563, 38, 197, 280, 'i', '2026-02-23 04:45:50', '2026-02-23 04:45:50'),
(2564, 38, 197, 281, 'o', '2026-02-23 04:45:51', '2026-02-23 04:45:51'),
(2565, 38, 197, 282, 'i', '2026-02-23 04:45:51', '2026-02-23 04:45:51'),
(2566, 38, 197, 283, 'a,c', '2026-02-23 04:45:52', '2026-02-23 04:45:52'),
(2567, 38, 197, 284, 'd,e', '2026-02-23 04:45:53', '2026-02-23 04:45:53'),
(2568, 38, 197, 285, 'b,d', '2026-02-23 04:45:53', '2026-02-23 04:45:53'),
(2569, 38, 197, 286, 'a,b', '2026-02-23 04:45:54', '2026-02-23 04:45:54'),
(2570, 38, 197, 287, 'c,d', '2026-02-23 04:45:55', '2026-02-23 04:45:55'),
(2571, 38, 197, 288, 'b,c', '2026-02-23 04:45:56', '2026-02-23 04:45:56'),
(2572, 38, 197, 289, 'b,c', '2026-02-23 04:45:58', '2026-02-23 04:45:58'),
(2573, 38, 197, 290, 'a,d', '2026-02-23 04:45:59', '2026-02-23 04:45:59'),
(2574, 38, 197, 291, 'c,e', '2026-02-23 04:46:00', '2026-02-23 04:46:00'),
(2575, 38, 197, 292, 'b,d', '2026-02-23 04:46:01', '2026-02-23 04:46:01'),
(2576, 38, 197, 293, 'a,c', '2026-02-23 04:46:02', '2026-02-23 04:46:02'),
(2577, 38, 197, 294, 'b,d', '2026-02-23 04:46:03', '2026-02-23 04:46:03'),
(2578, 38, 197, 295, 'a,c', '2026-02-23 04:46:04', '2026-02-23 04:46:04'),
(2579, 38, 197, 296, 'b,d', '2026-02-23 04:46:05', '2026-02-23 04:46:05'),
(2580, 38, 197, 297, 'a,c', '2026-02-23 04:46:06', '2026-02-23 04:46:06'),
(2581, 38, 197, 298, 'b,d', '2026-02-23 04:46:07', '2026-02-23 04:46:07'),
(2582, 38, 197, 299, 'a,c', '2026-02-23 04:46:08', '2026-02-23 04:46:08'),
(2583, 38, 197, 300, 'b,d', '2026-02-23 04:46:09', '2026-02-23 04:46:09'),
(2584, 38, 197, 301, 'd', '2026-02-23 04:46:10', '2026-02-23 04:46:10'),
(2585, 38, 197, 302, 'c', '2026-02-23 04:46:11', '2026-02-23 04:46:11'),
(2586, 38, 197, 303, 'b', '2026-02-23 04:46:11', '2026-02-23 04:46:11'),
(2587, 38, 197, 304, 'a', '2026-02-23 04:46:12', '2026-02-23 04:46:12'),
(2588, 38, 197, 305, 'b', '2026-02-23 04:46:12', '2026-02-23 04:46:12'),
(2589, 38, 197, 306, 'c', '2026-02-23 04:46:13', '2026-02-23 04:46:13'),
(2590, 38, 197, 307, 'a', '2026-02-23 04:46:13', '2026-02-23 04:46:13'),
(2591, 38, 197, 308, 'a', '2026-02-23 04:46:13', '2026-02-23 04:46:13'),
(2592, 38, 197, 309, 'c', '2026-02-23 04:46:14', '2026-02-23 04:46:14'),
(2593, 38, 197, 310, 'c', '2026-02-23 04:46:15', '2026-02-23 04:46:15'),
(2594, 38, 197, 311, 'd', '2026-02-23 04:46:15', '2026-02-23 04:46:15'),
(2595, 38, 197, 312, 'a', '2026-02-23 04:46:16', '2026-02-23 04:46:16'),
(2596, 38, 197, 313, 'a', '2026-02-23 04:46:17', '2026-02-23 04:46:17'),
(2597, 38, 197, 314, 'b', '2026-02-23 04:46:17', '2026-02-23 04:46:17'),
(2598, 38, 197, 315, 'a', '2026-02-23 04:46:17', '2026-02-23 04:46:17'),
(2599, 38, 197, 316, 'a', '2026-02-23 04:46:18', '2026-02-23 04:46:18'),
(2600, 38, 197, 317, 'b', '2026-02-23 04:46:18', '2026-02-23 04:46:18'),
(2601, 38, 197, 318, 'b', '2026-02-23 04:46:19', '2026-02-23 04:46:19'),
(2602, 38, 197, 319, 'b', '2026-02-23 04:46:19', '2026-02-23 04:46:19'),
(2603, 38, 197, 320, 'a', '2026-02-23 04:46:20', '2026-02-23 04:46:20'),
(2604, 38, 197, 321, 'b', '2026-02-23 04:46:20', '2026-02-23 04:46:20'),
(2605, 38, 197, 322, 'a', '2026-02-23 04:46:21', '2026-02-23 04:46:21'),
(2606, 38, 197, 323, 'a', '2026-02-23 04:46:21', '2026-02-23 04:46:21'),
(2607, 38, 197, 324, 'a', '2026-02-23 04:46:22', '2026-02-23 04:46:22'),
(2608, 38, 197, 325, 'b', '2026-02-23 04:46:22', '2026-02-23 04:46:22'),
(2609, 38, 197, 326, 'b', '2026-02-23 04:46:22', '2026-02-23 04:46:22'),
(2610, 38, 197, 327, 'a', '2026-02-23 04:46:23', '2026-02-23 04:46:23'),
(2611, 38, 197, 328, 'a', '2026-02-23 04:46:23', '2026-02-23 04:46:23'),
(2612, 38, 197, 329, 'a', '2026-02-23 04:46:23', '2026-02-23 04:46:23'),
(2613, 38, 197, 330, 'b', '2026-02-23 04:46:24', '2026-02-23 04:46:24'),
(2614, 38, 197, 331, 'a', '2026-02-23 04:46:24', '2026-02-23 04:46:24'),
(2615, 38, 197, 332, 'b', '2026-02-23 04:46:25', '2026-02-23 04:46:25'),
(2616, 38, 197, 333, 'b', '2026-02-23 04:46:25', '2026-02-23 04:46:25'),
(2617, 38, 197, 334, 'c', '2026-02-23 04:46:26', '2026-02-23 04:46:26'),
(2618, 38, 197, 335, 'a', '2026-02-23 04:46:26', '2026-02-23 04:46:26'),
(2619, 38, 197, 336, 'c', '2026-02-23 04:46:27', '2026-02-23 04:46:27'),
(2620, 38, 197, 337, 'b', '2026-02-23 04:46:27', '2026-02-23 04:46:27'),
(2621, 38, 197, 338, 'c', '2026-02-23 04:46:28', '2026-02-23 04:46:28'),
(2622, 38, 197, 339, 'a', '2026-02-23 04:46:29', '2026-02-23 04:46:29'),
(2623, 38, 197, 340, 'a', '2026-02-23 04:46:29', '2026-02-23 04:46:29'),
(2624, 38, 197, 341, 'c', '2026-02-23 04:46:29', '2026-02-23 04:46:29'),
(2625, 38, 197, 342, 'd', '2026-02-23 04:46:30', '2026-02-23 04:46:30'),
(2626, 38, 197, 343, 'b', '2026-02-23 04:46:30', '2026-02-23 04:46:30'),
(2627, 38, 197, 344, 'a', '2026-02-23 04:46:31', '2026-02-23 04:46:31'),
(2628, 38, 197, 345, 'a', '2026-02-23 04:46:31', '2026-02-23 04:46:31'),
(2629, 38, 197, 346, 'c', '2026-02-23 04:46:32', '2026-02-23 04:46:32'),
(2630, 38, 197, 347, 'd', '2026-02-23 04:46:33', '2026-02-23 04:46:33'),
(2631, 38, 197, 348, 'c', '2026-02-23 04:46:34', '2026-02-23 04:46:34'),
(2632, 38, 197, 349, 'a', '2026-02-23 04:46:34', '2026-02-23 04:46:34'),
(2633, 38, 197, 350, 'c', '2026-02-23 04:46:35', '2026-02-23 04:46:35'),
(2634, 38, 197, 351, 'd', '2026-02-23 04:46:35', '2026-02-23 04:46:35'),
(2635, 38, 197, 352, 'b', '2026-02-23 04:46:36', '2026-02-23 04:46:36'),
(2636, 38, 197, 353, 'a', '2026-02-23 04:46:36', '2026-02-23 04:46:36'),
(2637, 38, 197, 354, 'b', '2026-02-23 04:46:37', '2026-02-23 04:46:37'),
(2638, 38, 197, 355, 'a', '2026-02-23 04:46:37', '2026-02-23 04:46:37'),
(2639, 38, 197, 356, 'b', '2026-02-23 04:46:37', '2026-02-23 04:46:37'),
(2640, 38, 197, 357, 'a', '2026-02-23 04:46:38', '2026-02-23 04:46:38'),
(2641, 38, 197, 358, 'b', '2026-02-23 04:46:38', '2026-02-23 04:46:38'),
(2642, 38, 197, 359, 'a', '2026-02-23 04:46:39', '2026-02-23 04:46:39'),
(2643, 38, 197, 360, 'b', '2026-02-23 04:46:39', '2026-02-23 04:46:39'),
(2644, 38, 197, 361, 'a', '2026-02-23 04:46:40', '2026-02-23 04:46:40'),
(2645, 38, 197, 362, 'a', '2026-02-23 04:46:40', '2026-02-23 04:46:40'),
(2646, 38, 197, 363, 'a', '2026-02-23 04:46:40', '2026-02-23 04:46:40'),
(2647, 38, 197, 364, 'a', '2026-02-23 04:46:40', '2026-02-23 04:46:40'),
(2648, 38, 197, 365, 'a', '2026-02-23 04:46:41', '2026-02-23 04:46:41'),
(2649, 38, 197, 366, 'b', '2026-02-23 04:46:41', '2026-02-23 04:46:41'),
(2650, 38, 197, 367, 'a', '2026-02-23 04:46:41', '2026-02-23 04:46:41'),
(2651, 38, 197, 368, 'b', '2026-02-23 04:46:42', '2026-02-23 04:46:42'),
(2652, 38, 197, 369, 'a', '2026-02-23 04:46:42', '2026-02-23 04:46:42'),
(2653, 38, 197, 370, 'b', '2026-02-23 04:46:43', '2026-02-23 04:46:43'),
(2654, 38, 197, 371, 'c', '2026-02-23 04:46:43', '2026-02-23 04:46:43'),
(2655, 38, 197, 372, 'd', '2026-02-23 04:46:43', '2026-02-23 04:46:43'),
(2656, 38, 197, 373, 'e', '2026-02-23 04:46:44', '2026-02-23 04:46:44'),
(2657, 38, 197, 374, 'd', '2026-02-23 04:46:45', '2026-02-23 04:46:45'),
(2658, 38, 197, 375, 'b', '2026-02-23 04:46:45', '2026-02-23 04:46:45'),
(2659, 38, 197, 376, 'b', '2026-02-23 04:46:45', '2026-02-23 04:46:45'),
(2660, 38, 197, 377, 'c', '2026-02-23 04:46:46', '2026-02-23 04:46:46'),
(2661, 38, 197, 378, 'd', '2026-02-23 04:46:46', '2026-02-23 04:46:46'),
(2662, 38, 197, 379, 'c', '2026-02-23 04:46:47', '2026-02-23 04:46:47'),
(2663, 38, 197, 380, 'b', '2026-02-23 04:46:47', '2026-02-23 04:46:47'),
(2664, 38, 197, 381, 'a', '2026-02-23 04:46:47', '2026-02-23 04:46:47'),
(2665, 38, 197, 382, 'c', '2026-02-23 04:46:48', '2026-02-23 04:46:48'),
(2666, 38, 197, 383, 'd', '2026-02-23 04:46:48', '2026-02-23 04:46:48'),
(2667, 38, 197, 384, 'e', '2026-02-23 04:46:49', '2026-02-23 04:46:49'),
(2668, 38, 197, 385, 'c', '2026-02-23 04:46:49', '2026-02-23 04:46:49'),
(2669, 38, 197, 386, 'b', '2026-02-23 04:46:50', '2026-02-23 04:46:50'),
(2670, 38, 197, 387, 'd', '2026-02-23 04:46:51', '2026-02-23 04:46:51'),
(2671, 38, 197, 388, 'c', '2026-02-23 04:46:51', '2026-02-23 04:46:51'),
(2672, 38, 197, 389, 'a', '2026-02-23 04:46:58', '2026-02-23 04:46:58'),
(2673, 38, 197, 390, 'c', '2026-02-23 04:47:02', '2026-02-23 04:47:02'),
(2674, 38, 197, 391, 'b', '2026-02-23 04:47:07', '2026-02-23 04:47:07'),
(2675, 38, 197, 392, 'a', '2026-02-23 04:48:35', '2026-02-23 04:48:35'),
(2676, 38, 197, 393, 'a', '2026-02-23 04:48:40', '2026-02-23 04:48:40'),
(2677, 38, 197, 394, 'a', '2026-02-23 04:49:07', '2026-02-23 04:49:07'),
(2678, 38, 197, 395, 'a', '2026-02-23 04:49:51', '2026-02-23 04:49:51'),
(2679, 38, 197, 396, 'c', '2026-02-23 04:50:10', '2026-02-23 04:50:10'),
(2680, 38, 197, 397, 'b', '2026-02-23 04:50:30', '2026-02-23 04:50:30'),
(2681, 38, 197, 398, 'd', '2026-02-23 04:50:38', '2026-02-23 04:50:38');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `terman_respuestas_profesor`
--

CREATE TABLE `terman_respuestas_profesor` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `profesor_id` bigint(20) UNSIGNED NOT NULL,
  `test_id` bigint(20) UNSIGNED NOT NULL,
  `pregunta_id` bigint(20) UNSIGNED NOT NULL,
  `respuesta` varchar(10) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `terman_respuestas_profesor`
--

INSERT INTO `terman_respuestas_profesor` (`id`, `profesor_id`, `test_id`, `pregunta_id`, `respuesta`, `created_at`, `updated_at`) VALUES
(520, 16, 5, 226, 'a', '2026-02-12 04:58:33', '2026-02-12 04:58:33'),
(521, 16, 5, 227, 'b', '2026-02-12 04:58:34', '2026-02-12 04:58:34'),
(522, 16, 5, 228, 'c', '2026-02-12 04:58:34', '2026-02-12 04:58:34'),
(523, 16, 5, 229, 'd', '2026-02-12 04:58:35', '2026-02-12 04:58:35'),
(524, 16, 5, 230, 'a', '2026-02-12 04:59:54', '2026-02-12 04:59:54'),
(525, 16, 5, 231, 'b', '2026-02-12 04:59:55', '2026-02-12 04:59:55'),
(526, 16, 5, 232, 'c', '2026-02-12 04:59:55', '2026-02-12 04:59:55'),
(527, 16, 5, 233, 'd', '2026-02-12 04:59:56', '2026-02-12 04:59:56'),
(528, 16, 5, 234, 'd', '2026-02-12 05:00:12', '2026-02-12 05:00:12'),
(529, 16, 5, 235, 'c', '2026-02-12 05:00:13', '2026-02-12 05:00:13'),
(530, 16, 5, 236, 'b', '2026-02-12 05:00:14', '2026-02-12 05:00:14'),
(531, 16, 5, 237, 'a', '2026-02-12 05:00:15', '2026-02-12 05:00:15'),
(532, 16, 5, 238, 'a', '2026-02-12 05:00:16', '2026-02-12 05:00:16'),
(533, 16, 5, 239, 'b', '2026-02-12 05:00:17', '2026-02-12 05:00:17'),
(534, 16, 5, 240, 'c', '2026-02-12 05:00:18', '2026-02-12 05:00:18'),
(535, 16, 5, 241, 'd', '2026-02-12 05:00:18', '2026-02-12 05:00:18'),
(536, 16, 5, 242, 'a', '2026-02-12 05:00:20', '2026-02-12 05:00:20'),
(537, 16, 5, 243, 'c', '2026-02-12 05:00:20', '2026-02-12 05:00:20'),
(538, 16, 5, 244, 'b', '2026-02-12 05:00:21', '2026-02-12 05:00:21'),
(539, 16, 5, 245, 'a', '2026-02-12 05:00:21', '2026-02-12 05:00:21'),
(540, 16, 5, 246, 'b', '2026-02-12 05:00:22', '2026-02-12 05:00:22'),
(541, 16, 5, 247, 'c', '2026-02-12 05:00:22', '2026-02-12 05:00:22'),
(542, 16, 5, 248, 'b', '2026-02-12 05:00:23', '2026-02-12 05:00:23'),
(543, 16, 5, 249, 'a', '2026-02-12 05:00:23', '2026-02-12 05:00:23'),
(544, 16, 5, 250, 'b', '2026-02-12 05:00:24', '2026-02-12 05:00:24'),
(545, 16, 5, 251, 'c', '2026-02-12 05:00:24', '2026-02-12 05:00:24'),
(546, 16, 5, 252, 'b', '2026-02-12 05:00:25', '2026-02-12 05:00:25'),
(547, 16, 5, 253, 'i', '2026-02-12 05:00:26', '2026-02-12 05:00:26'),
(548, 16, 5, 254, 'o', '2026-02-12 05:00:26', '2026-02-12 05:00:26'),
(549, 16, 5, 255, 'i', '2026-02-12 05:00:27', '2026-02-12 05:00:27'),
(550, 16, 5, 256, 'o', '2026-02-12 05:00:27', '2026-02-12 05:00:27'),
(551, 16, 5, 257, 'i', '2026-02-12 05:00:27', '2026-02-12 05:00:27'),
(552, 16, 5, 258, 'o', '2026-02-12 05:00:28', '2026-02-12 05:00:28'),
(553, 16, 5, 259, 'i', '2026-02-12 05:00:28', '2026-02-12 05:00:28'),
(554, 16, 5, 260, 'o', '2026-02-12 05:00:29', '2026-02-12 05:00:29'),
(555, 16, 5, 261, 'i', '2026-02-12 05:00:29', '2026-02-12 05:00:29'),
(556, 16, 5, 262, 'o', '2026-02-12 05:00:29', '2026-02-12 05:00:29'),
(557, 16, 5, 263, 'i', '2026-02-12 05:00:30', '2026-02-12 05:00:30'),
(558, 16, 5, 264, 'o', '2026-02-12 05:00:30', '2026-02-12 05:00:30'),
(559, 16, 5, 265, 'i', '2026-02-12 05:00:31', '2026-02-12 05:00:31'),
(560, 16, 5, 266, 'o', '2026-02-12 05:00:31', '2026-02-12 05:00:31'),
(561, 16, 5, 267, 'i', '2026-02-12 05:00:31', '2026-02-12 05:00:31'),
(562, 16, 5, 268, 'o', '2026-02-12 05:00:32', '2026-02-12 05:00:32'),
(563, 16, 5, 269, 'i', '2026-02-12 05:00:32', '2026-02-12 05:00:32'),
(564, 16, 5, 270, 'o', '2026-02-12 05:00:33', '2026-02-12 05:00:33'),
(565, 16, 5, 271, 'o', '2026-02-12 05:00:33', '2026-02-12 05:00:33'),
(566, 16, 5, 272, 'o', '2026-02-12 05:00:33', '2026-02-12 05:00:33'),
(567, 16, 5, 273, 'o', '2026-02-12 05:00:34', '2026-02-12 05:00:34'),
(568, 16, 5, 274, 'o', '2026-02-12 05:00:34', '2026-02-12 05:00:34'),
(569, 16, 5, 275, 'i', '2026-02-12 05:00:35', '2026-02-12 05:00:35'),
(570, 16, 5, 276, 'o', '2026-02-12 05:00:35', '2026-02-12 05:00:35'),
(571, 16, 5, 277, 'i', '2026-02-12 05:00:36', '2026-02-12 05:00:36'),
(572, 16, 5, 278, 'o', '2026-02-12 05:00:36', '2026-02-12 05:00:36'),
(573, 16, 5, 279, 'i', '2026-02-12 05:00:36', '2026-02-12 05:00:36'),
(574, 16, 5, 280, 'o', '2026-02-12 05:00:37', '2026-02-12 05:00:37'),
(575, 16, 5, 281, 'i', '2026-02-12 05:04:34', '2026-02-12 05:04:34'),
(576, 16, 5, 282, 'o', '2026-02-12 05:04:35', '2026-02-12 05:04:35'),
(577, 16, 5, 283, 'a,b', '2026-02-12 05:04:37', '2026-02-12 05:04:37'),
(578, 16, 5, 284, 'c,d', '2026-02-12 05:04:38', '2026-02-12 05:04:38'),
(579, 16, 5, 285, 'b,c', '2026-02-12 05:04:39', '2026-02-12 05:04:39'),
(580, 16, 5, 286, 'c,d', '2026-02-12 05:04:40', '2026-02-12 05:04:40'),
(581, 16, 5, 287, 'b,c', '2026-02-12 05:04:41', '2026-02-12 05:04:41'),
(582, 16, 5, 288, 'c,d', '2026-02-12 05:04:42', '2026-02-12 05:04:42'),
(583, 16, 5, 289, 'b,c', '2026-02-12 05:04:43', '2026-02-12 05:04:43'),
(584, 16, 5, 290, 'c,d', '2026-02-12 05:04:44', '2026-02-12 05:04:44'),
(585, 16, 5, 291, 'b,c', '2026-02-12 05:04:45', '2026-02-12 05:04:45'),
(586, 16, 5, 292, 'b,d', '2026-02-12 05:04:46', '2026-02-12 05:04:46'),
(587, 16, 5, 293, 'a,d', '2026-02-12 05:04:48', '2026-02-12 05:04:48'),
(588, 16, 5, 294, 'd,e', '2026-02-12 05:04:58', '2026-02-12 05:04:58'),
(589, 16, 5, 295, 'b,c', '2026-02-12 05:04:59', '2026-02-12 05:04:59'),
(590, 16, 5, 296, 'c,d', '2026-02-12 05:05:00', '2026-02-12 05:05:00'),
(591, 16, 5, 297, 'b,c', '2026-02-12 05:05:01', '2026-02-12 05:05:01'),
(592, 16, 5, 298, 'a,b', '2026-02-12 05:05:02', '2026-02-12 05:05:02'),
(593, 16, 5, 299, 'a,b', '2026-02-12 05:05:11', '2026-02-12 05:05:11'),
(594, 16, 5, 300, 'd,e', '2026-02-12 05:05:16', '2026-02-12 05:05:16'),
(595, 16, 5, 301, 'b', '2026-02-12 05:05:19', '2026-02-12 05:05:19'),
(596, 16, 5, 302, 'c', '2026-02-12 05:05:19', '2026-02-12 05:05:19'),
(597, 16, 5, 303, 'b', '2026-02-12 05:05:20', '2026-02-12 05:05:20'),
(598, 16, 5, 304, 'd', '2026-02-12 05:05:20', '2026-02-12 05:05:20'),
(599, 16, 5, 305, 'b', '2026-02-12 05:05:21', '2026-02-12 05:05:21'),
(600, 16, 5, 306, 'c', '2026-02-12 05:05:22', '2026-02-12 05:05:22'),
(601, 16, 5, 307, 'a', '2026-02-12 05:05:22', '2026-02-12 05:05:22'),
(602, 16, 5, 308, 'a', '2026-02-12 05:05:23', '2026-02-12 05:05:23'),
(603, 16, 5, 309, 'd', '2026-02-12 05:05:24', '2026-02-12 05:05:24'),
(604, 16, 5, 310, 'c', '2026-02-12 05:05:25', '2026-02-12 05:05:25'),
(605, 16, 5, 311, 'b', '2026-02-12 05:05:25', '2026-02-12 05:05:25'),
(606, 16, 5, 312, 'a', '2026-02-12 05:05:26', '2026-02-12 05:05:26'),
(607, 16, 5, 313, 'b', '2026-02-12 05:05:27', '2026-02-12 05:05:27'),
(608, 16, 5, 314, 'a', '2026-02-12 05:05:27', '2026-02-12 05:05:27'),
(609, 16, 5, 315, 'b', '2026-02-12 05:05:28', '2026-02-12 05:05:28'),
(610, 16, 5, 316, 'a', '2026-02-12 05:05:28', '2026-02-12 05:05:28'),
(611, 16, 5, 317, 'b', '2026-02-12 05:05:28', '2026-02-12 05:05:28'),
(612, 16, 5, 318, 'a', '2026-02-12 05:05:29', '2026-02-12 05:05:29'),
(613, 16, 5, 319, 'b', '2026-02-12 05:05:29', '2026-02-12 05:05:29'),
(614, 16, 5, 320, 'a', '2026-02-12 05:05:30', '2026-02-12 05:05:30'),
(615, 16, 5, 321, 'b', '2026-02-12 05:05:30', '2026-02-12 05:05:30'),
(616, 16, 5, 322, 'a', '2026-02-12 05:05:30', '2026-02-12 05:05:30'),
(617, 16, 5, 323, 'b', '2026-02-12 05:05:31', '2026-02-12 05:05:31'),
(618, 16, 5, 324, 'a', '2026-02-12 05:05:32', '2026-02-12 05:05:32'),
(619, 16, 5, 325, 'b', '2026-02-12 05:05:32', '2026-02-12 05:05:32'),
(620, 16, 5, 326, 'a', '2026-02-12 05:05:32', '2026-02-12 05:05:32'),
(621, 16, 5, 327, 'b', '2026-02-12 05:05:33', '2026-02-12 05:05:33'),
(622, 16, 5, 328, 'a', '2026-02-12 05:05:33', '2026-02-12 05:05:33'),
(623, 16, 5, 329, 'a', '2026-02-12 05:05:34', '2026-02-12 05:05:34'),
(624, 16, 5, 330, 'a', '2026-02-12 05:05:34', '2026-02-12 05:05:34'),
(625, 16, 5, 331, 'b', '2026-02-12 05:05:35', '2026-02-12 05:05:35'),
(626, 16, 5, 332, 'a', '2026-02-12 05:05:35', '2026-02-12 05:05:35'),
(627, 16, 5, 333, 'b', '2026-02-12 05:05:35', '2026-02-12 05:05:35'),
(628, 16, 5, 334, 'c', '2026-02-12 05:05:36', '2026-02-12 05:05:36'),
(629, 16, 5, 335, 'b', '2026-02-12 05:05:37', '2026-02-12 05:05:37'),
(630, 16, 5, 336, 'a', '2026-02-12 05:05:37', '2026-02-12 05:05:37'),
(631, 16, 5, 337, 'b', '2026-02-12 05:05:38', '2026-02-12 05:05:38'),
(632, 16, 5, 338, 'c', '2026-02-12 05:05:38', '2026-02-12 05:05:38'),
(633, 16, 5, 339, 'b', '2026-02-12 05:05:39', '2026-02-12 05:05:39'),
(634, 16, 5, 340, 'd', '2026-02-12 05:05:39', '2026-02-12 05:05:39'),
(635, 16, 5, 341, 'c', '2026-02-12 05:05:40', '2026-02-12 05:05:40'),
(636, 16, 5, 342, 'b', '2026-02-12 05:05:40', '2026-02-12 05:05:40'),
(637, 16, 5, 343, 'c', '2026-02-12 05:05:41', '2026-02-12 05:05:41'),
(638, 16, 5, 344, 'b', '2026-02-12 05:05:41', '2026-02-12 05:05:41'),
(639, 16, 5, 345, 'c', '2026-02-12 05:05:42', '2026-02-12 05:05:42'),
(640, 16, 5, 346, 'b', '2026-02-12 05:05:42', '2026-02-12 05:05:42'),
(641, 16, 5, 347, 'd', '2026-02-12 05:05:43', '2026-02-12 05:05:43'),
(642, 16, 5, 348, 'c', '2026-02-12 05:05:43', '2026-02-12 05:05:43'),
(643, 16, 5, 349, 'b', '2026-02-12 05:05:44', '2026-02-12 05:05:44'),
(644, 16, 5, 350, 'c', '2026-02-12 05:05:44', '2026-02-12 05:05:44'),
(645, 16, 5, 351, 'd', '2026-02-12 05:05:45', '2026-02-12 05:05:45'),
(646, 16, 5, 352, 'c', '2026-02-12 05:05:45', '2026-02-12 05:05:45'),
(647, 16, 5, 353, 'b', '2026-02-12 05:05:46', '2026-02-12 05:05:46'),
(648, 16, 5, 354, 'a', '2026-02-12 05:05:47', '2026-02-12 05:05:47'),
(649, 16, 5, 355, 'b', '2026-02-12 05:05:47', '2026-02-12 05:05:47'),
(650, 16, 5, 356, 'a', '2026-02-12 05:05:48', '2026-02-12 05:05:48'),
(651, 16, 5, 357, 'b', '2026-02-12 05:05:48', '2026-02-12 05:05:48'),
(652, 16, 5, 358, 'a', '2026-02-12 05:05:48', '2026-02-12 05:05:48'),
(653, 16, 5, 359, 'b', '2026-02-12 05:05:49', '2026-02-12 05:05:49'),
(654, 16, 5, 360, 'a', '2026-02-12 05:05:49', '2026-02-12 05:05:49'),
(655, 16, 5, 361, 'b', '2026-02-12 05:05:50', '2026-02-12 05:05:50'),
(656, 16, 5, 362, 'a', '2026-02-12 05:05:50', '2026-02-12 05:05:50'),
(657, 16, 5, 363, 'b', '2026-02-12 05:05:51', '2026-02-12 05:05:51'),
(658, 16, 5, 364, 'a', '2026-02-12 05:05:51', '2026-02-12 05:05:51'),
(659, 16, 5, 365, 'b', '2026-02-12 05:05:52', '2026-02-12 05:05:52'),
(660, 16, 5, 366, 'a', '2026-02-12 05:05:52', '2026-02-12 05:05:52'),
(661, 16, 5, 367, 'b', '2026-02-12 05:05:53', '2026-02-12 05:05:53'),
(662, 16, 5, 368, 'a', '2026-02-12 05:05:53', '2026-02-12 05:05:53'),
(663, 16, 5, 369, 'b', '2026-02-12 05:05:53', '2026-02-12 05:05:53'),
(664, 16, 5, 370, 'a', '2026-02-12 05:05:54', '2026-02-12 05:05:54'),
(665, 16, 5, 371, 'b', '2026-02-12 05:05:54', '2026-02-12 05:05:54'),
(666, 16, 5, 372, 'c', '2026-02-12 05:05:55', '2026-02-12 05:05:55'),
(667, 16, 5, 373, 'd', '2026-02-12 05:05:55', '2026-02-12 05:05:55'),
(668, 16, 5, 374, 'b', '2026-02-12 05:05:56', '2026-02-12 05:05:56'),
(669, 16, 5, 375, 'c', '2026-02-12 05:05:56', '2026-02-12 05:05:56'),
(670, 16, 5, 376, 'd', '2026-02-12 05:05:57', '2026-02-12 05:05:57'),
(671, 16, 5, 377, 'b', '2026-02-12 05:05:57', '2026-02-12 05:05:57'),
(672, 16, 5, 378, 'c', '2026-02-12 05:05:58', '2026-02-12 05:05:58'),
(673, 16, 5, 379, 'd', '2026-02-12 05:05:58', '2026-02-12 05:05:58'),
(674, 16, 5, 380, 'b', '2026-02-12 05:05:59', '2026-02-12 05:05:59'),
(675, 16, 5, 381, 'c', '2026-02-12 05:05:59', '2026-02-12 05:05:59'),
(676, 16, 5, 382, 'd', '2026-02-12 05:05:59', '2026-02-12 05:05:59'),
(677, 16, 5, 383, 'c', '2026-02-12 05:06:00', '2026-02-12 05:06:00'),
(678, 16, 5, 384, 'b', '2026-02-12 05:06:00', '2026-02-12 05:06:00'),
(679, 16, 5, 385, 'c', '2026-02-12 05:06:01', '2026-02-12 05:06:01'),
(680, 16, 5, 386, 'b', '2026-02-12 05:06:01', '2026-02-12 05:06:01'),
(681, 16, 5, 387, 'c', '2026-02-12 05:06:02', '2026-02-12 05:06:02'),
(682, 16, 5, 388, 'b', '2026-02-12 05:06:03', '2026-02-12 05:06:03'),
(683, 16, 5, 389, 'a', '2026-02-12 05:06:03', '2026-02-12 05:06:03'),
(684, 16, 5, 390, 'a', '2026-02-12 05:06:04', '2026-02-12 05:06:04'),
(685, 16, 5, 391, 'a', '2026-02-12 05:06:04', '2026-02-12 05:06:04'),
(686, 16, 5, 392, 'b', '2026-02-12 05:06:04', '2026-02-12 05:06:04'),
(687, 16, 5, 393, 'a', '2026-02-12 05:06:05', '2026-02-12 05:06:05'),
(688, 16, 5, 394, 'b', '2026-02-12 05:06:06', '2026-02-12 05:06:06'),
(689, 16, 5, 395, 'a', '2026-02-12 05:06:06', '2026-02-12 05:06:06'),
(690, 16, 5, 396, 'b', '2026-02-12 05:06:07', '2026-02-12 05:06:07'),
(691, 16, 5, 397, 'a', '2026-02-12 05:06:07', '2026-02-12 05:06:07'),
(692, 16, 5, 398, 'b', '2026-02-12 05:06:08', '2026-02-12 05:06:08'),
(693, 16, 6, 226, 'b', '2026-02-23 04:01:18', '2026-02-23 04:01:18'),
(694, 16, 6, 227, 'a', '2026-02-23 04:01:21', '2026-02-23 04:01:21'),
(695, 16, 6, 228, 'd', '2026-02-23 04:01:23', '2026-02-23 04:01:23'),
(696, 16, 6, 229, 'a', '2026-02-23 04:01:25', '2026-02-23 04:01:25'),
(697, 16, 6, 230, 'b', '2026-02-23 04:01:27', '2026-02-23 04:01:27'),
(698, 16, 6, 231, 'd', '2026-02-23 04:01:30', '2026-02-23 04:01:30'),
(699, 16, 6, 232, 'c', '2026-02-23 04:01:32', '2026-02-23 04:01:32'),
(700, 16, 6, 233, 'a', '2026-02-23 04:01:34', '2026-02-23 04:01:34'),
(701, 16, 6, 234, 'c', '2026-02-23 04:01:37', '2026-02-23 04:01:37'),
(702, 16, 6, 235, 'c', '2026-02-23 04:01:46', '2026-02-23 04:01:46'),
(703, 16, 6, 236, 'c', '2026-02-23 04:01:50', '2026-02-23 04:01:50'),
(704, 16, 6, 237, 'b', '2026-02-23 04:01:53', '2026-02-23 04:01:53'),
(705, 16, 6, 238, 'b', '2026-02-23 04:02:00', '2026-02-23 04:02:00'),
(706, 16, 6, 239, 'c', '2026-02-23 04:02:05', '2026-02-23 04:02:05'),
(707, 16, 6, 240, 'a', '2026-02-23 04:02:08', '2026-02-23 04:02:08'),
(708, 16, 6, 241, 'c', '2026-02-23 04:02:10', '2026-02-23 04:02:10'),
(709, 16, 6, 242, 'c', '2026-02-23 04:02:21', '2026-02-23 04:02:21'),
(710, 16, 6, 243, 'a', '2026-02-23 04:02:21', '2026-02-23 04:02:21'),
(711, 16, 6, 244, 'b', '2026-02-23 04:02:22', '2026-02-23 04:02:22'),
(712, 16, 6, 245, 'c', '2026-02-23 04:02:27', '2026-02-23 04:02:27'),
(713, 16, 6, 246, 'c', '2026-02-23 04:02:28', '2026-02-23 04:02:28'),
(714, 16, 6, 247, 'b', '2026-02-23 04:02:29', '2026-02-23 04:02:29'),
(715, 16, 6, 248, 'c', '2026-02-23 04:02:40', '2026-02-23 04:02:40'),
(716, 16, 6, 249, 'c', '2026-02-23 04:02:41', '2026-02-23 04:02:41'),
(717, 16, 6, 250, 'b', '2026-02-23 04:02:42', '2026-02-23 04:02:42'),
(718, 16, 6, 251, 'a', '2026-02-23 04:02:47', '2026-02-23 04:02:47'),
(719, 16, 6, 252, 'b', '2026-02-23 04:02:48', '2026-02-23 04:02:48'),
(720, 16, 6, 253, 'o', '2026-02-23 04:02:57', '2026-02-23 04:02:57'),
(721, 16, 6, 254, 'i', '2026-02-23 04:02:58', '2026-02-23 04:02:58'),
(722, 16, 6, 255, 'o', '2026-02-23 04:03:02', '2026-02-23 04:03:02'),
(723, 16, 6, 256, 'o', '2026-02-23 04:03:03', '2026-02-23 04:03:03'),
(724, 16, 6, 257, 'o', '2026-02-23 04:03:03', '2026-02-23 04:03:03'),
(725, 16, 6, 258, 'o', '2026-02-23 04:03:04', '2026-02-23 04:03:04'),
(726, 16, 6, 259, 'i', '2026-02-23 04:03:05', '2026-02-23 04:03:05'),
(727, 16, 6, 260, 'i', '2026-02-23 04:03:08', '2026-02-23 04:03:08'),
(728, 16, 6, 261, 'o', '2026-02-23 04:03:11', '2026-02-23 04:03:11'),
(729, 16, 6, 262, 'i', '2026-02-23 04:03:14', '2026-02-23 04:03:14'),
(730, 16, 6, 263, 'o', '2026-02-23 04:03:18', '2026-02-23 04:03:18'),
(731, 16, 6, 264, 'o', '2026-02-23 04:03:19', '2026-02-23 04:03:19'),
(732, 16, 6, 265, 'o', '2026-02-23 04:03:20', '2026-02-23 04:03:20'),
(733, 16, 6, 266, 'i', '2026-02-23 04:03:21', '2026-02-23 04:03:21'),
(734, 16, 6, 267, 'o', '2026-02-23 04:03:26', '2026-02-23 04:03:26'),
(735, 16, 6, 268, 'o', '2026-02-23 04:03:27', '2026-02-23 04:03:27'),
(736, 16, 6, 269, 'i', '2026-02-23 04:03:27', '2026-02-23 04:03:27'),
(737, 16, 6, 270, 'o', '2026-02-23 04:03:33', '2026-02-23 04:03:33'),
(738, 16, 6, 271, 'i', '2026-02-23 04:03:34', '2026-02-23 04:03:34'),
(739, 16, 6, 272, 'o', '2026-02-23 04:03:38', '2026-02-23 04:03:38'),
(740, 16, 6, 273, 'o', '2026-02-23 04:03:39', '2026-02-23 04:03:39'),
(741, 16, 6, 274, 'o', '2026-02-23 04:03:39', '2026-02-23 04:03:39'),
(742, 16, 6, 275, 'i', '2026-02-23 04:03:40', '2026-02-23 04:03:40'),
(743, 16, 6, 276, 'i', '2026-02-23 04:03:41', '2026-02-23 04:03:41'),
(744, 16, 6, 277, 'i', '2026-02-23 04:03:52', '2026-02-23 04:03:52'),
(745, 16, 6, 278, 'o', '2026-02-23 04:03:53', '2026-02-23 04:03:53'),
(746, 16, 6, 279, 'i', '2026-02-23 04:03:59', '2026-02-23 04:03:59'),
(747, 16, 6, 280, 'i', '2026-02-23 04:04:00', '2026-02-23 04:04:00'),
(748, 16, 6, 281, 'o', '2026-02-23 04:04:02', '2026-02-23 04:04:02'),
(749, 16, 6, 282, 'i', '2026-02-23 04:04:03', '2026-02-23 04:04:03'),
(750, 16, 6, 283, 'b,e', '2026-02-23 04:04:14', '2026-02-23 04:04:14'),
(751, 16, 6, 284, 'a,c', '2026-02-23 04:04:17', '2026-02-23 04:04:17'),
(752, 16, 6, 285, 'c,d', '2026-02-23 04:04:21', '2026-02-23 04:04:21'),
(753, 16, 6, 286, 'a,c', '2026-02-23 04:04:25', '2026-02-23 04:04:25'),
(754, 16, 6, 287, 'b,e', '2026-02-23 04:04:28', '2026-02-23 04:04:28'),
(755, 16, 6, 288, 'c,e', '2026-02-23 04:04:32', '2026-02-23 04:04:32'),
(756, 16, 6, 289, 'b,e', '2026-02-23 04:04:36', '2026-02-23 04:04:36'),
(757, 16, 6, 290, 'b,e', '2026-02-23 04:04:38', '2026-02-23 04:04:38'),
(758, 16, 6, 291, 'a,b', '2026-02-23 04:04:41', '2026-02-23 04:04:41'),
(759, 16, 6, 292, 'a,c', '2026-02-23 04:04:45', '2026-02-23 04:04:45'),
(760, 16, 6, 293, 'b,c', '2026-02-23 04:04:48', '2026-02-23 04:04:48'),
(761, 16, 6, 294, 'a,b', '2026-02-23 04:04:55', '2026-02-23 04:04:55'),
(762, 16, 6, 295, 'c,e', '2026-02-23 04:04:58', '2026-02-23 04:04:58'),
(763, 16, 6, 296, 'a,d', '2026-02-23 04:05:03', '2026-02-23 04:05:03'),
(764, 16, 6, 297, 'a,b', '2026-02-23 04:05:07', '2026-02-23 04:05:07'),
(765, 16, 6, 298, 'b,e', '2026-02-23 04:05:11', '2026-02-23 04:05:11'),
(766, 16, 6, 299, 'a,b', '2026-02-23 04:05:15', '2026-02-23 04:05:15'),
(767, 16, 6, 300, 'c,d', '2026-02-23 04:05:20', '2026-02-23 04:05:20'),
(768, 16, 6, 301, 'b', '2026-02-23 04:05:24', '2026-02-23 04:05:24'),
(769, 16, 6, 302, 'b', '2026-02-23 04:05:26', '2026-02-23 04:05:26'),
(770, 16, 6, 303, 'c', '2026-02-23 04:05:29', '2026-02-23 04:05:29'),
(771, 16, 6, 304, 'a', '2026-02-23 04:05:32', '2026-02-23 04:05:32'),
(772, 16, 6, 305, 'd', '2026-02-23 04:05:35', '2026-02-23 04:05:35'),
(773, 16, 6, 306, 'b', '2026-02-23 04:05:39', '2026-02-23 04:05:39'),
(774, 16, 6, 307, 'd', '2026-02-23 04:05:43', '2026-02-23 04:05:43'),
(775, 16, 6, 308, 'a', '2026-02-23 04:05:48', '2026-02-23 04:05:48'),
(776, 16, 6, 309, 'b', '2026-02-23 04:05:51', '2026-02-23 04:05:51'),
(777, 16, 6, 310, 'd', '2026-02-23 04:05:58', '2026-02-23 04:05:58'),
(778, 16, 6, 311, 'a', '2026-02-23 04:06:06', '2026-02-23 04:06:06'),
(779, 16, 6, 312, 'd', '2026-02-23 04:06:09', '2026-02-23 04:06:09'),
(780, 16, 6, 313, 'a', '2026-02-23 04:06:18', '2026-02-23 04:06:18'),
(781, 16, 6, 314, 'b', '2026-02-23 04:06:19', '2026-02-23 04:06:19'),
(782, 16, 6, 315, 'b', '2026-02-23 04:06:20', '2026-02-23 04:06:20'),
(783, 16, 6, 316, 'a', '2026-02-23 04:06:21', '2026-02-23 04:06:21'),
(784, 16, 6, 317, 'a', '2026-02-23 04:06:22', '2026-02-23 04:06:22'),
(785, 16, 6, 318, 'b', '2026-02-23 04:06:26', '2026-02-23 04:06:26'),
(786, 16, 6, 319, 'b', '2026-02-23 04:06:26', '2026-02-23 04:06:26'),
(787, 16, 6, 320, 'b', '2026-02-23 04:06:28', '2026-02-23 04:06:28'),
(788, 16, 6, 321, 'a', '2026-02-23 04:06:29', '2026-02-23 04:06:29'),
(789, 16, 6, 322, 'a', '2026-02-23 04:06:33', '2026-02-23 04:06:33'),
(790, 16, 6, 323, 'b', '2026-02-23 04:06:36', '2026-02-23 04:06:36'),
(791, 16, 6, 324, 'b', '2026-02-23 04:06:37', '2026-02-23 04:06:37'),
(792, 16, 6, 325, 'b', '2026-02-23 04:06:38', '2026-02-23 04:06:38'),
(793, 16, 6, 326, 'a', '2026-02-23 04:06:39', '2026-02-23 04:06:39'),
(794, 16, 6, 327, 'b', '2026-02-23 04:06:43', '2026-02-23 04:06:43'),
(795, 16, 6, 328, 'b', '2026-02-23 04:06:43', '2026-02-23 04:06:43'),
(796, 16, 6, 329, 'a', '2026-02-23 04:06:44', '2026-02-23 04:06:44'),
(797, 16, 6, 330, 'b', '2026-02-23 04:06:48', '2026-02-23 04:06:48'),
(798, 16, 6, 331, 'a', '2026-02-23 04:06:49', '2026-02-23 04:06:49'),
(799, 16, 6, 332, 'a', '2026-02-23 04:06:50', '2026-02-23 04:06:50'),
(800, 16, 6, 333, 'a', '2026-02-23 04:06:56', '2026-02-23 04:06:56'),
(801, 16, 6, 334, 'a', '2026-02-23 04:06:59', '2026-02-23 04:06:59'),
(802, 16, 6, 335, 'c', '2026-02-23 04:07:02', '2026-02-23 04:07:02'),
(803, 16, 6, 336, 'b', '2026-02-23 04:07:02', '2026-02-23 04:07:02'),
(804, 16, 6, 337, 'b', '2026-02-23 04:07:06', '2026-02-23 04:07:06'),
(805, 16, 6, 338, 'd', '2026-02-23 04:07:06', '2026-02-23 04:07:06'),
(806, 16, 6, 339, 'c', '2026-02-23 04:07:11', '2026-02-23 04:07:11'),
(807, 16, 6, 340, 'a', '2026-02-23 04:07:12', '2026-02-23 04:07:12'),
(808, 16, 6, 341, 'a', '2026-02-23 04:07:15', '2026-02-23 04:07:15'),
(809, 16, 6, 342, 'd', '2026-02-23 04:07:16', '2026-02-23 04:07:16'),
(810, 16, 6, 343, 'b', '2026-02-23 04:07:20', '2026-02-23 04:07:20'),
(811, 16, 6, 344, 'c', '2026-02-23 04:07:21', '2026-02-23 04:07:21'),
(812, 16, 6, 345, 'b', '2026-02-23 04:07:24', '2026-02-23 04:07:24'),
(813, 16, 6, 346, 'c', '2026-02-23 04:07:25', '2026-02-23 04:07:25'),
(814, 16, 6, 347, 'b', '2026-02-23 04:07:28', '2026-02-23 04:07:28'),
(815, 16, 6, 348, 'c', '2026-02-23 04:07:29', '2026-02-23 04:07:29'),
(816, 16, 6, 349, 'b', '2026-02-23 04:07:36', '2026-02-23 04:07:36'),
(817, 16, 6, 350, 'c', '2026-02-23 04:07:37', '2026-02-23 04:07:37'),
(818, 16, 6, 351, 'c', '2026-02-23 04:07:40', '2026-02-23 04:07:40'),
(819, 16, 6, 352, 'd', '2026-02-23 04:07:41', '2026-02-23 04:07:41'),
(820, 16, 6, 353, 'a', '2026-02-23 04:07:52', '2026-02-23 04:07:52'),
(821, 16, 6, 354, 'b', '2026-02-23 04:07:53', '2026-02-23 04:07:53'),
(822, 16, 6, 355, 'a', '2026-02-23 04:07:56', '2026-02-23 04:07:56'),
(823, 16, 6, 356, 'a', '2026-02-23 04:07:57', '2026-02-23 04:07:57'),
(824, 16, 6, 357, 'a', '2026-02-23 04:07:57', '2026-02-23 04:07:57'),
(825, 16, 6, 358, 'b', '2026-02-23 04:08:02', '2026-02-23 04:08:02'),
(826, 16, 6, 359, 'b', '2026-02-23 04:08:03', '2026-02-23 04:08:03'),
(827, 16, 6, 360, 'a', '2026-02-23 04:08:04', '2026-02-23 04:08:04'),
(828, 16, 6, 361, 'a', '2026-02-23 04:08:04', '2026-02-23 04:08:04'),
(829, 16, 6, 362, 'b', '2026-02-23 04:08:11', '2026-02-23 04:08:11'),
(830, 16, 6, 363, 'b', '2026-02-23 04:08:11', '2026-02-23 04:08:11'),
(831, 16, 6, 364, 'b', '2026-02-23 04:08:12', '2026-02-23 04:08:12'),
(832, 16, 6, 365, 'a', '2026-02-23 04:08:16', '2026-02-23 04:08:16'),
(833, 16, 6, 366, 'a', '2026-02-23 04:08:17', '2026-02-23 04:08:17'),
(834, 16, 6, 367, 'a', '2026-02-23 04:08:18', '2026-02-23 04:08:18'),
(835, 16, 6, 368, 'a', '2026-02-23 04:08:19', '2026-02-23 04:08:19'),
(836, 16, 6, 369, 'b', '2026-02-23 04:08:21', '2026-02-23 04:08:21'),
(837, 16, 6, 370, 'd', '2026-02-23 04:08:28', '2026-02-23 04:08:28'),
(838, 16, 6, 371, 'e', '2026-02-23 04:08:29', '2026-02-23 04:08:29'),
(839, 16, 6, 372, 'c', '2026-02-23 04:08:32', '2026-02-23 04:08:32'),
(840, 16, 6, 373, 'a', '2026-02-23 04:08:33', '2026-02-23 04:08:33'),
(841, 16, 6, 374, 'c', '2026-02-23 04:08:37', '2026-02-23 04:08:37'),
(842, 16, 6, 375, 'd', '2026-02-23 04:08:38', '2026-02-23 04:08:38'),
(843, 16, 6, 376, 'e', '2026-02-23 04:08:40', '2026-02-23 04:08:40'),
(844, 16, 6, 377, 'a', '2026-02-23 04:08:41', '2026-02-23 04:08:41'),
(845, 16, 6, 378, 'd', '2026-02-23 04:08:44', '2026-02-23 04:08:44'),
(846, 16, 6, 379, 'c', '2026-02-23 04:08:45', '2026-02-23 04:08:45'),
(847, 16, 6, 380, 'e', '2026-02-23 04:08:49', '2026-02-23 04:08:49'),
(848, 16, 6, 381, 'e', '2026-02-23 04:08:49', '2026-02-23 04:08:49'),
(849, 16, 6, 382, 'a', '2026-02-23 04:08:53', '2026-02-23 04:08:53'),
(850, 16, 6, 383, 'e', '2026-02-23 04:08:54', '2026-02-23 04:08:54'),
(851, 16, 6, 384, 'e', '2026-02-23 04:08:59', '2026-02-23 04:08:59'),
(852, 16, 6, 385, 'a', '2026-02-23 04:09:00', '2026-02-23 04:09:00'),
(853, 16, 6, 386, 'd', '2026-02-23 04:09:05', '2026-02-23 04:09:05'),
(854, 16, 6, 387, 'e', '2026-02-23 04:09:07', '2026-02-23 04:09:07'),
(855, 16, 6, 388, 'a', '2026-02-23 04:10:41', '2026-02-23 04:10:41'),
(856, 16, 6, 389, 'a', '2026-02-23 04:12:38', '2026-02-23 04:12:38'),
(857, 16, 6, 390, 'c', '2026-02-23 04:12:43', '2026-02-23 04:12:43'),
(858, 16, 6, 391, 'c', '2026-02-23 04:12:44', '2026-02-23 04:12:44'),
(859, 16, 6, 392, 'd', '2026-02-23 04:12:51', '2026-02-23 04:12:51'),
(860, 16, 6, 393, 'b', '2026-02-23 04:12:52', '2026-02-23 04:12:52'),
(861, 16, 6, 394, 'a', '2026-02-23 04:12:58', '2026-02-23 04:12:58'),
(862, 16, 6, 395, 'a', '2026-02-23 04:12:59', '2026-02-23 04:12:59'),
(863, 16, 6, 396, 'c', '2026-02-23 04:13:14', '2026-02-23 04:13:14'),
(864, 16, 6, 397, 'b', '2026-02-23 04:13:18', '2026-02-23 04:13:18'),
(865, 16, 6, 398, 'd', '2026-02-23 04:13:26', '2026-02-23 04:13:26'),
(866, 16, 7, 226, 'a', '2026-02-23 05:11:30', '2026-02-23 05:11:30'),
(867, 16, 7, 227, 'c', '2026-02-23 05:11:30', '2026-02-23 05:11:30'),
(868, 16, 7, 228, 'b', '2026-02-23 05:11:31', '2026-02-23 05:11:31'),
(869, 16, 7, 229, 'a', '2026-02-23 05:11:32', '2026-02-23 05:11:32'),
(870, 16, 7, 230, 'b', '2026-02-23 05:11:32', '2026-02-23 05:11:32'),
(871, 16, 7, 231, 'c', '2026-02-23 05:11:33', '2026-02-23 05:11:33'),
(872, 16, 7, 232, 'd', '2026-02-23 05:11:33', '2026-02-23 05:11:33'),
(873, 16, 7, 233, 'd', '2026-02-23 05:11:34', '2026-02-23 05:11:34'),
(874, 16, 7, 234, 'c', '2026-02-23 05:11:34', '2026-02-23 05:11:34'),
(875, 16, 7, 235, 'b', '2026-02-23 05:11:34', '2026-02-23 05:11:34'),
(876, 16, 7, 236, 'a', '2026-02-23 05:11:35', '2026-02-23 05:11:35'),
(877, 16, 7, 237, 'b', '2026-02-23 05:11:35', '2026-02-23 05:11:35'),
(878, 16, 7, 238, 'c', '2026-02-23 05:11:36', '2026-02-23 05:11:36'),
(879, 16, 7, 239, 'd', '2026-02-23 05:11:36', '2026-02-23 05:11:36'),
(880, 16, 7, 240, 'c', '2026-02-23 05:11:37', '2026-02-23 05:11:37'),
(881, 16, 7, 241, 'b', '2026-02-23 05:11:37', '2026-02-23 05:11:37'),
(882, 16, 7, 242, 'a', '2026-02-23 05:11:38', '2026-02-23 05:11:38'),
(883, 16, 7, 243, 'b', '2026-02-23 05:11:38', '2026-02-23 05:11:39'),
(884, 16, 7, 245, 'c', '2026-02-23 05:11:39', '2026-02-23 05:11:39'),
(885, 16, 7, 246, 'b', '2026-02-23 05:11:39', '2026-02-23 05:11:39'),
(886, 16, 7, 247, 'a', '2026-02-23 05:11:40', '2026-02-23 05:11:40'),
(887, 16, 7, 248, 'b', '2026-02-23 05:11:41', '2026-02-23 05:11:41'),
(888, 16, 7, 249, 'c', '2026-02-23 05:11:41', '2026-02-23 05:11:41'),
(889, 16, 7, 250, 'c', '2026-02-23 05:11:42', '2026-02-23 05:11:42'),
(890, 16, 7, 251, 'a', '2026-02-23 05:11:43', '2026-02-23 05:11:43'),
(891, 16, 7, 252, 'b', '2026-02-23 05:11:43', '2026-02-23 05:11:43'),
(892, 16, 7, 253, 'o', '2026-02-23 05:11:44', '2026-02-23 05:11:44'),
(893, 16, 7, 254, 'i', '2026-02-23 05:11:45', '2026-02-23 05:11:45'),
(894, 16, 7, 255, 'o', '2026-02-23 05:11:45', '2026-02-23 05:11:45'),
(895, 16, 7, 256, 'i', '2026-02-23 05:11:45', '2026-02-23 05:11:45'),
(896, 16, 7, 257, 'o', '2026-02-23 05:11:46', '2026-02-23 05:11:46'),
(897, 16, 7, 258, 'i', '2026-02-23 05:11:46', '2026-02-23 05:11:46'),
(898, 16, 7, 259, 'o', '2026-02-23 05:11:47', '2026-02-23 05:11:47'),
(899, 16, 7, 260, 'i', '2026-02-23 05:11:47', '2026-02-23 05:11:47'),
(900, 16, 7, 261, 'o', '2026-02-23 05:11:47', '2026-02-23 05:11:47'),
(901, 16, 7, 262, 'i', '2026-02-23 05:11:48', '2026-02-23 05:11:48'),
(902, 16, 7, 263, 'o', '2026-02-23 05:11:48', '2026-02-23 05:11:48'),
(903, 16, 7, 264, 'i', '2026-02-23 05:11:49', '2026-02-23 05:11:49'),
(904, 16, 7, 265, 'o', '2026-02-23 05:11:49', '2026-02-23 05:11:49'),
(905, 16, 7, 266, 'i', '2026-02-23 05:11:49', '2026-02-23 05:11:49'),
(906, 16, 7, 267, 'o', '2026-02-23 05:11:50', '2026-02-23 05:11:50'),
(907, 16, 7, 268, 'i', '2026-02-23 05:11:50', '2026-02-23 05:11:50'),
(908, 16, 7, 269, 'o', '2026-02-23 05:11:50', '2026-02-23 05:11:50'),
(909, 16, 7, 270, 'i', '2026-02-23 05:11:51', '2026-02-23 05:11:51'),
(910, 16, 7, 271, 'o', '2026-02-23 05:11:51', '2026-02-23 05:11:51'),
(911, 16, 7, 272, 'i', '2026-02-23 05:11:52', '2026-02-23 05:11:52'),
(912, 16, 7, 273, 'o', '2026-02-23 05:11:52', '2026-02-23 05:11:52'),
(913, 16, 7, 274, 'o', '2026-02-23 05:11:53', '2026-02-23 05:11:53'),
(914, 16, 7, 276, 'i', '2026-02-23 05:11:53', '2026-02-23 05:11:53'),
(915, 16, 7, 277, 'o', '2026-02-23 05:11:54', '2026-02-23 05:11:54'),
(916, 16, 7, 278, 'i', '2026-02-23 05:11:54', '2026-02-23 05:11:54'),
(917, 16, 7, 279, 'o', '2026-02-23 05:11:55', '2026-02-23 05:11:55'),
(918, 16, 7, 280, 'i', '2026-02-23 05:11:55', '2026-02-23 05:11:55'),
(919, 16, 7, 281, 'o', '2026-02-23 05:11:56', '2026-02-23 05:11:56'),
(920, 16, 7, 282, 'i', '2026-02-23 05:11:56', '2026-02-23 05:11:56'),
(921, 16, 7, 283, 'b,c', '2026-02-23 05:11:58', '2026-02-23 05:11:58'),
(922, 16, 7, 284, 'b,d', '2026-02-23 05:11:59', '2026-02-23 05:11:59'),
(923, 16, 7, 285, 'a,c', '2026-02-23 05:12:01', '2026-02-23 05:12:01'),
(924, 16, 7, 286, 'c,d', '2026-02-23 05:12:02', '2026-02-23 05:12:02'),
(925, 16, 7, 287, 'b,c', '2026-02-23 05:12:03', '2026-02-23 05:12:03'),
(926, 16, 7, 288, 'b,d', '2026-02-23 05:12:04', '2026-02-23 05:12:04'),
(927, 16, 7, 289, 'a,d', '2026-02-23 05:12:05', '2026-02-23 05:12:05'),
(928, 16, 7, 290, 'b,c', '2026-02-23 05:12:06', '2026-02-23 05:12:06'),
(929, 16, 7, 291, 'a,b', '2026-02-23 05:12:07', '2026-02-23 05:12:07'),
(930, 16, 7, 292, 'b,c', '2026-02-23 05:12:08', '2026-02-23 05:12:08'),
(931, 16, 7, 293, 'b,c', '2026-02-23 05:12:09', '2026-02-23 05:12:09'),
(932, 16, 7, 294, 'b,c', '2026-02-23 05:12:10', '2026-02-23 05:12:10'),
(933, 16, 7, 295, 'd,e', '2026-02-23 05:12:11', '2026-02-23 05:12:11'),
(934, 16, 7, 296, 'c,d', '2026-02-23 05:12:12', '2026-02-23 05:12:12'),
(935, 16, 7, 297, 'b,c', '2026-02-23 05:12:12', '2026-02-23 05:12:12'),
(936, 16, 7, 298, 'c,d', '2026-02-23 05:12:13', '2026-02-23 05:12:13'),
(937, 16, 7, 299, 'a,b', '2026-02-23 05:12:16', '2026-02-23 05:12:16'),
(938, 16, 7, 300, 'c,d', '2026-02-23 05:12:17', '2026-02-23 05:12:17'),
(939, 16, 7, 301, 'c', '2026-02-23 05:12:17', '2026-02-23 05:12:17'),
(940, 16, 7, 302, 'b', '2026-02-23 05:12:18', '2026-02-23 05:12:18'),
(941, 16, 7, 303, 'a', '2026-02-23 05:12:19', '2026-02-23 05:12:19'),
(942, 16, 7, 304, 'b', '2026-02-23 05:12:19', '2026-02-23 05:12:19'),
(943, 16, 7, 305, 'd', '2026-02-23 05:12:20', '2026-02-23 05:12:20'),
(944, 16, 7, 306, 'c', '2026-02-23 05:12:20', '2026-02-23 05:12:20'),
(945, 16, 7, 307, 'a', '2026-02-23 05:12:21', '2026-02-23 05:12:21'),
(946, 16, 7, 308, 'b', '2026-02-23 05:12:21', '2026-02-23 05:12:21'),
(947, 16, 7, 309, 'c', '2026-02-23 05:12:22', '2026-02-23 05:12:22'),
(948, 16, 7, 310, 'd', '2026-02-23 05:12:22', '2026-02-23 05:12:22'),
(949, 16, 7, 311, 'c', '2026-02-23 05:12:23', '2026-02-23 05:12:23'),
(950, 16, 7, 312, 'b', '2026-02-23 05:12:23', '2026-02-23 05:12:23'),
(951, 16, 7, 313, 'b', '2026-02-23 05:12:24', '2026-02-23 05:12:24'),
(952, 16, 7, 314, 'a', '2026-02-23 05:12:24', '2026-02-23 05:12:24'),
(953, 16, 7, 315, 'b', '2026-02-23 05:12:25', '2026-02-23 05:12:25'),
(954, 16, 7, 316, 'a', '2026-02-23 05:12:25', '2026-02-23 05:12:25'),
(955, 16, 7, 317, 'b', '2026-02-23 05:12:26', '2026-02-23 05:12:26'),
(956, 16, 7, 318, 'a', '2026-02-23 05:12:26', '2026-02-23 05:12:26'),
(957, 16, 7, 319, 'b', '2026-02-23 05:12:27', '2026-02-23 05:12:27'),
(958, 16, 7, 320, 'a', '2026-02-23 05:12:27', '2026-02-23 05:12:27'),
(959, 16, 7, 321, 'b', '2026-02-23 05:12:28', '2026-02-23 05:12:28'),
(960, 16, 7, 322, 'b', '2026-02-23 05:12:28', '2026-02-23 05:12:28'),
(961, 16, 7, 323, 'b', '2026-02-23 05:12:29', '2026-02-23 05:12:29'),
(962, 16, 7, 324, 'a', '2026-02-23 05:12:29', '2026-02-23 05:12:29'),
(963, 16, 7, 325, 'a', '2026-02-23 05:12:29', '2026-02-23 05:12:29'),
(964, 16, 7, 326, 'b', '2026-02-23 05:12:30', '2026-02-23 05:12:30'),
(965, 16, 7, 327, 'a', '2026-02-23 05:12:30', '2026-02-23 05:12:30'),
(966, 16, 7, 328, 'a', '2026-02-23 05:12:31', '2026-02-23 05:12:31'),
(967, 16, 7, 329, 'a', '2026-02-23 05:12:31', '2026-02-23 05:12:31'),
(968, 16, 7, 330, 'a', '2026-02-23 05:12:32', '2026-02-23 05:12:32'),
(969, 16, 7, 331, 'b', '2026-02-23 05:12:32', '2026-02-23 05:12:32'),
(970, 16, 7, 332, 'b', '2026-02-23 05:12:32', '2026-02-23 05:12:32'),
(971, 16, 7, 333, 'c', '2026-02-23 05:12:33', '2026-02-23 05:12:33'),
(972, 16, 7, 334, 'b', '2026-02-23 05:12:34', '2026-02-23 05:12:34'),
(973, 16, 7, 335, 'a', '2026-02-23 05:12:34', '2026-02-23 05:12:34'),
(974, 16, 7, 336, 'c', '2026-02-23 05:12:34', '2026-02-23 05:12:34'),
(975, 16, 7, 337, 'd', '2026-02-23 05:12:35', '2026-02-23 05:12:35'),
(976, 16, 7, 338, 'c', '2026-02-23 05:12:35', '2026-02-23 05:12:35'),
(977, 16, 7, 339, 'b', '2026-02-23 05:12:36', '2026-02-23 05:12:36'),
(978, 16, 7, 340, 'a', '2026-02-23 05:12:36', '2026-02-23 05:12:36'),
(979, 16, 7, 341, 'c', '2026-02-23 05:12:37', '2026-02-23 05:12:37'),
(980, 16, 7, 342, 'd', '2026-02-23 05:12:37', '2026-02-23 05:12:37'),
(981, 16, 7, 343, 'c', '2026-02-23 05:12:38', '2026-02-23 05:12:38'),
(982, 16, 7, 344, 'c', '2026-02-23 05:12:38', '2026-02-23 05:12:38'),
(983, 16, 7, 345, 'a', '2026-02-23 05:12:39', '2026-02-23 05:12:39'),
(984, 16, 7, 346, 'b', '2026-02-23 05:12:39', '2026-02-23 05:12:39'),
(985, 16, 7, 347, 'c', '2026-02-23 05:12:39', '2026-02-23 05:12:39'),
(986, 16, 7, 348, 'b', '2026-02-23 05:12:40', '2026-02-23 05:12:40'),
(987, 16, 7, 349, 'd', '2026-02-23 05:12:40', '2026-02-23 05:12:40'),
(988, 16, 7, 350, 'd', '2026-02-23 05:12:42', '2026-02-23 05:12:42'),
(989, 16, 7, 351, 'c', '2026-02-23 05:12:42', '2026-02-23 05:12:42'),
(990, 16, 7, 352, 'a', '2026-02-23 05:12:43', '2026-02-23 05:12:43'),
(991, 16, 7, 353, 'a', '2026-02-23 05:12:44', '2026-02-23 05:12:44'),
(992, 16, 7, 354, 'b', '2026-02-23 05:12:44', '2026-02-23 05:12:44'),
(993, 16, 7, 355, 'a', '2026-02-23 05:12:45', '2026-02-23 05:12:45'),
(994, 16, 7, 356, 'b', '2026-02-23 05:12:46', '2026-02-23 05:12:46'),
(995, 16, 7, 357, 'a', '2026-02-23 05:12:47', '2026-02-23 05:12:47'),
(996, 16, 7, 358, 'b', '2026-02-23 05:12:48', '2026-02-23 05:12:48'),
(997, 16, 7, 359, 'a', '2026-02-23 05:12:48', '2026-02-23 05:12:48'),
(998, 16, 7, 360, 'b', '2026-02-23 05:12:49', '2026-02-23 05:12:49'),
(999, 16, 7, 361, 'a', '2026-02-23 05:12:49', '2026-02-23 05:12:49'),
(1000, 16, 7, 362, 'b', '2026-02-23 05:12:50', '2026-02-23 05:12:50'),
(1001, 16, 7, 363, 'a', '2026-02-23 05:12:50', '2026-02-23 05:12:50'),
(1002, 16, 7, 364, 'b', '2026-02-23 05:12:50', '2026-02-23 05:12:50'),
(1003, 16, 7, 365, 'a', '2026-02-23 05:12:51', '2026-02-23 05:12:51'),
(1004, 16, 7, 366, 'b', '2026-02-23 05:12:51', '2026-02-23 05:12:51'),
(1005, 16, 7, 367, 'a', '2026-02-23 05:12:52', '2026-02-23 05:12:52'),
(1006, 16, 7, 368, 'b', '2026-02-23 05:12:52', '2026-02-23 05:12:52'),
(1007, 16, 7, 369, 'a', '2026-02-23 05:12:53', '2026-02-23 05:12:53'),
(1008, 16, 7, 370, 'c', '2026-02-23 05:12:53', '2026-02-23 05:12:53'),
(1009, 16, 7, 371, 'd', '2026-02-23 05:12:54', '2026-02-23 05:12:54'),
(1010, 16, 7, 372, 'c', '2026-02-23 05:12:55', '2026-02-23 05:12:55'),
(1011, 16, 7, 373, 'd', '2026-02-23 05:12:55', '2026-02-23 05:12:55'),
(1012, 16, 7, 374, 'c', '2026-02-23 05:12:56', '2026-02-23 05:12:56'),
(1013, 16, 7, 375, 'd', '2026-02-23 05:12:56', '2026-02-23 05:12:56'),
(1014, 16, 7, 376, 'c', '2026-02-23 05:12:57', '2026-02-23 05:12:57'),
(1015, 16, 7, 377, 'd', '2026-02-23 05:12:57', '2026-02-23 05:12:57'),
(1016, 16, 7, 378, 'c', '2026-02-23 05:12:58', '2026-02-23 05:12:58'),
(1017, 16, 7, 379, 'c', '2026-02-23 05:12:58', '2026-02-23 05:12:58'),
(1018, 16, 7, 380, 'b', '2026-02-23 05:12:59', '2026-02-23 05:12:59'),
(1019, 16, 7, 381, 'd', '2026-02-23 05:12:59', '2026-02-23 05:12:59'),
(1020, 16, 7, 382, 'c', '2026-02-23 05:13:00', '2026-02-23 05:13:00'),
(1021, 16, 7, 383, 'b', '2026-02-23 05:13:01', '2026-02-23 05:13:01'),
(1022, 16, 7, 384, 'd', '2026-02-23 05:13:01', '2026-02-23 05:13:01'),
(1023, 16, 7, 385, 'b', '2026-02-23 05:13:02', '2026-02-23 05:13:02'),
(1024, 16, 7, 386, 'd', '2026-02-23 05:13:02', '2026-02-23 05:13:02'),
(1025, 16, 7, 387, 'b', '2026-02-23 05:13:03', '2026-02-23 05:13:03'),
(1026, 16, 7, 388, 'd', '2026-02-23 05:13:03', '2026-02-23 05:13:03'),
(1027, 16, 7, 389, 'b', '2026-02-23 05:13:04', '2026-02-23 05:13:04'),
(1028, 16, 7, 390, 'c', '2026-02-23 05:13:04', '2026-02-23 05:13:04'),
(1029, 16, 7, 391, 'b', '2026-02-23 05:13:05', '2026-02-23 05:13:05'),
(1030, 16, 7, 392, 'c', '2026-02-23 05:13:05', '2026-02-23 05:13:05'),
(1031, 16, 7, 393, 'b', '2026-02-23 05:13:06', '2026-02-23 05:13:06'),
(1032, 16, 7, 394, 'a', '2026-02-23 05:13:06', '2026-02-23 05:13:06'),
(1033, 16, 7, 395, 'b', '2026-02-23 05:13:07', '2026-02-23 05:13:07'),
(1034, 16, 7, 396, 'a', '2026-02-23 05:13:08', '2026-02-23 05:13:08'),
(1035, 16, 7, 397, 'c', '2026-02-23 05:13:08', '2026-02-23 05:13:08'),
(1036, 16, 7, 398, 'a', '2026-02-23 05:13:09', '2026-02-23 05:13:09'),
(1037, 16, 7, 244, NULL, '2026-02-23 05:13:10', '2026-02-23 05:13:10'),
(1038, 16, 7, 275, NULL, '2026-02-23 05:13:10', '2026-02-23 05:13:10');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `terman_tests`
--

CREATE TABLE `terman_tests` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `duracion_minutos` int(11) NOT NULL DEFAULT 40,
  `alumno_id` bigint(20) UNSIGNED DEFAULT NULL,
  `started_at` timestamp NULL DEFAULT NULL,
  `finished_at` timestamp NULL DEFAULT NULL,
  `tiempo_total_minutos` int(11) NOT NULL DEFAULT 40,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `test_asignado_id` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `terman_tests`
--

INSERT INTO `terman_tests` (`id`, `nombre`, `descripcion`, `duracion_minutos`, `alumno_id`, `started_at`, `finished_at`, `tiempo_total_minutos`, `created_at`, `updated_at`, `test_asignado_id`) VALUES
(1, 'CUESTIONARIO DE INTELIGENCIA TERMAN-MERRIL', 'Cuestionario psicométrico dividido en 10 series.', 40, NULL, NULL, NULL, 40, '2025-12-03 10:52:40', '2025-12-03 10:52:40', NULL),
(2, 'CUESTIONARIO DE INTELIGENCIA TERMAN-MERRIL', 'Cuestionario psicométrico dividido en 10 series.', 40, NULL, NULL, NULL, 40, '2025-12-03 11:02:50', '2025-12-03 11:02:50', NULL),
(3, 'CUESTIONARIO DE INTELIGENCIA TERMAN-MERRIL', 'Cuestionario psicométrico dividido en 10 series.', 40, NULL, NULL, NULL, 40, '2025-12-03 11:05:03', '2025-12-03 11:05:03', NULL),
(4, 'CUESTIONARIO DE INTELIGENCIA TERMAN-MERRIL', 'Cuestionario psicométrico dividido en 10 series.', 40, NULL, NULL, NULL, 40, '2025-12-03 11:05:14', '2025-12-03 11:05:14', NULL),
(5, 'CUESTIONARIO DE INTELIGENCIA TERMAN-MERRIL', 'Cuestionario psicométrico dividido en 10 series.', 40, NULL, NULL, NULL, 40, '2025-12-03 11:05:46', '2025-12-03 11:05:46', NULL),
(6, 'CUESTIONARIO DE INTELIGENCIA TERMAN-MERRIL', 'Cuestionario psicométrico dividido en 10 series.', 40, NULL, NULL, NULL, 40, '2025-12-03 11:06:13', '2025-12-03 11:06:13', NULL),
(7, 'CUESTIONARIO DE INTELIGENCIA TERMAN-MERRIL', 'Cuestionario psicométrico dividido en 10 series.', 40, NULL, NULL, NULL, 40, '2025-12-03 11:08:23', '2025-12-03 11:08:23', NULL),
(8, 'CUESTIONARIO DE INTELIGENCIA TERMAN-MERRIL', 'Cuestionario psicométrico dividido en 10 series.', 40, NULL, NULL, NULL, 40, '2025-12-03 11:10:55', '2025-12-03 11:10:55', NULL),
(9, 'CUESTIONARIO DE INTELIGENCIA TERMAN-MERRIL', 'Cuestionario psicométrico dividido en 10 series.', 40, NULL, NULL, NULL, 40, '2025-12-03 11:22:43', '2025-12-03 11:22:43', NULL),
(10, 'CUESTIONARIO DE INTELIGENCIA TERMAN-MERRIL', 'Cuestionario psicométrico dividido en 10 series.', 40, NULL, NULL, NULL, 40, '2025-12-03 11:27:22', '2025-12-03 11:27:22', NULL),
(11, 'CUESTIONARIO DE INTELIGENCIA TERMAN-MERRIL', 'Cuestionario psicométrico dividido en 10 series.', 40, NULL, NULL, NULL, 40, '2025-12-03 12:09:15', '2025-12-03 12:09:15', NULL),
(35, 'Test Terman', 'Evaluación de aptitud intelectual', 40, 197, '2026-02-10 06:04:04', '2026-02-10 06:07:04', 40, '2026-02-10 06:04:04', '2026-02-10 06:07:04', NULL),
(36, 'Test Terman', 'Evaluación de aptitud intelectual', 40, 197, '2026-02-20 10:01:09', '2026-02-20 10:08:39', 40, '2026-02-20 10:01:09', '2026-02-20 10:08:39', NULL),
(37, 'Test Terman', 'Evaluación de aptitud intelectual', 40, 197, '2026-02-23 03:05:31', '2026-02-23 03:14:32', 40, '2026-02-23 03:05:31', '2026-02-23 03:14:32', NULL),
(38, 'Test Terman', 'Evaluación de aptitud intelectual', 40, 197, '2026-02-23 04:45:27', '2026-02-23 04:50:41', 40, '2026-02-23 04:45:27', '2026-02-23 04:50:41', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `terman_test_profesor`
--

CREATE TABLE `terman_test_profesor` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `profesor_id` bigint(20) UNSIGNED NOT NULL,
  `test_asignado_id` bigint(20) UNSIGNED NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `descripcion` varchar(255) NOT NULL,
  `started_at` timestamp NULL DEFAULT NULL,
  `finished_at` timestamp NULL DEFAULT NULL,
  `tiempo_total_minutos` int(11) DEFAULT 40,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `terman_test_profesor`
--

INSERT INTO `terman_test_profesor` (`id`, `profesor_id`, `test_asignado_id`, `nombre`, `descripcion`, `started_at`, `finished_at`, `tiempo_total_minutos`, `created_at`, `updated_at`) VALUES
(5, 16, 22, 'Test Terman', 'Evaluación de aptitud intelectual', '2026-02-12 04:58:13', '2026-02-12 05:06:09', 40, '2026-02-12 04:58:13', '2026-02-12 05:06:09'),
(6, 16, 22, 'Test Terman', 'Evaluación de aptitud intelectual', '2026-02-23 03:59:55', '2026-02-23 04:13:27', 40, '2026-02-23 03:59:55', '2026-02-23 04:13:27'),
(7, 16, 22, 'Test Terman', 'Evaluación de aptitud intelectual', '2026-02-23 05:11:24', '2026-02-23 05:13:10', 40, '2026-02-23 05:11:25', '2026-02-23 05:13:10');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tmms24_preguntas`
--

CREATE TABLE `tmms24_preguntas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `numero` int(10) UNSIGNED NOT NULL,
  `texto` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `tmms24_preguntas`
--

INSERT INTO `tmms24_preguntas` (`id`, `numero`, `texto`, `created_at`, `updated_at`) VALUES
(1, 1, 'Presto mucha atención a los sentimientos.', '2025-12-01 23:59:58', '2025-12-01 23:59:58'),
(2, 2, 'Normalmente me preocupo mucho por lo que siento.', '2025-12-01 23:59:58', '2025-12-01 23:59:58'),
(3, 3, 'Normalmente dedico tiempo a pensar en mis emociones.', '2025-12-01 23:59:58', '2025-12-01 23:59:58'),
(4, 4, 'Pienso que merece la pena prestar atención a mis emociones y estado de ánimo.', '2025-12-01 23:59:58', '2025-12-01 23:59:58'),
(5, 5, 'Dejo que mis sentimientos afecten a mis pensamientos.', '2025-12-01 23:59:58', '2025-12-01 23:59:58'),
(6, 6, 'Pienso en mi estado de ánimo constantemente.', '2025-12-01 23:59:58', '2025-12-01 23:59:58'),
(7, 7, 'A menudo pienso en mis sentimientos.', '2025-12-01 23:59:58', '2025-12-01 23:59:58'),
(8, 8, 'Presto mucha atención a cómo me siento.', '2025-12-01 23:59:58', '2025-12-01 23:59:58'),
(9, 9, 'Tengo claros mis sentimientos.', '2025-12-01 23:59:58', '2025-12-01 23:59:58'),
(10, 10, 'Frecuentemente puedo definir mis sentimientos.', '2025-12-01 23:59:58', '2025-12-01 23:59:58'),
(11, 11, 'Casi siempre sé cómo me siento.', '2025-12-01 23:59:58', '2025-12-01 23:59:58'),
(12, 12, 'Normalmente conozco mis sentimientos sobre las personas.', '2025-12-01 23:59:58', '2025-12-01 23:59:58'),
(13, 13, 'A menudo me doy cuenta de mis sentimientos en diferentes situaciones.', '2025-12-01 23:59:58', '2025-12-01 23:59:58'),
(14, 14, 'Siempre puedo decir cómo me siento.', '2025-12-01 23:59:58', '2025-12-01 23:59:58'),
(15, 15, 'A veces puedo decir cuáles son mis emociones.', '2025-12-01 23:59:58', '2025-12-01 23:59:58'),
(16, 16, 'Puedo llegar a comprender mis sentimientos.', '2025-12-01 23:59:58', '2025-12-01 23:59:58'),
(17, 17, 'Aunque a veces me siento triste, suelo tener una visión optimista.', '2025-12-01 23:59:58', '2025-12-01 23:59:58'),
(18, 18, 'Aunque me sienta mal, procuro pensar en cosas agradables.', '2025-12-01 23:59:58', '2025-12-01 23:59:58'),
(19, 19, 'Cuando estoy triste, pienso en todos los placeres de la vida.', '2025-12-01 23:59:58', '2025-12-01 23:59:58'),
(20, 20, 'Intento tener pensamientos positivos aunque me sienta mal.', '2025-12-01 23:59:58', '2025-12-01 23:59:58'),
(21, 21, 'Si doy demasiadas vueltas a las cosas, complicándolas, trato de calmarme.', '2025-12-01 23:59:58', '2025-12-01 23:59:58'),
(22, 22, 'Me preocupo por tener un buen estado de ánimo.', '2025-12-01 23:59:58', '2025-12-01 23:59:58'),
(23, 23, 'Tengo mucha energía cuando me siento feliz.', '2025-12-01 23:59:58', '2025-12-01 23:59:58'),
(24, 24, 'Cuando estoy enfadado intento cambiar mi estado de ánimo.', '2025-12-01 23:59:58', '2025-12-01 23:59:58');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tmms24_respuestas`
--

CREATE TABLE `tmms24_respuestas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `alumno_id` bigint(20) UNSIGNED NOT NULL,
  `test_asignado_id` bigint(20) UNSIGNED DEFAULT NULL,
  `pregunta_numero` int(10) UNSIGNED NOT NULL,
  `respuesta` tinyint(4) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `tmms24_respuestas`
--

INSERT INTO `tmms24_respuestas` (`id`, `alumno_id`, `test_asignado_id`, `pregunta_numero`, `respuesta`, `created_at`, `updated_at`) VALUES
(529, 195, 466, 1, 2, '2026-02-06 01:54:08', '2026-02-06 01:54:08'),
(530, 195, 466, 2, 3, '2026-02-06 01:54:09', '2026-02-06 01:54:09'),
(531, 195, 466, 3, 4, '2026-02-06 01:54:10', '2026-02-06 01:54:10'),
(532, 195, 466, 4, 2, '2026-02-06 01:54:11', '2026-02-06 01:54:11'),
(533, 195, 466, 5, 1, '2026-02-06 01:54:12', '2026-02-06 01:54:12'),
(534, 195, 466, 6, 4, '2026-02-06 01:54:13', '2026-02-06 01:54:13'),
(535, 195, 466, 7, 5, '2026-02-06 01:54:13', '2026-02-06 01:54:13'),
(536, 195, 466, 8, 3, '2026-02-06 01:54:14', '2026-02-06 01:54:14'),
(537, 195, 466, 9, 2, '2026-02-06 01:54:15', '2026-02-06 01:54:15'),
(538, 195, 466, 10, 1, '2026-02-06 01:54:16', '2026-02-06 01:54:16'),
(539, 195, 466, 11, 4, '2026-02-06 01:54:16', '2026-02-06 01:54:16'),
(540, 195, 466, 12, 3, '2026-02-06 01:54:17', '2026-02-06 01:54:17'),
(541, 195, 466, 13, 2, '2026-02-06 01:54:18', '2026-02-06 01:54:18'),
(542, 195, 466, 14, 1, '2026-02-06 01:54:18', '2026-02-06 01:54:18'),
(543, 195, 466, 15, 3, '2026-02-06 01:54:19', '2026-02-06 01:54:19'),
(544, 195, 466, 16, 4, '2026-02-06 01:54:20', '2026-02-06 01:54:20'),
(545, 195, 466, 17, 2, '2026-02-06 01:54:21', '2026-02-06 01:54:21'),
(546, 195, 466, 18, 4, '2026-02-06 01:54:22', '2026-02-06 01:54:22'),
(547, 195, 466, 19, 5, '2026-02-06 01:54:22', '2026-02-06 01:54:22'),
(548, 195, 466, 20, 2, '2026-02-06 01:54:23', '2026-02-06 01:54:23'),
(549, 195, 466, 21, 3, '2026-02-06 01:54:24', '2026-02-06 01:54:24'),
(550, 195, 466, 22, 4, '2026-02-06 01:54:25', '2026-02-06 01:54:25'),
(551, 195, 466, 23, 5, '2026-02-06 01:54:26', '2026-02-06 01:54:26'),
(552, 195, 466, 24, 2, '2026-02-06 01:54:27', '2026-02-06 01:54:27'),
(553, 197, 468, 1, 1, '2026-02-07 05:02:54', '2026-02-07 05:02:54'),
(554, 197, 468, 2, 2, '2026-02-07 05:02:55', '2026-02-07 05:02:55'),
(555, 197, 468, 3, 3, '2026-02-07 05:02:55', '2026-02-07 05:02:55'),
(556, 197, 468, 4, 4, '2026-02-07 05:02:56', '2026-02-07 05:02:56'),
(557, 197, 468, 5, 5, '2026-02-07 05:02:57', '2026-02-07 05:02:57'),
(558, 197, 468, 6, 3, '2026-02-07 05:02:58', '2026-02-07 05:02:58'),
(559, 197, 468, 7, 2, '2026-02-07 05:02:58', '2026-02-07 05:02:58'),
(560, 197, 468, 8, 1, '2026-02-07 05:02:59', '2026-02-07 05:02:59'),
(561, 197, 468, 9, 3, '2026-02-07 05:03:00', '2026-02-07 05:03:00'),
(562, 197, 468, 10, 2, '2026-02-07 05:03:01', '2026-02-07 05:03:01'),
(563, 197, 468, 11, 4, '2026-02-07 05:03:01', '2026-02-07 05:03:01'),
(564, 197, 468, 12, 3, '2026-02-07 05:03:02', '2026-02-07 05:03:02'),
(565, 197, 468, 13, 2, '2026-02-07 05:03:03', '2026-02-07 05:03:03'),
(566, 197, 468, 14, 1, '2026-02-07 05:03:04', '2026-02-07 05:03:04'),
(567, 197, 468, 15, 3, '2026-02-07 05:03:04', '2026-02-07 05:03:04'),
(568, 197, 468, 16, 2, '2026-02-07 05:03:05', '2026-02-07 05:03:05'),
(569, 197, 468, 17, 4, '2026-02-07 05:03:06', '2026-02-07 05:03:06'),
(570, 197, 468, 18, 3, '2026-02-07 05:03:07', '2026-02-07 05:03:07'),
(571, 197, 468, 19, 2, '2026-02-07 05:03:08', '2026-02-07 05:03:08'),
(572, 197, 468, 20, 1, '2026-02-07 05:03:08', '2026-02-07 05:03:08'),
(573, 197, 468, 21, 3, '2026-02-07 05:03:09', '2026-02-07 05:03:09'),
(574, 197, 468, 22, 4, '2026-02-07 05:03:10', '2026-02-07 05:03:10'),
(575, 197, 468, 23, 5, '2026-02-07 05:03:11', '2026-02-07 05:03:11'),
(576, 197, 468, 24, 3, '2026-02-07 05:03:11', '2026-02-07 05:03:11'),
(577, 197, 470, 1, 3, '2026-02-07 20:24:34', '2026-02-07 20:24:34'),
(578, 197, 470, 2, 2, '2026-02-07 20:24:36', '2026-02-07 20:24:36'),
(579, 197, 470, 3, 4, '2026-02-07 20:24:37', '2026-02-07 20:24:37'),
(580, 197, 470, 4, 5, '2026-02-07 20:24:38', '2026-02-07 20:24:38'),
(581, 197, 470, 5, 2, '2026-02-07 20:24:39', '2026-02-07 20:24:39'),
(582, 197, 470, 6, 4, '2026-02-07 20:24:40', '2026-02-07 20:24:40'),
(583, 197, 470, 7, 2, '2026-02-07 20:24:41', '2026-02-07 20:24:41'),
(584, 197, 470, 8, 1, '2026-02-07 20:24:43', '2026-02-07 20:24:43'),
(585, 197, 470, 9, 4, '2026-02-07 20:24:44', '2026-02-07 20:24:44'),
(586, 197, 470, 10, 5, '2026-02-07 20:24:45', '2026-02-07 20:24:45'),
(587, 197, 470, 11, 3, '2026-02-07 20:24:46', '2026-02-07 20:24:46'),
(588, 197, 470, 12, 2, '2026-02-07 20:24:46', '2026-02-07 20:24:46'),
(589, 197, 470, 13, 4, '2026-02-07 20:24:47', '2026-02-07 20:24:47'),
(590, 197, 470, 14, 2, '2026-02-07 20:24:48', '2026-02-07 20:24:48'),
(591, 197, 470, 15, 5, '2026-02-07 20:24:50', '2026-02-07 20:24:50'),
(592, 197, 470, 16, 3, '2026-02-07 20:24:51', '2026-02-07 20:24:51'),
(593, 197, 470, 17, 2, '2026-02-07 20:24:51', '2026-02-07 20:24:51'),
(594, 197, 470, 18, 1, '2026-02-07 20:24:52', '2026-02-07 20:24:52'),
(595, 197, 470, 19, 4, '2026-02-07 20:24:53', '2026-02-07 20:24:53'),
(596, 197, 470, 20, 2, '2026-02-07 20:24:55', '2026-02-07 20:24:55'),
(597, 197, 470, 21, 3, '2026-02-07 20:24:56', '2026-02-07 20:24:56'),
(598, 197, 470, 22, 4, '2026-02-07 20:24:56', '2026-02-07 20:24:56'),
(599, 197, 470, 23, 2, '2026-02-07 20:24:57', '2026-02-07 20:24:57'),
(600, 197, 470, 24, 4, '2026-02-07 20:24:58', '2026-02-07 20:24:58'),
(601, 197, 470, 1, 2, '2026-02-07 20:27:42', '2026-02-07 20:27:42'),
(602, 197, 470, 2, 2, '2026-02-07 20:27:43', '2026-02-07 20:27:43'),
(603, 197, 470, 3, 3, '2026-02-07 20:27:44', '2026-02-07 20:27:44'),
(604, 197, 470, 4, 2, '2026-02-07 20:27:44', '2026-02-07 20:27:44'),
(605, 197, 470, 5, 5, '2026-02-07 20:27:45', '2026-02-07 20:27:45'),
(606, 197, 470, 6, 4, '2026-02-07 20:27:46', '2026-02-07 20:27:46'),
(607, 197, 470, 7, 3, '2026-02-07 20:27:47', '2026-02-07 20:27:47'),
(608, 197, 470, 8, 4, '2026-02-07 20:27:48', '2026-02-07 20:27:48'),
(609, 197, 470, 9, 2, '2026-02-07 20:27:49', '2026-02-07 20:27:49'),
(610, 197, 470, 10, 4, '2026-02-07 20:27:50', '2026-02-07 20:27:50'),
(611, 197, 470, 11, 2, '2026-02-07 20:27:51', '2026-02-07 20:27:51'),
(612, 197, 470, 12, 1, '2026-02-07 20:27:51', '2026-02-07 20:27:51'),
(613, 197, 470, 13, 4, '2026-02-07 20:27:52', '2026-02-07 20:27:52'),
(614, 197, 470, 14, 4, '2026-02-07 20:27:53', '2026-02-07 20:27:53'),
(615, 197, 470, 15, 2, '2026-02-07 20:27:54', '2026-02-07 20:27:54'),
(616, 197, 470, 16, 4, '2026-02-07 20:27:55', '2026-02-07 20:27:55'),
(617, 197, 470, 17, 4, '2026-02-07 20:27:56', '2026-02-07 20:27:56'),
(618, 197, 470, 18, 2, '2026-02-07 20:27:57', '2026-02-07 20:27:57'),
(619, 197, 470, 19, 3, '2026-02-07 20:27:58', '2026-02-07 20:27:58'),
(620, 197, 470, 20, 4, '2026-02-07 20:27:59', '2026-02-07 20:27:59'),
(621, 197, 470, 21, 1, '2026-02-07 20:28:00', '2026-02-07 20:28:00'),
(622, 197, 470, 22, 4, '2026-02-07 20:28:01', '2026-02-07 20:28:01'),
(623, 197, 470, 23, 3, '2026-02-07 20:28:02', '2026-02-07 20:28:02'),
(624, 197, 470, 24, 2, '2026-02-07 20:28:03', '2026-02-07 20:28:03'),
(625, 191, 447, 1, 3, '2026-02-07 20:35:21', '2026-02-07 20:35:21'),
(626, 191, 447, 2, 4, '2026-02-07 20:35:22', '2026-02-07 20:35:22'),
(627, 191, 447, 3, 3, '2026-02-07 20:35:24', '2026-02-07 20:35:24'),
(628, 191, 447, 4, 2, '2026-02-07 20:35:25', '2026-02-07 20:35:25'),
(629, 191, 447, 5, 4, '2026-02-07 20:35:26', '2026-02-07 20:35:26'),
(630, 191, 447, 6, 2, '2026-02-07 20:35:27', '2026-02-07 20:35:27'),
(631, 191, 447, 7, 5, '2026-02-07 20:35:28', '2026-02-07 20:35:28'),
(632, 191, 447, 8, 1, '2026-02-07 20:35:29', '2026-02-07 20:35:29'),
(633, 191, 447, 9, 3, '2026-02-07 20:35:30', '2026-02-07 20:35:30'),
(634, 191, 447, 10, 4, '2026-02-07 20:35:31', '2026-02-07 20:35:31'),
(635, 191, 447, 11, 2, '2026-02-07 20:35:32', '2026-02-07 20:35:32'),
(636, 191, 447, 12, 5, '2026-02-07 20:35:33', '2026-02-07 20:35:33'),
(637, 191, 447, 13, 1, '2026-02-07 20:35:34', '2026-02-07 20:35:34'),
(638, 191, 447, 14, 3, '2026-02-07 20:35:35', '2026-02-07 20:35:35'),
(639, 191, 447, 15, 4, '2026-02-07 20:35:36', '2026-02-07 20:35:36'),
(640, 191, 447, 16, 2, '2026-02-07 20:35:37', '2026-02-07 20:35:37'),
(641, 191, 447, 17, 5, '2026-02-07 20:35:39', '2026-02-07 20:35:39'),
(642, 191, 447, 18, 3, '2026-02-07 20:35:40', '2026-02-07 20:35:40'),
(643, 191, 447, 19, 1, '2026-02-07 20:35:41', '2026-02-07 20:35:41'),
(644, 191, 447, 20, 3, '2026-02-07 20:35:43', '2026-02-07 20:35:43'),
(645, 191, 447, 21, 4, '2026-02-07 20:35:44', '2026-02-07 20:35:44'),
(646, 191, 447, 22, 5, '2026-02-07 20:35:45', '2026-02-07 20:35:45'),
(647, 191, 447, 23, 3, '2026-02-07 20:35:46', '2026-02-07 20:35:46'),
(648, 191, 447, 24, 2, '2026-02-07 20:35:47', '2026-02-07 20:35:47'),
(649, 197, 470, 1, 1, '2026-02-10 06:11:53', '2026-02-10 06:11:53'),
(650, 197, 470, 2, 3, '2026-02-10 06:11:55', '2026-02-10 06:11:55'),
(651, 197, 470, 3, 2, '2026-02-10 06:11:55', '2026-02-10 06:11:55'),
(652, 197, 470, 4, 4, '2026-02-10 06:11:56', '2026-02-10 06:11:56'),
(653, 197, 470, 5, 3, '2026-02-10 06:11:57', '2026-02-10 06:11:57'),
(654, 197, 470, 6, 1, '2026-02-10 06:11:57', '2026-02-10 06:11:57'),
(655, 197, 470, 7, 2, '2026-02-10 06:11:58', '2026-02-10 06:11:58'),
(656, 197, 470, 8, 3, '2026-02-10 06:11:59', '2026-02-10 06:11:59'),
(657, 197, 470, 9, 4, '2026-02-10 06:11:59', '2026-02-10 06:11:59'),
(658, 197, 470, 10, 5, '2026-02-10 06:12:00', '2026-02-10 06:12:00'),
(659, 197, 470, 11, 3, '2026-02-10 06:12:01', '2026-02-10 06:12:01'),
(660, 197, 470, 12, 2, '2026-02-10 06:12:02', '2026-02-10 06:12:02'),
(661, 197, 470, 13, 1, '2026-02-10 06:12:02', '2026-02-10 06:12:02'),
(662, 197, 470, 14, 3, '2026-02-10 06:12:03', '2026-02-10 06:12:03'),
(663, 197, 470, 15, 4, '2026-02-10 06:12:04', '2026-02-10 06:12:04'),
(664, 197, 470, 16, 2, '2026-02-10 06:12:05', '2026-02-10 06:12:05'),
(665, 197, 470, 17, 3, '2026-02-10 06:12:06', '2026-02-10 06:12:06'),
(666, 197, 470, 18, 4, '2026-02-10 06:12:07', '2026-02-10 06:12:07'),
(667, 197, 470, 19, 5, '2026-02-10 06:12:07', '2026-02-10 06:12:07'),
(668, 197, 470, 20, 3, '2026-02-10 06:12:08', '2026-02-10 06:12:08'),
(669, 197, 470, 21, 2, '2026-02-10 06:12:08', '2026-02-10 06:12:08'),
(670, 197, 470, 22, 1, '2026-02-10 06:12:10', '2026-02-10 06:12:10'),
(671, 197, 470, 23, 2, '2026-02-10 06:12:11', '2026-02-10 06:12:11'),
(672, 197, 470, 24, 3, '2026-02-10 06:12:11', '2026-02-10 06:12:11'),
(673, 197, 470, 1, 1, '2026-02-23 04:40:43', '2026-02-23 04:40:43'),
(674, 197, 470, 2, 2, '2026-02-23 04:40:44', '2026-02-23 04:40:44'),
(675, 197, 470, 3, 2, '2026-02-23 04:40:44', '2026-02-23 04:40:44'),
(676, 197, 470, 4, 3, '2026-02-23 04:40:45', '2026-02-23 04:40:45'),
(677, 197, 470, 5, 5, '2026-02-23 04:40:46', '2026-02-23 04:40:46'),
(678, 197, 470, 6, 4, '2026-02-23 04:40:47', '2026-02-23 04:40:47'),
(679, 197, 470, 7, 2, '2026-02-23 04:40:48', '2026-02-23 04:40:48'),
(680, 197, 470, 8, 3, '2026-02-23 04:40:48', '2026-02-23 04:40:48'),
(681, 197, 470, 9, 1, '2026-02-23 04:40:49', '2026-02-23 04:40:49'),
(682, 197, 470, 10, 4, '2026-02-23 04:40:50', '2026-02-23 04:40:50'),
(683, 197, 470, 11, 5, '2026-02-23 04:40:51', '2026-02-23 04:40:51'),
(684, 197, 470, 12, 1, '2026-02-23 04:40:52', '2026-02-23 04:40:52'),
(685, 197, 470, 13, 2, '2026-02-23 04:40:53', '2026-02-23 04:40:53'),
(686, 197, 470, 14, 4, '2026-02-23 04:40:54', '2026-02-23 04:40:54'),
(687, 197, 470, 15, 3, '2026-02-23 04:40:55', '2026-02-23 04:40:55'),
(688, 197, 470, 16, 5, '2026-02-23 04:40:56', '2026-02-23 04:40:56'),
(689, 197, 470, 17, 1, '2026-02-23 04:40:56', '2026-02-23 04:40:56'),
(690, 197, 470, 18, 2, '2026-02-23 04:40:57', '2026-02-23 04:40:57'),
(691, 197, 470, 19, 3, '2026-02-23 04:40:58', '2026-02-23 04:40:58'),
(692, 197, 470, 20, 4, '2026-02-23 04:40:59', '2026-02-23 04:40:59'),
(693, 197, 470, 21, 2, '2026-02-23 04:41:00', '2026-02-23 04:41:00'),
(694, 197, 470, 22, 5, '2026-02-23 04:41:01', '2026-02-23 04:41:01'),
(695, 197, 470, 23, 2, '2026-02-23 04:41:02', '2026-02-23 04:41:02'),
(696, 197, 470, 24, 3, '2026-02-23 04:41:03', '2026-02-23 04:41:03');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tmms24_respuestas_profesor`
--

CREATE TABLE `tmms24_respuestas_profesor` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `profesor_id` bigint(20) UNSIGNED NOT NULL,
  `test_asignado_id` bigint(20) UNSIGNED NOT NULL,
  `pregunta_numero` int(10) UNSIGNED NOT NULL,
  `respuesta` tinyint(3) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `tmms24_respuestas_profesor`
--

INSERT INTO `tmms24_respuestas_profesor` (`id`, `profesor_id`, `test_asignado_id`, `pregunta_numero`, `respuesta`, `created_at`, `updated_at`) VALUES
(1, 16, 20, 1, 2, '2026-02-05 06:24:18', '2026-02-05 06:24:18'),
(2, 16, 20, 2, 4, '2026-02-05 06:24:19', '2026-02-05 06:24:19'),
(3, 16, 20, 3, 1, '2026-02-05 06:24:21', '2026-02-05 06:24:21'),
(4, 16, 20, 4, 5, '2026-02-05 06:24:21', '2026-02-05 06:24:21'),
(5, 16, 20, 5, 2, '2026-02-05 06:24:22', '2026-02-05 06:24:22'),
(6, 16, 20, 6, 4, '2026-02-05 06:24:23', '2026-02-05 06:24:23'),
(7, 16, 20, 7, 3, '2026-02-05 06:24:24', '2026-02-05 06:24:24'),
(8, 16, 20, 8, 1, '2026-02-05 06:24:25', '2026-02-05 06:24:25'),
(9, 16, 20, 9, 2, '2026-02-05 06:24:26', '2026-02-05 06:24:26'),
(10, 16, 20, 10, 4, '2026-02-05 06:24:27', '2026-02-05 06:24:27'),
(11, 16, 20, 11, 5, '2026-02-05 06:24:28', '2026-02-05 06:24:28'),
(12, 16, 20, 12, 1, '2026-02-05 06:24:30', '2026-02-05 06:24:30'),
(13, 16, 20, 13, 2, '2026-02-05 06:24:30', '2026-02-05 06:24:30'),
(14, 16, 20, 14, 3, '2026-02-05 06:24:31', '2026-02-05 06:24:31'),
(15, 16, 20, 15, 4, '2026-02-05 06:24:32', '2026-02-05 06:24:32'),
(16, 16, 20, 16, 5, '2026-02-05 06:24:33', '2026-02-05 06:24:33'),
(17, 16, 20, 17, 1, '2026-02-05 06:24:33', '2026-02-05 06:24:33'),
(18, 16, 20, 18, 3, '2026-02-05 06:24:36', '2026-02-05 06:24:36'),
(19, 16, 20, 19, 4, '2026-02-05 06:24:36', '2026-02-05 06:24:36'),
(20, 16, 20, 20, 5, '2026-02-05 06:24:37', '2026-02-05 06:24:37'),
(21, 16, 20, 21, 2, '2026-02-05 06:24:38', '2026-02-05 06:24:38'),
(22, 16, 20, 22, 3, '2026-02-05 06:24:39', '2026-02-05 06:24:39'),
(23, 16, 20, 23, 4, '2026-02-05 06:24:40', '2026-02-05 06:24:40'),
(24, 16, 20, 24, 2, '2026-02-05 06:24:40', '2026-02-05 06:24:40'),
(25, 16, 20, 1, 2, '2026-02-06 05:21:36', '2026-02-06 05:21:36'),
(26, 16, 20, 2, 4, '2026-02-06 05:21:37', '2026-02-06 05:21:37'),
(27, 16, 20, 3, 1, '2026-02-06 05:21:37', '2026-02-06 05:21:37'),
(28, 16, 20, 4, 2, '2026-02-06 05:21:38', '2026-02-06 05:21:38'),
(29, 16, 20, 5, 4, '2026-02-06 05:21:39', '2026-02-06 05:21:39'),
(30, 16, 20, 6, 3, '2026-02-06 05:21:40', '2026-02-06 05:21:40'),
(31, 16, 20, 7, 2, '2026-02-06 05:21:41', '2026-02-06 05:21:41'),
(32, 16, 20, 8, 4, '2026-02-06 05:21:42', '2026-02-06 05:21:42'),
(33, 16, 20, 9, 1, '2026-02-06 05:21:43', '2026-02-06 05:21:43'),
(34, 16, 20, 10, 5, '2026-02-06 05:21:44', '2026-02-06 05:21:44'),
(35, 16, 20, 11, 2, '2026-02-06 05:21:45', '2026-02-06 05:21:45'),
(36, 16, 20, 12, 3, '2026-02-06 05:21:45', '2026-02-06 05:21:45'),
(37, 16, 20, 13, 4, '2026-02-06 05:21:46', '2026-02-06 05:21:46'),
(38, 16, 20, 14, 2, '2026-02-06 05:21:47', '2026-02-06 05:21:47'),
(39, 16, 20, 15, 1, '2026-02-06 05:21:48', '2026-02-06 05:21:48'),
(40, 16, 20, 16, 3, '2026-02-06 05:21:49', '2026-02-06 05:21:49'),
(41, 16, 20, 17, 5, '2026-02-06 05:21:50', '2026-02-06 05:21:50'),
(42, 16, 20, 18, 4, '2026-02-06 05:21:51', '2026-02-06 05:21:51'),
(43, 16, 20, 19, 2, '2026-02-06 05:21:52', '2026-02-06 05:21:52'),
(44, 16, 20, 20, 1, '2026-02-06 05:21:52', '2026-02-06 05:21:52'),
(45, 16, 20, 21, 3, '2026-02-06 05:21:54', '2026-02-06 05:21:54'),
(46, 16, 20, 22, 4, '2026-02-06 05:21:55', '2026-02-06 05:21:55'),
(47, 16, 20, 23, 2, '2026-02-06 05:21:56', '2026-02-06 05:21:56'),
(48, 16, 20, 24, 5, '2026-02-06 05:21:57', '2026-02-06 05:21:57'),
(49, 18, 24, 1, 2, '2026-02-07 17:18:57', '2026-02-07 17:18:57'),
(50, 18, 24, 2, 3, '2026-02-07 17:18:58', '2026-02-07 17:18:58'),
(51, 18, 24, 3, 4, '2026-02-07 17:18:59', '2026-02-07 17:18:59'),
(52, 18, 24, 4, 1, '2026-02-07 17:19:02', '2026-02-07 17:19:02'),
(53, 18, 24, 5, 2, '2026-02-07 17:19:03', '2026-02-07 17:19:03'),
(54, 18, 24, 6, 3, '2026-02-07 17:19:04', '2026-02-07 17:19:04'),
(55, 18, 24, 7, 4, '2026-02-07 17:19:05', '2026-02-07 17:19:05'),
(56, 18, 24, 8, 5, '2026-02-07 17:19:06', '2026-02-07 17:19:06'),
(57, 18, 24, 9, 4, '2026-02-07 17:19:08', '2026-02-07 17:19:08'),
(58, 18, 24, 10, 3, '2026-02-07 17:19:09', '2026-02-07 17:19:09'),
(59, 18, 24, 11, 2, '2026-02-07 17:19:10', '2026-02-07 17:19:10'),
(60, 18, 24, 12, 1, '2026-02-07 17:19:11', '2026-02-07 17:19:11'),
(61, 18, 24, 13, 2, '2026-02-07 17:19:13', '2026-02-07 17:19:13'),
(62, 18, 24, 14, 4, '2026-02-07 17:19:14', '2026-02-07 17:19:14'),
(63, 18, 24, 15, 5, '2026-02-07 17:19:16', '2026-02-07 17:19:16'),
(64, 18, 24, 16, 3, '2026-02-07 17:19:17', '2026-02-07 17:19:17'),
(65, 18, 24, 17, 2, '2026-02-07 17:19:19', '2026-02-07 17:19:19'),
(66, 18, 24, 18, 1, '2026-02-07 17:19:20', '2026-02-07 17:19:20'),
(67, 18, 24, 19, 2, '2026-02-07 17:19:21', '2026-02-07 17:19:21'),
(68, 18, 24, 20, 3, '2026-02-07 17:19:23', '2026-02-07 17:19:23'),
(69, 18, 24, 21, 4, '2026-02-07 17:19:25', '2026-02-07 17:19:25'),
(70, 18, 24, 22, 5, '2026-02-07 17:19:26', '2026-02-07 17:19:26'),
(71, 18, 24, 23, 3, '2026-02-07 17:19:27', '2026-02-07 17:19:27'),
(72, 18, 24, 24, 2, '2026-02-07 17:19:29', '2026-02-07 17:19:29'),
(73, 16, 20, 1, 3, '2026-02-10 06:14:21', '2026-02-10 06:14:21'),
(74, 16, 20, 2, 2, '2026-02-10 06:14:22', '2026-02-10 06:14:22'),
(75, 16, 20, 3, 4, '2026-02-10 06:14:23', '2026-02-10 06:14:23'),
(76, 16, 20, 4, 1, '2026-02-10 06:14:24', '2026-02-10 06:14:24'),
(77, 16, 20, 5, 2, '2026-02-10 06:14:25', '2026-02-10 06:14:25'),
(78, 16, 20, 6, 3, '2026-02-10 06:14:26', '2026-02-10 06:14:26'),
(79, 16, 20, 7, 4, '2026-02-10 06:14:26', '2026-02-10 06:14:26'),
(80, 16, 20, 8, 5, '2026-02-10 06:14:27', '2026-02-10 06:14:27'),
(81, 16, 20, 9, 3, '2026-02-10 06:14:28', '2026-02-10 06:14:28'),
(82, 16, 20, 10, 2, '2026-02-10 06:14:29', '2026-02-10 06:14:29'),
(83, 16, 20, 11, 1, '2026-02-10 06:14:29', '2026-02-10 06:14:29'),
(84, 16, 20, 12, 4, '2026-02-10 06:14:30', '2026-02-10 06:14:30'),
(85, 16, 20, 13, 3, '2026-02-10 06:14:31', '2026-02-10 06:14:31'),
(86, 16, 20, 14, 2, '2026-02-10 06:14:32', '2026-02-10 06:14:32'),
(87, 16, 20, 15, 1, '2026-02-10 06:14:32', '2026-02-10 06:14:32'),
(88, 16, 20, 16, 4, '2026-02-10 06:14:33', '2026-02-10 06:14:33'),
(89, 16, 20, 17, 3, '2026-02-10 06:14:34', '2026-02-10 06:14:34'),
(90, 16, 20, 18, 2, '2026-02-10 06:14:35', '2026-02-10 06:14:35'),
(91, 16, 20, 19, 4, '2026-02-10 06:14:35', '2026-02-10 06:14:35'),
(92, 16, 20, 20, 3, '2026-02-10 06:14:36', '2026-02-10 06:14:36'),
(93, 16, 20, 21, 2, '2026-02-10 06:14:37', '2026-02-10 06:14:37'),
(94, 16, 20, 22, 1, '2026-02-10 06:14:37', '2026-02-10 06:14:37'),
(95, 16, 20, 23, 4, '2026-02-10 06:14:39', '2026-02-10 06:14:39'),
(96, 16, 20, 24, 3, '2026-02-10 06:14:39', '2026-02-10 06:14:39'),
(97, 16, 20, 1, 1, '2026-02-23 00:46:20', '2026-02-23 00:46:20'),
(98, 16, 20, 2, 2, '2026-02-23 00:46:21', '2026-02-23 00:46:21'),
(99, 16, 20, 3, 3, '2026-02-23 00:46:23', '2026-02-23 00:46:23'),
(100, 16, 20, 4, 2, '2026-02-23 00:46:25', '2026-02-23 00:46:25'),
(101, 16, 20, 5, 4, '2026-02-23 00:46:29', '2026-02-23 00:46:29'),
(102, 16, 20, 6, 2, '2026-02-23 00:46:30', '2026-02-23 00:46:30'),
(103, 16, 20, 7, 5, '2026-02-23 00:46:31', '2026-02-23 00:46:31'),
(104, 16, 20, 8, 1, '2026-02-23 00:46:32', '2026-02-23 00:46:32'),
(105, 16, 20, 9, 4, '2026-02-23 00:46:33', '2026-02-23 00:46:33'),
(106, 16, 20, 10, 3, '2026-02-23 00:46:35', '2026-02-23 00:46:35'),
(107, 16, 20, 11, 2, '2026-02-23 00:46:36', '2026-02-23 00:46:36'),
(108, 16, 20, 12, 5, '2026-02-23 00:46:37', '2026-02-23 00:46:37'),
(109, 16, 20, 13, 4, '2026-02-23 00:46:38', '2026-02-23 00:46:38'),
(110, 16, 20, 14, 1, '2026-02-23 00:46:39', '2026-02-23 00:46:39'),
(111, 16, 20, 15, 2, '2026-02-23 00:46:40', '2026-02-23 00:46:40'),
(112, 16, 20, 16, 4, '2026-02-23 00:46:51', '2026-02-23 00:46:51'),
(113, 16, 20, 17, 2, '2026-02-23 00:46:52', '2026-02-23 00:46:52'),
(114, 16, 20, 18, 4, '2026-02-23 00:46:55', '2026-02-23 00:46:55'),
(115, 16, 20, 19, 3, '2026-02-23 00:47:01', '2026-02-23 00:47:01'),
(116, 16, 20, 20, 2, '2026-02-23 00:47:03', '2026-02-23 00:47:03'),
(117, 16, 20, 21, 1, '2026-02-23 00:47:04', '2026-02-23 00:47:04'),
(118, 16, 20, 22, 5, '2026-02-23 00:47:06', '2026-02-23 00:47:06'),
(119, 16, 20, 23, 3, '2026-02-23 00:47:07', '2026-02-23 00:47:07'),
(120, 16, 20, 24, 1, '2026-02-23 00:47:08', '2026-02-23 00:47:08'),
(121, 16, 20, 1, 2, '2026-02-23 05:09:00', '2026-02-23 05:09:00'),
(122, 16, 20, 2, 1, '2026-02-23 05:09:01', '2026-02-23 05:09:01'),
(123, 16, 20, 3, 3, '2026-02-23 05:09:02', '2026-02-23 05:09:02'),
(124, 16, 20, 4, 4, '2026-02-23 05:09:03', '2026-02-23 05:09:03'),
(125, 16, 20, 5, 3, '2026-02-23 05:09:04', '2026-02-23 05:09:04'),
(126, 16, 20, 6, 2, '2026-02-23 05:09:05', '2026-02-23 05:09:05'),
(127, 16, 20, 7, 2, '2026-02-23 05:09:06', '2026-02-23 05:09:06'),
(128, 16, 20, 8, 1, '2026-02-23 05:09:06', '2026-02-23 05:09:06'),
(129, 16, 20, 9, 4, '2026-02-23 05:09:07', '2026-02-23 05:09:07'),
(130, 16, 20, 10, 5, '2026-02-23 05:09:08', '2026-02-23 05:09:08'),
(131, 16, 20, 11, 3, '2026-02-23 05:09:08', '2026-02-23 05:09:08'),
(132, 16, 20, 12, 1, '2026-02-23 05:09:09', '2026-02-23 05:09:09'),
(133, 16, 20, 13, 2, '2026-02-23 05:09:10', '2026-02-23 05:09:10'),
(134, 16, 20, 14, 4, '2026-02-23 05:09:11', '2026-02-23 05:09:11'),
(135, 16, 20, 15, 3, '2026-02-23 05:09:11', '2026-02-23 05:09:11'),
(136, 16, 20, 16, 1, '2026-02-23 05:09:12', '2026-02-23 05:09:12'),
(137, 16, 20, 17, 2, '2026-02-23 05:09:13', '2026-02-23 05:09:13'),
(138, 16, 20, 18, 4, '2026-02-23 05:09:14', '2026-02-23 05:09:14'),
(139, 16, 20, 19, 3, '2026-02-23 05:09:14', '2026-02-23 05:09:14'),
(140, 16, 20, 20, 5, '2026-02-23 05:09:15', '2026-02-23 05:09:15'),
(141, 16, 20, 21, 3, '2026-02-23 05:09:16', '2026-02-23 05:09:16'),
(142, 16, 20, 22, 2, '2026-02-23 05:09:17', '2026-02-23 05:09:17'),
(143, 16, 20, 23, 4, '2026-02-23 05:09:17', '2026-02-23 05:09:17'),
(144, 16, 20, 24, 2, '2026-02-23 05:09:18', '2026-02-23 05:09:18');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tmms24_tests`
--

CREATE TABLE `tmms24_tests` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `alumno_id` bigint(20) UNSIGNED NOT NULL,
  `test_asignado_id` bigint(20) UNSIGNED DEFAULT NULL,
  `started_at` timestamp NULL DEFAULT NULL,
  `finished_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `tmms24_tests`
--

INSERT INTO `tmms24_tests` (`id`, `alumno_id`, `test_asignado_id`, `started_at`, `finished_at`, `created_at`, `updated_at`) VALUES
(16, 195, 466, '2026-02-06 01:54:05', '2026-02-06 01:54:30', '2026-02-06 01:54:05', '2026-02-06 01:54:30'),
(17, 197, 468, '2026-02-07 05:02:52', '2026-02-07 05:03:14', '2026-02-07 05:02:52', '2026-02-07 05:03:14'),
(18, 197, 470, '2026-02-07 20:24:33', '2026-02-07 20:25:01', '2026-02-07 20:24:33', '2026-02-07 20:25:01'),
(19, 197, 470, '2026-02-07 20:27:41', '2026-02-07 20:28:06', '2026-02-07 20:27:41', '2026-02-07 20:28:06'),
(20, 191, 447, '2026-02-07 20:35:20', '2026-02-07 20:35:50', '2026-02-07 20:35:20', '2026-02-07 20:35:50'),
(21, 197, 470, '2026-02-10 06:11:52', '2026-02-10 06:12:24', '2026-02-10 06:11:52', '2026-02-10 06:12:24'),
(22, 197, 470, '2026-02-23 04:40:41', '2026-02-23 04:43:20', '2026-02-23 04:40:41', '2026-02-23 04:43:20');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tmms24_test_profesor`
--

CREATE TABLE `tmms24_test_profesor` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `profesor_id` bigint(20) UNSIGNED NOT NULL,
  `test_asignado_id` bigint(20) UNSIGNED NOT NULL,
  `started_at` timestamp NULL DEFAULT NULL,
  `finished_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `tmms24_test_profesor`
--

INSERT INTO `tmms24_test_profesor` (`id`, `profesor_id`, `test_asignado_id`, `started_at`, `finished_at`, `created_at`, `updated_at`) VALUES
(1, 16, 20, '2026-02-05 06:24:10', '2026-02-05 06:24:44', '2026-02-05 06:24:10', '2026-02-05 06:24:44'),
(2, 16, 20, '2026-02-06 05:21:34', '2026-02-06 05:26:50', '2026-02-06 05:21:34', '2026-02-06 05:26:50'),
(3, 18, 24, '2026-02-07 17:18:54', '2026-02-07 17:19:33', '2026-02-07 17:18:54', '2026-02-07 17:19:33'),
(4, 16, 20, '2026-02-10 06:14:20', NULL, '2026-02-10 06:14:20', '2026-02-10 06:14:20'),
(5, 16, 20, '2026-02-23 00:45:53', '2026-02-23 00:47:14', '2026-02-23 00:45:53', '2026-02-23 00:47:14'),
(6, 16, 20, '2026-02-23 05:08:59', '2026-02-23 05:11:16', '2026-02-23 05:08:59', '2026-02-23 05:11:16');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `rol_id` bigint(20) UNSIGNED DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `rol_id`, `remember_token`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'JOEL ABRAHAM OLIVERA ORTIZ', 'joelcoki82@gmail.com', NULL, '$2y$10$n2btLLTvw2doSbpwXLAY9.SPWvSbHYNMVCMQPQNjlwjvLOqwq4c5u', 3, 'm9tXpeWKv2QlUP5nZZrK34a9yqXtBM5y1VhNv3303zJpzBBmuHginUl5XhAG', '2025-11-17 22:26:26', '2026-02-08 04:18:46', NULL),
(3, 'DON', 'DON124332@gmail.com', NULL, '$2y$10$hzsI5AF2N2oAjXWLyJMgUObOmYkSNHN0ZlqE9aFn4/1YwSpEBkfEW', 2, 'gtcobf68MbIme6KKE9TdKNYcgv3yL3VC4BkQYtpatHmNwxfRhKzH2O5CfaVm', '2025-11-17 23:40:42', '2026-02-02 09:08:28', NULL),
(4, 'NAYEON TWICE MOMO', 'toilet@gmail.com', NULL, '$2y$10$46oPbTudmuVCIvRG/zA9sO1m2OogjDQdOahiIIjLQ1yZ6vwVtT0/6', 4, NULL, '2025-11-18 01:38:38', '2025-11-18 01:43:21', NULL),
(5, 'HUGO EVERARDO SIMON', 'fsdfsdfsd@gmail.com', NULL, '$2y$10$J09eEI1HKqkLjvIFolTmoOwEk1yKslMnWwwKzGhuadHa/4.ebgG6a', 5, NULL, '2025-11-18 02:07:37', '2025-11-18 02:07:37', NULL),
(6, 'SEÑOR ELECTRICO MESSI', 'MESSI@gmail.com', NULL, '$2y$10$OO0vgmL/6Ztz0T3Gx4/hNeQLY7zlnduydBJQQpzP0o6XwMjBypBme', 5, NULL, '2025-11-18 02:15:40', '2025-11-18 02:17:51', NULL),
(8, 'Carlitos Cristobal Vallego', 'Carlitos@gmail.com', NULL, '$2y$10$eC0v9rAvanR4SAz9nNc4BuB/ebDFDqCqLfncN.KyFzvx.7thYVBCi', 4, NULL, '2025-12-03 21:38:09', '2025-12-03 21:38:09', NULL),
(9, 'Uriel', 'Uriel@gmail.com', NULL, '$2y$10$2mXc74tk5veJdrMtZmp4BOlMG2VhbOp92awi9Xv/zJDwY0oJSC2zG', 1, NULL, '2025-12-08 04:18:21', '2025-12-08 04:18:21', NULL),
(12, 'ramirez', 'ramirez@gmail.com', NULL, '$2y$10$EfLQPtu0SSfzc3lUL9FxZORnicAcvQWAeNFFaa/VYZ3RSrSfllv.u', 2, NULL, '2026-01-08 00:10:40', '2026-01-08 00:10:40', NULL),
(13, 'Sergio Andrés Fernandez herrera', 'sergioandres@gmail.com', NULL, '$2y$10$KR49gVxyTOfG01EkuUdvoOV1zYkWGVklfFim1FqZokCYFU1EyV8ea', 4, NULL, '2026-01-26 06:20:09', '2026-01-26 06:20:09', NULL),
(14, 'JOEL ABRAHAM OLIVERA ORTIZ', 'cosdki34@gmail.com', NULL, '$2y$10$3OxZQr4ZDF7CBtKWb1Ew3eH8e6gnzPpRP5au2KLJmVxv2xDUTgA8K', 5, NULL, '2026-01-28 10:02:55', '2026-01-28 10:02:55', NULL),
(19, 'JOEL ABRAHAM OLIVERA ORTIZ', 'cp@hotmalil.com', NULL, '$2y$10$ccMja9i0sHnMXt5uy4p/8eRIUDwYTnihJ9xArHH2ltcOXUQTO2FxW', 5, NULL, '2026-02-02 10:20:17', '2026-02-02 10:20:17', NULL),
(21, 'JOEL ABRAHAM OLIVERA ORTIZ', 'cp34@hotmalil.com', NULL, '$2y$10$KoESrn/DdO8X6cGaJsa2He3A16UBuwpo6GqZ5Is0HInPuyhwbeMrm', 4, NULL, '2026-02-02 10:20:47', '2026-02-02 10:20:47', NULL),
(22, 'JOEL ABRAHAM OLIVERA ORTIZ', 'fsdfs222dfsd@gmail.com', NULL, '$2y$10$eBIcp4NA6v7k/5XPRfwWxOoad6gNPzS0Z5IVVPpHnrjcuESxeKHb2', 4, NULL, '2026-02-02 10:21:27', '2026-02-02 10:21:27', NULL),
(23, 'JOEL ABRAHAM OLIVERA ORTIZ', 'koko222ko@gmail.com', NULL, '$2y$10$GMaVLp1IrhYO7ABR3GX6UeMra9pBPvKRFL1FwSxB/aa2NYLL.9mpG', 4, NULL, '2026-02-02 10:24:05', '2026-02-02 10:24:05', NULL),
(24, 'JOEL ABRAHAM OLIVERA ORTIZ', 'c3232332322@hotmalil.com', NULL, '$2y$10$Zy1AnOVgVYR4MJYMTqhc8eI2Dj2F8o/5.n4Daphwh1oa8qgOBa106', 4, NULL, '2026-02-02 10:32:16', '2026-02-02 10:32:16', NULL),
(25, 'sf sfsf sfsf', 'adadadadacp@hotmalil.com', NULL, '$2y$10$f2yxuL2eZEoUH0cIe4VOhuVtyRJrj0SFJXeNpbjBfpDdrykTFXm6C', 4, NULL, '2026-02-02 10:32:53', '2026-02-02 10:32:53', NULL),
(32, 'JOEL ABRAHAM OLIVERA ORTIZ', '22cp@hotmalil.com', NULL, '$2y$10$bLMQ/84pcDbFNNJZ.ENiGepbBvA.JzaMqkd4KKL.T9vkMYHSfio46', 5, NULL, '2026-02-02 11:06:53', '2026-02-02 11:06:53', NULL),
(167, 'NAYEON TWICE ORTIZ', 'NAYEON@gmail.com', NULL, '$2y$10$VT5/WcyqY2O1axqRaVOyourZkhiUogA2Ufcid.mEoCSRiZvMq88f6', 4, NULL, '2026-02-04 10:21:59', '2026-02-04 10:21:59', NULL),
(168, 'wichin', 'wichin@gmail.com', NULL, '$2y$10$bVnBT7NWhjew3KOB71cVIO9a4WnWokU2BUVY7TVHqyVhiBuaZWHZ6', 1, NULL, '2026-02-05 06:10:02', '2026-02-05 06:10:02', NULL),
(170, 'JOEL ABRAHAM OLIVERA ORTIZ', 'kokoko@gmail.com', NULL, '$2y$10$SN/.WiD/plipg6Kl4A9TB.cc1aeyP082SJSrynj6Tb2gWHZ0YAvP.', 4, NULL, '2026-02-05 07:57:20', '2026-02-05 09:12:38', NULL),
(173, 'HUGO HUGO HUGO', 'hugohugSDSDSDo@gmail.com', NULL, '$2y$10$4srNz7VZMb47P1AcZQKGqeK07ZQ.kFm6t83SdIsbajqZYZJj0D7zG', 4, NULL, '2026-02-05 08:33:16', '2026-02-05 10:57:31', NULL),
(177, 'JOEL ABRAHAM OLIVERA ORTIZ', 'fsdfsdf3sd@gmail.com', NULL, '$2y$10$lDSkWMo.XKBtsDRaVneLDueWaRkm9wA.6.11pH33xEP0f.fPnM4Pe', 5, NULL, '2026-02-05 08:58:36', '2026-02-05 10:57:56', NULL),
(179, 'Hugo OLIVERA ORTIZ', 'hugohugo@gmail.com', NULL, '$2y$10$fMrrDvrqYHiOr4Zrrf6lQ.xsf2SLuXr1bk6QeulZZe2dzK0SBH.6u', 5, 'RTju17ywLrgjIb0wSoOIXFEIz7IYDaqD50ocdA74zYOaF5MBYY3j9k0AlPrz', '2026-02-05 09:03:09', '2026-02-05 23:51:22', NULL),
(180, 'JOEL ABRAHAM OLIVERA ORTIZ', 'js1574826@gmail.com', NULL, '$2y$10$6254nNrRxO1QmAETiJLxX.SS.QLSOQlEO8Ghfhr.4Ps.WXxTDH6y2', 3, NULL, '2026-02-05 09:11:04', '2026-02-05 09:11:09', '2026-02-05 09:11:09'),
(181, 'wicho hernan Hernandez', 'wichinhernandez@gmail.com', NULL, '$2y$10$jkfMAkVIUTiaDnlC5/aFAuK..iS2h5syLUbR6zSC23Wd5e2vGlcu2', 4, NULL, '2026-02-05 09:12:13', '2026-02-06 01:33:10', NULL),
(182, 'JOEL ABRAHAM OLIVERA ORTIZ', 'ko32323koko@gmail.com', NULL, '$2y$10$Q2fujlpgvGs5fOValosNleArTDda3uUpPb7CzXli6H9o.ggN1RQTO', 4, NULL, '2026-02-05 10:47:49', '2026-02-05 11:10:31', NULL),
(183, 'Valeria Sanchez Mendez', 'valeriasanchez@gmail.com', NULL, '$2y$10$MvGz8gcUJWW3/i6loU2jtOptMCec.bNB1DjlhxErRpjt9X.tdYBEC', 5, NULL, '2026-02-05 10:48:41', '2026-02-05 10:58:08', NULL),
(184, 'coki', 'joelc3434oki82@gmail.com', NULL, '$2y$10$9NWimmHHX1GETM3019zSTunajgORJyOEErEsLx2xTXd1aC/nmCvRu', 1, NULL, '2026-02-05 10:49:27', '2026-02-13 02:07:53', NULL),
(186, 'Carlitos Cristobal Valle', 'Carlitos1@gmail.com', NULL, '$2y$10$xd9aCKviLV5eJLUZYIuo6OivtJirQYS7HFGeg60ard3R3G571HKr6', 4, NULL, '2026-02-07 04:43:23', '2026-02-07 20:23:38', NULL),
(187, 'Emanuel Agiñiga Canto', 'emma@gmail.com', NULL, '$2y$10$AbVrk1tuez.Q0nkNadAnJubW1NaXvFK06LI3DsBx0Pqa2YiXX30Cm', 5, NULL, '2026-02-07 05:29:37', '2026-02-07 05:31:37', NULL),
(188, 'JOEL ABRAHAM OLIVERA ORTIZ', 'fswrewrwrdfsdfsd@gmail.com', NULL, '$2y$10$v.f/Hw1Dfhtzpksa8sHHyunPvSoqwvqqSvy/8NcHhz3xMoJgifP0i', 4, NULL, '2026-02-13 02:03:49', '2026-02-13 02:03:49', NULL),
(189, 'el pepe el pepe el pepe', 'elpepe@gmail.com', NULL, '$2y$10$yfOlmqQKFVi6nAA.H4uU2OP/bm7h8V3te7GRJObLNQuXbaq4TI4n6', 5, NULL, '2026-02-13 02:07:19', '2026-02-13 02:17:15', NULL);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `alumnos`
--
ALTER TABLE `alumnos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `alumnos_correo_unique` (`correo`),
  ADD UNIQUE KEY `alumnos_matricula_unique` (`matricula`),
  ADD KEY `alumnos_carrera_id_foreign` (`carrera_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indices de la tabla `alumno_test_asignacion`
--
ALTER TABLE `alumno_test_asignacion`
  ADD PRIMARY KEY (`id`),
  ADD KEY `alumno_test_asignacion_alumno_id_foreign` (`alumno_id`);

--
-- Indices de la tabla `anamnesis`
--
ALTER TABLE `anamnesis`
  ADD PRIMARY KEY (`id`),
  ADD KEY `anamnesis_alumno_id_foreign` (`alumno_id`);

--
-- Indices de la tabla `bigfive_preguntas`
--
ALTER TABLE `bigfive_preguntas`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `bigfive_respuestas`
--
ALTER TABLE `bigfive_respuestas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `bigfive_respuestas_test_id_foreign` (`test_id`),
  ADD KEY `bigfive_respuestas_pregunta_id_foreign` (`pregunta_id`),
  ADD KEY `bigfive_respuestas_alumno_id_foreign` (`alumno_id`);

--
-- Indices de la tabla `bigfive_respuestas_profesor`
--
ALTER TABLE `bigfive_respuestas_profesor`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pregunta_id` (`pregunta_id`),
  ADD KEY `idx_profesor_id` (`profesor_id`),
  ADD KEY `idx_test_id` (`test_id`);

--
-- Indices de la tabla `bigfive_tests`
--
ALTER TABLE `bigfive_tests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `bigfive_tests_alumno_id_foreign` (`alumno_id`);

--
-- Indices de la tabla `bigfive_test_profesor`
--
ALTER TABLE `bigfive_test_profesor`
  ADD PRIMARY KEY (`id`),
  ADD KEY `profesor_id` (`profesor_id`),
  ADD KEY `test_asignado_id` (`test_asignado_id`);

--
-- Indices de la tabla `bitacora`
--
ALTER TABLE `bitacora`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_usuario` (`usuario_id`);

--
-- Indices de la tabla `carreras`
--
ALTER TABLE `carreras`
  ADD PRIMARY KEY (`idcarrera`);

--
-- Indices de la tabla `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indices de la tabla `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `observaciones`
--
ALTER TABLE `observaciones`
  ADD PRIMARY KEY (`id`),
  ADD KEY `observaciones_alumno_id_foreign` (`alumno_id`),
  ADD KEY `fk_observaciones_user_id` (`user_id`);

--
-- Indices de la tabla `observaciones_profesores`
--
ALTER TABLE `observaciones_profesores`
  ADD PRIMARY KEY (`id`),
  ADD KEY `observaciones_profesores_profesor_id_foreign` (`profesor_id`),
  ADD KEY `fk_observaciones_profesores_user_id` (`user_id`);

--
-- Indices de la tabla `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`email`);

--
-- Indices de la tabla `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indices de la tabla `preguntas`
--
ALTER TABLE `preguntas`
  ADD PRIMARY KEY (`ID`);

--
-- Indices de la tabla `profesores`
--
ALTER TABLE `profesores`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `profesores_correo_unique` (`correo`),
  ADD UNIQUE KEY `profesores_numero_empleado_unique` (`numero_empleado`),
  ADD KEY `user_id` (`user_id`);

--
-- Indices de la tabla `profesor_test_asignacion`
--
ALTER TABLE `profesor_test_asignacion`
  ADD PRIMARY KEY (`id`),
  ADD KEY `profesor_test_asignacion_profesor_id_foreign` (`profesor_id`);

--
-- Indices de la tabla `rol`
--
ALTER TABLE `rol`
  ADD PRIMARY KEY (`idrol`);

--
-- Indices de la tabla `terman_opciones`
--
ALTER TABLE `terman_opciones`
  ADD PRIMARY KEY (`id`),
  ADD KEY `terman_opciones_pregunta_id_foreign` (`pregunta_id`);

--
-- Indices de la tabla `terman_preguntas`
--
ALTER TABLE `terman_preguntas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `terman_preguntas_test_id_foreign` (`test_id`);

--
-- Indices de la tabla `terman_respuestas`
--
ALTER TABLE `terman_respuestas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `terman_respuestas_test_id_foreign` (`test_id`),
  ADD KEY `terman_respuestas_alumno_id_foreign` (`alumno_id`),
  ADD KEY `terman_respuestas_pregunta_id_foreign` (`pregunta_id`);

--
-- Indices de la tabla `terman_respuestas_profesor`
--
ALTER TABLE `terman_respuestas_profesor`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pregunta_id` (`pregunta_id`),
  ADD KEY `idx_profesor_id` (`profesor_id`),
  ADD KEY `idx_test_id` (`test_id`);

--
-- Indices de la tabla `terman_tests`
--
ALTER TABLE `terman_tests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `terman_tests_alumno_id_foreign` (`alumno_id`),
  ADD KEY `test_asignado_id` (`test_asignado_id`);

--
-- Indices de la tabla `terman_test_profesor`
--
ALTER TABLE `terman_test_profesor`
  ADD PRIMARY KEY (`id`),
  ADD KEY `profesor_id` (`profesor_id`),
  ADD KEY `test_asignado_id` (`test_asignado_id`);

--
-- Indices de la tabla `tmms24_preguntas`
--
ALTER TABLE `tmms24_preguntas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `tmms24_preguntas_numero_unique` (`numero`);

--
-- Indices de la tabla `tmms24_respuestas`
--
ALTER TABLE `tmms24_respuestas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tmms24_respuestas_alumno_id_index` (`alumno_id`),
  ADD KEY `tmms24_respuestas_test_asignado_id_index` (`test_asignado_id`);

--
-- Indices de la tabla `tmms24_respuestas_profesor`
--
ALTER TABLE `tmms24_respuestas_profesor`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_profesor_id` (`profesor_id`),
  ADD KEY `idx_test_asignado_id` (`test_asignado_id`);

--
-- Indices de la tabla `tmms24_tests`
--
ALTER TABLE `tmms24_tests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tmms24_tests_alumno_id_foreign` (`alumno_id`);

--
-- Indices de la tabla `tmms24_test_profesor`
--
ALTER TABLE `tmms24_test_profesor`
  ADD PRIMARY KEY (`id`),
  ADD KEY `profesor_id` (`profesor_id`),
  ADD KEY `test_asignado_id` (`test_asignado_id`);

--
-- Indices de la tabla `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD KEY `users_rol_id_foreign` (`rol_id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `alumnos`
--
ALTER TABLE `alumnos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=199;

--
-- AUTO_INCREMENT de la tabla `alumno_test_asignacion`
--
ALTER TABLE `alumno_test_asignacion`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=475;

--
-- AUTO_INCREMENT de la tabla `anamnesis`
--
ALTER TABLE `anamnesis`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT de la tabla `bigfive_preguntas`
--
ALTER TABLE `bigfive_preguntas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT de la tabla `bigfive_respuestas`
--
ALTER TABLE `bigfive_respuestas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=552;

--
-- AUTO_INCREMENT de la tabla `bigfive_respuestas_profesor`
--
ALTER TABLE `bigfive_respuestas_profesor`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=301;

--
-- AUTO_INCREMENT de la tabla `bigfive_tests`
--
ALTER TABLE `bigfive_tests`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT de la tabla `bigfive_test_profesor`
--
ALTER TABLE `bigfive_test_profesor`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT de la tabla `bitacora`
--
ALTER TABLE `bitacora`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `carreras`
--
ALTER TABLE `carreras`
  MODIFY `idcarrera` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT de la tabla `observaciones`
--
ALTER TABLE `observaciones`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT de la tabla `observaciones_profesores`
--
ALTER TABLE `observaciones_profesores`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `preguntas`
--
ALTER TABLE `preguntas`
  MODIFY `ID` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=456;

--
-- AUTO_INCREMENT de la tabla `profesores`
--
ALTER TABLE `profesores`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT de la tabla `profesor_test_asignacion`
--
ALTER TABLE `profesor_test_asignacion`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT de la tabla `rol`
--
ALTER TABLE `rol`
  MODIFY `idrol` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `terman_opciones`
--
ALTER TABLE `terman_opciones`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1943;

--
-- AUTO_INCREMENT de la tabla `terman_preguntas`
--
ALTER TABLE `terman_preguntas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=572;

--
-- AUTO_INCREMENT de la tabla `terman_respuestas`
--
ALTER TABLE `terman_respuestas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2682;

--
-- AUTO_INCREMENT de la tabla `terman_respuestas_profesor`
--
ALTER TABLE `terman_respuestas_profesor`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1039;

--
-- AUTO_INCREMENT de la tabla `terman_tests`
--
ALTER TABLE `terman_tests`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT de la tabla `terman_test_profesor`
--
ALTER TABLE `terman_test_profesor`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `tmms24_preguntas`
--
ALTER TABLE `tmms24_preguntas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT de la tabla `tmms24_respuestas`
--
ALTER TABLE `tmms24_respuestas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=697;

--
-- AUTO_INCREMENT de la tabla `tmms24_respuestas_profesor`
--
ALTER TABLE `tmms24_respuestas_profesor`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=145;

--
-- AUTO_INCREMENT de la tabla `tmms24_tests`
--
ALTER TABLE `tmms24_tests`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT de la tabla `tmms24_test_profesor`
--
ALTER TABLE `tmms24_test_profesor`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=190;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `alumnos`
--
ALTER TABLE `alumnos`
  ADD CONSTRAINT `alumnos_carrera_id_foreign` FOREIGN KEY (`carrera_id`) REFERENCES `carreras` (`idcarrera`) ON DELETE SET NULL,
  ADD CONSTRAINT `alumnos_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Filtros para la tabla `alumno_test_asignacion`
--
ALTER TABLE `alumno_test_asignacion`
  ADD CONSTRAINT `alumno_test_asignacion_alumno_id_foreign` FOREIGN KEY (`alumno_id`) REFERENCES `alumnos` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `anamnesis`
--
ALTER TABLE `anamnesis`
  ADD CONSTRAINT `anamnesis_alumno_id_foreign` FOREIGN KEY (`alumno_id`) REFERENCES `alumnos` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `bigfive_respuestas`
--
ALTER TABLE `bigfive_respuestas`
  ADD CONSTRAINT `bigfive_respuestas_alumno_id_foreign` FOREIGN KEY (`alumno_id`) REFERENCES `alumnos` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `bigfive_respuestas_pregunta_id_foreign` FOREIGN KEY (`pregunta_id`) REFERENCES `bigfive_preguntas` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `bigfive_respuestas_test_id_foreign` FOREIGN KEY (`test_id`) REFERENCES `bigfive_tests` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `bigfive_respuestas_profesor`
--
ALTER TABLE `bigfive_respuestas_profesor`
  ADD CONSTRAINT `bigfive_respuestas_profesor_ibfk_1` FOREIGN KEY (`profesor_id`) REFERENCES `profesores` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `bigfive_respuestas_profesor_ibfk_2` FOREIGN KEY (`test_id`) REFERENCES `bigfive_test_profesor` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `bigfive_respuestas_profesor_ibfk_3` FOREIGN KEY (`pregunta_id`) REFERENCES `bigfive_preguntas` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `bigfive_tests`
--
ALTER TABLE `bigfive_tests`
  ADD CONSTRAINT `bigfive_tests_alumno_id_foreign` FOREIGN KEY (`alumno_id`) REFERENCES `alumnos` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `bigfive_test_profesor`
--
ALTER TABLE `bigfive_test_profesor`
  ADD CONSTRAINT `bigfive_test_profesor_ibfk_1` FOREIGN KEY (`profesor_id`) REFERENCES `profesores` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `bigfive_test_profesor_ibfk_2` FOREIGN KEY (`test_asignado_id`) REFERENCES `profesor_test_asignacion` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `observaciones`
--
ALTER TABLE `observaciones`
  ADD CONSTRAINT `fk_observaciones_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `observaciones_alumno_id_foreign` FOREIGN KEY (`alumno_id`) REFERENCES `alumnos` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `observaciones_profesores`
--
ALTER TABLE `observaciones_profesores`
  ADD CONSTRAINT `fk_observaciones_profesores_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `observaciones_profesores_profesor_id_foreign` FOREIGN KEY (`profesor_id`) REFERENCES `profesores` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `profesores`
--
ALTER TABLE `profesores`
  ADD CONSTRAINT `profesores_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Filtros para la tabla `profesor_test_asignacion`
--
ALTER TABLE `profesor_test_asignacion`
  ADD CONSTRAINT `profesor_test_asignacion_profesor_id_foreign` FOREIGN KEY (`profesor_id`) REFERENCES `profesores` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `terman_opciones`
--
ALTER TABLE `terman_opciones`
  ADD CONSTRAINT `terman_opciones_pregunta_id_foreign` FOREIGN KEY (`pregunta_id`) REFERENCES `terman_preguntas` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `terman_preguntas`
--
ALTER TABLE `terman_preguntas`
  ADD CONSTRAINT `terman_preguntas_test_id_foreign` FOREIGN KEY (`test_id`) REFERENCES `terman_tests` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `terman_respuestas`
--
ALTER TABLE `terman_respuestas`
  ADD CONSTRAINT `terman_respuestas_alumno_id_foreign` FOREIGN KEY (`alumno_id`) REFERENCES `alumnos` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `terman_respuestas_pregunta_id_foreign` FOREIGN KEY (`pregunta_id`) REFERENCES `terman_preguntas` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `terman_respuestas_test_id_foreign` FOREIGN KEY (`test_id`) REFERENCES `terman_tests` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `terman_respuestas_profesor`
--
ALTER TABLE `terman_respuestas_profesor`
  ADD CONSTRAINT `terman_respuestas_profesor_ibfk_1` FOREIGN KEY (`profesor_id`) REFERENCES `profesores` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `terman_respuestas_profesor_ibfk_2` FOREIGN KEY (`test_id`) REFERENCES `terman_test_profesor` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `terman_respuestas_profesor_ibfk_3` FOREIGN KEY (`pregunta_id`) REFERENCES `terman_preguntas` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `terman_tests`
--
ALTER TABLE `terman_tests`
  ADD CONSTRAINT `terman_tests_alumno_id_foreign` FOREIGN KEY (`alumno_id`) REFERENCES `alumnos` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `terman_tests_ibfk_1` FOREIGN KEY (`test_asignado_id`) REFERENCES `alumno_test_asignacion` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `terman_test_profesor`
--
ALTER TABLE `terman_test_profesor`
  ADD CONSTRAINT `terman_test_profesor_ibfk_1` FOREIGN KEY (`profesor_id`) REFERENCES `profesores` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `terman_test_profesor_ibfk_2` FOREIGN KEY (`test_asignado_id`) REFERENCES `profesor_test_asignacion` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `tmms24_respuestas`
--
ALTER TABLE `tmms24_respuestas`
  ADD CONSTRAINT `tmms24_respuestas_alumno_id_foreign` FOREIGN KEY (`alumno_id`) REFERENCES `alumnos` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `tmms24_respuestas_profesor`
--
ALTER TABLE `tmms24_respuestas_profesor`
  ADD CONSTRAINT `tmms24_respuestas_profesor_ibfk_1` FOREIGN KEY (`profesor_id`) REFERENCES `profesores` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `tmms24_respuestas_profesor_ibfk_2` FOREIGN KEY (`test_asignado_id`) REFERENCES `profesor_test_asignacion` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `tmms24_tests`
--
ALTER TABLE `tmms24_tests`
  ADD CONSTRAINT `tmms24_tests_alumno_id_foreign` FOREIGN KEY (`alumno_id`) REFERENCES `alumnos` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `tmms24_test_profesor`
--
ALTER TABLE `tmms24_test_profesor`
  ADD CONSTRAINT `tmms24_test_profesor_ibfk_1` FOREIGN KEY (`profesor_id`) REFERENCES `profesores` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `tmms24_test_profesor_ibfk_2` FOREIGN KEY (`test_asignado_id`) REFERENCES `profesor_test_asignacion` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_rol_id_foreign` FOREIGN KEY (`rol_id`) REFERENCES `rol` (`idrol`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
