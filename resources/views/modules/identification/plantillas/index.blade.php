@extends('layouts.admin')

@section('content')

<x-page-header title="Modelo de fotocheck" subtitle="Colores por tipo de persona en este colegio">
    <x-slot:actions>
        <a href="{{ route('identification.index') }}" class="btn btn-secondary"><i class="bi bi-arrow-left me-1"></i> Volver</a>
    </x-slot:actions>
</x-page-header>

<x-alert />

<x-card title="Plantillas configuradas">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr><th>Nombre</th><th>Colores</th><th>Estado</th><th width="120">Acciones</th></tr>
            </thead>
            <tbody>
                @foreach($plantillas as $plantilla)
                    <tr>
                        <td>{{ $plantilla->nombre }}</td>
                        <td>
                            @foreach($plantilla::TIPOS_PERSONA as $tipo => $etiqueta)
                                <span class="badge me-1" style="background: {{ $plantilla->colorPara($tipo) }};">{{ $etiqueta }}</span>
                            @endforeach
                        </td>
                        <td>
                            <span class="badge bg-{{ $plantilla->activo ? 'success' : 'secondary' }}">
                                {{ $plantilla->activo ? 'Activo' : 'Inactivo' }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('identification.plantillas.edit', $plantilla) }}" class="btn btn-sm btn-warning">Editar</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-card>

@endsection
