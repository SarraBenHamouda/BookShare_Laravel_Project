<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Book extends Model
{
    use HasFactory;

    // Mass-assignable fields - COMBINED from both versions
    protected $fillable = [
        'title',
        'author',
        'description',
        'cover_image',
        'video_url',
        'pdf_file',
        'moral',
        'available',   // From current (borrowing)
        'quantity',    // From current (borrowing)
        'category_id', // Nouvelle colonne pour la relation
    ];

    protected $casts = [
        'available' => 'boolean', // From current (borrowing)
    ];

    // Add accessors for URL attributes (from incoming)
    protected $appends = ['cover_image_url', 'pdf_file_url'];

    /**
     * Get the URL for the cover image (from incoming)
     */
    public function getCoverImageUrlAttribute()
    {
        if (!$this->cover_image) {
            return null;
        }

        return Storage::disk('public')->exists($this->cover_image)
            ? asset('storage/' . $this->cover_image)
            : null;
    }

    /**
     * Get the URL for the PDF file (from incoming)
     */
    public function getPdfFileUrlAttribute()
    {
        if (!$this->pdf_file) {
            return null;
        }

        return Storage::disk('public')->exists($this->pdf_file)
            ? asset('storage/' . $this->pdf_file)
            : null;
    }

    /**
     * Scope a query to only include available books - From current (borrowing)
     */
    public function scopeAvailable($query)
    {
        return $query->where('available', true)->where('quantity', '>', 0);
    }

    /**
     * Relationship: A book has many borrow requests - From current (borrowing)
     */
    public function borrowRequests(): HasMany
    {
        return $this->hasMany(BorrowRequest::class);
    }

    /**
     * Relationship: A book has many reviews - From current (reviews)
     */
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    /**
     * Borrowing methods - From current (borrowing)
     */
    public function markAsReturned(): void
    {
        $this->increment('quantity');
        if (!$this->available) {
            $this->update(['available' => true]);
        }
    }

    public function markAsBorrowed(): void
    {
        if ($this->quantity > 0) {
            $this->decrement('quantity');
            if ($this->quantity === 0) {
                $this->update(['available' => false]);
            }
        }
    }

    /**
     * Relationship: A book belongs to a category
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
