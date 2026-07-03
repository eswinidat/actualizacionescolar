<?php

namespace Database\Seeders;

use App\Models\School;
use App\Modules\Identification\Models\OrganigramaColegio;
use App\Modules\Identification\Models\PlantillaCarnet;
use Illuminate\Database\Seeder;

class CarnetSeeder extends Seeder
{
    public function run(): void
    {
        School::all()->each(function (School $school) {
            PlantillaCarnet::firstOrCreate(
                ['colegio_id' => $school->id, 'nombre' => 'Modelo estándar'],
                [
                    'encabezado' => 'Carnet de identificación',
                    'color_estudiante' => '#2563eb',
                    'color_docente' => '#059669',
                    'color_director' => '#7c3aed',
                    'color_secretaria' => '#d97706',
                    'color_visitante' => '#64748b',
                ]
            );

            if (OrganigramaColegio::withoutGlobalScopes()->where('colegio_id', $school->id)->exists()) {
                return;
            }

            $director = OrganigramaColegio::create([
                'colegio_id' => $school->id,
                'cargo' => 'Director',
                'nombre_completo' => $school->principal_name ?: 'Director del colegio',
                'nivel' => 1,
                'orden' => 1,
                'correo' => $school->email,
                'telefono' => $school->phone,
            ]);

            OrganigramaColegio::create([
                'colegio_id' => $school->id,
                'cargo' => 'Secretaria General',
                'nombre_completo' => 'Por asignar',
                'padre_id' => $director->id,
                'nivel' => 2,
                'orden' => 1,
            ]);

            OrganigramaColegio::create([
                'colegio_id' => $school->id,
                'cargo' => 'Coordinación Académica',
                'nombre_completo' => 'Por asignar',
                'padre_id' => $director->id,
                'nivel' => 2,
                'orden' => 2,
            ]);
        });
    }
}
