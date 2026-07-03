@extends('layouts.admin')

@section('content')
<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Colegios</h2>
        <a href="{{ route('schools.create') }}" class="btn btn-primary">Nuevo Colegio</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @foreach(['estatal' => $estatales, 'privado' => $privados] as $tipo => $lista)
        <div class="card shadow-sm mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">{{ \App\Models\School::TIPOS_GESTION[$tipo] }} ({{ $lista->count() }})</h5>
                <span class="badge bg-{{ $tipo === 'estatal' ? 'primary' : 'success' }}">{{ strtoupper($tipo) }}</span>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th width="70">Foto</th>
                                <th>Nombre</th>
                                <th>RUC</th>
                                <th>Teléfono</th>
                                <th>Estado</th>
                                <th width="220">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($lista as $school)
                                <tr>
                                    <td>
                                        @if($school->foto)
                                            <img src="{{ asset('storage/'.$school->foto) }}" class="rounded" style="width:48px;height:48px;object-fit:cover;" alt="">
                                        @else
                                            <div class="bg-light rounded d-flex align-items-center justify-content-center" style="width:48px;height:48px;"><i class="bi bi-building"></i></div>
                                        @endif
                                    </td>
                                    <td>{{ $school->name }}</td>
                                    <td>{{ $school->ruc ?: '—' }}</td>
                                    <td>{{ $school->phone ?: '—' }}</td>
                                    <td>
                                        <span class="badge bg-{{ $school->status ? 'success' : 'danger' }}">{{ $school->status ? 'Activo' : 'Inactivo' }}</span>
                                    </td>
                                    <td>
                                        <a href="{{ route('schools.show', $school) }}" class="btn btn-info btn-sm">Ver</a>
                                        <a href="{{ route('schools.edit', $school) }}" class="btn btn-warning btn-sm">Editar</a>
                                        <form action="{{ route('schools.destroy', $school) }}" method="POST" class="d-inline">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar este colegio?')">Eliminar</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="text-center text-muted">No hay colegios {{ $tipo === 'estatal' ? 'estatales' : 'privados' }} registrados.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection
