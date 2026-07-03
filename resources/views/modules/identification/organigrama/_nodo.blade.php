<div class="organigrama-nodo mb-3" style="margin-left: {{ $nivel * 24 }}px;">
    <div class="d-flex align-items-start gap-3 p-3 border rounded bg-light">
        <div class="flex-grow-1">
            <div class="fw-bold">{{ $nodo->cargo }}</div>
            <div>{{ $nodo->nombre_completo }}</div>
            <small class="text-muted">
                @if($nodo->correo) {{ $nodo->correo }} @endif
                @if($nodo->telefono) · {{ $nodo->telefono }} @endif
            </small>
        </div>
        <div class="d-flex gap-1">
            <a href="{{ route('identification.organigrama.edit', $nodo) }}" class="btn btn-sm btn-warning">Editar</a>
            <form action="{{ route('identification.organigrama.destroy', $nodo) }}" method="POST" onsubmit="return confirm('¿Eliminar este cargo?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-sm btn-danger">Eliminar</button>
            </form>
        </div>
    </div>
    @foreach($nodo->hijos as $hijo)
        @include('modules.identification.organigrama._nodo', ['nodo' => $hijo, 'nivel' => $nivel + 1])
    @endforeach
</div>
