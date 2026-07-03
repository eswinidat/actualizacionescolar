<?php

namespace App\Modules\Identification\Http\Controllers;

use App\Modules\Core\Http\Controllers\ModuleController;
use App\Modules\Identification\Models\Visitante;
use Illuminate\Http\Request;

class VisitanteController extends ModuleController
{
    public function index()
    {
        $this->requireSchoolId();

        $visitantes = Visitante::orderBy('apellido_paterno')->paginate(15);

        return view('modules.identification.visitantes.index', compact('visitantes'));
    }

    public function create()
    {
        $this->requireSchoolId();

        return view('modules.identification.visitantes.create');
    }

    public function store(Request $request)
    {
        $colegioId = $this->requireSchoolId();

        $data = $request->validate([
            'tipo_documento' => ['required', 'string', 'max:20'],
            'numero_documento' => ['required', 'string', 'max:20'],
            'apellido_paterno' => ['required', 'string', 'max:255'],
            'apellido_materno' => ['nullable', 'string', 'max:255'],
            'nombres' => ['required', 'string', 'max:255'],
            'correo' => ['nullable', 'email', 'max:255'],
            'telefono' => ['nullable', 'string', 'max:30'],
            'motivo' => ['nullable', 'string', 'max:255'],
        ]);

        Visitante::create([
            ...$data,
            'colegio_id' => $colegioId,
        ]);

        return redirect()
            ->route('identification.visitantes.index')
            ->with('success', 'Visitante registrado.');
    }

    public function edit(Visitante $visitante)
    {
        $this->ensureVisitanteColegio($visitante);

        return view('modules.identification.visitantes.edit', compact('visitante'));
    }

    public function update(Request $request, Visitante $visitante)
    {
        $this->ensureVisitanteColegio($visitante);

        $data = $request->validate([
            'tipo_documento' => ['required', 'string', 'max:20'],
            'numero_documento' => ['required', 'string', 'max:20'],
            'apellido_paterno' => ['required', 'string', 'max:255'],
            'apellido_materno' => ['nullable', 'string', 'max:255'],
            'nombres' => ['required', 'string', 'max:255'],
            'correo' => ['nullable', 'email', 'max:255'],
            'telefono' => ['nullable', 'string', 'max:30'],
            'motivo' => ['nullable', 'string', 'max:255'],
            'activo' => ['nullable', 'boolean'],
        ]);

        $data['activo'] = $request->boolean('activo', true);

        $visitante->update($data);

        return redirect()
            ->route('identification.visitantes.index')
            ->with('success', 'Visitante actualizado.');
    }

    protected function ensureVisitanteColegio(Visitante $visitante): void
    {
        $schoolId = $this->currentSchoolId();

        abort_unless(
            $schoolId && (int) $visitante->colegio_id === (int) $schoolId,
            404
        );
    }
}
