<?php

namespace App\Modules\Identification\Http\Controllers;

use App\Models\School;
use App\Modules\Core\Http\Controllers\ModuleController;
use App\Modules\Identification\Models\PlantillaCarnet;
use App\Modules\Identification\Models\Visitante;
use App\Modules\Identification\Services\CarnetPdfService;
use App\Modules\Identification\Services\PersonaBusquedaService;
use Illuminate\Http\Request;

class CarnetController extends ModuleController
{
    public function __construct(
        protected PersonaBusquedaService $busqueda,
        protected CarnetPdfService $pdf
    ) {}

    public function index(Request $request)
    {
        $termino = $request->input('q');
        $tipo = $request->input('tipo');
        $colegioId = $this->filtroColegio($request);
        $colegios = School::where('status', true)->orderBy('name')->pluck('name', 'id');

        $personas = ($termino || $colegioId)
            ? $this->busqueda->buscar($termino, $colegioId, $tipo)
            : collect();

        return view('modules.identification.carnets.index', [
            'personas' => $personas,
            'colegios' => $colegios,
            'termino' => $termino,
            'tipo' => $tipo,
            'colegioId' => $colegioId,
            'tipos' => PlantillaCarnet::TIPOS_PERSONA,
            'esSuperAdmin' => auth()->user()?->hasRole('Super Administrador'),
        ]);
    }

    public function generar(Request $request)
    {
        $request->validate([
            'personas' => ['required', 'array', 'min:1'],
            'personas.*' => ['required', 'string'],
        ]);

        return $this->pdf->download($request->input('personas', []));
    }

    public function vistaPrevia(Request $request)
    {
        $request->validate([
            'personas' => ['required', 'array', 'min:1'],
            'personas.*' => ['required', 'string'],
        ]);

        return $this->pdf->preview($request->input('personas', []));
    }

    public function actualizarContacto(Request $request)
    {
        $request->validate([
            'clave' => ['required', 'string'],
            'correo' => ['nullable', 'email', 'max:255'],
            'telefono' => ['nullable', 'string', 'max:30'],
        ]);

        $persona = $this->busqueda->resolver($request->clave);

        abort_unless($persona, 404);

        $this->actualizarDatosContacto($persona, $request->correo, $request->telefono);

        return back()->with('success', 'Datos de contacto actualizados. Puede regenerar el fotocheck.');
    }

    protected function filtroColegio(Request $request): ?int
    {
        if (auth()->user()?->hasRole('Super Administrador')) {
            return $request->filled('colegio_id')
                ? (int) $request->input('colegio_id')
                : ($this->currentSchoolId() ?: null);
        }

        return auth()->user()?->school_id;
    }

    protected function actualizarDatosContacto(array $persona, ?string $correo, ?string $telefono): void
    {
        $class = $persona['persona_tipo'];
        $model = method_exists($class, 'withoutGlobalScopes')
            ? $class::withoutGlobalScopes()->find($persona['persona_id'])
            : $class::find($persona['persona_id']);

        if (! $model) {
            return;
        }

        if ($model instanceof \App\Models\User) {
            if ($correo) {
                $model->update(['email' => $correo]);
            }

            return;
        }

        if ($model instanceof Visitante) {
            $model->update(array_filter([
                'correo' => $correo,
                'telefono' => $telefono,
            ], fn ($v) => $v !== null));

            return;
        }

        $model->update(array_filter([
            'email' => $correo,
            'phone' => $telefono,
        ], fn ($v) => $v !== null));
    }
}
