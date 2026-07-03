@extends('layouts.admin')

@section('content')

<x-page-header title="Organigrama del colegio" subtitle="Estructura de cargos desde el director hasta el personal">
    <x-slot:actions>
        <a href="{{ route('identification.organigrama.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> Agregar cargo</a>
        <a href="{{ route('identification.index') }}" class="btn btn-secondary">Fotochecks</a>
    </x-slot:actions>
</x-page-header>

<x-alert />

<x-card title="Esquema organizacional">
    @forelse($cargos as $nodo)
        @include('modules.identification.organigrama._nodo', ['nodo' => $nodo, 'nivel' => 0])
    @empty
        <p class="text-muted text-center py-4">
            No hay cargos registrados. Agregue al director y el resto del personal.
        </p>
    @endforelse
</x-card>

@endsection
