
<?php

require_once __DIR__ .
    '/../../backend/autenticacion/verificar-sesion.php';

$error = $_SESSION['error_login'] ?? '';
unset($_SESSION['error_login']);

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">
    <title>NEXO - Prueba de autenticacion</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #102743;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .contenedor {
            width: 420px;
            max-width: 95%;
            background: white;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0 10px 35px #0003;
        }

        h1 {
            color: #174b82;
            margin-bottom: 5px;
        }

        p {
            color: #64748b;
        }

        label {
            display: block;
            margin-top: 20px;
            margin-bottom: 8px;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccd5df;
            border-radius: 6px;
        }

        button {
            width: 100%;
            padding: 13px;
            margin-top: 25px;
            background: #174b82;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        button:hover {
            background: #103963;
        }

        .error {
            padding: 12px;
            background: #fee2e2;
            color: #b91c1c;
            border-radius: 6px;
        }

        .nota {
            text-align: center;
            font-size: 12px;
            margin-top: 25px;
        }
    </style>
</head>

<body>

<div class="contenedor">

    <h1>NEXO</h1>

    <p>Sistema Web de Matricula</p>
    <p>IESP Simon Bolivar</p>

    <h2>Iniciar sesion</h2>

    <?php if ($error): ?>

        <div class="error">
            <?= htmlspecialchars($error) ?>
        </div>

    <?php endif; ?>

    <form method="POST"
          action="../../backend/autenticacion/login.php">

        <input type="hidden"
               name="csrf_token"
               value="<?= htmlspecialchars(generarToken()) ?>">

        <label>Correo electronico</label>

        <input type="email"
               name="correo"
               placeholder="usuario@nexo.test"
               required>

        <label>Contrasena</label>

        <input type="password"
               name="contrasena"
               placeholder="Ingresa tu contrasena"
               required>

        <button type="submit">
            Iniciar sesion
        </button>

    </form>

    <p class="nota">
        Entorno temporal de pruebas - Backend
    </p>

</div>

</body>
</html>
