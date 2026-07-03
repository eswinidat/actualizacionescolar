<?php

namespace App\Modules\Identification\Http\Controllers;

use App\Modules\Core\Http\Controllers\ModuleController;
use App\Modules\Identification\Models\PlantillaCarnet;
use Illuminate\Http\Request;

class PlantillaCarnetController extends ModuleController
{
    public function index()
    {
        $colegioId = $this->requireSchoolId();

        $plantillas = PlantillaCarnet::where('colegio_id', $colegioId)
            ->orderBy('nombre')
            ->get();

        if ($plantillas->isEmpty()) {
            $plantillas = collect([
                app(\App\Modules\Identification\Services\CarnetPdfService::class)
                    ->plantillaParaColegio($colegioId),
            ]);
        }

        return view('modules.identification.plantillas.index', compact('plantillas'));
    }

    public function edit(PlantillaCarnet $plantilla)
    {
        $this->ensureBelongsToColegio($plantilla);

        return view('modules.identification.plantillas.edit', [
            'plantilla' => $plantilla,
            'tipos' => PlantillaCarnet::TIPOS_PERSONA,
        ]);
    }

    public function update(Request $request, PlantillaCarnet $plantilla)
    {
        $this->ensureBelongsToColegio($plantilla);

        $data = $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'encabezado' => ['nullable', 'string', 'max:255'],
            'color_estudiante' => ['required', 'string', 'max:7'],
            'color_docente' => ['required', 'string', 'max:7'],
            'color_director' => ['required', 'string', 'max:7'],
            'color_secretaria' => ['required', 'string', 'max:7'],
            'color_visitante' => ['required', 'string', 'max:7'],
            'mostrar_qr' => ['nullable', 'boolean'],
            'activo' => ['nullable', 'boolean'],
        ]);

        $data['mostrar_qr'] = $request->boolean('mostrar_qr');
        $data['activo'] = $request->boolean('activo', true);

        $plantilla->update($data);

        return redirect()
            ->route('identification.plantillas.index')
            ->with('success', 'Modelo de fotocheck actualizado.');
    }

    protected function ensureBelongsToColegio(PlantillaCarnet $plantilla): void
    {
        $schoolId = $this->currentSchoolId();

        abort_unless(
            $schoolId && (int) $plantilla->colegio_id === (int) $schoolId,
            404
        );
    }
}
