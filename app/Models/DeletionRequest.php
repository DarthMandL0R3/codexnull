<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DeletionRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'snapshot_id',
        'owner_email',
        'token',
        'status',
        'approved_at',
        'rejected_at',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'approved_at' => 'datetime',
            'rejected_at' => 'datetime',
        ];
    }

    public function snapshot()
    {
        return $this->belongsTo(Snapshot::class);
    }

    public function serviceNowTicket()
    {
        return $this->hasOne(ServiceNowTicket::class);
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }
}
