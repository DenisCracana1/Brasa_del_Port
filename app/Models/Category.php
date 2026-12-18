<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'position',
    ];

    /**
     * Una categoria té molts plats (1:N).
     */
    public function dishes(): HasMany
    {
        return $this->hasMany(Dish::class);
    }
}
