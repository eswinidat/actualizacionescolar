@extends('layouts.admin')

@section('content')

<x-page-header title="Editar modelo de fotocheck" subtitle="{{ $plantilla->nombre }}">
    <x-slot:actions>
        <a href="{{ route('identification.plantillas.index') }}" class="btn btn-secondary">Volver</a>
    </x-slot:actions>
</x-page-header>

<x-alert />

<x-card title="Configuración del carnet">
    <form method="POST" action="{{ route('identification.plantillas.update', $plantilla) }}">
        @csrf @method('PUT')

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Nombre del modelo</label>
                <input type="text" name="nombre" class="form-control" value="{{ old('nombre', $plantilla->nombre) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Encabezado del carnet</label>
                <input type="text" name="encabezado" class="form-control" value="{{ old('encabezado', $plantilla->encabezado) }}">
            </div>
        </div>

        <hr>
        <p class="text-muted small">Asigne un color distinto para cada tipo de persona:</p>

        <div class="row g-3">
            @foreach($tipos as $tipo => $etiqueta)
                @php $campo = 'color_'.$tipo; @endphp
                <div class="col-md-4">
                    <label class="form-label">{{ $etiqueta }}</label>
                    <input type="color" name="{{ $campo }}" class="form-control form-control-color w-100" value="{{ old($campo, $plantilla->$campo) }}">
                </div>
            @endforeach
        </div>

        <div class="row g-3 mt-2">
            <div class="col-md-4">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="mostrar_qr" value="1" id="mostrar_qr" @checked(old('mostrar_qr', $plantilla->mostrar_qr))>
                    <label class="form-check-label" for="mostrar_qr">Mostrar código QR</label>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="activo" value="1" id="activo" @checked(old('activo', $plantilla->activo))>
                    <label class="form-check-label" for="activo">Modelo activo</label>
                </div>
            </div>
        </div>

        <div class="mt-4">
            <button type="submit" class="btn btn-success">Guardar modelo</button>
        </div>
    </form>
</x-card>

@endsection
