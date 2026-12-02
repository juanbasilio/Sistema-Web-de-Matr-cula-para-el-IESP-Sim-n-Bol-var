
# RESULTADOS DE PRUEBAS FUNCIONALES Y DE SEGURIDAD

## NEXO – Sistema Web de Matrícula

- **Institución:** IESP Simón Bolívar
- **Curso:** Aplicaciones con Enfoque Tecnológico
- **Docente:** Yonni Yovani López
- **Fecha:** 01/12/2026
- **Versión:** 1.1
- **Estado:** Validación funcional e integración final

## 1. Introducción

El presente documento registra los resultados obtenidos
durante las pruebas funcionales y de seguridad del
sistema web de matrícula NEXO.

Las pruebas permiten comprobar el funcionamiento de
los módulos desarrollados, identificar errores y
verificar el cumplimiento de los requerimientos.

## 2. Objetivos

- Verificar la conexión con MySQL.
- Comprobar la autenticación de usuarios.
- Validar los roles y permisos.
- Evaluar la gestión académica.
- Comprobar el proceso de matrícula.
- Verificar la generación de reportes.
- Identificar errores y limitaciones.
- Registrar evidencias del funcionamiento.

## 3. Entorno de pruebas

| Componente | Descripción |
|---|---|
| Sistema operativo | Windows |
| Entorno | XAMPP |
| Servidor | Apache |
| Puerto | 8080 |
| Lenguaje | PHP |
| Base de datos | MySQL/MariaDB |
| Nombre de base de datos | nexo_matricula |
| Editor | Visual Studio Code |
| Control de versiones | Git y GitHub |
| Datos utilizados | Datos ficticios de prueba |

## 4. Metodología

Las pruebas fueron realizadas mediante:

- Consultas SQL en phpMyAdmin.
- Interfaces temporales de validación.
- Solicitudes GET y POST.
- Respuestas JSON del backend.
- Comprobación de códigos HTTP.
- Verificación de registros almacenados.
- Capturas de pantalla.

## 5. Casos de prueba principales

| Código | Caso de prueba | Resultado | Estado |
|---|---|---|---|
| CP01 | Inicio de sesión correcto | Acceso autorizado | Aprobada |
| CP02 | Credenciales incorrectas | Acceso rechazado | Aprobada |
| CP03 | Campos obligatorios de estudiante | Falta comprobar | Pendiente |
| CP04 | Registro de matrícula | HTTP 201 y estado Pendiente | Aprobada |
| CP05 | Aprobación de matrícula | Estado Aprobada comprobado | Aprobada |
| CP06 | Acceso sin permisos | Acceso denegado | Aprobada |
| CP07 | Consulta de reporte | Reporte generado | Aprobada |
| CP08 | Cursos y horarios | Consulta y registro comprobados | Aprobada |
| CP09 | Consulta de estado | Estados recuperados | Aprobada |
| CP10 | Observación de matrícula | Estado Observada con motivo | Aprobada |
| CP11 | Gestión de estudiantes | Consulta, edición y cambio de estado | Parcial |
| CP12 | Impresión de reporte | Vista de impresión generada | Aprobada |

## 6. Pruebas complementarias de seguridad

| Código | Prueba | Estado |
|---|---|---|
| PS01 | Conexión PHP con MySQL | Aprobada |
| PS02 | Usuarios de prueba registrados | Aprobada |
| PS03 | Contraseñas protegidas mediante hash | Aprobada |
| PS04 | Acceso del administrador | Aprobada |
| PS05 | Acceso del personal de matrícula | Aprobada |
| PS06 | Acceso del estudiante | Aprobada |
| PS07 | Cierre de sesión | Aprobada |
| PS08 | Acceso exclusivo del administrador | Aprobada |
| PS09 | Bloqueo por intentos fallidos | Aprobada |
| PS10 | Rechazo de token CSRF inválido | Pendiente |
| PS11 | Restricción de acceso a reportes | Parcial |
| PS12 | Invalidación de sesiones de usuarios desactivados | Pendiente |
| PS13 | Vencimiento automático del bloqueo | Pendiente |

## 7. Pruebas complementarias de matrícula

| Código | Prueba | Estado |
|---|---|---|
| PM01 | Rechazo de matrícula duplicada | Aprobada |
| PM02 | Validación de cruces de horarios | Aprobada |
| PM03 | Consulta general de matrículas | Parcial |
| PM04 | Consulta del detalle de matrícula | Aprobada |
| PM05 | Registro por usuario autorizado | Aprobada |
| PM06 | Restricción a matrículas de otros estudiantes | Pendiente |
| PM07 | Rechazo de observación sin motivo | Pendiente |
| PM08 | Rechazo de horarios no disponibles | Aprobada |
| PM09 | Registro válido después de corregir horarios | Aprobada |

## 8. Pruebas de gestión académica

| Código | Prueba | Estado |
|---|---|---|
| PA01 | Consulta de estudiantes | Aprobada |
| PA02 | Registro de estudiantes mediante formulario | Pendiente de evidencia |
| PA03 | Edición de estudiantes | Aprobada |
| PA04 | Cambio de estado del estudiante | Aprobada |
| PA05 | Rechazo de datos duplicados | Aprobada |
| PA06 | Consulta administrativa de cursos | Pendiente de evidencia |
| PA07 | Registro de cursos | Aprobada |
| PA08 | Edición de cursos | Pendiente |
| PA09 | Desactivación de cursos | Pendiente |
| PA10 | Consulta de periodos | Pendiente de evidencia |
| PA11 | Registro de periodos | Aprobada |
| PA12 | Validación de fechas | Pendiente |
| PA13 | Consulta de horarios | Parcial |
| PA14 | Registro de horarios | Aprobada |
| PA15 | Validación de cruces de aula | Aprobada |
| PA16 | Protección de horarios matriculados | Pendiente |

## 9. Respuestas HTTP verificadas

| Código HTTP | Significado |
|---|---|
| 200 | Operación o consulta exitosa |
| 201 | Registro creado correctamente |
| 400 | Datos inválidos o incumplimiento de reglas |
| 409 | Conflicto por duplicidad o disponibilidad |

También se comprobó la restricción de acceso
mediante los mensajes de autenticación y permisos.

## 10. Inventario de evidencias

| Código | Descripción |
 evidencias-finales
|---|---|
| EV-BE-01 | Conexión exitosa con MySQL |
| EV-BE-02 | Usuarios de prueba |
| EV-BE-03 | Contraseñas protegidas mediante hash |
| EV-BE-05 | Credenciales incorrectas |
| EV-BE-06 | Acceso del administrador |
| EV-BE-07 | Acceso del personal |
| EV-BE-08 | Acceso del estudiante |
| EV-BE-09 | Acceso denegado |
| EV-BE-10 | Protección después del cierre de sesión |
| EV-BE-11 | Acceso exclusivo del administrador |
| EV-BE-12 | Bloqueo por intentos fallidos |
| EV-BE-13 | Cursos disponibles |
| EV-BE-14 | Registro de matrícula |
| EV-BE-15 | Estado pendiente |
| EV-BE-16 | Matrícula duplicada |
| EV-BE-18 | Detalle de matrícula |
| EV-BE-20 | Consulta de matrícula aprobada |
| EV-BE-21 | Matrícula observada con motivo |
| EV-BE-22 | Reporte general de matrículas |
| EV-BE-23 | Vista de impresión |
| EV-BE-24 | Restricción de acceso a reportes |
| EV-BE-25 | Consulta de estudiantes |
| EV-BE-26 | Matrícula por usuario autorizado |
| EV-BE-27 | Validación de cruces de horarios |
| EV-BE-29 | Edición de estudiante |
| EV-BE-30 | Cambio de estado del estudiante |
| EV-BE-31 | Registro de curso |
| EV-BE-32 | Registro de periodo |
| EV-BE-33 | Registro de horario |
| EV-BE-34 | Rechazo de datos duplicados |
| EV-BE-36 | Rechazo de horario no disponible |
| EV-BE-37 | Horarios registrados en MySQL |
| EV-BE-38 | Reporte actualizado |
| EV-BE-39 | Rechazo de cruce de aula |
| EV-BE-40 | Cambio de estado sin modificaciones |
| EV-BE-41 | Registro válido de matrícula |

Las evidencias corresponden a capturas identificadas
durante el desarrollo y deberán consolidarse en
la carpeta pruebas/evidencias.

Algunas capturas respaldan más de un caso de prueba.

## 11. Balance de casos principales

| Estado | Cantidad | Porcentaje |
|---|---:|---:|
| Aprobadas | 10 | 83.33 % |
| Parciales | 1 | 8.33 % |
| Pendientes | 1 | 8.33 % |
| Total | 12 | 100 % |

Este balance corresponde exclusivamente a los doce
casos principales y no incluye todas las pruebas
complementarias ni la integración definitiva.

## 12. Resultados obtenidos

Las pruebas permiten confirmar que NEXO puede:

- Autenticar usuarios según sus roles.
- Restringir accesos no autorizados.
- Bloquear intentos repetidos de autenticación.
- Consultar y modificar estudiantes.
- Registrar cursos y periodos académicos.
- Registrar horarios.
- Evitar cruces de aula.
- Registrar solicitudes de matrícula.
- Rechazar matrículas duplicadas.
- Detectar cruces entre horarios seleccionados.
- Consultar estados y detalles de matrícula.
- Registrar matrículas observadas con su motivo.
- Generar reportes generales imprimibles.

## 13. Validaciones pendientes

- Completar las pruebas complementarias de seguridad.
- Verificar los campos obligatorios de estudiantes.
- Comprobar las operaciones académicas restantes.
- Consolidar las capturas de evidencias.
- Integrar las interfaces definitivas del frontend.
- Realizar una prueba integral del sistema.
- Actualizar los resultados después de la integración.

## 14. Conclusión

Los resultados obtenidos demuestran el funcionamiento
de las principales operaciones del backend de NEXO,
incluyendo la autenticación, gestión académica,
matrícula y reportes.

Las pruebas fueron realizadas utilizando datos
ficticios en un entorno local.

La validación definitiva del sistema requiere completar
las pruebas pendientes y comprobar el funcionamiento
integrado con las interfaces de usuario.


## 15. Consolidación de evidencias funcionales

### NEXO – Sistema Web de Matrícula

Fecha de pruebas: 01/12/2026.

Las siguientes evidencias corresponden a las pruebas
realizadas durante el desarrollo del backend del sistema.

### 15.1. Base de datos

| Evidencia | Resultado obtenido |
|---|---|
| EV-BE-01 | Conexión exitosa mediante PDO. |
| EV-BE-02 | Tres usuarios de prueba registrados. |
| EV-BE-37 | Consulta de horarios registrados en MySQL. |

### 15.2. Autenticación y seguridad

| Evidencia | Resultado obtenido |
|---|---|
| EV-BE-03 | Contraseñas almacenadas mediante hash bcrypt. |
| EV-BE-05 | Rechazo de credenciales incorrectas. |
| EV-BE-06 | Inicio de sesión del administrador. |
| EV-BE-07 | Inicio de sesión del personal de matrícula. |
| EV-BE-08 | Inicio de sesión del estudiante. |
| EV-BE-09 | Acceso denegado por falta de permisos. |
| EV-BE-10 | Restricción de acceso sin sesión activa. |
| EV-BE-11 | Acceso exclusivo del administrador. |
| EV-BE-12 | Bloqueo temporal por intentos fallidos. |

### 15.3. Módulo de matrícula

| Evidencia | Resultado obtenido |
|---|---|
| EV-BE-13 | Consulta de cursos disponibles. |
| EV-BE-14 | Registro exitoso de matrícula. HTTP 201. |
| EV-BE-15 | Consulta de matrícula pendiente. |
| EV-BE-16 | Rechazo de matrícula duplicada. HTTP 400. |
| EV-BE-18 | Consulta del detalle de matrícula. HTTP 200. |
| EV-BE-20 | Consulta de matrícula aprobada. |
| EV-BE-21 | Matrícula observada con motivo registrado. |
| EV-BE-26 | Registro de matrícula por usuario autorizado. |
| EV-BE-27 | Rechazo de cruces de horarios. HTTP 400. |
| EV-BE-36 | Rechazo de horarios no disponibles. HTTP 400. |
| EV-BE-41 | Registro válido después de corregir horarios. HTTP 201. |

### 15.4. Gestión académica

| Evidencia | Resultado obtenido |
|---|---|
| EV-BE-25 | Consulta de estudiantes registrados. |
| EV-BE-29 | Estudiante actualizado correctamente. HTTP 200. |
| EV-BE-30 | Cambio de estado del estudiante. HTTP 200. |
| EV-BE-31 | Curso registrado correctamente. HTTP 201. |
| EV-BE-32 | Periodo registrado correctamente. HTTP 201. |
| EV-BE-33 | Horario registrado correctamente. HTTP 201. |
| EV-BE-34 | Rechazo de datos duplicados. HTTP 409. |
| EV-BE-39 | Rechazo de cruces de aula. HTTP 409. |
| EV-BE-40 | Rechazo de cambio de estado sin modificaciones. HTTP 409. |

### 15.5. Reportes

| Evidencia | Resultado obtenido |
|---|---|
| EV-BE-22 | Reporte general de matrículas generado. |
| EV-BE-23 | Vista previa de impresión generada. |
| EV-BE-24 | Restricción de acceso al reporte. |
| EV-BE-38 | Reporte actualizado con matrículas aprobadas y observadas. |

## 16. Balance de casos principales

| Estado | Cantidad |
|---|---:|
| Aprobadas | 10 |
| Parciales | 1 |
| Pendientes | 1 |
| Total | 12 |

Porcentaje referencial de aprobación: 83.33 %.

Este porcentaje corresponde a los casos principales
del plan de pruebas y no representa la validación
completa de todas las funcionalidades.

## 17. Observaciones finales

Las pruebas fueron realizadas utilizando datos ficticios
en un entorno local mediante XAMPP.

Los resultados obtenidos respaldan el funcionamiento
de las principales operaciones del backend.

Las capturas fueron revisadas durante el desarrollo.
Su consolidación como archivos gráficos se encuentra
parcialmente pendiente.

Se requiere completar las pruebas complementarias
de seguridad y la integración definitiva del frontend.

## 18. Conclusión

NEXO cuenta con los módulos principales de autenticación,
gestión académica, matrícula y reportes implementados.

Las pruebas realizadas permiten demostrar el funcionamiento
de las principales reglas de negocio, la conexión con
la base de datos y los mecanismos de validación.

El sistema se encuentra en la etapa final de integración
y validación funcional.
=======
|---|---|
| EV-BE-01 | Conexión exitosa con MySQL |
| EV-BE-02 | Usuarios de prueba |
| EV-BE-03 | Contraseñas protegidas mediante hash |
| EV-BE-05 | Credenciales incorrectas |
| EV-BE-06 | Acceso del administrador |
| EV-BE-07 | Acceso del personal |
| EV-BE-08 | Acceso del estudiante |
| EV-BE-09 | Acceso denegado |
| EV-BE-10 | Protección después del cierre de sesión |
| EV-BE-11 | Acceso exclusivo del administrador |
| EV-BE-12 | Bloqueo por intentos fallidos |
| EV-BE-13 | Cursos disponibles |
| EV-BE-14 | Registro de matrícula |
| EV-BE-15 | Estado pendiente |
| EV-BE-16 | Matrícula duplicada |
| EV-BE-18 | Detalle de matrícula |
| EV-BE-20 | Consulta de matrícula aprobada |
| EV-BE-21 | Matrícula observada con motivo |
| EV-BE-22 | Reporte general de matrículas |
| EV-BE-23 | Vista de impresión |
| EV-BE-24 | Restricción de acceso a reportes |
| EV-BE-25 | Consulta de estudiantes |
| EV-BE-26 | Matrícula por usuario autorizado |
| EV-BE-27 | Validación de cruces de horarios |
| EV-BE-29 | Edición de estudiante |
| EV-BE-30 | Cambio de estado del estudiante |
| EV-BE-31 | Registro de curso |
| EV-BE-32 | Registro de periodo |
| EV-BE-33 | Registro de horario |
| EV-BE-34 | Rechazo de datos duplicados |
| EV-BE-36 | Rechazo de horario no disponible |
| EV-BE-37 | Horarios registrados en MySQL |
| EV-BE-38 | Reporte actualizado |
| EV-BE-39 | Rechazo de cruce de aula |
| EV-BE-40 | Cambio de estado sin modificaciones |
| EV-BE-41 | Registro válido de matrícula |
