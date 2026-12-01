
-- =========================================
-- NEXO - SISTEMA WEB DE MATRÍCULA
-- IESP Simón Bolívar
-- Base de datos: nexo_matricula
-- =========================================

CREATE DATABASE IF NOT EXISTS nexo_matricula
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE nexo_matricula;

-- =========================================
-- 1. TABLA ROLES
-- Requerimiento: RF01
-- =========================================

CREATE TABLE roles (
    id_rol INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL UNIQUE,
    descripcion VARCHAR(200)
) ENGINE=InnoDB;

-- =========================================
-- 2. TABLA USUARIOS
-- Requerimiento: RF01
-- =========================================

CREATE TABLE usuarios (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    id_rol INT NOT NULL,
    nombres VARCHAR(100) NOT NULL,
    apellidos VARCHAR(100) NOT NULL,
    correo VARCHAR(150) NOT NULL UNIQUE,
    contrasena_hash VARCHAR(255) NOT NULL,
    estado BOOLEAN NOT NULL DEFAULT TRUE,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (id_rol)
        REFERENCES roles(id_rol)
) ENGINE=InnoDB;

-- =========================================
-- 3. TABLA ESTUDIANTES
-- Requerimiento: RF02
-- =========================================

CREATE TABLE estudiantes (
    id_estudiante INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL UNIQUE,
    codigo VARCHAR(20) NOT NULL UNIQUE,
    dni CHAR(8) NOT NULL UNIQUE,
    telefono VARCHAR(15),
    direccion VARCHAR(200),

    FOREIGN KEY (id_usuario)
        REFERENCES usuarios(id_usuario)
) ENGINE=InnoDB;

-- =========================================
-- 4. TABLA CICLOS
-- Requerimiento: RF03
-- =========================================

CREATE TABLE ciclos (
    id_ciclo INT AUTO_INCREMENT PRIMARY KEY,
    numero INT NOT NULL UNIQUE,
    nombre VARCHAR(30) NOT NULL
) ENGINE=InnoDB;

-- =========================================
-- 5. TABLA PERIODOS
-- Requerimiento: RF03
-- =========================================

CREATE TABLE periodos (
    id_periodo INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(30) NOT NULL UNIQUE,
    fecha_inicio DATE NOT NULL,
    fecha_fin DATE NOT NULL,
    estado ENUM('Activo', 'Inactivo')
        NOT NULL DEFAULT 'Activo',

    CHECK (fecha_fin >= fecha_inicio)
) ENGINE=InnoDB;

-- =========================================
-- 6. TABLA CURSOS
-- Requerimiento: RF03
-- =========================================

CREATE TABLE cursos (
    id_curso INT AUTO_INCREMENT PRIMARY KEY,
    id_ciclo INT NOT NULL,
    codigo VARCHAR(20) NOT NULL UNIQUE,
    nombre VARCHAR(150) NOT NULL,
    creditos INT NOT NULL,
    estado BOOLEAN NOT NULL DEFAULT TRUE,

    CHECK (creditos > 0),

    FOREIGN KEY (id_ciclo)
        REFERENCES ciclos(id_ciclo)
) ENGINE=InnoDB;

-- =========================================
-- 7. TABLA HORARIOS
-- Requerimiento: RF03
-- =========================================

CREATE TABLE horarios (
    id_horario INT AUTO_INCREMENT PRIMARY KEY,
    id_curso INT NOT NULL,
    id_periodo INT NOT NULL,
    dia VARCHAR(15) NOT NULL,
    hora_inicio TIME NOT NULL,
    hora_fin TIME NOT NULL,
    aula VARCHAR(30),

    CHECK (hora_fin > hora_inicio),

    FOREIGN KEY (id_curso)
        REFERENCES cursos(id_curso),

    FOREIGN KEY (id_periodo)
        REFERENCES periodos(id_periodo)
) ENGINE=InnoDB;

-- =========================================
-- 8. TABLA MATRICULAS
-- Requerimientos: RF04, RF05 y RF06
-- =========================================

CREATE TABLE matriculas (
    id_matricula INT AUTO_INCREMENT PRIMARY KEY,
    id_estudiante INT NOT NULL,
    id_periodo INT NOT NULL,
    fecha_solicitud TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    estado ENUM(
        'Pendiente',
        'Aprobada',
        'Observada'
    ) NOT NULL DEFAULT 'Pendiente',

    motivo_observacion TEXT,

    UNIQUE (id_estudiante, id_periodo),

    CHECK (
        estado <> 'Observada'
        OR (
            motivo_observacion IS NOT NULL
            AND CHAR_LENGTH(TRIM(motivo_observacion)) > 0
        )
    ),

    FOREIGN KEY (id_estudiante)
        REFERENCES estudiantes(id_estudiante),

    FOREIGN KEY (id_periodo)
        REFERENCES periodos(id_periodo)
) ENGINE=InnoDB;

-- =========================================
-- 9. TABLA DETALLE MATRICULA
-- Requerimientos: RF04 y RF07
-- =========================================

CREATE TABLE detalle_matricula (
    id_detalle INT AUTO_INCREMENT PRIMARY KEY,
    id_matricula INT NOT NULL,
    id_horario INT NOT NULL,

    UNIQUE (id_matricula, id_horario),

    FOREIGN KEY (id_matricula)
        REFERENCES matriculas(id_matricula),

    FOREIGN KEY (id_horario)
        REFERENCES horarios(id_horario)
) ENGINE=InnoDB;

-- =========================================
-- DATOS INICIALES: ROLES
-- =========================================

INSERT INTO roles (nombre, descripcion) VALUES
('Administrador', 'Gestion general del sistema'),
('Personal de matricula', 'Revision de solicitudes'),
('Estudiante', 'Registro y consulta de matriculas');

-- =========================================
-- DATOS INICIALES: CICLOS
-- =========================================

INSERT INTO ciclos (numero, nombre) VALUES
(1, 'Primer ciclo'),
(2, 'Segundo ciclo'),
(3, 'Tercer ciclo'),
(4, 'Cuarto ciclo'),
(5, 'Quinto ciclo'),
(6, 'Sexto ciclo');

-- =========================================
-- VERIFICACION
-- =========================================

SHOW TABLES;

SELECT * FROM roles;

SELECT * FROM ciclos;
