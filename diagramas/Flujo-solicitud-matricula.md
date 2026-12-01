# Diagrama de flujo – Solicitud de matrícula

## 1. Descripción

El diagrama representa el procedimiento mediante el cual el estudiante registra una solicitud de matrícula, considerando la consulta de la oferta académica y la validación de la información ingresada.

## 2. Objetivo

Facilitar el registro de solicitudes de matrícula mediante un proceso digital, organizado y seguro.

## 3. Diagrama de flujo

![Diagrama de solicitud de matrícula](solicitud-matricula.png)

## 4. Requerimientos funcionales relacionados

| Código | Requerimiento |
|---|---|
| RF03 | Gestión de cursos y horarios disponibles. |
| RF04 | Registro de solicitudes de matrícula. |
| RF05 | Consulta del estado de matrícula. |

## 5. Requerimientos no funcionales relacionados

- RNF01: Seguridad y control de acceso.
- RNF02: Facilidad de uso.
- RNF03: Integridad y validación de datos.

## 6. Historia de usuario

HU04: Como estudiante, quiero registrar una solicitud de matrícula para participar en el ciclo académico correspondiente.

## 7. Criterios de aceptación

- [ ] Permitir la consulta de cursos y horarios disponibles.
- [ ] Validar los campos obligatorios.
- [ ] Evitar solicitudes duplicadas cuando corresponda.
- [ ] Registrar correctamente la solicitud.
- [ ] Asignar el estado Pendiente.
- [ ] Mostrar una confirmación del registro.

## 8. Resultado esperado

La solicitud de matrícula queda almacenada correctamente en la base de datos con el estado Pendiente y puede ser consultada por el estudiante.

## 9. Caso de prueba relacionado

CP04: Registrar una solicitud de matrícula completa y verificar que su estado sea Pendiente.

## 10. Seguimiento

Issues relacionados: #2, #7 y #8.

Estado: Diseño preliminar pendiente de implementación y pruebas.
