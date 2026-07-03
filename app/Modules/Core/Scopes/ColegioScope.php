<?php

namespace App\Modules\Core\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;

class ColegioScope implements Scope
{
    public function apply(Builder $builder, Model $model): void
    {
        if (! app()->bound('current_school_id')) {
            return;
        }

        $colegioId = app('current_school_id');

        if ($colegioId) {
            $builder->where($model->getTable().'.colegio_id', $colegioId);
        }
    }
}
