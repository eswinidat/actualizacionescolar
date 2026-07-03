<?php

namespace App\Modules\Identification\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\School;
use App\Modules\Identification\Services\AccesoVerificacionService;
use Illuminate\Http\Request;

class AccessScreenController extends Controller
{
    public function __construct(
        protected AccesoVerificacionService $acceso
    ) {}

    public function pantalla(Request $request)
    {
        $colegios = School::where('status', true)
            ->orderBy('tipo_gestion')
            ->orderBy('name')
            ->get()
            ->groupBy('tipo_gestion');

        return view('modules.identification.access.pantalla', [
            'colegios' => $colegios,
            'colegioId' => $request->input('colegio_id'),
        ]);
    }

    public function verificar(string $token)
    {
        $resultado = $this->acceso->verificar($token);

        abort_unless($resultado, 404, 'Código no válido o persona no encontrada.');

        return view('modules.identification.access.resultado', $resultado);
    }

    public function verificarAjax(Request $request)
    {
        $request->validate(['token' => ['required', 'string']]);

        $resultado = $this->acceso->verificar($request->token);

        if (! $resultado) {
            return response()->json(['ok' => false, 'mensaje' => 'Código no encontrado.'], 404);
        }

        return response()->json([
            'ok' => true,
            'html' => view('modules.identification.access._tarjeta', $resultado)->render(),
        ]);
    }
}
