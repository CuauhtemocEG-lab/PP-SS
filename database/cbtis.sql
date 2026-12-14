-- =====================================================================
--  Sistema de Vinculación CBTis 134
--  Servicio Social, Prácticas Profesionales y Encuesta de Egresados
--
--  Base de datos: MySQL 5.7+ / MariaDB 10.3+
--  Importar con:   mysql -u root -p < database/cbtis.sql
--  o desde phpMyAdmin > Importar.
--
--  Usuario administrador inicial (cámbialo al entrar por primera vez):
--     Correo:      vinculacion@cbtis134.edu.mx
--     Contraseña:  Cbtis134*
-- =====================================================================

SET NAMES utf8mb4;
SET time_zone = '-06:00';
SET FOREIGN_KEY_CHECKS = 0;

CREATE DATABASE IF NOT EXISTS `cbtis`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `cbtis`;

DROP TABLE IF EXISTS `encuesta`;
DROP TABLE IF EXISTS `StatusSS`;
DROP TABLE IF EXISTS `StatusPP`;
DROP TABLE IF EXISTS `servicios`;
DROP TABLE IF EXISTS `practicas`;
DROP TABLE IF EXISTS `convenios`;
DROP TABLE IF EXISTS `empresas`;
DROP TABLE IF EXISTS `alumnos`;
DROP TABLE IF EXISTS `usuarios`;
DROP TABLE IF EXISTS `tipo_usuario`;
DROP TABLE IF EXISTS `FechaPP`;
DROP TABLE IF EXISTS `FechaSS`;
DROP TABLE IF EXISTS `formatos`;

-- ---------------------------------------------------------------------
-- Roles
-- ---------------------------------------------------------------------
CREATE TABLE `tipo_usuario` (
  `id`   TINYINT UNSIGNED NOT NULL,
  `tipo` VARCHAR(50)      NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `tipo_usuario` (`id`, `tipo`) VALUES
  (1, 'Administrador de Vinculación'),
  (2, 'Alumno'),
  (3, 'Administrador de Servicio Social');

-- ---------------------------------------------------------------------
-- Cuentas de acceso (alumnos y administradores)
--   usuario = Número de control (14 dígitos) para alumnos
-- ---------------------------------------------------------------------
CREATE TABLE `usuarios` (
  `id`               INT UNSIGNED     NOT NULL AUTO_INCREMENT,
  `usuario`          VARCHAR(30)      NOT NULL,
  `password`         VARCHAR(255)     NOT NULL,
  `nombre`           VARCHAR(100)     NOT NULL,
  `correo`           VARCHAR(120)     NOT NULL,
  `last_session`     DATETIME         NULL DEFAULT NULL,
  `activacion`       TINYINT(1)       NOT NULL DEFAULT 0,
  `token`            VARCHAR(64)      NULL DEFAULT NULL,
  `token_password`   VARCHAR(64)      NULL DEFAULT NULL,
  `password_request` TINYINT(1)       NOT NULL DEFAULT 0,
  `id_tipo`          TINYINT UNSIGNED NOT NULL DEFAULT 2,
  `created_at`       TIMESTAMP        NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_usuarios_usuario` (`usuario`),
  UNIQUE KEY `uk_usuarios_correo` (`correo`),
  KEY `idx_usuarios_tipo` (`id_tipo`),
  CONSTRAINT `fk_usuarios_tipo` FOREIGN KEY (`id_tipo`) REFERENCES `tipo_usuario` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Datos personales y escolares del alumno (1 a 1 con usuarios)
-- ---------------------------------------------------------------------
CREATE TABLE `alumnos` (
  `id_alumno`    INT UNSIGNED     NOT NULL,
  `Matricula`    VARCHAR(20)      NOT NULL,
  `nombre`       VARCHAR(60)      NULL DEFAULT NULL,
  `apellidoP`    VARCHAR(60)      NULL DEFAULT NULL,
  `apellidoM`    VARCHAR(60)      NULL DEFAULT NULL,
  `Sexo`         VARCHAR(10)      NULL DEFAULT NULL,
  `telefono`     VARCHAR(15)      NULL DEFAULT NULL,
  `edad`         TINYINT UNSIGNED NULL DEFAULT NULL,
  `domicilio`    VARCHAR(150)     NULL DEFAULT NULL,
  `ciudad`       VARCHAR(80)      NULL DEFAULT NULL,
  `cp`           VARCHAR(5)       NULL DEFAULT NULL,
  `colonia`      VARCHAR(80)      NULL DEFAULT NULL,
  `semestre`     TINYINT UNSIGNED NULL DEFAULT NULL,
  `grupo`        VARCHAR(2)       NULL DEFAULT NULL,
  `turno`        VARCHAR(12)      NULL DEFAULT NULL,
  `especialidad` VARCHAR(60)      NULL DEFAULT NULL,
  `updated_at`   TIMESTAMP        NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_alumno`),
  UNIQUE KEY `uk_alumnos_matricula` (`Matricula`),
  KEY `idx_alumnos_especialidad` (`especialidad`),
  KEY `idx_alumnos_turno` (`turno`),
  CONSTRAINT `fk_alumnos_usuario` FOREIGN KEY (`id_alumno`) REFERENCES `usuarios` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Empresas / dependencias
--   id_usuario: alumno que la registró (NULL si la dio de alta Vinculación)
-- ---------------------------------------------------------------------
CREATE TABLE `empresas` (
  `id_empresa`       BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_usuario`       INT UNSIGNED    NULL DEFAULT NULL,
  `grado`            VARCHAR(10)     NULL DEFAULT NULL,
  `nombre_encargado` VARCHAR(120)    NULL DEFAULT NULL,
  `cargo`            VARCHAR(80)     NULL DEFAULT NULL,
  `oficio`           VARCHAR(60)     NULL DEFAULT NULL,
  `fecha`            DATE            NULL DEFAULT NULL,
  `nombre_empresa`   VARCHAR(200)    NOT NULL,
  `correo`           VARCHAR(120)    NULL DEFAULT NULL,
  `rfc`              VARCHAR(13)     NULL DEFAULT NULL,
  `telefono`         VARCHAR(15)     NULL DEFAULT NULL,
  `tipo_org`         VARCHAR(80)     NULL DEFAULT NULL,
  `giro_org`         VARCHAR(80)     NULL DEFAULT NULL,
  `tamanio_org`      VARCHAR(30)     NULL DEFAULT NULL,
  `sector`           VARCHAR(10)     NULL DEFAULT NULL,
  `web`              VARCHAR(150)    NULL DEFAULT NULL,
  `domicilio`        VARCHAR(150)    NULL DEFAULT NULL,
  `ciudad`           VARCHAR(80)     NULL DEFAULT NULL,
  `colonia`          VARCHAR(80)     NULL DEFAULT NULL,
  `cp`               VARCHAR(5)      NULL DEFAULT NULL,
  `archivo_sat`      VARCHAR(255)    NULL DEFAULT NULL,
  `created_at`       TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_empresa`),
  KEY `idx_empresas_nombre` (`nombre_empresa`),
  KEY `idx_empresas_sector` (`sector`),
  KEY `idx_empresas_usuario` (`id_usuario`),
  CONSTRAINT `fk_empresas_usuario` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id`)
    ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Convenios (una empresa tiene como máximo un convenio vigente)
-- ---------------------------------------------------------------------
CREATE TABLE `convenios` (
  `id_convenio`   INT UNSIGNED    NOT NULL AUTO_INCREMENT,
  `id_empresa`    BIGINT UNSIGNED NOT NULL,
  `fecha_inicio`  DATE            NOT NULL,
  `fecha_termino` DATE            NOT NULL,
  `denominar`     VARCHAR(200)    NOT NULL,
  `created_at`    TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_convenio`),
  UNIQUE KEY `uk_convenios_empresa` (`id_empresa`),
  CONSTRAINT `fk_convenios_empresa` FOREIGN KEY (`id_empresa`) REFERENCES `empresas` (`id_empresa`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Prácticas Profesionales (1 registro por alumno)
--   id_convenio: id de la empresa con convenio donde realiza las prácticas
--   informe_N:   archivo PDF del informe N
-- ---------------------------------------------------------------------
CREATE TABLE `practicas` (
  `Matricula`    VARCHAR(20)     NOT NULL,
  `id_convenio`  BIGINT UNSIGNED NULL DEFAULT NULL,
  `grado_tutor`  VARCHAR(10)     NULL DEFAULT NULL,
  `nombre_tutor` VARCHAR(120)    NULL DEFAULT NULL,
  `cargo_tutor`  VARCHAR(80)     NULL DEFAULT NULL,
  `area`         VARCHAR(120)    NULL DEFAULT NULL,
  `informe_1`    VARCHAR(255)    NULL DEFAULT NULL,
  `informe_2`    VARCHAR(255)    NULL DEFAULT NULL,
  `informe_3`    VARCHAR(255)    NULL DEFAULT NULL,
  PRIMARY KEY (`Matricula`),
  KEY `idx_practicas_empresa` (`id_convenio`),
  CONSTRAINT `fk_practicas_alumno` FOREIGN KEY (`Matricula`) REFERENCES `alumnos` (`Matricula`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_practicas_empresa` FOREIGN KEY (`id_convenio`) REFERENCES `empresas` (`id_empresa`)
    ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Servicio Social (1 registro por alumno)
-- ---------------------------------------------------------------------
CREATE TABLE `servicios` (
  `Matricula`    VARCHAR(20)     NOT NULL,
  `id_convenio`  BIGINT UNSIGNED NULL DEFAULT NULL,
  `grado_tutor`  VARCHAR(10)     NULL DEFAULT NULL,
  `nombre_tutor` VARCHAR(120)    NULL DEFAULT NULL,
  `cargo_tutor`  VARCHAR(80)     NULL DEFAULT NULL,
  `area`         VARCHAR(120)    NULL DEFAULT NULL,
  `informe_1`    VARCHAR(255)    NULL DEFAULT NULL,
  `informe_2`    VARCHAR(255)    NULL DEFAULT NULL,
  `informe_3`    VARCHAR(255)    NULL DEFAULT NULL,
  `informe_4`    VARCHAR(255)    NULL DEFAULT NULL,
  PRIMARY KEY (`Matricula`),
  KEY `idx_servicios_empresa` (`id_convenio`),
  CONSTRAINT `fk_servicios_alumno` FOREIGN KEY (`Matricula`) REFERENCES `alumnos` (`Matricula`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_servicios_empresa` FOREIGN KEY (`id_convenio`) REFERENCES `empresas` (`id_empresa`)
    ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Estatus de revisión de informes: 'Correcto' | 'En Revision' | 'Incorrecto'
-- ---------------------------------------------------------------------
CREATE TABLE `StatusPP` (
  `Matricula`      VARCHAR(20) NOT NULL,
  `statusInforme1` VARCHAR(15) NOT NULL DEFAULT 'En Revision',
  `statusInforme2` VARCHAR(15) NOT NULL DEFAULT 'En Revision',
  `statusInforme3` VARCHAR(15) NOT NULL DEFAULT 'En Revision',
  PRIMARY KEY (`Matricula`),
  CONSTRAINT `fk_statuspp_alumno` FOREIGN KEY (`Matricula`) REFERENCES `alumnos` (`Matricula`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `StatusSS` (
  `Matricula`      VARCHAR(20) NOT NULL,
  `statusInforme1` VARCHAR(15) NOT NULL DEFAULT 'En Revision',
  `statusInforme2` VARCHAR(15) NOT NULL DEFAULT 'En Revision',
  `statusInforme3` VARCHAR(15) NOT NULL DEFAULT 'En Revision',
  `statusInforme4` VARCHAR(15) NOT NULL DEFAULT 'En Revision',
  PRIMARY KEY (`Matricula`),
  CONSTRAINT `fk_statusss_alumno` FOREIGN KEY (`Matricula`) REFERENCES `alumnos` (`Matricula`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Periodos y fechas de entrega de informes (una sola fila, id = 1)
-- ---------------------------------------------------------------------
CREATE TABLE `FechaPP` (
  `id`              TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `fecha_inicio`    DATE NULL DEFAULT NULL,
  `fecha_termino`   DATE NULL DEFAULT NULL,
  `fecha_informe_1` DATE NULL DEFAULT NULL,
  `fecha_informe_2` DATE NULL DEFAULT NULL,
  `fecha_informe_3` DATE NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `FechaSS` (
  `id`              TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `fecha_inicio`    DATE NULL DEFAULT NULL,
  `fecha_termino`   DATE NULL DEFAULT NULL,
  `fecha_informe_1` DATE NULL DEFAULT NULL,
  `fecha_informe_2` DATE NULL DEFAULT NULL,
  `fecha_informe_3` DATE NULL DEFAULT NULL,
  `fecha_informe_4` DATE NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `FechaPP` (`id`) VALUES (1);
INSERT INTO `FechaSS` (`id`) VALUES (1);

-- ---------------------------------------------------------------------
-- Plantillas Word (.docx) usadas para generar documentos (una fila, id = 1)
--   Los archivos viven en storage/plantillas/
-- ---------------------------------------------------------------------
CREATE TABLE `formatos` (
  `id`               TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `formato_pp`       VARCHAR(255) NULL DEFAULT NULL COMMENT 'Carta de presentación P.P.',
  `formato_ss`       VARCHAR(255) NULL DEFAULT NULL COMMENT 'Carta de presentación S.S.',
  `formato_convenio` VARCHAR(255) NULL DEFAULT NULL COMMENT 'Convenio de colaboración',
  `liberacion_pp`    VARCHAR(255) NULL DEFAULT NULL COMMENT 'Carta de liberación P.P.',
  `liberacion_ss`    VARCHAR(255) NULL DEFAULT NULL COMMENT 'Carta de liberación S.S.',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `formatos` (`id`, `formato_pp`, `formato_ss`, `formato_convenio`, `liberacion_pp`, `liberacion_ss`) VALUES
  (1, 'Presentacion.docx', 'PresentacionSS.docx', 'Convenio.docx', 'liberacionPP.docx', 'liberacionSS.docx');

-- ---------------------------------------------------------------------
-- Encuesta de egresados (una por alumno)
--   pregunta17       actividad después del bachillerato
--   pregunta18..26   satisfacción (1 = Nada ... 4 = Mucho)
--   pregunta27       autorización de uso de datos ('Acepto')
-- ---------------------------------------------------------------------
CREATE TABLE `encuesta` (
  `id_encuesta` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `Matricula`   VARCHAR(20)  NOT NULL,
  `plantel`     VARCHAR(10)  NOT NULL,
  `No_plantel`  VARCHAR(10)  NOT NULL,
  `grupo`       VARCHAR(10)  NOT NULL,
  `apellidoP`   VARCHAR(60)  NOT NULL,
  `apellidoM`   VARCHAR(60)  NOT NULL,
  `nombre`      VARCHAR(80)  NOT NULL,
  `noControl`   VARCHAR(20)  NOT NULL,
  `genero`      VARCHAR(10)  NOT NULL,
  `curp`        VARCHAR(18)  NOT NULL,
  `carrera`     VARCHAR(80)  NOT NULL,
  `turno`       VARCHAR(12)  NOT NULL,
  `claveLada`   VARCHAR(5)   NOT NULL,
  `fijo`        VARCHAR(15)  NOT NULL,
  `fijo2`       VARCHAR(15)  NULL DEFAULT NULL,
  `celular`     VARCHAR(15)  NOT NULL,
  `correo`      VARCHAR(120) NOT NULL,
  `correo2`     VARCHAR(120) NULL DEFAULT NULL,
  `pregunta17`  VARCHAR(150) NOT NULL,
  `pregunta18`  TINYINT UNSIGNED NOT NULL,
  `pregunta19`  TINYINT UNSIGNED NOT NULL,
  `pregunta20`  TINYINT UNSIGNED NOT NULL,
  `pregunta21`  TINYINT UNSIGNED NOT NULL,
  `pregunta22`  TINYINT UNSIGNED NOT NULL,
  `pregunta23`  TINYINT UNSIGNED NOT NULL,
  `pregunta24`  TINYINT UNSIGNED NOT NULL,
  `pregunta25`  TINYINT UNSIGNED NOT NULL,
  `pregunta26`  TINYINT UNSIGNED NOT NULL,
  `pregunta27`  VARCHAR(10)  NOT NULL,
  `horaInicio`  DATETIME     NULL DEFAULT NULL,
  `horaFin`     DATETIME     NULL DEFAULT NULL,
  PRIMARY KEY (`id_encuesta`),
  UNIQUE KEY `uk_encuesta_matricula` (`Matricula`),
  KEY `idx_encuesta_carrera` (`carrera`),
  CONSTRAINT `fk_encuesta_alumno` FOREIGN KEY (`Matricula`) REFERENCES `alumnos` (`Matricula`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Datos iniciales: administrador de Vinculación
--   Contraseña: Cbtis134*   (hash bcrypt generado con password_hash)
-- ---------------------------------------------------------------------
INSERT INTO `usuarios` (`usuario`, `password`, `nombre`, `correo`, `activacion`, `id_tipo`) VALUES
  ('admin', '$2y$12$F9OcYrsVdoQRfhXOrQI2aujsWG8iBoESD35YoDZ6eg.CWUHOffqny', 'Departamento de Vinculación', 'vinculacion@cbtis134.edu.mx', 1, 1);

SET FOREIGN_KEY_CHECKS = 1;
