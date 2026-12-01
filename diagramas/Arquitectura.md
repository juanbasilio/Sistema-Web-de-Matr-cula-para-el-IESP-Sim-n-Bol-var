# Arquitectura del Sistema Web de Matrícula – NEXO

## 1. Descripción general

El sistema utilizará una arquitectura de tres capas que permitirá separar la presentación de las interfaces, la lógica del negocio y el almacenamiento de la información.

## 2. Capa de presentación (Frontend)

Tecnologías: HTML5, CSS3 y JavaScript.

Responsabilidades:

- Mostrar las interfaces del sistema.
- Presentar formularios de registro.
- Mostrar cursos y horarios.
- Permitir la navegación entre módulos.
- Mostrar mensajes de confirmación y error.

## 3. Capa de aplicación (Backend)

Tecnología: PHP.

Responsabilidades:

- Validar las credenciales de acceso.
- Administrar sesiones y permisos.
- Procesar solicitudes de matrícula.
- Validar los datos ingresados.
- Gestionar los estados de matrícula.
- Generar reportes.

## 4. Capa de datos

Tecnología: MySQL.

Responsabilidades:

- Almacenar usuarios.
- Almacenar estudiantes.
- Registrar periodos académicos.
- Almacenar cursos y horarios.
- Registrar solicitudes y estados de matrícula.
- Mantener la integridad de los datos.

## 5. Usuarios del sistema

- Administrador.
- Personal de matrícula.
- Estudiante.

## 6. Diagrama de arquitectura

```mermaid
flowchart TD
    A[Administrador]
    B[Personal de matrícula]
    C[Estudiante]

    A --> D[Frontend: HTML, CSS y JavaScript]
    B --> D
    C --> D

    D --> E[Backend: PHP]
    E --> F[(Base de datos MySQL)]
    F --> E
    E --> D
```

## 7. Herramientas de desarrollo

- Visual Studio Code: edición de código.
- XAMPP: entorno de ejecución local.
- GitHub: control de versiones y colaboración.
- Figma: diseño de interfaces.
- diagrams.net: elaboración de diagramas.

## 8. Seguridad

- Autenticación mediante credenciales.
- Contraseñas almacenadas mediante hash.
- Control de acceso según roles.
- Validación de datos en el servidor.
- Consultas SQL preparadas.
- Protección de sesiones.

## 9. Estado

Arquitectura preliminar pendiente de validación e implementación.
