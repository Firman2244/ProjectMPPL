<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MenuItem extends Model
{
    protected $fillable = [
        'name', 'category', 'price', 'short_desc',
        'long_desc', 'image', 'ingredients', 'calories', 'rating'
    ];

    protected $casts = [
        'ingredients' => 'array',
        'price' => 'decimal:2',
    ];

    public function reservationItems(): HasMany
    {
        return $this->hasMany(ReservationItem::class);
    }
}
