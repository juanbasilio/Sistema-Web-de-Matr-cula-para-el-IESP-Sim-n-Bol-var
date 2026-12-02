
<?php

require_once __DIR__ . '/../../backend/autenticacion/verificar-sesion.php';

$csrfToken = generarToken();

$error = $_SESSION['error_login'] ?? '';
unset($_SESSION['error_login']);

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión | NEXO</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body class="nexo-login">

    <div class="login-contenedor">

        <header class="login-encabezado">

            <a href="../index.html" class="login-volver">
                ← Volver al inicio
            </a>

            <h1>NEXO</h1>

            <h2>Bienvenidos al Sistema de Matrícula</h2>

            <p>Rendimiento sin límites.</p>

        </header>

        <main class="login-contenido">

            <h2>Iniciar sesión</h2>

            <?php if ($error !== ''): ?>
                <p class="login-error" role="alert">
                    <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                </p>
            <?php endif; ?>

            <form action="../../backend/autenticacion/login.php"
                  method="POST">

                <input type="hidden" name="csrf_token"
                       value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">

                <label for="correo">Correo electrónico</label>

                <input type="email"
                       id="correo"
                       name="correo"
                       placeholder="nombre@correo.com"
                       autocomplete="email"
                       required>

                <label for="contrasena">Contraseña</label>

                <input type="password"
                       id="contrasena"
                       name="contrasena"
                       placeholder="Tu contraseña"
                       autocomplete="current-password"
                       required>

                <span class="login-recuperar">
                    ¿Olvidaste tu contraseña?
                </span>

                <button type="submit">Ingresar</button>

            </form>

            <div class="login-separador">
                <span>o</span>
            </div>

            <button type="button"
                    class="login-crear"
                    disabled>
                Crear cuenta
            </button>

        </main>

    </div>

</body>
</html>
