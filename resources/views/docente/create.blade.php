@extends('layouts.app')

@section('template_title')
    {{ __('Crear') }} Docente
@endsection

@section('content')
    <section class="content container-fluid">
        <div class="row">
            <div class="col-md-12">

                <div class="card card-default">
                    <div class="card-header">
                        <span class="card-title">{{ __('Registrar') }} Solicitante | Docente</span>
                    </div>
                    <div class="card-body bg-success-subtle">
                        <form method="POST" action="{{ route('docentes.store') }}"  role="form" enctype="multipart/form-data">
                            @csrf

                            @include('docente.form')

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>@endsection
@include('aviso-cambios')
