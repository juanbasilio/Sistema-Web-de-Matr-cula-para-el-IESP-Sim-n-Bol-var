
<?php

require_once __DIR__ . '/../../backend/autenticacion/verificar-sesion.php';

verificarRol(['Estudiante']);

$nombre = htmlspecialchars(
    $_SESSION['nombres'] . ' ' . $_SESSION['apellidos'],
    ENT_QUOTES,
    'UTF-8'
);

$correo = htmlspecialchars(
    $_SESSION['correo'],
    ENT_QUOTES,
    'UTF-8'
);

?>

<!DOCTYPE html>
<html lang="es">
<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Panel del estudiante | NEXO</title>

    <link rel="stylesheet" href="../css/style.css">

</head>

<body class="nexo-inicio nexo-estudiante">

    <header class="inicio-header">

        <div class="inicio-logo">
            NEXO <span>EDU</span>
        </div>

        <div class="inicio-usuario">

            <span class="inicio-acceso">
                Estudiante
            </span>

            <span class="inicio-avatar">
                NX
            </span>

        </div>

    </header>

    <main class="inicio-contenido">

        <section class="inicio-banner">

            <span class="inicio-etiqueta">
                PANEL DEL ESTUDIANTE
            </span>

            <h1>
                ¡BIENVENIDO!<br>
                <span><?= $nombre ?></span>
            </h1>

            <p>Gestiona tu formación académica.</p>

            <a href="../pages/matricula.php">
                Ver mi matrícula →
            </a>

        </section>

        <section class="inicio-seccion">

            <div class="inicio-titulo">
                <h2>Mis opciones</h2>
            </div>

            <div class="inicio-grid">

                <article class="estudiante-tarjeta">

                    <div class="estudiante-icono">
                        📚
                    </div>

                    <h3>Programas académicos</h3>

                    <p>Consulta la oferta académica.</p>

                    <a href="../pages/programas.php">
                        Ver programas
                    </a>

                </article>

                <article class="estudiante-tarjeta">

                    <div class="estudiante-icono">
                        📋
                    </div>

                    <h3>Mi matrícula</h3>

                    <p>Consulta tus solicitudes y estados.</p>

                    <a href="../pages/matricula.php">
                        Ver matrícula
                    </a>

                </article>

                <article class="estudiante-tarjeta">

                    <div class="estudiante-icono">
                        🕒
                    </div>

                    <h3>Cursos y horarios</h3>

                    <p>
                        Consulta los cursos y horarios
                        disponibles para matricularte.
                    </p>

                    <a href="../pages/solicitud-matricula.php">
                        Ver cursos y horarios
                    </a>

                </article>

                <article class="estudiante-tarjeta">

                    <div class="estudiante-icono">
                        👤
                    </div>

                    <h3>Mi cuenta</h3>

                    <p><?= $nombre ?></p>
                    <p><?= $correo ?></p>

                    <a href="../pages/cuenta.php">
                        Ver mi cuenta
                    </a>

                </article>

            </div>

        </section>

    </main>

    <nav class="inicio-navegacion"
         aria-label="Navegación principal">

        <a href="estudiante.php"
           class="nav-activo"
           aria-current="page">
            <span>⌂</span>
            Inicio
        </a>

        <a href="../pages/programas.php">
            <span>▤</span>
            Programas
        </a>

        <a href="../pages/matricula.php">
            <span>▣</span>
            Matrícula
        </a>

        <a href="../pages/cuenta.php">
            <span>●</span>
            Cuenta
        </a>

    </nav>

</body>
</html>
