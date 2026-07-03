<?php

namespace App\Modules\Identification\Models;

use App\Modules\Core\Traits\BelongsToColegio;
use Illuminate\Database\Eloquent\Model;

class Visitante extends Model
{
    use BelongsToColegio;

    protected $table = 'visitantes';

    protected $fillable = [
        'colegio_id',
        'tipo_documento',
        'numero_documento',
        'apellido_paterno',
        'apellido_materno',
        'nombres',
        'correo',
        'telefono',
        'foto',
        'motivo',
        'activo',
    ];

    protected function casts(): array
    {
        return [
            'activo' => 'boolean',
        ];
    }

    public function nombreCompleto(): string
    {
        return trim("{$this->apellido_paterno} {$this->apellido_materno} {$this->nombres}");
    }
}
