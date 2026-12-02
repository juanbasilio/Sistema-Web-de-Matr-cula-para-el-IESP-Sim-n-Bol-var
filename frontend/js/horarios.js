
const API_HORARIOS =
    '../../backend/modulos/academico/horarios.php';

const formulario = document.getElementById('formHorario');
const lista = document.getElementById('listaHorarios');
const mensaje = document.getElementById('mensaje');
const buscador = document.getElementById('buscarHorario');

const selectorCurso = document.getElementById('id_curso');
const selectorPeriodo = document.getElementById('id_periodo');

const btnGuardar = document.getElementById('btnGuardar');

let horarios = [];
let ocupado = false;
let datosCargados = false;

function mostrarMensaje(texto, correcto = true) {

    mensaje.textContent = texto;

    mensaje.style.color = correcto
        ? '#15803d'
        : '#b91c1c';
}

function actualizarBoton() {

    btnGuardar.disabled =
        ocupado ||
        !datosCargados ||
        selectorCurso.options.length <= 1 ||
        selectorPeriodo.options.length <= 1;
}

async function solicitarAPI(opciones = {}) {

    const respuesta = await fetch(API_HORARIOS, opciones);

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

async function cargarHorarios() {

    lista.textContent = 'Cargando horarios...';

    try {

        const datos = await solicitarAPI();

        horarios = datos.horarios || [];

        const cursoActual = selectorCurso.value;
        const periodoActual = selectorPeriodo.value;

        selectorCurso.replaceChildren(
            new Option('Selecciona un curso', '')
        );

        (datos.cursos || []).forEach(curso => {

            selectorCurso.add(
                new Option(
                    curso.codigo + ' - ' + curso.nombre,
                    curso.id_curso
                )
            );

        });

        selectorPeriodo.replaceChildren(
            new Option('Selecciona un periodo', '')
        );

        (datos.periodos || []).forEach(periodo => {

            selectorPeriodo.add(
                new Option(
                    periodo.nombre,
                    periodo.id_periodo
                )
            );

        });

        selectorCurso.value = cursoActual;
        selectorPeriodo.value = periodoActual;

        datosCargados = true;

        filtrarHorarios();

        if (selectorCurso.options.length <= 1) {

            mostrarMensaje(
                'Primero debes registrar un curso activo.',
                false
            );

        } else if (selectorPeriodo.options.length <= 1) {

            mostrarMensaje(
                'Primero debes registrar un periodo académico activo.',
                false
            );
        }

    } catch (error) {

        datosCargados = false;
        lista.textContent = error.message;

    } finally {

        actualizarBoton();
    }
}

function mostrarHorarios(datos) {

    lista.replaceChildren();

    if (datos.length === 0) {

        lista.textContent = buscador.value.trim()
            ? 'No se encontraron horarios.'
            : 'No hay horarios registrados.';

        return;
    }

    const tabla = document.createElement('table');

    const encabezado = tabla.createTHead();
    const filaEncabezado = encabezado.insertRow();

    [
        'Código',
        'Curso',
        'Periodo',
        'Día',
        'Hora de inicio',
        'Hora de fin',
        'Aula',
        'Acciones'
    ].forEach(texto => {

        const th = document.createElement('th');

        th.textContent = texto;
        th.scope = 'col';

        filaEncabezado.appendChild(th);

    });

    const cuerpo = tabla.createTBody();

    datos.forEach(horario => {

        const fila = cuerpo.insertRow();

        [
            horario.codigo,
            horario.curso,
            horario.periodo,
            horario.dia,
            String(horario.hora_inicio).slice(0, 5),
            String(horario.hora_fin).slice(0, 5),
            horario.aula
        ].forEach(valor => {

            const celda = fila.insertCell();

            celda.textContent = valor ?? '';

        });

        const acciones = fila.insertCell();

        const editar = document.createElement('button');

        editar.type = 'button';
        editar.textContent = 'Editar';
        editar.className = 'btn-editar';

        editar.addEventListener('click', () => {

            prepararEdicion(horario);

        });

        const eliminar = document.createElement('button');

        eliminar.type = 'button';
        eliminar.textContent = 'Eliminar';
        eliminar.className = 'btn-desactivar';

        eliminar.addEventListener('click', () => {

            eliminarHorario(horario.id_horario);

        });

        acciones.append(editar, eliminar);

    });

    lista.appendChild(tabla);
}

function filtrarHorarios() {

    const termino = buscador.value
        .toLowerCase()
        .trim();

    const resultados = horarios.filter(horario =>

        [
            horario.codigo,
            horario.curso,
            horario.periodo,
            horario.dia,
            horario.hora_inicio,
            horario.hora_fin,
            horario.aula
        ].some(valor =>

            String(valor ?? '')
                .toLowerCase()
                .includes(termino)

        )

    );

    mostrarHorarios(resultados);
}

buscador.addEventListener('input', filtrarHorarios);

formulario.addEventListener('submit', async evento => {

    evento.preventDefault();

    if (ocupado || !datosCargados) {
        return;
    }

    const inicio =
        document.getElementById('hora_inicio').value;

    const fin =
        document.getElementById('hora_fin').value;

    if (fin <= inicio) {

        mostrarMensaje(
            'La hora de fin debe ser posterior a la hora de inicio.',
            false
        );

        return;
    }

    const id =
        document.getElementById('id_horario').value;

    const datos = new FormData(formulario);

    datos.append(
        'accion',
        id ? 'editar' : 'registrar'
    );

    ocupado = true;
    actualizarBoton();

    try {

        const resultado = await solicitarAPI({

            method: 'POST',
            body: datos

        });

        limpiarFormulario();

        mostrarMensaje(resultado.mensaje);

        await cargarHorarios();

    } catch (error) {

        mostrarMensaje(error.message, false);

    } finally {

        ocupado = false;

        actualizarBoton();
    }
});

function prepararEdicion(horario) {

    if (ocupado || !datosCargados) {
        return;
    }

    document.getElementById('id_horario').value =
        horario.id_horario;

    selectorCurso.value = horario.id_curso;
    selectorPeriodo.value = horario.id_periodo;

    document.getElementById('dia').value =
        horario.dia;

    document.getElementById('hora_inicio').value =
        String(horario.hora_inicio).slice(0, 5);

    document.getElementById('hora_fin').value =
        String(horario.hora_fin).slice(0, 5);

    document.getElementById('aula').value =
        horario.aula ?? '';

    document.getElementById('tituloFormulario')
        .textContent = 'Editar horario';

    btnGuardar.textContent = 'Guardar cambios';

    if (!selectorCurso.value || !selectorPeriodo.value) {

        mostrarMensaje(
            'El curso o periodo original no está activo. Selecciona uno disponible.',
            false
        );

    } else {

        mostrarMensaje('Editando horario.');

    }

    window.scrollTo({

        top: 0,
        behavior: 'smooth'

    });
}

function limpiarFormulario() {

    formulario.reset();

    document.getElementById('id_horario').value = '';

    document.getElementById('tituloFormulario')
        .textContent = 'Registrar horario';

    btnGuardar.textContent = 'Registrar horario';
}

document.getElementById('btnCancelar')
    .addEventListener('click', () => {

        if (ocupado) {
            return;
        }

        limpiarFormulario();

        mostrarMensaje('Formulario limpiado.');

    });

async function eliminarHorario(id) {

    if (ocupado || !datosCargados) {
        return;
    }

    if (!confirm('¿Deseas eliminar este horario?')) {
        return;
    }

    const datos = new FormData();

    datos.append(
        'csrf_token',
        document.getElementById('csrf_token').value
    );

    datos.append('accion', 'eliminar');
    datos.append('id_horario', id);

    ocupado = true;
    actualizarBoton();

    try {

        const resultado = await solicitarAPI({

            method: 'POST',
            body: datos

        });

        if (
            document.getElementById('id_horario').value
            === String(id)
        ) {

            limpiarFormulario();

        }

        mostrarMensaje(resultado.mensaje);

        await cargarHorarios();

    } catch (error) {

        mostrarMensaje(error.message, false);

    } finally {

        ocupado = false;
        actualizarBoton();
    }
}

cargarHorarios();
