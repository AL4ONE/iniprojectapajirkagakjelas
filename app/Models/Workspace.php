<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Workspace extends Model
{
    public $incrementing = false;
    protected $keyType = 'string';

    protected $guarded = [];
    public function usagelogs(){
        return $this->hasMany(UsageLog::class);
    }
    public function apiTokens(){
        return $this->hasMany(ApiToken::class);
    }
    public function quotas(){
        return $this->hasMany(Quota::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
