<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;

class Game extends Model
{
    protected $fillable = [
        'name',
        'category',
        'pricing_type',
        'supports_multiplayer',
        'pricing_tiers',
        'description',
        'image',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'pricing_tiers' => 'array',
            'supports_multiplayer' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function sessions(): HasMany
    {
        return $this->hasMany(Session::class);
    }

    public function seats(): BelongsToMany
    {
        return $this
            ->belongsToMany(Seat::class, 'game_seat')
            ->withPivot('is_available')
            ->withTimestamps();
    }

    public function availableSeats(): BelongsToMany
    {
        return $this
            ->belongsToMany(Seat::class, 'game_seat')
            ->wherePivot('is_available', true)
            ->withPivot('is_available')
            ->withTimestamps();
    }

    public function calculatePrice(int $attributeValue): float
    {
        $tiers = $this->pricing_tiers;

        if (!$tiers || !is_array($tiers)) {
            return 0;
        }

        // Sort tiers by attribute value (ascending)
        usort($tiers, function ($a, $b) {
            return $a['attribute_value'] <=> $b['attribute_value'];
        });

        // Find the appropriate tier
        $selectedTier = null;
        foreach ($tiers as $tier) {
            if ($attributeValue >= $tier['attribute_value']) {
                $selectedTier = $tier;
            } else {
                break;
            }
        }

        return $selectedTier ? $selectedTier['price'] : 0;
    }

    public function getPricingTypeLabel(): string
    {
        return match ($this->pricing_type) {
            'halftime' => 'Half Time (minutes)',
            'gametime' => 'Game Time (minutes)',
            'rounds' => 'Rounds',
            'matches' => 'Matches',
            'default' => 'Time (minutes)',
            default => ucfirst($this->pricing_type),
        };
    }

    public function getAttributeUnit(): string
    {
        return match ($this->pricing_type) {
            'halftime' => 'minutes',
            'gametime' => 'minutes',
            'rounds' => 'rounds',
            'matches' => 'matches',
            'default' => 'minutes',
            default => 'units',
        };
    }
}
