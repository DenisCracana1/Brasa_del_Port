<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Torn de reserva: hora d'inici + durada. Es repeteix cada dia d'obertura.
 * start_time es guarda com a text "HH:MM:SS" (columna TIME).
 */
class Shift extends Model
{
    use HasFactory;

    public const MINUTES_PER_DAY = 1440;

    protected $fillable = [
        'name',
        'start_time',
        'duration_minutes',
        'is_enabled',
    ];

    protected $casts = [
        'is_enabled' => 'boolean',
        'duration_minutes' => 'integer',
    ];

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }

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

    /**
     * Minuts des de mitjanit de l'hora d'inici. "20:30:00" → 1230
     */
    public function startMinutes(): int
    {
        return self::timeToMinutes($this->start_time);
    }

    public static function timeToMinutes(string $time): int
    {
        [$hours, $minutes] = explode(':', $time);

        return (int) $hours * 60 + (int) $minutes;
    }

    /**
     * Data i hora completes d'inici d'aquest torn en una data concreta.
     */
    public function startsAtOn(Carbon $date): Carbon
    {
        return $date->copy()->setTimeFromTimeString($this->start_time);
    }

    /**
     * Comprova si dos torns se solapen.
     *
     * Els torns es repeteixen cada dia, així que un torn de 22:00 a 00:30 també
     * pot xocar amb un torn de 00:00 del dia següent. Per això comparem el torn B
     * el mateix dia, el dia anterior (-1440 min) i el dia següent (+1440 min).
     * Si dos torns només es toquen (un acaba quan l'altre comença), són compatibles.
     *
     * Rep: inici i durada (en minuts) de cada torn. Retorna: true si se solapen.
     */
    public static function overlaps(int $startA, int $durationA, int $startB, int $durationB): bool
    {
        $endA = $startA + $durationA;

        foreach ([-self::MINUTES_PER_DAY, 0, self::MINUTES_PER_DAY] as $offset) {
            $startB2 = $startB + $offset;
            $endB2 = $startB2 + $durationB;

            if ($startA < $endB2 && $startB2 < $endA) {
                return true;
            }
        }

        return false;
    }

    /**
     * Primer torn HABILITAT que se solapa amb l'interval donat (o null si cap).
     * $ignoreId: per no comparar un torn amb ell mateix en editar-lo.
     */
    public static function firstConflict(int $startMinutes, int $durationMinutes, ?int $ignoreId = null): ?self
    {
        return static::enabled()
            ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
            ->get()
            ->first(fn (Shift $other) => static::overlaps(
                $startMinutes, $durationMinutes, $other->startMinutes(), $other->duration_minutes
            ));
    }

    public function startLabel(): string
    {
        return substr($this->start_time, 0, 5);
    }

    /**
     * Hora final. Si passa de mitjanit hi afegeix "(+1)": 22:00 + 150 min → "00:30 (+1)"
     */
    public function endLabel(): string
    {
        $end = $this->startMinutes() + $this->duration_minutes;
        $label = sprintf('%02d:%02d', intdiv($end % self::MINUTES_PER_DAY, 60), $end % 60);

        return $end >= self::MINUTES_PER_DAY ? $label.' (+1)' : $label;
    }

    /**
     * "Sopar 1 · 20:30–22:00"
     */
    public function label(): string
    {
        $hours = $this->startLabel().'–'.$this->endLabel();

        return $this->name ? $this->name.' · '.$hours : $hours;
    }
}
