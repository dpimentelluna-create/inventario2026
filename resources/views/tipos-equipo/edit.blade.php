@extends('layouts.app')

@section('template_title')
    {{ __('Actualizar') }} Tipos Equipo
@endsection

@section('content')
    <section class="content container-fluid">
        <div class="">
            <div class="col-md-12">

                <div class="card card-default">
                    <div class="card-header">
                        <span class="card-title">{{ __('Actualizar') }} Tipos Equipo</span>
                    </div>
                    <div class="card-body bg-success-subtle">
                        <form method="POST" action="{{ route('tipos-equipo.update', $tiposEquipo->id) }}"  role="form" enctype="multipart/form-data">
                            {{ method_field('PATCH') }}
                            @csrf

                            @include('tipos-equipo.form')

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>@endsection
@include('aviso-cambios')
