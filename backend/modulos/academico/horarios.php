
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

function responder($success, $mensaje, $codigo = 200)
{
    http_response_code($codigo);

    exit(json_encode([
        'success' => $success,
        'mensaje' => $mensaje
    ], JSON_UNESCAPED_UNICODE));
}

function horaValida(mixed $hora): bool
{
    return is_string($hora) &&
        preg_match(
            '/^(?:[01][0-9]|2[0-3]):[0-5][0-9]$/',
            $hora
        ) === 1;
}

try {

    if ($_SERVER['REQUEST_METHOD'] === 'GET') {

        $horarios = $pdo->query(
            "SELECT
                h.*,
                c.nombre AS curso,
                c.codigo,
                p.nombre AS periodo
             FROM horarios h
             INNER JOIN cursos c
                ON h.id_curso = c.id_curso
             INNER JOIN periodos p
                ON h.id_periodo = p.id_periodo
             ORDER BY p.nombre DESC,
                      h.dia,
                      h.hora_inicio"
        )->fetchAll();

        $cursos = $pdo->query(
            "SELECT id_curso, codigo, nombre
             FROM cursos
             WHERE estado = 1
             ORDER BY nombre"
        )->fetchAll();

        $periodos = $pdo->query(
            "SELECT id_periodo, nombre
             FROM periodos
             WHERE estado = 'Activo'"
        )->fetchAll();

        echo json_encode([
            'success' => true,
            'total' => count($horarios),
            'horarios' => $horarios,
            'cursos' => $cursos,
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
        $_POST['id_horario'] ?? null,
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1]]
    );

    if ($accion === 'eliminar') {

        if (!$id) {
            responder(false, 'Horario no valido.', 400);
        }

        $consulta = $pdo->prepare(
            "DELETE FROM horarios
             WHERE id_horario = ?
             AND NOT EXISTS (
                 SELECT 1
                 FROM detalle_matricula d
                 WHERE d.id_horario = horarios.id_horario
             )"
        );

        $consulta->execute([$id]);

        if ($consulta->rowCount() === 0) {
            responder(
                false,
                'Horario inexistente o asociado a matriculas.',
                409
            );
        }

        responder(
            true,
            'Horario eliminado correctamente.'
        );
    }

    if (!in_array(
        $accion,
        ['registrar', 'editar'],
        true
    )) {
        responder(false, 'Accion no valida.', 400);
    }

    if ($accion === 'editar' && !$id) {
        responder(false, 'Horario no valido.', 400);
    }

    $idCurso = filter_var(
        $_POST['id_curso'] ?? null,
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1]]
    );

    $idPeriodo = filter_var(
        $_POST['id_periodo'] ?? null,
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1]]
    );

    $dia = $_POST['dia'] ?? '';
    $inicio = $_POST['hora_inicio'] ?? '';
    $fin = $_POST['hora_fin'] ?? '';
    $aula = $_POST['aula'] ?? '';

    $dias = [
        'Lunes',
        'Martes',
        'Miercoles',
        'Jueves',
        'Viernes',
        'Sabado',
        'Domingo'
    ];

    if (
        !$idCurso ||
        !$idPeriodo ||
        !in_array($dia, $dias, true) ||
        !horaValida($inicio) ||
        !horaValida($fin) ||
        $fin <= $inicio ||
        !is_string($aula) ||
        trim($aula) === '' ||
        strlen($aula) > 30
    ) {
        responder(
            false,
            'Completa correctamente los datos del horario.',
            400
        );
    }

    $aula = strtoupper(trim($aula));

    $consulta = $pdo->prepare(
        "SELECT id_curso
         FROM cursos
         WHERE id_curso = ?
         AND estado = 1"
    );

    $consulta->execute([$idCurso]);

    if (!$consulta->fetch()) {
        responder(false, 'Curso no disponible.', 400);
    }

    $consulta = $pdo->prepare(
        "SELECT id_periodo
         FROM periodos
         WHERE id_periodo = ?
         AND estado = 'Activo'"
    );

    $consulta->execute([$idPeriodo]);

    if (!$consulta->fetch()) {
        responder(false, 'Periodo no disponible.', 400);
    }

    // Comprobar cruces en la misma aula.

    $consulta = $pdo->prepare(
        "SELECT id_horario
         FROM horarios
         WHERE id_periodo = ?
         AND dia = ?
         AND aula = ?
         AND hora_inicio < ?
         AND hora_fin > ?
         AND id_horario <> ?"
    );

    $consulta->execute([
        $idPeriodo,
        $dia,
        $aula,
        $fin,
        $inicio,
        $accion === 'editar' ? $id : 0
    ]);

    if ($consulta->fetch()) {

        responder(
            false,
            'El aula ya esta ocupada en ese horario.',
            409
        );
    }

    if ($accion === 'registrar') {

        $consulta = $pdo->prepare(
            "INSERT INTO horarios
             (id_curso, id_periodo, dia,
              hora_inicio, hora_fin, aula)
             VALUES (?, ?, ?, ?, ?, ?)"
        );

        $consulta->execute([
            $idCurso,
            $idPeriodo,
            $dia,
            $inicio,
            $fin,
            $aula
        ]);

        responder(
            true,
            'Horario registrado correctamente.',
            201
        );
    }

    if ($accion === 'editar') {

        $consulta = $pdo->prepare(
            "UPDATE horarios
             SET id_curso = ?,
                 id_periodo = ?,
                 dia = ?,
                 hora_inicio = ?,
                 hora_fin = ?,
                 aula = ?
             WHERE id_horario = ?
             AND NOT EXISTS (
                 SELECT 1
                 FROM detalle_matricula d
                 WHERE d.id_horario = horarios.id_horario
             )"
        );

        $consulta->execute([
            $idCurso,
            $idPeriodo,
            $dia,
            $inicio,
            $fin,
            $aula,
            $id
        ]);

        if ($consulta->rowCount() === 0) {
            responder(
                false,
                'Horario asociado a matriculas, inexistente o sin cambios.',
                409
            );
        }

        responder(
            true,
            'Horario actualizado correctamente.'
        );
    }

} catch (Throwable $e) {

    error_log($e->getMessage());

    responder(
        false,
        'Error en la gestion de horarios.',
        500
    );
}
