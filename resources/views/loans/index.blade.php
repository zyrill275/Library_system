@extends('layouts.app')
@section('title', 'Borrowing history')
@section('content')
    <header class="history-header">
        <div class="history-title">
            <span class="history-eyebrow">Library circulation</span>
            <h1>Borrowing history</h1>
            <p>Track checkouts, due dates, and returned books.</p>
        </div>
        <a href="{{ route('books.index') }}" role="button" class="secondary">
            <x-icon name="books" /> Browse books
        </a>
    </header>

    <div class="history-stats">
        <article class="history-stat">
            <span class="history-stat-icon active"><x-icon name="books" /></span>
            <span class="history-stat-copy"><strong>{{ $activeLoans }}</strong><small>Currently on loan</small></span>
        </article>
        <article class="history-stat">
            <span class="history-stat-icon late"><x-icon name="clock" /></span>
            <span class="history-stat-copy"><strong>{{ $overdueLoans }}</strong><small>Overdue loans</small></span>
        </article>
        <article class="history-stat">
            <span class="history-stat-icon returned"><x-icon name="check" /></span>
            <span class="history-stat-copy"><strong>{{ $returnedLoans }}</strong><small>Books returned</small></span>
        </article>
    </div>

    <section class="panel history-panel">
        <div class="history-panel-heading">
            <div>
                <h2>Loan activity</h2>
                <p>Current and previous checkouts</p>
            </div>
            <span>{{ $loans->total() }} {{ \Illuminate\Support\Str::plural('record', $loans->total()) }}</span>
        </div>
        @forelse ($loans as $loan)
            @php($isOverdue = ! $loan->returned_at && $loan->due_date && $loan->due_date->lt(today()))
            <article class="history-entry">
                <div class="history-book-wrap">
                    @if ($loan->book)
                        <a class="history-cover-link" href="{{ route('books.show', $loan->book) }}" aria-label="View {{ $loan->book_title }}">
                            <x-book-cover :book="$loan->book" class="history-cover" />
                        </a>
                    @else
                        <span class="history-cover history-cover-missing"><x-icon name="books" /></span>
                    @endif
                    <span class="history-book">
                        @if ($loan->book)
                            <a href="{{ route('books.show', $loan->book) }}">{{ $loan->book_title }}</a>
                        @else
                            <strong>{{ $loan->book_title }}</strong>
                        @endif
                        <small>Borrowed by {{ $loan->borrower }}</small>
                    </span>
                </div>
                <div class="history-date">
                    <small>Checked out</small>
                    <strong>{{ $loan->borrowed_at?->format('M d, Y') ?? 'Date unavailable' }}</strong>
                </div>
                <div class="history-date">
                    <small>Due date</small>
                    <strong>{{ $loan->due_date?->format('M d, Y') ?? 'Not recorded' }}</strong>
                </div>
                <div class="history-date">
                    <small>Returned</small>
                    <strong>{{ $loan->returned_at?->format('M d, Y') ?? '—' }}</strong>
                </div>
                <span class="tag {{ $loan->returned_at ? 'available' : ($isOverdue ? 'overdue' : 'borrowed') }}">
                    {{ $loan->returned_at ? 'Returned' : ($isOverdue ? 'Overdue' : 'On loan') }}
                </span>
            </article>
        @empty
            <p class="empty-loans">No borrowing records yet. Loan history will appear here when a book is checked out.</p>
        @endforelse
    </section>

    {{ $loans->links('pagination::bootstrap-4') }}
@endsection
