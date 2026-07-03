@extends('layouts.admin')

@section('content')

<x-page-header title="Editar visitante">
    <x-slot:actions>
        <a href="{{ route('identification.visitantes.index') }}" class="btn btn-secondary">Volver</a>
    </x-slot:actions>
</x-page-header>

<x-alert />

<x-card>
    <form method="POST" action="{{ route('identification.visitantes.update', $visitante) }}">
        @csrf @method('PUT')
        @include('modules.identification.visitantes._form', ['visitante' => $visitante])
        <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" name="activo" value="1" id="activo" @checked(old('activo', $visitante->activo))>
            <label class="form-check-label" for="activo">Activo</label>
        </div>
        <button type="submit" class="btn btn-success">Actualizar</button>
    </form>
</x-card>

@endsection
