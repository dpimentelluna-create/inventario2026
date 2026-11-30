<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <style>
        @page {
            size: A4 portrait;
            margin: 28px 36px 24px 36px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #000;
        }

        h1,
        h2 {
            text-align: center;
            margin: 0;
        }

        h1 {
            font-size: 15px;
        }

        h2 {
            font-size: 14px;
            margin: 4px 0 12px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 5px 6px;
        }

        .seccion {
            background: #1F4E79;
            color: #fff;
            font-weight: bold;
            text-align: center;
        }

        .label {
            width: 18%;
            font-weight: bold;
            background: #f3f3f3;
        }

        .cabecera {
            background: #D6A84F;
            font-weight: bold;
            text-align: center;
            vertical-align: middle;
        }

        .medio {
            text-align: center;
            vertical-align: middle;
        }

        .legal {
            font-size: 12px;
            text-align: justify;
        }

        .firmas {
            table-layout: fixed;
            width: 100%;
        }

        .firmas th,
        .firmas td {
            width: 33.33%;
            text-align: center;
            vertical-align: top;
        }

        .firmas td.espacio-firma {
            height: 100px;
            vertical-align: bottom;
            padding: 0 6px 6px 6px;
        }

        .firmas td.espacio-firma .linea-firma {
            display: block;
            width: 100%;
            margin: 0;
            border-top: 1px solid #000;
            padding-top: 4px;
            font-size: 9px;
            text-align: center;
        }

        .detalle-acc {
            width: 100%;
            table-layout: fixed;
            border-collapse: collapse;
            margin-bottom: 12px;
            font-size: 8.5px;
        }

        .tabla-especificaciones {
            width: 100%;
            table-layout: fixed;
            border-collapse: collapse;
            margin-bottom: 7px;
            font-size: 8.5px;
        }

        .tabla-especificaciones td {
            padding: 3px 4px;
            vertical-align: middle;
            overflow-wrap: break-word;
        }

        .col-especificaciones {
            width: 70%;
        }

        .col-color {
            width: 15%;
        }

        .col-estado {
            width: 15%;
        }

        .tabla-obs td.obs-linea {
            font-size: 9px;
            line-height: 1.25;
            overflow-wrap: break-word;
        }

        /* Tablas apiladas que forman un solo bloque visual: sin separación ni doble borde. */
        .tabla-unida {
            margin-bottom: 0;
            page-break-inside: avoid;
        }

        .tabla-unida td {
            border-top: none;
        }

        .tabla-unida .seccion {
            border-top: 1px solid #000;
        }

        .tabla-especificaciones.tabla-ultima {
            margin-bottom: 12px;
        }

        .tabla-legal,
        .firmas {
            page-break-inside: avoid;
        }

        .fila-observaciones {
            font-size: 8.5px;
            line-height: 1.2;
        }
    </style>
</head>

<body>
    @php
    $docente = $prestamo->docente;
    $fecha = $prestamo->fecha ? $prestamo->fecha->format('d/m/Y') : '';
    $nombreSolicitante = mb_strtoupper(trim(($docente->nombres ?? '') . ' ' . ($docente->apellidos ?? '')));
    @endphp

    <table style="width: 100%; margin-bottom: 8px; border-collapse: collapse;">
        <tr>
            <td style="width: 20%; border: none; text-align: left; vertical-align: middle;">
                <img src="{{ public_path('logo/logo.jpg') }}" width="85" height="85">
            </td>
            <td style="width: 60%; border: none; text-align: center; vertical-align: middle;">
                <h1>INSTITUCION EDUCATIVA 88021 "ALFONSO UGARTE"</h1>
                <h2>ACTA DE ENTREGA DE EQUIPOS DE COMPUTO</h2>
            </td>
            <td style="width: 20%; border: none; text-align: right; vertical-align: middle;">
                <img src="{{ public_path('logo/jorgada.jpg') }}" width="75" height="75">
            </td>
        </tr>
    </table>

    <table>
        <tr>
            <td class="seccion" colspan="2">DATOS PERSONALES BENEFICIARIO</td>
        </tr>
        <tr>
            <td class="label">NOMBRES</td>
            <td>{{ mb_strtoupper($docente->nombres ?? '') }}</td>
        </tr>
        <tr>
            <td class="label">APELLIDOS</td>
            <td>{{ mb_strtoupper($docente->apellidos ?? '') }}</td>
        </tr>
        <tr>
            <td class="label">DNI</td>
            <td>{{ $docente->dni ?? '' }}</td>
        </tr>
        <tr>
            <td class="label">CORREO</td>
            <td>{{ mb_strtoupper($docente->correo ?? '') }}</td>
        </tr>
        <tr>
            <td class="label">CELULAR</td>
            <td>{{ $docente->celular ?? '' }}</td>
        </tr>
    </table>

    <table>
        <tr>
            <td class="seccion" colspan="7">DATOS DEL EQUIPO</td>
        </tr>
        <tr>
            <th class="cabecera" rowspan="2">EQUIPO</th>
            <th class="cabecera" rowspan="2">MARCA</th>
            <th class="cabecera" rowspan="2">MODELO</th>
            <th class="cabecera" rowspan="2">SERIE</th>
            <th class="cabecera" colspan="3">ACCESORIOS</th>
        </tr>
        <tr>
            <th class="cabecera">TIPO</th>
            <th class="cabecera">MARCA</th>
            <th class="cabecera">SERIE</th>
        </tr>
        @forelse ($prestamo->prestamoEquipos as $prestamoEquipo)
        @php
        $equipo = $prestamoEquipo->equipo;
        $accesorios = $prestamoEquipo->prestamoAccesorios;
        $filas = max($accesorios->count(), 1);
        @endphp
        @for ($i = 0; $i < $filas; $i++)
            @php $filaAcc=$accesorios[$i] ?? null; @endphp
            <tr>
            @if ($i === 0)
            <td class="medio" rowspan="{{ $filas }}">{{ mb_strtoupper($equipo->tipoEquipo->nombre ?? '-') }}</td>
            <td class="medio" rowspan="{{ $filas }}">{{ mb_strtoupper($equipo->marca ?? '-') }}</td>
            <td class="medio" rowspan="{{ $filas }}">{{ mb_strtoupper($equipo->modelo ?? '-') }}</td>
            <td class="medio" rowspan="{{ $filas }}">{{ mb_strtoupper($equipo->num_serie ?? '-') }}</td>
            @endif
            <td class="medio">{{ mb_strtoupper($filaAcc->accesorioEquipo->tipo ?? '-') }}</td>
            <td class="medio">{{ mb_strtoupper($filaAcc->accesorioEquipo->marca ?? '-') }}</td>
            <td class="medio">{{ mb_strtoupper($filaAcc->accesorioEquipo->num_serie ?? '-') }}</td>
            </tr>
            @endfor
            @empty
            <tr>
                <td class="medio" colspan="7">SIN EQUIPOS REGISTRADOS</td>
            </tr>
            @endforelse

    </table>


    @php
        // Cada categoría se lee exclusivamente de su propia columna.
        $limpiar = fn ($v) => mb_strtoupper(trim((string) $v));

        $lineasObservacionPrestamo = [];

        // 1. Observación general del préstamo.
        $generalPrestamo = $limpiar($prestamo->observacion ?? '');

        if ($generalPrestamo !== '') {
            $lineasObservacionPrestamo[] = [
                'etiqueta' => 'OBS. GENERAL:',
                'observacion' => $generalPrestamo,
            ];
        }

        // 2. Observaciones particulares de equipos y accesorios.
        foreach ($prestamo->prestamoEquipos as $prestamoEquipo) {
            $equipo = $prestamoEquipo->equipo;

            $obsEquipoPrestamo = $limpiar($prestamoEquipo->observacion ?? '');

            if ($obsEquipoPrestamo !== '') {
                $nombreEquipo = trim(
                    $limpiar($equipo->tipoEquipo->nombre ?? 'EQUIPO') . ' ' .
                    $limpiar($equipo->marca ?? '')
                );

                $lineasObservacionPrestamo[] = [
                    'etiqueta' => 'OBS. DEL EQUIPO - ' . $nombreEquipo . ':',
                    'observacion' => $obsEquipoPrestamo,
                ];
            }

            // 3. Observaciones particulares de accesorios.
            foreach ($prestamoEquipo->prestamoAccesorios as $filaAcc) {
                $acc = $filaAcc->accesorioEquipo;

                $obsAccPrestamo = $limpiar($filaAcc->observacion ?? '');

                if ($obsAccPrestamo !== '') {
                    $nombreAccesorio = trim(
                        $limpiar($acc->tipo ?? 'ACCESORIO') . ' ' .
                        $limpiar($acc->marca ?? '')
                    );

                    $lineasObservacionPrestamo[] = [
                        'etiqueta' => 'OBS. DEL ACCESORIO - ' . $nombreAccesorio . ':',
                        'observacion' => $obsAccPrestamo,
                    ];
                }
            }
        }
    @endphp

    {{-- Mostrar la sección únicamente si existe alguna observación. --}}
    @if (count($lineasObservacionPrestamo) > 0)
        <table class="tabla-obs">
            <tr>
                <td class="seccion">OBSERVACIONES PRÉSTAMO</td>
            </tr>

            @foreach ($lineasObservacionPrestamo as $linea)
                <tr>
                    <td class="obs-linea">
                        <strong>{{ $linea['etiqueta'] }}</strong>&nbsp;
                        {{ $linea['observacion'] }}
                    </td>
                </tr>
            @endforeach
        </table>
    @endif

    {{-- ESPECIFICACIONES GENERALES: características técnicas, color, estado y observaciones TÉCNICAS --}}
    <table class="tabla-especificaciones tabla-unida">
        <tr>
            <td class="seccion">ESPECIFICACIONES GENERALES EQUIPO</td>
        </tr>
    </table>

    @foreach ($prestamo->prestamoEquipos as $prestamoEquipo)
        @php
        $equipo = $prestamoEquipo->equipo;
        $laptop = $equipo->especificacionesLaptops;
        $otro = $equipo->especificacionesEquipo;

        $tipo = mb_strtoupper($equipo->tipoEquipo->nombre ?? 'EQUIPO');

        $especificaciones = mb_strtoupper(
        implode(' | ', array_filter([
        $laptop->procesador ?? null,
        $laptop->ram ?? null,
        $laptop->disco_duro ?? null,
        $otro->descripcion ?? null,
        ]))
        ) ?: '-';

        $color = mb_strtoupper($laptop->color ?? $otro->color ?? '-');

        $estado = mb_strtoupper(
        $prestamoEquipo->estado
        ?? $laptop->estado
        ?? $otro->estado
        ?? '-'
        );

        // Observaciones TÉCNICAS (especificaciones), cada una con su etiqueta.
        $obsTecnicaLaptop = $limpiar($laptop->observaciones ?? '');
        $obsTecnicaEquipo = $limpiar($otro->observaciones ?? '');
        @endphp

        <table class="tabla-especificaciones tabla-unida {{ $loop->last ? 'tabla-ultima' : '' }}">
        {{-- Fila auxiliar para establecer los anchos de las columnas en DomPDF --}}
        <tr>
            <td style="width: 70%; height: 0; padding: 0; border: none; font-size: 0;"></td>
            <td style="width: 15%; height: 0; padding: 0; border: none; font-size: 0;"></td>
            <td style="width: 15%; height: 0; padding: 0; border: none; font-size: 0;"></td>
        </tr>
        <tr>
            <td width="70%" style="width: 70%;" class="col-especificaciones">
                <strong>{{ $tipo }}:</strong> {{ $especificaciones }}
            </td>

            <td width="15%" style="width: 15%;" class="col-color">
                <strong>COLOR:</strong> {{ $color }}
            </td>

            <td width="15%" style="width: 15%;" class="col-estado">
                <strong>ESTADO:</strong> {{ $estado }}
            </td>
        </tr>

        <tr>
            <td colspan="3" class="fila-observaciones">
                <strong>OBSERVACIONES TÉCNICAS:</strong>
                @if ($obsTecnicaLaptop === '' && $obsTecnicaEquipo === '')
                -
                @else
                @if ($obsTecnicaLaptop !== '') <em>(LAPTOP)</em> {{ $obsTecnicaLaptop }} @endif
                @if ($obsTecnicaEquipo !== '') <em>(EQUIPO)</em> {{ $obsTecnicaEquipo }} @endif
                @endif
            </td>
        </tr>
        </table>
        @endforeach

    {{-- DETALLE ACCESORIOS: tipo, estado y observación del accesorio en el préstamo --}}
    <table class="detalle-acc tabla-unida">
        <tr>
            <td class="seccion">DETALLE ACCESORIOS</td>
        </tr>
    </table>
    @php $hayAccesorios = false; @endphp
    @foreach ($prestamo->prestamoEquipos as $prestamoEquipo)
    @foreach ($prestamoEquipo->prestamoAccesorios as $filaAcc)
    @php
    $hayAccesorios = true;
    $acc = $filaAcc->accesorioEquipo;
    $obsAccPrestamo = $limpiar($filaAcc->observacion);
    @endphp
    <table class="detalle-acc tabla-unida">
        <tr>
            <td style="width: 60%; height: 0; padding: 0; border: none; font-size: 0;"></td>
            <td style="width: 40%; height: 0; padding: 0; border: none; font-size: 0;"></td>
        </tr>
        <tr>
            <td><strong>TIPO:</strong> {{ mb_strtoupper($acc->tipo ?? '-') }}</td>
            <td><strong>ESTADO:</strong> {{ mb_strtoupper($filaAcc->estado ?? $acc->estado ?? '-') }}</td>
        </tr>
        @if ($obsAccPrestamo !== '')
            <tr>
                <td colspan="2" class="fila-observaciones">
                    <strong>OBSERVACIONES:</strong>&nbsp;{{ $obsAccPrestamo }}
                </td>
            </tr>
        @endif
    </table>
    @endforeach
    @endforeach
    @if (!$hayAccesorios)
    <table class="detalle-acc tabla-unida">
        <tr>
            <td class="medio">SIN ACCESORIOS</td>
        </tr>
    </table>
    @endif
    <div style="height: 12px;"></div>

    {{-- TEXTO LEGAL FIJO (no contiene observaciones ingresadas por el usuario) --}}
    <table class="tabla-legal">
        <tr>
            <td class="seccion">OBSERVACIONES</td>
        </tr>
        <tr>
            <td class="legal">
                Certifico que los elementos detallados en el presente documento, me han sido entregados para mi cuidado y custodia con el próposito de cumplir con las tareas y asignaciones propias a mi cargo, siendo estos de mi única y exclusiva responsabilidad. Me comprometo a usar correctamente los equipos y solo para uso de los fines establecidos, a no instalar ni permitir la instalacion de software por personas ajenas al grupo interno de trabajo de soporte técnico.
            </td>
        </tr>
    </table>

    <table class="firmas">
        <tr>
            <td class="seccion" colspan="3">ENTREGA DEL EQUIPO</td>
        </tr>
        <tr>
            <th class="cabecera">RECIBE</th>
            <th class="cabecera">ENTREGA</th>
            <th class="cabecera">DEVOLUCION</th>
        </tr>
        {{-- <tr>
            <td>{{ $nombreSolicitante }}</td>
        <td>MICHAEL RAUL CABOS OLIVARES</td>
        <td></td>
        </tr>--}}
        <tr>
            <td class="espacio-firma">
                <div class="linea-firma">FIRMA</div>
            </td>
            <td class="espacio-firma">
                <div class="linea-firma">FIRMA</div>
            </td>
            <td class="espacio-firma">
                <div class="linea-firma">FIRMA</div>
            </td>
        </tr>
        <tr>
            <td>FECHA: {{ $fecha }}</td>
            <td>FECHA: {{ $fecha }}</td>
            <td>FECHA:
                {{ $prestamo->estado === 'TERMINADO' && $prestamo->fecha_fin
                ? $prestamo->fecha_fin->format('d/m/Y')
                : '___ / ___ / _____' }}
            </td>
        </tr>
    </table>
</body>

</html>


<style id="fix-prestamos-dark">
    /* Fondo oscuro + letras blancas visibles en todos los niveles del encabezado */
    table.dataTable thead th,
    table.dataTable thead th *,
    table.dataTable thead td,
    table.dataTable thead td *,
    table thead th,
    table thead th * {
        background-color: #1e293b !important;
        color: #ffffff !important;
        border-color: #334155 !important;
        opacity: 1 !important;
    }

    /* Iconos de ordenamiento de DataTables */
    table.dataTable thead .sorting:before,
    table.dataTable thead .sorting:after,
    table.dataTable thead .sorting_asc:before,
    table.dataTable thead .sorting_asc:after,
    table.dataTable thead .sorting_desc:before,
    table.dataTable thead .sorting_desc:after,
    table.dataTable thead th.dt-orderable-asc .dt-column-order,
    table.dataTable thead th.dt-orderable-desc .dt-column-order {
        color: #cbd5e1 !important;
        opacity: 0.9 !important;
    }

    /* Botones de acciones con mejor contraste en modo oscuro */
    table tbody td .btn,
    table tbody td button,
    table tbody td a.btn {
        opacity: 1 !important;
    }
</style>