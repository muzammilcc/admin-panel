<?php

namespace App\Models\Scopes;

use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;
use Illuminate\Database\Eloquent\Builder;

class AccountScope implements Scope
{
    /**
     * Apply the scope to a given Eloquent query builder.
     */
    public function apply(Builder $builder, Model $model): void
    {
        $user = Auth::user();
        $accountId = $user->user_data['account_id'] ?? null;
     
        $builder->join('account_sugam_user','account_sugam_user.sugam_user_id','=','sugam_users.id')
                ->where('account_id', $accountId);
    }
}
