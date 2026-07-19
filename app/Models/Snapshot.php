<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Snapshot extends Model
{
    use HasFactory, SoftDeletes;

    protected $casts = [
        'azure_created_at' => 'datetime',
    ];

    protected $fillable = [
        'name',
        'resource_group',
        'subscription_id',
        'region',
        'azure_resource_id',
        'disk_name',
        'disk_size_gb',
        'owner_email',
        'owner_name',
        'status',
        'notes',
        'azure_created_at',
    ];

    public function deletionRequests()
    {
        return $this->hasMany(DeletionRequest::class);
    }

    public function latestDeletionRequest()
    {
        return $this->hasOne(DeletionRequest::class)->latestOfMany();
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopePendingDeletion($query)
    {
        return $query->where('status', 'pending_deletion');
    }

    public function scopeOlderThanDays($query, int $days)
    {
        return $query->whereDate('azure_created_at', '<=', now()->subDays($days));
    }

    public function ageInDays(): ?int
    {
        return $this->azure_created_at?->diffInDays(now());
    }
}
