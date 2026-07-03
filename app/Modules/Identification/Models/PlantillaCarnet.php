<?php

namespace App\Modules\Identification\Models;

use App\Modules\Core\Traits\BelongsToColegio;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PlantillaCarnet extends Model
{
    use BelongsToColegio;

    protected $table = 'plantillas_carnet';

    protected $fillable = [
        'colegio_id',
        'nombre',
        'color_estudiante',
        'color_docente',
        'color_director',
        'color_secretaria',
        'color_visitante',
        'encabezado',
        'mostrar_qr',
        'activo',
    ];

    protected function casts(): array
    {
        return [
            'mostrar_qr' => 'boolean',
            'activo' => 'boolean',
        ];
    }

    public const TIPOS_PERSONA = [
        'estudiante' => 'Estudiante',
        'docente' => 'Docente',
        'director' => 'Director',
        'secretaria' => 'Secretaria',
        'visitante' => 'Visitante',
    ];

    public function colorPara(string $tipoPersona): string
    {
        return match ($tipoPersona) {
            'estudiante' => $this->color_estudiante,
            'docente' => $this->color_docente,
            'director' => $this->color_director,
            'secretaria' => $this->color_secretaria,
            'visitante' => $this->color_visitante,
            default => '#334155',
        };
    }

    public function carnets(): HasMany
    {
        return $this->hasMany(CarnetIdentificacion::class, 'plantilla_carnet_id');
    }
}
