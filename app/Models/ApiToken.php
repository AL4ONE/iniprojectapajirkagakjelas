<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApiToken extends Model
{
    public function workspace(){
        return $this->belongsTo(Workspace::class);
    }
    public function usageLogs(){
        return $this->hasMany(UsageLog::class);
    }
}
