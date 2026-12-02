
<?php

require_once __DIR__ .
    '/../backend/autenticacion/verificar-sesion.php';

$rol = $_SESSION['rol'] ?? '';
$error = $_SESSION['error_login'] ?? '';
unset($_SESSION['error_login']);

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>NEXO - Pruebas de matricula</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #eef2f7;
            max-width: 1000px;
            margin: 30px auto;
            padding: 20px;
        }

        section {
            background: white;
            padding: 20px;
            margin-bottom: 15px;
            border-radius: 10px;
        }

        h1, h2 {
            color: #174b82;
        }

        input, textarea, button {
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

<h1>NEXO - Modulo de matricula</h1>

<section>
    <h2>Entorno temporal de pruebas</h2>

    <p>
        Rol actual:
        <strong>
            <?= htmlspecialchars($rol ?: 'Sin sesion') ?>
        </strong>
    </p>

    <p style="color:red">
        <?= htmlspecialchars($error) ?>
    </p>

    <?php if (!$rol): ?>

        <input type="email" id="correo"
               placeholder="Correo">

        <input type="password" id="contrasena"
               placeholder="Contrasena">

        <button onclick="login()">
            Iniciar sesion
        </button>

    <?php else: ?>

        <button onclick="logout()">
            Cerrar sesion
        </button>

    <?php endif; ?>

</section>

<?php if ($rol === 'Estudiante'): ?>

<section>

    <h2>Estudiante</h2>

    <button onclick="consultar('cursos-disponibles.php')">
        Ver cursos disponibles
    </button>

    <button onclick="consultar('estado.php')">
        Consultar mi estado
    </button>

    <h3>Registrar matricula</h3>

    <input type="number" id="periodo"
           placeholder="ID del periodo">

    <input type="text" id="horarios"
           placeholder="IDs de horarios: 1,2,3">

    <button onclick="registrar()">
        Registrar solicitud
    </button>

</section>

<?php endif; ?>

<?php if (in_array($rol, [
    'Administrador',
    'Personal de matricula'
], true)): ?>

<section>

    <h2>Gestion de matriculas</h2>

    <button onclick="consultar('listar.php')">
        Listar solicitudes
    </button>

    <input type="number" id="matricula"
           placeholder="ID de matricula">

    <button onclick="aprobar()">
        Aprobar
    </button>

    <br>

    <textarea id="motivo"
              placeholder="Motivo de observacion"></textarea>

    <button onclick="observar()">
        Observar
    </button>

</section>

<?php endif; ?>

<?php if ($rol): ?>

<section>

    <h2>Consultar detalle</h2>

    <input type="number" id="detalle"
           placeholder="ID de matricula">

    <button onclick="verDetalle()">
        Ver detalle
    </button>

</section>

<?php endif; ?>

<section>

    <h2>Resultado de la prueba</h2>

    <pre id="resultado">Esperando una operacion...</pre>

</section>

<script>

const base = '../backend/modulos/matriculas/';
const auth = '../backend/autenticacion/';

const token = <?= json_encode(generarToken()) ?>;

function valor(id) {
    return document.getElementById(id).value;
}

async function consultar(archivo, datos = null) {

    try {

        const opciones = datos
            ? { method: 'POST', body: datos }
            : { method: 'GET' };

        const respuesta = await fetch(
            base + archivo,
            opciones
        );

        const texto = await respuesta.text();

        let contenido = texto;

        try {
            contenido = JSON.stringify(
                JSON.parse(texto), null, 4
            );
        } catch (error) {}

        document.getElementById('resultado').textContent =
            'HTTP ' + respuesta.status +
            '\n\n' + contenido;

    } catch (error) {

        document.getElementById('resultado').textContent =
            error.message;
    }
}

async function login() {

    const datos = new FormData();

    datos.append('correo', valor('correo'));
    datos.append('contrasena', valor('contrasena'));
    datos.append('csrf_token', token);

    await fetch(auth + 'login.php', {
        method: 'POST',
        body: datos,
        redirect: 'manual'
    });

    location.reload();
}

async function logout() {

    const datos = new FormData();

    datos.append('csrf_token', token);

    await fetch(auth + 'logout.php', {
        method: 'POST',
        body: datos,
        redirect: 'manual'
    });

    location.reload();
}

function registrar() {

    const datos = new FormData();

    datos.append('id_periodo', valor('periodo'));
    datos.append('csrf_token', token);

    valor('horarios').split(',').forEach(id => {
        datos.append('horarios[]', id.trim());
    });

    consultar('registrar.php', datos);
}

function aprobar() {

    const datos = new FormData();

    datos.append('id_matricula', valor('matricula'));
    datos.append('csrf_token', token);

    consultar('aprobar.php', datos);
}

function observar() {

    const datos = new FormData();

    datos.append('id_matricula', valor('matricula'));
    datos.append('motivo_observacion', valor('motivo'));
    datos.append('csrf_token', token);

    consultar('observar.php', datos);
}

function verDetalle() {

    consultar(
        'detalle.php?id_matricula=' +
        encodeURIComponent(valor('detalle'))
    );
}

</script>

</body>
</html>
