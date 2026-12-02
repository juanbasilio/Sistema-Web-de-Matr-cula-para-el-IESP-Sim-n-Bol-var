
<?php

require_once __DIR__ . '/../../backend/autenticacion/verificar-sesion.php';

verificarRol(['Administrador']);

$nombre = htmlspecialchars(
    $_SESSION['nombres'] . ' ' . $_SESSION['apellidos'],
    ENT_QUOTES,
    'UTF-8'
);

$csrfToken = generarToken();

?>

<!DOCTYPE html>
<html lang="es">
<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Panel del administrador | NEXO</title>

    <link rel="stylesheet" href="../css/style.css">

</head>

<body class="nexo-inicio nexo-admin">

    <header class="inicio-header">

        <div class="inicio-logo">
            NEXO <span>EDU</span>
        </div>

        <div class="inicio-usuario">

            <span class="inicio-acceso">
                Administrador
            </span>

            <span class="inicio-avatar">
                AD
            </span>

        </div>

    </header>

    <main class="inicio-contenido">

        <section class="inicio-banner">

            <span class="inicio-etiqueta">
                PANEL DEL ADMINISTRADOR
            </span>

            <h1>
                ¡BIENVENIDO!<br>
                <span><?= $nombre ?></span>
            </h1>

            <p>
                Gestiona y supervisa el sistema de matrícula NEXO.
            </p>

        </section>

        <section class="inicio-seccion">

            <div class="inicio-titulo">
                <h2>Gestión del sistema</h2>
            </div>

            <div class="inicio-grid">

                <article class="admin-tarjeta">

                    <div class="admin-icono">
                        👥
                    </div>

                    <h3>Gestión de estudiantes</h3>

                    <p>
                        Registra, consulta, edita y administra
                        las cuentas de estudiantes.
                    </p>

                    <a href="../gestion/estudiantes.php">
                        Gestionar estudiantes
                    </a>

                </article>

                <article class="admin-tarjeta">

                    <div class="admin-icono">
                        📚
                    </div>

                    <h3>Gestión de cursos</h3>

                    <p>
                        Registra y administra los cursos
                        de cada ciclo académico.
                    </p>

                    <a href="../gestion/cursos.php">
                        Gestionar cursos
                    </a>

                </article>

                <article class="admin-tarjeta">

                    <div class="admin-icono">
                        🕒
                    </div>

                    <h3>Gestión de horarios</h3>

                    <p>
                        Organiza los horarios de las
                        actividades académicas.
                    </p>
<a href="../gestion/matriculas.php">
    Gestionar matrículas
</a>

                </article>

                <article class="admin-tarjeta">

                    <div class="admin-icono">
                        📋
                    </div>

                    <h3>Gestión de matrículas</h3>

                    <p>
                        Consulta y administra las
                        solicitudes de matrícula.
                    </p>

                  <a href="../gestion/horarios.php">
    Gestionar horarios
</a>
                </article>

            </div>

        </section>

        <form class="admin-cerrar"
              action="../../backend/autenticacion/logout.php"
              method="POST">

            <input type="hidden"
                   name="csrf_token"
                   value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">

            <button type="submit">
                Cerrar sesión
            </button>

        </form>

    </main>

    <footer class="gestion-footer">

        © 2026 NEXO - Sistema Web de Matrícula

    </footer>

</body>
</html>
