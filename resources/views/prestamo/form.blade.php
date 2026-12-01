{{-- INICIO FORM --}}
<div class="row padding-1 p-1">

    {{-- PARTE 1 — DATOS DEL PRÉSTAMO --}}

    <div class="col-md-12">
        <div class="card mb-4" id = "card_parte1_prestamo">
            <div class="card-header encabezado-verde">
                <h5 class="mb-0">
                    <i class="bi bi-clipboard-check"></i>
                    PARTE 1 — DATOS DEL PRÉSTAMO
                </h5>
            </div>

            <div class="card-body">
                <div class="row">

                    {{-- SOLICITANTE O DOCENTE --}}
                    <div class="col-md-6 mb-3">
                        <label for="docente_id" class="form-label">
                            SOLICITANTE
                            <span class="text-danger">*</span>
                        </label>

                        <div class="position-relative">

                            {{-- ID REAL DEL DOCENTE --}}
                            <input type="hidden" name="docente_id" id="docente_id"
                                value="{{ old('docente_id', $prestamo->docente_id) }}">

                            {{-- BUSCADOR --}}
                            <input type="text" id="buscar_docente"
                                class="form-control campo-mayusculas @error('docente_id') is-invalid @enderror"
                                placeholder="Escribir nombre o apellido..."
                                autocomplete="off"
                                value="{{ old(
    'buscar_docente',
    $prestamo->exists && $prestamo->docente
    ? $prestamo->docente->apellidos . ' ' . $prestamo->docente->nombres
    : ''
) }}" required>

                            {{-- RESULTADOS --}}
                            <div id="resultados_docentes" class="list-group position-absolute w-100 shadow-sm"

                            style=" z-index: 2000;
                                    display: none;
                                    max-height: 360px;
                                    overflow-y: auto;
                                    background: white;">

                            </div>

                        </div>

                        @error('docente_id')
                            <div class="invalid-feedback d-block">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    {{-- CARGO DEL SOLICITANTE --}}

                    <div class="col-md-6 mb-3">

                        <label for="cargo" class="form-label">
                            CARGO
                        </label>

                        <input type="text" name="cargo" id="cargo" class="form-control"
                            value="{{ old('cargo', $prestamo->cargo ?? '') }}" readonly>

                        @error('cargo')
                            <div class="invalid-feedback d-block">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    {{-- FORMULARIO NUEVO DOCENTE --}}

                    <div class="modal fade" id="modalNuevoDocente" tabindex="-1"
                        aria-labelledby="modalNuevoDocenteLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">

                                <div class="modal-header">
                                    <h5 class="modal-title" id="modalNuevoDocenteLabel">
                                        <i class="bi bi-person-plus"></i>
                                        REGISTRAR NUEVO SOLICITANTE
                                    </h5>

                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Cerrar"></button>
                                </div>

                                <div class="modal-body">

                                    {{-- NOMBRES --}}
                                    <div class="mb-3">

                                        <label for="nuevo_docente_nombres" class="form-label">
                                            NOMBRES
                                            <span class="text-danger">*</span>
                                        </label>

                                        <input type="text" id="nuevo_docente_nombres"
                                            class="form-control campo-mayusculas" maxlength="100">

                                    </div>

                                    {{-- APELLIDOS --}}
                                    <div class="mb-3">

                                        <label for="nuevo_docente_apellidos" class="form-label">
                                            APELLIDOS
                                            <span class="text-danger">*</span>
                                        </label>

                                        <input type="text" id="nuevo_docente_apellidos"
                                            class="form-control campo-mayusculas" maxlength="100">

                                    </div>

                                    {{-- CARGO --}}
                                    <div class="mb-3">

                                        <label for="nuevo_docente_cargo" class="form-label">
                                            CARGO
                                            <span class="text-danger">*</span>
                                        </label>

                                        <input type="text" id="nuevo_docente_cargo"
                                            class="form-control campo-mayusculas" maxlength="100">

                                    </div>

                                    {{-- MENSAJE DE ERROR --}}
                                    <div id="error_nuevo_docente" class="alert alert-danger d-none"></div>

                                </div>

                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                        CANCELAR
                                    </button>

                                    <button type="button" class="btn btn-success" id="btn_guardar_nuevo_docente">
                                        <i class="bi bi-save"></i>
                                        REGISTRAR SOLICITANTE
                                    </button>
                                </div>

                            </div>
                        </div>
                    </div>


                    {{-- FECHA INICIO --}}
                    <div class="col-md-6 mb-3">

                        <label for="fecha" class="form-label">
                            FECHA INICIO
                            <span class="text-danger">*</span>
                        </label>

                        <div class="input-group">
                            <input type="date" name="fecha" id="fecha"
                                class="form-control @error('fecha') is-invalid @enderror"
                                value="{{ old('fecha', $prestamo->fecha
                                    ? $prestamo->fecha->format('Y-m-d')
                                    : now()->format('Y-m-d')) }}"
                                required>

                            <button type="button" class="btn btn-outline-success" id="btn_hoy">
                                <i class="bi bi-calendar-check"></i>
                                HOY
                            </button>
                        </div>

                        @error('fecha')
                            <div class="invalid-feedback d-block">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    {{-- HORA INICIO --}}
                    <div class="col-md-6 mb-3">

                        <label for="hora_inicio_texto" class="form-label">
                            HORA INICIO
                            <span class="text-danger">*</span>
                        </label>

                        <input type="text" id="hora_inicio_texto"
                            class="form-control @error('hora_inicio') is-invalid @enderror"
                            value="{{ old('hora_inicio', $prestamo->hora_inicio
                                ? date('h:i A', strtotime($prestamo->hora_inicio))
                                : (!$prestamo->exists ? now()->format('h:i A') : '')) }}"
                            placeholder="00:00 AM" maxlength="8"
                            autocomplete="off" inputmode="numeric" required>

                        <input type="hidden" name="hora_inicio" id="hora_inicio"
                            value="{{ old('hora_inicio', $prestamo->hora_inicio
                                ? substr($prestamo->hora_inicio, 0, 5)
                                : (!$prestamo->exists ? now()->format('H:i') : '')) }}">

                        <small class="text-muted">
                            HORARIO: 06:00 AM - 04:00 PM
                        </small>

                        @error('hora_inicio')
                            <div class="invalid-feedback d-block">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    {{-- FECHA FINAL --}}
                    <div class="col-md-6 mb-3">

                        <label for="fecha_fin" class="form-label">
                            FECHA FINAL
                            <span class="text-danger">*</span>
                        </label>

                        <input type="date" name="fecha_fin" id="fecha_fin"
                            class="form-control @error('fecha_fin') is-invalid @enderror"
                            value="{{ old('fecha_fin', $prestamo->fecha_fin
                                ? $prestamo->fecha_fin->format('Y-m-d')
                                : ($prestamo->fecha
                                    ? $prestamo->fecha->format('Y-m-d')
                                    : now()->format('Y-m-d'))) }}"
                            required>

                        @error('fecha_fin')
                            <div class="invalid-feedback d-block">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    {{-- HORA FINAL --}}
                    <div class="col-md-6 mb-3">

                        <label for="hora_fin_texto" class="form-label">
                            HORA FINAL
                        </label>

                        <input type="text" id="hora_fin_texto"
                            class="form-control @error('hora_fin') is-invalid @enderror"
                            value="{{ old('hora_fin', $prestamo->hora_fin
                                ? date('h:i A', strtotime($prestamo->hora_fin))
                                : '') }}"
                            placeholder="00:00 AM" maxlength="8"
                            autocomplete="off" inputmode="numeric">

                        <input type="hidden" name="hora_fin" id="hora_fin"
                            value="{{ old('hora_fin', $prestamo->hora_fin
                                ? substr($prestamo->hora_fin, 0, 5)
                                : '') }}">

                        <small class="text-muted">
                            DEJAR VACÍO SI EL PRÉSTAMO CONTINÚA ACTIVO.
                        </small>

                        @error('hora_fin')
                            <div class="invalid-feedback d-block">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    {{-- OBSERVACIÓN GENERAL DEL PRÉSTAMO (prestamos.observacion) --}}
                    <div class="col-md-12 mb-3">

                        <label for="observacion_prestamo" class="form-label">
                            OBSERVACIÓN GENERAL DEL PRÉSTAMO
                        </label>

                        <textarea name="observacion" id="observacion_prestamo"
                            class="form-control text-uppercase"
                            rows="3"
                            placeholder="Observación general del préstamo (opcional)...">{{ old('observacion', $prestamo->observacion ?? '') }}</textarea>

                        @error('observacion')
                            <div class="invalid-feedback d-block">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                </div>

            </div>

        </div>

    </div>

    {{-- PARTE 2 — SELECCIÓN DE EQUIPOS --}}

    <div class="col-md-12">

        <div class="card mb-4" id="card_parte2_prestamo">
            <div class="card-header encabezado-verde">
                <h5 class="mb-0">
                    <i class="bi bi-pc-display"></i>
                    PARTE 2 — SELECCIÓN DE EQUIPOS
                </h5>
            </div>

            <div class="card-body">

                <div id="panel_busqueda_equipos">

                    <div class="row">

                        <div class="col-md-4 mb-3">
                            <label for="tipo_equipo_id" class="form-label">
                                TIPO DE EQUIPO
                            </label>
                            <select id="tipo_equipo_id" class="form-select" disabled>
                                <option value="">TODOS</option>
                                @foreach ($tiposEquipo as $tipo)
                                    <option value="{{ $tipo->id }}">
                                        {{ $tipo->nombre }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-8 mb-3">
                            <label for="buscar_equipo" class="form-label">
                                BUSCAR EQUIPO
                            </label>
                            <input type="text" id="buscar_equipo" class="form-control campo-mayusculas"
                                placeholder="Complete la Parte 1 para buscar equipos..." autocomplete="off" disabled>
                        </div>

                    </div>

                    <div id="resultados_equipos" class="mt-2" style="max-height:220px; overflow-y:auto;">
                        <div class="text-muted text-center py-3">
                            Complete primero SOLICITANTE, CARGO, FECHA y HORA INICIO.
                        </div>
                    </div>

                    <div id="error_equipos_parte2"
                        class="error-toast-campo alert alert-danger py-1 px-2 small mt-2 mb-0" style="display: none;">
                    </div>

                </div>

                <div class="text-center mt-3" id="wrap_btn_agregar_equipo" style="display: none;">
                    <button type="button" class="btn btn-success" id="btn_agregar_equipo">
                        <i class="bi bi-plus-circle"></i>
                        AGREGAR EQUIPO
                    </button>
                </div>

            </div>

        </div>

    </div>

    {{-- PARTE 3 — EQUIPOS SELECCIONADOS --}}

    <div class="col-md-12">

        <div class="card mb-4" id="card_parte3_prestamo">

            <div class="card-header encabezado-verde">
                <h5 class="mb-0">
                    <i class="bi bi-list-check"></i>
                    PARTE 3 — EQUIPOS SELECCIONADOS
                </h5>
            </div>

            <div class="card-body">

                <div id="equipos_seleccionados">
                    <div id="mensaje_sin_equipos" class="text-center text-muted py-3">
                        No hay equipos seleccionados.
                    </div>
                </div>

            </div>

        </div>

    </div>

    {{-- BOTONES --}}

    <div class="col-md-12 mt-2">

        <div class="d-flex justify-content-end gap-2">

            <a href="{{ route('prestamos.index') }}" class="btn btn-secondary">
                <i class="bi bi-x-circle"></i>
                CANCELAR
            </a>

            <button type="submit" class="btn btn-success">
                <i class="bi bi-save"></i>
                {{ $prestamo->exists ? 'ACTUALIZAR PRÉSTAMO' : 'GUARDAR PRÉSTAMO' }}
            </button>

        </div>

    </div>

</div>
{{-- FIN FORM --}}

<div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 1090;">
    <div id="toast_prestamo" class="toast align-items-center border-0" role="alert" aria-live="assertive"
        aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body" id="toast_prestamo_texto"></div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
</div>

{{-- DATOS EXISTENTES PARA EDICIÓN --}}
<script src="{{ asset('js/form-validaciones.js') }}"></script>
<script>


const prestamosExistentes = {!! json_encode(
    $prestamo->exists
    ? $prestamo->prestamoEquipos->map(function ($prestamoEquipo) {
        $equipo = $prestamoEquipo->equipo;

        return [
            'equipo_id' => $prestamoEquipo->equipo_id,
            'estado' => $prestamoEquipo->estado,
            'observacion' => $prestamoEquipo->observacion,

            'equipo' => [
                'id' => $equipo->id,
                'tipo_equipo_id' => $equipo->tipo_equipo_id,
                'marca' => $equipo->marca,
                'modelo' => $equipo->modelo,
                'num_serie' => $equipo->num_serie,

                'tipo_equipo' => [
                    'nombre' => $equipo->tipoEquipo->nombre ?? 'SIN TIPO'
                ],

                // Accesorios originales relacionados actualmente con el equipo.
                'accesorios_originales' => $equipo->accesoriosEquipos
                    ->map(function ($accesorio) {
                        return [
                            'id' => $accesorio->id,
                            'tipo' => $accesorio->tipo,
                            'marca' => $accesorio->marca,
                            'num_serie' => $accesorio->num_serie,
                            'estado' => $accesorio->estado,
                            // Un accesorio que se agrega al préstamo inicia sin observación.
                            'observacion' => '',
                            // Observación permanente (solo referencia, no se guarda en el préstamo).
                            'observacion_inventario' => $accesorio->observaciones ?? '',
                        ];
                    })
                    ->values()
                    ->toArray(),

                // Accesorios históricos guardados en este préstamo.
                'accesorios_historicos' => $prestamoEquipo->prestamoAccesorios
                    ->map(function ($detalleAccesorio) {
                        $accesorio = $detalleAccesorio->accesorioEquipo;

                        if (!$accesorio) {
                            return null;
                        }

                        return [
                            'id' => $detalleAccesorio->accesorio_equipo_id,
                            'tipo' => $accesorio->tipo,
                            'marca' => $accesorio->marca,
                            'num_serie' => $accesorio->num_serie,
                            'estado' => $detalleAccesorio->estado,
                            // Observación del accesorio durante ESTE préstamo.
                            'observacion' => $detalleAccesorio->observacion ?? '',
                            // Observación permanente (solo referencia).
                            'observacion_inventario' => $accesorio->observaciones ?? '',
                        ];
                    })
                    ->filter()
                    ->values()
                    ->toArray(),

                // Compatibilidad temporal con la carga actual de edición.
                'accesorios_equipos' => $prestamoEquipo->prestamoAccesorios
                    ->map(function ($detalleAccesorio) {
                        $accesorio = $detalleAccesorio->accesorioEquipo;

                        if (!$accesorio) {
                            return null;
                        }

                        return [
                            'id' => $detalleAccesorio->accesorio_equipo_id,
                            'tipo' => $accesorio->tipo,
                            'marca' => $accesorio->marca,
                            'num_serie' => $accesorio->num_serie,
                            'estado' => $detalleAccesorio->estado,
                            // Observación del accesorio durante ESTE préstamo.
                            'observacion' => $detalleAccesorio->observacion ?? '',
                            // Observación permanente (solo referencia).
                            'observacion_inventario' => $accesorio->observaciones ?? '',
                        ];
                    })
                    ->filter()
                    ->values()
                    ->toArray()
            ]
        ];
    })->values()->toArray()
    : []
) !!};

</script>

@php
$docentesParaJs = $docentes->map(function ($docente) {
    return [
        'id' => $docente->id,
        'nombres' => $docente->nombres,
        'apellidos' => $docente->apellidos,
        'cargo' => $docente->cargo,
    ];
})->values();
@endphp

{{-- JAVASCRIPT --}}
<script>

document.addEventListener('DOMContentLoaded', function () {

    const buscarEquipo =
        document.getElementById('buscar_equipo');

    const tipoEquipo =
        document.getElementById('tipo_equipo_id');

    const resultados =
        document.getElementById('resultados_equipos');

    /*
     * =========================================================
     * BUSCADOR DE DOCENTES
     * =========================================================
     */

    const buscarDocente =
        document.getElementById('buscar_docente');

    const docenteId =
        document.getElementById('docente_id');

    const resultadosDocentes =
        document.getElementById('resultados_docentes');

    // Conjunto de equipos seleccionados en el préstamo.
    const equiposSeleccionados = new Set();

    // Lista de docentes existente en Laravel
    const docentes = @json($docentesParaJs);

    const esEdicion = @json((bool) $prestamo->exists);

    FormValidacion.init({
    toastId: 'toast_prestamo',
    textoId: 'toast_prestamo_texto',
    toastEnCampo: true,
    focusDelay: 350
});
FormValidacion.bindMayusculas(document);

const aMayusculas = FormValidacion.aMayusculas;

function solicitanteListo() {
    return !!(docenteId && String(docenteId.value).trim() !== '');
}

const idsParte1 = [
    'cargo',
    'fecha',
    'btn_hoy',
    'hora_inicio_texto',
    'fecha_fin',
    'hora_fin_texto'
];

function actualizarBloqueoParte1() {
    const listo = solicitanteListo();
    idsParte1.forEach(function (id) {
        const el = document.getElementById(id);
        if (!el) return;
        if (el.id === 'cargo') {
            el.readOnly = true;
        } else if (el.type === 'button' || el.type === 'date') {
            el.disabled = !listo;
        } else {
            el.readOnly = !listo;
        }
        el.classList.toggle('bg-light', !listo);
    });
}

if (!esEdicion && buscarDocente) {
    setTimeout(function () { buscarDocente.focus(); }, 150);
}
actualizarBloqueoParte1();

    function normalizarEstado(estado) {
        const valor = String(estado || '').toUpperCase().trim();
        if (valor.includes('MALO')) return 'MALOGRADO';
        if (valor.includes('REG')) return 'REGULAR';
        if (valor.includes('BUENO')) return 'BUENO';
        return 'REGULAR';
    }

    function mostrarToast(mensaje, tipo) {
        const toastEl = document.getElementById('toast_prestamo');
        const textoEl = document.getElementById('toast_prestamo_texto');
        if (!toastEl || !textoEl) {
            return;
        }

        textoEl.textContent = mensaje;
        toastEl.classList.remove('text-bg-success', 'text-bg-danger', 'text-bg-primary');
        toastEl.classList.add(tipo === 'danger' ? 'text-bg-danger' : 'text-bg-success');

        const toast = bootstrap.Toast.getOrCreateInstance(toastEl, { delay: 3000 });
        toast.show();
    }

    function limpiarErroresCampos() {
        document.querySelectorAll('.error-toast-campo').forEach(function (el) {
            el.remove();
        });
        document.querySelectorAll('.is-invalid').forEach(function (el) {
            el.classList.remove('is-invalid');
        });
    }

    //Funcion mostrarErrorCampo
    function mostrarErrorCampo(campo, mensaje) {
        if (!campo) {
            mostrarToast(mensaje, 'danger');
            return;
        }

        campo.classList.add('is-invalid');

        const contenedor = campo.closest('.mb-3') || campo.parentElement;
        if (contenedor) {
            let aviso = contenedor.querySelector('.error-toast-campo');
            if (!aviso) {
                aviso = document.createElement('div');
                aviso.className = 'error-toast-campo alert alert-danger py-1 px-2 small mt-1 mb-0';
                campo.insertAdjacentElement('afterend', aviso);
            }
            aviso.textContent = mensaje;
        }

        mostrarToast(mensaje, 'danger');
        campo.scrollIntoView({ behavior: 'smooth', block: 'center' });
        setTimeout(function () {
            campo.focus();
        }, 350);
    }

    //Funcion errorHora
    function errorHora(campo, mensaje) {
        if (!campo) return;
        campo.classList.add('is-invalid');
        const caja = campo.closest('.mb-3') || campo.parentElement;
        let aviso = caja.querySelector('.error-hora');
        if (!aviso) {
            aviso = document.createElement('div');
            aviso.className = 'error-hora error-toast-campo alert alert-danger py-1 px-2 small mt-1 mb-0';
            campo.insertAdjacentElement('afterend', aviso);
        }
        aviso.textContent = mensaje;
    }

    //Funcion okHora
    function okHora(campo) {
        if (!campo) return;
        campo.classList.remove('is-invalid');
        const caja = campo.closest('.mb-3') || campo.parentElement;
        const aviso = caja ? caja.querySelector('.error-hora') : null;
        if (aviso) aviso.remove();
    }

    function marcarError(campo, mensaje) {
        if (!campo) return;
        campo.classList.add('is-invalid');
        const caja = campo.closest('.mb-3') || campo.parentElement;
        if (!caja) return;
        let aviso = caja.querySelector('.error-toast-campo');
        if (!aviso) {
            aviso = document.createElement('div');
            aviso.className = 'error-toast-campo alert alert-danger py-1 px-2 small mt-1 mb-0';
            campo.insertAdjacentElement('afterend', aviso);
        }
        aviso.textContent = mensaje;
    }

    function limpiarErrorCampo(campo) {
        if (!campo) return;
        campo.classList.remove('is-invalid');
        const caja = campo.closest('.mb-3') || campo.parentElement;
        const aviso = caja ? caja.querySelector('.error-toast-campo') : null;
        if (aviso) aviso.remove();
    }

    function validarCampoVivo(id, mensaje, extra) {
        const campo = document.getElementById(id);
        if (!campo) return;
        campo.addEventListener('blur', function () {
            if (typeof extra === 'function') {
                extra(this);
                return;
            }
            if (!this.value.trim()) marcarError(this, mensaje);
        });
        campo.addEventListener('input', function () {
            if (this.value.trim()) limpiarErrorCampo(this);
        });
        campo.addEventListener('change', function () {
            if (this.value.trim()) limpiarErrorCampo(this);
        });
    }

    validarCampoVivo('buscar_docente', 'Seleccione un solicitante.');
    //validarCampoVivo('cargo', 'El cargo es obligatorio.');
    validarCampoVivo('fecha', 'La fecha es obligatoria.');
    validarCampoVivo('fecha_fin', 'La fecha final es obligatoria.');

    validarCampoVivo('hora_inicio_texto', 'La hora de inicio es obligatoria.', function (campo) {
        procesarHora(campo, document.getElementById('hora_inicio'), true);
        const hidden = document.getElementById('hora_inicio');
        if (!hidden || !hidden.value) {
            marcarError(campo, campo.value.trim()
                ? 'INGRESE UNA HORA VALIDA (06:00 AM - 04:00 PM).'
                : 'La hora de inicio es obligatoria.');
        } else {
            limpiarErrorCampo(campo);
            okHora(campo);
        }
        validarHorasEntreSi();
    });

    validarCampoVivo('hora_fin_texto', '', function (campo) {
        procesarHora(campo, document.getElementById('hora_fin'), false);
        const hidden = document.getElementById('hora_fin');
        if (campo.value.trim() && (!hidden || !hidden.value)) {
            marcarError(campo, 'INGRESE UNA HORA VALIDA (06:00 AM - 04:00 PM).');
        } else {
            limpiarErrorCampo(campo);
            okHora(campo);
        }
        validarHorasEntreSi();
    });

    let indiceDocenteSeleccionado = -1;
    let docentesFiltrados = [];

/*
 * =========================================================
 * BUSCADOR DE CARGOS
 * =========================================================
 */

    const cargo = document.getElementById('cargo');

    const resultadosCargos =
        document.getElementById('resultados_cargos');

    /*
     * Obtener cargos únicos de los docentes
     */

    const cargos = [
        ...new Set(
            docentes
                .map(docente => docente.cargo)
                .filter(cargo => cargo && cargo.trim() !== '')
                .map(cargo => cargo.trim())
        )
    ].sort();

/*
 * BUSCAR CARGO MIENTRAS SE ESCRIBE
 */
    if (cargo && resultadosCargos) {

        cargo.addEventListener(
            'input',
            function () {

                const texto =
                    this.value.trim().toLowerCase();

                const resultados =
                    cargos.filter(cargoExistente =>
                        cargoExistente
                            .toLowerCase()
                            .includes(texto)
                    );

                mostrarResultadosCargos(
                    resultados
                );
            }
        );
    }

/*
 * =========================================================
 * MOSTRAR RESULTADOS DE CARGOS
 * =========================================================
 */

function mostrarResultadosCargos(resultados) {

    resultadosCargos.innerHTML = '';

    /*
     * Si no hay resultados
     */

    if (resultados.length === 0) {

        resultadosCargos.style.display =
            'none';

        return;
    }
    /*
     * Mostrar cargos encontrados
     */

    resultados.forEach(cargoExistente => {

        const elemento =
            document.createElement('button');

        elemento.type = 'button';

        elemento.className =
            'list-group-item list-group-item-action';

        elemento.textContent =
            cargoExistente;

        elemento.addEventListener(
            'click',
            function () {

                cargo.value =
                    cargoExistente;

                resultadosCargos.innerHTML =
                    '';

                resultadosCargos.style.display =
                    'none';

                /*
                 * Disparar input por si
                 * otra función depende del cambio.
                 */

                cargo.dispatchEvent(
                    new Event('change')
                );
            }
        );

        resultadosCargos.appendChild(
            elemento
        );
    });

    resultadosCargos.style.display =
        'block';
}

/*
 * =========================================================
 * OCULTAR CARGOS AL HACER CLIC FUERA
 * =========================================================
 */

if (cargo && resultadosCargos) {
document.addEventListener(
    'click',
    function (event) {

        if (
            !cargo.contains(event.target) &&
            !resultadosCargos.contains(event.target)
        ) {

            resultadosCargos.innerHTML = '';

            resultadosCargos.style.display =
                'none';
        }
    }
);
}


/*
 * =========================================================
 * BUSCADOR DE DOCENTES
 * =========================================================
 */

/*
 * =========================================================
 * MOSTRAR RESULTADOS DE DOCENTES
 * =========================================================
 */

function mostrarResultadosDocentes(resultados) {

    docentesFiltrados = resultados;

    resultadosDocentes.innerHTML = '';

    indiceDocenteSeleccionado = -1;

    /*
     * Si no hay resultados
     */

    if (resultados.length === 0) {

    resultadosDocentes.innerHTML = `
        <div class="list-group-item text-muted">
            No se encontró ningún docente.
        </div>

        <button
            type="button"
            class="list-group-item list-group-item-action text-success fw-bold"
            id="btn_nuevo_docente"
        >
            <i class="bi bi-person-plus"></i>
            REGISTRAR NUEVO SOLICITANTE
        </button>
    `;

    resultadosDocentes.style.display = 'block';

    document
        .getElementById('btn_nuevo_docente')
        .addEventListener('mousedown', function (event) {

            event.preventDefault();

            mostrarFormularioNuevoDocente();

        });

    return;
}

    /*
     * Mostrar docentes
     */

    resultados.forEach(function (docente, indice) {

        const elemento =
            document.createElement('button');

        elemento.type = 'button';

        elemento.className =
            'list-group-item list-group-item-action';

        elemento.dataset.indice =
            indice;

        elemento.innerHTML = `
            <div>
                <strong>
                    ${docente.apellidos}
                    ${docente.nombres}
                </strong>

                <br>

                <small class="text-muted">
                    ${docente.cargo ?? 'SIN CARGO'}
                </small>
            </div>
        `;

        /*
         * Seleccionar con mouse
         */

        elemento.addEventListener(
            'mousedown',
            function (event) {

                event.preventDefault();

                seleccionarDocente(docente);

            }
        );

        /*
         * Efecto visual al pasar el mouse
         */

        elemento.addEventListener(
            'mouseenter',
            function () {

                indiceDocenteSeleccionado =
                    indice;

                actualizarOpcionSeleccionada();

            }
        );

        resultadosDocentes.appendChild(
            elemento
        );

    });

    /*
     * Mostrar lista
     */

    resultadosDocentes.style.display =
        'block';
}

function mostrarFormularioNuevoDocente() {

    resultadosDocentes.innerHTML = '';
    resultadosDocentes.style.display = 'none';

    const modalElemento =
        document.getElementById('modalNuevoDocente');

    const modal =
        new bootstrap.Modal(modalElemento);

    // Limpiar campos
    document.getElementById(
        'nuevo_docente_nombres'
    ).value = '';

    document.getElementById(
        'nuevo_docente_apellidos'
    ).value = '';

    document.getElementById(
        'nuevo_docente_cargo'
    ).value = '';

    document.getElementById(
        'error_nuevo_docente'
    ).classList.add('d-none');

    modal.show();

}

// =========================================================
// REGISTRAR NUEVO DOCENTE
// =========================================================

const btnGuardarNuevoDocente =
    document.getElementById('btn_guardar_nuevo_docente');

if (btnGuardarNuevoDocente) {

    btnGuardarNuevoDocente.addEventListener('click', function () {

        const nombres =
            document.getElementById('nuevo_docente_nombres').value.trim();

        const apellidos =
            document.getElementById('nuevo_docente_apellidos').value.trim();

        const nuevoCargo =
            document.getElementById('nuevo_docente_cargo').value.trim();

        const errorNuevoDocente =
            document.getElementById('error_nuevo_docente');

        // Limpiar error anterior
        errorNuevoDocente.classList.add('d-none');
        errorNuevoDocente.textContent = '';

        // Validación básica
        if (!nombres || !apellidos || !nuevoCargo) {

            errorNuevoDocente.textContent =
                'NOMBRES, APELLIDOS Y CARGO SON OBLIGATORIOS.';

            errorNuevoDocente.classList.remove('d-none');

            return;
        }

        // Desactivar botón mientras se guarda
        btnGuardarNuevoDocente.disabled = true;
        btnGuardarNuevoDocente.innerHTML =
            '<span class="spinner-border spinner-border-sm"></span> REGISTRANDO...';

        fetch('{{ route('prestamos.registrarDocente') }}', {

            method: 'POST',

            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN':
                    document.querySelector('input[name="_token"]').value,
                'Accept': 'application/json'
            },

            body: JSON.stringify({

                nombres: nombres.toUpperCase(),
                apellidos: apellidos.toUpperCase(),
                cargo: nuevoCargo.toUpperCase()

            })

        })

        .then(async response => {

            const data = await response.json();

            if (!response.ok) {
                throw data;
            }

            return data;

        })

        .then(data => {

            const nuevoDocente = data.docente;

            // Agregar el nuevo docente a la lista local
            docentes.push(nuevoDocente);

            // Seleccionar automáticamente el nuevo docente
            docenteId.value = nuevoDocente.id;

            buscarDocente.value =
                `${nuevoDocente.apellidos} ${nuevoDocente.nombres}`;

            cargo.value = nuevoDocente.cargo;

            buscarDocente.value = `${nuevoDocente.apellidos} ${nuevoDocente.nombres}`.toUpperCase();
cargo.value = String(nuevoDocente.cargo || '').toUpperCase();
actualizarBloqueoParte1();
if (typeof actualizarEstadoBuscadorEquipos === 'function') {
    actualizarEstadoBuscadorEquipos();
}
const horaInicio = document.getElementById('hora_inicio_texto');
if (!esEdicion && horaInicio) {
    // Sin salto brusco: se enfoca sin desplazar y luego se centra el campo con scroll suave.
    setTimeout(function () {
        horaInicio.focus({ preventScroll: true });
        horaInicio.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }, 50);
}

            // Agregar el nuevo cargo a la lista de cargos
            if (
                !cargos.some(
                    cargoExistente =>
                        cargoExistente.toLowerCase() ===
                        nuevoDocente.cargo.toLowerCase()
                )
            ) {

                cargos.push(nuevoDocente.cargo);
                cargos.sort();

            }

            // Cerrar modal
            const modalElemento =
                document.getElementById('modalNuevoDocente');

            const modal =
                bootstrap.Modal.getInstance(modalElemento);

            if (modal) {
                modal.hide();
            }

            // Limpiar resultados
            resultadosDocentes.innerHTML = '';
            resultadosDocentes.style.display = 'none';

            indiceDocenteSeleccionado = -1;

        })

        .catch(error => {

            console.error(error);

            if (error.errors) {

                const mensajes =
                    Object.values(error.errors).flat();

                errorNuevoDocente.innerHTML =
                    mensajes.join('<br>');

            } else {

                errorNuevoDocente.textContent =
                    'NO SE PUDO REGISTRAR EL DOCENTE. INTENTA NUEVAMENTE.';

            }

            errorNuevoDocente.classList.remove('d-none');

        })

        .finally(() => {

            btnGuardarNuevoDocente.disabled = false;

            btnGuardarNuevoDocente.innerHTML =
                '<i class="bi bi-save"></i> REGISTRAR SOLICITANTE';

        });

    });

}

/*
 * =========================================================
 * SELECCIONAR DOCENTE
 * =========================================================
 */

function seleccionarDocente(docente) {

    /*
     * Guardar ID real
     */

    docenteId.value =
        docente.id;

        docenteId.dispatchEvent(
    new Event('change')
);

    /*
     * Mostrar nombre completo
     */

    buscarDocente.value =
        `${docente.apellidos} ${docente.nombres}`;

    /*
     * Cargar cargo
     */

    const campoCargo =
        document.getElementById('cargo');

    if (campoCargo) {

        campoCargo.value =
            docente.cargo ?? '';

        campoCargo.dispatchEvent(new Event('change'));

    }
    buscarDocente.value = `${docente.apellidos} ${docente.nombres}`.toUpperCase();
if (campoCargo) campoCargo.value = String(docente.cargo || '').toUpperCase();
actualizarBloqueoParte1();

const horaInicio = document.getElementById('hora_inicio_texto');
if (!esEdicion && horaInicio) {
    // Sin salto brusco: se enfoca sin desplazar y luego se centra el campo con scroll suave.
    setTimeout(function () {
        horaInicio.focus({ preventScroll: true });
        horaInicio.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }, 50);
}

    /*
     * Ocultar resultados
     */

    resultadosDocentes.innerHTML =
        '';

    resultadosDocentes.style.display =
        'none';

    /*
     * Reiniciar selección
     */

    indiceDocenteSeleccionado = -1;

    limpiarErrorCampo(buscarDocente);
    if (campoCargo) limpiarErrorCampo(campoCargo);

    if (typeof actualizarEstadoBuscadorEquipos === 'function') {
        actualizarEstadoBuscadorEquipos();
    }
}

/*
 * =========================================================
 * BUSCAR MIENTRAS SE ESCRIBE
 * =========================================================
 */

buscarDocente.addEventListener('input', function () {
    const texto = this.value.trim().toLowerCase();

    docenteId.value = '';
    actualizarBloqueoParte1();
    if (typeof actualizarEstadoBuscadorEquipos === 'function') {
        actualizarEstadoBuscadorEquipos();
    }

    const campoCargo = document.getElementById('cargo');
    if (campoCargo) campoCargo.value = '';

    if (texto === '') {
        resultadosDocentes.innerHTML = '';
        resultadosDocentes.style.display = 'none';
        return;
    }

    const resultados = docentes.filter(function (docente) {
        const nombreCompleto = `${docente.apellidos} ${docente.nombres}`.toLowerCase();
        return nombreCompleto.includes(texto);
    });

    mostrarResultadosDocentes(resultados);
});

/*
 * =========================================================
 * MOSTRAR DOCENTES AL HACER CLICK EN EL CAMPO
 * =========================================================
 */

buscarDocente.addEventListener(
    'focus',
    function () {

        const texto =
            this.value
                .trim()
                .toLowerCase();

        let resultados;

        /*
         * Campo vacío:
         * mostrar TODOS los docentes.
         */

        if (texto === '') {

            resultados =
                docentes;

        } else {

            /*
             * Si ya existe texto:
             * mostrar coincidencias.
             */

            resultados =
                docentes.filter(
                    function (docente) {

                        const nombreCompleto =
                            `${docente.apellidos} ${docente.nombres}`
                                .toLowerCase();

                        return nombreCompleto.includes(
                            texto
                        );

                    }
                );

        }

        mostrarResultadosDocentes(
            resultados
        );

    }
);

/*
 * =========================================================
 * NAVEGACIÓN CON TECLADO
 * =========================================================
 */

buscarDocente.addEventListener(
    'keydown',
    function (event) {

        const opciones =
            resultadosDocentes.querySelectorAll(
                '.list-group-item-action'
            );

        /*
         * No hacer nada si
         * no existen opciones.
         */

        if (opciones.length === 0) {

            return;

        }

        /*
         * -------------------------------------------------
         * FLECHA ABAJO
         * -------------------------------------------------
         */

        if (event.key === 'ArrowDown') {

            event.preventDefault();

            indiceDocenteSeleccionado++;

            if (
                indiceDocenteSeleccionado >=
                opciones.length
            ) {

                indiceDocenteSeleccionado =
                    0;

            }

            actualizarOpcionSeleccionada();

        }

        /*
         * -------------------------------------------------
         * FLECHA ARRIBA
         * -------------------------------------------------
         */

        else if (event.key === 'ArrowUp') {

            event.preventDefault();

            indiceDocenteSeleccionado--;

            if (
                indiceDocenteSeleccionado < 0
            ) {

                indiceDocenteSeleccionado =
                    opciones.length - 1;

            }

            actualizarOpcionSeleccionada();

        }

        /*
         * -------------------------------------------------
         * ENTER
         * -------------------------------------------------
         */

        else if (
            event.key === 'Enter' &&
            indiceDocenteSeleccionado >= 0
        ) {

            event.preventDefault();

            const docente =
                docentesFiltrados[
                    indiceDocenteSeleccionado
                ];

            if (docente) {

                seleccionarDocente(
                    docente
                );

            }

        }

    }
);

/*
 * =========================================================
 * DOCENTES FILTRADOS ACTUALES
 * =========================================================
 */

/*
 * =========================================================
 * ACTUALIZAR OPCIÓN SELECCIONADA
 * =========================================================
 */

function actualizarOpcionSeleccionada() {

    const opciones =
        resultadosDocentes.querySelectorAll(
            '.list-group-item-action'
        );

    opciones.forEach(
        function (opcion, indice) {

            if (
                indice ===
                indiceDocenteSeleccionado
            ) {

                opcion.style.backgroundColor =
                    '#f0f0f0';

                opcion.scrollIntoView({
                    block: 'nearest'
                });

            } else {

                opcion.style.backgroundColor =
                    '';

            }

        }
    );

}

/*
 * =========================================================
 * CERRAR AL HACER CLICK FUERA
 * =========================================================
 */

document.addEventListener(
    'click',
    function (event) {

        if (
            !buscarDocente.contains(
                event.target
            ) &&
            !resultadosDocentes.contains(
                event.target
            )
        ) {

            resultadosDocentes.innerHTML =
                '';

            resultadosDocentes.style.display =
                'none';

            indiceDocenteSeleccionado =
                -1;

        }

    }
);
/*
 * =========================================================
 * BOTÓN HOY
 * =========================================================
 */

const fecha = document.getElementById('fecha');
const fechaFin = document.getElementById('fecha_fin');
const btnHoy = document.getElementById('btn_hoy');

// Determinar si ambas fechas están vinculadas inicialmente.
let fechaFinVinculada = !!(
    fecha &&
    fechaFin &&
    fecha.value === fechaFin.value
);

let sincronizandoFechaFin = false;

// Mantener la fecha final igual a la inicial mientras
// el usuario no haya modificado manualmente la fecha final.
function sincronizarFechaFin() {
    if (!fecha || !fechaFin) return;

    fechaFin.min = fecha.value || '';

    if (fechaFinVinculada && fecha.value) {
        sincronizandoFechaFin = true;
        fechaFin.value = fecha.value;
        sincronizandoFechaFin = false;
    }
}

// Cuando cambia la fecha de inicio.

// =====================================================
// VALIDACIÓN DE FECHAS EN VIVO
// =====================================================

function cambioFechaInicio() {

    sincronizarFechaFin();

    validarHorasEntreSi();

    if (typeof actualizarEstadoBuscadorEquipos === 'function') {
        actualizarEstadoBuscadorEquipos();
    }
}

function cambioFechaFinal() {

    if (!sincronizandoFechaFin) {
        fechaFinVinculada = false;
    }

    validarHorasEntreSi();

    if (typeof actualizarEstadoBuscadorEquipos === 'function') {
        actualizarEstadoBuscadorEquipos();
    }
}

if (fecha) {
    fecha.addEventListener('input', cambioFechaInicio);
    fecha.addEventListener('change', cambioFechaInicio);
}

if (fechaFin) {
    fechaFin.addEventListener('input', cambioFechaFinal);
    fechaFin.addEventListener('change', cambioFechaFinal);
}

// BOTÓN HOY
if (btnHoy) {
    btnHoy.addEventListener('click', function () {
        const hoy = new Date();

        const año = hoy.getFullYear();
        const mes = String(hoy.getMonth() + 1).padStart(2, '0');
        const dia = String(hoy.getDate()).padStart(2, '0');

        fecha.value = `${año}-${mes}-${dia}`;

        fecha.dispatchEvent(new Event('change'));
    });
}

// Establecer el mínimo inicial de la fecha final.
if (fecha && fechaFin) {
    fechaFin.min = fecha.value || '';
}

// =========================================================
// MÁSCARA Y VALIDACIÓN DE HORARIOS
// =========================================================

const horaInicioTexto = document.getElementById('hora_inicio_texto');
const horaInicioReal = document.getElementById('hora_inicio');

const horaFinTexto = document.getElementById('hora_fin_texto');
const horaFinReal = document.getElementById('hora_fin');

// ---------------------------------------------------------
// CONVERTIR HORA 24H A FORMATO 12H
// ---------------------------------------------------------
function convertirHora12(horas, minutos) {

    const periodo = horas >= 12 ? 'PM' : 'AM';

    let hora12 = horas % 12;

    if (hora12 === 0) {
        hora12 = 12;
    }

    return (
        String(hora12).padStart(2, '0') +
        ':' +
        String(minutos).padStart(2, '0') +
        ' ' +
        periodo
    );
}

// ---------------------------------------------------------
// CONVERTIR HORA 12H A 24H
// ---------------------------------------------------------
function convertirA24(horas, minutos, periodo) {

    let horas24 = horas;

    if (periodo === 'AM') {

        if (horas === 12) {
            horas24 = 0;
        }

    } else {

        if (horas >= 1 && horas <= 11) {
            horas24 = horas + 12;
        }
    }

    return (
        String(horas24).padStart(2, '0') +
        ':' +
        String(minutos).padStart(2, '0')
    );
}

    function procesarHora(campoTexto, campoReal, obligatorio, normalizarTexto = true) {

        if (!campoTexto || !campoReal) return;

    function fallar(mensaje) {
    campoReal.value = '';
    marcarError(campoTexto, mensaje);
    if (typeof actualizarEstadoBuscadorEquipos === 'function') {
        actualizarEstadoBuscadorEquipos();
    }
}

        let valor = campoTexto.value.trim().toUpperCase();

        if (valor === '') {
            campoReal.value = '';
            if (obligatorio) {
                marcarError(campoTexto, 'LA HORA DE INICIO ES OBLIGATORIA.');
            } else {
                limpiarErrorCampo(campoTexto);
            }
            return;
        }

        let periodo = '';
        if (valor.includes('AM')) periodo = 'AM';
        if (valor.includes('PM')) periodo = 'PM';

        valor = valor.replace(/AM/g, '').replace(/PM/g, '').trim();

        let horas;
        let minutos;

        if (valor.includes(':')) {
            const partes = valor.split(':');
            if (partes.length !== 2) {
                fallar('INGRESE UNA HORA VALIDA. EJ: 8:00 AM');
                return;
            }
            horas = parseInt(partes[0], 10);
            minutos = parseInt(partes[1], 10);
        } else {
            const numeros = valor.replace(/\D/g, '');
            if (numeros.length === 3) {
                horas = parseInt(numeros.substring(0, 1), 10);
                minutos = parseInt(numeros.substring(1, 3), 10);
            } else if (numeros.length === 4) {
                horas = parseInt(numeros.substring(0, 2), 10);
                minutos = parseInt(numeros.substring(2, 4), 10);
            } else if (numeros.length === 1 || numeros.length === 2) {
                horas = parseInt(numeros, 10);
                minutos = 0;
            } else {
                fallar('INGRESE UNA HORA VALIDA. EJ: 8:00 AM');
                return;
            }
        }

        if (Number.isNaN(horas) || Number.isNaN(minutos) || minutos < 0 || minutos > 59) {
            fallar('INGRESE UNA HORA VALIDA.');
            return;
        }

        if (periodo === '') {
            if (horas >= 6 && horas <= 11) periodo = 'AM';
            else if (horas === 12) periodo = 'PM';
            else if (horas >= 1 && horas <= 4) periodo = 'PM';
            else {
                fallar('EL HORARIO PERMITIDO ES DE 06:00 AM A 04:00 PM.');
                return;
            }
        }

        if (horas < 1 || horas > 12) {
            fallar('LA HORA DEBE ESTAR ENTRE 01 Y 12.');
            return;
        }

        const hora24 = convertirA24(horas, minutos, periodo);
        const partes24 = hora24.split(':');
        const horas24 = parseInt(partes24[0], 10);
        const minutos24 = parseInt(partes24[1], 10);
        const totalMinutos = (horas24 * 60) + minutos24;

        if (totalMinutos < (6 * 60) || totalMinutos > (16 * 60)) {
            fallar('EL HORARIO PERMITIDO ES DE 06:00 AM A 04:00 PM.');
            return;
        }

        if (normalizarTexto) {
            campoTexto.value = convertirHora12(horas24, minutos24);
        }

        campoReal.value = hora24;
        limpiarErrorCampo(campoTexto);

        campoReal.dispatchEvent(new Event('change'));
        if (typeof actualizarEstadoBuscadorEquipos === 'function') {
            actualizarEstadoBuscadorEquipos();
        }
    }

// =========================================================
// CONTROL DE ESCRITURA DE HORA
// =========================================================

function controlarEntradaHora(campoTexto) {

    if (!campoTexto) return;

    campoTexto.addEventListener('input', function (event) {

        let valor = this.value.toUpperCase();

        // -------------------------------------------------
        // DETECTAR SI ESTAMOS BORRANDO
        // -------------------------------------------------

        const borrando =
            event.inputType === 'deleteContentBackward' ||
            event.inputType === 'deleteContentForward' ||
            event.inputType === 'deleteByCut';

        // -------------------------------------------------
        // SI ESTÁ BORRANDO
        //
        // NO AGREGAR ":" NI AM/PM
        // -------------------------------------------------

        if (borrando) {

            // Permitir borrar absolutamente todo
            this.value = valor
                .replace(/[^0-9:AMP ]/g, '')
                .substring(0, 8);

            // Limpiar campo oculto
            if (
                this === horaInicioTexto &&
                horaInicioReal
            ) {
                horaInicioReal.value = '';
            }

            if (
                this === horaFinTexto &&
                horaFinReal
            ) {
                horaFinReal.value = '';
            }

            this.setCustomValidity('');
            okHora(this);
            return;
        }

        // -------------------------------------------------
        // ESCRITURA NORMAL
        // -------------------------------------------------

        valor = valor.replace(
            /[^0-9:AMP ]/g,
            ''
        );

        // -------------------------------------------------
        // NO PERMITIR MÁS DE 4 NÚMEROS
        // -------------------------------------------------

        let numeros =
            valor.replace(/\D/g, '');

        numeros =
            numeros.substring(0, 4);

        // -------------------------------------------------
        // DETECTAR AM / PM
        // -------------------------------------------------

        let periodo = '';

        if (valor.includes('PM')) {
            periodo = 'PM';
        } else if (valor.includes('AM')) {
            periodo = 'AM';
        }

        // -------------------------------------------------
        // DETECTAR SI YA EXISTE :
        // -------------------------------------------------

        const tieneDosPuntos =
            valor.includes(':');

        if (tieneDosPuntos) {

            let partes =
                valor.split(':');

            let horas =
                partes[0].replace(/\D/g, '');

            let minutos =
                partes[1]
                    .replace(/\D/g, '')
                    .substring(0, 2);

            horas =
                horas.substring(0, 2);

            this.value =
                horas + ':' + minutos;

        } else {

            // Si todavía no hay ":" simplemente
            // conservar lo que escribió.
            this.value = numeros;
        }

        // -------------------------------------------------
        // LIMPIAR AM / PM MIENTRAS SE ESCRIBE
        // -------------------------------------------------

        if (periodo !== '') {

            this.value =
                this.value
                    .replace(/AM/g, '')
                    .replace(/PM/g, '')
                    .trim();
        }

        // -------------------------------------------------
        // LIMPIAR CAMPO OCULTO
        // -------------------------------------------------

        if (
            this === horaInicioTexto &&
            horaInicioReal
        ) {
            horaInicioReal.value = '';
        }

        if (
            this === horaFinTexto &&
            horaFinReal
        ) {
            horaFinReal.value = '';
        }

        this.setCustomValidity('');
    });

    // =====================================================
    // AL SALIR DEL CAMPO
    // =====================================================

    campoTexto.addEventListener('blur', function () {

        let valor =
            this.value.trim();

        if (valor === '') {
            return;
        }

        // -------------------------------------------------
        // HORA ESCRITA SIN MINUTOS
        //
        // 7  → 07:00 AM
        // 8  → 08:00 AM
        // 9  → 09:00 AM
        // 10 → 10:00 AM
        // 11 → 11:00 AM
        // 12 → 12:00 PM
        // 1  → 01:00 PM
        // 2  → 02:00 PM
        // 3  → 03:00 PM
        // -------------------------------------------------

        const numeros =
            valor.replace(/\D/g, '');

        const tieneDosPuntos =
            valor.includes(':');

        if (
            numeros.length >= 1 &&
            numeros.length <= 2 &&
            !tieneDosPuntos
        ) {

            const hora =
                parseInt(numeros, 10);

            // ---------------------------------------------
            // HORARIO AM
            // ---------------------------------------------

            if (hora >= 7 && hora <= 11) {

                this.value =
                    String(hora).padStart(2, '0') +
                    ':00 AM';
            }

            // ---------------------------------------------
            // 12 DEL MEDIODÍA
            // ---------------------------------------------

            else if (hora === 12) {

                this.value =
                    '12:00 PM';
            }

            // ---------------------------------------------
            // HORARIO PM
            // ---------------------------------------------

            else if (hora >= 1 && hora <= 3) {

                this.value =
                    String(hora).padStart(2, '0') +
                    ':00 PM';
            }
        }

        // -------------------------------------------------
        // PROCESAMIENTO NORMAL
        // -------------------------------------------------

        if (this === horaInicioTexto) {

            procesarHora(
                horaInicioTexto,
                horaInicioReal,
                true
            );

        } else if (this === horaFinTexto) {

            procesarHora(
                horaFinTexto,
                horaFinReal,
                false
            );
        }

        validarHorasEntreSi();
    });
}

// =========================================================
// HORA INICIO / HORA FINAL
// (el blur lo aplica validarCampoVivo)
// =========================================================

    controlarEntradaHora(horaInicioTexto);
    controlarEntradaHora(horaFinTexto);

    // =====================================================
    // VALIDACIÓN DE HORAS EN VIVO
    // =====================================================

    function validarHoraEnVivo(campoTexto, campoReal, obligatorio) {

        if (!campoTexto || !campoReal) return;

        const valor = campoTexto.value.trim();

        // Campo vacío.
        if (valor === '') {

            procesarHora(
                campoTexto,
                campoReal,
                obligatorio,
                false
            );

            validarHorasEntreSi();

            if (typeof actualizarEstadoBuscadorEquipos === 'function') {
                actualizarEstadoBuscadorEquipos();
            }

            return;
        }

        // Comprobar si la entrada ya tiene suficiente información.
        const limpio = valor.toUpperCase().replace(/\s/g, '');

        const horaCompleta =
            /^\d{2}$/.test(limpio) ||
            /^\d{3,4}$/.test(limpio) ||
            /^\d{1,2}:\d{2}$/.test(limpio);

        // Mientras la hora está incompleta, esperar.
        if (!horaCompleta) {

            campoReal.value = '';

            limpiarErrorCampo(campoTexto);
            okHora(campoTexto);

            validarHorasEntreSi();

            if (typeof actualizarEstadoBuscadorEquipos === 'function') {
                actualizarEstadoBuscadorEquipos();
            }

            return;
        }

        // Procesar sin modificar el texto visible.
        procesarHora(
            campoTexto,
            campoReal,
            obligatorio,
            false
        );

        // Comparar inmediatamente inicio y final.
        validarHorasEntreSi();

        if (typeof actualizarEstadoBuscadorEquipos === 'function') {
            actualizarEstadoBuscadorEquipos();
        }
    }

    // Eventos de escritura.
    if (horaInicioTexto) {
        horaInicioTexto.addEventListener('input', function () {
            validarHoraEnVivo(
                horaInicioTexto,
                horaInicioReal,
                true
            );
        });
    }

    if (horaFinTexto) {
        horaFinTexto.addEventListener('input', function () {
            validarHoraEnVivo(
                horaFinTexto,
                horaFinReal,
                false
            );
        });
    }

    function validarHorasEntreSi() {
        const fechaInicioCampo = document.getElementById('fecha');
        const fechaFinCampo = document.getElementById('fecha_fin');

        if (!horaInicioReal || !horaFinReal || !fechaInicioCampo || !fechaFinCampo) {
            return;
        }

        const fechaInicio = fechaInicioCampo.value;
        const fechaFin = fechaFinCampo.value;

        // La fecha final no puede ser anterior a la inicial.
        if (fechaInicio && fechaFin && fechaFin < fechaInicio) {
            marcarError(
                fechaFinCampo,
                'LA FECHA FINAL NO PUEDE SER ANTERIOR A LA FECHA DE INICIO.'
            );
        } else {
            limpiarErrorCampo(fechaFinCampo);
        }

        // La hora final puede quedar vacía mientras el préstamo esté ACTIVO.
        if (!horaFinReal.value) {
            if (horaFinTexto && !horaFinTexto.value.trim()) {
                limpiarErrorCampo(horaFinTexto);
            }

            if (typeof actualizarEstadoBuscadorEquipos === 'function') {
                actualizarEstadoBuscadorEquipos();
            }
            return;
        }

        // No comparar hasta tener ambas horas procesadas.
        if (!fechaInicio || !fechaFin || !horaInicioReal.value) {
            if (typeof actualizarEstadoBuscadorEquipos === 'function') {
                actualizarEstadoBuscadorEquipos();
            }
            return;
        }

        // Convertir HH:mm a minutos desde la medianoche.
        function convertirAMinutos(hora) {
            const partes = hora.split(':');

            if (partes.length !== 2) return null;

            const horas = Number(partes[0]);
            const minutos = Number(partes[1]);

            if (
                !Number.isInteger(horas) ||
                !Number.isInteger(minutos) ||
                horas < 0 || horas > 23 ||
                minutos < 0 || minutos > 59
            ) {
                return null;
            }

            return horas * 60 + minutos;
        }

        const minutosInicio = convertirAMinutos(horaInicioReal.value);
        const minutosFin = convertirAMinutos(horaFinReal.value);

        if (minutosInicio === null || minutosFin === null) {
            if (typeof actualizarEstadoBuscadorEquipos === 'function') {
                actualizarEstadoBuscadorEquipos();
            }
            return;
        }

        const fechaInvalida =
            fechaFin < fechaInicio ||
            (
                fechaFin === fechaInicio &&
                minutosFin <= minutosInicio
            );

        if (fechaInvalida) {
            marcarError(
                horaFinTexto,
                'LA FECHA Y HORA FINAL DEBEN SER POSTERIORES A LAS DE INICIO.'
            );
        } else {
            limpiarErrorCampo(horaFinTexto);
            okHora(horaFinTexto);
        }

        if (typeof actualizarEstadoBuscadorEquipos === 'function') {
            actualizarEstadoBuscadorEquipos();
        }
    }

// =========================================================
// BLOQUEAR ENVÍO DEL FORMULARIO SI LAS HORAS SON INCORRECTAS
// =========================================================

const formularioPrestamo = horaInicioTexto
    ? horaInicioTexto.closest('form')
    : null;

formularioPrestamo.addEventListener('keydown', function (e) {
    if (e.key !== 'Enter') return;
    if (e.target && e.target.tagName === 'TEXTAREA') return;
    e.preventDefault();

    const abierta = document.querySelector(
        '#resultados_docentes .list-group-item-action, #resultados_equipos .list-group-item-action, #resultados_cargos .list-group-item-action'
    );
    if (abierta) abierta.click();
});

if (formularioPrestamo) {

    formularioPrestamo.addEventListener('submit', function (event) {

        ['fecha', 'fecha_fin', 'btn_hoy'].forEach(function (id) {
            const el = document.getElementById(id);
            if (el) el.disabled = false;
        });

        limpiarErroresCampos();

        const docenteCampo = document.getElementById('docente_id');
        const buscarDocenteCampo = document.getElementById('buscar_docente');
        const fechaCampo = document.getElementById('fecha');
        const fechaFinCampo = document.getElementById('fecha_fin');

        if (!docenteCampo || docenteCampo.value.trim() === '') {
            event.preventDefault();
            mostrarErrorCampo(buscarDocenteCampo, 'Seleccione un solicitante.');
            return;
        }

        if (!fechaCampo || fechaCampo.value.trim() === '') {
            event.preventDefault();
            mostrarErrorCampo(fechaCampo, 'La fecha es obligatoria.');
            return;
        }

        if (!fechaFinCampo || fechaFinCampo.value.trim() === '') {
            event.preventDefault();
            mostrarErrorCampo(fechaFinCampo, 'La fecha final es obligatoria.');
            return;
        }

        if (fechaFinCampo.value < fechaCampo.value) {
            event.preventDefault();
            mostrarErrorCampo(
                fechaFinCampo,
                'La fecha final no puede ser anterior a la fecha de inicio.'
            );
            return;
        }

        if (horaInicioTexto && horaInicioTexto.value.trim() !== '') {

            procesarHora(
                horaInicioTexto,
                horaInicioReal,
                true
            );
        }

        if (!horaInicioReal || horaInicioReal.value.trim() === '') {
            event.preventDefault();
            mostrarErrorCampo(horaInicioTexto, 'La hora de inicio es obligatoria.');
            return;
        }

        const equiposEnFormulario = this.querySelectorAll('.equipo-seleccionado input[name$="[equipo_id]"]');
        if (equiposEnFormulario.length === 0) {
            event.preventDefault();
            const caja = document.getElementById('error_equipos_parte2');
            if (caja) {
                caja.style.display = 'block';
                caja.textContent = 'Debe seleccionar al menos un equipo.';
            }
            mostrarToast('Debe seleccionar al menos un equipo.', 'danger');
            const ancla = document.getElementById('panel_busqueda_equipos')
                || document.getElementById('tipo_equipo_id');
            if (ancla) {
                ancla.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
            return;
        }

        const cajaEquipos = document.getElementById('error_equipos_parte2');
        if (cajaEquipos) {
            cajaEquipos.style.display = 'none';
            cajaEquipos.textContent = '';
        }

        if (horaFinTexto && horaFinTexto.value.trim() !== '') {

            procesarHora(
                horaFinTexto,
                horaFinReal,
                false
            );
        }

        // ---------------------------------------------
        // VALIDAR HORA INICIO VS HORA FINAL
        // ---------------------------------------------

        validarHorasEntreSi();

        // ---------------------------------------------
        // BLOQUEAR SI EXISTE ALGÚN ERROR EN LAS HORAS
        // ---------------------------------------------

        const horaInicioInvalida =
            horaInicioTexto &&
            horaInicioTexto.classList.contains('is-invalid');

        const horaFinInvalida =
            horaFinTexto &&
            horaFinTexto.classList.contains('is-invalid');

        const fechaFinInvalida =
            fechaFinCampo &&
            fechaFinCampo.classList.contains('is-invalid');

        if (horaInicioInvalida || horaFinInvalida || fechaFinInvalida) {
            event.preventDefault();

            const campoInvalido = horaInicioInvalida
                ? horaInicioTexto
                : horaFinInvalida
                    ? horaFinTexto
                    : fechaFinCampo;

            campoInvalido.focus();
            campoInvalido.scrollIntoView({
                behavior: 'smooth',
                block: 'center'
            });

            return;
        }

        // ---------------------------------------------
        // VALIDACIÓN GENERAL DEL FORMULARIO
        // ---------------------------------------------

        const estadosValidos = ['BUENO', 'REGULAR', 'MALOGRADO'];
        const estadosAccesorios = this.querySelectorAll(
            'select[name*="[accesorios]"][name$="[estado]"], input[name*="[accesorios]"][name$="[estado]"]'
        );
        for (const campo of estadosAccesorios) {
            const valor = (campo.value || '').toUpperCase().trim();
            if (!estadosValidos.includes(valor)) {
                event.preventDefault();
                mostrarToast('Hay accesorios con estado inválido o vacío.', 'danger');
                campo.focus();
                return;
            }
        }

        const idsAccesorios = this.querySelectorAll(
            'input[name*="[accesorios]"][name$="[accesorio_equipo_id]"]'
        );
        for (const campo of idsAccesorios) {
            if (!campo.value) {
                event.preventDefault();
                mostrarToast('Hay accesorios sin identificar. Quita el equipo y vuelve a agregarlo.', 'danger');
                return;
            }
        }

        if (!this.checkValidity()) {

            event.preventDefault();

            // Mostrar la primera validación incorrecta
            this.reportValidity();

            return;
        }

        @if(!($prestamo->exists ?? false))
localStorage.setItem('prestamos_filtros_estado_nuevo_prestamo', '1');
@endif
    });
}

/*
 * =========================================================
 * VALIDAR PARTE 1 ANTES DE SELECCIONAR EQUIPO
 * =========================================================
 */

    function parte1Completa() {
    const docente = document.getElementById('docente_id');
    const cargo = document.getElementById('cargo');
    const fecha = document.getElementById('fecha');
    const fechaFin = document.getElementById('fecha_fin');
    const horaInicio = document.getElementById('hora_inicio');
    const horaInicioTexto = document.getElementById('hora_inicio_texto');
    const horaFin = document.getElementById('hora_fin');
    const horaFinTexto = document.getElementById('hora_fin_texto');

    if (!docente || docente.value.trim() === '') return false;
    if (!cargo || cargo.value.trim() === '') return false;
    if (!fecha || fecha.value.trim() === '') return false;
    if (!fechaFin || fechaFin.value.trim() === '') return false;
    if (fechaFin.value < fecha.value) return false;
    if (!horaInicio || horaInicio.value.trim() === '') return false;
    if (horaInicioTexto && horaInicioTexto.classList.contains('is-invalid')) return false;

    if (horaFinTexto && horaFinTexto.value.trim() !== '') {
        if (!horaFin || horaFin.value.trim() === '') return false;
        if (horaFinTexto.classList.contains('is-invalid')) return false;
    }

    return true;
}

    /* ========================================================= */
    /* BUSCAR EQUIPOS */
    /* ========================================================= */

    buscarEquipo.addEventListener(
        'input',
        buscarEquipos
    );

    tipoEquipo.addEventListener(
        'change',
        buscarEquipos
    );

    function buscarEquipos() {

        const buscar =
            buscarEquipo.value.trim();

        const tipoId =
            tipoEquipo.value;

        if (
            buscar === '' &&
            tipoId === ''
        ) {

            resultados.innerHTML = `

                <div class="text-muted text-center py-3">

                    Escribe para buscar un equipo.

                </div>

            `;

            return;

        }

        resultados.style.display = 'block';

        resultados.innerHTML = `

            <div class="text-center py-3">

                <div
                    class="spinner-border text-success"
                    role="status"
                ></div>

                <div class="mt-2 text-muted">
                    Buscando equipos...
                </div>

            </div>

        `;

        const parametros =
            new URLSearchParams();

        const prestamoId = @json(
            isset($prestamo) && $prestamo->exists
                ? $prestamo->id
                : null
        );

        if (prestamoId !== null) {
            parametros.append('prestamo_id', prestamoId);
        }

        if (buscar !== '') {

            parametros.append(
                'buscar',
                buscar
            );

        }

        if (tipoId !== '') {

            parametros.append(
                'tipo_equipo_id',
                tipoId
            );

        }

        fetch(
            `{{ route('prestamos.buscarEquipos') }}?${parametros.toString()}`
        )

        .then(response => {

            if (!response.ok) {

                throw new Error(
                    'Error al buscar equipos'
                );

            }

            return response.json();

        })

        .then(equipos => {

            mostrarResultados(equipos);

        })

        .catch(error => {

            console.error(error);

            resultados.innerHTML = `

                <div class="alert alert-danger">
                    Ocurrió un error al buscar los equipos.
                </div>

            `;

        });

    }

    /* ========================================================= */
    /* MOSTRAR RESULTADOS */
    /* ========================================================= */

    function mostrarResultados(equipos) {

        if (equipos.length === 0) {

            resultados.innerHTML = `

                <div class="alert alert-warning">
                    No se encontraron equipos.
                </div>

            `;

            return;

        }

        let html = `

            <div class="list-group">

        `;

        equipos.forEach(equipo => {

            const yaSeleccionado =
                equiposSeleccionados.has(
                    String(equipo.id)
                );

            html += `

                <button

                    type="button"

                    class="
                        list-group-item
                        list-group-item-action
                        equipo-resultado
                        ${yaSeleccionado ? 'disabled' : ''}
                    "

                    data-id="${equipo.id}"

                    ${yaSeleccionado ? 'disabled' : ''}

                >

                    <div
                        class="
                            d-flex
                            justify-content-between
                            align-items-center
                        "
                    >

                        <div>

                            <strong>
                                ${equipo.tipo_equipo?.nombre ?? 'SIN TIPO'} - #${equipo.id}
                            </strong>

                            <br>

                            <span>
                                ${equipo.marca ?? ''}
                                ${equipo.modelo ?? ''}
                            </span>

                            <br>

                            <small class="text-muted">
                                N/S:
                                ${equipo.num_serie ?? 'Sin número de serie'}
                            </small>

                        </div>

                        ${
                            yaSeleccionado
                                ? `
                                    <span class="badge bg-success">
                                        SELECCIONADO
                                    </span>
                                  `
                                : `
                                    <span class="badge bg-primary">
                                        SELECCIONAR
                                    </span>
                                  `
                        }

                    </div>

                </button>

            `;

        });

        html += `
            </div>
        `;

        resultados.innerHTML = html;

        document
    .querySelectorAll('.equipo-resultado:not(.disabled)')
    .forEach(elemento => {

        elemento.addEventListener(
            'click',
            function () {

                const equipoId =
                    this.dataset.id;

                const equipo =
                    equipos.find(
                        e => String(e.id) === String(equipoId)
                    );

                if (!equipo) {

                    console.error(
                        'No se pudo encontrar el equipo seleccionado:',
                        equipoId
                    );

                    return;
                }

                agregarEquipo(equipo);

            }
        );

    });

    }

/* ========================================================= */
/* AGREGAR EQUIPO */
/* ========================================================= */

function validarAccesoriosEquipo(equipo) {
    const accesorios = equipo.accesorios_equipos ?? [];
    const estadosValidos = ['BUENO', 'REGULAR', 'MALOGRADO'];
    const errores = [];

    accesorios.forEach(function (accesorio, i) {
        const n = i + 1;
        if (!accesorio.id) {
            errores.push('Accesorio ' + n + ': no tiene ID válido.');
        }
        if (!accesorio.tipo || String(accesorio.tipo).trim() === '') {
            errores.push('Accesorio ' + n + ': falta el TIPO.');
        }
        if (!accesorio.num_serie || String(accesorio.num_serie).trim() === '') {
            errores.push('Accesorio ' + n + ': falta el NÚMERO DE SERIE.');
        }
        const estado = (accesorio.estado || 'REGULAR').toUpperCase();
        if (!estadosValidos.includes(estado)) {
            errores.push('Accesorio ' + n + ': estado inválido.');
        }
    });

    return errores;
}

    function agregarEquipo(equipo) {

        if (!parte1Completa()) {
            const caja = document.getElementById('error_equipos_parte2');
            if (caja) {
                caja.style.display = 'block';
                caja.textContent = 'Complete y valide la Parte 1 antes de seleccionar un equipo.';
            }
            return;
        }

        if (!equipo || !equipo.id) {

            console.error(
                'Equipo inválido:',
                equipo
            );

            return;
        }

        const erroresAccesorios = validarAccesoriosEquipo(equipo);
        if (erroresAccesorios.length > 0) {
            mostrarToast(
                'No se puede agregar el equipo. Accesorios incompletos: ' + erroresAccesorios.join(' '),
                'danger'
            );
            return;
        }

        const equipoId =
            String(equipo.id);

        if (equiposSeleccionados.has(equipoId)) {
            return;
        }

        /*
         * Registrar equipo seleccionado.
         */

        equiposSeleccionados.add(equipoId);
        mostrarEquipoSeleccionado(equipo);
        ocultarCamposBusqueda();
        mostrarToast('Equipo seleccionado', 'success');

        const cards = document.querySelectorAll('.equipo-seleccionado');
        const ultima = cards[cards.length - 1];
        if (ultima) {
            ultima.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    }

/*
 * =========================================================
 * BLOQUEAR / DESBLOQUEAR BUSCADOR DE EQUIPOS
 * =========================================================
 */

const btnAgregarEquipo = document.getElementById('btn_agregar_equipo');
const wrapBtnAgregarEquipo = document.getElementById('wrap_btn_agregar_equipo');
const panelBusquedaEquipos = document.getElementById('panel_busqueda_equipos');
const contenedor = document.getElementById('equipos_seleccionados');

function hayEquiposSeleccionados() {
    return equiposSeleccionados.size > 0;
}

function ocultarCamposBusqueda() {
    if (panelBusquedaEquipos) {
        panelBusquedaEquipos.style.display = 'none';
    }
    if (buscarEquipo) {
        buscarEquipo.value = '';
        buscarEquipo.disabled = true;
    }
    if (tipoEquipo) {
        tipoEquipo.value = '';
        tipoEquipo.disabled = true;
    }
    if (resultados) {
        resultados.innerHTML = '';
    }
    if (wrapBtnAgregarEquipo) {
        wrapBtnAgregarEquipo.style.display = 'block';
    }
}

function mostrarCamposBusqueda() {
    if (panelBusquedaEquipos) {
        panelBusquedaEquipos.style.display = 'block';
    }
    if (wrapBtnAgregarEquipo) {
        wrapBtnAgregarEquipo.style.display = 'none';
    }
}

//Funcion actualizarEstadoBuscadorEquipos: bloquea o desbloquea el buscador de equipos según si la Parte 1 está completa y si hay equipos seleccionados.

    function actualizarEstadoBuscadorEquipos() {
        const parte1Ok = parte1Completa();
        const hayEq = hayEquiposSeleccionados();

        const card2 = document.getElementById('card_parte2_prestamo');
        const card3 = document.getElementById('card_parte3_prestamo');

        if (card2) {
            card2.classList.toggle('seccion-bloqueada', !parte1Ok);
        }
        if (card3) {
            card3.classList.toggle('seccion-bloqueada', !(parte1Ok && hayEq));
        }

        if (!parte1Ok) {
            if (panelBusquedaEquipos) {
                panelBusquedaEquipos.style.display = 'block';
            }
            if (wrapBtnAgregarEquipo) {
                wrapBtnAgregarEquipo.style.display = 'none';
            }
            if (tipoEquipo) {
                tipoEquipo.disabled = true;
                tipoEquipo.value = '';
            }
            if (buscarEquipo) {
                buscarEquipo.disabled = true;
                buscarEquipo.value = '';
                buscarEquipo.placeholder = 'Complete la Parte 1 para buscar equipos...';
            }
            if (resultados) {
                resultados.innerHTML = `
                <div class="text-muted text-center py-3">
                    Complete primero SOLICITANTE, CARGO, FECHA y HORA INICIO.
                </div>
            `;
            }
            return;
        }

        if (hayEquiposSeleccionados() && panelBusquedaEquipos && panelBusquedaEquipos.style.display === 'none') {
            if (wrapBtnAgregarEquipo) {
                wrapBtnAgregarEquipo.style.display = 'block';
            }
            return;
        }

        if (hayEquiposSeleccionados() && panelBusquedaEquipos && panelBusquedaEquipos.style.display !== 'none') {
            if (tipoEquipo) tipoEquipo.disabled = false;
            if (buscarEquipo) {
                buscarEquipo.disabled = false;
                buscarEquipo.placeholder = 'Buscar por #ID, tipo, marca, modelo o N/S...';
            }
            return;
        }

        if (panelBusquedaEquipos) {
            panelBusquedaEquipos.style.display = 'block';
        }
        if (wrapBtnAgregarEquipo) {
            wrapBtnAgregarEquipo.style.display = 'none';
        }
        if (tipoEquipo) tipoEquipo.disabled = false;
        if (buscarEquipo) {
            buscarEquipo.disabled = false;
            buscarEquipo.placeholder = 'Buscar por #ID, tipo, marca, modelo o N/S...';
        }
    }

    [
        'docente_id',
        'cargo',
        'fecha',
        'fecha_fin',
        'hora_inicio'
    ].forEach(function (id) {
        const el = document.getElementById(id);
        if (!el) return;

        el.addEventListener('change', actualizarEstadoBuscadorEquipos);
        el.addEventListener('input', actualizarEstadoBuscadorEquipos);
    });

    document.getElementById('hora_inicio_texto')
        ?.addEventListener('blur', actualizarEstadoBuscadorEquipos);

    actualizarEstadoBuscadorEquipos();

    if (btnAgregarEquipo) {
        btnAgregarEquipo.addEventListener('click', function () {
            if (!parte1Completa()) {
                alert('Complete primero SOLICITANTE, CARGO, FECHA INICIO, FECHA FINAL y HORA INICIO.');
                return;
            }
            mostrarCamposBusqueda();
            if (tipoEquipo) tipoEquipo.disabled = false;
            if (buscarEquipo) {
                buscarEquipo.disabled = false;
                buscarEquipo.placeholder = 'Buscar por #ID, tipo, marca, modelo o N/S...';
                buscarEquipo.focus();
            }
        });
    }

/*
 * Revisar cambios en los campos de la Parte 1
 */

[
    'docente_id',
    'cargo',
    'fecha',
    'hora_inicio'
].forEach(id => {

    const campo =
        document.getElementById(id);

    if (!campo) {
        return;
    }

    campo.addEventListener(
        'input',
        actualizarEstadoBuscadorEquipos
    );

    campo.addEventListener(
        'change',
        actualizarEstadoBuscadorEquipos
    );
});

/*
 * Estado inicial
 */

actualizarEstadoBuscadorEquipos();

    /* ========================================================= */
    /* MOSTRAR EQUIPO SELECCIONADO */
    /* ========================================================= */
    function mostrarEquipoSeleccionado(
        equipo,
        estadoEquipo = null,
        observacionEquipo = '',
        accesoriosOriginales = null,
        accesoriosHistoricos = null
    ) {

        /*
         * Si no se proporciona un estado manual,
         * utilizamos el estado actual del equipo.
         */
        estadoEquipo = normalizarEstado(estadoEquipo || equipo.estado_actual);

        // esEdicion se define una sola vez al inicio del script

        const mensaje =
            document.getElementById('mensaje_sin_equipos');

        if (mensaje) {
            mensaje.remove();
        }

        const indice =
            document.querySelectorAll(
                '.equipo-seleccionado'
            ).length;

        /* =========================================================
           ACCESORIOS DEL EQUIPO
        ========================================================= */

        // Accesorios originales relacionados actualmente con el equipo.
        const originales =
            accesoriosOriginales ??
            equipo.accesorios_originales ??
            equipo.accesorios_equipos ??
            [];

        // Identificar los accesorios que pertenecen originalmente al equipo.
        const idsAccesoriosOriginales = new Set(
            originales.map(accesorio => String(accesorio.id))
        );

        // Accesorios históricos guardados en el préstamo.
        const historicos =
            accesoriosHistoricos ??
            equipo.accesorios_historicos ??
            [];

        // En edición se conservan todos los accesorios históricos.
        // En creación se seleccionan los accesorios originales.
        const accesorios = esEdicion
            ? historicos
            : originales;

        // No descartar registros históricos automáticamente.
        // En creación se limita la selección inicial a tres.
        const accesoriosIniciales = esEdicion
            ? [...accesorios]
            : accesorios.slice(0, 3);

        // IDs de accesorios que ya están seleccionados.
        const idsAccesoriosSeleccionados = new Set(
            accesoriosIniciales.map(accesorio => String(accesorio.id))
        );

        // Accesorios originales que todavía pueden agregarse.
        const originalesDisponibles = originales.filter(
            accesorio =>
                !idsAccesoriosSeleccionados.has(String(accesorio.id))
        );

        // Construir las tarjetas de accesorios seleccionados.
        accesoriosHtml = `
            <div class="accesorios-seleccionados mb-3">
                ${accesoriosIniciales.map(
                    (accesorio, accesorioIndex) => {

                        const estado = normalizarEstado(accesorio.estado);
                        const observacion =
                            String(accesorio.observacion ?? '');

                        // Observación permanente del accesorio: propiedad independiente, solo referencia.
                        const observacionInventario =
                            String(accesorio.observacion_inventario ?? accesorio.observaciones ?? '');
                        const esOriginal = idsAccesoriosOriginales.has(
                            String(accesorio.id)
                        );

                        return `
                            <div class="border rounded p-2 mb-2 accesorio-prestamo bg-light"
                                data-accesorio-id="${escaparHtmlAccesorio(accesorio.id)}"
                                data-tipo="${escaparHtmlAccesorio(accesorio.tipo)}"
                                data-marca="${escaparHtmlAccesorio(accesorio.marca)}"
                                data-modelo="${escaparHtmlAccesorio(accesorio.modelo)}"
                                data-num-serie="${escaparHtmlAccesorio(accesorio.num_serie)}"
                                data-estado="${escaparHtmlAccesorio(estado)}"
                                data-observacion="${escaparHtmlAccesorio(observacion)}"
                                data-es-original="${esOriginal ? 'true' : 'false'}">

                                <input type="hidden"
                                    name="equipos[${indice}][accesorios][${accesorioIndex}][accesorio_equipo_id]"
                                    value="${escaparHtmlAccesorio(accesorio.id)}">

                                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">

                                    <div class="d-flex align-items-center flex-wrap gap-2">

                                        <strong class="small titulo-accesorio">
                                            ACCESORIO ${accesorioIndex + 1} —
                                            ${escaparHtmlAccesorio(accesorio.tipo ?? 'SIN TIPO')}
                                            #${escaparHtmlAccesorio(accesorio.id)}
                                        </strong>

                                        <span class="badge ${esOriginal ? 'bg-primary' : 'bg-secondary'}">
                                            ${esOriginal ? 'ORIGINAL' : 'ALTERNATIVO'}
                                        </span>

                                    </div>

                                    <button type="button"
                                        class="btn btn-outline-danger btn-sm quitar-accesorio">
                                        QUITAR
                                    </button>

                                </div>

                                <div class="small text-muted mb-3">
                                    ${escaparHtmlAccesorio([
                                        accesorio.marca ?? '',
                                        accesorio.num_serie ?? 'S/N'
                                    ].filter(Boolean).join(' | '))}
                                </div>

                                <div class="mb-2">

                                    <label class="form-label small mb-1">ESTADO</label>

                                    ${esEdicion ? `
                                        <select
                                            name="equipos[${indice}][accesorios][${accesorioIndex}][estado]"
                                            class="form-select form-select-sm"
                                            required>
                                            <option value="REGULAR" ${estado === 'REGULAR' ? 'selected' : ''}>REGULAR</option>
                                            <option value="BUENO" ${estado === 'BUENO' ? 'selected' : ''}>BUENO</option>
                                            <option value="MALOGRADO" ${estado === 'MALOGRADO' ? 'selected' : ''}>MALOGRADO</option>
                                        </select>
                                    ` : `
                                        <span class="badge ${
                                            estado === 'BUENO' ? 'bg-success' :
                                            estado === 'REGULAR' ? 'bg-warning text-dark' :
                                            'bg-danger'
                                        }">
                                            ${escaparHtmlAccesorio(estado)}
                                        </span>

                                        <input type="hidden"
                                            name="equipos[${indice}][accesorios][${accesorioIndex}][estado]"
                                            value="${estado}">
                                    `}

                                </div>

                                <div class="mb-1">

                                    <label class="form-label small mb-1">OBSERVACIÓN EN ESTE PRÉSTAMO</label>

                                    <input type="text"
                                        name="equipos[${indice}][accesorios][${accesorioIndex}][observacion]"
                                        class="form-control form-control-sm"
                                        value="${escaparHtmlAccesorio(observacion)}"
                                        placeholder="Observación del accesorio en este préstamo...">

                                    ${observacionInventario.trim() !== '' ? `
                                        <div class="small text-muted mt-1 observacion-inventario-accesorio">
                                            <strong>Observación en inventario (solo referencia):</strong>
                                            ${escaparHtmlAccesorio(observacionInventario)}
                                        </div>
                                    ` : ''}

                                </div>
                            </div>
                        `;
                    }
                ).join('')}
            </div>

            <div class="accesorios-originales-disponibles mb-3">
                ${originales.length > 0 ? `
                    <div class="small fw-semibold mb-2">
                        ACCESORIOS ORIGINALES DEL EQUIPO
                    </div>

                    ${originales.map(accesorio => {
                        const yaSeleccionado = idsAccesoriosSeleccionados.has(
                            String(accesorio.id)
                        );

                        return `
                            <button type="button"
                                class="btn btn-outline-primary btn-sm w-100 text-start mb-1 agregar-accesorio-original"
                                data-accesorio-id="${escaparHtmlAccesorio(accesorio.id)}"
                                data-accesorio='${escaparHtmlAccesorio(JSON.stringify(accesorio))}'>
                                + ${escaparHtmlAccesorio(accesorio.tipo)}
                                ${escaparHtmlAccesorio(accesorio.marca)}
                                ${escaparHtmlAccesorio(accesorio.num_serie)}
                            </button>
                        `;
                    }).join('')}
                ` : ''}
            </div>

            <div class="manual-accesorio-busqueda" data-indice="${indice}">
                <div class="text-muted small mb-2">
                    Puedes agregar accesorios alternativos disponibles.
                    Máximo 3 accesorios por equipo.
                </div>

                <label class="form-label small mb-1">
                    BUSCAR ACCESORIO ALTERNATIVO
                </label>

                <input
                    type="search"
                    class="form-control form-control-sm buscar-accesorio-manual"
                    placeholder="Tipo, marca, modelo, serie o ID..."
                    autocomplete="off">

                <div class="resultados-accesorios-manuales mt-2"
                    style="max-height: 280px; overflow-y: auto;">
                </div>
            </div>

            <button type="button"
                class="btn btn-outline-secondary btn-sm mt-2 mb-3 sin-accesorio-equipo">
                SIN ACCESORIO
            </button>
        `;

        /* =========================================================
           TARJETA DEL EQUIPO
        ========================================================= */

        const identificacionEquipo = [
            equipo.marca ?? '',
            equipo.modelo ?? '',
            equipo.num_serie ?? 'S/N'
        ].filter(Boolean).join(' | ');

        const claseEstadoEquipo = {
            BUENO: 'bg-success',
            REGULAR: 'bg-warning text-dark',
            MALOGRADO: 'bg-danger'
        }[estadoEquipo] || 'bg-secondary';

    const resumenAccesoriosHtml = accesoriosIniciales.length > 0
        ? accesoriosIniciales.map((accesorio, accesorioIndex) => {

            const esOriginal =
                accesorio.equipo_id != null &&
                String(accesorio.equipo_id) === String(equipo.id);

            const estado = normalizarEstado(accesorio.estado);

            const observacion =
                String(accesorio.observacion ?? '');

            // Observación permanente del accesorio: propiedad independiente, solo referencia.
            const observacionInventario =
                String(accesorio.observacion_inventario ?? accesorio.observaciones ?? '');

            const descripcion = [
                accesorio.marca ?? '',
                accesorio.num_serie ?? 'S/N'
            ].filter(Boolean).join(' | ');

            const clasesEstado = {
                BUENO: 'bg-success',
                REGULAR: 'bg-warning text-dark',
                MALOGRADO: 'bg-danger'
            };

            return `
                <div class="mb-3">

                    <div class="d-flex align-items-center flex-wrap gap-2 mb-1">
                        <strong class="small">
                            ACCESORIO ${accesorioIndex + 1} —
                            ${escaparHtmlAccesorio(accesorio.tipo ?? 'SIN TIPO')}
                            #${escaparHtmlAccesorio(accesorio.id)}
                        </strong>

                        <span class="badge ${esOriginal ? 'bg-primary' : 'bg-secondary'}">
                            ${esOriginal ? 'ORIGINAL' : 'ALTERNATIVO'}
                        </span>
                    </div>

                    <div class="small text-muted">
                        ${escaparHtmlAccesorio(descripcion)}
                    </div>

                    <div class="d-flex align-items-center flex-wrap gap-2 mt-1">
                        <span class="badge ${clasesEstado[estado] || 'bg-secondary'}">
                            ${escaparHtmlAccesorio(estado)}
                        </span>

                        ${observacion.trim() !== '' ? `
                            <small class="text-muted">
                                Observación en el préstamo: ${escaparHtmlAccesorio(observacion)}
                            </small>
                        ` : ''}
                    </div>

                </div>
            `;
        }).join('')
        : '<div class="text-muted small">Sin accesorios</div>';

        const equipoHtml = `
            <div
                class="card mb-4 equipo-seleccionado"
                data-equipo-id="${escaparHtmlAccesorio(equipo.id)}"
                data-tipo-equipo="${escaparHtmlAccesorio(equipo.tipo_equipo?.nombre ?? 'SIN TIPO')}"
            >

                <div class="card-header">

                    <div class="d-flex justify-content-between align-items-start gap-2 flex-wrap">

                        <div class="flex-grow-1">

                            <strong class="titulo-equipo">
                                EQUIPO ${indice + 1} —
                                ${escaparHtmlAccesorio(equipo.tipo_equipo?.nombre ?? 'SIN TIPO')}
                                #${escaparHtmlAccesorio(equipo.id)}
                            </strong>

                            <div class="datos-principales-equipo mt-2">

                                <div class="small text-muted mb-1">
                                    ${escaparHtmlAccesorio(identificacionEquipo)}
                                </div>

                                <span class="badge ${claseEstadoEquipo} estado-equipo-badge">
                                    ${escaparHtmlAccesorio(estadoEquipo)}
                                </span>

                            </div>

                        </div>

                        <div class="d-flex gap-2 flex-wrap">

                            <button type="button"
                                class="btn btn-outline-secondary btn-sm btn-ver-menos"
                                style="display: none;">
                                VER MENOS
                            </button>

                            <button type="button"
                                class="btn btn-outline-secondary btn-sm btn-ver-mas">
                                VER MÁS
                            </button>

                            <button type="button"
                                class="btn btn-danger btn-sm quitar-equipo">
                                <i class="bi bi-trash"></i>
                                QUITAR
                            </button>

                        </div>

                    </div>

                </div>

                <div class="card-body py-3">

                    <input type="hidden"
                        name="equipos[${indice}][equipo_id]"
                        value="${escaparHtmlAccesorio(equipo.id)}">

                    <div class="resumen-equipo mb-0">

                        <div class="resumen-accesorios">
                            ${resumenAccesoriosHtml}
                        </div>

                    </div>

                    <div class="detalle-equipo" style="display: none;">

                        <div class="row g-3">

                            <div class="col-md-5 border-end">

                                <div class="mb-3">
                                    <label class="form-label small mb-1">ESTADO</label>

                                    <select
                                        name="equipos[${indice}][estado]"
                                        class="form-select form-select-sm selector-estado-equipo"
                                        required>
                                        <option value="REGULAR" ${estadoEquipo === 'REGULAR' ? 'selected' : ''}>REGULAR</option>
                                        <option value="BUENO" ${estadoEquipo === 'BUENO' ? 'selected' : ''}>BUENO</option>
                                        <option value="MALOGRADO" ${estadoEquipo === 'MALOGRADO' ? 'selected' : ''}>MALOGRADO</option>
                                    </select>
                                </div>

                                <div>
                                    <label class="form-label small mb-1">OBSERVACIÓN DEL EQUIPO EN ESTE PRÉSTAMO</label>

                                    <textarea
                                        name="equipos[${indice}][observacion]"
                                        class="form-control form-control-sm"
                                        rows="3"
                                        placeholder="Escribe la observación del equipo...">${escaparHtmlAccesorio(observacionEquipo)}</textarea>
                                </div>

                            </div>

                            <div class="col-md-7">
                                ${accesoriosHtml}
                            </div>

                        </div>

                    </div>

                </div>

            </div>
        `;

        /* =========================================================
           INSERTAR EQUIPO
        ========================================================= */

        contenedor.insertAdjacentHTML(
            'beforeend',
            equipoHtml
        );

        if (!esEdicion) {
            const cardNueva = contenedor.querySelector('.equipo-seleccionado:last-child');
            if (cardNueva) {
                cardNueva.querySelectorAll('select:not(.selector-estado-equipo)').forEach(function (el) {
                    const hidden = document.createElement('input');
                    hidden.type = 'hidden';
                    hidden.name = el.name;
                    hidden.value = el.value;
                    el.insertAdjacentElement('afterend', hidden);
                    el.disabled = true;
                    el.removeAttribute('name');
                });
                cardNueva.querySelectorAll('input[type="text"]').forEach(function (el) {
                    // La observación del accesorio en ESTE préstamo es un dato que se
                    // registra al crear; el resto de campos de texto sigue bloqueado.
                    if (el.matches('input[name*="[accesorios]"][name$="[observacion]"]')) return;
                    el.readOnly = true;
                });
                /*
                cardNueva.querySelectorAll('textarea').forEach(function (el) {
                    el.readOnly = true;
                });*/
            }
        }

        const tarjetaInsertada =
            contenedor.querySelector('.equipo-seleccionado:last-child');

        if (tarjetaInsertada) {

            actualizarEstadoAccesoriosOriginales(tarjetaInsertada);

            const detalle =
                tarjetaInsertada.querySelector('.detalle-equipo');

            const resumen =
                tarjetaInsertada.querySelector('.resumen-equipo');

            const btnMas =
                tarjetaInsertada.querySelector('.btn-ver-mas');

            const btnMenos =
                tarjetaInsertada.querySelector('.btn-ver-menos');

            // La primera tarjeta aparece expandida.
            const mostrarDetalle = indice === 0;

            if (detalle) {
                detalle.style.display = mostrarDetalle ? 'block' : 'none';
            }

            if (resumen) {
                resumen.style.display = mostrarDetalle ? 'none' : 'block';
            }

            if (btnMas) {
                btnMas.style.display = mostrarDetalle ? 'none' : 'inline-block';
            }

            if (btnMenos) {
                btnMenos.style.display = mostrarDetalle ? 'inline-block' : 'none';
            }
        }

        actualizarEventosQuitarEquipo();
        actualizarEventosVerMasMenos();
        actualizarEstadoBuscadorEquipos();
    }

    /* =========================================================
       ACTUALIZAR DISTINTIVO DE ESTADO DEL EQUIPO
    ========================================================= */

    document.addEventListener('change', function (event) {

        const selector = event.target;

        if (
            !selector.matches(
                'select[name^="equipos["][name$="[estado]"]'
            )
        ) {
            return;
        }

        const tarjeta = selector.closest('.equipo-seleccionado');

        if (!tarjeta) {
            return;
        }

        const distintivo = tarjeta.querySelector('.estado-equipo-badge');

        if (!distintivo) {
            return;
        }

        const estado = normalizarEstado(selector.value);

        const clasesEstado = {
            BUENO: 'bg-success',
            REGULAR: 'bg-warning text-dark',
            MALOGRADO: 'bg-danger'
        };

        distintivo.classList.remove(
            'bg-success',
            'bg-warning',
            'bg-danger',
            'bg-secondary',
            'text-dark'
        );

        distintivo.classList.add(
            ...(clasesEstado[estado] || 'bg-secondary').split(' ')
        );

        distintivo.textContent = estado;

    });

    /* =========================================================
       ACTUALIZAR RESUMEN DE ESTADO Y OBSERVACIÓN DE ACCESORIOS
    ========================================================= */

    function sincronizarResumenAccesorio(event) {

        const campo = event.target;

        const esEstado = campo.matches(
            'select[name*="[accesorios]"][name$="[estado]"]'
        );

        const esObservacion = campo.matches(
            'input[name*="[accesorios]"][name$="[observacion]"]'
        );

        if (!esEstado && !esObservacion) return;

        const tarjetaAccesorio =
            campo.closest('.accesorio-prestamo');

        if (!tarjetaAccesorio) return;

        const tarjetaEquipo =
            campo.closest('.equipo-seleccionado');

        if (!tarjetaEquipo) return;

        if (esEstado) {
            tarjetaAccesorio.dataset.estado =
                normalizarEstado(campo.value);
        }

        if (esObservacion) {
            tarjetaAccesorio.dataset.observacion =
                campo.value;
        }

        actualizarResumenAccesorios(tarjetaEquipo);
    }

    document.addEventListener(
        'change',
        sincronizarResumenAccesorio
    );

    document.addEventListener(
        'input',
        sincronizarResumenAccesorio
    );

    /* =========================================================
       GESTIÓN UNIFICADA DE ACCESORIOS
    ========================================================= */

    const urlBuscarAccesoriosManual =
        @json(route('prestamos.buscarAccesorios'));

    const prestamoIdAccesorios = @json(
        isset($prestamo) && $prestamo->exists
            ? $prestamo->id
            : null
    );

    function escaparHtmlAccesorio(valor) {
        return String(valor ?? '').replace(/[&<>"']/g, function (caracter) {
            return {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            }[caracter];
        });
    }

    /* =========================================================
       ACTUALIZAR ESTADO DE BOTONES DE ACCESORIOS ORIGINALES
    ========================================================= */
    function actualizarEstadoAccesoriosOriginales(tarjetaEquipo) {
        const seleccionados = new Set(
            Array.from(
                tarjetaEquipo.querySelectorAll(
                    '.accesorios-seleccionados .accesorio-prestamo'
                )
            ).map(accesorio => accesorio.dataset.accesorioId)
        );

        tarjetaEquipo.querySelectorAll(
            '.agregar-accesorio-original'
        ).forEach(function (boton) {
            const yaSeleccionado = seleccionados.has(
                boton.dataset.accesorioId
            );

            boton.disabled = yaSeleccionado;
            boton.classList.toggle(
                'btn-outline-primary',
                !yaSeleccionado
            );
            boton.classList.toggle(
                'btn-success',
                yaSeleccionado
            );

            const accesorio = JSON.parse(boton.dataset.accesorio);

            boton.textContent = [
                yaSeleccionado ? '✓ AGREGADO' : '+ AGREGAR',
                accesorio.tipo,
                accesorio.marca,
                accesorio.num_serie
            ].filter(Boolean).join(' | ');
        });
    }

    /* =========================================================
       ACTUALIZAR RESUMEN DE ACCESORIOS
    ========================================================= */

    function actualizarResumenAccesorios(tarjetaEquipo) {

        const resumen = tarjetaEquipo.querySelector(
            '.resumen-accesorios'
        );

        if (!resumen) return;

        const accesorios = tarjetaEquipo.querySelectorAll(
            '.accesorios-seleccionados .accesorio-prestamo'
        );

        if (accesorios.length === 0) {
            resumen.innerHTML =
                '<div class="text-muted small">Sin accesorios</div>';

            return;
        }

        resumen.innerHTML = '';

        accesorios.forEach(function (accesorio, indice) {

            const id = accesorio.dataset.accesorioId || '?';
            const tipo = accesorio.dataset.tipo || 'SIN TIPO';
            const marca = accesorio.dataset.marca || '';
            const numSerie = accesorio.dataset.numSerie || 'S/N';

            const estado = normalizarEstado(
                accesorio.dataset.estado || 'REGULAR'
            );

            const observacion =
                accesorio.dataset.observacion || '';

            const esOriginal =
                accesorio.dataset.esOriginal === 'true';

            const contenedor = document.createElement('div');
            contenedor.className = 'mb-3';

            // Primera línea: número, tipo, ID y clasificación.
            const encabezado = document.createElement('div');
            encabezado.className =
                'd-flex align-items-center flex-wrap gap-2 mb-1';

            const titulo = document.createElement('strong');
            titulo.className = 'small';

            titulo.textContent =
                `ACCESORIO ${indice + 1} — ${tipo} #${id}`;

            const distintivo = document.createElement('span');
            distintivo.className =
                `badge ${esOriginal ? 'bg-primary' : 'bg-secondary'}`;

            distintivo.textContent =
                esOriginal ? 'ORIGINAL' : 'ALTERNATIVO';

            encabezado.appendChild(titulo);
            encabezado.appendChild(distintivo);

            // Segunda línea: marca y número de serie.
            const descripcion = document.createElement('div');
            descripcion.className = 'small text-muted';

            descripcion.textContent =
                [marca, numSerie].filter(Boolean).join(' | ');

            // Tercera línea: estado.
            const lineaEstado = document.createElement('div');
            lineaEstado.className =
                'd-flex align-items-center flex-wrap gap-2 mt-1';

            const clasesEstado = {
                BUENO: 'bg-success',
                REGULAR: 'bg-warning text-dark',
                MALOGRADO: 'bg-danger'
            };

            const distintivoEstado = document.createElement('span');
            distintivoEstado.className =
                `badge ${clasesEstado[estado] || 'bg-secondary'}`;

            distintivoEstado.textContent = estado;

            lineaEstado.appendChild(distintivoEstado);

            // Observación, solamente cuando existe.
            if (observacion.trim() !== '') {

                const textoObservacion = document.createElement('small');
                textoObservacion.className = 'text-muted';

                textoObservacion.textContent =
                    `Observación en el préstamo: ${observacion}`;

                lineaEstado.appendChild(textoObservacion);
            }

            contenedor.appendChild(encabezado);
            contenedor.appendChild(descripcion);
            contenedor.appendChild(lineaEstado);

            resumen.appendChild(contenedor);

        });

    }

    /* =========================================================
       RENUMERAR ACCESORIOS DE UN EQUIPO
    ========================================================= */

    function renumerarAccesorios(tarjetaEquipo) {

        const indiceEquipo = Array.from(
            document.querySelectorAll('.equipo-seleccionado')
        ).indexOf(tarjetaEquipo);

        if (indiceEquipo < 0) return;

        const accesorios =
            tarjetaEquipo.querySelectorAll(
                '.accesorios-seleccionados .accesorio-prestamo'
            );

        accesorios.forEach(function (accesorio, indice) {

            const titulo =
                accesorio.querySelector('.titulo-accesorio');

            if (titulo) {

                const tipo =
                    accesorio.dataset.tipo || 'SIN TIPO';

                const id =
                    accesorio.dataset.accesorioId || '?';

                titulo.textContent =
                    `ACCESORIO ${indice + 1} — ${tipo} #${id}`;
            }

            accesorio.querySelectorAll('[name]').forEach(function (campo) {

                campo.name = campo.name.replace(
                    /^equipos\[\d+\]\[accesorios\]\[\d+\]/,
                    `equipos[${indiceEquipo}][accesorios][${indice}]`
                );

            });

        });

        const buscador =
            tarjetaEquipo.querySelector('.manual-accesorio-busqueda');

        if (buscador) {
            buscador.dataset.indice = indiceEquipo;
        }

        actualizarResumenAccesorios(tarjetaEquipo);
    }

    /* =========================================================
       AGREGAR ACCESORIO ORIGINAL O ALTERNATIVO
    ========================================================= */

    function agregarAccesorio(tarjetaEquipo, accesorio, esAccesorioOriginal = false) {

        if (!tarjetaEquipo || !accesorio || !accesorio.id) {
            return;
        }

        const zonaSeleccionados =
            tarjetaEquipo.querySelector('.accesorios-seleccionados');

        if (!zonaSeleccionados) return;

        const cantidadActual =
            zonaSeleccionados.querySelectorAll(
                '.accesorio-prestamo'
            ).length;

        if (cantidadActual >= 3) {
            mostrarToast(
                'No puede seleccionar más de tres accesorios por equipo.',
                'danger'
            );

            return;
        }

        const idAccesorio = String(accesorio.id);

        // Evitar duplicados dentro de todo el préstamo.
        const duplicado = Array.from(
            document.querySelectorAll(
                '.accesorios-seleccionados .accesorio-prestamo'
            )
        ).some(function (elemento) {
            return elemento.dataset.accesorioId === idAccesorio;
        });

        if (duplicado) {
            mostrarToast(
                'Este accesorio ya está seleccionado en el préstamo.',
                'danger'
            );

            return;
        }

        const estado = normalizarEstado(accesorio.estado);

        const observacion =
            String(accesorio.observacion ?? '');

        // Observación permanente del accesorio: propiedad independiente, solo referencia.
        const observacionInventario =
            String(accesorio.observacion_inventario ?? accesorio.observaciones ?? '');

        const esOriginal = esAccesorioOriginal;

        const indiceEquipo = Array.from(
            document.querySelectorAll('.equipo-seleccionado')
        ).indexOf(tarjetaEquipo);

        if (indiceEquipo < 0) return;

        const indiceAccesorio = cantidadActual;

        const nombreBase =
            `equipos[${indiceEquipo}][accesorios][${indiceAccesorio}]`;

        const accesorioHtml = `
            <div class="border rounded p-2 mb-2 accesorio-prestamo bg-light"
                data-accesorio-id="${escaparHtmlAccesorio(idAccesorio)}"
                data-tipo="${escaparHtmlAccesorio(accesorio.tipo)}"
                data-marca="${escaparHtmlAccesorio(accesorio.marca)}"
                data-modelo="${escaparHtmlAccesorio(accesorio.modelo)}"
                data-num-serie="${escaparHtmlAccesorio(accesorio.num_serie)}"
                data-estado="${escaparHtmlAccesorio(estado)}"
                data-observacion="${escaparHtmlAccesorio(observacion)}"
                data-es-original="${esOriginal ? 'true' : 'false'}">

                <input type="hidden"
                    name="${nombreBase}[accesorio_equipo_id]"
                    value="${escaparHtmlAccesorio(idAccesorio)}">

                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">

                    <div class="d-flex align-items-center flex-wrap gap-2">

                        <strong class="small titulo-accesorio">
                            ACCESORIO ${indiceAccesorio + 1} —
                            ${escaparHtmlAccesorio(accesorio.tipo ?? 'SIN TIPO')}
                            #${escaparHtmlAccesorio(idAccesorio)}
                        </strong>

                        <span class="badge ${esOriginal ? 'bg-primary' : 'bg-secondary'}">
                            ${esOriginal ? 'ORIGINAL' : 'ALTERNATIVO'}
                        </span>

                    </div>

                    <button type="button"
                        class="btn btn-outline-danger btn-sm quitar-accesorio">
                        QUITAR
                    </button>

                </div>

                <div class="small text-muted mb-3">
                    ${escaparHtmlAccesorio([
                        accesorio.marca ?? '',
                        accesorio.num_serie ?? 'S/N'
                    ].filter(Boolean).join(' | '))}
                </div>

                <div class="mb-2">

                    <label class="form-label small mb-1">ESTADO</label>

                    ${esEdicion ? `
                        <select
                            name="${nombreBase}[estado]"
                            class="form-select form-select-sm"
                            required>
                            <option value="REGULAR" ${estado === 'REGULAR' ? 'selected' : ''}>REGULAR</option>
                            <option value="BUENO" ${estado === 'BUENO' ? 'selected' : ''}>BUENO</option>
                            <option value="MALOGRADO" ${estado === 'MALOGRADO' ? 'selected' : ''}>MALOGRADO</option>
                        </select>
                    ` : `
                        <span class="badge ${
                            estado === 'BUENO' ? 'bg-success' :
                            estado === 'REGULAR' ? 'bg-warning text-dark' :
                            'bg-danger'
                        }">
                            ${escaparHtmlAccesorio(estado)}
                        </span>

                        <input type="hidden"
                            name="${nombreBase}[estado]"
                            value="${estado}">
                    `}

                </div>

                <div class="mb-1">

                    <label class="form-label small mb-1">OBSERVACIÓN EN ESTE PRÉSTAMO</label>

                    <input type="text"
                        name="${nombreBase}[observacion]"
                        class="form-control form-control-sm"
                        value="${escaparHtmlAccesorio(observacion)}"
                        placeholder="Observación del accesorio en este préstamo...">

                    ${observacionInventario.trim() !== '' ? `
                        <div class="small text-muted mt-1 observacion-inventario-accesorio">
                            <strong>Observación en inventario (solo referencia):</strong>
                            ${escaparHtmlAccesorio(observacionInventario)}
                        </div>
                    ` : ''}

                </div>

            </div>
        `;

        zonaSeleccionados.insertAdjacentHTML(
            'beforeend',
            accesorioHtml
        );

        // Ocultar el botón original si corresponde.
        actualizarEstadoAccesoriosOriginales(tarjetaEquipo);

        renumerarAccesorios(tarjetaEquipo);

        mostrarToast(
            'Accesorio agregado correctamente.',
            'success'
        );
    }

    /* =========================================================
       AGREGAR ACCESORIOS ORIGINALES
    ========================================================= */

    document.addEventListener('click', function (event) {

        const boton = event.target.closest(
            '.agregar-accesorio-original'
        );

        if (!boton) return;

        event.preventDefault();

        const tarjetaEquipo =
            boton.closest('.equipo-seleccionado');

        if (!tarjetaEquipo) return;

        try {

            const accesorio = JSON.parse(
                boton.dataset.accesorio
            );

            agregarAccesorio(
                tarjetaEquipo,
                accesorio,
                true
            );

        } catch (error) {

            mostrarToast(
                'No se pudo recuperar la información del accesorio.',
                'danger'
            );

        }

    });

    /* =========================================================
       QUITAR ACCESORIOS SELECCIONADOS
    ========================================================= */

    document.addEventListener('click', async function (event) {

        const boton = event.target.closest('.quitar-accesorio');

        if (!boton) return;

        event.preventDefault();

        const tarjetaEquipo =
            boton.closest('.equipo-seleccionado');

        const tarjetaAccesorio =
            boton.closest('.accesorio-prestamo');

        if (!tarjetaEquipo || !tarjetaAccesorio) return;

        const idAccesorio =
            tarjetaAccesorio.dataset.accesorioId || '?';

        const tipoAccesorio =
            tarjetaAccesorio.dataset.tipo || 'ACCESORIO';

        const resultado = await Swal.fire({
            title: '¿RETIRAR ACCESORIO?',
            text: `¿Deseas quitar ${tipoAccesorio} #${idAccesorio} de este préstamo?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'SÍ, QUITAR',
            cancelButtonText: 'CANCELAR',
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            reverseButtons: true
        });

        if (!resultado.isConfirmed) return;

        tarjetaAccesorio.remove();

        // Volver a mostrar el botón del accesorio original.
        actualizarEstadoAccesoriosOriginales(tarjetaEquipo);

        renumerarAccesorios(tarjetaEquipo);

        mostrarToast(
            'Accesorio retirado del préstamo.',
            'success'
        );

    });

    /* =========================================================
    LIMPIAR ACCESORIOS DE UN EQUIPO
    ========================================================= */

    document.addEventListener('click', function (event) {

        const boton = event.target.closest('.sin-accesorio-equipo');

        if (!boton) return;

        event.preventDefault();

        const tarjetaEquipo = boton.closest('.equipo-seleccionado');

        if (!tarjetaEquipo) return;

        const zonaSeleccionados =
            tarjetaEquipo.querySelector('.accesorios-seleccionados');

        if (!zonaSeleccionados) return;

        const accesorios = zonaSeleccionados.querySelectorAll(
            '.accesorio-prestamo'
        );

        if (accesorios.length === 0) {
            mostrarToast('Este equipo ya no tiene accesorios seleccionados.', 'info');
            return;
        }

        function limpiarAccesorios() {
            zonaSeleccionados.querySelectorAll('.accesorio-prestamo')
                .forEach(accesorio => accesorio.remove());

            actualizarEstadoAccesoriosOriginales(tarjetaEquipo);
            renumerarAccesorios(tarjetaEquipo);

            const campoBusqueda =
                tarjetaEquipo.querySelector('.buscar-accesorio-manual');

            const resultados =
                tarjetaEquipo.querySelector('.resultados-accesorios-manuales');

            if (campoBusqueda) campoBusqueda.value = '';
            if (resultados) resultados.innerHTML = '';

            mostrarToast('Se quitaron todos los accesorios de este equipo.', 'success');
        }

        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: 'warning',
                title: '¿Dejar el equipo sin accesorios?',
                text: 'Se quitarán todos los accesorios seleccionados de esta tarjeta.',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Sí, quitar todos',
                cancelButtonText: 'Cancelar',
                reverseButtons: true
            }).then(function (resultado) {
                if (resultado.isConfirmed) {
                    limpiarAccesorios();
                }
            });
        } else if (confirm('¿Quitar todos los accesorios de este equipo?')) {
            limpiarAccesorios();
        }
    });

    /* =========================================================
       BÚSQUEDA DE ACCESORIOS ALTERNATIVOS
    ========================================================= */

    document.addEventListener('input', async function (event) {

        const campo = event.target.closest(
            '.buscar-accesorio-manual'
        );

        if (!campo) return;

        const contenedorBusqueda =
            campo.closest('.manual-accesorio-busqueda');

        const tarjetaEquipo =
            campo.closest('.equipo-seleccionado');

        const resultados =
            contenedorBusqueda?.querySelector(
                '.resultados-accesorios-manuales'
            );

        if (!resultados || !tarjetaEquipo) return;

        const termino = campo.value.trim();

        resultados.innerHTML = '';

        if (termino.length === 0) return;

        resultados.innerHTML = `
            <div class="text-muted small">
                Buscando accesorios...
            </div>
        `;

        try {

            const parametros = new URLSearchParams({
                buscar: termino
            });

            if (prestamoIdAccesorios !== null) {
                parametros.append(
                    'prestamo_id',
                    prestamoIdAccesorios
                );
            }

            const respuesta = await fetch(
                `${urlBuscarAccesoriosManual}?${parametros.toString()}`,
                {
                    headers: {
                        'Accept': 'application/json'
                    }
                }
            );

            if (!respuesta.ok) {
                throw new Error('Error en la búsqueda.');
            }

            const accesoriosEncontrados = await respuesta.json();

            // Evitar mostrar respuestas antiguas.
            if (campo.value.trim() !== termino) return;

            // IDs seleccionados en cualquier equipo del préstamo.
            const idsSeleccionados = new Set(
                Array.from(
                    document.querySelectorAll(
                        '.accesorios-seleccionados .accesorio-prestamo'
                    )
                ).map(elemento => elemento.dataset.accesorioId)
            );

            // Ocultar accesorios que ya están seleccionados.
            const accesorios = accesoriosEncontrados.filter(
                accesorio => !idsSeleccionados.has(String(accesorio.id))
            );

            resultados.innerHTML = '';

            if (!accesorios.length) {

                resultados.innerHTML = `
                    <div class="text-muted small">
                        No se encontraron accesorios disponibles.
                    </div>
                `;

                return;
            }

            accesorios.forEach(function (accesorio) {

                const boton = document.createElement('button');

                boton.type = 'button';
                boton.className =
                    'btn btn-outline-secondary btn-sm w-100 text-start mb-1';

                boton.textContent = [
                    `ID: ${accesorio.id}`,
                    accesorio.tipo,
                    accesorio.marca,
                    accesorio.modelo,
                    accesorio.num_serie
                        ? `Serie: ${accesorio.num_serie}`
                        : ''
                ].filter(Boolean).join(' | ');

                boton.addEventListener('click', function () {

                    agregarAccesorio(
                        tarjetaEquipo,
                        accesorio
                    );

                    campo.value = '';
                    resultados.innerHTML = '';
                    campo.focus();

                });

                resultados.appendChild(boton);

            });

        } catch (error) {

            resultados.innerHTML = `
                <div class="text-danger small">
                    No se pudo buscar accesorios. Intenta nuevamente.
                </div>
            `;

        }

    });

    function actualizarEventosVerMasMenos() {
        document.querySelectorAll('.equipo-seleccionado').forEach(function (card) {
            const btnMas = card.querySelector('.btn-ver-mas');
            const btnMenos = card.querySelector('.btn-ver-menos');
            const detalle = card.querySelector('.detalle-equipo');
            const resumen = card.querySelector('.resumen-equipo');

            if (btnMenos) {
                btnMenos.onclick = function () {
                    if (detalle) detalle.style.display = 'none';
                    if (resumen) resumen.style.display = 'block';
                    btnMenos.style.display = 'none';
                    if (btnMas) btnMas.style.display = 'inline-block';
                };
            }

            if (btnMas) {
                btnMas.onclick = function () {

                    // Cerrar todas las demás tarjetas.
                    document.querySelectorAll('.equipo-seleccionado').forEach(function (otraCard) {

                        if (otraCard === card) {
                            return;
                        }

                        const otroDetalle =
                            otraCard.querySelector('.detalle-equipo');

                        const otroResumen =
                            otraCard.querySelector('.resumen-equipo');

                        const otroBtnMas =
                            otraCard.querySelector('.btn-ver-mas');

                        const otroBtnMenos =
                            otraCard.querySelector('.btn-ver-menos');

                        if (otroDetalle) otroDetalle.style.display = 'none';
                        if (otroResumen) otroResumen.style.display = 'block';
                        if (otroBtnMas) otroBtnMas.style.display = 'inline-block';
                        if (otroBtnMenos) otroBtnMenos.style.display = 'none';
                    });

                    // Abrir la tarjeta seleccionada.
                    if (detalle) detalle.style.display = 'block';
                    if (resumen) resumen.style.display = 'none';
                    btnMas.style.display = 'none';

                    if (btnMenos) {
                        btnMenos.style.display = 'inline-block';
                    }
                };
            }
        });
    }

    /* ========================================================= */
    /* QUITAR EQUIPO */
    /* ========================================================= */

    function actualizarEventosQuitarEquipo() {

        document
            .querySelectorAll('.quitar-equipo')
            .forEach(boton => {

                boton.onclick = function () {
    const equipo = this.closest('.equipo-seleccionado');
    if (!equipo) return;

    function quitar() {
        const equipoId = equipo.dataset.equipoId;
        equiposSeleccionados.delete(String(equipoId));
        equipo.remove();
        mostrarToast('Equipo eliminado', 'danger');
        renumerarEquipos();
        actualizarEstadoBuscadorEquipos();

        const equipos = document.querySelectorAll('.equipo-seleccionado');
        if (equipos.length === 0) {
            contenedor.innerHTML = `
                <div id="mensaje_sin_equipos" class="text-center text-muted py-3">
                    No hay equipos seleccionados.
                </div>`;
            if (wrapBtnAgregarEquipo) wrapBtnAgregarEquipo.style.display = 'none';
            if (panelBusquedaEquipos) panelBusquedaEquipos.style.display = 'block';
            actualizarEstadoBuscadorEquipos();
        }
    }

    if (typeof Swal !== 'undefined') {
        Swal.fire({
            icon: 'warning',
            title: '¿Quitar equipo?',
            text: 'Se quitará del préstamo.',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Sí, quitar',
            cancelButtonText: 'Cancelar',
            reverseButtons: true
        }).then(function (r) {
            if (r.isConfirmed) quitar();
        });
    } else if (confirm('¿Quitar equipo?')) {
        quitar();
    }
};

            });

    }

    /* ========================================================= */
    /* RENUMERAR EQUIPOS */
    /* ========================================================= */

    function renumerarEquipos() {

        const equipos =
            document.querySelectorAll(
                '.equipo-seleccionado'
            );

        equipos.forEach(
            (equipo, indice) => {

                const titulo =
                    equipo.querySelector(
                        '.titulo-equipo'
                    );

                if (titulo) {

                    const tipo =
                        equipo.dataset.tipoEquipo || 'SIN TIPO';

                    const id =
                        equipo.dataset.equipoId || '?';

                    titulo.textContent =
                        `EQUIPO ${indice + 1} — ${tipo} #${id}`;

                }

                equipo
                    .querySelectorAll('[name]')
                    .forEach(campo => {

                        const nombreActual =
                            campo.getAttribute(
                                'name'
                            );

                        const nombreNuevo =
                            nombreActual.replace(
                                /^equipos\[\d+\]/,
                                `equipos[${indice}]`
                            );

                        campo.setAttribute(
                            'name',
                            nombreNuevo
                        );

                    });

                    // Actualizar índices de accesorios y resumen.
                    renumerarAccesorios(equipo);
            }
        );

    }

    /* ========================================================= */
    /* CARGAR EQUIPOS EXISTENTES EN EDICIÓN */
    /* ========================================================= */

if (
    Array.isArray(prestamosExistentes)
    &&
    prestamosExistentes.length > 0
) {
    prestamosExistentes.forEach(prestamoEquipo => {
        const equipo = prestamoEquipo.equipo;

        if (!equipo || !equipo.id) {
            return;
        }

        equiposSeleccionados.add(String(equipo.id));

        // Recuperar los accesorios originales del equipo.
        const accesoriosOriginales =
            equipo.accesorios_originales ?? [];

        // Recuperar los accesorios históricos del préstamo.
        const accesoriosHistoricos =
            equipo.accesorios_historicos ?? [];

        mostrarEquipoSeleccionado(
            equipo,
            prestamoEquipo.estado ?? 'REGULAR',
            prestamoEquipo.observacion ?? '',
            accesoriosOriginales,
            accesoriosHistoricos
        );

    });

    ocultarCamposBusqueda();
}

    const erroresServidor = @json($errors->toArray());
    const mapaCampos = {
        docente_id: 'buscar_docente',
        cargo: 'cargo',
        fecha: 'fecha',
        hora_inicio: 'hora_inicio_texto',
        hora_fin: 'hora_fin_texto',
        equipos: 'error_equipos_parte2'
    };

    const primerError = Object.keys(erroresServidor)[0];
    if (primerError) {
        const mensaje = erroresServidor[primerError][0];
        if (primerError === 'equipos' || primerError.startsWith('equipos.')) {
            const caja = document.getElementById('error_equipos_parte2');
            if (caja) {
                caja.style.display = 'block';
                caja.textContent = mensaje;
            }
            mostrarToast(mensaje, 'danger');
            const ancla = document.getElementById('panel_busqueda_equipos');
            if (ancla) {
                ancla.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        } else {
            const idCampo = mapaCampos[primerError] || primerError.split('.')[0];
            const campo = document.getElementById(idCampo);
            mostrarErrorCampo(campo, mensaje);
        }
    }

});
</script>
<style>
    #card_parte1_prestamo,
    #card_parte1_prestamo .card-body,
    #card_parte1_prestamo .row,
    #card_parte1_prestamo .col-md-6 {
        overflow: visible !important;
    }

    #resultados_docentes {
        position: absolute !important;
        top: 100%;
        left: 0;
        width: 100%;
        max-height: 360px;
        overflow-y: auto;
        z-index: 2000 !important;
        background: white;
    }

    .seccion-bloqueada {
        opacity: 0.55;
        pointer-events: none;
    }</style>