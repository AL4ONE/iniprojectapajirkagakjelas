<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UsageLog extends Model
{
    public function workspace()
    {
        return $this->belongsTo(Workspace::class);
    }
    public function apiToken()
    {
        return $this->belongsTo(apiToken::class);
    }
}
