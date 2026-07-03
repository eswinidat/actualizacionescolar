<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pantalla de acceso · EduSaaS</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { background: #0f172a; min-height: 100vh; }
        .screen-header { background: linear-gradient(135deg, #1e293b, #334155); color: #fff; }
        #resultado { min-height: 320px; }
        .placeholder-box { border: 2px dashed #475569; border-radius: 1rem; color: #94a3b8; }
    </style>
</head>
<body>
    <div class="screen-header py-3 px-4 d-flex justify-content-between align-items-center">
        <div>
            <h4 class="mb-0"><i class="bi bi-qr-code-scan me-2"></i>Pantalla de control de acceso</h4>
            <small>Escanee el QR o código de barras del fotocheck</small>
        </div>
        <form method="GET" class="d-flex gap-2">
            <select name="colegio_id" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">Todos los colegios</option>
                @foreach($colegios as $tipo => $lista)
                    <optgroup label="{{ \App\Models\School::TIPOS_GESTION[$tipo] ?? $tipo }}">
                        @foreach($lista as $colegio)
                            <option value="{{ $colegio->id }}" @selected($colegioId == $colegio->id)>{{ $colegio->name }}</option>
                        @endforeach
                    </optgroup>
                @endforeach
            </select>
        </form>
    </div>

    <div class="container py-4">
        <div class="row g-4">
            <div class="col-lg-5">
                <div class="card shadow border-0">
                    <div class="card-body">
                        <h5 class="card-title">Lector QR / código</h5>
                        <div id="reader" class="mb-3"></div>
                        <label class="form-label">O ingrese el código manualmente</label>
                        <div class="input-group">
                            <input type="text" id="token-manual" class="form-control" placeholder="Token o URL del QR">
                            <button type="button" id="btn-verificar" class="btn btn-primary">Verificar</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-7">
                <div id="resultado">
                    <div class="placeholder-box d-flex align-items-center justify-content-center p-5">
                        <div class="text-center">
                            <i class="bi bi-person-badge fs-1 d-block mb-2"></i>
                            Los datos aparecerán aquí al escanear un fotocheck
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
    <script>
        const resultado = document.getElementById('resultado');
        const verificarUrl = @json(route('access.verify.ajax'));

        function extraerToken(valor) {
            if (!valor) return '';
            valor = valor.trim();
            if (valor.includes('/acceso/verificar/')) {
                return valor.split('/acceso/verificar/').pop().split('?')[0];
            }
            return valor;
        }

        async function verificar(token) {
            token = extraerToken(token);
            if (!token) return;

            const res = await fetch(verificarUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ token }),
            });

            const data = await res.json();
            if (data.ok) {
                resultado.innerHTML = data.html;
            } else {
                resultado.innerHTML = '<div class="alert alert-danger">' + (data.mensaje || 'No encontrado') + '</div>';
            }
        }

        document.getElementById('btn-verificar').addEventListener('click', () => {
            verificar(document.getElementById('token-manual').value);
        });

        const html5QrCode = new Html5Qrcode('reader');
        Html5Qrcode.getCameras().then(cameras => {
            if (cameras && cameras.length) {
                html5QrCode.start(
                    cameras[0].id,
                    { fps: 10, qrbox: 250 },
                    (decodedText) => verificar(decodedText),
                    () => {}
                );
            }
        }).catch(() => {
            document.getElementById('reader').innerHTML = '<p class="text-muted small">Cámara no disponible. Use el código manual.</p>';
        });
    </script>
</body>
</html>
