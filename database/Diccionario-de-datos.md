# Diccionario de datos – Sistema Web de Matrícula NEXO

## 1. Descripción

El diccionario de datos describe las tablas, campos, tipos de datos, restricciones y relaciones de la base de datos del Sistema Web de Matrícula del IESP Simón Bolívar.

## 2. Objetivo

Establecer una estructura organizada que garantice la integridad, seguridad y correcto almacenamiento de la información académica.

## 3. Tabla: roles

Almacena los tipos de usuarios del sistema.

| Campo | Tipo de dato | Restricción | Descripción |
|---|---|---|---|
| id_rol | INT | PK, AUTO_INCREMENT | Identificador del rol. |
| nombre | VARCHAR(50) | UNIQUE, NOT NULL | Nombre del rol. |
| descripcion | VARCHAR(200) | NULL | Descripción del rol. |

Roles previstos: Administrador, Personal de matrícula y Estudiante.

Requerimiento relacionado: RF01.

## 4. Tabla: usuarios

Almacena las cuentas de acceso al sistema.

| Campo | Tipo de dato | Restricción | Descripción |
|---|---|---|---|
| id_usuario | INT | PK, AUTO_INCREMENT | Identificador del usuario. |
| id_rol | INT | FK, NOT NULL | Rol asignado. |
| nombres | VARCHAR(100) | NOT NULL | Nombres del usuario. |
| apellidos | VARCHAR(100) | NOT NULL | Apellidos del usuario. |
| correo | VARCHAR(150) | UNIQUE, NOT NULL | Correo electrónico. |
| contrasena_hash | VARCHAR(255) | NOT NULL | Hash de la contraseña. |
| estado | BOOLEAN | DEFAULT TRUE | Estado de la cuenta. |
| fecha_registro | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Fecha de registro. |

Requerimiento relacionado: RF01.

## 5. Tabla: estudiantes

Almacena la información académica de los estudiantes.

| Campo | Tipo de dato | Restricción | Descripción |
|---|---|---|---|
| id_estudiante | INT | PK, AUTO_INCREMENT | Identificador del estudiante. |
| id_usuario | INT | FK, UNIQUE, NOT NULL | Cuenta asociada. |
| codigo | VARCHAR(20) | UNIQUE, NOT NULL | Código del estudiante. |
| dni | CHAR(8) | UNIQUE, NOT NULL | Documento de identidad. |
| telefono | VARCHAR(15) | NULL | Número de contacto. |
| direccion | VARCHAR(200) | NULL | Dirección del estudiante. |

Requerimiento relacionado: RF02.

## 6. Tabla: ciclos

Organiza los ciclos académicos.

| Campo | Tipo de dato | Restricción | Descripción |
|---|---|---|---|
| id_ciclo | INT | PK, AUTO_INCREMENT | Identificador del ciclo. |
| numero | INT | UNIQUE, NOT NULL | Número del ciclo. |
| nombre | VARCHAR(30) | NOT NULL | Nombre del ciclo. |

Requerimiento relacionado: RF03.

## 7. Tabla: periodos

Registra los periodos académicos disponibles.

| Campo | Tipo de dato | Restricción | Descripción |
|---|---|---|---|
| id_periodo | INT | PK, AUTO_INCREMENT | Identificador del periodo. |
| nombre | VARCHAR(30) | UNIQUE, NOT NULL | Nombre del periodo académico. |
| fecha_inicio | DATE | NOT NULL | Fecha de inicio. |
| fecha_fin | DATE | NOT NULL | Fecha de finalización. |
| estado | ENUM('Activo','Inactivo') | DEFAULT 'Activo' | Disponibilidad del periodo. |

Requerimiento relacionado: RF03.

## 8. Tabla: cursos

Almacena los cursos correspondientes a cada ciclo.

| Campo | Tipo de dato | Restricción | Descripción |
|---|---|---|---|
| id_curso | INT | PK, AUTO_INCREMENT | Identificador del curso. |
| id_ciclo | INT | FK, NOT NULL | Ciclo correspondiente. |
| codigo | VARCHAR(20) | UNIQUE, NOT NULL | Código del curso. |
| nombre | VARCHAR(150) | NOT NULL | Nombre del curso. |
| creditos | INT | NOT NULL | Cantidad de créditos. |
| estado | BOOLEAN | DEFAULT TRUE | Disponibilidad del curso. |

Requerimiento relacionado: RF03.

## 9. Tabla: horarios

Registra los horarios de los cursos por periodo académico.

| Campo | Tipo de dato | Restricción | Descripción |
|---|---|---|---|
| id_horario | INT | PK, AUTO_INCREMENT | Identificador del horario. |
| id_curso | INT | FK, NOT NULL | Curso correspondiente. |
| id_periodo | INT | FK, NOT NULL | Periodo académico. |
| dia | VARCHAR(15) | NOT NULL | Día de clases. |
| hora_inicio | TIME | NOT NULL | Hora de inicio. |
| hora_fin | TIME | NOT NULL | Hora de finalización. |
| aula | VARCHAR(30) | NULL | Aula asignada. |

Requerimiento relacionado: RF03.

## 10. Tabla: matriculas

Almacena las solicitudes de matrícula y sus estados.

| Campo | Tipo de dato | Restricción | Descripción |
|---|---|---|---|
| id_matricula | INT | PK, AUTO_INCREMENT | Identificador de matrícula. |
| id_estudiante | INT | FK, NOT NULL | Estudiante solicitante. |
| id_periodo | INT | FK, NOT NULL | Periodo académico. |
| fecha_solicitud | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Fecha de solicitud. |
| estado | ENUM('Pendiente','Aprobada','Observada') | DEFAULT 'Pendiente' | Estado de matrícula. |
| motivo_observacion | TEXT | NULL | Motivo de observación. |

Restricción adicional: combinación única de id_estudiante e id_periodo.

Requerimientos relacionados: RF04, RF05 y RF06.

## 11. Tabla: detalle_matricula

Relaciona cada matrícula con los horarios seleccionados.

| Campo | Tipo de dato | Restricción | Descripción |
|---|---|---|---|
| id_detalle | INT | PK, AUTO_INCREMENT | Identificador del detalle. |
| id_matricula | INT | FK, NOT NULL | Matrícula correspondiente. |
| id_horario | INT | FK, NOT NULL | Horario seleccionado. |

Restricción adicional: combinación única de id_matricula e id_horario.

Requerimientos relacionados: RF04 y RF07.

## 12. Abreviaturas

- PK: Clave primaria.
- FK: Clave foránea.
- UNIQUE: Valor único.
- NOT NULL: Campo obligatorio.
- AUTO_INCREMENT: Identificador incremental.
- DEFAULT: Valor predeterminado.

## 13. Requerimientos no funcionales relacionados

- RNF01: Seguridad y control de acceso.
- RNF03: Integridad y validación de datos.
- RNF04: Mantenibilidad del sistema.
- RNF06: Respaldo de la base de datos.

## 14. Criterios de aceptación

- [ ] Definir correctamente los tipos de datos.
- [ ] Establecer claves primarias y foráneas.
- [ ] Evitar registros duplicados.
- [ ] Validar campos obligatorios.
- [ ] Mantener la integridad referencial.
- [ ] Almacenar contraseñas mediante hash.

## 15. Seguimiento

Issue relacionado: #5.

Estado: Diseño preliminar pendiente de implementación y pruebas.
