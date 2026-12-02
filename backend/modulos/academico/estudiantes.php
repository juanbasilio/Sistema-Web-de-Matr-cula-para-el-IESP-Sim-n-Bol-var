
<?php

require_once __DIR__ .
    '/../../autenticacion/verificar-sesion.php';

require_once __DIR__ .
    '/../../config/conexion.php';

verificarRol([
    'Administrador',
    'Personal de matricula'
]);

header('Content-Type: application/json; charset=utf-8');

function responder(bool $success, string $mensaje, int $codigo = 200): void
{
    http_response_code($codigo);

    exit(json_encode([
        'success' => $success,
        'mensaje' => $mensaje
    ], JSON_UNESCAPED_UNICODE));
}

function campo(string $nombre): string
{
    $valor = $_POST[$nombre] ?? '';

    return is_string($valor) ? trim($valor) : '';
}

try {

    // CONSULTAR ESTUDIANTES

    if ($_SERVER['REQUEST_METHOD'] === 'GET') {

        $consulta = $pdo->query(
            "SELECT
                e.id_estudiante,
                e.id_usuario,
                e.codigo,
                e.dni,
                e.telefono,
                e.direccion,
                u.nombres,
                u.apellidos,
                u.correo,
                u.estado,
                u.fecha_registro
             FROM estudiantes e
             INNER JOIN usuarios u
                ON e.id_usuario = u.id_usuario
             ORDER BY u.apellidos, u.nombres"
        );

        $estudiantes = $consulta->fetchAll();

        echo json_encode([
            'success' => true,
            'total' => count($estudiantes),
            'estudiantes' => $estudiantes
        ], JSON_UNESCAPED_UNICODE);

        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        responder(false, 'Metodo no permitido.', 405);
    }

    verificarToken();

    $accion = campo('accion');

    $id = filter_var(
        $_POST['id_estudiante'] ?? null,
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1]]
    );

    // ACTIVAR O DESACTIVAR ESTUDIANTE

    if (in_array(
        $accion,
        ['activar', 'desactivar'],
        true
    )) {

        if (!$id) {
            responder(false, 'Estudiante no valido.', 400);
        }

        $estado = $accion === 'activar' ? 1 : 0;

        $consulta = $pdo->prepare(
            "UPDATE usuarios u
             INNER JOIN estudiantes e
                ON e.id_usuario = u.id_usuario
             INNER JOIN roles r
                ON r.id_rol = u.id_rol
             SET u.estado = ?
             WHERE e.id_estudiante = ?
             AND r.nombre = 'Estudiante'"
        );

        $consulta->execute([$estado, $id]);

        if ($consulta->rowCount() === 0) {
            responder(
                false,
                'Estudiante inexistente o sin cambios.',
                409
            );
        }

        responder(true, 'Estado actualizado correctamente.');
    }

    if (!in_array(
        $accion,
        ['registrar', 'editar'],
        true
    )) {
        responder(false, 'Accion no valida.', 400);
    }

    // RECIBIR DATOS

    $nombres = campo('nombres');
    $apellidos = campo('apellidos');
    $correo = strtolower(campo('correo'));
    $codigo = strtoupper(campo('codigo'));
    $dni = campo('dni');
    $telefono = campo('telefono');
    $direccion = campo('direccion');

    $contrasena = $_POST['contrasena'] ?? '';

    // VALIDAR DATOS

    if (
        $nombres === '' ||
        $apellidos === '' ||
        $codigo === '' ||
        !filter_var($correo, FILTER_VALIDATE_EMAIL) ||
        !preg_match('/^[0-9]{8}$/', $dni) ||
        strlen($nombres) > 100 ||
        strlen($apellidos) > 100 ||
        strlen($correo) > 150 ||
        strlen($codigo) > 20 ||
        strlen($telefono) > 20 ||
        strlen($direccion) > 200
    ) {
        responder(
            false,
            'Completa correctamente los datos obligatorios.',
            400
        );
    }

    if (
        !is_string($contrasena) ||
        (
            ($accion === 'registrar' || $contrasena !== '') &&
            (
                strlen($contrasena) < 8 ||
                strlen($contrasena) > 72 ||
                strpos($contrasena, "\0") !== false
            )
        )
    ) {
        responder(
            false,
            'La contrasena debe tener entre 8 y 72 bytes.',
            400
        );
    }

    if ($accion === 'editar' && !$id) {
        responder(false, 'Estudiante no valido.', 400);
    }

    $pdo->beginTransaction();

    // REGISTRAR ESTUDIANTE

    if ($accion === 'registrar') {

        $consulta = $pdo->prepare(
            "SELECT id_rol
             FROM roles
             WHERE nombre = 'Estudiante'"
        );

        $consulta->execute();

        $idRol = $consulta->fetchColumn();

        if (!$idRol) {
            throw new RuntimeException(
                'No existe el rol Estudiante.'
            );
        }

        $hash = password_hash(
            $contrasena,
            PASSWORD_DEFAULT
        );

        $consulta = $pdo->prepare(
            "INSERT INTO usuarios
             (id_rol, nombres, apellidos,
              correo, contrasena_hash, estado)
             VALUES (?, ?, ?, ?, ?, 1)"
        );

        $consulta->execute([
            $idRol,
            $nombres,
            $apellidos,
            $correo,
            $hash
        ]);

        $idUsuario = $pdo->lastInsertId();

        $consulta = $pdo->prepare(
            "INSERT INTO estudiantes
             (id_usuario, codigo, dni,
              telefono, direccion)
             VALUES (?, ?, ?, ?, ?)"
        );

        $consulta->execute([
            $idUsuario,
            $codigo,
            $dni,
            $telefono,
            $direccion
        ]);

        $pdo->commit();

        responder(
            true,
            'Estudiante registrado correctamente.',
            201
        );
    }

    // EDITAR ESTUDIANTE

    if ($accion === 'editar') {

        $consulta = $pdo->prepare(
            "SELECT e.id_usuario
             FROM estudiantes e
             INNER JOIN usuarios u
                ON e.id_usuario = u.id_usuario
             INNER JOIN roles r
                ON r.id_rol = u.id_rol
             WHERE e.id_estudiante = ?
             AND r.nombre = 'Estudiante'
             FOR UPDATE"
        );

        $consulta->execute([$id]);

        $idUsuario = $consulta->fetchColumn();

        if (!$idUsuario) {

            $pdo->rollBack();

            responder(
                false,
                'Estudiante no encontrado.',
                404
            );
        }

        $consulta = $pdo->prepare(
            "UPDATE usuarios
             SET nombres = ?,
                 apellidos = ?,
                 correo = ?
             WHERE id_usuario = ?"
        );

        $consulta->execute([
            $nombres,
            $apellidos,
            $correo,
            $idUsuario
        ]);

        // Cambiar contrasena solo si se proporciona.

        if ($contrasena !== '') {

            $hash = password_hash(
                $contrasena,
                PASSWORD_DEFAULT
            );

            $consulta = $pdo->prepare(
                "UPDATE usuarios
                 SET contrasena_hash = ?
                 WHERE id_usuario = ?"
            );

            $consulta->execute([
                $hash,
                $idUsuario
            ]);
        }

        $consulta = $pdo->prepare(
            "UPDATE estudiantes
             SET codigo = ?,
                 dni = ?,
                 telefono = ?,
                 direccion = ?
             WHERE id_estudiante = ?"
        );

        $consulta->execute([
            $codigo,
            $dni,
            $telefono,
            $direccion,
            $id
        ]);

        $pdo->commit();

        responder(
            true,
            'Estudiante actualizado correctamente.'
        );
    }

} catch (Throwable $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    if (
        $e instanceof PDOException &&
        ($e->errorInfo[1] ?? null) == 1062
    ) {
        responder(
            false,
            'El correo, DNI o codigo ya esta registrado.',
            409
        );
    }

    error_log($e->getMessage());

    responder(
        false,
        'Error en la gestion de estudiantes.',
        500
    );
}
