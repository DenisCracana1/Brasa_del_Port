<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Una taula del restaurant (moble), p. ex. T01 per a 1–2 persones.
 */
class DiningTable extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'location',
        'min_capacity',
        'max_capacity',
        'is_enabled',
    ];

    protected $casts = [
        'is_enabled' => 'boolean',
        'min_capacity' => 'integer',
        'max_capacity' => 'integer',
    ];

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }

    /**
     * Reserves confirmades que encara no han acabat (futures o en curs).
     */
    public function activeReservations(): HasMany
    {
        return $this->reservations()
            ->where('status', Reservation::STATUS_CONFIRMED)
            ->where('ends_at', '>', now());
    }

    public function scopeEnabled(Builder $query): Builder
    {
        return $query->where('is_enabled', true);
    }

    public function capacityLabel(): string
    {
        return $this->min_capacity.'–'.$this->max_capacity;
    }
}
