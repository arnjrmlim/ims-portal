<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ticket extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'tickets';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'ticket_number',
        'employee_name',
        'department',
        'contact',
        'computer_name',
        'category',
        'priority',
        'description',
        'screenshot_path',
        'status',
        'assigned_technician',
        'admin_notes',
        'launch_params',
        'resolved_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'launch_params' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'resolved_at' => 'datetime',
    ];

    /**
     * Get the logs for the ticket.
     */
    public function logs(): HasMany
    {
        return $this->hasMany(TicketLog::class, 'ticket_id');
    }

    /**
     * Get the attachments for the ticket.
     */
    public function attachments(): HasMany
    {
        return $this->hasMany(TicketAttachment::class, 'ticket_id');
    }

    /**
     * Check if ticket is open.
     */
    public function isOpen(): bool
    {
        return in_array($this->status, ['Pending', 'In Progress', 'Waiting for User']);
    }

    /**
     * Check if ticket is resolved.
     */
    public function isResolved(): bool
    {
        return in_array($this->status, ['Resolved', 'Closed']);
    }

    /**
     * Get status color for UI.
     */
    public function getStatusColor(): string
    {
        return match($this->status) {
            'Pending' => 'yellow',
            'In Progress' => 'blue',
            'Waiting for User' => 'orange',
            'Resolved' => 'green',
            'Closed' => 'gray',
            'Cancelled' => 'red',
            default => 'gray',
        };
    }

    /**
     * Get priority color for UI.
     */
    public function getPriorityColor(): string
    {
        return match($this->priority) {
            'Low' => 'gray',
            'Normal' => 'blue',
            'High' => 'orange',
            'Critical' => 'red',
            default => 'gray',
        };
    }
}
