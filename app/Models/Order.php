<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Order extends Model
{
    use HasFactory;

    /**
     * Attribute yang dapat diisi secara massal.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'order_number',
        'card_id',
        'customer_name',
        'customer_email',
        'customer_phone',
        'shipping_address',
        'quantity',
        'total_price',
        'design_file',
        'status',
    ];

    /**
     * Relasi balik ke model Card (Satu order terikat pada satu varian kartu).
     */
    public function card(): BelongsTo
    {
        return $this->belongsTo(Card::class);
    }
}