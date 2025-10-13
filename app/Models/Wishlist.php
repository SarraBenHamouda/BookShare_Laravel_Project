<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Wishlist extends Model
{
    use HasFactory;

    // Remove this line or update to 'wishlists' after migration
    // protected $table = 'wishlist'; 

    protected $fillable = [
        'user_id',
        'book_title',
        'author',
    ];

    /**
     * Une wishlist appartient à un utilisateur
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Les échanges où ce livre est proposé
     */
    public function offeredExchanges()
    {
        return $this->hasMany(Exchange::class, 'offer_book_id'); // Capitalized
    }

    /**
     * Les échanges où ce livre est demandé
     */
    public function requestedExchanges()
    {
        return $this->hasMany(Exchange::class, 'request_book_id'); // Capitalized
    }
}
