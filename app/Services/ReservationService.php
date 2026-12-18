<?php

namespace App\Services;

use App\Models\DiningTable;
use App\Models\Reservation;
use App\Models\Shift;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * Tota la lògica de reserves en un sol lloc. La fan servir el formulari web,
 * els seeders i, més endavant, també l'API per a plataformes externes.
 */
class ReservationService
{
    /**
     * El restaurant obre aquest dia? (segons config('restaurant.closed_day'))
     */
    public function isOpenOn(Carbon $date): bool
    {
        return $date->dayOfWeek !== (int) config('restaurant.closed_day');
    }

    /**
     * Busca la taula més adequada per a un grup en un interval:
     *  - habilitada,
     *  - que admeti el grup (capacitat mínima <= comensals <= capacitat màxima),
     *  - sense cap reserva CONFIRMADA que se solapi amb l'interval,
     *  - i, entre les que queden, la de MENOR capacitat màxima.
     *
     * Dos intervals [A_inici, A_final) i [B_inici, B_final) se solapen si
     * A_inici < B_final i B_inici < A_final. Si només es toquen, no se solapen.
     * Com que fem servir dates i hores completes, també funciona amb torns
     * que acaben l'endemà.
     *
     * Retorna la taula o null si no n'hi ha cap de lliure.
     */
    public function findBestTable(Carbon $startsAt, Carbon $endsAt, int $partySize): ?DiningTable
    {
        return DiningTable::query()
            ->where('is_enabled', true)
            ->where('min_capacity', '<=', $partySize)
            ->where('max_capacity', '>=', $partySize)
            ->whereDoesntHave('reservations', function ($query) use ($startsAt, $endsAt) {
                $query->where('status', Reservation::STATUS_CONFIRMED)
                    ->where('starts_at', '<', $endsAt)
                    ->where('ends_at', '>', $startsAt);
            })
            ->orderBy('max_capacity')
            ->orderBy('min_capacity')
            ->orderBy('name')
            ->lockForUpdate()   // dins de la transacció: dues reserves alhora no poden agafar la mateixa taula
            ->first();
    }

    /**
     * Crea una reserva: valida, assigna taula automàticament i genera el localitzador.
     *
     * Rep $data amb: date (Y-m-d), shift_id, party_size i, si no hi ha $user,
     * name, surname, email i phone. Si hi ha $user (client registrat),
     * les dades de contacte surten del seu perfil.
     *
     * Retorna la reserva confirmada. Si no es pot reservar, llança una
     * ValidationException: Laravel torna al formulari amb el missatge d'error.
     */
    public function create(array $data, ?User $user = null, string $source = Reservation::SOURCE_WEB): Reservation
    {
        // 1. El torn ha d'existir i estar habilitat
        $shift = Shift::find($data['shift_id']);
        if (! $shift || ! $shift->is_enabled) {
            $this->fail('shift_id', 'El torn triat no admet reserves.');
        }

        // 2. Dia d'obertura (es mira la data d'INICI del torn)
        $date = Carbon::parse($data['date'])->startOfDay();
        if (! $this->isOpenOn($date)) {
            $this->fail('date', 'Aquest dia el restaurant és tancat. Tria una altra data.');
        }

        // 3. El torn encara no ha començat (es pot reservar fins a l'hora d'inici)
        $startsAt = $shift->startsAtOn($date);
        $endsAt = $startsAt->copy()->addMinutes($shift->duration_minutes);
        if ($startsAt->lessThanOrEqualTo(now())) {
            $this->fail('date', 'Aquest torn ja ha començat o ja ha passat.');
        }

        // 4. Nombre enter de comensals >= 1
        $partySize = (int) $data['party_size'];
        if ($partySize < 1) {
            $this->fail('party_size', 'Hi ha d\'haver almenys 1 comensal.');
        }

        // 5. Dades de contacte: del perfil (client registrat) o del formulari (visitant)
        $contact = $user
            ? ['name' => $user->name, 'surname' => $user->surname, 'email' => $user->email, 'phone' => $user->phone]
            : ['name' => $data['name'], 'surname' => $data['surname'], 'email' => $data['email'], 'phone' => $data['phone']];

        // 6. Assignació de taula i creació, dins d'una transacció
        return DB::transaction(function () use ($shift, $startsAt, $endsAt, $partySize, $contact, $user, $source) {
            $table = $this->findBestTable($startsAt, $endsAt, $partySize);

            if (! $table) {
                $this->fail('party_size', "No queda cap taula lliure per a {$partySize} persones en aquest torn. Prova una altra data o un altre torn.");
            }

            return Reservation::create([
                'locator' => $this->generateLocator(),
                'user_id' => $user?->id,
                'dining_table_id' => $table->id,
                'shift_id' => $shift->id,
                'starts_at' => $startsAt,
                'ends_at' => $endsAt,
                'duration_minutes' => $shift->duration_minutes,
                'party_size' => $partySize,
                'customer_name' => $contact['name'],
                'customer_surname' => $contact['surname'],
                'customer_email' => $contact['email'],
                'customer_phone' => $contact['phone'],
                // còpia per a l'històric
                'table_name' => $table->name,
                'table_min_capacity' => $table->min_capacity,
                'table_max_capacity' => $table->max_capacity,
                'shift_name' => $shift->label(),
                'status' => Reservation::STATUS_CONFIRMED,
                'source' => $source,
            ]);
        });
    }

    /**
     * Localitzador únic de 8 caràcters en majúscules, p. ex. "K7Q2MZ9A".
     */
    public function generateLocator(): string
    {
        do {
            $locator = Str::upper(Str::random(8));
        } while (Reservation::where('locator', $locator)->exists());

        return $locator;
    }

    /**
     * Atura el procés i torna al formulari amb un error al camp indicat.
     */
    private function fail(string $field, string $message): never
    {
        throw ValidationException::withMessages([$field => $message]);
    }
}
