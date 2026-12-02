
# MANUAL DE USUARIO

## NEXO – Sistema Web de Matrícula

- **Institución:** IESP Simón Bolívar
- **Curso:** Aplicaciones con Enfoque Tecnológico
- **Docente:** Yonni Yovani López
- **Versión:** 1.0
- **Año:** 2026

## 1. Introducción

NEXO es un sistema web diseñado para facilitar
la gestión del proceso de matrícula del
IESP Simón Bolívar.

Permite administrar información académica, registrar
solicitudes de matrícula, consultar estados y generar
reportes.

## 2. Objetivo del manual

Orientar a los usuarios en el manejo de las principales
funcionalidades del sistema, considerando los permisos
correspondientes a cada rol.

## 3. Tipos de usuarios

| Rol | Funciones principales |
|---|---|
| Administrador | Gestión académica, matrículas y reportes. |
| Personal de matrícula | Registro y gestión académica de matrículas. |
| Estudiante | Registro y consulta de sus propias matrículas. |

## 4. Acceso al sistema

### 4.1. Iniciar sesión

1. Abrir el navegador web.
2. Ingresar a la dirección del sistema NEXO.
3. Introducir el correo electrónico registrado.
4. Introducir la contraseña.
5. Enviar el formulario de inicio de sesión.

El sistema validará las credenciales y dirigirá
al usuario al panel correspondiente.

### 4.2. Credenciales incorrectas

Cuando el correo o contraseña sean incorrectos,
el sistema mostrará un mensaje de error.

Después de cinco intentos fallidos, el sistema
contempla un bloqueo temporal de cinco minutos.

### 4.3. Cerrar sesión

Utilizar la opción de cierre de sesión disponible
en el sistema.

Esta operación finalizará la sesión del usuario
y restringirá el acceso a las páginas protegidas.

## 5. Funciones del administrador

### 5.1. Gestión de estudiantes

El administrador podrá:

- Consultar estudiantes registrados.
- Registrar nuevos estudiantes.
- Modificar sus datos personales.
- Crear cuentas de acceso.
- Activar y desactivar estudiantes.

Para registrar un estudiante se solicitarán:

- Nombres.
- Apellidos.
- Código de estudiante.
- DNI.
- Correo electrónico.
- Teléfono.
- Dirección.
- Contraseña.

El DNI, correo y código no deben duplicarse.

### 5.2. Gestión de cursos

El administrador podrá registrar, consultar,
modificar, activar y desactivar cursos.

Los datos principales de un curso son:

- Código.
- Nombre.
- Ciclo académico.
- Créditos.

### 5.3. Gestión de periodos académicos

Permite registrar y administrar los periodos
en los que se realizarán las matrículas.

Los datos principales son:

- Nombre del periodo.
- Fecha de inicio.
- Fecha de finalización.
- Estado.

### 5.4. Gestión de horarios

Permite organizar los horarios de los cursos.

Los datos principales son:

- Curso.
- Periodo académico.
- Día.
- Hora de inicio.
- Hora de finalización.
- Aula.

El sistema contempla validaciones de disponibilidad
y cruces de horarios en una misma aula.

Los horarios asociados a matrículas se encuentran
protegidos contra modificaciones y eliminaciones.

### 5.5. Registrar matrículas

El administrador puede registrar una solicitud
en nombre de un estudiante.

Procedimiento general:

1. Seleccionar al estudiante.
2. Seleccionar un periodo activo.
3. Consultar los cursos y horarios disponibles.
4. Seleccionar los horarios correspondientes.
5. Registrar la solicitud.

La solicitud comenzará en estado Pendiente.

### 5.6. Revisar matrículas

El administrador puede consultar las solicitudes
registradas y sus respectivos detalles.

Una solicitud pendiente podrá ser aprobada
u observada.

## 6. Funciones del personal de matrícula

El personal autorizado puede realizar operaciones
de gestión académica y matrícula según sus permisos.

### 6.1. Registrar una matrícula

1. Seleccionar al estudiante.
2. Seleccionar el periodo académico.
3. Consultar los cursos y horarios disponibles.
4. Seleccionar los horarios.
5. Registrar la solicitud.

### 6.2. Aprobar una matrícula

1. Consultar las solicitudes pendientes.
2. Seleccionar una matrícula.
3. Revisar su información.
4. Ejecutar la aprobación.

La solicitud cambiará al estado Aprobada.

### 6.3. Observar una matrícula

1. Seleccionar una solicitud pendiente.
2. Revisar la información registrada.
3. Introducir el motivo de observación.
4. Ejecutar la observación.

La solicitud cambiará al estado Observada.

El motivo de observación es obligatorio.

## 7. Funciones del estudiante

### 7.1. Consultar cursos disponibles

El estudiante puede consultar los cursos y horarios
correspondientes a periodos académicos activos.

### 7.2. Registrar una solicitud de matrícula

1. Iniciar sesión como estudiante.
2. Consultar los cursos disponibles.
3. Seleccionar un periodo académico.
4. Seleccionar los horarios de los cursos.
5. Registrar la solicitud.

El sistema valida que:

- El periodo esté activo.
- Los cursos estén disponibles.
- No exista una matrícula duplicada.
- No se presenten cruces entre horarios.

### 7.3. Consultar el estado de matrícula

El estudiante puede consultar sus solicitudes
y conocer el resultado de su revisión.

| Estado | Significado |
|---|---|
| Pendiente | La solicitud está esperando revisión. |
| Aprobada | La solicitud fue aceptada. |
| Observada | La solicitud presenta una observación. |

Si la solicitud está observada, el estudiante
podrá consultar el motivo registrado.

### 7.4. Consultar el detalle de matrícula

El estudiante puede consultar los cursos y
horarios asociados a sus propias matrículas.

No puede consultar las matrículas de otros estudiantes.

## 8. Generación de reportes

Esta funcionalidad está disponible para el
administrador y el personal autorizado.

El reporte general muestra:

- Total de matrículas.
- Matrículas pendientes.
- Matrículas aprobadas.
- Matrículas observadas.
- Información de los estudiantes.
- Periodo académico.
- Cantidad de cursos seleccionados.

### 8.1. Imprimir un reporte

1. Acceder al reporte general.
2. Seleccionar Imprimir / Guardar PDF.
3. Elegir una impresora.
4. Confirmar la impresión.

### 8.2. Guardar un reporte en PDF

1. Acceder al reporte general.
2. Seleccionar Imprimir / Guardar PDF.
3. Elegir Guardar como PDF.
4. Seleccionar la ubicación del archivo.
5. Guardar el documento.

## 9. Mensajes del sistema

| Mensaje | Significado |
|---|---|
| Correo o contraseña incorrectos | Credenciales no válidas. |
| Acceso denegado | El usuario no tiene permisos. |
| Debes iniciar sesión | No existe una sesión activa. |
| Demasiados intentos | Bloqueo temporal de autenticación. |
| Matrícula registrada correctamente | Solicitud almacenada. |
| Ya tienes una matrícula | Existe una matrícula para el periodo. |
| Existen cruces de horarios | Los horarios seleccionados coinciden. |
| Matrícula aprobada correctamente | Solicitud aprobada. |
| Matrícula observada correctamente | Observación registrada. |

## 10. Recomendaciones para los usuarios

- Mantener las credenciales de acceso en privado.
- Cerrar sesión después de utilizar el sistema.
- Verificar la información antes de registrarla.
- Revisar los horarios seleccionados.
- Consultar periódicamente el estado de matrícula.
- Informar al administrador sobre posibles errores.

## 11. Limitaciones de la versión actual

El sistema corresponde a un producto mínimo viable
desarrollado con fines académicos.

Actualmente se contempla:

- Una matrícula por estudiante y periodo.
- Revisión de solicitudes pendientes.
- Reportes generales imprimibles.
- Gestión de información académica.
- Control de acceso mediante roles.

La corrección y reenvío de solicitudes observadas
no se encuentra implementada como flujo independiente.

## 12. Evidencias visuales

Las capturas de las interfaces definitivas serán
incorporadas después de completar la integración
del frontend y las pruebas generales.

## 13. Conclusión

NEXO facilita la organización y digitalización
del proceso de matrícula, proporcionando herramientas
para estudiantes y personal autorizado.
