
const API = '../../backend/modulos/matriculas/';

const tabla = document.getElementById('tablaMatriculas');
const buscador = document.getElementById('buscador');
const filtroEstado = document.getElementById('filtroEstado');
const mensaje = document.getElementById('mensajeMatriculas');

const modalDetalle = document.getElementById('modalDetalle');
const modalObservacion = document.getElementById('modalObservacion');

const formObservacion = document.getElementById('formObservacion');
const btnActualizar = document.getElementById('btnActualizar');

let matriculas = [];
let ocupado = false;

async function solicitarAPI(archivo, opciones = {}) {

    const respuesta = await fetch(API + archivo, opciones);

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

function mostrarMensaje(texto, correcto = true) {

    mensaje.textContent = texto;

    mensaje.style.color = correcto
        ? '#15803d'
        : '#b91c1c';
}

async function cargarMatriculas() {

    try {

        const datos = await solicitarAPI('listar.php');

        matriculas = datos.matriculas || [];

        actualizarIndicadores();

        mostrarMatriculas();

        return true;

    } catch (error) {

        mostrarMensaje(error.message, false);

        return false;

    }
}

function actualizarIndicadores() {

    document.getElementById('totalMatriculas')
        .textContent = matriculas.length;

    document.getElementById('totalPendientes')
        .textContent = matriculas.filter(
            m => m.estado === 'Pendiente'
        ).length;

    document.getElementById('totalAprobadas')
        .textContent = matriculas.filter(
            m => m.estado === 'Aprobada'
        ).length;

    document.getElementById('totalObservadas')
        .textContent = matriculas.filter(
            m => m.estado === 'Observada'
        ).length;
}

function crearCelda(fila, texto) {

    const celda = document.createElement('td');

    celda.textContent = texto ?? '';

    fila.appendChild(celda);

    return celda;
}

function crearBoton(texto, clase, accion) {

    const boton = document.createElement('button');

    boton.type = 'button';

    boton.textContent = texto;

    boton.className = clase;

    boton.disabled = ocupado;

    boton.addEventListener('click', accion);

    return boton;
}

function mostrarMatriculas() {

    tabla.replaceChildren();

    const termino = buscador.value.trim().toLowerCase();

    const estado = filtroEstado.value;

    const filtradas = matriculas.filter(matricula => {

        const texto = [

            matricula.codigo,
            matricula.nombres,
            matricula.apellidos,
            matricula.periodo

        ].join(' ').toLowerCase();

        return texto.includes(termino) &&

            (!estado || matricula.estado === estado);

    });

    if (filtradas.length === 0) {

        const fila = document.createElement('tr');

        const celda = crearCelda(
            fila,
            'No se encontraron solicitudes.'
        );

        celda.colSpan = 7;

        tabla.appendChild(fila);

        return;
    }

    filtradas.forEach(matricula => {

        const fila = document.createElement('tr');

        crearCelda(fila, matricula.codigo);

        crearCelda(
            fila,
            matricula.nombres + ' ' + matricula.apellidos
        );

        crearCelda(fila, matricula.periodo);

        crearCelda(fila, matricula.fecha_solicitud);

        crearCelda(fila, matricula.total_cursos);

        const celdaEstado = crearCelda(fila, '');

        const etiqueta = document.createElement('span');

        etiqueta.textContent = matricula.estado;

        etiqueta.className =
            'mat-estado mat-' +
            matricula.estado.toLowerCase();

        celdaEstado.appendChild(etiqueta);

        const acciones = crearCelda(fila, '');

        acciones.className = 'mat-admin-acciones';

        acciones.appendChild(

            crearBoton(
                'Ver detalle',
                'mat-btn-detalle',
                () => verDetalle(matricula.id_matricula)
            )

        );

        if (matricula.estado === 'Pendiente') {

            acciones.appendChild(

                crearBoton(
                    'Aprobar',
                    'mat-btn-aprobar',
                    () => aprobarMatricula(
                        matricula.id_matricula
                    )
                )

            );

            acciones.appendChild(

                crearBoton(
                    'Observar',
                    'mat-btn-observar',
                    () => abrirObservacion(
                        matricula.id_matricula
                    )
                )

            );

        }

        tabla.appendChild(fila);

    });
}

function agregarTexto(contenedor, texto) {

    const parrafo = document.createElement('p');

    parrafo.textContent = texto;

    contenedor.appendChild(parrafo);
}

async function verDetalle(id) {

    if (ocupado) return;

    const contenido = document.getElementById(
        'contenidoDetalle'
    );

    contenido.textContent = 'Cargando detalle...';

    modalDetalle.showModal();

    try {

        const datos = await solicitarAPI(

            'detalle.php?id_matricula=' +
            encodeURIComponent(id)

        );

        const matricula = datos.matricula;

        contenido.replaceChildren();

        agregarTexto(
            contenido,
            'Estudiante: ' +
            matricula.nombres + ' ' +
            matricula.apellidos
        );

        agregarTexto(
            contenido,
            'Código: ' + matricula.codigo
        );

        agregarTexto(
            contenido,
            'Periodo: ' + matricula.periodo
        );

        agregarTexto(
            contenido,
            'Estado: ' + matricula.estado
        );

        if (matricula.motivo_observacion) {

            agregarTexto(
                contenido,
                'Motivo: ' + matricula.motivo_observacion
            );

        }

        const titulo = document.createElement('h3');

        titulo.textContent = 'Cursos matriculados';

        contenido.appendChild(titulo);

        let creditos = 0;

        (datos.cursos || []).forEach(curso => {

            const tarjeta = document.createElement('article');

            tarjeta.className = 'mat-admin-curso';

            const nombre = document.createElement('strong');

            nombre.textContent =
                curso.codigo + ' - ' + curso.curso;

            tarjeta.appendChild(nombre);

            agregarTexto(
                tarjeta,
                'Créditos: ' + curso.creditos
            );

            agregarTexto(
                tarjeta,
                'Día: ' + curso.dia
            );

            agregarTexto(
                tarjeta,
                'Horario: ' +
                String(curso.hora_inicio).slice(0, 5) +
                ' - ' +
                String(curso.hora_fin).slice(0, 5)
            );

            agregarTexto(
                tarjeta,
                'Aula: ' + curso.aula
            );

            creditos += Number(curso.creditos);

            contenido.appendChild(tarjeta);

        });

        agregarTexto(
            contenido,
            'Total de créditos: ' + creditos
        );

    } catch (error) {

        contenido.textContent = error.message;

    }
}

function bloquearAcciones(bloquear) {

    ocupado = bloquear;

    btnActualizar.disabled = bloquear;

    tabla.querySelectorAll('button')
        .forEach(boton => {

            boton.disabled = bloquear;

        });
}

async function aprobarMatricula(id) {

    if (ocupado) return;

    if (!confirm(
        '¿Estás seguro de aprobar esta matrícula?'
    )) return;

    const datos = new FormData();

    datos.append('id_matricula', id);

    datos.append(
        'csrf_token',
        document.getElementById('csrf_token').value
    );

    bloquearAcciones(true);

    try {

        const resultado = await solicitarAPI(

            'aprobar.php',

            {
                method: 'POST',
                body: datos
            }

        );

        const actualizado = await cargarMatriculas();

        if (actualizado) {

            mostrarMensaje(resultado.mensaje);

        } else {

            mostrarMensaje(
                resultado.mensaje +
                ' No se pudo actualizar la lista.',
                false
            );

        }

    } catch (error) {

        mostrarMensaje(error.message, false);

    } finally {

        bloquearAcciones(false);

    }
}

function abrirObservacion(id) {

    if (ocupado) return;

    formObservacion.reset();

    document.getElementById(
        'idMatriculaObservacion'
    ).value = id;

    document.getElementById(
        'mensajeObservacion'
    ).textContent = '';

    modalObservacion.showModal();
}

formObservacion.addEventListener(
    'submit',
    async evento => {

        evento.preventDefault();

        if (ocupado) return;

        const motivo = document.getElementById(
            'motivoObservacion'
        ).value.trim();

        const errorModal = document.getElementById(
            'mensajeObservacion'
        );

        if (!motivo) {

            errorModal.textContent =
                'Debes ingresar el motivo de observación.';

            return;
        }

        if (new TextEncoder().encode(motivo).length > 2000) {

            errorModal.textContent =
                'El motivo supera el tamaño permitido.';

            return;
        }

        const datos = new FormData();

        datos.append(

            'id_matricula',

            document.getElementById(
                'idMatriculaObservacion'
            ).value

        );

        datos.append(
            'motivo_observacion',
            motivo
        );

        datos.append(

            'csrf_token',

            document.getElementById(
                'csrf_token'
            ).value

        );

        const boton = document.getElementById(
            'btnConfirmarObservacion'
        );

        bloquearAcciones(true);

        boton.disabled = true;

        try {

            const resultado = await solicitarAPI(

                'observar.php',

                {
                    method: 'POST',
                    body: datos
                }

            );

            modalObservacion.close();

            const actualizado = await cargarMatriculas();

            if (actualizado) {

                mostrarMensaje(resultado.mensaje);

            } else {

                mostrarMensaje(
                    resultado.mensaje +
                    ' No se pudo actualizar la lista.',
                    false
                );

            }

        } catch (error) {

            errorModal.textContent = error.message;

        } finally {

            bloquearAcciones(false);

            boton.disabled = false;

        }

    }
);

buscador.addEventListener('input', mostrarMatriculas);

filtroEstado.addEventListener('change', mostrarMatriculas);

btnActualizar.addEventListener('click', async () => {

    if (ocupado) return;

    mostrarMensaje('');

    bloquearAcciones(true);

    await cargarMatriculas();

    bloquearAcciones(false);

});

document.getElementById('cerrarDetalle')
    .addEventListener('click', () => {

        modalDetalle.close();

    });

document.getElementById('cancelarObservacion')
    .addEventListener('click', () => {

        if (!ocupado) modalObservacion.close();

    });

modalObservacion.addEventListener('cancel', evento => {

    if (ocupado) evento.preventDefault();

});

cargarMatriculas();
