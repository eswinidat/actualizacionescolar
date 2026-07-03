<?php

namespace App\Modules\Identification\Models;

use App\Models\User;
use App\Modules\Core\Traits\BelongsToColegio;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OrganigramaColegio extends Model
{
    use BelongsToColegio;

    protected $table = 'organigrama_colegio';

    protected $fillable = [
        'colegio_id',
        'cargo',
        'nombre_completo',
        'usuario_id',
        'padre_id',
        'orden',
        'nivel',
        'correo',
        'telefono',
    ];

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    public function padre(): BelongsTo
    {
        return $this->belongsTo(self::class, 'padre_id');
    }

    public function hijos(): HasMany
    {
        return $this->hasMany(self::class, 'padre_id')->orderBy('orden');
    }
}
