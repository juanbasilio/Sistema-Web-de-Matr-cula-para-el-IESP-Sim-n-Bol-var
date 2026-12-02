
const API_CURSOS =
    '../../backend/modulos/matriculas/cursos-disponibles.php';

const API_REGISTRAR =
    '../../backend/modulos/matriculas/registrar.php';

const formulario = document.getElementById('formSolicitud');
const selectorPeriodo = document.getElementById('id_periodo');
const lista = document.getElementById('listaCursos');
const mensaje = document.getElementById('mensajeSolicitud');
const btnEnviar = document.getElementById('btnEnviar');
const verMatricula = document.getElementById('verMatricula');

let cursos = [];
let seleccionados = new Map();
let ocupado = false;
let enviada = false;

function mostrarMensaje(texto, correcto = true) {

    mensaje.textContent = texto;

    mensaje.style.color = correcto
        ? '#15803d'
        : '#b91c1c';
}

async function solicitarAPI(url, opciones = {}) {

    const respuesta = await fetch(url, opciones);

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

    lista.textContent = 'Cargando cursos disponibles...';

    try {

        const datos = await solicitarAPI(API_CURSOS);

        cursos = datos.cursos || [];

        const periodos = new Map();

        cursos.forEach(curso => {

            periodos.set(
                String(curso.id_periodo),
                curso.periodo
            );

        });

        selectorPeriodo.replaceChildren(
            new Option('Selecciona un periodo', '')
        );

        periodos.forEach((nombre, id) => {

            selectorPeriodo.add(
                new Option(nombre, id)
            );

        });

        if (periodos.size === 1) {

            selectorPeriodo.selectedIndex = 1;

        }

        mostrarCursos();

    } catch (error) {

        lista.textContent = error.message;
        mostrarMensaje(error.message, false);

    }
}

function mostrarCursos() {

    lista.replaceChildren();

    const periodo = selectorPeriodo.value;

    if (cursos.length === 0) {

        lista.textContent =
            'No hay cursos ni horarios disponibles.';

        actualizarResumen();

        return;
    }

    if (!periodo) {

        lista.textContent =
            'Selecciona un periodo académico.';

        actualizarResumen();

        return;
    }

    const disponibles = cursos.filter(curso =>

        String(curso.id_periodo) === periodo

    );

    if (disponibles.length === 0) {

        lista.textContent =
            'No hay cursos disponibles para este periodo.';

        actualizarResumen();

        return;
    }

    disponibles.forEach(curso => {

        const id = String(curso.id_horario);

        const tarjeta = document.createElement('article');

        tarjeta.className = 'solicitud-curso';

        const encabezado = document.createElement('div');

        encabezado.className = 'solicitud-curso-header';

        const titulo = document.createElement('h3');

        titulo.textContent = curso.curso;

        const casilla = document.createElement('input');

        casilla.type = 'checkbox';

        casilla.checked = seleccionados.has(id);

        casilla.disabled = ocupado || enviada;

        casilla.setAttribute(
            'aria-label',
            'Seleccionar ' + curso.curso + ' ' +
            curso.dia + ' ' + curso.hora_inicio
        );

        tarjeta.classList.toggle(
            'seleccionado',
            casilla.checked
        );

        casilla.addEventListener('change', () => {

            if (ocupado || enviada) {
                return;
            }

            if (casilla.checked) {

                const error = validarSeleccion(curso);

                if (error) {

                    casilla.checked = false;

                    mostrarMensaje(error, false);

                    return;
                }

                seleccionados.set(id, curso);

            } else {

                seleccionados.delete(id);

            }

            tarjeta.classList.toggle(
                'seleccionado',
                casilla.checked
            );

            mostrarMensaje('');

            actualizarResumen();

        });

        encabezado.append(titulo, casilla);

        tarjeta.appendChild(encabezado);

        const detalles = [

            'Código: ' + curso.codigo,

            'Ciclo: ' + curso.ciclo,

            'Día: ' + curso.dia,

            'Horario: ' +
            String(curso.hora_inicio).slice(0, 5) +
            ' - ' +
            String(curso.hora_fin).slice(0, 5),

            'Aula: ' + (curso.aula || 'Sin asignar'),

            'Créditos: ' + curso.creditos

        ];

        detalles.forEach(texto => {

            const parrafo = document.createElement('p');

            parrafo.textContent = texto;

            tarjeta.appendChild(parrafo);

        });

        lista.appendChild(tarjeta);

    });

    actualizarResumen();
}

function validarSeleccion(curso) {

    if (seleccionados.size >= 50) {

        return 'No puedes seleccionar más de 50 horarios.';
    }

    for (const anterior of seleccionados.values()) {

        if (
            String(anterior.id_curso) ===
            String(curso.id_curso)
        ) {

            return 'No puedes seleccionar el mismo curso dos veces.';
        }

        if (

            anterior.dia === curso.dia &&

            curso.hora_inicio < anterior.hora_fin &&

            curso.hora_fin > anterior.hora_inicio

        ) {

            return 'Existen cruces entre los horarios seleccionados.';
        }
    }

    return '';
}

function actualizarResumen() {

    let creditos = 0;

    seleccionados.forEach(curso => {

        creditos += Number(curso.creditos);

    });

    document.getElementById('totalCursos')
        .textContent = seleccionados.size;

    document.getElementById('totalCreditos')
        .textContent = creditos;

    btnEnviar.disabled =

        ocupado ||
        enviada ||
        !selectorPeriodo.value ||
        seleccionados.size === 0;
}

function bloquearSeleccion(bloquear) {

    selectorPeriodo.disabled = bloquear;

    lista.querySelectorAll('input[type="checkbox"]')
        .forEach(casilla => {

            casilla.disabled = bloquear;

        });
}

selectorPeriodo.addEventListener('change', () => {

    seleccionados.clear();

    mostrarMensaje('');

    mostrarCursos();

});

formulario.addEventListener('submit', async evento => {

    evento.preventDefault();

    if (

        ocupado ||
        enviada ||
        !selectorPeriodo.value ||
        seleccionados.size === 0

    ) {

        return;
    }

    if (!confirm(
        '¿Deseas enviar tu solicitud de matrícula?'
    )) {

        return;
    }

    const datos = new FormData();

    datos.append(
        'csrf_token',
        document.getElementById('csrf_token').value
    );

    datos.append(
        'id_periodo',
        selectorPeriodo.value
    );

    seleccionados.forEach((curso, id) => {

        datos.append('horarios[]', id);

    });

    ocupado = true;

    bloquearSeleccion(true);

    actualizarResumen();

    btnEnviar.textContent = 'Enviando solicitud...';

    try {

        const resultado = await solicitarAPI(

            API_REGISTRAR,

            {
                method: 'POST',
                body: datos
            }

        );

        enviada = true;

        mostrarMensaje(resultado.mensaje);

        btnEnviar.textContent = 'Solicitud enviada';

        verMatricula.hidden = false;

    } catch (error) {

        mostrarMensaje(error.message, false);

        btnEnviar.textContent =
            'Enviar solicitud de matrícula →';

    } finally {

        ocupado = false;

        bloquearSeleccion(enviada);

        actualizarResumen();

    }
});

cargarCursos();
