<?php

namespace App\Models;

use App\Models\SugamUser;
use App\Services\SugamStatsService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class SugamStats extends Model
{
    use HasFactory;
    protected $casts = ['id' => 'string'];
    protected static bool $statsFetched = false;

    protected static function booted()
    {
        static::retrieved(function ($model) {
            if (!static::$statsFetched) {
                $user_data = Auth::user();
                $username = $model['name'];
                $url = $user_data['sugam_url'];
                static::$statsFetched = true;
                $model->getLatestStatsFromService($username, $url);
            }
        });
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(SugamUser::class, 'sugamuser_sugam_stat', 'sugamuser_id', 'sugam_stat_id');
    }

    public function getLatestStatsFromService(string $username, string $url)
    {
        SugamStatsService::getLatestUserStats($username, $url);
    }
}
