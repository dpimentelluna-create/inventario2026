@extends('layouts.app')

@section('template_title')
    Registrar Accesorio Equipo
@endsection

@section('content')
    <section class="content container-fluid">
        <div class="row">
            <div class="col-md-12">

                <div class="card card-default">
                    <div class="card-header">
                        <span class="card-title">{{ __('Crear') }} Accesorios Equipo</span>
                    </div>
                    <div class="card-body bg-success-subtle">
                        <form method="POST" action="{{ route('accesorios-equipo.store') }}"  role="form" enctype="multipart/form-data">
                            @csrf

                            @include('accesorios-equipo.form')

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>@endsection
@include('aviso-cambios')
