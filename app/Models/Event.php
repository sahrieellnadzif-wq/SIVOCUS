<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Event extends Model
{
    protected $fillable = [
        'created_by',
        'title',
        'slug',
        'description',
        'banner_image',
        'registration_start',
        'registration_end',
        'event_start',
        'event_end',
        'announcement_date',
        'target_quota',
        'is_active',
    ];

    protected $casts = [
        'registration_start' => 'datetime',
        'registration_end' => 'datetime',
        'event_start' => 'datetime',
        'event_end' => 'datetime',
        'announcement_date' => 'datetime',
        'is_active' => 'boolean',
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function isOwnedBy(?User $user): bool
    {
        if (! $user) {
            return false;
        }

        if ($this->created_by === null) {
            return true;
        }

        return (int) $this->created_by === (int) $user->id;
    }

    public function divisions(): HasMany
    {
        return $this->hasMany(EventDivision::class);
    }

    public function applications(): HasMany
    {
        return $this->hasMany(Application::class);
    }

    public function registrationStatus(): string
    {
        if (now()->lt($this->registration_start)) {
            return 'upcoming';
        }

        if (now()->gt($this->registration_end)) {
            return 'closed';
        }

        return 'open';
    }
}
