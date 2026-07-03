@extends('layouts.admin')

@section('content')

<x-page-header title="Fotochecks / Carnets" subtitle="Busque personas de todos los colegios y genere carnets">
    <x-slot:actions>
        <a href="{{ route('access.screen') }}" class="btn btn-dark" target="_blank">
            <i class="bi bi-qr-code-scan me-1"></i> Pantalla de acceso
        </a>
        @if($esSuperAdmin || auth()->user()?->school_id)
            <a href="{{ route('identification.plantillas.index') }}" class="btn btn-outline-primary">
                <i class="bi bi-palette me-1"></i> Modelo del colegio
            </a>
            <a href="{{ route('identification.organigrama.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-diagram-3 me-1"></i> Organigrama
            </a>
            <a href="{{ route('identification.visitantes.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-person-badge me-1"></i> Visitantes
            </a>
        @endif
    </x-slot:actions>
</x-page-header>

<x-alert />

<x-card title="Buscar personas" subtitle="Por DNI, apellidos o nombres">
    <form method="GET" action="{{ route('identification.index') }}" class="row g-3 align-items-end">
        <div class="col-md-4">
            <label class="form-label">Buscar</label>
            <input type="text" name="q" class="form-control" value="{{ $termino }}" placeholder="DNI, apellido o nombre">
        </div>
        <div class="col-md-3">
            <label class="form-label">Tipo</label>
            <select name="tipo" class="form-select">
                <option value="">Todos</option>
                @foreach($tipos as $valor => $etiqueta)
                    <option value="{{ $valor }}" @selected($tipo === $valor)>{{ $etiqueta }}</option>
                @endforeach
            </select>
        </div>
        @if($esSuperAdmin)
            <div class="col-md-3">
                <label class="form-label">Colegio</label>
                <select name="colegio_id" class="form-select">
                    <option value="">Todos los colegios</option>
                    @foreach($colegios as $id => $nombre)
                        <option value="{{ $id }}" @selected($colegioId == $id)>{{ $nombre }}</option>
                    @endforeach
                </select>
            </div>
        @endif
        <div class="col-md-2">
            <button type="submit" class="btn btn-primary w-100"><i class="bi bi-search me-1"></i> Buscar</button>
        </div>
    </form>
</x-card>

@if($personas->isNotEmpty())
    <form id="form-carnets" method="POST" action="{{ route('identification.generate') }}" class="mt-3">
        @csrf
        <x-card title="Resultados ({{ $personas->count() }})" subtitle="Seleccione personas y genere fotochecks por colegio">
            <div class="d-flex gap-2 mb-3">
                <button type="button" class="btn btn-sm btn-outline-primary" id="sel-todos">Seleccionar todos</button>
                <button type="button" class="btn btn-sm btn-outline-secondary" id="sel-ninguno">Quitar selección</button>
                <button type="submit" formaction="{{ route('identification.preview') }}" formtarget="_blank" class="btn btn-sm btn-info">
                    <i class="bi bi-eye me-1"></i> Vista previa PDF
                </button>
                <button type="submit" class="btn btn-sm btn-success">
                    <i class="bi bi-download me-1"></i> Descargar PDF
                </button>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th width="40"><input type="checkbox" id="check-all"></th>
                            <th>Colegio</th>
                            <th>Tipo</th>
                            <th>Documento</th>
                            <th>Apellidos y nombres</th>
                            <th>Correo / Teléfono</th>
                            <th width="120">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($personas as $persona)
                            @php
                                $colorBadge = match($persona['tipo']) {
                                    'estudiante' => 'primary',
                                    'docente' => 'success',
                                    'director' => 'purple',
                                    'secretaria' => 'warning',
                                    default => 'secondary',
                                };
                            @endphp
                            <tr>
                                <td>
                                    <input type="checkbox" name="personas[]" value="{{ $persona['clave'] }}" class="persona-check">
                                </td>
                                <td>{{ $persona['colegio_nombre'] }}</td>
                                <td><span class="badge bg-{{ $colorBadge === 'purple' ? 'primary' : $colorBadge }}">{{ $persona['tipo_etiqueta'] }}</span></td>
                                <td>{{ $persona['documento_tipo'] }} {{ $persona['documento'] }}</td>
                                <td>{{ $persona['nombres_completos'] }}</td>
                                <td>
                                    <small>{{ $persona['correo'] ?: '—' }}<br>{{ $persona['telefono'] ?: '—' }}</small>
                                </td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-outline-warning" data-bs-toggle="modal" data-bs-target="#modalContacto{{ $loop->index }}">
                                        Editar contacto
                                    </button>
                                </td>
                            </tr>

                            <div class="modal fade" id="modalContacto{{ $loop->index }}" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <form method="POST" action="{{ route('identification.contact.update') }}">
                                            @csrf
                                            <input type="hidden" name="clave" value="{{ $persona['clave'] }}">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Actualizar contacto</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p class="text-muted small">{{ $persona['nombres_completos'] }}</p>
                                                <div class="mb-3">
                                                    <label class="form-label">Correo</label>
                                                    <input type="email" name="correo" class="form-control" value="{{ $persona['correo'] }}">
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Teléfono</label>
                                                    <input type="text" name="telefono" class="form-control" value="{{ $persona['telefono'] }}">
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                                <button type="submit" class="btn btn-primary">Guardar</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </x-card>
    </form>
@elseif($termino || $colegioId)
    <x-card class="mt-3">
        <p class="text-muted text-center mb-0 py-3">No se encontraron personas con esos criterios.</p>
    </x-card>
@else
    <x-card class="mt-3">
        <p class="text-muted text-center mb-0 py-3">Ingrese un DNI, apellido o nombre para buscar en todos los colegios.</p>
    </x-card>
@endif

@push('scripts')
<script>
document.getElementById('check-all')?.addEventListener('change', function () {
    document.querySelectorAll('.persona-check').forEach(cb => cb.checked = this.checked);
});
document.getElementById('sel-todos')?.addEventListener('click', function () {
    document.querySelectorAll('.persona-check').forEach(cb => cb.checked = true);
});
document.getElementById('sel-ninguno')?.addEventListener('click', function () {
    document.querySelectorAll('.persona-check').forEach(cb => cb.checked = false);
});
</script>
@endpush

@endsection
