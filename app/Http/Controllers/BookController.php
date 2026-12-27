<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookRequest;
use App\Models\Book;
use App\Models\BookLoan;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $books = Book::with('category')
            // grouped so the search does not override the other filters
            ->when($request->search, fn ($q, $search) => $q->where(fn ($w) => $w
                ->where('title', 'like', "%{$search}%")
                ->orWhere('author', 'like', "%{$search}%")))
            ->when($request->category, fn ($q, $id) => $q->where('category_id', $id))
            // keep books that have no category when hiding one
            ->when($request->exclude, fn ($q, $id) => $q->where(fn ($w) => $w
                ->whereNull('category_id')
                ->orWhere('category_id', '!=', $id)))
            ->when($request->status === 'available', fn ($q) => $q->whereNull('borrower'))
            ->when($request->status === 'borrowed', fn ($q) => $q->whereNotNull('borrower'))
            ->when($request->status === 'overdue', fn ($q) => $q->whereDate('due_date', '<', today()));

        match ($request->sort) {
            'author' => $books->orderBy('author'),
            'newest' => $books->orderByDesc('year'),
            'oldest' => $books->orderBy('year'),
            default => $books->orderBy('title'),
        };

        $books = $books->paginate(12)->withQueryString();
        $categories = Category::orderBy('name')->get();

        return view('books.index', compact('books', 'categories'));
    }

    public function borrow(Request $request, Book $book)
    {
        $data = $request->validate([
            'borrower' => 'required|string|max:255',
            'due_date' => 'required|date|after_or_equal:today',
        ]);

        DB::transaction(function () use ($book, $data) {
            $book = Book::query()->lockForUpdate()->findOrFail($book->id);

            if ($book->borrower) {
                throw ValidationException::withMessages([
                    'borrower' => 'This book is already borrowed.',
                ]);
            }

            $book->update($data);
            BookLoan::create([
                'book_id' => $book->id,
                'book_title' => $book->title,
                'borrower' => $data['borrower'],
                'due_date' => $data['due_date'],
                'borrowed_at' => now(),
            ]);
        });

        return back()->with('success', 'Book lent out.');
    }

    public function giveBack(Book $book)
    {
        DB::transaction(function () use ($book) {
            $book = Book::query()->lockForUpdate()->findOrFail($book->id);

            if (! $book->borrower) {
                throw ValidationException::withMessages([
                    'borrower' => 'This book is not currently borrowed.',
                ]);
            }

            $loan = BookLoan::query()
                ->where('book_id', $book->id)
                ->whereNull('returned_at')
                ->latest('borrowed_at')
                ->lockForUpdate()
                ->first();

            if (! $loan) {
                throw ValidationException::withMessages([
                    'borrower' => 'The active borrowing record could not be found.',
                ]);
            }

            $loan->update(['returned_at' => now()]);
            $book->update(['borrower' => null, 'due_date' => null]);
        });

        return back()->with('success', 'Book returned.');
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('books.create', compact('categories'));
    }

    public function store(StoreBookRequest $request)
    {
        $data = $request->validated();
        if ($request->hasFile('cover')) {
            $data['cover'] = $request->file('cover')->store('covers', 'public');
        }
        Book::create($data);

        // Book::create($request->validated());
        return redirect()->route('books.index')
            ->with('success', 'Book added.');
    }

    public function show(Book $book)
    {
        $book->load('reviews.user');

        return view('books.show', compact('book'));
    }

    public function edit(Book $book)
    {
        $categories = Category::orderBy('name')->get();

        return view('books.edit', compact('book', 'categories'));
    }

    public function update(StoreBookRequest $request, Book $book)
    {
        $data = $request->validated();
        if ($request->hasFile('cover')) {
            $data['cover'] = $request->file('cover')->store('covers', 'public');
        } else {
            unset($data['cover']);    // no new photo: keep the old one
        }
        $book->update($data);

        return redirect()->route('books.index')
            ->with('success', 'Book updated.');
    }

    public function destroy(Book $book)
    {
        $book->delete();

        return redirect()->route('books.index')
            ->with('success', 'Book deleted.');
    }
}
