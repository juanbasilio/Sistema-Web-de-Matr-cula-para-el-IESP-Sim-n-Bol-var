
<?php

require_once __DIR__ . '/../../backend/autenticacion/verificar-sesion.php';

verificarRol([
    'Administrador',
    'Personal de matricula'
]);

$csrfToken = generarToken();

$panel = $_SESSION['rol'] === 'Administrador'
    ? 'administrador.php'
    : 'personal.php';

?>

<!DOCTYPE html>
<html lang="es">
<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Gestión de cursos | NEXO</title>

    <link rel="stylesheet" href="../css/style.css">

</head>

<body class="nexo-inicio nexo-gestion">

    <header class="inicio-header">

        <div class="inicio-logo">
            NEXO <span>EDU</span>
        </div>

        <span class="inicio-acceso">
            Gestión académica
        </span>

    </header>

    <main class="inicio-contenido">

        <a href="../paneles/<?= $panel ?>"
           class="gestion-volver">
            ← Volver al panel
        </a>

        <h2 class="gestion-titulo">
            Gestión de cursos
        </h2>

        <section class="gestion-seccion">

            <h3 id="tituloFormulario">
                Registrar curso
            </h3>

            <form id="formCurso">

                <input type="hidden"
                       id="csrf_token"
                       name="csrf_token"
                       value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">

                <input type="hidden"
                       id="id_curso"
                       name="id_curso">

                <label for="codigo">
                    Código del curso
                </label>

                <input type="text"
                       id="codigo"
                       name="codigo"
                       maxlength="20"
                       placeholder="Ejemplo: CUR001"
                       required>

                <label for="nombre">
                    Nombre del curso
                </label>

                <input type="text"
                       id="nombre"
                       name="nombre"
                       maxlength="150"
                       placeholder="Ejemplo: Programación Web"
                       required>

                <label for="id_ciclo">
                    Ciclo académico
                </label>

                <select id="id_ciclo"
                        name="id_ciclo"
                        required>

                    <option value="">
                        Selecciona un ciclo
                    </option>

                </select>

                <label for="creditos">
                    Créditos
                </label>

                <input type="number"
                       id="creditos"
                       name="creditos"
                       min="1"
                       max="30"
                       required>

                <div class="gestion-botones">

                    <button type="submit"
                            id="btnGuardar"
                            disabled>
                        Registrar curso
                    </button>

                    <button type="button"
                            id="btnCancelar">
                        Cancelar
                    </button>

                </div>

            </form>

            <p id="mensaje"
               role="status"
               aria-live="polite"></p>

        </section>

        <section class="gestion-seccion">

            <h3>Cursos registrados</h3>

            <input type="search"
                   id="buscarCurso"
                   class="gestion-buscador"
                   placeholder="Buscar por código, nombre o ciclo..."
                   aria-label="Buscar cursos">

            <div id="listaCursos"
                 class="gestion-tabla">

                Cargando cursos...

            </div>

        </section>

    </main>

    <footer class="gestion-footer">

        © 2026 NEXO - Sistema Web de Matrícula

    </footer>

    <script src="../js/cursos.js"></script>

</body>
</html>
