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
        'setup_time_minutes',
        'pure_game_time_minutes',
        'game_started_at',
        'game_ended_at',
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
            'game_started_at' => 'datetime',
            'game_ended_at' => 'datetime',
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

    public function calculatePureGameTime(): int
    {
        // If we have stored pure game time, use it
        if ($this->pure_game_time_minutes > 0) {
            return $this->pure_game_time_minutes;
        }

        // If game has ended, calculate the duration
        if ($this->game_started_at && $this->game_ended_at) {
            return $this->game_ended_at->diffInMinutes($this->game_started_at);
        }

        // If game is still running, calculate current duration
        if ($this->game_started_at && !$this->game_ended_at) {
            return now()->diffInMinutes($this->game_started_at);
        }

        // If no game time tracking, assume all time is game time (fallback)
        return $this->calculateDuration();
    }

    public function calculateSetupTime(): int
    {
        if ($this->setup_time_minutes > 0) {
            return $this->setup_time_minutes;
        }

        if ($this->game_started_at) {
            return $this->game_started_at->diffInMinutes($this->started_at);
        }

        // Auto-calculate setup time based on game type
        if ($this->game) {
            return $this->getAutoSetupTime();
        }

        // Default setup time for non-game sessions
        return 0;
    }

    public function getAutoSetupTime(): int
    {
        if (!$this->game) {
            return 0;
        }

        // For FIFA and other sports games, use halftime duration as setup time
        if ($this->game->pricing_type === 'matches' || $this->game->name === 'FIFA 26') {
            return 15;  // 15 minutes setup time (half of 30 min halftime)
        }

        // For time-based games like COD, use a percentage of the minimum time
        if ($this->game->pricing_type === 'gametime') {
            $tiers = $this->game->pricing_tiers;
            if ($tiers && count($tiers) > 0) {
                $minTime = min(array_column($tiers, 'attribute_value'));
                return max(5, intval($minTime * 0.1));  // 10% of minimum time, at least 5 minutes
            }
        }

        // For other games, use a reasonable default
        return 10;
    }

    public function calculateTotal(): float
    {
        if ($this->final_price) {
            return $this->final_price;
        }

        if ($this->game && $this->game_attribute_value) {
            // Game-based pricing - only pure game time counts
            $gamePrice = $this->calculateGamePrice();
            $seatPrice = $this->calculateSeatPrice();
            return max($gamePrice, $seatPrice);
        }

        // Fallback to seat-based pricing for non-game sessions
        $duration = $this->calculateDuration();
        $hours = $duration / 60;
        return round($hours * $this->hourly_rate, 2);
    }

    public function calculateGamePrice(): float
    {
        if (!$this->game || !$this->game_attribute_value) {
            return 0;
        }

        // Get the base price per match/round/etc from the game
        $basePrice = $this->game->calculatePrice($this->game_attribute_value);

        // Apply seat type multiplier (VIP seats cost more)
        $seatMultiplier = $this->seat->isVip() ? 2.0 : 1.0;

        // Apply player count multiplier
        $playerMultiplier = $this->number_of_players;

        return $basePrice * $seatMultiplier * $playerMultiplier;
    }

    public function calculateSeatPrice(): float
    {
        // For game-based pricing, seat price is based on pure game time only (setup time is free)
        if ($this->game && $this->game_attribute_value) {
            $pureGameTime = $this->calculatePureGameTime();
            $hours = $pureGameTime / 60;
        } else {
            // For non-game sessions, use total duration
            $duration = $this->calculateDuration();
            $hours = $duration / 60;
        }

        return round($hours * $this->hourly_rate, 2);
    }

    public function calculateFinalPrice(): float
    {
        $gamePrice = $this->calculateGamePrice();
        $seatPrice = $this->calculateSeatPrice();

        return max($gamePrice, $seatPrice);
    }

    public function startGame(): void
    {
        if (!$this->game_started_at) {
            $this->game_started_at = now();
            // Auto-calculate and set setup time
            $this->setup_time_minutes = $this->getAutoSetupTime();
            $this->save();
        }
    }

    public function endGame(): void
    {
        if ($this->game_started_at && !$this->game_ended_at) {
            $this->game_ended_at = now();
            // Calculate pure game time (actual game duration)
            $this->pure_game_time_minutes = $this->game_ended_at->diffInMinutes($this->game_started_at);
            $this->save();
        }
    }

    public function endSession(): void
    {
        $this->ended_at = now();
        $this->duration_minutes = $this->calculateDuration();

        // End game if it's still running
        if ($this->game_started_at && !$this->game_ended_at) {
            $this->endGame();
        }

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
