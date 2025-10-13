<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Exchange extends Model  // Capitalized class name
{
    use HasFactory;

    protected $fillable = [
        'offer_book_id',
        'request_book_id',
        'proposed_by_user_id',
        'status',
    ];

    /**
     * Livre offert dans l'échange
     */
    public function offeredBook()
    {
        return $this->belongsTo(Wishlist::class, 'offer_book_id');
    }

    /**
     * Livre demandé dans l'échange
     */
    public function requestedBook()
    {
        return $this->belongsTo(Wishlist::class, 'request_book_id');
    }

    /**
     * Utilisateur qui a proposé l'échange
     */
    public function proposer()
    {
        return $this->belongsTo(User::class, 'proposed_by_user_id');
    }
}
