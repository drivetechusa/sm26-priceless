<?php

namespace App\Models\Scopes;

use App\Models\School;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;

class ExcludesSandboxScope implements Scope
{
    public function apply(Builder $builder, Model $model): void
    {
        if ($sandboxId = School::sandboxId()) {
            $builder->where($model->qualifyColumn('school_id'), '!=', $sandboxId);
        }
    }
}
