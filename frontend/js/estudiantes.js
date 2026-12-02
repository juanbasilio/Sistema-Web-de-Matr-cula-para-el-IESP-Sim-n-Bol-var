
const API_ESTUDIANTES = '../../backend/modulos/academico/estudiantes.php';

const formulario = document.getElementById('formEstudiante');
const lista = document.getElementById('listaEstudiantes');
const mensaje = document.getElementById('mensaje');
const buscador = document.getElementById('buscarEstudiante');

let estudiantes = [];

function mostrarMensaje(texto, correcto = true) {
    mensaje.textContent = texto;
    mensaje.style.color = correcto ? 'green' : 'red';
}

async function cargarEstudiantes() {
    lista.textContent = 'Cargando estudiantes...';

    try {
        const respuesta = await fetch(API_ESTUDIANTES);
        const datos = await respuesta.json();

        if (!respuesta.ok || !datos.success) {
            throw new Error(datos.mensaje || 'No se pudieron cargar los estudiantes.');
        }

        estudiantes = datos.estudiantes || [];
        mostrarEstudiantes(estudiantes);

    } catch (error) {
        lista.textContent = error.message;
    }
}

function mostrarEstudiantes(datos) {
    lista.replaceChildren();

    if (datos.length === 0) {
        lista.textContent = 'No hay estudiantes registrados.';
        return;
    }

    const tabla = document.createElement('table');
    const encabezado = document.createElement('tr');

    ['Código', 'DNI', 'Nombres', 'Apellidos', 'Correo', 'Estado', 'Acciones']
        .forEach(texto => {
            const th = document.createElement('th');
            th.textContent = texto;
            encabezado.appendChild(th);
        });

    tabla.appendChild(encabezado);

    datos.forEach(estudiante => {
        const fila = document.createElement('tr');

        const valores = [
            estudiante.codigo,
            estudiante.dni,
            estudiante.nombres,
            estudiante.apellidos,
            estudiante.correo,
            Number(estudiante.estado) === 1 ? 'Activo' : 'Inactivo'
        ];

        valores.forEach(valor => {
            const celda = document.createElement('td');
            celda.textContent = valor ?? '';
            fila.appendChild(celda);
        });

        const acciones = document.createElement('td');

        const editar = document.createElement('button');
        editar.textContent = 'Editar';
        editar.type = 'button';
        editar.addEventListener('click', () => prepararEdicion(estudiante));

        const estado = document.createElement('button');
        estado.type = 'button';

        const activo = Number(estudiante.estado) === 1;
        estado.textContent = activo ? 'Desactivar' : 'Activar';

        estado.addEventListener('click', () => cambiarEstado(
            estudiante.id_estudiante,
            activo ? 'desactivar' : 'activar'
        ));

        acciones.append(editar, estado);
        fila.appendChild(acciones);
        tabla.appendChild(fila);
    });

    lista.appendChild(tabla);
}

formulario.addEventListener('submit', async (evento) => {
    evento.preventDefault();

    const id = document.getElementById('id_estudiante').value;
    const datos = new FormData();

    datos.append('csrf_token', document.getElementById('csrf_token').value);
    datos.append('accion', id ? 'editar' : 'registrar');

    [
        'nombres',
        'apellidos',
        'correo',
        'codigo',
        'dni',
        'telefono',
        'direccion',
        'contrasena'
    ].forEach(campo => {
        datos.append(campo, document.getElementById(campo).value);
    });

    if (id) {
        datos.append('id_estudiante', id);
    }

    try {
        const respuesta = await fetch(API_ESTUDIANTES, {
            method: 'POST',
            body: datos
        });

        const resultado = await respuesta.json();

        if (!respuesta.ok || !resultado.success) {
            throw new Error(resultado.mensaje || 'No se pudo guardar el estudiante.');
        }

        mostrarMensaje(resultado.mensaje);
        formulario.reset();
        document.getElementById('id_estudiante').value = '';
        document.getElementById('contrasena').required = true;

        cargarEstudiantes();

    } catch (error) {
        mostrarMensaje(error.message, false);
    }
});

function prepararEdicion(estudiante) {
    document.getElementById('id_estudiante').value = estudiante.id_estudiante;

    [
        'nombres',
        'apellidos',
        'correo',
        'codigo',
        'dni',
        'telefono',
        'direccion'
    ].forEach(campo => {
        document.getElementById(campo).value = estudiante[campo] ?? '';
    });

    document.getElementById('contrasena').value = '';
    document.getElementById('contrasena').required = false;

    mostrarMensaje('Editando estudiante. Deja la contraseña vacía si no deseas cambiarla.');
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

async function cambiarEstado(id, accion) {
    if (!confirm(`¿Deseas ${accion} este estudiante?`)) {
        return;
    }

    const datos = new FormData();
    datos.append('csrf_token', document.getElementById('csrf_token').value);
    datos.append('accion', accion);
    datos.append('id_estudiante', id);

    try {
        const respuesta = await fetch(API_ESTUDIANTES, {
            method: 'POST',
            body: datos
        });

        const resultado = await respuesta.json();

        if (!respuesta.ok || !resultado.success) {
            throw new Error(resultado.mensaje || 'No se pudo cambiar el estado.');
        }

        mostrarMensaje(resultado.mensaje);
        cargarEstudiantes();

    } catch (error) {
        mostrarMensaje(error.message, false);
    }
}

buscador.addEventListener('input', () => {
    const termino = buscador.value.toLowerCase().trim();

    const filtrados = estudiantes.filter(estudiante =>
        [
            estudiante.codigo,
            estudiante.dni,
            estudiante.nombres,
            estudiante.apellidos,
            estudiante.correo
        ].some(valor => String(valor ?? '').toLowerCase().includes(termino))
    );

    mostrarEstudiantes(filtrados);
});

document.getElementById('cancelarEdicion').addEventListener('click', () => {
    formulario.reset();
    document.getElementById('id_estudiante').value = '';
    document.getElementById('contrasena').required = true;
    mostrarMensaje('Formulario limpiado.');
});

document.getElementById('contrasena').required = true;

cargarEstudiantes();
