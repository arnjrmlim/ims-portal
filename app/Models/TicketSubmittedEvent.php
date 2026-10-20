<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TicketSubmittedEvent extends Model
{
    protected $table = 'ticket_submitted_events';

    const CREATED_AT = 'occurred_at';
    const UPDATED_AT = null;

    protected $fillable = [
        'ticket_id',
        'ticket_number',
        'employee_name',
        'department',
        'category',
        'priority',
    ];

    protected $casts = [
        'occurred_at' => 'datetime',
    ];
}
