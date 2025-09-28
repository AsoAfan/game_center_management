<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;

class Session extends Model
{
    protected $table = 'game_sessions';

    protected $fillable = [
        'seat_id',
        'customer_id',
        'started_at',
        'ended_at',
        'duration_minutes',
        'hourly_rate',
        'total_amount',
        'status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'started_at' => 'datetime',
            'ended_at' => 'datetime',
            'hourly_rate' => 'decimal:2',
            'total_amount' => 'decimal:2',
        ];
    }

    public function seat(): BelongsTo
    {
        return $this->belongsTo(Seat::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }

    public function calculateDuration(): int
    {
        if (!$this->ended_at) {
            return now()->diffInMinutes($this->started_at);
        }

        return $this->ended_at->diffInMinutes($this->started_at);
    }

    public function calculateTotal(): float
    {
        $duration = $this->calculateDuration();
        $hours = $duration / 60;

        return round($hours * $this->hourly_rate, 2);
    }

    public function endSession(): void
    {
        $this->ended_at = now();
        $this->duration_minutes = $this->calculateDuration();
        $this->total_amount = $this->calculateTotal();
        $this->status = 'completed';
        $this->save();

        // Update seat status
        $this->seat->update(['status' => 'available']);

        // Update customer stats
        $this->customer->updateStats();
    }
}
