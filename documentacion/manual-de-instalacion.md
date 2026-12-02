
# MANUAL DE INSTALACIÓN

## NEXO – Sistema Web de Matrícula

- **Institución:** IESP Simón Bolívar
- **Curso:** Aplicaciones con Enfoque Tecnológico
- **Docente:** Yonni Yovani López
- **Versión:** 1.0
- **Año:** 2026

## 1. Introducción

El presente manual describe el procedimiento necesario
para instalar, configurar y ejecutar el sistema web
de matrícula NEXO en un entorno de desarrollo local.

## 2. Requisitos de instalación

### 2.1. Hardware recomendado

| Componente | Recomendación |
|---|---|
| Procesador | Doble núcleo o superior |
| Memoria RAM | 4 GB o superior |
| Almacenamiento disponible | 2 GB |
| Conexión a Internet | Para descargar herramientas y repositorio |

### 2.2. Software

- Windows 10 u 11.
- XAMPP.
- Apache.
- PHP 8.x.
- MySQL o MariaDB.
- Visual Studio Code.
- Git.
- Navegador web actualizado.

## 3. Instalación de herramientas

Descargar e instalar las siguientes herramientas:

- XAMPP: https://www.apachefriends.org/
- Visual Studio Code: https://code.visualstudio.com/
- Git: https://git-scm.com/

## 4. Descargar el proyecto

Abrir PowerShell y ejecutar:

```powershell
cd C:\xampp\htdocs

git clone https://github.com/juanbasilio/Sistema-Web-de-Matr-cula-para-el-IESP-Sim-n-Bol-var.git nexo_matricula

cd nexo_matricula

git switch main
```

Si el proyecto ya está descargado, únicamente se
deberá actualizar mediante:

```powershell
git pull origin main
```

## 5. Iniciar los servicios

Abrir el panel de control de XAMPP.

Activar los siguientes servicios:

- Apache.
- MySQL.

Comprobar que ambos servicios se encuentren activos.

En el entorno de desarrollo utilizado por el proyecto,
Apache está configurado en el puerto 8080.

## 6. Configuración de la base de datos

### 6.1. Acceder a phpMyAdmin

Ingresar desde el navegador:

http://localhost:8080/phpmyadmin/

Si Apache utiliza el puerto 80, ingresar mediante:

http://localhost/phpmyadmin/

### 6.2. Importar la base de datos

Seleccionar la opción Importar y cargar el archivo:

database/nexo_matricula.sql

Si el script requiere una base de datos previamente
seleccionada, crear primero nexo_matricula.

### 6.3. Aplicar la actualización de seguridad

Seleccionar la base de datos nexo_matricula e importar:

database/actualizacion-01-seguridad.sql

### 6.4. Verificar las tablas

La base de datos debe contener diez tablas:

1. roles
2. usuarios
3. estudiantes
4. ciclos
5. periodos
6. cursos
7. horarios
8. matriculas
9. detalle_matricula
10. intentos_login

Verificar también que se encuentren registrados
los roles y ciclos académicos iniciales.

## 7. Configuración de la conexión PHP

Ingresar al directorio:

backend/config/

Copiar el archivo:

config.example.php

Y renombrar la copia como:

config.local.php

Configurar los parámetros de conexión:

```php
<?php

return [
    'host' => '127.0.0.1',
    'puerto' => 3306,
    'base_datos' => 'nexo_matricula',
    'usuario' => 'root',
    'contrasena' => ''
];
```

Los valores anteriores corresponden a una configuración
local de ejemplo. Deben ajustarse según la instalación.

El archivo config.local.php no debe publicarse en GitHub,
debido a que puede contener credenciales privadas.

## 8. Configuración de usuarios

El sistema utiliza tres roles:

- Administrador.
- Personal de matricula.
- Estudiante.

Las cuentas de acceso deben registrarse con contraseñas
protegidas mediante password_hash() de PHP.

Las cuentas de prueba utilizadas durante el desarrollo
son exclusivamente para el entorno local.

La creación inicial de una cuenta administrativa deberá
realizarse mediante un procedimiento seguro de instalación.

No se deben almacenar contraseñas en texto plano.

## 9. Ejecutar el sistema

Abrir el navegador e ingresar:

http://localhost:8080/nexo_matricula/frontend/index.php

Introducir las credenciales de un usuario registrado.

El sistema deberá redirigir al panel correspondiente
según el rol del usuario.

## 10. Verificación de funcionamiento

Comprobar las siguientes operaciones:

- Conexión con la base de datos.
- Inicio y cierre de sesión.
- Control de roles y permisos.
- Consulta de estudiantes.
- Consulta de cursos y horarios.
- Registro de matrículas.
- Aprobación y observación de solicitudes.
- Generación de reportes.

## 11. Solución de problemas

| Problema | Posible solución |
|---|---|
| Apache no inicia | Verificar conflictos de puertos. |
| MySQL no inicia | Revisar el servicio y puerto configurado. |
| Error de conexión | Revisar config.local.php. |
| Base de datos inexistente | Importar el script SQL principal. |
| Tabla intentos_login inexistente | Importar la actualización de seguridad. |
| Error 404 | Verificar la ruta y existencia del archivo. |
| Acceso denegado | Comprobar el rol del usuario. |
| Credenciales incorrectas | Verificar la cuenta y contraseña. |
| Solicitud no válida | Revisar la sesión y token CSRF. |

## 12. Copias de seguridad

Para respaldar la base de datos:

1. Ingresar a phpMyAdmin.
2. Seleccionar nexo_matricula.
3. Presionar Exportar.
4. Seleccionar el formato SQL.
5. Guardar el archivo en una ubicación segura.

Las copias que contengan información personal no deben
publicarse en repositorios públicos.

## 13. Recomendaciones de seguridad

- Utilizar contraseñas seguras.
- No publicar archivos de configuración privada.
- Mantener actualizadas las herramientas.
- Realizar copias de seguridad periódicas.
- No utilizar cuentas de prueba en producción.
- Configurar HTTPS antes de un despliegue público.
- Completar las pruebas de seguridad del sistema.

## 14. Conclusión

El procedimiento de instalación permite configurar NEXO
en un entorno local para su desarrollo, evaluación
y ejecución de pruebas funcionales.
