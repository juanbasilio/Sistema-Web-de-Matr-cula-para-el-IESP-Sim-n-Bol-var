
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

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    http_response_code(405);

    exit(json_encode([
        'success' => false,
        'mensaje' => 'Metodo no permitido.'
    ]));
}

verificarToken();

$idMatricula = filter_var(
    $_POST['id_matricula'] ?? null,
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
        "UPDATE matriculas
         SET estado = 'Aprobada',
             motivo_observacion = NULL
         WHERE id_matricula = ?
         AND estado = 'Pendiente'"
    );

    $consulta->execute([$idMatricula]);

    if ($consulta->rowCount() === 0) {

        http_response_code(409);

        exit(json_encode([
            'success' => false,
            'mensaje' => 'La matricula no existe o ya fue revisada.'
        ]));
    }

    echo json_encode([
        'success' => true,
        'mensaje' => 'Matricula aprobada correctamente.'
    ], JSON_UNESCAPED_UNICODE);

} catch (Throwable $e) {

    error_log($e->getMessage());

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'mensaje' => 'Error al aprobar la matricula.'
    ]);
}
