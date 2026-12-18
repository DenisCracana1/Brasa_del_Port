<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reservation extends Model
{
    use HasFactory;

    public const STATUS_CONFIRMED = 'confirmed';
    public const STATUS_CANCELLED = 'cancelled';
    public const STATUS_NO_SHOW = 'no_show';

    public const SOURCE_WEB = 'web';
    public const SOURCE_PLATFORM = 'platform';

    protected $fillable = [
        'locator',
        'user_id',
        'dining_table_id',
        'shift_id',
        'starts_at',
        'ends_at',
        'duration_minutes',
        'party_size',
        'customer_name',
        'customer_surname',
        'customer_email',
        'customer_phone',
        'table_name',
        'table_min_capacity',
        'table_max_capacity',
        'shift_name',
        'status',
        'source',
    ];

    protected $casts = [
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'party_size' => 'integer',
        'duration_minutes' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function diningTable(): BelongsTo
    {
        return $this->belongsTo(DiningTable::class);
    }

    public function shift(): BelongsTo
    {
        return $this->belongsTo(Shift::class);
    }

    public function customerFullName(): string
    {
        return trim($this->customer_name.' '.$this->customer_surname);
    }

    /**
     * Fa servir la còpia guardada a la reserva: funciona encara que la taula s'hagi esborrat.
     */
    public function tableLabel(): string
    {
        if (! $this->table_name) {
            return 'Sense taula';
        }

        return $this->table_name.' · '.$this->table_min_capacity.'–'.$this->table_max_capacity.' pers.';
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            self::STATUS_CONFIRMED => 'Confirmada',
            self::STATUS_CANCELLED => 'Cancel·lada',
            self::STATUS_NO_SHOW => 'No presentat',
            default => $this->status,
        };
    }
}
