@extends('layouts.app')
@section('title', $book->title)
@section('content')
    <div class="detail">
    <x-book-cover :book="$book" />
    <div>
    <h1>{{ $book->title }}</h1>
    <p>By {{ $book->author }}{{ $book->year ? ", $book->year" : '' }}<br>{{ $book->category?->name ?? 'No category' }}</p>
    <p><span class="tag {{ $book->status }}">{{ $book->status }}</span></p>

    @if ($book->borrower)
        <p>Borrowed by <strong>{{ $book->borrower }}</strong>, due {{ $book->due_date->format('F d, Y') }}.</p>
        <form method="POST" action="{{ route('books.return', $book) }}">
            @csrf
            <button type="submit">Mark as returned</button>
        </form>
    @else
        <h2>Lend this book</h2>
        <form method="POST" action="{{ route('books.borrow', $book) }}">
            @csrf
            <label>Borrower name <input type="text" name="borrower" value="{{ old('borrower') }}" required></label>
            @error('borrower') <small>{{ $message }}</small> @enderror
            <label>Due date <input type="date" name="due_date" value="{{ old('due_date', today()->addWeek()->toDateString()) }}" required></label>
            @error('due_date') <small>{{ $message }}</small> @enderror
            <button type="submit">Lend book</button>
        </form>
    @endif
    <p><a href="{{ route('books.edit', $book) }}">Edit this book</a></p>
    <small>Added {{ $book->created_at?->format('F d, Y') }}</small>
    </div>
    </div>

    <section class="panel reviews" id="reviews">
        <div class="panel-heading">
            <h2>Reader ratings &amp; reviews</h2>
            @if ($book->reviews->isNotEmpty())
                <span class="rating-summary"><strong>{{ number_format((float) $book->reviews->avg('rating'), 1) }}</strong> / 5 · {{ $book->reviews->count() }} {{ \Illuminate\Support\Str::plural('rating', $book->reviews->count()) }}</span>
            @else
                <span class="section-count">Be the first to rate this book</span>
            @endif
        </div>

        @php($myReview = $book->reviews->firstWhere('user_id', auth()->id()))
        <form method="POST" action="{{ route('books.reviews.store', $book) }}" class="review-form">
            @csrf
            <label>
                Your rating
                <select name="rating" required>
                    @foreach ([5 => '5 — Excellent', 4 => '4 — Very good', 3 => '3 — Good', 2 => '2 — Fair', 1 => '1 — Poor'] as $value => $label)
                        <option value="{{ $value }}" @selected(old('rating', $myReview?->rating ?? 5) == $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </label>
            @error('rating') <small>{{ $message }}</small> @enderror
            <label>
                Review (optional)
                <textarea name="review" rows="3" maxlength="2000" placeholder="What did you think of this book?">{{ old('review', $myReview?->review) }}</textarea>
            </label>
            @error('review') <small>{{ $message }}</small> @enderror
            <button type="submit">{{ $myReview ? 'Update your review' : 'Submit rating' }}</button>
        </form>

        <div class="review-list">
            @forelse ($book->reviews->sortByDesc('created_at') as $review)
                <article class="review-entry">
                    <div class="review-byline">
                        <strong>{{ $review->user->name }}</strong>
                        <span class="review-stars" aria-label="{{ $review->rating }} out of 5 stars">{{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }}</span>
                        <small>{{ $review->created_at->format('M d, Y') }}</small>
                    </div>
                    @if ($review->review)
                        <p>{{ $review->review }}</p>
                    @endif
                </article>
            @empty
                <p class="empty-loans">No reviews yet.</p>
            @endforelse
        </div>
    </section>

    @php($related = $book->category_id ? \App\Models\Book::where('category_id', $book->category_id)->whereKeyNot($book->id)->inRandomOrder()->take(6)->get() : collect())
    @if ($related->isNotEmpty())
        <h2>More in {{ $book->category->name }}</h2>
        <div class="row">
            @foreach ($related as $item)
                <a href="{{ route('books.show', $item) }}"><x-book-cover :book="$item" /></a>
            @endforeach
        </div>
    @endif
@endsection
