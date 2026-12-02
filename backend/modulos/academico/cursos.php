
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

try {

    if ($_SERVER['REQUEST_METHOD'] === 'GET') {

        $consulta = $pdo->query(
            "SELECT
                c.*,
                ci.nombre AS ciclo
             FROM cursos c
             INNER JOIN ciclos ci
                ON c.id_ciclo = ci.id_ciclo
             ORDER BY ci.numero, c.nombre"
        );

        $cursos = $consulta->fetchAll();

        $ciclos = $pdo->query(
            "SELECT id_ciclo, numero, nombre
             FROM ciclos ORDER BY numero"
        )->fetchAll();

        echo json_encode([
            'success' => true,
            'total' => count($cursos),
            'cursos' => $cursos,
            'ciclos' => $ciclos
        ], JSON_UNESCAPED_UNICODE);

        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        responder(false, 'Metodo no permitido.', 405);
    }

    verificarToken();

    $accion = $_POST['accion'] ?? '';

    $id = filter_var(
        $_POST['id_curso'] ?? null,
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1]]
    );

    // Desactivar o reactivar un curso.

    if ($accion === 'desactivar' ||
        $accion === 'activar') {

        if (!$id) {
            responder(false, 'Curso no valido.', 400);
        }

        $estado = $accion === 'activar' ? 1 : 0;

        $consulta = $pdo->prepare(
            "UPDATE cursos
             SET estado = ?
             WHERE id_curso = ?"
        );

        $consulta->execute([$estado, $id]);

        if ($consulta->rowCount() === 0) {
            responder(
                false,
                'Curso inexistente o sin cambios.',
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

    $codigo = $_POST['codigo'] ?? '';
    $nombre = $_POST['nombre'] ?? '';

    if (!is_string($codigo) ||
        !is_string($nombre)) {
        responder(false, 'Datos no validos.', 400);
    }

    $codigo = strtoupper(trim($codigo));
    $nombre = trim($nombre);

    $idCiclo = filter_var(
        $_POST['id_ciclo'] ?? null,
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1]]
    );

    $creditos = filter_var(
        $_POST['creditos'] ?? null,
        FILTER_VALIDATE_INT,
        ['options' => [
            'min_range' => 1,
            'max_range' => 30
        ]]
    );

    if (
        $codigo === '' ||
        $nombre === '' ||
        strlen($codigo) > 20 ||
        strlen($nombre) > 150 ||
        !$idCiclo ||
        !$creditos
    ) {
        responder(
            false,
            'Completa los campos correctamente.',
            400
        );
    }

    $consulta = $pdo->prepare(
        "SELECT id_ciclo FROM ciclos
         WHERE id_ciclo = ?"
    );

    $consulta->execute([$idCiclo]);

    if (!$consulta->fetch()) {
        responder(false, 'Ciclo inexistente.', 400);
    }

    if ($accion === 'registrar') {

        $consulta = $pdo->prepare(
            "INSERT INTO cursos
             (id_ciclo, codigo, nombre, creditos, estado)
             VALUES (?, ?, ?, ?, 1)"
        );

        $consulta->execute([
            $idCiclo,
            $codigo,
            $nombre,
            $creditos
        ]);

        responder(
            true,
            'Curso registrado correctamente.',
            201
        );
    }

    if ($accion === 'editar') {

        if (!$id) {
            responder(false, 'Curso no valido.', 400);
        }

        $consulta = $pdo->prepare(
            "UPDATE cursos
             SET id_ciclo = ?,
                 codigo = ?,
                 nombre = ?,
                 creditos = ?
             WHERE id_curso = ?"
        );

        $consulta->execute([
            $idCiclo,
            $codigo,
            $nombre,
            $creditos,
            $id
        ]);

        if ($consulta->rowCount() === 0) {
            responder(
                false,
                'Curso inexistente o sin cambios.',
                409
            );
        }

        responder(
            true,
            'Curso actualizado correctamente.'
        );
    }

} catch (Throwable $e) {

    if (
        $e instanceof PDOException &&
        ($e->errorInfo[1] ?? null) == 1062
    ) {
        responder(
            false,
            'El codigo del curso ya existe.',
            409
        );
    }

    error_log($e->getMessage());

    responder(
        false,
        'Error en la gestion de cursos.',
        500
    );
}
