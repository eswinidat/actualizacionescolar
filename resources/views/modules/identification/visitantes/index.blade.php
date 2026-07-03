@extends('layouts.admin')

@section('content')

<x-page-header title="Visitantes" subtitle="Personas externas con fotocheck de visitante">
    <x-slot:actions>
        <a href="{{ route('identification.visitantes.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> Nuevo visitante</a>
        <a href="{{ route('identification.index') }}" class="btn btn-secondary">Fotochecks</a>
    </x-slot:actions>
</x-page-header>

<x-alert />

<x-card>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr><th>Documento</th><th>Nombre</th><th>Contacto</th><th>Motivo</th><th width="100">Acciones</th></tr>
            </thead>
            <tbody>
                @forelse($visitantes as $visitante)
                    <tr>
                        <td>{{ $visitante->tipo_documento }} {{ $visitante->numero_documento }}</td>
                        <td>{{ $visitante->nombreCompleto() }}</td>
                        <td>{{ $visitante->correo ?: '—' }}<br>{{ $visitante->telefono ?: '—' }}</td>
                        <td>{{ $visitante->motivo ?: '—' }}</td>
                        <td><a href="{{ route('identification.visitantes.edit', $visitante) }}" class="btn btn-sm btn-warning">Editar</a></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">Sin visitantes registrados.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $visitantes->links() }}</div>
</x-card>

@endsection
