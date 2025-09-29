<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;

class Session extends Model
{
    protected $table = 'game_sessions';

    protected $fillable = [
        'seat_id',
        'game_id',
        'game_name',
        'game_attribute_value',
        'number_of_players',
        'game_price',
        'final_price',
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
            'game_price' => 'decimal:2',
            'final_price' => 'decimal:2',
            'total_amount' => 'decimal:2',
        ];
    }

    public function seat(): BelongsTo
    {
        return $this->belongsTo(Seat::class);
    }

    public function game(): BelongsTo
    {
        return $this->belongsTo(Game::class);
    }

    public function purchases(): HasMany
    {
        return $this->hasMany(Purchase::class);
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
        if ($this->final_price) {
            return $this->final_price;
        }

        // Calculate based on duration and pricing
        $duration = $this->calculateDuration();

        if ($this->game && $this->game_attribute_value) {
            // Game-based pricing
            $gamePrice = $this->game->calculatePrice($this->game_attribute_value);
            $seatPrice = ($duration / 60) * $this->hourly_rate;
            return max($gamePrice, $seatPrice);
        }

        // Fallback to seat-based pricing
        $hours = $duration / 60;
        return round($hours * $this->hourly_rate, 2);
    }

    public function calculateGamePrice(): float
    {
        if (!$this->game || !$this->game_attribute_value) {
            return 0;
        }

        $basePrice = $this->game->calculatePrice($this->game_attribute_value);
        return $basePrice * $this->number_of_players;
    }

    public function calculateSeatPrice(): float
    {
        $duration = $this->calculateDuration();
        $hours = $duration / 60;
        return round($hours * $this->hourly_rate, 2);
    }

    public function calculateFinalPrice(): float
    {
        $gamePrice = $this->calculateGamePrice();
        $seatPrice = $this->calculateSeatPrice();

        return max($gamePrice, $seatPrice);
    }

    public function endSession(): void
    {
        $this->ended_at = now();
        $this->duration_minutes = $this->calculateDuration();

        // Calculate prices
        $this->game_price = $this->calculateGamePrice();
        $this->final_price = $this->calculateFinalPrice();
        $this->total_amount = $this->final_price;

        $this->status = 'completed';
        $this->save();

        // Update seat status
        $this->seat->update(['status' => 'available']);
    }
}
