<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $total = Book::count();

        return view('dashboard', [
            'total' => $total,
            'borrowed' => Book::whereNotNull('borrower')->count(),
            'overdue' => Book::whereDate('due_date', '<', today())->count(),
            'overdueBooks' => Book::whereNotNull('borrower')
                ->whereNotNull('due_date')
                ->whereDate('due_date', '<', today())
                ->orderBy('due_date')
                ->take(5)
                ->get(),
            'categories' => Category::withCount('books')->orderByDesc('books_count')->get(),
            'loans' => Book::whereNotNull('borrower')->orderBy('due_date')->take(5)->get(),
            'recent' => Book::latest()->latest('id')->take(6)->get(),
            // one pick that changes daily
            'pick' => $total ? Book::with('category')->orderBy('id')->skip(today()->dayOfYear % $total)->first() : null,
        ]);
    }
}
