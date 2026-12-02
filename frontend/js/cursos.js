
const API_CURSOS =
    '../../backend/modulos/academico/cursos.php';

const formulario = document.getElementById('formCurso');
const lista = document.getElementById('listaCursos');
const mensaje = document.getElementById('mensaje');
const buscador = document.getElementById('buscarCurso');
const selectorCiclo = document.getElementById('id_ciclo');
const btnGuardar = document.getElementById('btnGuardar');

let cursos = [];
let ocupado = false;
let datosCargados = false;

function mostrarMensaje(texto, correcto = true) {
    mensaje.textContent = texto;
    mensaje.style.color = correcto ? '#15803d' : '#b91c1c';
}

async function solicitarAPI(opciones = {}) {

    const respuesta = await fetch(API_CURSOS, opciones);

    let datos;

    try {
        datos = await respuesta.json();
    } catch {
        throw new Error(
            'Respuesta incorrecta del servidor. Código: ' +
            respuesta.status
        );
    }

    if (!respuesta.ok || !datos.success) {
        throw new Error(
            datos.mensaje || 'Ocurrió un error.'
        );
    }

    return datos;
}

async function cargarCursos() {

    lista.textContent = 'Cargando cursos...';

    try {

        const datos = await solicitarAPI();

        cursos = datos.cursos || [];

        const cicloActual = selectorCiclo.value;

        selectorCiclo.replaceChildren(
            new Option('Selecciona un ciclo', '')
        );

        (datos.ciclos || []).forEach(ciclo => {

            selectorCiclo.add(
                new Option(ciclo.nombre, ciclo.id_ciclo)
            );

        });

        selectorCiclo.value = cicloActual;

        datosCargados = true;
        filtrarCursos();

    } catch (error) {

        datosCargados = false;
        lista.textContent = error.message;

    } finally {

        btnGuardar.disabled = ocupado || !datosCargados;

    }
}

function mostrarCursos(datos) {

    lista.replaceChildren();

    if (datos.length === 0) {

        lista.textContent = buscador.value.trim()
            ? 'No se encontraron cursos.'
            : 'No hay cursos registrados.';

        return;
    }

    const tabla = document.createElement('table');
    const encabezado = tabla.createTHead();
    const filaEncabezado = encabezado.insertRow();

    [
        'Código',
        'Nombre',
        'Ciclo',
        'Créditos',
        'Estado',
        'Acciones'
    ].forEach(texto => {

        const th = document.createElement('th');
        th.textContent = texto;
        th.scope = 'col';

        filaEncabezado.appendChild(th);

    });

    const cuerpo = tabla.createTBody();

    datos.forEach(curso => {

        const fila = cuerpo.insertRow();

        [
            curso.codigo,
            curso.nombre,
            curso.ciclo,
            curso.creditos
        ].forEach(valor => {

            const celda = fila.insertCell();
            celda.textContent = valor ?? '';

        });

        const activo = Number(curso.estado) === 1;

        const celdaEstado = fila.insertCell();

        const estado = document.createElement('span');

        estado.className = activo
            ? 'curso-activo'
            : 'curso-inactivo';

        estado.textContent = activo
            ? 'Activo'
            : 'Inactivo';

        celdaEstado.appendChild(estado);

        const acciones = fila.insertCell();

        const editar = document.createElement('button');

        editar.type = 'button';
        editar.textContent = 'Editar';
        editar.className = 'btn-editar';

        editar.addEventListener('click', () => {
            prepararEdicion(curso);
        });

        const cambiar = document.createElement('button');

        cambiar.type = 'button';

        cambiar.textContent = activo
            ? 'Desactivar'
            : 'Activar';

        cambiar.className = activo
            ? 'btn-desactivar'
            : 'btn-activar';

        cambiar.addEventListener('click', () => {

            cambiarEstado(
                curso.id_curso,
                activo ? 'desactivar' : 'activar'
            );

        });

        acciones.append(editar, cambiar);

    });

    lista.appendChild(tabla);
}

function filtrarCursos() {

    const termino = buscador.value
        .toLowerCase()
        .trim();

    const resultados = cursos.filter(curso =>

        [
            curso.codigo,
            curso.nombre,
            curso.ciclo,
            curso.creditos
        ].some(valor =>

            String(valor ?? '')
                .toLowerCase()
                .includes(termino)

        )

    );

    mostrarCursos(resultados);
}

buscador.addEventListener('input', filtrarCursos);

formulario.addEventListener('submit', async evento => {

    evento.preventDefault();

    if (ocupado || !datosCargados) {
        return;
    }

    const id = document.getElementById('id_curso').value;

    const datos = new FormData(formulario);

    datos.append(
        'accion',
        id ? 'editar' : 'registrar'
    );

    ocupado = true;
    btnGuardar.disabled = true;

    try {

        const resultado = await solicitarAPI({

            method: 'POST',
            body: datos

        });

        limpiarFormulario();
        mostrarMensaje(resultado.mensaje);

        await cargarCursos();

    } catch (error) {

        mostrarMensaje(error.message, false);

    } finally {

        ocupado = false;
        btnGuardar.disabled = !datosCargados;

    }
});

function prepararEdicion(curso) {

    if (ocupado) {
        return;
    }

    document.getElementById('id_curso').value =
        curso.id_curso;

    document.getElementById('codigo').value =
        curso.codigo;

    document.getElementById('nombre').value =
        curso.nombre;

    document.getElementById('id_ciclo').value =
        curso.id_ciclo;

    document.getElementById('creditos').value =
        curso.creditos;

    document.getElementById('tituloFormulario')
        .textContent = 'Editar curso';

    btnGuardar.textContent = 'Guardar cambios';

    mostrarMensaje('Editando curso.');

    window.scrollTo({
        top: 0,
        behavior: 'smooth'
    });
}

function limpiarFormulario() {

    formulario.reset();

    document.getElementById('id_curso').value = '';

    document.getElementById('tituloFormulario')
        .textContent = 'Registrar curso';

    btnGuardar.textContent = 'Registrar curso';
}

document.getElementById('btnCancelar')
    .addEventListener('click', () => {

        if (ocupado) {
            return;
        }

        limpiarFormulario();
        mostrarMensaje('Formulario limpiado.');

    });

async function cambiarEstado(id, accion) {

    if (ocupado) {
        return;
    }

    if (!confirm(`¿Deseas ${accion} este curso?`)) {
        return;
    }

    const datos = new FormData();

    datos.append(
        'csrf_token',
        document.getElementById('csrf_token').value
    );

    datos.append('id_curso', id);
    datos.append('accion', accion);

    ocupado = true;
    btnGuardar.disabled = true;

    try {

        const resultado = await solicitarAPI({

            method: 'POST',
            body: datos

        });

        mostrarMensaje(resultado.mensaje);

        await cargarCursos();

    } catch (error) {

        mostrarMensaje(error.message, false);

    } finally {

        ocupado = false;
        btnGuardar.disabled = !datosCargados;

    }
}

cargarCursos();
