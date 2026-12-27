<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Book extends Model
{
    use HasFactory;          // Laravel wrote this line - keep it

    protected $fillable = ['title', 'author', 'year', 'cover', 'category_id', 'borrower', 'due_date'];

    protected $casts = ['due_date' => 'date'];

    // available, borrowed or overdue
    public function getStatusAttribute(): string
    {
        if (! $this->borrower) {
            return 'available';
        }

        return $this->due_date->lt(today()) ? 'overdue' : 'borrowed';
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function loans(): HasMany
    {
        return $this->hasMany(BookLoan::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(BookReview::class);
    }
}
