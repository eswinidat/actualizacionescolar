<?php

namespace App\Modules\Identification\Services;

use App\Models\School;
use App\Models\User;
use App\Modules\Academic\Models\Teacher;
use App\Modules\Enrollment\Models\Student;
use App\Modules\Identification\Models\Visitante;
use Illuminate\Support\Collection;

class PersonaBusquedaService
{
    public function buscar(?string $termino, ?int $colegioId = null, ?string $tipo = null): Collection
    {
        if (! $termino && ! $colegioId) {
            return collect();
        }

        $resultados = collect();

        if (! $tipo || $tipo === 'estudiante') {
            $resultados = $resultados->merge($this->buscarEstudiantes($termino, $colegioId));
        }

        if (! $tipo || $tipo === 'docente') {
            $resultados = $resultados->merge($this->buscarDocentes($termino, $colegioId));
        }

        if (! $tipo || in_array($tipo, ['director', 'secretaria'], true)) {
            $resultados = $resultados->merge($this->buscarPersonal($termino, $colegioId, $tipo));
        }

        if (! $tipo || $tipo === 'visitante') {
            $resultados = $resultados->merge($this->buscarVisitantes($termino, $colegioId));
        }

        return $resultados->sortBy(['colegio_nombre', 'apellidos'])->values();
    }

    public function resolver(string $clave): ?array
    {
        [$tipo, $id] = array_pad(explode(':', $clave, 2), 2, null);

        if (! $tipo || ! $id) {
            return null;
        }

        return match ($tipo) {
            'estudiante' => $this->mapearEstudiante(Student::withoutGlobalScopes()->find($id)),
            'docente' => $this->mapearDocente(Teacher::withoutGlobalScopes()->find($id)),
            'director', 'secretaria' => $this->mapearUsuario(User::find($id), $tipo),
            'visitante' => $this->mapearVisitante(Visitante::withoutGlobalScopes()->find($id)),
            default => null,
        };
    }

    protected function buscarEstudiantes(?string $termino, ?int $colegioId): Collection
    {
        $query = Student::withoutGlobalScopes();

        if ($colegioId) {
            $query->where('school_id', $colegioId);
        }

        if ($termino) {
            $query->where(function ($q) use ($termino) {
                $q->where('document_number', 'like', "%{$termino}%")
                    ->orWhere('first_name', 'like', "%{$termino}%")
                    ->orWhere('last_name', 'like', "%{$termino}%")
                    ->orWhere('middle_name', 'like', "%{$termino}%");
            });
        }

        return $query->limit(100)->get()->map(fn ($s) => $this->mapearEstudiante($s))->filter();
    }

    protected function buscarDocentes(?string $termino, ?int $colegioId): Collection
    {
        $query = Teacher::withoutGlobalScopes();

        if ($colegioId) {
            $query->where('school_id', $colegioId);
        }

        if ($termino) {
            $query->where(function ($q) use ($termino) {
                $q->where('document_number', 'like', "%{$termino}%")
                    ->orWhere('first_name', 'like', "%{$termino}%")
                    ->orWhere('last_name', 'like', "%{$termino}%")
                    ->orWhere('middle_name', 'like', "%{$termino}%");
            });
        }

        return $query->limit(100)->get()->map(fn ($t) => $this->mapearDocente($t))->filter();
    }

    protected function buscarPersonal(?string $termino, ?int $colegioId, ?string $tipo): Collection
    {
        $roles = match ($tipo) {
            'director' => ['Administrador Colegio'],
            'secretaria' => ['Secretaria'],
            default => ['Administrador Colegio', 'Secretaria'],
        };

        $query = User::role($roles);

        if ($colegioId) {
            $query->where('school_id', $colegioId);
        }

        if ($termino) {
            $query->where(function ($q) use ($termino) {
                $q->where('name', 'like', "%{$termino}%")
                    ->orWhere('email', 'like', "%{$termino}%");
            });
        }

        return $query->limit(50)->get()->map(function (User $user) {
            $tipoPersona = $user->hasRole('Administrador Colegio') ? 'director' : 'secretaria';

            return $this->mapearUsuario($user, $tipoPersona);
        })->filter();
    }

    protected function buscarVisitantes(?string $termino, ?int $colegioId): Collection
    {
        $query = Visitante::withoutGlobalScopes()->where('activo', true);

        if ($colegioId) {
            $query->where('colegio_id', $colegioId);
        }

        if ($termino) {
            $query->where(function ($q) use ($termino) {
                $q->where('numero_documento', 'like', "%{$termino}%")
                    ->orWhere('nombres', 'like', "%{$termino}%")
                    ->orWhere('apellido_paterno', 'like', "%{$termino}%")
                    ->orWhere('apellido_materno', 'like', "%{$termino}%");
            });
        }

        return $query->limit(50)->get()->map(fn ($v) => $this->mapearVisitante($v))->filter();
    }

    protected function mapearEstudiante(?Student $student): ?array
    {
        if (! $student) {
            return null;
        }

        $colegio = School::find($student->school_id);
        $enrollment = \App\Modules\Enrollment\Models\Enrollment::withoutGlobalScopes()
            ->where('student_id', $student->id)
            ->where('status', 'active')
            ->with('section')
            ->latest('enrollment_date')
            ->first();

        return [
            'clave' => "estudiante:{$student->id}",
            'tipo' => 'estudiante',
            'tipo_etiqueta' => 'Estudiante',
            'colegio_id' => $student->school_id,
            'colegio_nombre' => $colegio?->name ?? '—',
            'documento_tipo' => $student->document_type,
            'documento' => $student->document_number,
            'apellidos' => trim("{$student->last_name} {$student->middle_name}"),
            'nombres_completos' => $student->fullName(),
            'correo' => $student->email,
            'telefono' => $student->phone,
            'foto' => $student->photo,
            'cargo' => $enrollment?->section?->name ? 'Sección '.$enrollment->section->name : 'Estudiante',
            'persona_tipo' => Student::class,
            'persona_id' => $student->id,
        ];
    }

    protected function mapearDocente(?Teacher $teacher): ?array
    {
        if (! $teacher) {
            return null;
        }

        $colegio = School::find($teacher->school_id);

        return [
            'clave' => "docente:{$teacher->id}",
            'tipo' => 'docente',
            'tipo_etiqueta' => 'Docente',
            'colegio_id' => $teacher->school_id,
            'colegio_nombre' => $colegio?->name ?? '—',
            'documento_tipo' => $teacher->document_type,
            'documento' => $teacher->document_number,
            'apellidos' => trim("{$teacher->last_name} {$teacher->middle_name}"),
            'nombres_completos' => trim("{$teacher->last_name} {$teacher->middle_name} {$teacher->first_name}"),
            'correo' => $teacher->email,
            'telefono' => $teacher->phone,
            'foto' => $teacher->photo ?? null,
            'cargo' => $teacher->specialty ?: 'Docente',
            'persona_tipo' => Teacher::class,
            'persona_id' => $teacher->id,
        ];
    }

    protected function mapearUsuario(?User $user, string $tipoPersona): ?array
    {
        if (! $user) {
            return null;
        }

        $colegio = School::find($user->school_id);
        $etiqueta = $tipoPersona === 'director' ? 'Director' : 'Secretaria';

        return [
            'clave' => "{$tipoPersona}:{$user->id}",
            'tipo' => $tipoPersona,
            'tipo_etiqueta' => $etiqueta,
            'colegio_id' => $user->school_id,
            'colegio_nombre' => $colegio?->name ?? '—',
            'documento_tipo' => '—',
            'documento' => 'U-'.$user->id,
            'apellidos' => $user->name,
            'nombres_completos' => $user->name,
            'correo' => $user->email,
            'telefono' => null,
            'foto' => null,
            'cargo' => $etiqueta,
            'persona_tipo' => User::class,
            'persona_id' => $user->id,
        ];
    }

    protected function mapearVisitante(?Visitante $visitante): ?array
    {
        if (! $visitante) {
            return null;
        }

        $colegio = School::find($visitante->colegio_id);

        return [
            'clave' => "visitante:{$visitante->id}",
            'tipo' => 'visitante',
            'tipo_etiqueta' => 'Visitante',
            'colegio_id' => $visitante->colegio_id,
            'colegio_nombre' => $colegio?->name ?? '—',
            'documento_tipo' => $visitante->tipo_documento,
            'documento' => $visitante->numero_documento,
            'apellidos' => trim("{$visitante->apellido_paterno} {$visitante->apellido_materno}"),
            'nombres_completos' => $visitante->nombreCompleto(),
            'correo' => $visitante->correo,
            'telefono' => $visitante->telefono,
            'foto' => $visitante->foto,
            'cargo' => $visitante->motivo ?: 'Visitante',
            'persona_tipo' => Visitante::class,
            'persona_id' => $visitante->id,
        ];
    }
}
