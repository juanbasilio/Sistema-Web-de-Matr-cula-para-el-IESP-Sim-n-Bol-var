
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

    <title>Gestión de horarios | NEXO</title>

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
            Gestión de horarios
        </h2>

        <section class="gestion-seccion">

            <h3 id="tituloFormulario">
                Registrar horario
            </h3>

            <form id="formHorario">

                <input type="hidden"
                       id="csrf_token"
                       name="csrf_token"
                       value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">

                <input type="hidden"
                       id="id_horario"
                       name="id_horario">

                <label for="id_curso">Curso</label>

                <select id="id_curso"
                        name="id_curso"
                        required>

                    <option value="">
                        Selecciona un curso
                    </option>

                </select>

                <label for="id_periodo">
                    Periodo académico
                </label>

                <select id="id_periodo"
                        name="id_periodo"
                        required>

                    <option value="">
                        Selecciona un periodo
                    </option>

                </select>

                <label for="dia">Día de la semana</label>

                <select id="dia" name="dia" required>

                    <option value="">Selecciona un día</option>
                    <option value="Lunes">Lunes</option>
                    <option value="Martes">Martes</option>
                    <option value="Miercoles">Miércoles</option>
                    <option value="Jueves">Jueves</option>
                    <option value="Viernes">Viernes</option>
                    <option value="Sabado">Sábado</option>
                    <option value="Domingo">Domingo</option>

                </select>

                <label for="hora_inicio">
                    Hora de inicio
                </label>

                <input type="time"
                       id="hora_inicio"
                       name="hora_inicio"
                       step="60"
                       required>

                <label for="hora_fin">
                    Hora de fin
                </label>

                <input type="time"
                       id="hora_fin"
                       name="hora_fin"
                       step="60"
                       required>

                <label for="aula">Aula</label>

                <input type="text"
                       id="aula"
                       name="aula"
                       maxlength="30"
                       placeholder="Ejemplo: LAB-01"
                       required>

                <div class="gestion-botones">

                    <button type="submit"
                            id="btnGuardar"
                            disabled>
                        Registrar horario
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

            <h3>Horarios registrados</h3>

            <input type="search"
                   id="buscarHorario"
                   class="gestion-buscador"
                   placeholder="Buscar por curso, periodo, día o aula..."
                   aria-label="Buscar horarios">

            <div id="listaHorarios"
                 class="gestion-tabla">

                Cargando horarios...

            </div>

        </section>

    </main>

    <footer class="gestion-footer">

        © 2026 NEXO - Sistema Web de Matrícula

    </footer>

    <script src="../js/horarios.js"></script>

</body>
</html>
