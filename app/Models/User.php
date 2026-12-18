<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    // Rols possibles. El "visitant" no té compte: és qui no ha iniciat sessió.
    public const ROLE_CLIENT = 'client';
    public const ROLE_ADMIN = 'admin';

    /**
     * Camps que es poden omplir amb create()/update()/fill().
     * IMPORTANT: "role" hi és perquè el fan servir els seeders, però als
     * controladors MAI fem fill($request->all()): sempre fem servir només
     * les dades validades, que no inclouen el rol.
     */
    protected $fillable = [
        'name',
        'surname',
        'email',
        'phone',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isClient(): bool
    {
        return $this->role === self::ROLE_CLIENT;
    }

    public function fullName(): string
    {
        return trim($this->name.' '.$this->surname);
    }

    /**
     * Reserves fetes per aquest client.
     */
    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }

    /**
     * Scope: User::clients() → només usuaris amb rol client.
     */
    public function scopeClients(Builder $query): Builder
    {
        return $query->where('role', self::ROLE_CLIENT);
    }
}
