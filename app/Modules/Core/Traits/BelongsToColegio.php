<?php

namespace App\Modules\Core\Traits;

use App\Models\School;
use App\Modules\Core\Scopes\ColegioScope;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

trait BelongsToColegio
{
    public static function bootBelongsToColegio(): void
    {
        static::addGlobalScope(new ColegioScope);

        static::creating(function ($model) {
            if (! $model->colegio_id && app()->bound('current_school_id')) {
                $model->colegio_id = app('current_school_id');
            }
        });
    }

    public function colegio(): BelongsTo
    {
        return $this->belongsTo(School::class, 'colegio_id');
    }
}
