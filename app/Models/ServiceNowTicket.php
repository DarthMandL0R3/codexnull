<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServiceNowTicket extends Model
{
    use HasFactory;

    protected $fillable = [
        'deletion_request_id',
        'ticket_number',
        'status',
        'priority',
        'payload',
        'response',
        'triggered_at',
        'resolved_at',
    ];

    protected function casts(): array
    {
        return [
            'payload' => 'array',
            'response' => 'array',
            'triggered_at' => 'datetime',
            'resolved_at' => 'datetime',
        ];
    }

    public function deletionRequest()
    {
        return $this->belongsTo(DeletionRequest::class);
    }
}
