<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 9px; color: #0f172a; }
        .page { padding: 10px; }
        table.grid { width: 100%; border-collapse: separate; border-spacing: 8px; }
        .card-wrap { page-break-inside: avoid; }
        .card {
            width: 243px;
            height: 153px;
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid #cbd5e1;
            background: #fff;
        }
        .card-top {
            height: 28px;
            color: #fff;
            padding: 6px 10px;
            font-weight: bold;
            font-size: 8px;
        }
        .card-body { padding: 8px 10px; position: relative; height: 125px; }
        .photo-box {
            float: left;
            width: 58px;
            height: 72px;
            border-radius: 8px;
            border: 2px solid #e2e8f0;
            overflow: hidden;
            background: #f1f5f9;
            text-align: center;
            margin-right: 8px;
        }
        .photo-box img { width: 100%; height: 100%; object-fit: cover; }
        .photo-placeholder { padding-top: 28px; color: #94a3b8; font-size: 7px; }
        .name { font-size: 11px; font-weight: bold; line-height: 1.2; margin-bottom: 3px; }
        .meta { font-size: 7.5px; color: #334155; line-height: 1.45; }
        .badge {
            display: inline-block;
            margin-top: 4px;
            padding: 2px 6px;
            border-radius: 4px;
            color: #fff;
            font-size: 7px;
        }
        .qr-box {
            position: absolute;
            right: 8px;
            bottom: 8px;
            text-align: center;
        }
        .qr-box img { width: 46px; height: 46px; }
        .qr-fallback { font-size: 6px; word-break: break-all; max-width: 70px; color: #64748b; }
        .school-type { font-size: 6px; opacity: .85; }
    </style>
</head>
<body>
<div class="page">
    <table class="grid">
        @foreach($carnets->chunk(2) as $fila)
            <tr>
                @foreach($fila as $carnet)
                    <td class="card-wrap">
                        <div class="card">
                            <div class="card-top" style="background: {{ $carnet['color'] }};">
                                {{ $carnet['colegio']?->name }}
                                <span class="school-type"> · {{ $carnet['colegio']?->tipoGestionEtiqueta() }}</span>
                            </div>
                            <div class="card-body">
                                <div class="photo-box">
                                    @if($carnet['foto'])
                                        <img src="{{ public_path('storage/'.$carnet['foto']) }}" alt="">
                                    @else
                                        <div class="photo-placeholder">SIN FOTO</div>
                                    @endif
                                </div>
                                <div class="name">{{ $carnet['nombres_completos'] }}</div>
                                <div class="meta">
                                    {{ $carnet['documento_tipo'] }}: {{ $carnet['documento'] }}<br>
                                    @if($carnet['correo']) {{ $carnet['correo'] }}<br>@endif
                                    @if($carnet['telefono']) Tel: {{ $carnet['telefono'] }}<br>@endif
                                    {{ $carnet['cargo'] }}
                                </div>
                                <span class="badge" style="background: {{ $carnet['color'] }};">{{ $carnet['tipo_etiqueta'] }}</span>
                                <div class="qr-box">
                                    @if($carnet['qr_base64'])
                                        <img src="data:image/png;base64,{{ $carnet['qr_base64'] }}" alt="QR">
                                    @else
                                        <div class="qr-fallback">{{ $carnet['token_acceso'] }}</div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </td>
                @endforeach
                @if($fila->count() === 1)
                    <td></td>
                @endif
            </tr>
        @endforeach
    </table>
</div>
</body>
</html>
