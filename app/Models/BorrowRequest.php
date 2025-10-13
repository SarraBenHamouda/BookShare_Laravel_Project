<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class BorrowRequest extends Model
{
    protected $fillable = ['book_id', 'borrower_id', 'status', 'request_date'];
    
    protected $casts = [
        'request_date' => 'date',
    ];

    public function transaction(): HasOne
    {
        return $this->hasOne(Transaction::class);
    }
       public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }
        /**
     * Relationship: A borrow request belongs to a borrower (user)
     */
    public function borrower(): BelongsTo
    {
        return $this->belongsTo(User::class, 'borrower_id');
    }
}