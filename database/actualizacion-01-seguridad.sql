-- =========================================
-- PROYECTO NEXO - SISTEMA WEB DE MATRICULA
-- Actualizacion 01: Seguridad
-- Issue #6: Inicio de sesion y roles
-- Requerimiento: RNF01
-- =========================================

USE nexo_matricula;

CREATE TABLE IF NOT EXISTS intentos_login (
    correo VARCHAR(150) PRIMARY KEY,
    intentos INT NOT NULL DEFAULT 0,
    bloqueado_hasta DATETIME NULL
) ENGINE=InnoDB;

-- Verificar la creacion de la tabla

DESCRIBE intentos_login;