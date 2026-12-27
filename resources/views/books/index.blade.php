@extends('layouts.app')
@section('title', 'Books')
@section('content')
    <header class="head">
        <h1>Books</h1>
        <a href="{{ route('books.create') }}" role="button">Add book</a>
    </header>

    <form method="GET" action="{{ route('books.index') }}" class="filters">
        <input type="search" name="search" value="{{ request('search') }}" placeholder="Search title or author" aria-label="Search">
        <select name="category" aria-label="Show category">
            <option value="">All categories</option>
            @foreach ($categories as $c)
                <option value="{{ $c->id }}" @selected(request('category') == $c->id)>Only {{ $c->name }}</option>
            @endforeach
        </select>
        <select name="exclude" aria-label="Hide category">
            <option value="">Hide nothing</option>
            @foreach ($categories as $c)
                <option value="{{ $c->id }}" @selected(request('exclude') == $c->id)>Hide {{ $c->name }}</option>
            @endforeach
        </select>
        <select name="status" aria-label="Availability">
            <option value="">Any availability</option>
            @foreach (['available', 'borrowed', 'overdue'] as $s)
                <option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst($s) }}</option>
            @endforeach
        </select>
        <select name="sort" aria-label="Sort by">
            @foreach (['title' => 'Title A to Z', 'author' => 'Author A to Z', 'newest' => 'Newest year', 'oldest' => 'Oldest year'] as $key => $label)
                <option value="{{ $key }}" @selected(request('sort') === $key)>{{ $label }}</option>
            @endforeach
        </select>
        <button type="submit">Apply</button>
        <a href="{{ route('books.index') }}">Clear</a>
    </form>

    <p>{{ $books->total() }} books found</p>

    <div class="shelf">
        @forelse ($books as $book)
            <article class="book">
                <a href="{{ route('books.show', $book) }}"><x-book-cover :book="$book" /></a>
                <a href="{{ route('books.show', $book) }}"><strong>{{ $book->title }}</strong></a>
                <small>{{ $book->author }} {{ $book->year ? "($book->year)" : '' }}</small>
                <small>{{ $book->category?->name ?? 'No category' }}</small>
                <span class="tag {{ $book->status }}">{{ $book->status }}</span>
                <div class="actions">
                    <a href="{{ route('books.edit', $book) }}">Edit</a>
                    @if (auth()->user()->isAdmin())
                        <form method="POST" action="{{ route('books.destroy', $book) }}" onsubmit="return confirm('Delete this book?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="link">Delete</button>
                        </form>
                    @endif
                </div>
            </article>
        @empty
            <p>No books match. Clear the filters or add a book.</p>
        @endforelse
    </div>
    {{ $books->links('pagination::bootstrap-4') }}
@endsection
