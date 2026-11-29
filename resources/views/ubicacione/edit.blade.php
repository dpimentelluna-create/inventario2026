@extends('layouts.app')

@section('template_title')
    Editar Ubicación
@endsection

@section('content')
<section class="content container-fluid">
    <div class="row justify-content-center">
        <div class="col-12 col-md-10 col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header encabezado-verde">
                    <h4 class="mb-0">
                        <i class="bi bi-pencil-square"></i>
                        Editar Ubicación
                    </h4>
                </div>
                <div class="card-body bg-success-subtle">
                    <form method="POST" action="{{ route('ubicaciones.update', $ubicacione->id) }}" role="form">
                        @method('PATCH')
                        @csrf
                        @include('ubicacione.form')
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>@endsection

<style>
    .encabezado-verde {
        background-color: #C3D2F3 !important;
        color: #000000;
        border-bottom: 1px solid #000000;
        text-align: center;
        padding: 15px;
    }
    .card {
        border: 1px solid #000000;
        border-radius: 6px;
        overflow: hidden;
    }
    .form-label {
        font-weight: 600;
        color: #2B54C4;
    }
    .form-control,
    .form-select {
        border: 1px solid #000000;
        border-radius: 5px;
    }
    .form-control:focus,
    .form-select:focus {
        border-color: #2B54C4;
        box-shadow: 0 0 0 0.15rem rgba(43, 84, 196, 0.15);
    }
    .btn {
        min-width: 100px;
    }</style>
@include('aviso-cambios')
