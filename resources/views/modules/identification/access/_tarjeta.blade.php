<div class="access-card border rounded-4 p-4 bg-white shadow-sm" style="border-width: 6px !important; border-color: {{ $contorno_color }} !important;">
    <div class="row g-4 align-items-center">
        <div class="col-md-3 text-center">
            @if($persona['foto'])
                <img src="{{ asset('storage/'.$persona['foto']) }}" class="rounded-3 border" style="width:140px;height:170px;object-fit:cover;" alt="">
            @else
                <div class="rounded-3 border bg-light d-flex align-items-center justify-content-center mx-auto" style="width:140px;height:170px;">
                    <i class="bi bi-person fs-1 text-muted"></i>
                </div>
            @endif
        </div>
        <div class="col-md-9">
            <div class="d-flex flex-wrap gap-2 mb-2">
                <span class="badge bg-{{ $contorno === 'verde' ? 'success' : 'danger' }} fs-6">
                    {{ $contorno === 'verde' ? 'ACCESO AUTORIZADO' : 'PENSIONES ATRASADAS' }}
                </span>
                <span class="badge bg-secondary">{{ $persona['tipo_etiqueta'] }}</span>
                <span class="badge bg-info">{{ $colegio?->tipoGestionEtiqueta() }}</span>
            </div>
            <h2 class="mb-1">{{ $persona['nombres_completos'] }}</h2>
            <p class="text-muted mb-3">{{ $colegio?->name }}</p>

            <div class="row g-3">
                <div class="col-md-4"><strong>Documento:</strong><br>{{ $persona['documento_tipo'] }} {{ $persona['documento'] }}</div>
                @if($edad !== null)
                    <div class="col-md-4"><strong>Edad:</strong><br>{{ $edad }} años</div>
                @endif
                <div class="col-md-4"><strong>Correo:</strong><br>{{ $persona['correo'] ?: '—' }}</div>
                <div class="col-md-4"><strong>Teléfono:</strong><br>{{ $persona['telefono'] ?: '—' }}</div>
                <div class="col-md-4"><strong>Cargo:</strong><br>{{ $persona['cargo'] }}</div>
                <div class="col-md-4"><strong>Verificado:</strong><br>{{ $verificado_en }}</div>
            </div>

            @if($persona['tipo'] === 'estudiante')
                <hr>
                <h5 class="mb-2">Pensiones / pagos pendientes</h5>
                @if($pensiones_atrasadas->isEmpty())
                    <p class="text-success mb-0"><i class="bi bi-check-circle me-1"></i> No registra deudas vencidas.</p>
                @else
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered mb-0">
                            <thead class="table-light">
                                <tr><th>Concepto</th><th>Periodo</th><th>Vencimiento</th><th>Saldo</th><th>Estado</th></tr>
                            </thead>
                            <tbody>
                                @foreach($pensiones_atrasadas as $deuda)
                                    <tr>
                                        <td>{{ $deuda['descripcion'] }}</td>
                                        <td>{{ $deuda['periodo'] ?: '—' }}</td>
                                        <td>{{ $deuda['vencimiento'] }}</td>
                                        <td>S/ {{ $deuda['saldo'] }}</td>
                                        <td>{{ $deuda['estado'] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            @endif
        </div>
    </div>
</div>
