<?php

namespace App\Models\Scopes;

use App\Models\School;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;

class ExcludesSandboxSeminarsScope implements Scope
{
    public function apply(Builder $builder, Model $model): void
    {
        if ($sandboxId = School::sandboxId()) {
            $builder->whereHas('classroom', fn ($query) => $query->where('school_id', '!=', $sandboxId));
        }
    }
}
