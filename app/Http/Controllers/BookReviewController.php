<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\BookReview;
use Illuminate\Http\Request;

class BookReviewController extends Controller
{
    public function store(Request $request, Book $book)
    {
        $data = $request->validate([
            'rating' => 'required|integer|between:1,5',
            'review' => 'nullable|string|max:2000',
        ]);

        BookReview::updateOrCreate(
            ['book_id' => $book->id, 'user_id' => $request->user()->id],
            $data
        );

        return redirect()->route('books.show', $book)
            ->with('success', 'Your rating and review have been saved.');
    }
}
