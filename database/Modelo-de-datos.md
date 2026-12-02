
# MODELO DE DATOS

## NEXO – Sistema Web de Matrícula

- **Institución:** IESP Simón Bolívar
- **Base de datos:** nexo_matricula
- **Motor:** MySQL/MariaDB
- **Modelo:** Relacional
- **Versión:** 1.1
- **Fecha de actualización:** 01/12/2026
- **Total de tablas:** 10

## 1. Introducción

El modelo de datos de NEXO ha sido diseñado para almacenar
y organizar la información relacionada con el proceso de
matrícula del IESP Simón Bolívar.

Su estructura permite gestionar usuarios, estudiantes,
cursos, ciclos, periodos académicos, horarios y solicitudes
de matrícula, incorporando mecanismos de integridad y seguridad.

## 2. Objetivos del modelo

- Centralizar la información académica.
- Reducir la duplicidad de datos.
- Garantizar la integridad referencial.
- Facilitar las consultas y reportes.
- Mantener el historial de matrículas.
- Proteger las credenciales de acceso.
- Facilitar el mantenimiento del sistema.

## 3. Entidades principales

| Entidad | Responsabilidad |
|---|---|
| roles | Administrar los tipos de usuarios. |
| usuarios | Gestionar las cuentas de acceso. |
| estudiantes | Almacenar información de estudiantes. |
| ciclos | Organizar los ciclos académicos. |
| periodos | Administrar los periodos académicos. |
| cursos | Gestionar la oferta de cursos. |
| horarios | Organizar horarios y aulas. |
| matriculas | Gestionar solicitudes de matrícula. |
| detalle_matricula | Relacionar matrículas y horarios. |
| intentos_login | Controlar intentos fallidos de acceso. |

## 4. Diagrama entidad-relación

```mermaid
erDiagram

    ROLES ||--o{ USUARIOS : asigna
    USUARIOS ||--o| ESTUDIANTES : identifica
    CICLOS ||--o{ CURSOS : contiene
    CURSOS ||--o{ HORARIOS : dispone
    PERIODOS ||--o{ HORARIOS : organiza
    ESTUDIANTES ||--o{ MATRICULAS : registra
    PERIODOS ||--o{ MATRICULAS : comprende
    MATRICULAS ||--o{ DETALLE_MATRICULA : contiene
    HORARIOS ||--o{ DETALLE_MATRICULA : pertenece

    ROLES {
        int id_rol PK
        varchar nombre UK
        varchar descripcion
    }

    USUARIOS {
        int id_usuario PK
        int id_rol FK
        varchar nombres
        varchar apellidos
        varchar correo UK
        varchar contrasena_hash
        boolean estado
        timestamp fecha_registro
    }

    ESTUDIANTES {
        int id_estudiante PK
        int id_usuario FK,UK
        varchar codigo UK
        char dni UK
        varchar telefono
        varchar direccion
    }

    CICLOS {
        int id_ciclo PK
        int numero UK
        varchar nombre
    }

    PERIODOS {
        int id_periodo PK
        varchar nombre UK
        date fecha_inicio
        date fecha_fin
        enum estado
    }

    CURSOS {
        int id_curso PK
        int id_ciclo FK
        varchar codigo UK
        varchar nombre
        int creditos
        boolean estado
    }

    HORARIOS {
        int id_horario PK
        int id_curso FK
        int id_periodo FK
        varchar dia
        time hora_inicio
        time hora_fin
        varchar aula
    }

    MATRICULAS {
        int id_matricula PK
        int id_estudiante FK
        int id_periodo FK
        timestamp fecha_solicitud
        enum estado
        text motivo_observacion
    }

    DETALLE_MATRICULA {
        int id_detalle PK
        int id_matricula FK
        int id_horario FK
    }

    INTENTOS_LOGIN {
        varchar correo PK
        int intentos
        datetime bloqueado_hasta
    }
```

La tabla intentos_login funciona de manera independiente
y no presenta relaciones mediante claves foráneas.

## 5. Relaciones y cardinalidades

| Entidad principal | Entidad relacionada | Cardinalidad |
|---|---|---|
| roles | usuarios | 1:N |
| usuarios | estudiantes | 1:0..1 |
| ciclos | cursos | 1:N |
| cursos | horarios | 1:N |
| periodos | horarios | 1:N |
| estudiantes | matriculas | 1:N |
| periodos | matriculas | 1:N |
| matriculas | detalle_matricula | 1:N |
| horarios | detalle_matricula | 1:N |

### 5.1. Roles y usuarios

Un rol puede estar asociado a varios usuarios.
Cada usuario tiene un único rol asignado.

### 5.2. Usuarios y estudiantes

Un usuario puede tener como máximo un registro de estudiante.
Cada estudiante se encuentra asociado a una cuenta de usuario.

### 5.3. Ciclos y cursos

Un ciclo académico puede contener varios cursos.
Cada curso pertenece a un ciclo.

### 5.4. Cursos y horarios

Un curso puede contar con varios horarios.
Cada horario corresponde a un curso.

### 5.5. Periodos y horarios

Un periodo académico puede contener varios horarios.
Cada horario pertenece a un periodo determinado.

### 5.6. Estudiantes y matrículas

Un estudiante puede registrar matrículas en diferentes periodos.
No puede registrar más de una matrícula en el mismo periodo.

### 5.7. Periodos y matrículas

Un periodo académico puede contener varias matrículas.
Cada matrícula pertenece a un periodo.

### 5.8. Matrículas y detalle de matrícula

Una matrícula puede contener varios registros de detalle.
Cada detalle corresponde a una matrícula.

### 5.9. Horarios y detalle de matrícula

Un horario puede aparecer en diferentes matrículas.
Cada detalle de matrícula corresponde a un horario seleccionado.

## 6. Modelo lógico relacional

- ROLES(id_rol, nombre, descripcion)

- USUARIOS(id_usuario, id_rol, nombres, apellidos,
  correo, contrasena_hash, estado, fecha_registro)

- ESTUDIANTES(id_estudiante, id_usuario, codigo,
  dni, telefono, direccion)

- CICLOS(id_ciclo, numero, nombre)

- PERIODOS(id_periodo, nombre, fecha_inicio,
  fecha_fin, estado)

- CURSOS(id_curso, id_ciclo, codigo, nombre,
  creditos, estado)

- HORARIOS(id_horario, id_curso, id_periodo,
  dia, hora_inicio, hora_fin, aula)

- MATRICULAS(id_matricula, id_estudiante,
  id_periodo, fecha_solicitud, estado,
  motivo_observacion)

- DETALLE_MATRICULA(id_detalle, id_matricula,
  id_horario)

- INTENTOS_LOGIN(correo, intentos, bloqueado_hasta)

## 7. Normalización

El modelo se organiza siguiendo principios de normalización
relacional.

### Primera forma normal (1FN)

- Los campos contienen valores individuales.
- Cada tabla dispone de una clave primaria.
- Se evita almacenar listas de cursos en una sola columna.

### Segunda forma normal (2FN)

- Los atributos se organizan según la entidad correspondiente.
- Los datos de estudiantes, cursos y matrículas se almacenan
  en tablas independientes.

### Tercera forma normal (3FN)

- Los datos de roles se encuentran separados de los usuarios.
- Los ciclos académicos se encuentran separados de los cursos.
- Los periodos se administran independientemente.
- La tabla detalle_matricula evita repetir los datos de horarios
  dentro de las matrículas.

## 8. Reglas de integridad

### 8.1. Integridad de entidad

Cada tabla dispone de una clave primaria que identifica
de manera única sus registros.

### 8.2. Integridad referencial

Las claves foráneas establecen relaciones entre las tablas
y permiten conservar la coherencia de los datos relacionados.

### 8.3. Integridad de dominio

Se aplican restricciones y validaciones relacionadas con:

- Tipos de datos.
- Estados permitidos.
- Fechas válidas.
- Horarios válidos.
- Cantidad de créditos.
- Campos obligatorios.
- Identificadores únicos.

## 9. Reglas de negocio

1. Cada usuario cuenta con un rol asignado.
2. Cada estudiante dispone de una cuenta de acceso.
3. Los correos de usuarios no pueden duplicarse.
4. Los códigos y DNI de estudiantes son únicos.
5. Los códigos de cursos son únicos.
6. Los cursos pertenecen a un ciclo académico.
7. Los horarios pertenecen a un curso y periodo.
8. Un estudiante puede registrar una matrícula por periodo.
9. Una matrícula nueva comienza en estado Pendiente.
10. Los horarios seleccionados no deben presentar cruces.
11. Solo el personal autorizado puede aprobar u observar matrículas.
12. Las matrículas observadas requieren un motivo.
13. Los estudiantes solo pueden consultar sus propias matrículas.
14. Los horarios asociados a matrículas no pueden modificarse
    ni eliminarse mediante el módulo académico.
15. Los estudiantes y cursos se desactivan para conservar
    el historial de información.

## 10. Flujo del proceso de matrícula

```mermaid
flowchart TD

    A[Usuario inicia sesion] --> B[Consultar cursos y horarios]
    B --> C[Seleccionar estudiante y cursos]
    C --> D[Validar datos de matricula]
    D --> E{Datos validos}

    E -->|No| F[Mostrar mensaje de error]
    F --> C

    E -->|Si| G[Registrar matricula]
    G --> H[Registrar detalles]
    H --> I[Estado Pendiente]
    I --> J[Revision por personal autorizado]

    J --> K{Resultado}
    K -->|Aprobar| L[Estado Aprobada]
    K -->|Observar| M[Registrar motivo]
    M --> N[Estado Observada]

    L --> O[Consultar estado y reportes]
    N --> O
```

El estudiante registra su propia matrícula. El administrador
y el personal autorizado pueden seleccionar al estudiante
en cuyo nombre registrarán la solicitud.

## 11. Seguridad de autenticación

La versión 1.1 incorpora la tabla intentos_login para reducir
los intentos repetidos de acceso al sistema.

```mermaid
flowchart TD

    A[Ingresar credenciales] --> B{Cuenta bloqueada}
    B -->|Si| C[Denegar acceso]
    B -->|No| D{Credenciales correctas}

    D -->|Si| E[Limpiar intentos fallidos]
    E --> F[Iniciar sesion]

    D -->|No| G[Registrar intento fallido]
    G --> H{Cinco intentos}
    H -->|No| I[Mostrar error]
    H -->|Si| J[Bloqueo de cinco minutos]
```

Este mecanismo representa una medida básica de seguridad
que requiere validación mediante pruebas funcionales.

## 12. Modelo físico

La implementación física se realiza mediante MySQL/MariaDB.

### Script principal

database/nexo_matricula.sql

Contiene la creación de las nueve tablas originales,
sus restricciones y datos iniciales.

### Actualización de seguridad

database/actualizacion-01-seguridad.sql

Contiene la creación de la tabla intentos_login.

Orden de ejecución:

1. Ejecutar el script principal.
2. Ejecutar la actualización de seguridad.
3. Configurar la conexión PHP.
4. Registrar los usuarios de prueba cuando corresponda.
5. Verificar las diez tablas.

## 13. Seguridad y mantenimiento

El sistema utiliza:

- Contraseñas protegidas mediante hash.
- Consultas preparadas con PDO.
- Control de sesiones.
- Validación de roles.
- Protección CSRF.
- Transacciones SQL.
- Control de intentos fallidos.
- Configuración privada de conexión.

Se recomienda realizar copias de seguridad periódicas
y verificar la integridad de los datos.

## 14. Trazabilidad

| Requerimiento | Entidades relacionadas |
|---|---|
| RF01 - Inicio de sesión | roles, usuarios |
| RF02 - Gestión de estudiantes | usuarios, estudiantes |
| RF03 - Gestión académica | ciclos, cursos, periodos, horarios |
| RF04 - Registro de matrícula | matriculas, detalle_matricula |
| RF05 - Estados de matrícula | matriculas |
| RF06 - Aprobación y observación | matriculas |
| RF07 - Reportes | estudiantes, usuarios, matriculas, detalle_matricula, periodos |
| RNF01 - Seguridad | usuarios, roles, intentos_login |
| RNF03 - Integridad de datos | Todas las tablas |

## 15. Control de cambios

| Versión | Fecha | Descripción |
|---|---|---|
| 1.0 | 2026 | Modelo inicial de nueve tablas. |
| 1.1 | 01/12/2026 | Incorporación de la tabla intentos_login. |

Issues relacionados:

- Issue #5: Diseño e implementación de base de datos.
- Issue #6: Autenticación y roles.
- Issue #7: Gestión académica.
- Issue #8: Módulo de matrícula.
- Issue #12: Documentación del sistema.

## 16. Conclusión

El modelo relacional de NEXO permite organizar la información
académica y gestionar el proceso de matrícula de manera
estructurada.

La separación de entidades facilita la integridad de los datos,
el mantenimiento del sistema y la incorporación de nuevas
funcionalidades.
