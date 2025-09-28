<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $fillable = [
        'name',
        'phone',
        'email',
        'date_of_birth',
        'notes',
        'is_vip',
        'total_spent',
        'total_sessions',
        'last_visit',
    ];

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
            'is_vip' => 'boolean',
            'total_spent' => 'decimal:2',
            'last_visit' => 'datetime',
        ];
    }

    public function sessions(): HasMany
    {
        return $this->hasMany(Session::class);
    }

    public function activeSessions(): HasMany
    {
        return $this->hasMany(Session::class)->where('status', 'active');
    }

    public function updateStats(): void
    {
        $this->total_sessions = $this->sessions()->where('status', 'completed')->count();
        $this->total_spent = $this->sessions()->where('status', 'completed')->sum('total_amount') ?? 0;
        $this->last_visit = $this->sessions()->latest('started_at')->first()?->started_at;
        $this->save();
    }
}
