<?php

namespace App\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;

class OrganizationScope implements Scope
{
    public function apply(Builder $builder, Model $model): void
    {
        if (app()->bound('currentOrganization')) {
            $org = app('currentOrganization');
            if ($org) {
                $builder->where($model->getTable() . '.organization_id', $org->id);
            }
        }
    }
}
