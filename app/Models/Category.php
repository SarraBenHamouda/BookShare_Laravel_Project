<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Category extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name', 'slug', 'description', 'group_name', 'image',
        'meta_title', 'meta_description', 'meta_keyword',
        'order', 'status', 'created_by', 'updated_by', 'deleted_by'
    ];

    protected static function booted()
    {
        static::creating(function ($category) {
            if (empty($category->slug)) {
                $category->slug = Str::slug($category->name);
            }
        });
    }

    // One category has many books
    public function books()
    {
        return $this->hasMany(Book::class);
    }
}
