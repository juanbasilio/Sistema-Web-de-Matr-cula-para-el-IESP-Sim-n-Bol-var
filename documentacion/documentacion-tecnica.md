# DOCUMENTACIÓN TÉCNICA

## NEXO – Sistema Web de Matrícula

**Institución:** IESP Simón Bolívar  
**Curso:** Aplicaciones con Enfoque Tecnológico  
**Docente:** Yonni Yovani López  
**Versión:** 1.0 – En desarrollo  
**Año:** 2026

## 1. Introducción

NEXO es un sistema web orientado a digitalizar y optimizar el proceso de matrícula del IESP Simón Bolívar, facilitando la gestión de estudiantes, cursos, periodos académicos, horarios y solicitudes de matrícula.

El sistema permite centralizar la información académica y establecer controles de acceso según las responsabilidades de cada usuario.

## 2. Objetivo técnico

Desarrollar un sistema web modular que permita gestionar el proceso de matrícula mediante tecnologías web y una base de datos relacional, aplicando mecanismos de seguridad, validación e integridad de datos.

## 3. Tecnologías utilizadas

| Tecnología | Aplicación |
|---|---|
| HTML5 | Estructura de interfaces web. |
| CSS3 | Diseño y presentación visual. |
| JavaScript | Interactividad y comunicación con el backend. |
| PHP | Lógica del negocio y procesamiento de solicitudes. |
| MySQL/MariaDB | Almacenamiento de información. |
| PDO | Conexión segura con la base de datos. |
| Apache | Servidor web local. |
| XAMPP | Entorno de desarrollo y ejecución. |
| Visual Studio Code | Editor de código. |
| Git | Control de versiones. |
| GitHub | Repositorio y colaboración. |
| GitHub Projects | Seguimiento de actividades. |
| Figma | Diseño y prototipado de interfaces. |

## 4. Arquitectura del sistema

NEXO utiliza una arquitectura cliente-servidor organizada en tres capas.

### 4.1. Capa de presentación

Responsable de mostrar las interfaces y permitir la interacción de los usuarios mediante formularios, paneles y consultas.

### 4.2. Capa de lógica del negocio

Implementada mediante PHP. Procesa las solicitudes, valida los datos, controla los permisos y ejecuta las operaciones académicas.

### 4.3. Capa de datos

Implementada mediante una base de datos relacional denominada nexo_matricula, encargada de almacenar y relacionar la información del sistema.

## 5. Estructura del proyecto

| Directorio | Responsabilidad |
|---|---|
| frontend/ | Interfaces del sistema. |
| backend/config/ | Configuración y conexión a la base de datos. |
| backend/autenticacion/ | Inicio de sesión, seguridad y permisos. |
| backend/modulos/academico/ | Gestión de información académica. |
| backend/modulos/matriculas/ | Procesamiento de matrículas. |
| backend/modulos/reportes/ | Generación de reportes. |
| database/ | Scripts SQL y documentación de datos. |
| documentacion/ | Documentación técnica y funcional. |
| pruebas/ | Casos de prueba y evidencias. |

## 6. Roles del sistema

| Rol | Funciones principales |
|---|---|
| Administrador | Gestión académica, revisión de matrículas y generación de reportes. |
| Personal de matrícula | Gestión académica, registro y revisión de solicitudes de matrícula. |
| Estudiante | Consulta de cursos, registro de solicitudes y consulta de estados. |

## 7. Módulos implementados

### 7.1. Autenticación y seguridad

| Archivo | Función |
|---|---|
| login.php | Validación de credenciales e inicio de sesión. |
| logout.php | Cierre de sesión. |
| verificar-sesion.php | Control de sesiones, roles y tokens CSRF. |
| control-intentos.php | Control de intentos fallidos de autenticación. |

### 7.2. Gestión académica

| Archivo | Función |
|---|---|
| estudiantes.php | Registro, consulta, edición y desactivación de estudiantes. |
| cursos.php | Gestión de cursos y créditos. |
| periodos.php | Gestión de periodos académicos. |
| horarios.php | Gestión de horarios y aulas. |

### 7.3. Gestión de matrículas

| Archivo | Función |
|---|---|
| cursos-disponibles.php | Consulta de cursos y horarios disponibles. |
| registrar.php | Registro de solicitudes de matrícula. |
| listar.php | Consulta general de solicitudes. |
| detalle.php | Consulta del detalle de matrícula. |
| aprobar.php | Aprobación de solicitudes pendientes. |
| observar.php | Registro de observaciones con motivo obligatorio. |
| estado.php | Consulta de estados por estudiante. |

### 7.4. Reportes

El archivo backend/modulos/reportes/matriculas.php permite generar un reporte general que incluye:

- Total de matrículas.
- Matrículas pendientes.
- Matrículas aprobadas.
- Matrículas observadas.
- Información de estudiantes.
- Periodos académicos.
- Cantidad de cursos seleccionados.
- Impresión o guardado mediante PDF desde el navegador.

## 8. Base de datos

La base de datos nexo_matricula está conformada por diez tablas.

| Tabla | Función |
|---|---|
| roles | Almacenar los tipos de usuarios. |
| usuarios | Almacenar cuentas y credenciales protegidas. |
| estudiantes | Registrar información de estudiantes. |
| ciclos | Organizar los ciclos académicos. |
| cursos | Registrar los cursos disponibles. |
| periodos | Administrar periodos académicos. |
| horarios | Organizar horarios y aulas. |
| matriculas | Registrar solicitudes y estados. |
| detalle_matricula | Relacionar matrículas con horarios seleccionados. |
| intentos_login | Controlar intentos fallidos de autenticación. |

La integridad de los datos se gestiona mediante claves primarias, claves foráneas, restricciones de unicidad y validaciones.

## 9. Seguridad

El sistema incorpora los siguientes mecanismos de seguridad:

- Contraseñas almacenadas mediante hash.
- Validación mediante password_verify().
- Consultas preparadas con PDO.
- Control de acceso basado en roles.
- Regeneración del identificador de sesión.
- Protección CSRF en operaciones de modificación.
- Bloqueo temporal después de cinco intentos fallidos.
- Validación de datos del lado del servidor.
- Exclusión de credenciales locales del repositorio mediante .gitignore.

Estos mecanismos constituyen una protección inicial para el entorno académico. Se requiere completar las pruebas de seguridad antes de considerar un despliegue en producción.

## 10. Reglas del negocio

- Un estudiante puede registrar una matrícula por periodo académico.
- Toda solicitud nueva comienza en estado Pendiente.
- No se permiten matrículas duplicadas.
- Los horarios seleccionados no deben presentar cruces.
- Solo el personal autorizado puede aprobar u observar matrículas.
- Una observación requiere un motivo obligatorio.
- Los estudiantes únicamente pueden consultar sus propias matrículas.
- Los horarios asociados a matrículas no pueden eliminarse ni editarse mediante el módulo académico.
- La desactivación de estudiantes y cursos permite conservar los registros históricos.

## 11. Control de versiones

El desarrollo utiliza Git y GitHub para administrar los cambios del código fuente.

Se emplean ramas independientes para el desarrollo de módulos y Pull Requests para integrar las modificaciones en la rama principal.

GitHub Projects permite organizar las actividades mediante los estados Pendiente, En desarrollo, En revisión y Completado.

## 12. Pruebas y validación

Se cuenta con evidencias de las siguientes operaciones:

- Conexión exitosa con MySQL.
- Registro de usuarios de prueba.
- Inicio de sesión de los tres roles.
- Rechazo de credenciales incorrectas.
- Restricción de acceso por permisos.
- Cierre de sesión.
- Almacenamiento de contraseñas mediante hash.
- Visualización del reporte general de matrículas.
- Consulta de estudiantes registrados.

Las pruebas funcionales restantes serán registradas durante la integración final del sistema.

## 13. Estado del desarrollo

Los módulos principales del backend de autenticación, matrícula, reportes y gestión académica cuentan con código de implementación integrado en el repositorio.

Se encuentra pendiente la validación integral con las interfaces del frontend, la ejecución de las pruebas restantes y la corrección de posibles errores.

## 14. Conclusión

NEXO constituye una propuesta tecnológica para mejorar la gestión del proceso de matrícula del IESP Simón Bolívar.

Su estructura modular facilita el mantenimiento, la organización del desarrollo y la incorporación de futuras funcionalidades.