<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Subscription extends Model
{
    protected $fillable = [
        'user_id',
        'plan',
        'status',
        'storage_limit',
        'max_file_size',
        'daily_processing_limit',
        'started_at',
        'expires_at',
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'expires_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function isActive(): bool
    {
        return $this->status === 'active' && 
               ($this->expires_at === null || $this->expires_at->isFuture());
    }

    public function getRemainingStorage(): int
    {
        return $this->storage_limit - $this->user->files()->sum('file_size');
    }

    public static function createFreeSubscription(User $user): self
    {
        return self::create([
            'user_id' => $user->id,
            'plan' => 'free',
            'status' => 'active',
            'storage_limit' => 1073741824, // 1GB
            'max_file_size' => 52428800, // 50MB
            'daily_processing_limit' => 10,
        ]);
    }
}
