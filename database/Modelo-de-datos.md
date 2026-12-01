# Modelo de datos – Sistema Web de Matrícula NEXO

## 1. Descripción

El modelo de datos representa la estructura de almacenamiento de la información académica y administrativa del Sistema Web de Matrícula del IESP Simón Bolívar.

## 2. Objetivo

Diseñar una base de datos relacional que permita almacenar, organizar, actualizar y consultar la información del proceso de matrícula de manera segura y eficiente.

## 3. Tecnologías utilizadas

- MySQL.
- SQL.
- phpMyAdmin.
- XAMPP.

## 4. Entidades principales

| Tabla | Función |
|---|---|
| roles | Identificar los tipos de usuarios. |
| usuarios | Almacenar las cuentas de acceso. |
| estudiantes | Administrar la información de estudiantes. |
| ciclos | Organizar los ciclos académicos. |
| periodos | Administrar los periodos académicos. |
| cursos | Registrar los cursos por ciclo. |
| horarios | Registrar los horarios de los cursos. |
| matriculas | Almacenar las solicitudes y sus estados. |
| detalle_matricula | Registrar los horarios seleccionados en cada matrícula. |

## 5. Modelo entidad-relación

```mermaid
erDiagram
    ROLES ||--o{ USUARIOS : asigna
    USUARIOS ||--o| ESTUDIANTES : identifica
    CICLOS ||--o{ CURSOS : contiene
    CURSOS ||--o{ HORARIOS : dispone
    PERIODOS ||--o{ HORARIOS : programa
    ESTUDIANTES ||--o{ MATRICULAS : solicita
    PERIODOS ||--o{ MATRICULAS : corresponde
    MATRICULAS ||--|{ DETALLE_MATRICULA : contiene
    HORARIOS ||--o{ DETALLE_MATRICULA : selecciona
```

## 6. Requerimientos funcionales relacionados

- RF01: Inicio de sesión.
- RF02: Gestión de estudiantes.
- RF03: Gestión de cursos, periodos y horarios.
- RF04: Registro de solicitudes de matrícula.
- RF05: Consulta del estado de matrícula.
- RF06: Aprobación y observación de solicitudes.
- RF07: Consulta de reportes.

## 7. Requerimientos no funcionales relacionados

- RNF01: Seguridad y control de acceso.
- RNF03: Integridad de los datos.
- RNF04: Mantenibilidad del sistema.
- RNF06: Respaldo de la base de datos.

## 8. Reglas de negocio propuestas

- Cada usuario tendrá un rol asignado.
- Cada estudiante tendrá un código único.
- Cada curso pertenecerá a un ciclo académico.
- Cada horario pertenecerá a un curso y periodo.
- Un estudiante no podrá registrar más de una matrícula por periodo.
- Una matrícula podrá contener varios horarios de cursos.
- Toda solicitud comenzará con el estado Pendiente.
- Las solicitudes observadas deberán registrar el motivo de observación.

## 9. Criterios de aceptación

- [ ] Crear las nueve tablas.
- [ ] Definir claves primarias.
- [ ] Definir claves foráneas.
- [ ] Evitar registros duplicados.
- [ ] Almacenar contraseñas mediante hash.
- [ ] Verificar la integridad referencial.
- [ ] Comprobar el almacenamiento de matrículas.
- [ ] Comprobar las consultas SQL.

## 10. Resultado esperado

Obtener una base de datos relacional que permita gestionar correctamente la información necesaria para el funcionamiento del sistema.

## 11. Seguimiento

Issue relacionado: #5.

Estado: Diseño preliminar pendiente de implementación y pruebas.
