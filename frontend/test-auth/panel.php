
<?php

require_once __DIR__ .
    '/../../backend/autenticacion/verificar-sesion.php';

verificarSesion();

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>NEXO - Sesion exitosa</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #eef2f7;
            padding: 40px;
        }

        .panel {
            background: white;
            max-width: 600px;
            margin: auto;
            padding: 30px;
            border-radius: 12px;
        }

        h1 {
            color: #15803d;
        }

        button {
            background: #b91c1c;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }
    </style>
</head>

<body>

<div class="panel">

    <h1>Inicio de sesion exitoso</h1>

    <p>
        <strong>Usuario:</strong>

        <?= htmlspecialchars(
            $_SESSION['nombres'] . ' ' .
            $_SESSION['apellidos']
        ) ?>
    </p>

    <p>
        <strong>Correo:</strong>
        <?= htmlspecialchars($_SESSION['correo']) ?>
    </p>

    <p>
        <strong>Rol:</strong>
        <?= htmlspecialchars($_SESSION['rol']) ?>
    </p>

    <p>
        <strong>Estado:</strong> Sesion activa
    </p>

    <hr>

    <p>
        <a href="administrador.php">
            Probar acceso exclusivo del administrador
        </a>
    </p>

    <form method="POST"
          action="../../backend/autenticacion/logout.php">

        <input type="hidden"
               name="csrf_token"
               value="<?= htmlspecialchars(generarToken()) ?>">

        <button type="submit">
            Cerrar sesion
        </button>

    </form>

</div>

</body>
</html>
