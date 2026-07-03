<div class="row g-3">
    <div class="col-md-3">
        <label class="form-label">Tipo documento</label>
        <select name="tipo_documento" class="form-select" required>
            @foreach(['DNI', 'CE', 'Pasaporte'] as $tipo)
                <option value="{{ $tipo }}" @selected(old('tipo_documento', $visitante->tipo_documento ?? 'DNI') === $tipo)>{{ $tipo }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3">
        <label class="form-label">Número documento</label>
        <input type="text" name="numero_documento" class="form-control" value="{{ old('numero_documento', $visitante->numero_documento ?? '') }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Nombres</label>
        <input type="text" name="nombres" class="form-control" value="{{ old('nombres', $visitante->nombres ?? '') }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Apellido paterno</label>
        <input type="text" name="apellido_paterno" class="form-control" value="{{ old('apellido_paterno', $visitante->apellido_paterno ?? '') }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Apellido materno</label>
        <input type="text" name="apellido_materno" class="form-control" value="{{ old('apellido_materno', $visitante->apellido_materno ?? '') }}">
    </div>
    <div class="col-md-6">
        <label class="form-label">Correo</label>
        <input type="email" name="correo" class="form-control" value="{{ old('correo', $visitante->correo ?? '') }}">
    </div>
    <div class="col-md-6">
        <label class="form-label">Teléfono</label>
        <input type="text" name="telefono" class="form-control" value="{{ old('telefono', $visitante->telefono ?? '') }}">
    </div>
    <div class="col-12">
        <label class="form-label">Motivo de visita</label>
        <input type="text" name="motivo" class="form-control" value="{{ old('motivo', $visitante->motivo ?? '') }}">
    </div>
</div>
