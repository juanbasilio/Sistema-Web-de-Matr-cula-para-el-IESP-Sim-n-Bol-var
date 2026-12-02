
<?php

require_once __DIR__ .
    '/../../backend/autenticacion/verificar-sesion.php';

verificarRol([
    'Administrador',
    'Personal de matricula'
]);

$csrfToken = generarToken();

$panel = $_SESSION['rol'] === 'Administrador'
    ? '../paneles/administrador.php'
    : '../paneles/personal.php';

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Gestión de matrículas | NEXO</title>

    <link rel="stylesheet" href="../css/style.css">

</head>

<body class="nexo-inicio nexo-gestion nexo-matriculas-admin">

    <header class="inicio-header">

        <div class="inicio-logo">
            NEXO <span>EDU</span>
        </div>

        <span class="inicio-acceso">

            <?= htmlspecialchars(
                $_SESSION['rol'],
                ENT_QUOTES,
                'UTF-8'
            ) ?>

        </span>

    </header>

    <main class="inicio-contenido">

        <a href="<?= $panel ?>"
           class="gestion-volver">

            ← Volver al panel

        </a>

        <h1 class="gestion-titulo">
            Gestión de matrículas
        </h1>

        <p>
            Consulta y revisa las solicitudes de matrícula
            de los estudiantes.
        </p>

        <input type="hidden"
               id="csrf_token"
               value="<?= htmlspecialchars(
                   $csrfToken,
                   ENT_QUOTES,
                   'UTF-8'
               ) ?>">

        <div class="mat-admin-indicadores">

            <article>

                <span>Total de solicitudes</span>

                <strong id="totalMatriculas">0</strong>

            </article>

            <article>

                <span>Pendientes</span>

                <strong id="totalPendientes">0</strong>

            </article>

            <article>

                <span>Aprobadas</span>

                <strong id="totalAprobadas">0</strong>

            </article>

            <article>

                <span>Observadas</span>

                <strong id="totalObservadas">0</strong>

            </article>

        </div>

        <section class="gestion-seccion">

            <h2>Solicitudes de matrícula</h2>

            <div class="mat-admin-filtros">

                <input type="search"
                       id="buscador"
                       placeholder="Buscar estudiante o código..."
                       aria-label="Buscar estudiante o código">

                <select id="filtroEstado"
                        aria-label="Filtrar por estado">

                    <option value="">Todos los estados</option>

                    <option value="Pendiente">Pendientes</option>

                    <option value="Aprobada">Aprobadas</option>

                    <option value="Observada">Observadas</option>

                </select>

                <button type="button"
                        id="btnActualizar">

                    Actualizar

                </button>

            </div>

            <p id="mensajeMatriculas"
               role="status"
               aria-live="polite"></p>

            <div class="mat-admin-tabla">

                <table class="gestion-tabla">

                    <thead>

                        <tr>

                            <th>Código</th>
                            <th>Estudiante</th>
                            <th>Periodo</th>
                            <th>Fecha</th>
                            <th>Cursos</th>
                            <th>Estado</th>
                            <th>Acciones</th>

                        </tr>

                    </thead>

                    <tbody id="tablaMatriculas">

                        <tr>

                            <td colspan="7">
                                Cargando solicitudes...
                            </td>

                        </tr>

                    </tbody>

                </table>

            </div>

        </section>

        <dialog id="modalDetalle"
                class="mat-admin-modal">

            <h2>Detalle de matrícula</h2>

            <div id="contenidoDetalle"></div>

            <button type="button"
                    id="cerrarDetalle">

                Cerrar

            </button>

        </dialog>

        <dialog id="modalObservacion"
                class="mat-admin-modal">

            <h2>Observar matrícula</h2>

            <p>
                Indica el motivo por el cual la solicitud
                será observada.
            </p>

            <form id="formObservacion">

                <input type="hidden"
                       id="idMatriculaObservacion">

                <label for="motivoObservacion">

                    Motivo de observación

                </label>

                <textarea id="motivoObservacion"
                          rows="5"
                          maxlength="2000"
                          required
                          placeholder="Escribe el motivo..."></textarea>

                <p id="mensajeObservacion"
                   role="status"
                   aria-live="polite"></p>

                <div class="mat-admin-acciones">

                    <button type="submit"
                            id="btnConfirmarObservacion"
                            class="mat-btn-observar">

                        Confirmar observación

                    </button>

                    <button type="button"
                            id="cancelarObservacion">

                        Cancelar

                    </button>

                </div>

            </form>

        </dialog>

    </main>

    <footer class="gestion-footer">

        NEXO EDU | Sistema Web de Matrícula

    </footer>

    <script src="../js/matriculas.js"></script>

</body>

</html>
