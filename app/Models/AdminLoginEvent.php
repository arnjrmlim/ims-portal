<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdminLoginEvent extends Model
{
    protected $table = 'admin_login_events';

    // Table uses occurred_at only — no updated_at
    const CREATED_AT = 'occurred_at';
    const UPDATED_AT = null;

    protected $fillable = [
        'user_id',
        'admin_name',
        'role',
        'ip_address',
    ];

    protected $casts = [
        'occurred_at' => 'datetime',
    ];
}
