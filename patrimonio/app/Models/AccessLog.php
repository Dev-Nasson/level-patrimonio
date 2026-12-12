<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AccessLog extends Model
{
    protected $fillable = [
        'user_id',
        'action',
        'description',
        'route_name',
        'method',
        'path',
        'ip_address',
        'device',
        'platform',
        'browser',
        'user_agent',
        'session_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
