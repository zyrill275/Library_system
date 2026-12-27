@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
    @php
        // build the donut chart from the category counts
        $colors = ['#4f46e5', '#ec4899', '#14b8a6', '#f59e0b', '#8b5cf6', '#0ea5e9', '#ef4444'];
        $at = 0;
        $slices = [];
        foreach ($categories as $i => $c) {
            $from = $at;
            $at += $c->books_count / max($total, 1) * 100;
            $slices[] = $colors[$i % 7] . " {$from}% {$at}%";
        }
        $categorized = $categories->sum('books_count');
        $uncategorized = max($total - $categorized, 0);
        $largestCategory = max($categories->max('books_count') ?? 0, $uncategorized, 1);
        $slices[] = "#cbd5e1 {$at}% 100%";
        $mix = 'conic-gradient(' . implode(',', $slices) . ')';
    @endphp

    <header class="head">
        <div>
            <h1>Welcome back, {{ auth()->user()->name }}</h1>
            <p>{{ now()->format('l, F d, Y') }}</p>
        </div>
        <a href="{{ route('books.create') }}" role="button">Add book</a>
    </header>

    <div class="bento">
        @if ($pick)
            <section class="spot">
                <a href="{{ route('books.show', $pick) }}"><x-book-cover :book="$pick" /></a>
                <div>
                    <p>Today’s featured book</p>
                    <h2>{{ $pick->title }}</h2>
                    <p>{{ $pick->author }}{{ $pick->year ? ", $pick->year" : '' }}. {{ $pick->category?->name }}</p>
                    <span class="tag {{ $pick->status }}">{{ $pick->status }}</span>
                    <p><a href="{{ route('books.show', $pick) }}" role="button">Open book</a></p>
                </div>
            </section>
        @endif
        <div class="stats">
            @foreach ([['books', $total, 'Total books', []], ['check', $total - $borrowed, 'Available', ['status' => 'available']], ['out', $borrowed, 'Borrowed', ['status' => 'borrowed']], ['clock', $overdue, 'Overdue', ['status' => 'overdue']]] as [$icon, $count, $label, $query])
                <a href="{{ route('books.index', $query) }}"><i><x-icon :name="$icon" /></i><b>{{ $count }}</b>{{ $label }}</a>
            @endforeach
        </div>

        <section class="panel overdue-notices">
            <div class="panel-heading">
                <h2>Overdue notices</h2>
                <a href="{{ route('books.index', ['status' => 'overdue']) }}">View overdue books</a>
            </div>
            @forelse ($overdueBooks as $book)
                @php($daysLate = (int) $book->due_date->diffInDays(today()))
                <a class="overdue-notice" href="{{ route('books.show', $book) }}">
                    <span class="notice-icon"><x-icon name="clock" /></span>
                    <span class="notice-info">
                        <strong>{{ $book->title }}</strong>
                        <small>{{ $book->borrower }} · Due {{ $book->due_date->format('M d, Y') }}</small>
                    </span>
                    <span class="tag overdue">{{ $daysLate }} {{ \Illuminate\Support\Str::plural('day', $daysLate) }} late</span>
                </a>
            @empty
                <p class="empty-loans">No overdue books. Everything is on schedule.</p>
            @endforelse
        </section>

        <section class="panel narrow">
            <div class="panel-heading">
                <h2>Collection by category</h2>
                <span class="section-count">{{ $categories->count() }} {{ \Illuminate\Support\Str::plural('category', $categories->count()) }}</span>
            </div>
            <div class="chart">
                <div class="donut" style="--mix: {{ $mix }}" role="img" aria-label="Collection of {{ $total }} books by category">
                    <span><b>{{ $total }}</b><small>books total</small></span>
                </div>
                <div class="legend">
                    @foreach ($categories as $i => $category)
                        <a href="{{ route('books.index', ['category' => $category->id]) }}">
                            <i style="background: {{ $colors[$i % 7] }}"></i>
                            <span class="category-name">{{ $category->name }}</span>
                            <b>{{ $category->books_count }}</b>
                            <span class="category-meter" role="meter" aria-label="{{ $category->name }} books"
                                aria-valuemin="0" aria-valuemax="{{ $largestCategory }}" aria-valuenow="{{ $category->books_count }}">
                                <span style="width: {{ $category->books_count / $largestCategory * 100 }}%; background: {{ $colors[$i % 7] }}"></span>
                            </span>
                        </a>
                    @endforeach
                    @if ($uncategorized > 0)
                        <div class="category-entry">
                            <i class="uncategorized-swatch"></i>
                            <span class="category-name">Uncategorized</span>
                            <b>{{ $uncategorized }}</b>
                            <span class="category-meter" role="meter" aria-label="Uncategorized books"
                                aria-valuemin="0" aria-valuemax="{{ $largestCategory }}" aria-valuenow="{{ $uncategorized }}">
                                <span style="width: {{ $uncategorized / $largestCategory * 100 }}%; background: #cbd5e1"></span>
                            </span>
                        </div>
                    @endif
                </div>
            </div>
        </section>
        <section class="panel wide">
            <div class="panel-heading">
                <h2>Borrowed books</h2>
                <span class="section-count">{{ $borrowed }} {{ \Illuminate\Support\Str::plural('book', $borrowed) }} out</span>
            </div>
            @forelse ($loans as $book)
                @php($days = (int) today()->diffInDays($book->due_date, false))
                <div class="loan">
                    <a href="{{ route('books.show', $book) }}"><x-book-cover :book="$book" /></a>
                    <div class="info">
                        <a href="{{ route('books.show', $book) }}">{{ $book->title }}</a>
                        <small>Borrowed by {{ $book->borrower }}</small>
                    </div>
                    <span class="tag {{ $book->status }}">{{ $days < 0 ? abs($days) . ' days late' : ($days === 0 ? 'Due today' : $days . ' days left') }}</span>
                </div>
            @empty
                <p class="empty-loans">No books are currently borrowed. Open any book to lend it.</p>
            @endforelse
        </section>

        <section class="panel">
            <h2>New arrivals</h2>
            <div class="row arrivals">
                @foreach ($recent as $book)
                    <a href="{{ route('books.show', $book) }}"><x-book-cover :book="$book" /></a>
                @endforeach
            </div>
        </section>
    </div>
@endsection
