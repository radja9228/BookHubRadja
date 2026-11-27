<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CartItem extends Model
{
    protected $fillable = ['cart_token', 'book_id', 'quantity'];

    protected $casts = ['quantity' => 'integer'];

    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }
}
