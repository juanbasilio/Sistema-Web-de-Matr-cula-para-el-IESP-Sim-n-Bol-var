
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

function fechaValida(mixed $fecha): bool
{
    if (!is_string($fecha)) {
        return false;
    }

    $d = DateTime::createFromFormat('!Y-m-d', $fecha);

    return $d && $d->format('Y-m-d') === $fecha;
}

try {

    if ($_SERVER['REQUEST_METHOD'] === 'GET') {

        $periodos = $pdo->query(
            "SELECT * FROM periodos
             ORDER BY fecha_inicio DESC"
        )->fetchAll();

        echo json_encode([
            'success' => true,
            'total' => count($periodos),
            'periodos' => $periodos
        ], JSON_UNESCAPED_UNICODE);

        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        responder(false, 'Metodo no permitido.', 405);
    }

    verificarToken();

    $accion = $_POST['accion'] ?? '';

    $id = filter_var(
        $_POST['id_periodo'] ?? null,
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1]]
    );

    if ($accion === 'activar' ||
        $accion === 'desactivar') {

        if (!$id) {
            responder(false, 'Periodo no valido.', 400);
        }

        $estado = $accion === 'activar'
            ? 'Activo'
            : 'Inactivo';

        $consulta = $pdo->prepare(
            "UPDATE periodos
             SET estado = ?
             WHERE id_periodo = ?"
        );

        $consulta->execute([$estado, $id]);

        if ($consulta->rowCount() === 0) {
            responder(
                false,
                'Periodo inexistente o sin cambios.',
                409
            );
        }

        responder(true, 'Estado actualizado.');
    }

    if (!in_array(
        $accion,
        ['registrar', 'editar'],
        true
    )) {
        responder(false, 'Accion no valida.', 400);
    }

    $nombre = $_POST['nombre'] ?? '';
    $inicio = $_POST['fecha_inicio'] ?? '';
    $fin = $_POST['fecha_fin'] ?? '';

    if (
        !is_string($nombre) ||
        trim($nombre) === '' ||
        strlen($nombre) > 30 ||
        !fechaValida($inicio) ||
        !fechaValida($fin) ||
        $fin <= $inicio
    ) {
        responder(
            false,
            'Nombre o fechas no validas.',
            400
        );
    }

    $nombre = trim($nombre);

    if ($accion === 'registrar') {

        $consulta = $pdo->prepare(
            "INSERT INTO periodos
             (nombre, fecha_inicio, fecha_fin, estado)
             VALUES (?, ?, ?, 'Activo')"
        );

        $consulta->execute([
            $nombre,
            $inicio,
            $fin
        ]);

        responder(
            true,
            'Periodo registrado correctamente.',
            201
        );
    }

    if ($accion === 'editar') {

        if (!$id) {
            responder(false, 'Periodo no valido.', 400);
        }

        $consulta = $pdo->prepare(
            "UPDATE periodos
             SET nombre = ?,
                 fecha_inicio = ?,
                 fecha_fin = ?
             WHERE id_periodo = ?"
        );

        $consulta->execute([
            $nombre,
            $inicio,
            $fin,
            $id
        ]);

        if ($consulta->rowCount() === 0) {
            responder(
                false,
                'Periodo inexistente o sin cambios.',
                409
            );
        }

        responder(
            true,
            'Periodo actualizado correctamente.'
        );
    }

} catch (Throwable $e) {

    if (
        $e instanceof PDOException &&
        ($e->errorInfo[1] ?? null) == 1062
    ) {
        responder(
            false,
            'El periodo ya existe.',
            409
        );
    }

    error_log($e->getMessage());

    responder(
        false,
        'Error en la gestion de periodos.',
        500
    );
}
