<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Cargo / Puesto</label>
        <input type="text" name="cargo" class="form-control" value="{{ old('cargo', $cargo->cargo ?? '') }}" placeholder="Director, Secretaria, etc." required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Nombre completo</label>
        <input type="text" name="nombre_completo" class="form-control" value="{{ old('nombre_completo', $cargo->nombre_completo ?? '') }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Reporta a (cargo superior)</label>
        <select name="padre_id" class="form-select">
            <option value="">— Nivel superior (Director) —</option>
            @foreach($padres as $id => $label)
                <option value="{{ $id }}" @selected(old('padre_id', $cargo->padre_id ?? '') == $id)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3">
        <label class="form-label">Nivel</label>
        <input type="number" name="nivel" class="form-control" min="1" max="10" value="{{ old('nivel', $cargo->nivel ?? 1) }}">
    </div>
    <div class="col-md-3">
        <label class="form-label">Orden</label>
        <input type="number" name="orden" class="form-control" min="0" value="{{ old('orden', $cargo->orden ?? 0) }}">
    </div>
    <div class="col-md-6">
        <label class="form-label">Correo</label>
        <input type="email" name="correo" class="form-control" value="{{ old('correo', $cargo->correo ?? '') }}">
    </div>
    <div class="col-md-6">
        <label class="form-label">Teléfono</label>
        <input type="text" name="telefono" class="form-control" value="{{ old('telefono', $cargo->telefono ?? '') }}">
    </div>
</div>
