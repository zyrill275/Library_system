<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BookLoan extends Model
{
    protected $fillable = [
        'book_id',
        'book_title',
        'borrower',
        'due_date',
        'borrowed_at',
        'returned_at',
    ];

    protected $casts = [
        'due_date' => 'date',
        'borrowed_at' => 'datetime',
        'returned_at' => 'datetime',
    ];

    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }
}
