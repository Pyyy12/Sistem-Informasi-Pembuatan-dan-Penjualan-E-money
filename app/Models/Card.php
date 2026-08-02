<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Card extends Model
{
    use HasFactory;

    /**
     * Attribute yang dapat diisi secara massal.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'provider',
        'price',
        'initial_balance',
        'stock',
        'description',
        'image',
    ];

    /**
     * Relasi ke model Order (Satu kartu memiliki banyak order).
     */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
}