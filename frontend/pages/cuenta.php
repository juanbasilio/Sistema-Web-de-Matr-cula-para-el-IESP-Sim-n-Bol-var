
<?php

require_once __DIR__ . '/../../backend/autenticacion/verificar-sesion.php';

if (empty($_SESSION['id_usuario'])) {
    header('Location: login.php');
    exit;
}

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

$csrfToken = generarToken();

?>

<!DOCTYPE html>
<html lang="es">
<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Mi cuenta | NEXO</title>

    <link rel="stylesheet" href="../css/style.css">

</head>

<body class="nexo-inicio nexo-cuenta">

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

        <a href="../paneles/estudiante.php"
           class="cuenta-volver">
            ← Volver al inicio
        </a>

        <h2 class="cuenta-titulo">Mi cuenta</h2>

        <section class="cuenta-perfil">

            <div class="cuenta-avatar">
                NX
            </div>

            <div class="cuenta-datos">

                <h3><?= $nombre ?></h3>

                <p><?= $correo ?></p>

                <span>Estudiante</span>

            </div>

        </section>

        <section class="cuenta-opciones">

            <a href="matricula.php">

                <span>Mi matrícula</span>

                <span>›</span>

            </a>

            <div class="cuenta-opcion-pendiente">

                <span>Método de pago</span>

                <small>Próximamente</small>

            </div>

            <div class="cuenta-opcion-pendiente">

                <span>Configuración</span>

                <small>Próximamente</small>

            </div>

        </section>

       
<form class="cuenta-cerrar"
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

        <a href="matricula.php">
            <span>▣</span>
            Matrícula
        </a>

        <a href="cuenta.php"
           class="nav-activo"
           aria-current="page">
            <span>●</span>
            Cuenta
        </a>

    </nav>

</body>
</html>
