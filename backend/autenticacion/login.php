
<?php

require_once __DIR__ . '/verificar-sesion.php';
require_once __DIR__ . '/../config/conexion.php';
require_once __DIR__ . '/control-intentos.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Metodo no permitido.');
}

verificarToken();

function errorLogin(string $mensaje): void
{
    $_SESSION['error_login'] = $mensaje;

   header('Location: ../../frontend/pages/login.php');
    exit;
}

$correo = $_POST['correo'] ?? '';
$contrasena = $_POST['contrasena'] ?? '';

if (!is_string($correo) || !is_string($contrasena)) {
    errorLogin('Datos no validos.');
}

$correo = strtolower(trim($correo));

if (
    !filter_var($correo, FILTER_VALIDATE_EMAIL) ||
    $contrasena === '' ||
    strlen($correo) > 150 ||
    strlen($contrasena) > 1024
) {
    errorLogin('Ingresa un correo y contrasena validos.');
}

try {

    if (cuentaBloqueada($pdo, $correo)) {
        errorLogin(
            'Demasiados intentos. Intenta en 5 minutos.'
        );
    }

    $consulta = $pdo->prepare(
        "SELECT
            u.id_usuario,
            u.id_rol,
            u.nombres,
            u.apellidos,
            u.correo,
            u.contrasena_hash,
            u.estado,
            r.nombre AS rol
        FROM usuarios u
        INNER JOIN roles r
            ON u.id_rol = r.id_rol
        WHERE u.correo = ?
        LIMIT 1"
    );

    $consulta->execute([$correo]);

    $usuario = $consulta->fetch();

    if (
        !$usuario ||
        !password_verify(
            $contrasena,
            $usuario['contrasena_hash']
        ) ||
        (int) $usuario['estado'] !== 1
    ) {
        registrarIntento($pdo, $correo);

        if (cuentaBloqueada($pdo, $correo)) {
            errorLogin(
                'Demasiados intentos. Intenta en 5 minutos.'
            );
        }

        errorLogin('Correo o contrasena incorrectos.');
    }

    $paneles = [
        'Administrador' => 'administrador.php',
        'Personal de matricula' => 'personal.php',
        'Estudiante' => 'estudiante.php'
    ];

    if (!isset($paneles[$usuario['rol']])) {
        errorLogin('Rol no autorizado.');
    }

    limpiarIntentos($pdo, $correo);

    session_regenerate_id(true);

    $_SESSION = [
        'id_usuario' => (int) $usuario['id_usuario'],
        'id_rol' => (int) $usuario['id_rol'],
        'nombres' => $usuario['nombres'],
        'apellidos' => $usuario['apellidos'],
        'correo' => $usuario['correo'],
        'rol' => $usuario['rol'],
        'csrf_token' => bin2hex(random_bytes(32))
    ];

   header(
    'Location: ../../frontend/paneles/' .
    $paneles[$usuario['rol']]
);
exit;

} catch (Throwable $e) {

    error_log($e->getMessage());

    errorLogin('Ocurrio un error. Intenta nuevamente.');
}
