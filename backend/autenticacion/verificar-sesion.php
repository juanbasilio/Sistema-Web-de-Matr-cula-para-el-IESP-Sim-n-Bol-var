
<?php

if (session_status() === PHP_SESSION_NONE) {

    ini_set('session.use_strict_mode', '1');

    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => !empty($_SERVER['HTTPS'])
            && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax'
    ]);

    session_start();
}

function verificarSesion(): void
{
    if (empty($_SESSION['id_usuario'])) {
        http_response_code(401);
        exit('Debes iniciar sesion.');
    }

    require __DIR__ . '/../config/conexion.php';

    $consulta = $pdo->prepare(
        "SELECT u.estado, u.id_rol, r.nombre AS rol
         FROM usuarios u
         INNER JOIN roles r
            ON u.id_rol = r.id_rol
         WHERE u.id_usuario = ?"
    );

    $consulta->execute([
        $_SESSION['id_usuario']
    ]);

    $usuario = $consulta->fetch();

    if (
        !$usuario ||
        (int) $usuario['estado'] !== 1 ||
        (int) $usuario['id_rol'] !==
            (int) ($_SESSION['id_rol'] ?? 0) ||
        $usuario['rol'] !== ($_SESSION['rol'] ?? '')
    ) {
        $_SESSION = [];
        session_destroy();

        http_response_code(401);
        exit('Sesion no valida. Inicia sesion nuevamente.');
    }
}

function verificarRol(array $rolesPermitidos): void
{
    verificarSesion();

    if (!in_array(
        $_SESSION['rol'] ?? '',
        $rolesPermitidos,
        true
    )) {
        http_response_code(403);
        exit('Acceso denegado. No tienes permisos.');
    }
}

function generarToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] =
            bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function verificarToken(): void
{
    $token = $_POST['csrf_token'] ?? '';

    if (
        !is_string($token) ||
        empty($_SESSION['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $token)
    ) {
        http_response_code(403);
        exit('Solicitud no valida.');
    }
}
