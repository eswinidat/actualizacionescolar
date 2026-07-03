<?php

namespace App\Modules\Identification\Services;

use App\Models\School;
use App\Modules\Enrollment\Models\Student;
use App\Modules\Identification\Models\TokenAccesoPersona;
use App\Modules\Treasury\Models\StudentCharge;
use Carbon\Carbon;
use Illuminate\Support\Str;

class AccesoVerificacionService
{
    public function __construct(
        protected PersonaBusquedaService $busqueda
    ) {}

    public function tokenParaPersona(array $persona): string
    {
        $registro = TokenAccesoPersona::firstOrCreate(
            [
                'persona_tipo' => $persona['persona_tipo'],
                'persona_id' => $persona['persona_id'],
            ],
            [
                'colegio_id' => $persona['colegio_id'],
                'tipo_persona' => $persona['tipo'],
                'token' => Str::uuid()->toString(),
            ]
        );

        return $registro->token;
    }

    public function verificar(string $token): ?array
    {
        $registro = TokenAccesoPersona::where('token', $token)->first();

        if (! $registro) {
            return null;
        }

        $clave = "{$registro->tipo_persona}:{$registro->persona_id}";
        $persona = $this->busqueda->resolver($clave);

        if (! $persona) {
            return null;
        }

        $colegio = School::find($persona['colegio_id']);
        $edad = $this->calcularEdad($persona);
        $deudas = $this->pensionesAtrasadas($persona);
        $tieneDeuda = $deudas->isNotEmpty();

        return [
            'persona' => $persona,
            'colegio' => $colegio,
            'edad' => $edad,
            'pensiones_atrasadas' => $deudas,
            'tiene_deuda' => $tieneDeuda,
            'contorno' => $tieneDeuda ? 'rojo' : 'verde',
            'contorno_color' => $tieneDeuda ? '#dc2626' : '#16a34a',
            'verificado_en' => now()->format('d/m/Y H:i:s'),
        ];
    }

    protected function calcularEdad(array $persona): ?int
    {
        if ($persona['tipo'] !== 'estudiante') {
            return null;
        }

        $student = Student::withoutGlobalScopes()->find($persona['persona_id']);

        if (! $student?->birth_date) {
            return null;
        }

        return Carbon::parse($student->birth_date)->age;
    }

    protected function pensionesAtrasadas(array $persona)
    {
        if ($persona['tipo'] !== 'estudiante') {
            return collect();
        }

        return StudentCharge::withoutGlobalScopes()
            ->with('paymentConcept')
            ->where('school_id', $persona['colegio_id'])
            ->where('student_id', $persona['persona_id'])
            ->whereIn('status', ['pending', 'partial', 'overdue'])
            ->whereDate('due_date', '<', now())
            ->orderBy('due_date')
            ->get()
            ->map(fn ($c) => [
                'descripcion' => $c->description ?: ($c->paymentConcept->name ?? 'Pensión'),
                'periodo' => $c->period_label,
                'vencimiento' => $c->due_date?->format('d/m/Y'),
                'saldo' => number_format($c->balance(), 2),
                'estado' => StudentCharge::STATUSES[$c->status] ?? $c->status,
            ]);
    }
}
