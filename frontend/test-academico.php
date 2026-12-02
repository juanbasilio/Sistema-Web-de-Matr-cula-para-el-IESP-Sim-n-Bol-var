
<?php

require_once __DIR__ .
    '/../backend/autenticacion/verificar-sesion.php';

verificarRol([
    'Administrador',
    'Personal de matricula'
]);

$modulos = [
    'estudiantes' => [
        'id_estudiante', 'nombres', 'apellidos',
        'correo', 'codigo', 'dni', 'telefono',
        'direccion', 'contrasena'
    ],
    'cursos' => [
        'id_curso', 'codigo', 'nombre',
        'id_ciclo', 'creditos'
    ],
    'periodos' => [
        'id_periodo', 'nombre',
        'fecha_inicio', 'fecha_fin'
    ],
    'horarios' => [
        'id_horario', 'id_curso', 'id_periodo',
        'dia', 'hora_inicio', 'hora_fin', 'aula'
    ]
];

?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>NEXO - Pruebas academicas</title>

<style>
body {
    font-family: Arial, sans-serif;
    background: #eef2f7;
    max-width: 1100px;
    margin: 30px auto;
    padding: 20px;
}
section {
    background: white;
    padding: 25px;
    border-radius: 10px;
    margin-bottom: 20px;
}
h1, h2 {
    color: #174b82;
}
input, select, button {
    padding: 10px;
    margin: 5px;
}
button {
    background: #174b82;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}
pre {
    background: #102743;
    color: #b7f7c4;
    padding: 20px;
    white-space: pre-wrap;
    overflow-wrap: anywhere;
    border-radius: 8px;
}
</style>
</head>

<body>

<h1>NEXO - Pruebas academicas</h1>

<p>
    Rol actual:
    <?= htmlspecialchars($_SESSION['rol']) ?>
</p>

<section>
    <h2>Consultar registros</h2>

    <?php foreach ($modulos as $modulo => $campos): ?>

        <button onclick="consultar('<?= $modulo ?>')">
            <?= ucfirst($modulo) ?>
        </button>

    <?php endforeach; ?>
</section>

<?php foreach ($modulos as $modulo => $campos): ?>

<section>

    <h2>Gestion de <?= $modulo ?></h2>

    <form onsubmit="enviar(event, '<?= $modulo ?>')">

        <select name="accion">
            <option value="registrar">Registrar</option>
            <option value="editar">Editar</option>

            <?php if ($modulo === 'horarios'): ?>

                <option value="eliminar">Eliminar</option>

            <?php else: ?>

                <option value="activar">Activar</option>
                <option value="desactivar">Desactivar</option>

            <?php endif; ?>
        </select>

        <?php foreach ($campos as $campo): ?>

            <?php

            $tipo = 'text';

            if (strpos($campo, 'id_') === 0 ||
                $campo === 'creditos') {
                $tipo = 'number';
            }

            if (strpos($campo, 'fecha_') === 0) {
                $tipo = 'date';
            }

            if (strpos($campo, 'hora_') === 0) {
                $tipo = 'time';
            }

            if ($campo === 'contrasena') {
                $tipo = 'password';
            }

            if ($campo === 'correo') {
                $tipo = 'email';
            }

            ?>

            <label>
                <?= htmlspecialchars($campo) ?>

                <?php if ($campo === 'dia'): ?>

                    <select name="dia">
                        <option>Lunes</option>
                        <option>Martes</option>
                        <option>Miercoles</option>
                        <option>Jueves</option>
                        <option>Viernes</option>
                        <option>Sabado</option>
                        <option>Domingo</option>
                    </select>

                <?php else: ?>

                    <input
                        type="<?= $tipo ?>"
                        name="<?= $campo ?>"
                        placeholder="<?= $campo ?>"
                    >

                <?php endif; ?>
            </label>

        <?php endforeach; ?>

        <button type="submit">Ejecutar</button>

    </form>

</section>

<?php endforeach; ?>

<section>

    <h2>Matricula por personal autorizado</h2>

    <form onsubmit="registrarMatricula(event)">

        <input name="id_estudiante" type="number"
               placeholder="ID estudiante">

        <input name="id_periodo" type="number"
               placeholder="ID periodo">

        <input name="horarios"
               placeholder="IDs horarios: 1,2,3">

        <button>Registrar matricula</button>

    </form>

</section>

<section>

    <h2>Resultado de la prueba</h2>

    <pre id="resultado">Esperando operacion...</pre>

</section>

<script>

const base = '../backend/modulos/academico/';

const token = <?= json_encode(generarToken()) ?>;

async function ejecutar(url, datos = null) {

    const resultado = document.getElementById('resultado');

    try {

        const respuesta = await fetch(
            url,
            datos
                ? { method: 'POST', body: datos }
                : { method: 'GET' }
        );

        const texto = await respuesta.text();

        let contenido = texto;

        try {
            contenido = JSON.stringify(
                JSON.parse(texto), null, 4
            );
        } catch (error) {}

        resultado.textContent =
            'HTTP ' + respuesta.status +
            '\n\n' + contenido;

    } catch (error) {

        resultado.textContent = error.message;

    }

    resultado.scrollIntoView({
        behavior: 'smooth'
    });
}

function consultar(modulo) {

    ejecutar(base + modulo + '.php');

}

function enviar(evento, modulo) {

    evento.preventDefault();

    const datos = new FormData(evento.target);

    datos.append('csrf_token', token);

    ejecutar(base + modulo + '.php', datos);

}

function registrarMatricula(evento) {

    evento.preventDefault();

    const datos = new FormData(evento.target);

    const horarios = datos.get('horarios');

    datos.delete('horarios');

    horarios.split(',').forEach(id => {
        datos.append('horarios[]', id.trim());
    });

    datos.append('csrf_token', token);

    ejecutar(
        '../backend/modulos/matriculas/registrar.php',
        datos
    );

}

</script>

</body>
</html>
