<?php

namespace App\Modules\Identification\Http\Controllers;

use App\Modules\Core\Http\Controllers\ModuleController;
use App\Modules\Identification\Models\OrganigramaColegio;
use Illuminate\Http\Request;

class OrganigramaController extends ModuleController
{
    public function index()
    {
        $colegioId = $this->requireSchoolId();

        $cargos = OrganigramaColegio::where('colegio_id', $colegioId)
            ->whereNull('padre_id')
            ->with('hijos.hijos')
            ->orderBy('orden')
            ->get();

        return view('modules.identification.organigrama.index', compact('cargos'));
    }

    public function create()
    {
        $this->requireSchoolId();

        $padres = $this->opcionesPadre();

        return view('modules.identification.organigrama.create', compact('padres'));
    }

    public function store(Request $request)
    {
        $colegioId = $this->requireSchoolId();

        $data = $request->validate([
            'cargo' => ['required', 'string', 'max:255'],
            'nombre_completo' => ['required', 'string', 'max:255'],
            'padre_id' => ['nullable', 'exists:organigrama_colegio,id'],
            'correo' => ['nullable', 'email', 'max:255'],
            'telefono' => ['nullable', 'string', 'max:30'],
            'orden' => ['nullable', 'integer', 'min:0'],
            'nivel' => ['nullable', 'integer', 'min:1', 'max:10'],
        ]);

        OrganigramaColegio::create([
            ...$data,
            'colegio_id' => $colegioId,
            'orden' => $data['orden'] ?? 0,
            'nivel' => $data['nivel'] ?? 1,
        ]);

        return redirect()
            ->route('identification.organigrama.index')
            ->with('success', 'Cargo agregado al organigrama.');
    }

    public function edit(OrganigramaColegio $organigrama)
    {
        $this->ensureOrganigramaColegio($organigrama);

        $padres = $this->opcionesPadre($organigrama->id);

        return view('modules.identification.organigrama.edit', [
            'cargo' => $organigrama,
            'padres' => $padres,
        ]);
    }

    public function update(Request $request, OrganigramaColegio $organigrama)
    {
        $this->ensureOrganigramaColegio($organigrama);

        $data = $request->validate([
            'cargo' => ['required', 'string', 'max:255'],
            'nombre_completo' => ['required', 'string', 'max:255'],
            'padre_id' => ['nullable', 'exists:organigrama_colegio,id'],
            'correo' => ['nullable', 'email', 'max:255'],
            'telefono' => ['nullable', 'string', 'max:30'],
            'orden' => ['nullable', 'integer', 'min:0'],
            'nivel' => ['nullable', 'integer', 'min:1', 'max:10'],
        ]);

        $organigrama->update($data);

        return redirect()
            ->route('identification.organigrama.index')
            ->with('success', 'Cargo actualizado.');
    }

    public function destroy(OrganigramaColegio $organigrama)
    {
        $this->ensureOrganigramaColegio($organigrama);

        $organigrama->delete();

        return redirect()
            ->route('identification.organigrama.index')
            ->with('success', 'Cargo eliminado del organigrama.');
    }

    protected function opcionesPadre(?int $excepto = null): array
    {
        $colegioId = $this->requireSchoolId();

        return OrganigramaColegio::where('colegio_id', $colegioId)
            ->when($excepto, fn ($q) => $q->where('id', '!=', $excepto))
            ->orderBy('nivel')
            ->orderBy('orden')
            ->get()
            ->mapWithKeys(fn ($item) => [$item->id => $item->cargo.' — '.$item->nombre_completo])
            ->all();
    }

    protected function ensureOrganigramaColegio(OrganigramaColegio $organigrama): void
    {
        $schoolId = $this->currentSchoolId();

        abort_unless(
            $schoolId && (int) $organigrama->colegio_id === (int) $schoolId,
            404
        );
    }
}
