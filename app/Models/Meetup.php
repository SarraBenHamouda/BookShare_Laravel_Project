<?php
// app/Models/Meetup.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Meetup extends Model
{
    use HasFactory;

    protected $fillable = [
        'organizer_id',
        'location_id',
        'name',
        'description',
        'datetime',
        'max_participants',
        'status'
    ];

    protected $casts = [
        'datetime' => 'datetime',
    ];

    protected $appends = ['current_participants'];

    public function organizer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'organizer_id');
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    public function participants(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'meetup_participants')
            ->withTimestamps()
            ->withPivot('status');
    }

    public function confirmedParticipants(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'meetup_participants')
            ->wherePivot('status', 'confirmed')
            ->withTimestamps();
    }

    public function getCurrentParticipantsAttribute(): int
    {
        // Count organizer + confirmed participants
        return 1 + $this->confirmedParticipants()->count();
    }

    // Helper method to check if user can join
    public function canJoin(): bool
    {
        return $this->current_participants < $this->max_participants &&
            $this->status === 'upcoming' &&
            $this->datetime > now();
    }
}
