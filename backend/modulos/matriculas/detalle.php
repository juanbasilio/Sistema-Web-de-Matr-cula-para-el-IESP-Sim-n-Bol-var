
<?php

require_once __DIR__ .
    '/../../autenticacion/verificar-sesion.php';

require_once __DIR__ .
    '/../../config/conexion.php';

verificarRol([
    'Administrador',
    'Personal de matricula',
    'Estudiante'
]);

header('Content-Type: application/json; charset=utf-8');

$idMatricula = filter_var(
    $_GET['id_matricula'] ?? null,
    FILTER_VALIDATE_INT,
    ['options' => ['min_range' => 1]]
);

if (!$idMatricula) {

    http_response_code(400);

    exit(json_encode([
        'success' => false,
        'mensaje' => 'Matricula no valida.'
    ]));
}

try {

    $consulta = $pdo->prepare(
        "SELECT
            m.*,
            e.id_usuario,
            e.codigo,
            u.nombres,
            u.apellidos,
            p.nombre AS periodo
        FROM matriculas m
        INNER JOIN estudiantes e
            ON m.id_estudiante = e.id_estudiante
        INNER JOIN usuarios u
            ON e.id_usuario = u.id_usuario
        INNER JOIN periodos p
            ON m.id_periodo = p.id_periodo
        WHERE m.id_matricula = ?"
    );

    $consulta->execute([$idMatricula]);

    $matricula = $consulta->fetch();

    if (
        !$matricula ||
        (
            $_SESSION['rol'] === 'Estudiante' &&
            (int) $matricula['id_usuario'] !==
            (int) $_SESSION['id_usuario']
        )
    ) {

        http_response_code(404);

        exit(json_encode([
            'success' => false,
            'mensaje' => 'Matricula no encontrada.'
        ]));
    }

    $consulta = $pdo->prepare(
        "SELECT
            c.codigo,
            c.nombre AS curso,
            c.creditos,
            h.dia,
            h.hora_inicio,
            h.hora_fin,
            h.aula
        FROM detalle_matricula d
        INNER JOIN horarios h
            ON d.id_horario = h.id_horario
        INNER JOIN cursos c
            ON h.id_curso = c.id_curso
        WHERE d.id_matricula = ?"
    );

    $consulta->execute([$idMatricula]);

    echo json_encode([
        'success' => true,
        'matricula' => $matricula,
        'cursos' => $consulta->fetchAll()
    ], JSON_UNESCAPED_UNICODE);

} catch (Throwable $e) {

    error_log($e->getMessage());

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'mensaje' => 'Error al consultar el detalle.'
    ]);
}
