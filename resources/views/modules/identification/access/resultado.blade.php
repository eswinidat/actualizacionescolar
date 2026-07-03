<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verificación de acceso</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { background: #e2e8f0; min-height: 100vh; display: flex; align-items: center; }
    </style>
</head>
<body>
    <div class="container py-4">
        @include('modules.identification.access._tarjeta')
        <div class="text-center mt-3">
            <a href="{{ route('access.screen') }}" class="btn btn-dark">Volver a pantalla de acceso</a>
        </div>
    </div>
</body>
</html>
