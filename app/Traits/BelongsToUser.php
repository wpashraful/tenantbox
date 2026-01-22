<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

trait BelongsToUser
{
    /**
     * Boot the BelongsToUser trait for a model.
     */
    protected static function bootBelongsToUser(): void
    {
        // Automatically add user_id when creating
        static::creating(function (Model $model) {
            if (auth()->check() && !$model->user_id) {
                $model->user_id = auth()->id();
            }
            
            // For Payment model: if user_id not set but tenant_id is, get user_id from tenant
            if (!$model->user_id && isset($model->tenant_id)) {
                $tenant = \App\Models\Tenants::withoutGlobalScope('user')->find($model->tenant_id);
                if ($tenant) {
                    $model->user_id = $tenant->user_id;
                }
            }
        });

        // Automatically scope all queries to current user
        static::addGlobalScope('user', function (Builder $builder) {
            if (auth()->check()) {
                $builder->where($builder->getModel()->getTable() . '.user_id', auth()->id());
            }
        });
    }
}
