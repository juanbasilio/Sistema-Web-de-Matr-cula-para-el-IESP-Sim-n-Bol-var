
<?php

require_once __DIR__ . '/../../backend/autenticacion/verificar-sesion.php';

if (empty($_SESSION['id_usuario'])) {
    header('Location: login.php');
    exit;
}

verificarRol(['Estudiante']);

require_once __DIR__ . '/../../backend/config/conexion.php';

$consulta = $pdo->prepare(
    "SELECT e.id_estudiante, e.codigo, e.dni,
            u.nombres, u.apellidos
     FROM estudiantes e
     INNER JOIN usuarios u
         ON e.id_usuario = u.id_usuario
     WHERE e.id_usuario = ?"
);

$consulta->execute([$_SESSION['id_usuario']]);
$estudiante = $consulta->fetch();

$matriculas = [];

if ($estudiante) {

    $consulta = $pdo->prepare(
        "SELECT m.id_matricula, m.estado,
                m.fecha_solicitud,
                m.motivo_observacion,
                p.nombre AS periodo
         FROM matriculas m
         INNER JOIN periodos p
             ON m.id_periodo = p.id_periodo
         WHERE m.id_estudiante = ?
         ORDER BY m.fecha_solicitud DESC"
    );

    $consulta->execute([$estudiante['id_estudiante']]);
    $matriculas = $consulta->fetchAll();
}

function escapar($valor): string
{
    return htmlspecialchars(
        (string) $valor,
        ENT_QUOTES,
        'UTF-8'
    );
}

?>

<!DOCTYPE html>
<html lang="es">
<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Mi matrícula | NEXO</title>

    <link rel="stylesheet" href="../css/style.css">

</head>

<body class="nexo-inicio nexo-matricula">

    <header class="inicio-header">

        <div class="inicio-logo">
            NEXO <span>EDU</span>
        </div>

        <div class="inicio-usuario">

            <span class="inicio-acceso">
                Estudiante
            </span>

            <a href="cuenta.php"
               class="inicio-avatar">
                NX
            </a>

        </div>

    </header>

    <main class="inicio-contenido">

        <a href="../paneles/estudiante.php"
           class="matricula-volver">
            ← Volver al panel
        </a>

        <h2 class="matricula-titulo">
            Mi matrícula
        </h2>

        <?php if ($estudiante): ?>

            <a href="solicitud-matricula.php"
               class="matricula-nueva">

                + Nueva solicitud de matrícula

            </a>

        <?php endif; ?>

        <div class="matricula-filtros">

            <button class="filtro activo"
                    data-estado="todo">
                Todo
            </button>

            <button class="filtro"
                    data-estado="Pendiente">
                Pendiente
            </button>

            <button class="filtro"
                    data-estado="Aprobada">
                Aprobada
            </button>

            <button class="filtro"
                    data-estado="Observada">
                Observada
            </button>

        </div>

        <section class="inicio-grid">

            <article class="matricula-tarjeta">

                <div class="matricula-icono">
                    👤
                </div>

                <h3>Datos del estudiante</h3>

                <?php if ($estudiante): ?>

                    <p>
                        <strong>Nombre:</strong>
                        <?= escapar(
                            $estudiante['nombres'] . ' ' .
                            $estudiante['apellidos']
                        ) ?>
                    </p>

                    <p>
                        <strong>DNI:</strong>
                        <?= escapar($estudiante['dni']) ?>
                    </p>

                    <p>
                        <strong>Código:</strong>
                        <?= escapar($estudiante['codigo']) ?>
                    </p>

                    <span class="matricula-estado aprobada">
                        Registrado
                    </span>

                <?php else: ?>

                    <p>Datos académicos no disponibles.</p>

                <?php endif; ?>

            </article>

            <article class="matricula-tarjeta">

                <div class="matricula-icono">
                    📚
                </div>

                <h3>Solicitud de matrícula</h3>

                <p>
                    Consulta tus solicitudes y su estado.
                </p>

                <p>
    Solicitudes registradas: <?= count($matriculas) ?>
</p>

<?php if ($estudiante): ?>

    <a href="solicitud-matricula.php"
       class="matricula-estado"
       style="display:block; text-decoration:none; text-align:center;">
        Solicitar matr&iacute;cula &rarr;
    </a>

<?php endif; ?>

            </article>

            <article class="matricula-tarjeta">

                <div class="matricula-icono">
                    📄
                </div>

                <h3>Documentos</h3>

                <p>Módulo pendiente de integración.</p>

            </article>

            <article class="matricula-tarjeta">

                <div class="matricula-icono">
                    💳
                </div>

                <h3>Pago de matrícula</h3>

                <p>Módulo pendiente de integración.</p>

            </article>

        </section>

        <section class="matricula-listado">

            <h2>Mis solicitudes</h2>

            <?php if (empty($matriculas)): ?>

                <p>No tienes solicitudes de matrícula.</p>

            <?php else: ?>

                <?php foreach ($matriculas as $matricula): ?>

                    <article class="matricula-registro"
                             data-estado="<?= escapar($matricula['estado']) ?>">

                        <h3>
                            Periodo:
                            <?= escapar($matricula['periodo']) ?>
                        </h3>

                        <p>
                            Fecha:
                            <?= escapar($matricula['fecha_solicitud']) ?>
                        </p>

                        <span class="matricula-estado <?= escapar(strtolower($matricula['estado'])) ?>">

                            <?= escapar($matricula['estado']) ?>

                        </span>

                        <?php if ($matricula['estado'] === 'Pendiente'): ?>

                            <div class="matricula-aviso aviso-pendiente">

                                <strong>Solicitud en revisión</strong>

                                <p>
                                    Tu solicitud fue registrada.
                                    El personal de matrícula
                                    revisará tu información.
                                </p>

                            </div>

                        <?php elseif ($matricula['estado'] === 'Aprobada'): ?>

                            <div class="matricula-aviso aviso-aprobada">

                                <strong>
                                    ✓ ¡Matrícula aprobada!
                                </strong>

                                <p>
                                    Tu solicitud de matrícula
                                    fue aprobada correctamente
                                    para el periodo
                                    <?= escapar($matricula['periodo']) ?>.
                                </p>

                            </div>

                        <?php elseif ($matricula['estado'] === 'Observada'): ?>

                            <div class="matricula-aviso aviso-observada">

                                <strong>
                                    Solicitud observada
                                </strong>

                                <p>
                                    <strong>Motivo:</strong>

                                    <?= escapar(
                                        $matricula['motivo_observacion']
                                    ) ?>
                                </p>

                                <p>
                                    Comunícate con el personal
                                    de matrícula para recibir
                                    orientación.
                                </p>

                            </div>

                        <?php endif; ?>

                    </article>

                <?php endforeach; ?>

            <?php endif; ?>

            <p id="sinResultados" hidden>
                No hay solicitudes con este estado.
            </p>

        </section>

    </main>

    <nav class="inicio-navegacion"
         aria-label="Navegación principal">

        <a href="../paneles/estudiante.php">
            <span>⌂</span>
            Inicio
        </a>

        <a href="programas.php">
            <span>▤</span>
            Programas
        </a>

        <a href="matricula.php"
           class="nav-activo"
           aria-current="page">
            <span>▣</span>
            Matrícula
        </a>

        <a href="cuenta.php">
            <span>●</span>
            Cuenta
        </a>

    </nav>

    <script>

        const filtros = document.querySelectorAll(
            '.matricula-filtros .filtro'
        );

        const registros = document.querySelectorAll(
            '.matricula-registro'
        );

        filtros.forEach(boton => {

            boton.addEventListener('click', () => {

                filtros.forEach(filtro => {
                    filtro.classList.remove('activo');
                });

                boton.classList.add('activo');

                const estado = boton.dataset.estado;
                let visibles = 0;

                registros.forEach(registro => {

                    const mostrar =
                        estado === 'todo' ||
                        registro.dataset.estado === estado;

                    registro.hidden = !mostrar;

                    if (mostrar) {
                        visibles++;
                    }

                });

                document.getElementById(
                    'sinResultados'
                ).hidden = registros.length === 0 ||
                           visibles > 0;

            });

        });

    </script>

</body>
</html>
