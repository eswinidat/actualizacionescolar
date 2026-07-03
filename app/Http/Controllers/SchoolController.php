<?php

namespace App\Http\Controllers;

use App\Models\School;
use App\Http\Requests\StoreSchoolRequest;
use App\Http\Requests\UpdateSchoolRequest;
use Illuminate\Http\Request;

class SchoolController extends Controller
{
    public function index()
    {
        $estatales = School::where('tipo_gestion', 'estatal')->orderBy('name')->get();
        $privados = School::where('tipo_gestion', 'privado')->orderBy('name')->get();

        return view('schools.index', compact('estatales', 'privados'));
    }

    public function create()
    {
        return view('schools.create');
    }

    public function store(StoreSchoolRequest $request)
    {
        $data = $request->validated();
        $data = $this->procesarArchivos($request, $data);

        School::create($data);

        return redirect()
            ->route('schools.index')
            ->with('success', 'Colegio registrado correctamente.');
    }

    public function show(School $school)
    {
        return view('schools.show', compact('school'));
    }

    public function edit(School $school)
    {
        return view('schools.edit', compact('school'));
    }

    public function update(UpdateSchoolRequest $request, School $school)
    {
        $data = $request->validated();
        $data = $this->procesarArchivos($request, $data, $school);

        $school->update($data);

        return redirect()
            ->route('schools.index')
            ->with('success', 'Colegio actualizado correctamente.');
    }

    public function destroy(School $school)
    {
        $school->delete();

        return redirect()
            ->route('schools.index')
            ->with('success', 'Colegio eliminado correctamente.');
    }

    protected function procesarArchivos(Request $request, array $data, ?School $school = null): array
    {
        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('colegios/fotos', 'public');
        }

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('colegios/logos', 'public');
        }

        unset($data['foto_file'], $data['logo_file']);

        return $data;
    }
}
