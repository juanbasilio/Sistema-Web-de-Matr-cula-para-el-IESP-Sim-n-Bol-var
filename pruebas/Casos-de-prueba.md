# Plan de pruebas – Sistema Web de Matrícula NEXO

## 1. Objetivo

Comprobar que el Sistema Web de Matrícula cumpla los requerimientos funcionales y no funcionales establecidos durante la planificación del proyecto.

## 2. Casos de prueba

| Código | Requerimiento | Acción | Resultado esperado | Estado |
|---|---|---|---|---|
| CP01 | RF01 | Ingresar credenciales válidas | Acceso al panel correspondiente | Pendiente |
| CP02 | RF01 | Ingresar contraseña incorrecta | Rechazar el acceso | Pendiente |
| CP03 | RF02 | Registrar estudiante con campos vacíos | Mostrar mensaje de validación | Pendiente |
| CP04 | RF04 | Registrar solicitud completa | Guardar matrícula como Pendiente | Pendiente |
| CP05 | RF06 | Aprobar una solicitud | Actualizar estado a Aprobada | Pendiente |
| CP06 | RNF01 | Acceder a funciones administrativas como estudiante | Denegar el acceso | Pendiente |
| CP07 | RF07 | Consultar reporte de matrículas | Mostrar los registros y sus estados | Pendiente |
| CP08 | RF03 | Registrar cursos y horarios | Mostrar la oferta académica | Pendiente |
| CP09 | RF05 | Consultar el estado de matrícula | Mostrar el estado actualizado | Pendiente |
| CP10 | RF06 | Observar una solicitud | Guardar el motivo de observación | Pendiente |
| CP11 | RF02 | Registrar y modificar estudiantes | Guardar correctamente los datos | Pendiente |
| CP12 | RF07 | Imprimir reporte de matrículas | Generar una vista imprimible | Pendiente |

## 3. Indicadores de eficacia

- Cumplir el 100 % de los requerimientos funcionales del MVP.
- Ejecutar todos los casos de prueba establecidos.
- Corregir los errores críticos antes de la entrega.
- Cumplir el cronograma acordado.

## 4. Registro de resultados

Los resultados se clasificarán de la siguiente manera:

- Pendiente: prueba todavía no ejecutada.
- Aprobada: cumple el resultado esperado.
- Fallida: no cumple el resultado esperado.
- Bloqueada: no puede ejecutarse por una dependencia o impedimento.

## 5. Evidencias

Las capturas de pantalla de cada prueba se incorporarán después de implementar las funcionalidades.

## 6. Requerimientos relacionados

RF01, RF02, RF03, RF04, RF05, RF06 y RF07.

RNF01, RNF02, RNF03, RNF04, RNF05 y RNF06 deberán verificarse mediante pruebas y revisiones específicas.

## 7. Seguimiento

Issues relacionados: #10 y #11.

Estado: Plan de pruebas pendiente de ejecución.
