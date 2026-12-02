
# Frontend - Sistema Web de Matrícula NEXO

## Descripción

Desarrollo de las interfaces del Sistema Web de Matrícula
para el IESP Simón Bolívar, integrado con el backend PHP
y la base de datos MySQL.

## Tecnologías utilizadas

- HTML5.
- CSS3.
- JavaScript.
- PHP.
- Fetch API.
- MySQL.
- XAMPP.
- Figma.
- Git y GitHub.

## Funcionalidades implementadas

### Interfaces generales

- Página principal.
- Inicio de sesión.
- Consulta de programas académicos.
- Cierre de sesión.

### Módulo del estudiante

- Panel del estudiante.
- Consulta de cursos y horarios disponibles.
- Selección del periodo académico.
- Solicitud de matrícula.
- Cálculo de créditos.
- Consulta del estado de matrícula.
- Confirmación visual de matrícula aprobada.
- Visualización de motivos de observación.
- Consulta de datos personales.

### Módulo del administrador

- Panel administrativo.
- Gestión de estudiantes.
- Gestión de cursos.
- Gestión de horarios.
- Gestión de solicitudes de matrícula.
- Aprobación y observación de matrículas.
- Consulta del detalle de matrícula.
- Búsqueda y filtrado de registros.

### Módulo del personal de matrícula

- Panel del personal.
- Acceso a los módulos de gestión.
- Consulta y revisión de solicitudes.

## Estructura del frontend

frontend/
  css/
  gestion/
  js/
  pages/
  paneles/
  index.html
  README.md

## Diseño de interfaces

Las interfaces fueron desarrolladas tomando como referencia
el prototipo elaborado en Figma y la identidad visual de NEXO.

Se utilizaron colores institucionales, tarjetas informativas,
formularios, tablas y diseños adaptables a diferentes pantallas.

## Seguridad

- Control de acceso según roles.
- Protección de formularios mediante tokens CSRF.
- Validaciones de formularios.
- Integración con las sesiones de PHP.
- Tratamiento seguro de los datos mostrados.

## Pruebas funcionales realizadas

- Inicio de sesión con los tres roles.
- Registro y edición de estudiantes.
- Activación y desactivación de estudiantes.
- Gestión de cursos.
- Gestión de horarios.
- Validación de cruces de horarios.
- Registro de solicitudes de matrícula.
- Consulta del detalle de matrícula.
- Aprobación de solicitudes.
- Observación de solicitudes.
- Consulta del estado de matrícula.
- Navegación entre módulos.

## Ejecución local

1. Instalar XAMPP.
2. Iniciar Apache y MySQL.
3. Colocar el proyecto dentro de htdocs.
4. Importar la base de datos del proyecto.
5. Configurar la conexión local al backend.
6. Abrir la página principal desde localhost.

## Limitaciones y mejoras pendientes

- Integración de documentos y pagos.
- Integración de programas académicos con la base de datos.
- Detalle de matrícula desde el panel del estudiante.
- Validaciones adicionales y ajustes visuales.
- Pruebas finales de compatibilidad.

## Estado del desarrollo

Interfaces y funcionalidades principales implementadas
e integradas con el backend, con pruebas funcionales locales.

## Control de versiones

Rama de desarrollo: frontend.
