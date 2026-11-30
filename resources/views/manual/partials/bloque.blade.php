{{-- Un bloque de contenido del manual (tipos del JSON: p, sub, ul, ol, tabla, nota, captura). --}}
@php
    $f = fn ($t) => \App\Http\Controllers\ManualController::formato($t);
    $tipo = $bloque['t'] ?? '';
@endphp

@switch($tipo)
    @case('p')
        <p>{!! $f($bloque['x'] ?? '') !!}</p>
        @break

    @case('sub')
        <h4 class="man-sub">{!! $f($bloque['x'] ?? '') !!}</h4>
        @break

    @case('ul')
        <ul class="man-lista">
            @foreach ($bloque['items'] ?? [] as $item)
                <li>{!! $f($item) !!}</li>
            @endforeach
        </ul>
        @break

    @case('ol')
        <ol class="man-lista man-lista-num">
            @foreach ($bloque['items'] ?? [] as $item)
                <li>{!! $f($item) !!}</li>
            @endforeach
        </ol>
        @break

    @case('tabla')
        <div class="table-responsive">
            <table class="table man-tabla">
                <thead>
                    <tr>
                        @foreach ($bloque['cab'] ?? [] as $cab)
                            <th scope="col">{!! $f($cab) !!}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach ($bloque['filas'] ?? [] as $fila)
                        <tr>
                            @foreach ($fila as $i => $celda)
                                @if ($i === 0)
                                    <th scope="row">{!! $f($celda) !!}</th>
                                @else
                                    <td>{!! $f($celda) !!}</td>
                                @endif
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @break

    @case('nota')
        @php $esImportante = ($bloque['tipo'] ?? '') === 'importante'; @endphp
        <div class="man-nota {{ $esImportante ? 'man-nota-importante' : 'man-nota-consejo' }}" role="note">
            <strong>{{ $esImportante ? 'Importante' : 'Consejo' }}</strong>
            <span>{!! $f($bloque['x'] ?? '') !!}</span>
        </div>
        @break

    @case('captura')
        @php
            $nCaptura = ($nCaptura ?? 0);
            $archivo = isset($bloque['archivo']) ? basename($bloque['archivo']) : null;
            $existe = $archivo && is_file(public_path('manual/img/' . $archivo));
        @endphp
        <figure class="man-figura {{ $existe ? '' : 'man-figura-pendiente' }}" id="fig-{{ $nCaptura }}">
            @if ($existe)
                <img src="{{ asset('manual/img/' . $archivo) }}" alt="{{ $bloque['pie'] ?? '' }}" class="img-fluid" loading="lazy">
            @else
                <div class="man-captura-pendiente">
                    <i class="bi bi-image" aria-hidden="true"></i>
                    <div>
                        <strong>Captura pendiente</strong>
                        @if (! empty($bloque['pantalla']))
                            <small>Pantalla a capturar: {{ $bloque['pantalla'] }}</small>
                        @endif
                    </div>
                </div>
            @endif
            <figcaption><strong>Figura {{ $nCaptura }}.</strong> {{ $bloque['pie'] ?? '' }}</figcaption>
        </figure>
        @break
@endswitch
