
# RESULTADOS DE PRUEBAS FUNCIONALES

## NEXO – Sistema Web de Matrícula

- **Institución:** IESP Simón Bolívar
- **Curso:** Aplicaciones con Enfoque Tecnológico
- **Docente:** Yonni Yovani López
- **Fecha:** 01/12/2026
- **Versión:** 1.0
- **Estado:** Validación en proceso

## 1. Introducción

El presente documento registra los resultados de las
pruebas funcionales y de seguridad realizadas al sistema
web de matrícula NEXO.

Las pruebas tienen como finalidad comprobar el cumplimiento
de los requerimientos, detectar errores y verificar el
funcionamiento de los módulos desarrollados.

## 2. Objetivos

- Verificar la conexión con la base de datos.
- Validar el inicio y cierre de sesión.
- Comprobar los permisos de los usuarios.
- Verificar las operaciones de gestión académica.
- Validar el proceso de matrícula.
- Comprobar la generación de reportes.
- Identificar errores y oportunidades de mejora.
- Registrar evidencias del funcionamiento del sistema.

## 3. Entorno de pruebas

| Componente | Descripción |
|---|---|
| Sistema operativo | Windows |
| Servidor web | Apache |
| Entorno | XAMPP |
| Lenguaje | PHP |
| Base de datos | MySQL/MariaDB |
| Base de datos utilizada | nexo_matricula |
| Puerto Apache | 8080 |
| Editor | Visual Studio Code |
| Control de versiones | Git y GitHub |
| Tipo de datos | Datos ficticios de prueba |

## 4. Metodología

Las pruebas se realizan mediante:

- Consultas directas en phpMyAdmin.
- Ejecución de archivos PHP.
- Interfaces temporales de pruebas.
- Validación de respuestas JSON.
- Comprobación de permisos.
- Verificación de registros en la base de datos.
- Capturas de pantalla como evidencias.
- Pruebas integradas con las interfaces definitivas.

## 5. Estados de las pruebas

| Estado | Descripción |
|---|---|
| Aprobada | Se obtuvo el resultado esperado. |
| Parcial | Existe evidencia de una parte del funcionamiento. |
| Fallida | No se obtuvo el resultado esperado. |
| Pendiente | La prueba todavía no se ha completado. |


## 6. Resultados de casos de prueba

| Código | Caso de prueba | Resultado | Estado |
|---|---|---|---|
| CP01 | Inicio de sesión correcto | Acceso autorizado | Aprobada |
| CP02 | Credenciales incorrectas | Acceso rechazado | Aprobada |
| CP03 | Campos obligatorios del estudiante | Pendiente de comprobación | Pendiente |
| CP04 | Registro de matrícula | HTTP 201 y estado Pendiente | Aprobada |
| CP05 | Aprobación de matrícula | Estado Aprobada | Aprobada |
| CP06 | Acceso sin permisos | Acceso denegado | Aprobada |
| CP07 | Consulta de reporte | Reporte generado correctamente | Aprobada |
| CP08 | Cursos y horarios | Consulta y registro comprobados | Aprobada |
| CP09 | Consulta de estado | Estados recuperados correctamente | Aprobada |
| CP10 | Observación de matrícula | Estado Observada con motivo | Aprobada |
| CP11 | Gestión de estudiantes | Consulta, edición y cambio de estado | Parcial |
| CP12 | Impresión de reporte | Vista de impresión generada | Aprobada |


## 7. Pruebas complementarias de seguridad

| Código | Prueba | Estado |
|---|---|---|
| PS01 | Conexión PHP con MySQL | Aprobada |
| PS02 | Registro de usuarios de prueba | Aprobada |
| PS03 | Contraseñas protegidas mediante hash | Aprobada |
| PS04 | Acceso del administrador | Aprobada |
| PS05 | Acceso del personal de matrícula | Aprobada |
| PS06 | Acceso del estudiante | Aprobada |
| PS07 | Cierre de sesión | Aprobada |
| PS08 | Acceso exclusivo del administrador | Aprobada |
| PS09 | Bloqueo por intentos fallidos | Pendiente |
| PS10 | Validación de token CSRF | Pendiente |
| PS11 | Restricción de acceso a reportes | Parcial |
| PS12 | Restricción a usuarios desactivados | Pendiente |

## 8. Pruebas complementarias de matrícula

| Código | Prueba | Estado |
|---|---|---|
| PM01 | Rechazo de matrícula duplicada | Pendiente |
| PM02 | Validación de cruces de horarios | Pendiente |
| PM03 | Consulta general de matrículas | Pendiente |
| PM04 | Consulta del detalle de matrícula | Pendiente |
| PM05 | Registro por personal autorizado | Pendiente |
| PM06 | Restricción a matrículas de otros estudiantes | Pendiente |
| PM07 | Rechazo de observación sin motivo | Pendiente |

## 9. Pruebas de gestión académica

| Código | Prueba | Estado |
|---|---|---|
| PA01 | Consulta de estudiantes | Aprobada |
| PA02 | Registro de estudiantes | Pendiente |
| PA03 | Edición de estudiantes | Pendiente |
| PA04 | Desactivación de estudiantes | Pendiente |
| PA05 | Validación de DNI y correo duplicados | Pendiente |
| PA06 | Consulta de cursos | Pendiente |
| PA07 | Registro de cursos | Pendiente |
| PA08 | Edición de cursos | Pendiente |
| PA09 | Desactivación de cursos | Pendiente |
| PA10 | Consulta de periodos | Pendiente |
| PA11 | Registro de periodos | Pendiente |
| PA12 | Validación de fechas | Pendiente |
| PA13 | Consulta de horarios | Pendiente |
| PA14 | Registro de horarios | Pendiente |
| PA15 | Validación de cruces de aula | Pendiente |
| PA16 | Protección de horarios matriculados | Pendiente |

## 10. Evidencias recopiladas

| Código | Archivo | Descripción |
|---|---|---|
| EV-BE-01 | conexion-exitosa.png | Conexión con MySQL. |
| EV-BE-02 | usuarios-prueba.png | Usuarios registrados. |
| EV-BE-03 | contrasenas-hash.png | Protección de contraseñas. |
| EV-BE-05 | login-incorrecto.png | Rechazo de credenciales. |
| EV-BE-06 | acceso-administrador.png | Inicio de sesión del administrador. |
| EV-BE-07 | acceso-personal.png | Inicio de sesión del personal. |
| EV-BE-08 | acceso-estudiante.png | Inicio de sesión del estudiante. |
| EV-BE-09 | acceso-denegado.png | Restricción de permisos. |
| EV-BE-10 | cierre-sesion.png | Protección después del cierre de sesión. |
| EV-BE-11 | permiso-administrador.png | Acceso exclusivo del administrador. |
| EV-BE-22 | reporte-general-matriculas.png | Reporte con una matrícula pendiente. |
| EV-BE-24 | restriccion-reportes.png | Acceso denegado al reporte. |
| EV-BE-25 | consulta-estudiantes.png | Consulta de estudiantes mediante JSON. |

La evidencia EV-BE-04 se encuentra respaldada por las
capturas correspondientes al inicio de sesión de los
tres roles.

Las capturas identificadas se incorporarán a la carpeta
de evidencias durante la consolidación de las pruebas.

## 11. Evidencias pendientes

| Código | Evidencia requerida |
|---|---|
| EV-BE-12 | Bloqueo por intentos fallidos. |
| EV-BE-13 | Cursos y horarios disponibles. |
| EV-BE-14 | Registro de matrícula. |
| EV-BE-15 | Consulta de estado Pendiente. |
| EV-BE-16 | Rechazo de matrícula duplicada. |
| EV-BE-17 | Listado de solicitudes. |
| EV-BE-18 | Detalle de matrícula. |
| EV-BE-19 | Aprobación de matrícula. |
| EV-BE-20 | Consulta de estado Aprobada. |
| EV-BE-21 | Observación con motivo. |
| EV-BE-23 | Impresión o guardado del reporte. |
| EV-BE-26 | Matrícula por personal autorizado. |
| EV-BE-27 | Validación de cruces de horarios. |
| EV-BE-28 | Registro de estudiantes. |
| EV-BE-29 | Edición de estudiantes. |
| EV-BE-30 | Desactivación de estudiantes. |
| EV-BE-31 | Gestión de cursos. |
| EV-BE-32 | Gestión de periodos. |
| EV-BE-33 | Gestión de horarios. |
| EV-BE-34 | Validación de datos duplicados. |
| EV-BE-35 | Integración con frontend. |

## 12. Observaciones y limitaciones

Las pruebas iniciales de autenticación fueron realizadas
mediante interfaces temporales.

Se comprobó la existencia de una matrícula pendiente
con tres cursos asociados mediante el reporte general.

La consulta de estudiantes devuelve correctamente
información almacenada en la base de datos.

Todavía se requiere completar las pruebas de escritura,
actualización, validación y seguridad de los módulos.

El resultado de acceso denegado al reporte se encuentra
registrado, pero falta confirmar el rol utilizado.

La aprobación de las pruebas finales dependerá del
funcionamiento integrado con las interfaces definitivas.

## 13. Acciones pendientes

- Integrar el frontend con los módulos PHP.
- Completar las pruebas funcionales.
- Verificar el bloqueo por intentos fallidos.
- Comprobar las operaciones de gestión académica.
- Verificar el registro de matrícula por personal.
- Corregir los errores identificados.
- Organizar las evidencias.
- Actualizar los resultados de las pruebas.
- Validar el cumplimiento de los requerimientos.

## 14. Conclusión preliminar

Las pruebas realizadas permiten confirmar el funcionamiento
de la conexión con la base de datos, la autenticación,
el control básico de permisos, la consulta de estudiantes
y la visualización del reporte general.

El sistema NEXO cuenta con los módulos principales del
backend desarrollados.

La validación definitiva se realizará después de completar
la integración y ejecutar las pruebas funcionales restantes.



## 15. Actualización de resultados

### Fecha: 01/12/2026

Durante las pruebas complementarias se obtuvieron
los siguientes resultados:

| Prueba | Resultado |
|---|---|
| Bloqueo por intentos fallidos | Aprobada |
| Rechazo de datos duplicados | Aprobada |
| Edición de estudiante | Aprobada |
| Cambio de estado de estudiante | Aprobada |
| Registro de curso | Aprobada |
| Registro de periodo | Aprobada |
| Registro de horario | Aprobada |
| Rechazo de cruce de aula | Aprobada |
| Matrícula por usuario autorizado | Aprobada |
| Rechazo de matrícula duplicada | Aprobada |
| Validación de cruces de horarios | Aprobada |
| Consulta de detalle de matrícula | Aprobada |
| Consulta de cursos disponibles | Aprobada |
| Reporte actualizado | Aprobada |
| Vista de impresión | Aprobada |

## 16. Balance de casos principales

- Casos principales: 12.
- Casos aprobados: 10.
- Casos parciales: 1.
- Casos pendientes: 1.

Los resultados corresponden a las pruebas realizadas
en el entorno local mediante XAMPP y las herramientas
temporales de validación del backend.

## 17. Validaciones pendientes

- Registro inicial de estudiantes mediante formulario.
- Campos obligatorios de estudiantes.
- Invalidación de sesiones de usuarios desactivados.
- Vencimiento automático del bloqueo de autenticación.
- Pruebas complementarias de CSRF.
- Validación completa de los permisos entre usuarios.
- Integración con las interfaces definitivas.

## 18. Conclusión actualizada

Las pruebas realizadas demuestran el funcionamiento
de las principales operaciones de autenticación,
gestión académica, matrícula y reportes.

El sistema permite registrar solicitudes, consultar
sus estados, aprobarlas u observarlas y rechazar
operaciones que incumplen las reglas de negocio.

La aceptación definitiva requiere completar
las validaciones pendientes y las pruebas integradas
con el frontend.
