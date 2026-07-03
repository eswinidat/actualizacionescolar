@extends('layouts.admin')

@section('content')

<x-page-header title="Registrar visitante">
    <x-slot:actions>
        <a href="{{ route('identification.visitantes.index') }}" class="btn btn-secondary">Volver</a>
    </x-slot:actions>
</x-page-header>

<x-alert />

<x-card>
    <form method="POST" action="{{ route('identification.visitantes.store') }}">
        @csrf
        @include('modules.identification.visitantes._form')
        <button type="submit" class="btn btn-success">Guardar</button>
    </form>
</x-card>

@endsection
