@extends('layouts.admin')

@section('content')

<x-page-header
    title="Detalle del rol"
    subtitle="{{ $role->name }}">

    <x-slot:actions>
        <x-button
            href="{{ route('roles.edit', $role) }}"
            color="warning"
            icon="bi bi-pencil-square">
            Editar
        </x-button>

        <x-button
            href="{{ route('roles.index') }}"
            color="secondary"
            icon="bi bi-arrow-left">
            Volver
        </x-button>
    </x-slot:actions>

</x-page-header>

<x-alert />

<x-card title="Información del rol" subtitle="Datos y permisos asignados">

    <table class="table table-bordered align-middle">
        <tr>
            <th width="200">ID</th>
            <td>{{ $role->id }}</td>
        </tr>
        <tr>
            <th>Nombre</th>
            <td>{{ $role->name }}</td>
        </tr>
        <tr>
            <th>Usuarios asignados</th>
            <td>{{ $role->users()->count() }}</td>
        </tr>
        <tr>
            <th>Permisos</th>
            <td>
                @forelse($role->permissions as $permission)
                    <span class="badge bg-primary me-1 mb-1">{{ $permission->name }}</span>
                @empty
                    <span class="text-muted">Sin permisos asignados.</span>
                @endforelse
            </td>
        </tr>
    </table>

</x-card>

@endsection
