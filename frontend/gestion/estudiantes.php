
<?php

require_once __DIR__ . '/../../backend/autenticacion/verificar-sesion.php';

verificarRol([
    'Administrador',
    'Personal de matricula'
]);

$csrfToken = generarToken();

$panel = $_SESSION['rol'] === 'Administrador'
    ? '../paneles/administrador.php'
    : '../paneles/personal.php';

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Gestión de estudiantes | NEXO</title>

    <link rel="stylesheet" href="../css/style.css">

</head>

<body class="nexo-inicio nexo-gestion nexo-estudiantes">

    <header class="inicio-header">

        <div class="inicio-logo">
            NEXO <span>EDU</span>
        </div>

        <span class="inicio-acceso">

            <?= htmlspecialchars(
                $_SESSION['rol'],
                ENT_QUOTES,
                'UTF-8'
            ) ?>

        </span>

    </header>

    <main class="inicio-contenido">

        <a href="<?= $panel ?>"
           class="gestion-volver">

            ← Volver al panel

        </a>

        <h1 class="gestion-titulo">
            Gestión de estudiantes
        </h1>

        <p class="estudiantes-descripcion">
            Registra, consulta y administra la información
            de los estudiantes del instituto.
        </p>

        <section class="gestion-seccion">

            <h2>Registrar estudiante</h2>

            <form id="formEstudiante">

                <input type="hidden"
                       id="csrf_token"
                       value="<?= htmlspecialchars(
                           $csrfToken,
                           ENT_QUOTES,
                           'UTF-8'
                       ) ?>">

                <input type="hidden"
                       id="id_estudiante">

                <div class="estudiantes-form-grid">

                    <div class="estudiantes-campo">

                        <label for="nombres">
                            Nombres
                        </label>

                        <input type="text"
                               id="nombres"
                               placeholder="Ingrese los nombres"
                               required>

                    </div>

                    <div class="estudiantes-campo">

                        <label for="apellidos">
                            Apellidos
                        </label>

                        <input type="text"
                               id="apellidos"
                               placeholder="Ingrese los apellidos"
                               required>

                    </div>

                    <div class="estudiantes-campo">

                        <label for="correo">
                            Correo electrónico
                        </label>

                        <input type="email"
                               id="correo"
                               placeholder="correo@ejemplo.com"
                               required>

                    </div>

                    <div class="estudiantes-campo">

                        <label for="codigo">
                            Código de estudiante
                        </label>

                        <input type="text"
                               id="codigo"
                               placeholder="Ingrese el código"
                               required>

                    </div>

                    <div class="estudiantes-campo">

                        <label for="dni">
                            DNI
                        </label>

                        <input type="text"
                               id="dni"
                               maxlength="8"
                               minlength="8"
                               pattern="[0-9]{8}"
                               inputmode="numeric"
                               placeholder="8 dígitos"
                               required>

                    </div>

                    <div class="estudiantes-campo">

                        <label for="telefono">
                            Teléfono
                        </label>

                        <input type="text"
                               id="telefono"
                               placeholder="Ingrese el teléfono">

                    </div>

                    <div class="estudiantes-campo">

                        <label for="direccion">
                            Dirección
                        </label>

                        <input type="text"
                               id="direccion"
                               placeholder="Ingrese la dirección">

                    </div>

                    <div class="estudiantes-campo">

                        <label for="contrasena">
                            Contraseña
                        </label>

                        <input type="password"
                               id="contrasena"
                               autocomplete="new-password"
                               placeholder="Ingrese la contraseña">

                    </div>

                </div>

                <div class="gestion-botones">

                    <button type="submit">
                        Registrar estudiante
                    </button>

                    <button type="button"
                            id="cancelarEdicion">

                        Cancelar

                    </button>

                </div>

            </form>

            <p id="mensaje"
               role="status"
               aria-live="polite"></p>

        </section>

        <section class="gestion-seccion">

            <h2>Estudiantes registrados</h2>

            <div class="gestion-buscador">

                <input type="search"
                       id="buscarEstudiante"
                       placeholder="Buscar estudiante..."
                       aria-label="Buscar estudiante">

            </div>

            <div id="listaEstudiantes">

                Cargando estudiantes...

            </div>

        </section>

    </main>

    <footer class="gestion-footer">

        NEXO EDU | Sistema Web de Matrícula

    </footer>

    <script src="../js/estudiantes.js"></script>

</body>
</html>
