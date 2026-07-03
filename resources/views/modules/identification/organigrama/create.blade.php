@extends('layouts.admin')

@section('content')

<x-page-header title="Agregar cargo al organigrama">
    <x-slot:actions>
        <a href="{{ route('identification.organigrama.index') }}" class="btn btn-secondary">Volver</a>
    </x-slot:actions>
</x-page-header>

<x-alert />

<x-card>
    <form method="POST" action="{{ route('identification.organigrama.store') }}">
        @csrf
        @include('modules.identification.organigrama._form')
        <button type="submit" class="btn btn-success">Guardar</button>
    </form>
</x-card>

@endsection
