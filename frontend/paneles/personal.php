
<?php

require_once __DIR__ .
    '/../../backend/autenticacion/verificar-sesion.php';

verificarRol(['Personal de matricula']);

$csrfToken = generarToken();

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Panel del personal | NEXO</title>

    <link rel="stylesheet" href="../css/style.css">

</head>

<body class="nexo-inicio nexo-admin">

    <header class="inicio-header">

        <div class="inicio-logo">
            NEXO <span>EDU</span>
        </div>

        <span class="inicio-acceso">
            Personal de matrícula
        </span>

    </header>

    <main class="inicio-contenido">

        <section class="personal-bienvenida">

            <span>GESTIÓN ACADÉMICA</span>

            <h1>Panel del personal de matrícula</h1>

            <p>
                Administra estudiantes, cursos, horarios
                y solicitudes de matrícula.
            </p>

        </section>

        <div class="personal-grid">

            <article class="admin-tarjeta">

                <div class="personal-icono">👥</div>

                <h2>Gestión de estudiantes</h2>

                <p>
                    Registra, consulta y actualiza
                    la información de los estudiantes.
                </p>

                <a href="../gestion/estudiantes.php">
                    Gestionar estudiantes
                </a>

            </article>

            <article class="admin-tarjeta">

                <div class="personal-icono">📚</div>

                <h2>Gestión de cursos</h2>

                <p>
                    Consulta y administra
                    los cursos académicos.
                </p>

                <a href="../gestion/cursos.php">
                    Gestionar cursos
                </a>

            </article>

            <article class="admin-tarjeta">

                <div class="personal-icono">📅</div>

                <h2>Gestión de horarios</h2>

                <p>
                    Organiza los horarios
                    y aulas disponibles.
                </p>

                <a href="../gestion/horarios.php">
                    Gestionar horarios
                </a>

            </article>

            <article class="admin-tarjeta">

                <div class="personal-icono">📋</div>

                <h2>Gestión de matrículas</h2>

                <p>
                    Consulta, aprueba y observa
                    las solicitudes de matrícula.
                </p>

                <a href="../gestion/matriculas.php">
                    Gestionar matrículas
                </a>

            </article>

        </div>

        <form class="personal-logout"
              method="POST"
              action="../../backend/autenticacion/logout.php">

            <input type="hidden"
                   name="csrf_token"
                   value="<?= htmlspecialchars(
                       $csrfToken,
                       ENT_QUOTES,
                       'UTF-8'
                   ) ?>">

            <button type="submit">
                Cerrar sesión
            </button>

        </form>

    </main>

    <footer class="gestion-footer">
        NEXO EDU | Sistema Web de Matrícula
    </footer>

</body>

</html>
