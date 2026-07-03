<?php

namespace App\Modules\Identification\Models;

use Illuminate\Database\Eloquent\Model;

class TokenAccesoPersona extends Model
{
    protected $table = 'tokens_acceso_persona';

    protected $fillable = [
        'colegio_id',
        'tipo_persona',
        'persona_tipo',
        'persona_id',
        'token',
    ];
}
