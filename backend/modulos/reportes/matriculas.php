
<?php

require_once __DIR__ .
    '/../../autenticacion/verificar-sesion.php';

require_once __DIR__ .
    '/../../config/conexion.php';

verificarRol([
    'Administrador',
    'Personal de matricula'
]);

header('Cache-Control: no-store');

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

    $total = count($matriculas);
    $pendientes = 0;
    $aprobadas = 0;
    $observadas = 0;

    foreach ($matriculas as $m) {

        switch ($m['estado']) {

            case 'Pendiente':
                $pendientes++;
                break;

            case 'Aprobada':
                $aprobadas++;
                break;

            case 'Observada':
                $observadas++;
                break;
        }
    }

} catch (Throwable $e) {

    error_log($e->getMessage());

    http_response_code(500);
    exit('Error al generar el reporte.');
}

function escapar(mixed $valor): string
{
    return htmlspecialchars(
        (string) $valor,
        ENT_QUOTES,
        'UTF-8'
    );
}

date_default_timezone_set('America/Lima');

?>

<!DOCTYPE html>
<html lang="es">
<head>

    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>NEXO - Reporte de matriculas</title>

    <style>

        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            color: #1e293b;
        }

        header {
            text-align: center;
            border-bottom: 3px solid #174b82;
            padding-bottom: 15px;
        }

        h1, h2 {
            color: #174b82;
        }

        .resumen {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin: 25px 0;
        }

        .tarjeta {
            flex: 1;
            min-width: 120px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            padding: 15px;
            text-align: center;
        }

        .numero {
            font-size: 28px;
            font-weight: bold;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            font-size: 13px;
        }

        th, td {
            border: 1px solid #cbd5e1;
            padding: 10px;
            text-align: left;
        }

        th {
            background: #174b82;
            color: white;
        }

        tr:nth-child(even) {
            background: #f1f5f9;
        }

        .Pendiente {
            color: #a16207;
            font-weight: bold;
        }

        .Aprobada {
            color: #15803d;
            font-weight: bold;
        }

        .Observada {
            color: #b91c1c;
            font-weight: bold;
        }

        button {
            background: #174b82;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        footer {
            margin-top: 30px;
            text-align: center;
            font-size: 12px;
        }

        @media print {

            button {
                display: none;
            }

            body {
                margin: 10px;
            }

            tr {
                break-inside: avoid;
            }

            th {
                color: black;
                background: #eeeeee;
            }
        }

        @page {
            size: A4 landscape;
            margin: 12mm;
        }

    </style>

</head>

<body>

<header>

    <h1>NEXO</h1>

    <h2>IESP Simon Bolivar</h2>

    <p>Sistema Web de Matricula</p>

    <h2>Reporte general de matriculas</h2>

    <p>
        Fecha de emision:
        <?= date('d/m/Y H:i') ?>
    </p>

</header>

<div class="resumen">

    <div class="tarjeta">
        Total
        <div class="numero"><?= $total ?></div>
    </div>

    <div class="tarjeta">
        Pendientes
        <div class="numero Pendiente">
            <?= $pendientes ?>
        </div>
    </div>

    <div class="tarjeta">
        Aprobadas
        <div class="numero Aprobada">
            <?= $aprobadas ?>
        </div>
    </div>

    <div class="tarjeta">
        Observadas
        <div class="numero Observada">
            <?= $observadas ?>
        </div>
    </div>

</div>

<button onclick="window.print()">
    Imprimir / Guardar PDF
</button>

<table>

    <thead>

        <tr>
            <th>ID</th>
            <th>Codigo</th>
            <th>Estudiante</th>
            <th>Periodo</th>
            <th>Fecha</th>
            <th>Cursos</th>
            <th>Estado</th>
        </tr>

    </thead>

    <tbody>

        <?php foreach ($matriculas as $m): ?>

        <tr>

            <td>
                <?= escapar($m['id_matricula']) ?>
            </td>

            <td>
                <?= escapar($m['codigo']) ?>
            </td>

            <td>
                <?= escapar(
                    $m['nombres'] . ' ' .
                    $m['apellidos']
                ) ?>
            </td>

            <td>
                <?= escapar($m['periodo']) ?>
            </td>

            <td>
                <?= escapar($m['fecha_solicitud']) ?>
            </td>

            <td>
                <?= escapar($m['total_cursos']) ?>
            </td>

            <td class="<?= escapar($m['estado']) ?>">
                <?= escapar($m['estado']) ?>
            </td>

        </tr>

        <?php endforeach; ?>

        <?php if (empty($matriculas)): ?>

        <tr>
            <td colspan="7">
                No existen matriculas registradas.
            </td>
        </tr>

        <?php endif; ?>

    </tbody>

</table>

<footer>

    <p>
        Generado por:
        <?= escapar(
            $_SESSION['nombres'] . ' ' .
            $_SESSION['apellidos']
        ) ?>
    </p>

    <p>NEXO - Sistema Web de Matricula</p>

</footer>

</body>
</html>
