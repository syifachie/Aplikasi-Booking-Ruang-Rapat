<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    /**
     * Predefined hourly booking slots (start => end).
     *
     * @var array<string, string>
     */
    public const TIME_SLOTS = [
        '08:00' => '09:00',
        '09:00' => '10:00',
        '10:00' => '11:00',
        '11:00' => '12:00',
        '12:00' => '13:00',
        '13:00' => '14:00',
        '14:00' => '15:00',
        '15:00' => '16:00',
        '16:00' => '17:00',
    ];

    protected $fillable = [
        'booking_code',
        'user_id',
        'room_id',
        'division_id',
        'requester_name',
        'division_name',
        'title',
        'booking_date',
        'purpose',
        'start_time',
        'end_time',
        'status',
        'is_read_by_admin',
        'notes',
        'rejection_reason',
        'admin_note',
    ];

    protected function casts(): array
    {
        return [
            'start_time' => 'datetime',
            'end_time' => 'datetime',
            'booking_date' => 'date',
            'is_read_by_admin' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    public function division(): BelongsTo
    {
        return $this->belongsTo(Division::class);
    }

    public function getDisplayRequesterNameAttribute(): string
    {
        return $this->requester_name ?: ($this->user->name ?? '-');
    }

    public function getDisplayDivisionNameAttribute(): string
    {
        return $this->division_name ?: ($this->division->name ?? '-');
    }
}
