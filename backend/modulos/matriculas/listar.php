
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

try {

    $consulta = $pdo->query(
        "SELECT
            m.id_matricula,
            e.codigo,
            u.nombres,
            u.apellidos,
            p.nombre AS periodo,
            m.fecha_solicitud,
            m.estado,
            m.motivo_observacion,
            (
                SELECT COUNT(*)
                FROM detalle_matricula d
                WHERE d.id_matricula = m.id_matricula
            ) AS total_cursos
        FROM matriculas m
        INNER JOIN estudiantes e
            ON m.id_estudiante = e.id_estudiante
        INNER JOIN usuarios u
            ON e.id_usuario = u.id_usuario
        INNER JOIN periodos p
            ON m.id_periodo = p.id_periodo
        ORDER BY m.fecha_solicitud DESC"
    );

    $matriculas = $consulta->fetchAll();

    echo json_encode([
        'success' => true,
        'total' => count($matriculas),
        'matriculas' => $matriculas
    ], JSON_UNESCAPED_UNICODE);

} catch (Throwable $e) {

    error_log($e->getMessage());

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'mensaje' => 'Error al consultar matriculas.'
    ]);
}
