# Diagrama de flujo – Aprobación u observación de matrícula

## 1. Descripción

El diagrama representa el proceso mediante el cual el personal autorizado revisa las solicitudes de matrícula y determina si deben aprobarse u observarse.

## 2. Objetivo

Controlar el proceso de matrícula mediante la revisión y validación de las solicitudes registradas por los estudiantes.

## 3. Diagrama de flujo

![Diagrama de aprobación de matrícula](aprobacion-matricula.png)

## 4. Requerimientos funcionales relacionados

| Código | Requerimiento |
|---|---|
| RF05 | Consulta del estado de matrícula. |
| RF06 | Aprobación u observación de solicitudes de matrícula. |

## 5. Requerimientos no funcionales relacionados

- RNF01: Control de acceso según roles.
- RNF02: Facilidad de uso.
- RNF03: Integridad y actualización correcta de los datos.

## 6. Historia de usuario

HU05: Como personal autorizado, quiero aprobar u observar solicitudes para controlar el proceso de matrícula.

## 7. Criterios de aceptación

- [ ] Consultar las solicitudes pendientes.
- [ ] Revisar los datos de cada solicitud.
- [ ] Aprobar las solicitudes válidas.
- [ ] Observar las solicitudes que no cumplan los requisitos.
- [ ] Registrar el motivo de observación.
- [ ] Actualizar correctamente el estado.
- [ ] Permitir que el estudiante consulte el resultado.
- [ ] Restringir la aprobación a usuarios autorizados.

## 8. Resultado esperado

La solicitud cambia al estado Aprobada u Observada según la decisión del personal autorizado. El estudiante puede consultar el estado actualizado.

## 9. Casos de prueba relacionados

- CP05: Aprobar una solicitud como usuario autorizado.
- CP06: Verificar las restricciones de acceso según el rol.
- Prueba adicional propuesta: Observar una solicitud y comprobar que se registra el motivo.

## 10. Seguimiento

Issues relacionados: #2, #8 y #10.

Estado: Diseño preliminar pendiente de implementación y pruebas.
