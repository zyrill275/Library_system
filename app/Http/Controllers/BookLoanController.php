<?php

namespace App\Http\Controllers;

use App\Models\BookLoan;

class BookLoanController extends Controller
{
    public function index()
    {
        $loans = BookLoan::with('book')->orderByDesc('borrowed_at')->paginate(20);
        $activeLoans = BookLoan::whereNull('returned_at')->count();
        $overdueLoans = BookLoan::whereNull('returned_at')
            ->whereDate('due_date', '<', today())
            ->count();
        $returnedLoans = BookLoan::whereNotNull('returned_at')->count();

        return view('loans.index', compact('loans', 'activeLoans', 'overdueLoans', 'returnedLoans'));
    }
}
