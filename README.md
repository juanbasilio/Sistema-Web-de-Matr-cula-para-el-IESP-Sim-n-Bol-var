
# NEXO – Sistema Web de Matrícula

Sistema web desarrollado para digitalizar y optimizar el proceso de matrícula del IESP Simón Bolívar.

## Información del proyecto

- **Institución:** IESP Simón Bolívar
- **Curso:** Aplicaciones con Enfoque Tecnológico
- **Docente:** Yonni Yovani López
- **Año:** 2026
- **Versión:** 1.0
- **Estado:** Integración y validación final

## Funcionalidades principales

 evidencias-finales
- Autenticación y control de roles.
- Gestión de estudiantes.
- Gestión de cursos.
- Gestión de periodos académicos.
- Gestión de horarios.
- Registro de matrículas.
- Aprobación y observación de solicitudes.
- Consulta de estados de matrícula.
- Generación de reportes imprimibles.
- Validación de duplicidades y cruces de horarios.
- Basilio Huarachi Juan
- Panta Camones Denzel
- Ramos Risco Airam
main

## Tecnologías utilizadas

- HTML5
- CSS3
- JavaScript
- PHP
- MySQL/MariaDB
- PDO
- Apache
- XAMPP
- Git y GitHub
- Figma

## Arquitectura del sistema

NEXO utiliza una arquitectura cliente-servidor organizada en tres capas:

1. Presentación.
2. Lógica del negocio.
3. Base de datos.

## Roles del sistema

| Rol | Funciones |
|---|---|
| Administrador | Gestión académica, matrículas y reportes |
| Personal de matrícula | Registro y revisión de matrículas |
| Estudiante | Registro y consulta de matrículas propias |

## Base de datos

La base de datos nexo_matricula contiene diez tablas relacionadas con la gestión académica, matrícula y seguridad.

## Estructura del proyecto

| Carpeta | Contenido |
|---|---|
| backend | Lógica del negocio y seguridad |
| frontend | Interfaces de usuario |
| database | Base de datos y scripts SQL |
| documentacion | Documentación y manuales |
| pruebas | Casos de prueba y evidencias |
| diagramas | Diagramas del sistema |
| wireframes | Prototipos de interfaces |

## Instalación

Consultar el [Manual de instalación](documentacion/manual-de-instalacion.md).

## Documentación

- [Documentación técnica](documentacion/documentacion-tecnica.md)
- [Manual de usuario](documentacion/manual-de-usuario.md)
- [Modelo de datos](database/Modelo-de-datos.md)
- [Diccionario de datos](database/Diccionario-de-datos.md)
- [Casos de prueba](pruebas/Casos-de-prueba.md)
- [Resultados de pruebas](pruebas/resultados-de-pruebas.md)

## Seguridad

- Contraseñas protegidas mediante hash.
- Consultas preparadas mediante PDO.
- Control de sesiones y permisos.
- Protección CSRF.
- Bloqueo temporal por intentos fallidos.
- Validación de datos.

## Pruebas realizadas

- Conexión con la base de datos.
- Inicio y cierre de sesión.
- Control de roles.
- Bloqueo por intentos fallidos.
- Gestión académica.
- Registro de matrículas.
- Validación de matrículas duplicadas.
- Validación de cruces de horarios.
- Aprobación y observación de matrículas.
- Generación y vista de impresión de reportes.

## Estado del proyecto

Los módulos principales del backend han sido implementados y cuentan con pruebas funcionales.

La integración definitiva del frontend y las validaciones complementarias se encuentran en proceso.

## Finalidad

Proyecto académico desarrollado para mejorar y digitalizar el proceso de matrícula institucional.
