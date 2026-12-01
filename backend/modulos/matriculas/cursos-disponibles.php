
<?php

require_once __DIR__ .
    '/../../autenticacion/verificar-sesion.php';

require_once __DIR__ .
    '/../../config/conexion.php';

verificarRol([
    'Estudiante',
    'Administrador',
    'Personal de matricula'
]);


header('Content-Type: application/json; charset=utf-8');

try {

    $consulta = $pdo->query(
        "SELECT
            h.id_horario,
            c.id_curso,
            c.codigo,
            c.nombre AS curso,
            c.creditos,
            ci.nombre AS ciclo,
            p.id_periodo,
            p.nombre AS periodo,
            h.dia,
            h.hora_inicio,
            h.hora_fin,
            h.aula
        FROM horarios h
        INNER JOIN cursos c
            ON h.id_curso = c.id_curso
        INNER JOIN ciclos ci
            ON c.id_ciclo = ci.id_ciclo
        INNER JOIN periodos p
            ON h.id_periodo = p.id_periodo
        WHERE c.estado = 1
        AND p.estado = 'Activo'
        ORDER BY ci.numero, c.nombre, h.dia"
    );

    $cursos = $consulta->fetchAll();

    echo json_encode([
        'success' => true,
        'total' => count($cursos),
        'cursos' => $cursos
    ], JSON_UNESCAPED_UNICODE);

} catch (Throwable $e) {

    error_log($e->getMessage());

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'mensaje' => 'Error al consultar los cursos.'
    ]);
}
