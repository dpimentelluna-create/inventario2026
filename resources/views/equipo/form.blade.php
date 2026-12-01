@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="row padding-1 p-1">

{{-- ===================================================== --}}
{{-- PARTE 1 — DATOS DEL EQUIPO --}}
{{-- ===================================================== --}}

<div class="col-12">

    <div class="card mb-4">

        <div class="card-header encabezado-verde">
            <h5 class="mb-0">
                <i class="bi bi-pc-display"></i>
                PARTE 1 — DATOS DEL EQUIPO
            </h5>
        </div>

        <div class="card-body">

            <div class="row">

                {{-- TIPO DE EQUIPO --}}

                <div class="col-12 col-lg-6 mb-3">

                    <label for="buscar_tipo_equipo" class="form-label">
                        TIPO DE EQUIPO
                        <span class="text-danger">*</span>
                    </label>

                    {{-- ID REAL --}}
                    <input
                        type="hidden"
                        name="tipo_equipo_id"
                        id="tipo_equipo_id"
                        value="{{ old('tipo_equipo_id', $equipo->tipo_equipo_id ?? '') }}"
                    >

                    {{-- BUSCADOR --}}
                    <div class="position-relative">

                        <input
                            type="text"
                            id="buscar_tipo_equipo"
                            class="form-control campo-mayusculas @error('tipo_equipo_id') is-invalid @enderror"
                            placeholder="ESCRIBA O SELECCIONE..."
                            autocomplete="off"
                            value="{{ old('buscar_tipo_equipo', $equipo->tipoEquipo->nombre ?? '') }}"
                            required
                        >

                        {{-- RESULTADOS --}}
                        <div
                            id="lista_tipos_equipo"
                            class="position-absolute w-100 bg-success-subtle border rounded shadow-sm"
                            style="
                                display: none;
                                z-index: 1050;
                                max-height: 220px;
                                overflow-y: auto;
                            "
                        ></div>

                    </div>

                    {{-- NUEVO TIPO --}}
                    <div
                        id="wrap_nuevo_tipo_equipo"
                        class="mt-2"
                        style="display: none;"
                    >

                        <label for="nuevo_tipo_equipo" class="form-label">
                            ESPECIFIQUE EL TIPO
                        </label>

                        <input
                            type="text"
                            name="nuevo_tipo_equipo"
                            id="nuevo_tipo_equipo"
                            class="form-control campo-mayusculas"
                            placeholder="EJ. PROYECTOR"
                            value="{{ old('nuevo_tipo_equipo') }}"
                            maxlength="100"
                        >

                    </div>

                    @error('tipo_equipo_id')
                        <div class="invalid-feedback d-block">
                            <strong>{{ $message }}</strong>
                        </div>
                    @enderror

                </div>

                {{-- NÚMERO DE SERIE --}}

                <div class="col-12 col-lg-6 mb-3">

                    <label for="num_serie" class="form-label">
                        NÚMERO DE SERIE
                        <span class="text-danger">*</span>
                    </label>

                    <input
                        type="text"
                        name="num_serie"
                        id="num_serie"
                        class="form-control campo-mayusculas @error('num_serie') is-invalid @enderror"
                        value="{{ old('num_serie', $equipo->num_serie ?? '') }}"
                        placeholder="INGRESE EL NÚMERO DE SERIE"
                    >

                    @error('num_serie')
                        <div class="invalid-feedback">
                            <strong>{{ $message }}</strong>
                        </div>
                    @enderror

                </div>

                {{-- MARCA --}}

                <div class="col-12 col-lg-6 mb-3">

                    <label for="marca" class="form-label">
                        MARCA
                        <span class="text-danger">*</span>
                    </label>

                    <input
                        type="text"
                        name="marca"
                        id="marca"
                        class="form-control campo-mayusculas @error('marca') is-invalid @enderror"
                        value="{{ old('marca', $equipo->marca ?? '') }}"
                        placeholder="INGRESE LA MARCA"
                    >

                    @error('marca')
                        <div class="invalid-feedback">
                            <strong>{{ $message }}</strong>
                        </div>
                    @enderror

                </div>

                {{-- MODELO --}}

                <div class="col-12 col-lg-6 mb-3">

                    <label for="modelo" class="form-label">
                        MODELO
                        <span class="text-danger">*</span>
                    </label>

                    <input
                        type="text"
                        name="modelo"
                        id="modelo"
                        class="form-control campo-mayusculas @error('modelo') is-invalid @enderror"
                        value="{{ old('modelo', $equipo->modelo ?? '') }}"
                        placeholder="INGRESE EL MODELO"
                    >

                    @error('modelo')
                        <div class="invalid-feedback">
                            <strong>{{ $message }}</strong>
                        </div>
                    @enderror

                </div>

                {{-- UBICACIÓN --}}

                <div class="col-12 col-lg-6 mb-3">

                    <label for="ubicacion_id" class="form-label">
                        UBICACIÓN
                        <span class="text-danger">*</span>
                    </label>

                    <select
                        name="ubicacion_id"
                        id="ubicacion_id"
                        class="form-select @error('ubicacion_id') is-invalid @enderror"
                        required
                    >

                        <option value="">
                            -- SELECCIONE UNA UBICACIÓN --
                        </option>

                        @foreach($ubicacione as $id => $nombre)

                            <option
                                value="{{ $id }}"
                                {{ old('ubicacion_id', $equipo->ubicacion_id ?? '') == $id ? 'selected' : '' }}
                            >
                                {{ strtoupper($nombre) }}
                            </option>

                        @endforeach

                    </select>

                    @error('ubicacion_id')
                        <div class="invalid-feedback">
                            <strong>{{ $message }}</strong>
                        </div>
                    @enderror

                </div>

                {{-- FECHA DE REGISTRO --}}

                <div class="col-12 col-lg-6 mb-3">

                    <label for="fecha_registro" class="form-label">
                        FECHA DE REGISTRO
                        <span class="text-danger">*</span>
                    </label>

                    <div class="input-group">

                        <input
                            type="date"
                            name="fecha_registro"
                            id="fecha_registro"
                            class="form-control @error('fecha_registro') is-invalid @enderror"
                            value="{{ old(
    'fecha_registro',
    $equipo->fecha_registro
    ? \Carbon\Carbon::parse($equipo->fecha_registro)->format('Y-m-d')
    : now()->format('Y-m-d')
) }}"
                            required
                        >

                        <button type="button" id="btn_fecha_hoy" class="btn btn-outline-secondary">
                            HOY
                        </button>

                    </div>

                    @error('fecha_registro')
                        <div class="invalid-feedback d-block">
                            <strong>{{ $message }}</strong>
                        </div>
                    @enderror

                </div>

            </div>

        </div>

    </div>

    {{-- ===================================================== --}}
    {{-- PARTE 2 — ESPECIFICACIONES --}}
    {{-- ===================================================== --}}

    <div class="card mb-4">

        <div class="card-header encabezado-verde">

            <h5 class="mb-0">
                <i class="bi bi-cpu"></i>
                PARTE 2 — ESPECIFICACIONES
            </h5>

        </div>

        <div class="card-body">

            {{-- AVISO: PARTE 1 INCOMPLETA --}}
            <div
                id="bloqueo-parte2"
                class="alert alert-warning py-2 px-3 small mb-3"
                style="display: none;"
            >
                <i class="bi bi-lock-fill"></i>
                COMPLETE LA UBICACIÓN Y LA FECHA DE REGISTRO EN LA PARTE 1 PARA CONTINUAR.
            </div>

            {{-- MENSAJE INICIAL --}}
            <div
                id="mensaje-especificaciones"
                class="text-muted"
            >
                <i class="bi bi-info-circle"></i>
                SELECCIONE PRIMERO EL TIPO DE EQUIPO PARA INGRESAR SUS ESPECIFICACIONES.
            </div>

            {{-- ===================================================== --}}
            {{-- ESPECIFICACIONES PARA LAPTOP --}}
            {{-- ===================================================== --}}

            <div
                id="especificaciones-laptop"
                style="display: none;"
            >

                <h6 class="fw-bold text-success mb-3 text-wrap">
                    <i class="bi bi-laptop"></i>
                    ESPECIFICACIONES DE LAPTOP
                </h6>

                <div class="row">

                    {{-- PROCESADOR --}}
                    <div class="col-md-6 mb-3">

                        <label for="procesador" class="form-label">
                            PROCESADOR
                            <span class="text-danger">*</span>
                        </label>

                        <input
                            type="text"
                            name="procesador"
                            id="procesador"
                            class="form-control campo-mayusculas"
                            placeholder="EJ. INTEL CORE I5"
                            value="{{ old('procesador', $equipo->especificacionesLaptops?->procesador ?? '') }}"
                        >

                    </div>

                    {{-- RAM --}}
                    <div class="col-md-6 mb-3">

                        <label for="ram" class="form-label">
                            MEMORIA RAM
                            <span class="text-danger">*</span>
                        </label>

                        <input
                            type="text"
                            name="ram"
                            id="ram"
                            class="form-control campo-mayusculas"
                            placeholder="EJ. 8GB DDR4"
                            value="{{ old('ram', $equipo->especificacionesLaptops?->ram ?? '') }}"
                        >

                    </div>

                    {{-- DISCO DURO --}}
                    <div class="col-md-6 mb-3">

                        <label for="disco_duro" class="form-label">
                            DISCO DURO
                            <span class="text-danger">*</span>
                        </label>

                        <input
                            type="text"
                            name="disco_duro"
                            id="disco_duro"
                            class="form-control campo-mayusculas"
                            placeholder="EJ. SSD 512GB"
                            value="{{ old('disco_duro', $equipo->especificacionesLaptops?->disco_duro ?? '') }}"
                        >

                    </div>


{{-- SISTEMA OPERATIVO --}}
<div class="col-md-6 mb-3">

    <label for="sistema_operativo" class="form-label">
        SISTEMA OPERATIVO
    </label>

    <input
        type="text"
        name="sistema_operativo"
        id="sistema_operativo"
        class="form-control campo-mayusculas"
        placeholder="EJ. WINDOWS 11 PRO"
        maxlength="100"
        value="{{ old('sistema_operativo', $equipo->especificacionesLaptops?->sistema_operativo ?? '') }}"
    >

</div>

                    {{-- COLOR --}}
                    <div class="col-md-6 mb-3">

                        <label for="color_laptop" class="form-label">
                            COLOR
                        </label>

                        <input
                            type="text"
                            name="color_laptop"
                            id="color_laptop"
                            class="form-control campo-mayusculas"
                            placeholder="EJ. NEGRO"
                            value="{{ old('color_laptop', $equipo->especificacionesLaptops?->color ?? '') }}"
                        >

                    </div>

                    {{-- ESTADO --}}
                    <div class="col-md-6 mb-3">

                        <label for="estado_laptop" class="form-label">
                            ESTADO
                            <span class="text-danger">*</span>
                        </label>

                        <select
                            name="estado_laptop"
                            id="estado_laptop"
                            class="form-select"
                        >

                            <option
                                value="REGULAR"
                                {{ old('estado_laptop', $equipo->especificacionesLaptops?->estado ?? 'REGULAR') === 'REGULAR' ? 'selected' : '' }}
                            >
                                REGULAR
                            </option>

                            <option
                                value="BUENO"
                                {{ old('estado_laptop', $equipo->especificacionesLaptops?->estado ?? '') === 'BUENO' ? 'selected' : '' }}
                            >
                                BUENO
                            </option>

                            <option
                                value="MALOGRADO"
                                {{ old('estado_laptop', $equipo->especificacionesLaptops?->estado ?? '') === 'MALOGRADO' ? 'selected' : '' }}
                            >
                                MALOGRADO
                            </option>

                        </select>

                    </div>

                    {{-- OBSERVACIONES --}}
                    <div class="col-md-12 mb-3">

                        <label for="observaciones_laptop" class="form-label">
                            OBSERVACIONES
                        </label>

                        <textarea
                            name="observaciones_laptop"
                            id="observaciones_laptop"
                            class="form-control campo-mayusculas"
                            rows="3"
                            placeholder="OBSERVACIONES DE LA LAPTOP"
                        >{{ old('observaciones_laptop', $equipo->especificacionesLaptops?->observaciones ?? '') }}</textarea>

                    </div>

                </div>

            </div>

            {{-- ================================================= --}}
            {{-- ESPECIFICACIONES PARA OTROS EQUIPOS --}}
            {{-- ================================================= --}}

            <div
                id="especificaciones-equipo"
                style="display: none;"
            >

                <h6 class="fw-bold text-success mb-3 text-wrap">
                    <i class="bi bi-box"></i>
                    ESPECIFICACIONES DEL EQUIPO
                </h6>

                <div class="row">

                    {{-- DESCRIPCIÓN --}}
                    <div class="col-md-6 mb-3">

                        <label for="descripcion" class="form-label">
                            DESCRIPCIÓN
                            <span class="text-danger">*</span>
                        </label>

                        <input
                            type="text"
                            name="descripcion"
                            id="descripcion"
                            class="form-control campo-mayusculas"
                            placeholder="DESCRIPCIÓN DEL EQUIPO"
                            value="{{ old('descripcion', $equipo->especificacionesEquipo?->descripcion ?? '') }}"
                        >

                    </div>

                    {{-- COLOR --}}
                    <div class="col-md-6 mb-3">

                        <label for="color_equipo" class="form-label">
                            COLOR
                        </label>

                        <input
                            type="text"
                            name="color_equipo"
                            id="color_equipo"
                            class="form-control campo-mayusculas"
                            placeholder="EJ. NEGRO"
                            value="{{ old('color_equipo', $equipo->especificacionesEquipo?->color ?? '') }}"
                        >

                    </div>

                    {{-- ESTADO --}}
                    <div class="col-md-6 mb-3">

                        <label for="estado_equipo" class="form-label">
                            ESTADO
                            <span class="text-danger">*</span>
                        </label>

                        <select
                            name="estado_equipo"
                            id="estado_equipo"
                            class="form-select"
                        >

                            <option
                                value="REGULAR"
                                {{ old('estado_equipo', $equipo->especificacionesEquipo?->estado ?? 'REGULAR') === 'REGULAR' ? 'selected' : '' }}
                            >
                                REGULAR
                            </option>

                            <option
                                value="BUENO"
                                {{ old('estado_equipo', $equipo->especificacionesEquipo?->estado ?? '') === 'BUENO' ? 'selected' : '' }}
                            >
                                BUENO
                            </option>

                            <option
                                value="MALOGRADO"
                                {{ old('estado_equipo', $equipo->especificacionesEquipo?->estado ?? '') === 'MALOGRADO' ? 'selected' : '' }}
                            >
                                MALOGRADO
                            </option>

                        </select>

                    </div>

                    {{-- OBSERVACIONES --}}
                    <div class="col-md-12 mb-3">

                        <label for="observaciones_equipo" class="form-label">
                            OBSERVACIONES
                        </label>

                        <textarea
                            name="observaciones_equipo"
                            id="observaciones_equipo"
                            class="form-control campo-mayusculas"
                            rows="3"
                            placeholder="OBSERVACIONES DEL EQUIPO"
                        >{{ old('observaciones_equipo', $equipo->especificacionesEquipo?->observaciones ?? '') }}</textarea>

                    </div>

                </div>

            </div>

        </div>

    </div>

    {{-- ===================================================== --}}
    {{-- PARTE 3 — ACCESORIOS --}}
    {{-- ===================================================== --}}

    <div class="card mb-4">

        <div class="card-header encabezado-verde">

            <h5 class="mb-0">
                <i class="bi bi-tools"></i>
                PARTE 3 — ACCESORIOS DEL EQUIPO
            </h5>

        </div>

        <div class="card-body">

            {{-- AVISO: PARTE 1 INCOMPLETA --}}
            <div
                id="bloqueo-parte3"
                class="alert alert-warning py-2 px-3 small mb-3"
                style="display: none;"
            >
                <i class="bi bi-lock-fill"></i>
                COMPLETE TODOS LOS CAMPOS OBLIGATORIOS DE LA PARTE 1 (TIPO, UBICACIÓN Y FECHA) PARA HABILITAR LOS ACCESORIOS.
            </div>

            {{-- MENSAJE SIN ACCESORIOS --}}
            <div
                id="sin-accesorios"
                class="text-center text-muted py-3"
            >
                <i class="bi bi-info-circle"></i>
                ESTE EQUIPO NO TIENE ACCESORIOS REGISTRADOS.
            </div>

            {{-- CONTENEDOR --}}
            <div id="accesorios-container">

                {{-- ================================================= --}}
                {{-- ACCESORIOS EXISTENTES --}}
                {{-- ================================================= --}}

                @if(isset($equipo->accesoriosEquipos))

                    @foreach($equipo->accesoriosEquipos as $indice => $accesorio)

                        <div class="accesorio-item border rounded p-3 mb-3">

                            {{-- ID --}}
                            <input type="hidden" name="accesorios[{{ $indice }}][id]" value="{{ $accesorio->id }}">

                            <div class="row">

                                {{-- TIPO --}}
                                <div class="col-md-2 mb-3">

                                    <label class="form-label">
                                        TIPO
                                        <span class="text-danger">*</span>
                                    </label>

                                    <div class="position-relative">

                                        <input type="text" name="accesorios[{{ $indice }}][tipo]"
                                            class="form-control tipo-accesorio campo-mayusculas" value="{{ $accesorio->tipo }}"
                                            placeholder="ESCRIBA O SELECCIONE..." autocomplete="off">

                                        <div class="lista-tipos-accesorio position-absolute w-100 bg-success-subtle border rounded shadow-sm" style="
                                                                        display: none;
                                                                        z-index: 1050;
                                                                        max-height: 220px;
                                                                        overflow-y: auto;
                                                                    "></div>

                                    </div>

                                    {{-- TIPO PERSONALIZADO --}}
                                    <div class="tipo-personalizado-container mt-2" style="display: none;">

                                        <label class="form-label">
                                            ESPECIFIQUE EL TIPO
                                        </label>

                                        <input type="text" name="accesorios[{{ $indice }}][tipo_personalizado]"
                                            class="form-control tipo-personalizado campo-mayusculas" placeholder="EJ. CABLE HDMI">

                                    </div>

                                </div>

                                {{-- MARCA --}}
                                <div class="col-md-2 mb-3">

                                    <label class="form-label">
                                        MARCA
                                        <span class="text-danger">*</span>
                                    </label>

                                    <input type="text" name="accesorios[{{ $indice }}][marca]" class="form-control campo-mayusculas"
                                        value="{{ $accesorio->marca }}" placeholder="MARCA">

                                </div>

                                {{-- NÚMERO DE SERIE --}}
                                <div class="col-md-2 mb-3">

                                    <label class="form-label">
                                        NÚMERO DE SERIE
                                        <span class="text-danger">*</span>
                                    </label>

                                    <input type="text" name="accesorios[{{ $indice }}][num_serie]" class="form-control campo-mayusculas"
                                        value="{{ $accesorio->num_serie }}" placeholder="N.º SERIE">

                                </div>

                                {{-- ESTADO --}}
                                <div class="col-md-2 mb-3">

                                    <label class="form-label">
                                        ESTADO
                                        <span class="text-danger">*</span>
                                    </label>

                                    @php $estadoAcc = strtoupper($accesorio->estado ?? 'REGULAR'); @endphp
                                    <select name="accesorios[{{ $indice }}][estado]" class="form-select">
                                        <option value="REGULAR" {{ $estadoAcc === 'REGULAR' ? 'selected' : '' }}>REGULAR</option>
                                        <option value="BUENO" {{ $estadoAcc === 'BUENO' ? 'selected' : '' }}>BUENO</option>
                                        <option value="MALOGRADO" {{ $estadoAcc === 'MALOGRADO' ? 'selected' : '' }}>MALOGRADO</option>
                                    </select>

                                </div>

                                {{-- OBSERVACIONES --}}
                                <div class="col-md-3 mb-3">

                                    <label class="form-label">
                                        OBSERVACIONES
                                    </label>

                                    <textarea name="accesorios[{{ $indice }}][observaciones]" class="form-control campo-mayusculas" rows="1"
                                        placeholder="OBSERVACIONES">{{ $accesorio->observaciones }}</textarea>

                                </div>

                                {{-- ELIMINAR --}}
                                <div class="col-12 col-md-1 mb-3 d-flex align-items-end justify-content-center">

                                    <button type="button" class="btn btn-danger btn-eliminar-accesorio" title="ELIMINAR ACCESORIO">
                                        <i class="bi bi-trash"></i>
                                    </button>

                                </div>

                            </div>

                        </div>

                    @endforeach

                @endif

            </div>

            {{-- ================================================= --}}
            {{-- ACCESORIOS EXISTENTES SELECCIONADOS DEL INVENTARIO (#ACCESORIO_EXISTENTE) --}}
            {{-- Cada fila envía accesorios_existentes[] con el ID real. --}}
            {{-- ================================================= --}}
            <div id="accesorios-existentes-container"></div>

            {{-- BOTÓN AGREGAR --}}
            <div class="text-center mt-3 d-flex justify-content-center flex-wrap gap-2">

                <button
                    type="button"
                    id="agregar-accesorio"
                    class="btn btn-success"
                >
                    <i class="bi bi-plus-circle"></i>
                    AGREGAR ACCESORIO
                </button>

                {{-- #ACCESORIO_EXISTENTE --}}
                <button
                    type="button"
                    id="agregar-accesorio-existente"
                    class="btn btn-outline-primary"
                >
                    <i class="bi bi-search"></i>
                    + AGREGAR ACCESORIO EXISTENTE
                </button>

            </div>

        </div>

    </div>

    {{-- ===================================================== --}}
    {{-- BOTONES --}}
    {{-- ===================================================== --}}

    <div class="col-md-12 mt-2 mb-3">

        <div class="d-flex justify-content-end gap-2">

            <a
                href="{{ route('equipos.index') }}"
                class="btn btn-secondary btn-salir-form"
            >
                <i class="bi bi-x-circle"></i>
                CANCELAR
            </a>

            <button type="submit" class="btn btn-primary">
    {{ $equipo->exists ? 'ACTUALIZAR' : 'GUARDAR' }}
</button>

        </div>

    </div>

</div>

</div>

{{-- ===================================================== --}}
{{-- TOAST DE NOTIFICACIONES --}}
{{-- ===================================================== --}}

<div
    class="toast-container position-fixed top-0 end-0 p-3"
    style="z-index: 1090;"
>

<div
    id="toast_equipo"
    class="toast align-items-center border-0"
    role="alert"
    aria-live="assertive"
    aria-atomic="true"
>

    <div class="d-flex">

        <div
            class="toast-body"
            id="toast_equipo_texto"
        ></div>

        <button
            type="button"
            class="btn-close btn-close-white me-2 m-auto"
            data-bs-dismiss="toast"
        ></button>

    </div>

</div>

</div>

{{-- SCRIPT JS --}}
<script src="{{ asset('js/form-validaciones.js') }}"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        FormValidacion.init({
            toastId: 'toast_equipo',
            textoId: 'toast_equipo_texto',
            toastEnCampo: false,
            focusDelay: 200
        });

        const aMayusculas = FormValidacion.aMayusculas;
        const limpiarErroresCampos = FormValidacion.limpiarErroresCampos;
        const marcarError = FormValidacion.marcarError;
        const limpiarErrorCampo = FormValidacion.limpiarErrorCampo;
        const mostrarErrorCampo = FormValidacion.mostrarErrorCampo;
        const validarCampoVivo = FormValidacion.validarCampoVivo;

        FormValidacion.bindMayusculas(document);

        const tiposEquipoData = [
            @foreach($tiposequipo as $id => $nombre)
                { id: {{ (int) $id }}, nombre: @json($nombre) },
            @endforeach
    ];

        const inputTipoEq = document.getElementById('buscar_tipo_equipo');

        /* Flujo para cursor al inicializar el formulario*/
        const esEdicion = @json((bool) ($equipo->exists ?? false));

        if (!esEdicion && inputTipoEq) {
            setTimeout(function () { inputTipoEq.focus(); }, 150);
        }

        const hiddenTipoEq = document.getElementById('tipo_equipo_id');
        let indiceTipoActivo = -1;
        const listaTipoEq = document.getElementById('lista_tipos_equipo');
        const wrapNuevoTipo = document.getElementById('wrap_nuevo_tipo_equipo');
        const inputNuevoTipo = document.getElementById('nuevo_tipo_equipo');
        const laptopBox = document.getElementById('especificaciones-laptop');
        const equipoBox = document.getElementById('especificaciones-equipo');
        const mensajeSpecs = document.getElementById('mensaje-especificaciones');
        const fechaRegistro = document.getElementById('fecha_registro');
        const btnHoy = document.getElementById('btn_fecha_hoy');
        const container = document.getElementById('accesorios-container');
        const botonAgregar = document.getElementById('agregar-accesorio');
        const mensajeVacio = document.getElementById('sin-accesorios');
        const cardParte3 = botonAgregar ? botonAgregar.closest('.card') : null;
        const bloqueoParte2 = document.getElementById('bloqueo-parte2');
        const bloqueoParte3 = document.getElementById('bloqueo-parte3');
        const cardParte2 = mensajeSpecs ? mensajeSpecs.closest('.card') : null;
        const tiposAccesorios = @json($tiposAccesorios ?? []);
        const ultimasMarcasAccesorio = @json($ultimasMarcasAccesorio ?? []);
        const ultimosPorTipo = @json($ultimosPorTipo ?? []);
        const ultimasMarcasAccesorios = @json($ultimasMarcasAccesorios ?? []);
        const idsBloqueados = ['num_serie', 'marca', 'modelo', 'ubicacion_id', 'fecha_registro', 'btn_fecha_hoy'];

        function aplicarUltimoRegistro(nombreTipo) {
            const data = ultimosPorTipo[String(nombreTipo || '').toUpperCase()];
            if (!data) return;
            const mapa = {
                marca: data.marca,
                modelo: data.modelo,
                procesador: data.procesador,
                ram: data.ram,
                disco_duro: data.disco_duro,
                color_laptop: data.color,
                descripcion: data.descripcion,
                color_equipo: data.color
            };
            Object.keys(mapa).forEach(function (id) {
                const el = document.getElementById(id);
                if (!el || String(el.value || '').trim()) return;
                if (!mapa[id]) return;
                el.value = mapa[id];
                limpiarErrorCampo(el);
            });
        }

        function fechaHoyISO() {
            const d = new Date();
            return d.getFullYear() + '-' +
                String(d.getMonth() + 1).padStart(2, '0') + '-' +
                String(d.getDate()).padStart(2, '0');
        }

        if (fechaRegistro && !fechaRegistro.value) {
            fechaRegistro.value = fechaHoyISO();
        }

        //BOTON HOY FECHA REGISTRO SUBMIT
        if (btnHoy && fechaRegistro) {
            btnHoy.addEventListener('click', function (e) {
                e.preventDefault();
                e.stopPropagation();
                const hoy = new Date();
                const yyyy = hoy.getFullYear();
                const mm = String(hoy.getMonth() + 1).padStart(2, '0');
                const dd = String(hoy.getDate()).padStart(2, '0');
                fechaRegistro.value = yyyy + '-' + mm + '-' + dd;
                limpiarErrorCampo(fechaRegistro);
                mostrarEspecificaciones();
                actualizarBloqueoParte1();
            });
        }
        if (fechaRegistro) {
            fechaRegistro.addEventListener('input', mostrarEspecificaciones);
            fechaRegistro.addEventListener('change', mostrarEspecificaciones);
        }
        const inputUbicacionEq = document.getElementById('ubicacion_id');
        if (inputUbicacionEq) {
            inputUbicacionEq.addEventListener('change', function () {
                mostrarEspecificaciones();
                pintarUbicacionObligatoria();
            });
        }

        function tipoEquipoListo() {
            if (hiddenTipoEq && String(hiddenTipoEq.value).trim() !== '') return true;
            return !!(
                inputTipoEq &&
                inputTipoEq.value.trim().toUpperCase() === 'OTRO' &&
                inputNuevoTipo &&
                inputNuevoTipo.value.trim() !== ''
            );
        }

        /*
         * =========================================================
         * PARTE 1 COMPLETA (TIPO + UBICACIÓN + FECHA)
         * (mismo criterio usado en prestamo/form.blade.php)
         * =========================================================
         */

        function parte1Completa() {
            if (!tipoEquipoListo()) return false;

            const serie = document.getElementById('num_serie');
            if (!serie || serie.value.trim() === '') return false;
            if (serie.classList.contains('is-invalid')) return false;

            const marca = document.getElementById('marca');
            if (!marca || marca.value.trim() === '') return false;

            const modelo = document.getElementById('modelo');
            if (!modelo || modelo.value.trim() === '') return false;

            const ubicacion = document.getElementById('ubicacion_id');
            if (!ubicacion || ubicacion.value.trim() === '') return false;

            const fecha = document.getElementById('fecha_registro');
            if (!fecha || fecha.value.trim() === '') return false;

            return true;
        }

        function camposFaltantesParte1() {
            const faltan = [];
            if (!tipoEquipoListo()) faltan.push('TIPO DE EQUIPO');

            const serie = document.getElementById('num_serie');
            if (!serie || serie.value.trim() === '') faltan.push('NÚMERO DE SERIE');
            else if (serie.classList.contains('is-invalid')) faltan.push('NÚMERO DE SERIE ÚNICO');

            const marca = document.getElementById('marca');
            if (!marca || marca.value.trim() === '') faltan.push('MARCA');

            const modelo = document.getElementById('modelo');
            if (!modelo || modelo.value.trim() === '') faltan.push('MODELO');

            const ubicacion = document.getElementById('ubicacion_id');
            if (!ubicacion || ubicacion.value.trim() === '') faltan.push('UBICACIÓN');

            const fecha = document.getElementById('fecha_registro');
            if (!fecha || fecha.value.trim() === '') faltan.push('FECHA DE REGISTRO');

            return faltan;
        }

        function mensajeBloqueoParte1(faltan) {
            if (faltan.length === 1) {
                return 'COMPLETE \'' + faltan[0] + '\' PARA CONTINUAR.';
            }
            return 'COMPLETE TODOS LOS CAMPOS DE LA PARTE 1 PARA CONTINUAR.';
        }

        function parte2Completa() {
            if (!parte1Completa()) return false;

            const laptopVisible = laptopBox && laptopBox.style.display === 'block';
            const equipoVisible = equipoBox && equipoBox.style.display === 'block';

            function lleno(id) {
                const el = document.getElementById(id);
                return !!(el && String(el.value || '').trim() !== '');
            }

            if (laptopVisible) return lleno('procesador') && lleno('ram') && lleno('disco_duro');
            if (equipoVisible) return lleno('descripcion');
            return false;
        }

        function pintarUbicacionObligatoria() {
            const ubicacion = document.getElementById('ubicacion_id');
            if (!ubicacion) return;
            ubicacion.classList.toggle('ubicacion-vacia', ubicacion.value.trim() === '');
        }

        function actualizarBloqueoParte1() {
            const listo = tipoEquipoListo();
            const completo = parte1Completa();
            const specsOk = parte2Completa();

            idsBloqueados.forEach(function (id) {
                const el = document.getElementById(id);
                if (!el) return;
                if (el.tagName === 'SELECT' || el.type === 'button') {
                    el.disabled = !listo;
                } else {
                    el.readOnly = !listo;
                }
                el.classList.toggle('bg-light', !listo);
            });

            if (cardParte2) {
                cardParte2.style.opacity = completo ? '1' : '0.55';
                cardParte2.style.pointerEvents = completo ? 'auto' : 'none';
            }
            if (bloqueoParte2) {
                const faltan = camposFaltantesParte1();
                bloqueoParte2.textContent = mensajeBloqueoParte1(faltan);
                bloqueoParte2.style.display = (listo && !completo) ? 'block' : 'none';
            }

            if (botonAgregar) botonAgregar.disabled = !specsOk;
            if (cardParte3) {
                cardParte3.style.opacity = specsOk ? '1' : '0.55';
                cardParte3.style.pointerEvents = specsOk ? 'auto' : 'none';
            }
            if (bloqueoParte3) {
                bloqueoParte3.style.display = specsOk ? 'none' : 'block';
            }
            if (container) {
                container.querySelectorAll('input, select, textarea, button').forEach(function (el) {
                    if (el.classList.contains('btn-eliminar-accesorio')) return;
                    el.disabled = !specsOk;
                });
                container.querySelectorAll('.btn-eliminar-accesorio').forEach(function (btn) {
                    btn.disabled = false;
                    btn.style.pointerEvents = 'auto';
                });
            }

            if (container && specsOk) {
                container.querySelectorAll('.accesorio-item').forEach(bloquearFilaAccesorio);
            }

            pintarUbicacionObligatoria();
        }

        function textoTipoEquipo() {
            if (inputNuevoTipo && inputNuevoTipo.value.trim() !== '') {
                return inputNuevoTipo.value.trim().toUpperCase();
            }
            return (inputTipoEq ? inputTipoEq.value : '').trim().toUpperCase();
        }

        function mostrarCampoNuevoTipo(mostrar) {
            if (!wrapNuevoTipo || !inputNuevoTipo) return;
            wrapNuevoTipo.style.display = mostrar ? 'block' : 'none';
            inputNuevoTipo.required = !!mostrar;
            if (!mostrar) inputNuevoTipo.value = '';
        }

        function tipoYaExiste(nombre) {
            const n = (nombre || '').trim().toUpperCase();
            if (!n) return null;
            return tiposEquipoData.find(function (t) {
                return String(t.nombre).toUpperCase() === n;
            }) || null;
        }

        let ultimoTipoEquipo = '';

        function setCampo(id, valor) {
            const el = document.getElementById(id);
            if (el) el.value = valor;
        }

        function limpiarAlCambiarTipo() {
            ['marca', 'modelo'].forEach(function (id) { setCampo(id, ''); });
            ['procesador', 'ram', 'disco_duro', 'color_laptop', 'observaciones_laptop'].forEach(function (id) {
                setCampo(id, '');
            });
            setCampo('estado_laptop', 'REGULAR');
            ['descripcion', 'color_equipo', 'observaciones_equipo'].forEach(function (id) {
                setCampo(id, '');
            });
            setCampo('estado_equipo', 'REGULAR');
            if (container) {
                container.querySelectorAll('.accesorio-item').forEach(function (item) { item.remove(); });
                if (typeof actualizarMensaje === 'function') actualizarMensaje();
            }
        }

        function limpiarFormularioMenosSerie() {
            limpiarAlCambiarTipo();
            setCampo('ubicacion_id', '');
            if (fechaRegistro && typeof fechaHoyISO === 'function') {
                fechaRegistro.value = fechaHoyISO();
            }
        }

        function mostrarEspecificaciones() {

            // ==========================================
            // OCULTAR TODO AL INICIO
            // ==========================================

            if (laptopBox) {
                laptopBox.style.display = 'none';
            }

            if (equipoBox) {
                equipoBox.style.display = 'none';
            }

            if (mensajeSpecs) {
                mensajeSpecs.style.display = 'block';
            }

            // ==========================================
            // OBTENER DATOS DEL TIPO SELECCIONADO
            // ==========================================

            const tipoId = hiddenTipoEq
                ? String(hiddenTipoEq.value).trim()
                : '';

            const tipoTexto = inputTipoEq
                ? inputTipoEq.value.trim().toUpperCase()
                : '';

            // ==========================================
            // SI ES "OTRO"
            // ==========================================

            const esOtro =
                tipoTexto === 'OTRO' &&
                inputNuevoTipo &&
                inputNuevoTipo.value.trim() !== '';

            // ==========================================
            // BUSCAR EL TIPO REAL EN LA LISTA
            // ==========================================

            let tipoSeleccionado = null;

            if (tipoId !== '') {
                tipoSeleccionado = tiposEquipoData.find(function (tipo) {
                    return String(tipo.id) === tipoId;
                });
            }

            // ==========================================
            // SI TODAVÍA NO HAY TIPO SELECCIONADO
            // ==========================================

            if (!tipoSeleccionado && !esOtro) {
                if (ultimoTipoEquipo !== '') {
                    limpiarFormularioMenosSerie();
                    ultimoTipoEquipo = '';
                }
                actualizarBloqueoParte1();
                return;
            }

            // ==========================================
            // YA EXISTE UN TIPO
            // ==========================================

            if (mensajeSpecs) {
                mensajeSpecs.style.display = 'none';
            }

            // ==========================================
            // DETERMINAR SI ES LAPTOP
            // ==========================================

            const nombreTipo = tipoSeleccionado
                ? String(tipoSeleccionado.nombre).trim().toUpperCase()
                : (esOtro && inputNuevoTipo ? inputNuevoTipo.value.trim().toUpperCase() : tipoTexto);

            if (nombreTipo && nombreTipo !== 'OTRO' && nombreTipo !== ultimoTipoEquipo) {
                if (ultimoTipoEquipo !== '') {
                    limpiarAlCambiarTipo();
                }
                ultimoTipoEquipo = nombreTipo;
            }

            if (nombreTipo === 'LAPTOP') {

                if (laptopBox) {
                    laptopBox.style.display = 'block';
                }
                if (equipoBox) {
                    equipoBox.style.display = 'none';
                }

                aplicarUltimoRegistro(nombreTipo);

            } else {

                // Mostrar especificaciones de otros equipos
                if (equipoBox) {
                    equipoBox.style.display = 'block';
                }

                // Ocultar especificaciones de Laptop
                if (laptopBox) {
                    laptopBox.style.display = 'none';
                }

                aplicarUltimoRegistro(nombreTipo);

            }

            // ==========================================
            // ACTUALIZAR BLOQUEO DE PARTE 1
            // ==========================================

            actualizarBloqueoParte1();
        }

        validarCampoVivo('num_serie', 'El número de serie es obligatorio.');

        const inputSerie = document.getElementById('num_serie');
        const equipoActualId = @json($equipo->id ?? null);

        function enfocarSerie() {
            if (!inputSerie || esEdicion) return;
            setTimeout(function () { inputSerie.focus(); }, 50);
        }

        if (inputSerie) {
            inputSerie.addEventListener('input', function () {
                limpiarErrorCampo(inputSerie);
                actualizarBloqueoParte1();
            });

            inputSerie.addEventListener('blur', function () {
                const serie = this.value.trim();
                if (!serie) return;

                const params = new URLSearchParams({ num_serie: serie });
                if (equipoActualId) params.set('equipo_id', equipoActualId);

                fetch('{{ route('equipos.verificarSerie') }}?' + params.toString(), {
                    headers: { 'Accept': 'application/json' }
                })
                    .then(function (r) { return r.json(); })
                    .then(function (data) {
                        if (data.existe) {
                            marcarError(inputSerie, 'Este número de serie ya está registrado.');
                        } else {
                            limpiarErrorCampo(inputSerie);
                        }
                        actualizarBloqueoParte1();
                    });
            });
        }

        validarCampoVivo('marca', 'La marca es obligatoria.');
        validarCampoVivo('modelo', 'El modelo es obligatorio.');
        validarCampoVivo('descripcion', 'La descripción es obligatoria.');
        validarCampoVivo('procesador', 'El procesador es obligatorio.');
        validarCampoVivo('ram', 'La memoria RAM es obligatoria.');
        validarCampoVivo('disco_duro', 'El disco duro es obligatorio.');

        ['procesador', 'ram', 'disco_duro', 'descripcion', 'marca', 'modelo'].forEach(function (id) {
            const campo = document.getElementById(id);
            if (!campo) return;
            campo.addEventListener('input', actualizarBloqueoParte1);
            campo.addEventListener('change', actualizarBloqueoParte1);
        });

        function pintarListaTiposEquipo() {
            if (!inputTipoEq || !listaTipoEq) return;
            const texto = inputTipoEq.value.trim().toUpperCase();
            listaTipoEq.innerHTML = '';

            tiposEquipoData.filter(function (tipo) {
                return String(tipo.nombre).toUpperCase().includes(texto);
            }).forEach(function (tipo) {
                const item = document.createElement('div');
                item.className = 'px-3 py-2';
                item.style.cursor = 'pointer';
                item.textContent = tipo.nombre;
                item.addEventListener('mousedown', function (e) {
                    e.preventDefault();
                    inputTipoEq.value = String(tipo.nombre).toUpperCase();
                    hiddenTipoEq.value = tipo.id;
                    mostrarCampoNuevoTipo(false);
                    listaTipoEq.style.display = 'none';

                    mostrarEspecificaciones();
                    enfocarSerie();
                });
                listaTipoEq.appendChild(item);
            });

            const otro = document.createElement('div');
            otro.className = 'px-3 py-2 fw-semibold';
            otro.style.cursor = 'pointer';
            otro.textContent = 'OTRO';
            otro.addEventListener('mousedown', function (e) {
                e.preventDefault();
                inputTipoEq.value = 'OTRO';
                hiddenTipoEq.value = '';
                mostrarCampoNuevoTipo(true);
                listaTipoEq.style.display = 'none';
                if (inputNuevoTipo) inputNuevoTipo.focus();
                mostrarEspecificaciones();
            });
            listaTipoEq.appendChild(otro);
            listaTipoEq.style.display = 'block';
            indiceTipoActivo = -1;
        }

        function itemsListaTipo() {
            return listaTipoEq ? Array.from(listaTipoEq.querySelectorAll('div')) : [];
        }

        function pintarActivoTipo() {
            itemsListaTipo().forEach(function (el, i) {
                el.style.backgroundColor = i === indiceTipoActivo ? '#E1E9FA' : '';
            });
            const act = itemsListaTipo()[indiceTipoActivo];
            if (act) act.scrollIntoView({ block: 'nearest' });
        }

        function seleccionarItemTipo(item) {
            if (!item) return;

            const texto = item.textContent.trim().toUpperCase();
            if (texto === 'OTRO') {
                inputTipoEq.value = 'OTRO';
                hiddenTipoEq.value = '';
                mostrarCampoNuevoTipo(true);
                if (inputNuevoTipo) inputNuevoTipo.focus();
            } else {
                const tipo = tiposEquipoData.find(function (t) {
                    return String(t.nombre).toUpperCase() === texto;
                });
                inputTipoEq.value = texto;
                hiddenTipoEq.value = tipo ? tipo.id : '';
                mostrarCampoNuevoTipo(false);
            }
            listaTipoEq.style.display = 'none';
            mostrarEspecificaciones();
            if (texto !== 'OTRO') enfocarSerie();
        }

        if (inputTipoEq) {
            inputTipoEq.addEventListener('focus', pintarListaTiposEquipo);
            inputTipoEq.addEventListener('click', pintarListaTiposEquipo);
            inputTipoEq.addEventListener('input', function () {
                this.value = this.value.toUpperCase();
                hiddenTipoEq.value = '';
                mostrarCampoNuevoTipo(this.value.trim() === 'OTRO');
                pintarListaTiposEquipo();
                mostrarEspecificaciones();
            });
            inputTipoEq.addEventListener('keydown', function (e) {
                const items = itemsListaTipo();
                const visible = listaTipoEq && listaTipoEq.style.display !== 'none' && items.length;
                if (e.key === 'ArrowDown') {
                    e.preventDefault();
                    if (!visible) pintarListaTiposEquipo();
                    const lista = itemsListaTipo();
                    indiceTipoActivo = Math.min(indiceTipoActivo + 1, lista.length - 1);
                    pintarActivoTipo();
                } else if (e.key === 'ArrowUp') {
                    e.preventDefault();
                    indiceTipoActivo = Math.max(indiceTipoActivo - 1, 0);
                    pintarActivoTipo();
                } else if (e.key === 'Enter') {
                    if (visible && indiceTipoActivo >= 0) {
                        e.preventDefault();
                        seleccionarItemTipo(itemsListaTipo()[indiceTipoActivo]);
                    }
                } else if (e.key === 'Escape') {
                    listaTipoEq.style.display = 'none';
                }
            });
        }

        if (inputNuevoTipo) {
            inputNuevoTipo.addEventListener('input', function () {
                this.value = this.value.toUpperCase();
                mostrarEspecificaciones();
            });
            inputNuevoTipo.addEventListener('blur', function () {
                const existe = tipoYaExiste(this.value);
                if (existe) {
                    inputTipoEq.value = existe.nombre;
                    hiddenTipoEq.value = existe.id;
                    mostrarCampoNuevoTipo(false);
                    mostrarEspecificaciones();
                    if (typeof toastr !== 'undefined') {
                        toastr.warning('ESE TIPO YA ESTÁ REGISTRADO. SE SELECCIONÓ DE LA LISTA.');
                    }
                }
                if (this.value.trim()) enfocarSerie();
            });
        }

        document.addEventListener('click', function (event) {
            if (listaTipoEq && inputTipoEq && !inputTipoEq.contains(event.target) && !listaTipoEq.contains(event.target)) {
                listaTipoEq.style.display = 'none';
            }
        });

        let contador = container ? container.querySelectorAll('.accesorio-item').length : 0;

        function actualizarMensaje() {
            if (!mensajeVacio || !container) return;
            // #ACCESORIO_EXISTENTE: también cuentan los accesorios existentes seleccionados.
            const hayExistentes = !!document.querySelector('#accesorios-existentes-container .accesorio-existente-item');
            mensajeVacio.style.display = (container.querySelector('.accesorio-item') || hayExistentes) ? 'none' : 'block';
        }

        function actualizarTipoPersonalizado(accesorio) {
            const inputTipo = accesorio.querySelector('.tipo-accesorio');
            const wrap = accesorio.querySelector('.tipo-personalizado-container');
            const inputPers = accesorio.querySelector('.tipo-personalizado');
            if (!inputTipo || !wrap || !inputPers) return;
            const esOtro = inputTipo.value.trim().toUpperCase() === 'OTRO';
            wrap.style.display = esOtro ? 'block' : 'none';
            inputPers.required = esOtro;
        }

        function tipoAccListo(accesorio) {
            const tipo = accesorio.querySelector('.tipo-accesorio');
            const pers = accesorio.querySelector('.tipo-personalizado');
            const txt = tipo ? tipo.value.trim().toUpperCase() : '';
            if (!txt) return false;
            if (txt === 'OTRO') return !!(pers && pers.value.trim());
            return (tiposAccesorios || []).some(function (item) {
                return String(item).trim().toUpperCase() === txt;
            });
        }

        function bloquearFilaAccesorio(accesorio) {
            const listo = tipoAccListo(accesorio);
            accesorio.querySelectorAll('input, select, textarea').forEach(function (el) {
                if (el.classList.contains('tipo-accesorio') || el.classList.contains('tipo-personalizado')) return;
                el.disabled = !listo;
                el.classList.toggle('bg-light', !listo);
            });
        }

        function tipoEquipoActualNombre() {
            if (inputNuevoTipo && inputNuevoTipo.value.trim()) {
                return inputNuevoTipo.value.trim().toUpperCase();
            }
            return (inputTipoEq ? inputTipoEq.value : '').trim().toUpperCase();
        }

        function sugerirMarcaAccesorio(accesorio) {
            const inputTipo = accesorio.querySelector('.tipo-accesorio');
            const inputMarca = accesorio.querySelector('[name*="[marca]"]');
            if (!inputTipo || !inputMarca) return;
            const tipoAcc = inputTipo.value.trim().toUpperCase();
            if (!tipoAcc || tipoAcc === 'OTRO') return;
            const clave = tipoEquipoActualNombre() + '|' + tipoAcc;
            const marcaSugerida = ultimasMarcasAccesorio[clave];
            if (marcaSugerida && !String(inputMarca.value || '').trim()) {
                inputMarca.value = String(marcaSugerida).toUpperCase();
            }
        }

        function validarFilaAccesorio(accesorio) {
            function errorEn(campo, mensaje) {
                if (!campo) return;
                campo.classList.add('is-invalid');
                let aviso = campo.parentElement.querySelector('.error-toast-campo');
                if (!aviso) {
                    aviso = document.createElement('div');
                    aviso.className = 'error-toast-campo text-danger small mt-1 mb-0';
                    campo.insertAdjacentElement('afterend', aviso);
                }
                aviso.textContent = mensaje;
            }

            function limpiar(campo) {
                if (!campo) return;
                campo.classList.remove('is-invalid');
                const aviso = campo.parentElement.querySelector('.error-toast-campo');
                if (aviso) aviso.remove();
            }

            [
                [accesorio.querySelector('.tipo-accesorio'), 'El tipo del accesorio es obligatorio.'],
                [accesorio.querySelector('.tipo-personalizado'), 'Especifique el tipo de accesorio.'],
                [accesorio.querySelector('[name*="[marca]"]'), 'La marca del accesorio es obligatoria.'],
                [accesorio.querySelector('[name*="[num_serie]"]'), 'El número de serie del accesorio es obligatorio.'],
                [accesorio.querySelector('[name*="[estado]"]'), 'El estado del accesorio es obligatorio.']
            ].forEach(function (par) {
                const campo = par[0];
                if (!campo) return;

                function revisar() {
                    if (campo.classList.contains('tipo-personalizado')) {
                        const tipo = accesorio.querySelector('.tipo-accesorio');
                        const esOtro = tipo && tipo.value.trim().toUpperCase() === 'OTRO';
                        if (!esOtro) {
                            limpiar(campo);
                            return;
                        }
                    }
                    if (!campo.value.trim()) errorEn(campo, par[1]);
                    else limpiar(campo);
                }

                /*campo.addEventListener('focus', revisar);
                campo.addEventListener('blur', revisar);
                campo.addEventListener('input', revisar);
                campo.addEventListener('change', revisar);*/
                campo.addEventListener('blur', function () {
                    if (this.classList.contains('tipo-personalizado')) {
                        const tipo = accesorio.querySelector('.tipo-accesorio');
                        if (!tipo || tipo.value.trim().toUpperCase() !== 'OTRO') {
                            limpiar(this);
                            return;
                        }
                    }
                    if (!this.value.trim()) errorEn(this, par[1]);
                    else limpiar(this);
                });
                campo.addEventListener('input', function () {
                    if (this.value.trim()) limpiar(this);
                });
                campo.addEventListener('change', function () {
                    if (this.value.trim()) limpiar(this);
                });
            });

            const serieCampo = accesorio.querySelector('[name*="[num_serie]"]');
const idCampo = accesorio.querySelector('[name*="[id]"]');
if (serieCampo) {
    serieCampo.addEventListener('blur', function () {
        const serie = this.value.trim().toUpperCase();
        if (!serie) return;

        const repetida = Array.from(container.querySelectorAll('[name*="[num_serie]"]'))
            .some(function (otro) {
                return otro !== serieCampo && otro.value.trim().toUpperCase() === serie;
            });
        if (repetida) {
            errorEn(serieCampo, 'Este número de serie ya está en otro accesorio.');
            return;
        }

        const params = new URLSearchParams({ num_serie: serie });
        if (idCampo && idCampo.value) params.set('accesorio_id', idCampo.value);

        fetch('{{ route('equipos.verificarSerieAccesorio') }}?' + params.toString(), {
            headers: { 'Accept': 'application/json' }
        })
        .then(function (r) { return r.json(); })
        .then(function (data) {
            if (data.existe) errorEn(serieCampo, 'Este número de serie de accesorio ya está registrado.');
            else limpiar(serieCampo);
        });
    });
}
        }

        function configurarCombobox(accesorio) {
            const input = accesorio.querySelector('.tipo-accesorio');
            const lista = accesorio.querySelector('.lista-tipos-accesorio');
            if (!input || !lista) return;
            let indiceAcc = -1;

            function itemsAcc() {
                return Array.from(lista.querySelectorAll('div'));
            }

            function pintarActivoAcc() {
                itemsAcc().forEach(function (el, i) {
                    el.style.backgroundColor = i === indiceAcc ? '#E1E9FA' : '';
                });
                const act = itemsAcc()[indiceAcc];
                if (act) act.scrollIntoView({ block: 'nearest' });
            }

            function elegirTipoAcc(texto) {
                input.value = String(texto).toUpperCase();
                lista.style.display = 'none';
                actualizarTipoPersonalizado(accesorio);
                sugerirMarcaAccesorio(accesorio);
                bloquearFilaAccesorio(accesorio);

                if (String(texto).toUpperCase() === 'OTRO') {
                    const personalizado = accesorio.querySelector('.tipo-personalizado');
                    if (personalizado) setTimeout(function () { personalizado.focus(); }, 50);
                } else {
                    const marca = accesorio.querySelector('[name*="[marca]"]');
                if (marca) setTimeout(function () { marca.focus(); }, 50);
                }
            }

            function mostrarLista() {
                const texto = input.value.trim().toUpperCase();
                lista.innerHTML = '';
                indiceAcc = -1;
                (tiposAccesorios || []).filter(function (tipo) {
                    return String(tipo).toUpperCase().includes(texto);
                }).forEach(function (tipo) {
                    const opcion = document.createElement('div');
                    opcion.className = 'px-3 py-2';
                    opcion.style.cursor = 'pointer';
                    opcion.textContent = tipo;
                    opcion.addEventListener('mousedown', function (event) {
                        event.preventDefault();
                        elegirTipoAcc(tipo);
                    });
                    lista.appendChild(opcion);
                });
                const opcionOtro = document.createElement('div');
                opcionOtro.className = 'px-3 py-2 fw-semibold';
                opcionOtro.style.cursor = 'pointer';
                opcionOtro.textContent = 'OTRO';
                opcionOtro.addEventListener('mousedown', function (event) {
                    event.preventDefault();
                    elegirTipoAcc('OTRO');
                });
                lista.appendChild(opcionOtro);
                lista.style.display = 'block';
            }

            input.addEventListener('input', function () {
                mostrarLista();
                actualizarTipoPersonalizado(accesorio);

                const marca = accesorio.querySelector('[name*="[marca]"]');
                if (marca) marca.value = '';

                 bloquearFilaAccesorio(accesorio);
            });

            input.addEventListener('blur', function () {
                if (!this.value.trim()) return;
                if (!tipoAccListo(accesorio)) {
                    marcarError(this, 'Seleccione un tipo de la lista o use OTRO.');
                    bloquearFilaAccesorio(accesorio);
                } else {
                    limpiarErrorCampo(this);
                }
            });

            input.addEventListener('focus', mostrarLista);
            input.addEventListener('click', mostrarLista);
            input.addEventListener('keydown', function (e) {
                const items = itemsAcc();
                const visible = lista.style.display !== 'none' && items.length;
                if (e.key === 'ArrowDown') {
                    e.preventDefault();
                    if (!visible) mostrarLista();
                    indiceAcc = Math.min(indiceAcc + 1, itemsAcc().length - 1);
                    pintarActivoAcc();
                } else if (e.key === 'ArrowUp') {
                    e.preventDefault();
                    indiceAcc = Math.max(indiceAcc - 1, 0);
                    pintarActivoAcc();
                } else if (e.key === 'Enter' && visible && indiceAcc >= 0) {
                    e.preventDefault();
                    elegirTipoAcc(itemsAcc()[indiceAcc].textContent);
                } else if (e.key === 'Escape') {
                    lista.style.display = 'none';
                }
            });

            const personalizado = accesorio.querySelector('.tipo-personalizado');
            if (personalizado) {
                personalizado.addEventListener('input', function () {
                    bloquearFilaAccesorio(accesorio);
                });
                personalizado.addEventListener('blur', function () {
                    bloquearFilaAccesorio(accesorio);
                    if (tipoAccListo(accesorio)) {
                        const marca = accesorio.querySelector('[name*="[marca]"]');
                        if (marca) marca.focus();
                    }
                });
            }
        }

        if (container) {
            container.querySelectorAll('.accesorio-item').forEach(function (accesorio) {
                configurarCombobox(accesorio);
                actualizarTipoPersonalizado(accesorio);
                validarFilaAccesorio(accesorio);
                bloquearFilaAccesorio(accesorio);
            });
            actualizarMensaje();

            if (botonAgregar) {
                botonAgregar.addEventListener('click', function () {
                    if (!tipoEquipoListo()) return;
                    const accesorio = document.createElement('div');
                    accesorio.className = 'accesorio-item border rounded p-3 mb-3';
                    accesorio.innerHTML = `
                    <div class="row">
                        <div class="col-md-2 mb-3">
                            <label class="form-label">Tipo</label>
                            <div class="position-relative">
                                <input type="text" name="accesorios[${contador}][tipo]" class="form-control tipo-accesorio campo-mayusculas" autocomplete="off">
                                <div class="lista-tipos-accesorio" style="display:none;"></div>
                            </div>
                            <div class="tipo-personalizado-container mt-2" style="display:none;">
                                <label class="form-label">Especifique el tipo</label>
                                <input type="text" name="accesorios[${contador}][tipo_personalizado]" class="form-control tipo-personalizado campo-mayusculas">
                            </div>
                        </div>
                        <div class="col-md-2 mb-3">
                            <label class="form-label">Marca</label>
                            <input type="text" name="accesorios[${contador}][marca]" class="form-control campo-mayusculas">
                        </div>
                        <div class="col-md-2 mb-3">
                            <label class="form-label">N.º de Serie</label>
                            <input type="text" name="accesorios[${contador}][num_serie]" class="form-control campo-mayusculas">
                        </div>
                        <div class="col-md-2 mb-3">
                            <label class="form-label">Estado</label>
                            <select name="accesorios[${contador}][estado]" class="form-select">
                                <option value="REGULAR" selected>REGULAR</option>
                                <option value="BUENO">BUENO</option>
                                <option value="MALOGRADO">MALOGRADO</option>
                            </select>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Observaciones</label>
                            <textarea name="accesorios[${contador}][observaciones]" class="form-control campo-mayusculas" rows="1"></textarea>
                        </div>
                        <div class="col-12 col-md-1 mb-3 d-flex align-items-end justify-content-center">
                            <button type="button" class="btn btn-danger btn-eliminar-accesorio"><i class="bi bi-trash"></i></button>
                        </div>
                    </div>`;
                    container.appendChild(accesorio);
                    accesorio.querySelectorAll('.campo-mayusculas').forEach(function (campo) {
                        campo.addEventListener('input', function () { aMayusculas(this); });
                    });
                    configurarCombobox(accesorio);
                    validarFilaAccesorio(accesorio);
                    bloquearFilaAccesorio(accesorio);
                    const tipoNuevo = accesorio.querySelector('.tipo-accesorio');
                    if (tipoNuevo) tipoNuevo.focus();
                    contador++;
                    actualizarMensaje();
                });
            }

            container.addEventListener('click', function (event) {
                const botonEliminar = event.target.closest('.btn-eliminar-accesorio');
                if (!botonEliminar) return;
                const accesorio = botonEliminar.closest('.accesorio-item');
                if (!accesorio) return;

                function quitar() {
                    accesorio.remove();
                    actualizarMensaje();
                }

                function accesorioConDatos(item) {
                    const tipo = ((item.querySelector('.tipo-accesorio') || {}).value || '').trim();
                    const pers = ((item.querySelector('.tipo-personalizado') || {}).value || '').trim();
                    const marca = ((item.querySelector('[name*="[marca]"]') || {}).value || '').trim();
                    const serie = ((item.querySelector('[name*="[num_serie]"]') || {}).value || '').trim();
                    const obs = ((item.querySelector('[name*="[observaciones]"]') || {}).value || '').trim();
                    return !!(tipo || pers || marca || serie || obs);
                }

                if (!accesorioConDatos(accesorio)) {
                    quitar();
                    return;
                }

                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'warning',
                        title: '¿Eliminar accesorio?',
                        text: 'Esta acción no se puede deshacer.',
                        showCancelButton: true,
                        confirmButtonColor: '#dc3545',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: 'Sí, eliminar',
                        cancelButtonText: 'Cancelar',
                        reverseButtons: true
                    }).then(function (r) {
                        if (r.isConfirmed) quitar();
                    });
                } else if (confirm('¿Eliminar accesorio?')) {
                    quitar();
                }
            });
        }

        document.addEventListener('click', function (event) {
            document.querySelectorAll('.lista-tipos-accesorio').forEach(function (lista) {
                const accesorio = lista.closest('.accesorio-item');
                if (accesorio && !accesorio.contains(event.target)) lista.style.display = 'none';
            });
        });

        const form = inputTipoEq ? inputTipoEq.closest('form') : null;
        /*localStorage.setItem(
            'equipos_filtros_nuevo_equipo',
            '1'
        );*/

        /*
         * =========================================================
         * VALIDACIÓN AL ENVIAR EL FORMULARIO
         * (mismo formato usado en prestamo/form.blade.php)
         * =========================================================
         */

        if (form) {
            form.addEventListener('submit', function (event) {
                this.querySelectorAll('[disabled]').forEach(function (el) {
                    el.disabled = false;
                });

                limpiarErroresCampos();

                let primero = null;

                function exigir(campo, mensaje) {
                    if (!campo || String(campo.value || '').trim() === '') {
                        marcarError(campo, mensaje);
                        if (!primero) primero = campo;
                        return;
                    }
                    limpiarErrorCampo(campo);
                }

                const tipoId = document.getElementById('tipo_equipo_id');
                const tipoTxt = inputTipoEq ? inputTipoEq.value.trim().toUpperCase() : '';
                const nuevo = inputNuevoTipo ? inputNuevoTipo.value.trim() : '';
                if (!(tipoId && tipoId.value.trim()) && !(tipoTxt === 'OTRO' && nuevo)) {
                    exigir(inputTipoEq, 'Seleccione o registre un tipo de equipo.');
                }

                exigir(document.getElementById('num_serie'), 'El número de serie es obligatorio.');
                exigir(document.getElementById('marca'), 'La marca es obligatoria.');
                exigir(document.getElementById('modelo'), 'El modelo es obligatorio.');
                exigir(document.getElementById('ubicacion_id'), 'Seleccione una ubicación.');
                exigir(document.getElementById('fecha_registro'), 'La fecha de registro es obligatoria.');

                const laptopVisible = laptopBox && laptopBox.style.display !== 'none' && laptopBox.offsetParent !== null;
                const equipoVisible = equipoBox && equipoBox.style.display !== 'none' && equipoBox.offsetParent !== null;

                if (laptopVisible) {
                    exigir(document.getElementById('procesador'), 'El procesador es obligatorio.');
                    exigir(document.getElementById('ram'), 'La memoria RAM es obligatoria.');
                    exigir(document.getElementById('disco_duro'), 'El disco duro es obligatorio.');
                }
                if (equipoVisible) {
                    exigir(document.getElementById('descripcion'), 'La descripción es obligatoria.');
                }

                if (container) {
                    container.querySelectorAll('.accesorio-item').forEach(function (fila) {
                        const tipo = fila.querySelector('.tipo-accesorio');
                        const personalizado = fila.querySelector('.tipo-personalizado');
                        const marca = fila.querySelector('[name*="[marca]"]');
                        const serie = fila.querySelector('[name*="[num_serie]"]');
                        const estado = fila.querySelector('[name*="[estado]"]');
                        const tipoTxt = tipo ? tipo.value.trim().toUpperCase() : '';
                        const marcaTxt = marca ? marca.value.trim() : '';
                        const serieTxt = serie ? serie.value.trim() : '';

                        if (!tipoTxt && !marcaTxt && !serieTxt) {
                            exigir(tipo, 'Complete el accesorio o elimínelo antes de guardar.');
                            exigir(marca, 'La marca del accesorio es obligatoria.');
                            exigir(serie, 'El número de serie del accesorio es obligatorio.');
                            return;
                        }

                        exigir(tipo, 'El tipo del accesorio es obligatorio.');
                        if (tipoTxt === 'OTRO') {
                            exigir(personalizado, 'Especifique el tipo de accesorio.');
                        }
                        exigir(marca, 'La marca del accesorio es obligatoria.');
                        exigir(serie, 'El número de serie del accesorio es obligatorio.');
                        exigir(estado, 'El estado del accesorio es obligatorio.');
                    });
                }

                if (primero) {
                    event.preventDefault();
                    actualizarBloqueoParte1();
                    primero.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    setTimeout(function () { primero.focus(); }, 200);
                    return;
                }
                @if(!($equipo->exists ?? false))
                    localStorage.setItem('equipos_filtros_nuevo_equipo', '1');
                    localStorage.setItem('equipos_filtros_estado_nuevo_equipo', '1');
                @endif
            });
        }

        mostrarEspecificaciones();

    });
</script>

{{-- ===================================================== --}}
{{-- #ACCESORIO_EXISTENTE — MODAL DE BÚSQUEDA Y SELECCIÓN   --}}
{{-- ===================================================== --}}
@php
    // Restaurar la selección si el formulario volvió con errores de validación.
    $idsExistentesOld = collect(old('accesorios_existentes', []))
        ->filter(fn ($id) => ctype_digit((string) $id))
        ->map(fn ($id) => (int) $id)
        ->unique()
        ->values();

    $accesoriosExistentesOld = $idsExistentesOld->isEmpty()
        ? collect()
        : \App\Models\AccesoriosEquipo::whereIn('id', $idsExistentesOld)
            ->get(['id', 'equipo_id', 'tipo', 'marca', 'modelo', 'num_serie', 'estado']);
@endphp

<div class="modal fade" id="modalAccesorioExistente" tabindex="-1"
    aria-labelledby="modalAccesorioExistenteLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">

            <div class="modal-header encabezado-verde">
                <h5 class="modal-title" id="modalAccesorioExistenteLabel">
                    <i class="bi bi-search"></i>
                    AGREGAR ACCESORIO EXISTENTE
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>

            <div class="modal-body">
                <label for="buscar_accesorio_existente" class="form-label">BUSCAR ACCESORIO</label>
                <input type="text" id="buscar_accesorio_existente" class="form-control campo-mayusculas"
                    placeholder="ID, TIPO, MARCA, MODELO O N.º DE SERIE" autocomplete="off">
                <div class="form-text">
                    Solo se muestran accesorios disponibles: sin equipo asignado, sin préstamo activo y no dados de baja.
                </div>

                <div id="resultados_accesorio_existente" class="mt-3">
                    <div class="text-muted small text-center py-3">
                        <i class="bi bi-info-circle"></i>
                        ESCRIBA PARA BUSCAR EN EL INVENTARIO DE ACCESORIOS.
                    </div>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x-circle"></i>
                    CANCELAR
                </button>
                <button type="button" id="confirmar_accesorio_existente" class="btn btn-primary" disabled>
                    <i class="bi bi-check2-circle"></i>
                    AGREGAR SELECCIONADO
                </button>
            </div>

        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {

        const modalEl = document.getElementById('modalAccesorioExistente');
        const botonAbrir = document.getElementById('agregar-accesorio-existente');
        const botonAgregarNuevo = document.getElementById('agregar-accesorio');
        const contenedorExistentes = document.getElementById('accesorios-existentes-container');
        const contenedorNuevos = document.getElementById('accesorios-container');
        const mensajeVacio = document.getElementById('sin-accesorios');
        const inputBuscar = document.getElementById('buscar_accesorio_existente');
        const resultados = document.getElementById('resultados_accesorio_existente');
        const botonConfirmar = document.getElementById('confirmar_accesorio_existente');

        if (!modalEl || !botonAbrir || !contenedorExistentes || typeof bootstrap === 'undefined') return;

        // Se mueve al <body> para que el modal no quede dentro del <form>
        // (evita envíos con Enter y recortes por overflow de la tarjeta).
        document.body.appendChild(modalEl);
        const modal = new bootstrap.Modal(modalEl);

        // Se reutiliza la búsqueda existente del módulo de préstamos, que ya
        // excluye accesorios con préstamo ACTIVO o de equipos dados de baja.
        const urlBuscar = @json(route('prestamos.buscarAccesorios'));
        const equipoActualId = @json(($equipo->exists ?? false) ? $equipo->id : null);
        const iniciales = @json($accesoriosExistentesOld);

        const formulario = contenedorExistentes.closest('form');
        let seleccionado = null;
        let temporizador = null;
        let ultimoTermino = '';

        function escaparHtml(valor) {
            return String(valor ?? '').replace(/[&<>"']/g, function (c) {
                return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
            });
        }

        function texto(valor) {
            const t = String(valor ?? '').trim();
            return t === '' ? '—' : t;
        }

        // Estado solo para mostrar: siempre en MAYÚSCULAS (no cambia el valor guardado).
        function textoEstado(valor) {
            return texto(valor).toLocaleUpperCase('es-PE');
        }

        // IDs que ya están en la Parte 3 (accesorios del equipo + existentes seleccionados).
        function idsEnFormulario() {
            const ids = new Set();
            if (contenedorNuevos) {
                contenedorNuevos.querySelectorAll('input[name$="[id]"]').forEach(function (el) {
                    if (el.value) ids.add(String(el.value));
                });
            }
            contenedorExistentes.querySelectorAll('input[name="accesorios_existentes[]"]').forEach(function (el) {
                ids.add(String(el.value));
            });
            return ids;
        }

        function actualizarMensajeVacio() {
            if (!mensajeVacio) return;
            const hay = (contenedorNuevos && contenedorNuevos.querySelector('.accesorio-item'))
                || contenedorExistentes.querySelector('.accesorio-existente-item');
            mensajeVacio.style.display = hay ? 'none' : 'block';
        }

        function marcarCambios() {
            if (formulario) formulario.dispatchEvent(new Event('change', { bubbles: true }));
        }

        function campoSoloLectura(etiqueta, valor, columnas) {
            return `
                <div class="${columnas} mb-2">
                    <label class="form-label">${etiqueta}</label>
                    <input type="text" class="form-control" value="${escaparHtml(texto(valor))}" readonly tabindex="-1">
                </div>`;
        }

        function agregarFila(accesorio) {
            const id = String(accesorio.id);
            if (idsEnFormulario().has(id)) return false; // Evitar duplicados.

            const fila = document.createElement('div');
            fila.className = 'accesorio-existente-item border border-primary-subtle rounded p-3 mb-3';
            fila.dataset.accesorioId = id;
            fila.innerHTML = `
                <input type="hidden" name="accesorios_existentes[]" value="${escaparHtml(id)}">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="badge text-bg-primary">
                        <i class="bi bi-box-seam"></i> ACCESORIO EXISTENTE
                    </span>
                    <span class="small text-muted">ID ${escaparHtml(id)}</span>
                </div>
                <div class="row">
                    ${campoSoloLectura('TIPO', accesorio.tipo, 'col-md-2')}
                    ${campoSoloLectura('MARCA', accesorio.marca, 'col-md-2')}
                    ${campoSoloLectura('MODELO', accesorio.modelo, 'col-md-2')}
                    ${campoSoloLectura('NÚMERO DE SERIE', accesorio.num_serie, 'col-md-3')}
                    ${campoSoloLectura('ESTADO', textoEstado(accesorio.estado), 'col-md-2')}
                    <div class="col-12 col-md-1 mb-2 d-flex align-items-end justify-content-center">
                        <button type="button" class="btn btn-outline-danger btn-quitar-existente"
                            title="QUITAR DE LA SELECCIÓN (NO SE ELIMINA DEL INVENTARIO)">
                            <i class="bi bi-x-lg"></i>
                        </button>
                    </div>
                </div>`;
            contenedorExistentes.appendChild(fila);
            actualizarMensajeVacio();
            return true;
        }

        // Quitar de la selección: solo retira la fila; el accesorio sigue en el inventario.
        // Pide confirmación con SweetAlert2 (misma convención que "Eliminar accesorio").
        contenedorExistentes.addEventListener('click', function (event) {
            const boton = event.target.closest('.btn-quitar-existente');
            if (!boton) return;
            const fila = boton.closest('.accesorio-existente-item');
            if (!fila) return;

            // Evita abrir varias confirmaciones por clics rápidos.
            if (fila.dataset.confirmandoQuitar === '1') return;
            fila.dataset.confirmandoQuitar = '1';
            boton.disabled = true;

            function quitar() {
                fila.remove();
                actualizarMensajeVacio();
                marcarCambios();
            }

            function cancelar() {
                delete fila.dataset.confirmandoQuitar;
                boton.disabled = false;
            }

            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'warning',
                    title: '¿QUITAR ESTE ACCESORIO?',
                    text: '¿Estás seguro de que deseas quitar este accesorio de la selección?',
                    showCancelButton: true,
                    confirmButtonColor: '#dc3545',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'SÍ, QUITAR',
                    cancelButtonText: 'CANCELAR',
                    reverseButtons: true
                }).then(function (r) {
                    if (r.isConfirmed) quitar(); else cancelar();
                });
            } else if (confirm('¿Estás seguro de que deseas quitar este accesorio de la selección?')) {
                quitar();
            } else {
                cancelar();
            }
        });

        function mensajeResultados(html) {
            resultados.innerHTML = `<div class="text-muted small text-center py-3">${html}</div>`;
        }

        function elegir(accesorio, filaTabla) {
            seleccionado = accesorio;
            resultados.querySelectorAll('tr.fila-resultado').forEach(function (tr) {
                tr.classList.remove('table-primary');
            });
            if (filaTabla) filaTabla.classList.add('table-primary');
            botonConfirmar.disabled = !accesorio;
        }

        function pintarResultados(lista) {
            seleccionado = null;
            botonConfirmar.disabled = true;

            // Solo accesorios sueltos, o del mismo equipo si fueron retirados antes de guardar.
            const disponibles = lista.filter(function (a) {
                return a.equipo_id === null
                    || (equipoActualId !== null && Number(a.equipo_id) === Number(equipoActualId));
            });

            if (!disponibles.length) {
                mensajeResultados('<i class="bi bi-exclamation-circle"></i> NO SE ENCONTRARON ACCESORIOS DISPONIBLES.');
                return;
            }

            const yaAgregados = idsEnFormulario();

            const filas = disponibles.map(function (a) {
                const agregado = yaAgregados.has(String(a.id));
                return `
                    <tr class="fila-resultado ${agregado ? 'text-muted' : ''}" data-id="${escaparHtml(a.id)}"
                        style="cursor: ${agregado ? 'not-allowed' : 'pointer'};">
                        <td>${escaparHtml(a.id)}</td>
                        <td>${escaparHtml(texto(a.tipo))}</td>
                        <td>${escaparHtml(texto(a.marca))}</td>
                        <td>${escaparHtml(texto(a.modelo))}</td>
                        <td>${escaparHtml(texto(a.num_serie))}</td>
                        <td>${agregado
                            ? '<span class="badge text-bg-secondary">YA AGREGADO</span>'
                            : escaparHtml(textoEstado(a.estado))}</td>
                    </tr>`;
            }).join('');

            resultados.innerHTML = `
                <div class="table-responsive">
                    <table class="table table-sm table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>ID</th><th>TIPO</th><th>MARCA</th><th>MODELO</th><th>N.º SERIE</th><th>ESTADO</th>
                            </tr>
                        </thead>
                        <tbody>${filas}</tbody>
                    </table>
                </div>
                <div class="form-text">Haga clic para seleccionar; doble clic para agregar directamente.</div>`;

            resultados.querySelectorAll('tr.fila-resultado').forEach(function (tr) {
                const accesorio = disponibles.find(function (a) { return String(a.id) === tr.dataset.id; });
                if (!accesorio || yaAgregados.has(String(accesorio.id))) return;
                tr.addEventListener('click', function () { elegir(accesorio, tr); });
                tr.addEventListener('dblclick', function () { elegir(accesorio, tr); confirmar(); });
            });
        }

        async function buscar(termino) {
            ultimoTermino = termino;

            if (termino === '') {
                seleccionado = null;
                botonConfirmar.disabled = true;
                mensajeResultados('<i class="bi bi-info-circle"></i> ESCRIBA PARA BUSCAR EN EL INVENTARIO DE ACCESORIOS.');
                return;
            }

            mensajeResultados('Buscando accesorios...');

            try {
                const parametros = new URLSearchParams({ buscar: termino });
                const respuesta = await fetch(`${urlBuscar}?${parametros.toString()}`, {
                    headers: { 'Accept': 'application/json' }
                });
                if (!respuesta.ok) throw new Error('Error en la búsqueda.');
                const lista = await respuesta.json();

                // Evitar mostrar respuestas antiguas.
                if (termino !== ultimoTermino) return;

                pintarResultados(Array.isArray(lista) ? lista : []);
            } catch (error) {
                mensajeResultados('<span class="text-danger"><i class="bi bi-x-octagon"></i> NO SE PUDO REALIZAR LA BÚSQUEDA. INTÉNTELO NUEVAMENTE.</span>');
            }
        }

        function confirmar() {
            if (!seleccionado) return;
            if (agregarFila(seleccionado)) marcarCambios();
            modal.hide();
        }

        botonAbrir.addEventListener('click', function () {
            // Respeta el bloqueo de la Parte 3 (mismo estado que el botón de accesorio nuevo).
            if (botonAgregarNuevo && botonAgregarNuevo.disabled) return;
            inputBuscar.value = '';
            buscar('');
            modal.show();
        });

        modalEl.addEventListener('shown.bs.modal', function () { inputBuscar.focus(); });

        inputBuscar.addEventListener('input', function () {
            clearTimeout(temporizador);
            const termino = inputBuscar.value.trim();
            temporizador = setTimeout(function () { buscar(termino); }, 300);
        });

        inputBuscar.addEventListener('keydown', function (event) {
            if (event.key !== 'Enter') return;
            event.preventDefault();
            if (seleccionado) confirmar();
        });

        // Escape solo cierra el modal (no debe activar el "retroceder" de aviso-cambios).
        modalEl.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') event.stopPropagation();
        });

        botonConfirmar.addEventListener('click', confirmar);

        // Mantener el botón con el mismo estado habilitado/deshabilitado que "AGREGAR ACCESORIO".
        if (botonAgregarNuevo) {
            const sincronizar = function () { botonAbrir.disabled = botonAgregarNuevo.disabled; };
            sincronizar();
            new MutationObserver(sincronizar).observe(botonAgregarNuevo, { attributes: true, attributeFilter: ['disabled'] });
        }

        // Restaurar selección tras un error de validación.
        (iniciales || []).forEach(agregarFila);
        actualizarMensajeVacio();
    });
</script>

{{-- Estilos --}}
<style>/*
    .ubicacion-vacia {
        border-color: #dc3545;
        color: #dc3545;
    }

    .ubicacion-vacia option {
        color: #212529;
    }*//* =====================================================
       COMBOBOX DE TIPOS DE ACCESORIOS
       ===================================================== */




    .contenedor-tipo-accesorio {
        position: relative;
        z-index: 1000;
    }/*
     * Permitir que el dropdown salga de la fila
     * sin ser recortado.
     */


    .accesorio-item {
        overflow: visible !important;
    }

    .accesorio-item .row {
        overflow: visible !important;
    }

    #accesorios-container {
        overflow: visible !important;
    }/*
     * LISTA DEL COMBOBOX
     *
     * Aproximadamente 6 opciones visibles.
     * Si existen más, aparece scrollbar.
     */


    .lista-tipos-accesorio {
        position: absolute !important;
        top: 100%;
        left: 0;
        width: 100%;

        max-height: 240px;
        overflow-y: auto;
        overflow-x: hidden;

        background: white;
        border: 1px solid #dee2e6;
        border-radius: 0.375rem;
        box-shadow: 0 0.25rem 0.5rem rgba(0, 0, 0, 0.15);

        z-index: 99999 !important;
    }/*
     * Cada opción del combobox
     */


    .opcion-tipo-accesorio {
        padding: 8px 12px;
        cursor: pointer;
        white-space: nowrap;
    }

    .opcion-tipo-accesorio:hover {
        background-color: #f0f0f0;
    }

    .card,
    .card-body,
    #accesorios-container,
    .accesorio-item,
    .accesorio-item .row {
        overflow: visible !important;
    }

    .btn-eliminar-accesorio {
        width: 36px !important;
        height: 36px !important;
        min-width: 36px !important;
        max-width: 36px !important;
        min-height: 36px !important;
        max-height: 36px !important;

        padding: 0 !important;
        margin: 0 !important;

        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;

        flex: 0 0 40px !important;
    }</style>