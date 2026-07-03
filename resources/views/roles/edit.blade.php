@extends('layouts.admin')

@section('content')

<x-page-header
    title="Editar rol"
    subtitle="{{ $role->name }}">

    <x-slot:actions>
        <x-button
            href="{{ route('roles.index') }}"
            color="secondary"
            icon="bi bi-arrow-left">
            Volver
        </x-button>
    </x-slot:actions>

</x-page-header>

<x-alert />

<x-card title="Datos del rol">

    <form action="{{ route('roles.update', $role) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Nombre del rol</label>
            <input
                type="text"
                name="name"
                class="form-control"
                value="{{ old('name', $role->name) }}"
                required>
            @error('name')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Permisos</label>
            <div class="row">
                @foreach($permissions as $permission)
                    <div class="col-md-4 col-lg-3 mb-2">
                        <div class="form-check">
                            <input
                                class="form-check-input"
                                type="checkbox"
                                name="permissions[]"
                                value="{{ $permission->name }}"
                                id="perm_{{ $permission->id }}"
                                @checked(in_array($permission->name, old('permissions', $rolePermissions)))>
                            <label class="form-check-label" for="perm_{{ $permission->id }}">
                                {{ $permission->name }}
                            </label>
                        </div>
                    </div>
                @endforeach
            </div>
            @error('permissions')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <x-button color="success" type="submit" icon="bi bi-check-circle">
            Actualizar
        </x-button>
    </form>

</x-card>

@endsection
