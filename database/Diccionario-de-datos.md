
# DICCIONARIO DE DATOS

## NEXO – Sistema Web de Matrícula

- **Institución:** IESP Simón Bolívar
- **Base de datos:** nexo_matricula
- **Motor:** MySQL/MariaDB
- **Versión:** 1.1
- **Fecha de actualización:** 01/12/2026
- **Total de tablas:** 10

## 1. Introducción

El presente diccionario de datos describe las tablas, campos,
restricciones y relaciones que conforman la base de datos del
sistema web de matrícula NEXO.

Su finalidad es facilitar la comprensión, mantenimiento,
integración y actualización de la información del sistema.

## 2. Convenciones

| Abreviatura | Significado |
|---|---|
| PK | Clave primaria |
| FK | Clave foránea |
| AI | Autoincremental |
| NN | No admite valores nulos |
| UQ | Valor único |
| DEFAULT | Valor predeterminado |

## 3. Resumen de tablas

| N.º | Tabla | Descripción |
|---|---|---|
| 1 | roles | Tipos de usuarios del sistema. |
| 2 | usuarios | Cuentas de acceso. |
| 3 | estudiantes | Información de estudiantes. |
| 4 | ciclos | Ciclos académicos. |
| 5 | periodos | Periodos académicos. |
| 6 | cursos | Cursos disponibles. |
| 7 | horarios | Horarios y aulas. |
| 8 | matriculas | Solicitudes de matrícula. |
| 9 | detalle_matricula | Horarios asociados a cada matrícula. |
| 10 | intentos_login | Control de intentos fallidos de acceso. |

## 4. Descripción de tablas

### 4.1. Tabla: roles

Almacena los roles que determinan los permisos de acceso.

| Campo | Tipo | Restricción | Descripción |
|---|---|---|---|
| id_rol | INT | PK, AI | Identificador del rol. |
| nombre | VARCHAR | NN, UQ | Nombre del rol. |
| descripcion | VARCHAR | Opcional | Descripción del rol. |

Roles definidos:

- Administrador.
- Personal de matricula.
- Estudiante.

### 4.2. Tabla: usuarios

Almacena las cuentas de acceso y credenciales de los usuarios.

| Campo | Tipo | Restricción | Descripción |
|---|---|---|---|
| id_usuario | INT | PK, AI | Identificador del usuario. |
| id_rol | INT | FK, NN | Rol asignado. |
| nombres | VARCHAR | NN | Nombres del usuario. |
| apellidos | VARCHAR | NN | Apellidos del usuario. |
| correo | VARCHAR | NN, UQ | Correo de acceso. |
| contrasena_hash | VARCHAR(255) | NN | Contraseña protegida mediante hash. |
| estado | BOOLEAN | DEFAULT TRUE | Estado de la cuenta. |
| fecha_registro | TIMESTAMP | Fecha automática | Fecha de creación de la cuenta. |

Clave foránea:

- id_rol referencia a roles(id_rol).

Estados:

- 1: Activo.
- 0: Inactivo.

### 4.3. Tabla: estudiantes

Almacena los datos académicos y personales de los estudiantes.

| Campo | Tipo | Restricción | Descripción |
|---|---|---|---|
| id_estudiante | INT | PK, AI | Identificador del estudiante. |
| id_usuario | INT | FK, NN, UQ | Cuenta asociada. |
| codigo | VARCHAR | NN, UQ | Código del estudiante. |
| dni | CHAR(8) | NN, UQ | Documento de identidad. |
| telefono | VARCHAR | Opcional | Número telefónico. |
| direccion | VARCHAR | Opcional | Dirección del estudiante. |

Clave foránea:

- id_usuario referencia a usuarios(id_usuario).

### 4.4. Tabla: ciclos

Organiza los cursos según los ciclos académicos.

| Campo | Tipo | Restricción | Descripción |
|---|---|---|---|
| id_ciclo | INT | PK, AI | Identificador del ciclo. |
| numero | INT | NN, UQ | Número del ciclo académico. |
| nombre | VARCHAR | NN | Nombre del ciclo. |

Datos iniciales:

- Primer ciclo.
- Segundo ciclo.
- Tercer ciclo.
- Cuarto ciclo.
- Quinto ciclo.
- Sexto ciclo.

### 4.5. Tabla: periodos

Permite administrar los periodos académicos.

| Campo | Tipo | Restricción | Descripción |
|---|---|---|---|
| id_periodo | INT | PK, AI | Identificador del periodo. |
| nombre | VARCHAR | NN, UQ | Nombre del periodo académico. |
| fecha_inicio | DATE | NN | Fecha de inicio. |
| fecha_fin | DATE | NN | Fecha de finalización. |
| estado | ENUM | DEFAULT Activo | Disponibilidad del periodo. |

Estados permitidos:

- Activo.
- Inactivo.

Regla de negocio:

- La fecha de finalización debe ser posterior a la fecha de inicio.

### 4.6. Tabla: cursos

Almacena los cursos correspondientes a los ciclos académicos.

| Campo | Tipo | Restricción | Descripción |
|---|---|---|---|
| id_curso | INT | PK, AI | Identificador del curso. |
| id_ciclo | INT | FK, NN | Ciclo al que pertenece. |
| codigo | VARCHAR | NN, UQ | Código del curso. |
| nombre | VARCHAR | NN | Nombre del curso. |
| creditos | INT | NN | Cantidad de créditos. |
| estado | BOOLEAN | DEFAULT TRUE | Disponibilidad del curso. |

Clave foránea:

- id_ciclo referencia a ciclos(id_ciclo).

Reglas de negocio:

- Los créditos deben ser mayores que cero.
- Los cursos pueden activarse o desactivarse.
- La desactivación conserva el historial académico.

### 4.7. Tabla: horarios

Almacena los horarios asociados a cursos y periodos académicos.

| Campo | Tipo | Restricción | Descripción |
|---|---|---|---|
| id_horario | INT | PK, AI | Identificador del horario. |
| id_curso | INT | FK, NN | Curso asociado. |
| id_periodo | INT | FK, NN | Periodo académico. |
| dia | VARCHAR | NN | Día de la semana. |
| hora_inicio | TIME | NN | Hora de inicio. |
| hora_fin | TIME | NN | Hora de finalización. |
| aula | VARCHAR | Según esquema SQL | Aula asignada. |

Claves foráneas:

- id_curso referencia a cursos(id_curso).
- id_periodo referencia a periodos(id_periodo).

Reglas de negocio:

- La hora de finalización debe ser posterior a la de inicio.
- No deben existir cruces de horarios en una misma aula y periodo.
- Los horarios asociados a matrículas no pueden editarse
  ni eliminarse mediante el módulo académico.

### 4.8. Tabla: matriculas

Almacena las solicitudes de matrícula de los estudiantes.

| Campo | Tipo | Restricción | Descripción |
|---|---|---|---|
| id_matricula | INT | PK, AI | Identificador de matrícula. |
| id_estudiante | INT | FK, NN | Estudiante asociado. |
| id_periodo | INT | FK, NN | Periodo académico. |
| fecha_solicitud | TIMESTAMP | Fecha automática | Fecha de registro. |
| estado | ENUM | DEFAULT Pendiente | Estado de la solicitud. |
| motivo_observacion | TEXT | NULL | Motivo de observación. |

Claves foráneas:

- id_estudiante referencia a estudiantes(id_estudiante).
- id_periodo referencia a periodos(id_periodo).

Estados permitidos:

- Pendiente.
- Aprobada.
- Observada.

Reglas de negocio:

- Un estudiante solo puede registrar una matrícula por periodo.
- Toda matrícula comienza en estado Pendiente.
- Una matrícula observada requiere un motivo obligatorio.
- Solo los usuarios autorizados pueden aprobar u observar solicitudes.

Restricción de unicidad:

- UNIQUE(id_estudiante, id_periodo).

### 4.9. Tabla: detalle_matricula

Relaciona cada matrícula con los horarios seleccionados.

| Campo | Tipo | Restricción | Descripción |
|---|---|---|---|
| id_detalle | INT | PK, AI | Identificador del detalle. |
| id_matricula | INT | FK, NN | Matrícula asociada. |
| id_horario | INT | FK, NN | Horario seleccionado. |

Claves foráneas:

- id_matricula referencia a matriculas(id_matricula).
- id_horario referencia a horarios(id_horario).

Restricción de unicidad:

- UNIQUE(id_matricula, id_horario).

Reglas de negocio:

- Una matrícula puede contener varios horarios.
- No se permite registrar el mismo horario dos veces.
- El backend valida los cursos y los cruces de horarios.

### 4.10. Tabla: intentos_login

Almacena los intentos fallidos de autenticación y permite
establecer bloqueos temporales.

| Campo | Tipo | Restricción | Descripción |
|---|---|---|---|
| correo | VARCHAR(150) | PK | Correo utilizado en el intento. |
| intentos | INT | NN, DEFAULT 0 | Cantidad de intentos fallidos. |
| bloqueado_hasta | DATETIME | NULL | Finalización del bloqueo temporal. |

Reglas de funcionamiento:

- Se contabilizan los intentos fallidos por correo.
- Se establece un bloqueo temporal después de cinco intentos.
- La duración prevista del bloqueo es de cinco minutos.
- Después de una autenticación exitosa se eliminan los intentos.
- No se almacenan contraseñas en esta tabla.
- No contiene claves foráneas.

Script de implementación:

database/actualizacion-01-seguridad.sql

## 5. Integridad de datos

La base de datos utiliza los siguientes mecanismos:

- Claves primarias.
- Claves foráneas.
- Restricciones de unicidad.
- Validaciones de fechas y horarios.
- Restricciones de valores permitidos.
- Transacciones para operaciones relacionadas.
- Validaciones adicionales mediante PHP.

## 6. Seguridad de los datos

El sistema incorpora:

- Almacenamiento de contraseñas mediante hash.
- Consultas preparadas mediante PDO.
- Control de sesiones y roles.
- Protección CSRF.
- Control de intentos fallidos.
- Validación de datos del lado del servidor.
- Configuración privada de conexión mediante config.local.php.

## 7. Control de versiones

| Versión | Descripción |
|---|---|
| 1.0 | Diseño inicial de nueve tablas académicas. |
| 1.1 | Incorporación de la tabla intentos_login. |

## 8. Observaciones

Las longitudes exactas de los campos VARCHAR y demás
restricciones físicas se encuentran definidas en los scripts SQL.

Las reglas de negocio implementadas mediante PHP deben
verificarse durante las pruebas funcionales del sistema.

## 9. Conclusión

El diccionario de datos proporciona una referencia para el
desarrollo, integración y mantenimiento de NEXO, facilitando
la comprensión de su estructura y la integridad de la información.
