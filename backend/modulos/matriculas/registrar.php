
<?php

require_once __DIR__ .
    '/../../autenticacion/verificar-sesion.php';

require_once __DIR__ .
    '/../../config/conexion.php';

header('Content-Type: application/json; charset=utf-8');

verificarRol([
    'Estudiante',
    'Administrador',
    'Personal de matricula'
]);

function responder($success, $mensaje, $codigo = 200)
{
    http_response_code($codigo);

    echo json_encode([
        'success' => $success,
        'mensaje' => $mensaje
    ], JSON_UNESCAPED_UNICODE);

    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    responder(false, 'Metodo no permitido.', 405);
}

verificarToken();

$idUsuario = $_SESSION['id_usuario'];
$rol = $_SESSION['rol'];

$idPeriodo = filter_var(
    $_POST['id_periodo'] ?? null,
    FILTER_VALIDATE_INT,
    ['options' => ['min_range' => 1]]
);

$horarios = $_POST['horarios'] ?? [];

if (!$idPeriodo || !is_array($horarios) ||
    empty($horarios) || count($horarios) > 50) {
    responder(false, 'Selecciona un periodo y cursos validos.', 400);
}

$ids = [];

foreach ($horarios as $horario) {

    $id = filter_var(
        $horario,
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1]]
    );

    if (!$id) {
        responder(false, 'Horario no valido.', 400);
    }

    $ids[] = $id;
}

$horarios = array_values(array_unique($ids));

try {

    $pdo->beginTransaction();

    // Obtener el estudiante desde su sesion.

   
// Identificar al estudiante de la matricula.

if ($rol === 'Estudiante') {

    $consulta = $pdo->prepare(
        "SELECT e.id_estudiante
         FROM estudiantes e
         INNER JOIN usuarios u
         ON e.id_usuario = u.id_usuario
         WHERE e.id_usuario = ?
         AND u.estado = 1"
    );

    $consulta->execute([$idUsuario]);

} else {

    $idSeleccionado = filter_var(
        $_POST['id_estudiante'] ?? null,
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1]]
    );

    if (!$idSeleccionado) {
        throw new DomainException(
            'Selecciona un estudiante valido.'
        );
    }

    $consulta = $pdo->prepare(
        "SELECT e.id_estudiante
         FROM estudiantes e
         INNER JOIN usuarios u
         ON e.id_usuario = u.id_usuario
         WHERE e.id_estudiante = ?
         AND u.estado = 1"
    );

    $consulta->execute([$idSeleccionado]);
}

$idEstudiante = $consulta->fetchColumn();

if (!$idEstudiante) {
    throw new DomainException(
        'El estudiante no existe o esta inactivo.'
    );
}


    // Comprobar que el periodo este activo.

    $consulta = $pdo->prepare(
        "SELECT id_periodo
         FROM periodos
         WHERE id_periodo = ?
         AND estado = 'Activo'"
    );

    $consulta->execute([$idPeriodo]);

    if (!$consulta->fetch()) {
        throw new DomainException(
            'El periodo no esta disponible.'
        );
    }

    // Evitar matriculas duplicadas.

    $consulta = $pdo->prepare(
        "SELECT id_matricula
         FROM matriculas
         WHERE id_estudiante = ?
         AND id_periodo = ?"
    );

    $consulta->execute([
        $idEstudiante,
        $idPeriodo
    ]);

    if ($consulta->fetch()) {
        throw new DomainException(
            'Ya tienes una matricula en este periodo.'
        );
    }

    // Validar los horarios seleccionados.

    $consulta = $pdo->prepare(
        "SELECT
            h.id_horario,
            h.id_curso,
            h.dia,
            h.hora_inicio,
            h.hora_fin
         FROM horarios h
         INNER JOIN cursos c
            ON h.id_curso = c.id_curso
         WHERE h.id_horario = ?
         AND h.id_periodo = ?
         AND c.estado = 1"
    );

    $seleccionados = [];

    foreach ($horarios as $idHorario) {

        $consulta->execute([
            $idHorario,
            $idPeriodo
        ]);

        $datos = $consulta->fetch();

        if (!$datos) {
            throw new DomainException(
                'Uno de los horarios no esta disponible.'
            );
        }

        foreach ($seleccionados as $anterior) {

            // Evitar seleccionar el mismo curso.

            if ($datos['id_curso'] ==
                $anterior['id_curso']) {

                throw new DomainException(
                    'No puedes seleccionar el mismo curso dos veces.'
                );
            }

            // Comprobar cruces de horarios.

            if (
                $datos['dia'] === $anterior['dia'] &&
                $datos['hora_inicio'] < $anterior['hora_fin'] &&
                $datos['hora_fin'] > $anterior['hora_inicio']
            ) {
                throw new DomainException(
                    'Existen cruces entre los horarios seleccionados.'
                );
            }
        }

        $seleccionados[] = $datos;
    }

    // Registrar la solicitud de matricula.

    $consulta = $pdo->prepare(
        "INSERT INTO matriculas
         (id_estudiante, id_periodo, estado)
         VALUES (?, ?, 'Pendiente')"
    );

    $consulta->execute([
        $idEstudiante,
        $idPeriodo
    ]);

    $idMatricula = $pdo->lastInsertId();

    // Registrar los horarios de la matricula.

    $detalle = $pdo->prepare(
        "INSERT INTO detalle_matricula
         (id_matricula, id_horario)
         VALUES (?, ?)"
    );

    foreach ($horarios as $idHorario) {

        $detalle->execute([
            $idMatricula,
            $idHorario
        ]);
    }

    $pdo->commit();

    responder(
        true,
        'Solicitud de matricula registrada correctamente.',
        201
    );

} catch (Throwable $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    if ($e instanceof DomainException) {
        responder(false, $e->getMessage(), 400);
    }

    if (
        $e instanceof PDOException &&
        ($e->errorInfo[1] ?? null) == 1062
    ) {
        responder(false, 'La matricula ya existe.', 409);
    }

    error_log($e->getMessage());

    responder(
        false,
        'Error al registrar la matricula.',
        500
    );
}
