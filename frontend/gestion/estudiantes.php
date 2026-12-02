
<?php

require_once __DIR__ . '/../../backend/autenticacion/verificar-sesion.php';

verificarRol([
    'Administrador',
    'Personal de matricula'
]);

$csrfToken = generarToken();

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de estudiantes | NEXO</title>

    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

    <header>
        <h1>NEXO - Gestión de estudiantes</h1>
        <p>Administración de estudiantes registrados</p>
    </header>

    <main>
        <section>
            <h2>Registrar estudiante</h2>

            <form id="formEstudiante">

                <input type="hidden" id="csrf_token"
                    value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">

                <input type="hidden" id="id_estudiante">

                <label for="nombres">Nombres:</label>
                <input type="text" id="nombres" required>

                <label for="apellidos">Apellidos:</label>
                <input type="text" id="apellidos" required>

                <label for="correo">Correo electrónico:</label>
                <input type="email" id="correo" required>

                <label for="codigo">Código:</label>
                <input type="text" id="codigo" required>

                <label for="dni">DNI:</label>
                
<input type="text" id="dni" maxlength="8"
       minlength="8" pattern="[0-9]{8}"
       inputmode="numeric" required>

                <label for="telefono">Teléfono:</label>
                <input type="text" id="telefono">

                <label for="direccion">Dirección:</label>
                <input type="text" id="direccion">

                <label for="contrasena">Contraseña:</label>
                <input type="password" id="contrasena">

                <button type="submit">Registrar estudiante</button>
                <button type="button" id="cancelarEdicion">Cancelar</button>

            </form>

            <p id="mensaje"></p>
        </section>

        <section>
            <h2>Estudiantes registrados</h2>

            <div>
                <input type="search" id="buscarEstudiante"
                    placeholder="Buscar estudiante...">
            </div>

            <div id="listaEstudiantes">
                Cargando estudiantes...
            </div>
        </section>
    </main>

    <script src="../js/estudiantes.js"></script>

</body>
</html>
