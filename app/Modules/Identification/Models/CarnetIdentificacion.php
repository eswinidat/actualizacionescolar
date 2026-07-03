<?php

namespace App\Modules\Identification\Models;

use App\Modules\Core\Traits\BelongsToColegio;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CarnetIdentificacion extends Model
{
    use BelongsToColegio;

    protected $table = 'carnets_identificacion';

    protected $fillable = [
        'colegio_id',
        'plantilla_carnet_id',
        'tipo_persona',
        'persona_tipo',
        'persona_id',
        'numero_documento',
        'nombres_completos',
        'correo',
        'telefono',
        'foto_ruta',
        'cargo',
        'codigo_carnet',
        'generado_en',
    ];

    protected function casts(): array
    {
        return [
            'generado_en' => 'datetime',
        ];
    }

    public function plantilla(): BelongsTo
    {
        return $this->belongsTo(PlantillaCarnet::class, 'plantilla_carnet_id');
    }
}
