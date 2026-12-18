<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Dish extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'description',
        'price',
        'allergens',
        'photo',
    ];

    protected $casts = [
        'price' => 'decimal:2',
    ];

    /**
     * Un plat pertany a una categoria.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * URL pública de la foto (o null si no en té).
     * Funciona gràcies a "php artisan storage:link".
     */
    public function photoUrl(): ?string
    {
        return $this->photo ? asset('storage/'.$this->photo) : null;
    }

    /**
     * Preu amb format europeu: 12,50 €
     */
    public function formattedPrice(): string
    {
        return number_format((float) $this->price, 2, ',', '.').' €';
    }
}
