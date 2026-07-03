@extends('layouts.admin')

@section('content')

<x-page-header title="Editar cargo" subtitle="{{ $cargo->cargo }}">
    <x-slot:actions>
        <a href="{{ route('identification.organigrama.index') }}" class="btn btn-secondary">Volver</a>
    </x-slot:actions>
</x-page-header>

<x-alert />

<x-card>
    <form method="POST" action="{{ route('identification.organigrama.update', $cargo) }}">
        @csrf @method('PUT')
        @include('modules.identification.organigrama._form', ['cargo' => $cargo])
        <button type="submit" class="btn btn-success">Actualizar</button>
    </form>
</x-card>

@endsection
