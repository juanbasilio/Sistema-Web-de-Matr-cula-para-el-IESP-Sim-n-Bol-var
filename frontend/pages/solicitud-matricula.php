
<?php

require_once __DIR__ . '/../../backend/autenticacion/verificar-sesion.php';

if (empty($_SESSION['id_usuario'])) {
    header('Location: login.php');
    exit;
}

verificarRol(['Estudiante']);

$csrfToken = generarToken();

?>

<!DOCTYPE html>
<html lang="es">
<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Solicitud de matrícula | NEXO</title>

    <link rel="stylesheet" href="../css/style.css">

</head>

<body class="nexo-inicio nexo-solicitud">

    <header class="inicio-header">

        <div class="inicio-logo">
            NEXO <span>EDU</span>
        </div>

        <div class="inicio-usuario">

            <span class="inicio-acceso">
                Estudiante
            </span>

            <a href="cuenta.php" class="inicio-avatar">
                NX
            </a>

        </div>

    </header>

    <main class="inicio-contenido">

        <a href="../paneles/estudiante.php"
           class="solicitud-volver">
            ← Volver al panel
        </a>

        <h2 class="solicitud-titulo">
            Solicitud de matrícula
        </h2>

        <p class="solicitud-descripcion">
            Selecciona tu periodo académico y los cursos
            que deseas llevar.
        </p>

        <form id="formSolicitud">

            <input type="hidden"
                   name="csrf_token"
                   id="csrf_token"
                   value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">

            <section class="solicitud-seccion">

                <label for="id_periodo">
                    Periodo académico
                </label>

                <select id="id_periodo"
                        name="id_periodo"
                        required>

                    <option value="">
                        Selecciona un periodo
                    </option>

                </select>

            </section>

            <h3>Cursos disponibles</h3>

            <div id="listaCursos">

                Cargando cursos disponibles...

            </div>

            <section class="solicitud-seccion">

                <h3>Resumen de matrícula</h3>

                <div class="solicitud-resumen">

                    <span>Cursos seleccionados</span>

                    <strong id="totalCursos">0</strong>

                </div>

                <div class="solicitud-resumen">

                    <span>Total de créditos</span>

                    <strong id="totalCreditos">0</strong>

                </div>

                <p id="mensajeSolicitud"
                   role="status"
                   aria-live="polite"></p>

                <button type="submit"
                        id="btnEnviar"
                        disabled>

                    Enviar solicitud de matrícula →

                </button>

                <a href="matricula.php"
                   id="verMatricula"
                   hidden>

                    Ver mi matrícula →

                </a>

            </section>

        </form>

    </main>

    <nav class="inicio-navegacion"
         aria-label="Navegación principal">

        <a href="../paneles/estudiante.php">
            <span>⌂</span>
            Inicio
        </a>

        <a href="programas.php">
            <span>▤</span>
            Programas
        </a>

        <a href="matricula.php"
           class="nav-activo">
            <span>▣</span>
            Matrícula
        </a>

        <a href="cuenta.php">
            <span>●</span>
            Cuenta
        </a>

    </nav>

    <script src="../js/solicitud-matricula.js"></script>

</body>
</html>
