
<?php

require_once __DIR__ . '/../../backend/autenticacion/verificar-sesion.php';

$programas = [
    [
        'nombre' => 'Desarrollo de Sistemas',
        'categoria' => 'sistemas'
    ],
    [
        'nombre' => 'Administración',
        'categoria' => 'administracion'
    ],
    [
        'nombre' => 'Diseño Gráfico',
        'categoria' => 'diseno'
    ],
    [
        'nombre' => 'Contabilidad',
        'categoria' => 'contabilidad'
    ]
];

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Programas académicos | NEXO</title>

    <link rel="stylesheet" href="../css/style.css">
</head>

<body class="nexo-inicio nexo-programas">

    <header class="inicio-header">

        <div class="inicio-logo">
            NEXO <span>EDU</span>
        </div>

        <div class="inicio-usuario">

            <a href="login.php" class="inicio-acceso">
                Iniciar sesión
            </a>

            <a href="login.php" class="inicio-avatar">
                NX
            </a>

        </div>

    </header>

    <main class="inicio-contenido">

        <a href="../index.html" class="programas-volver">
            ← Volver al inicio
        </a>

        <h2 class="programas-titulo">Programas</h2>

        <div class="programas-filtros">

            <button type="button" class="filtro activo"
                    data-filtro="todo">
                Todo
            </button>

            <button type="button" class="filtro"
                    data-filtro="sistemas">
                Sistemas
            </button>

            <button type="button" class="filtro"
                    data-filtro="administracion">
                Administración
            </button>

            <button type="button" class="filtro"
                    data-filtro="diseno">
                Diseño
            </button>

            <button type="button" class="filtro"
                    data-filtro="contabilidad">
                Contabilidad
            </button>

        </div>

        <section class="inicio-grid">

            <?php foreach ($programas as $programa): ?>

                <article class="programa-tarjeta"
                         data-categoria="<?= htmlspecialchars($programa['categoria']) ?>">

                    <div class="programa-foto">
                        Foto
                    </div>

                    <h3>
                        <?= htmlspecialchars($programa['nombre']) ?>
                    </h3>

                    <p class="programa-detalles">
                        Información académica
                    </p>

                    <a href="login.php"
                       class="programa-matricular">
                        Matricularme
                    </a>

                </article>

            <?php endforeach; ?>

        </section>

        <a href="login.php" class="programas-continuar">
            Continuar matrícula →
        </a>

    </main>

    <nav class="inicio-navegacion"
         aria-label="Navegación principal">

        <a href="../index.html">
            <span>⌂</span>
            Inicio
        </a>

        <a href="programas.php"
           class="nav-activo"
           aria-current="page">
            <span>▤</span>
            Programas
        </a>

        <a href="login.php">
            <span>▣</span>
            Matrícula
        </a>

        <a href="login.php">
            <span>●</span>
            Cuenta
        </a>

    </nav>

    <script>

        const filtros = document.querySelectorAll('.filtro');

        const tarjetas = document.querySelectorAll(
            '.programa-tarjeta'
        );

        filtros.forEach(boton => {

            boton.addEventListener('click', () => {

                filtros.forEach(filtro => {
                    filtro.classList.remove('activo');
                });

                boton.classList.add('activo');

                const categoria = boton.dataset.filtro;

                tarjetas.forEach(tarjeta => {

                    const mostrar =
                        categoria === 'todo' ||
                        tarjeta.dataset.categoria === categoria;

                    tarjeta.hidden = !mostrar;

                });

            });

        });

    </script>

</body>
</html>
