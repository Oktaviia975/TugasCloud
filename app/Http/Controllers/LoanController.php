<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\Book;
use Illuminate\Http\Request;

class LoanController extends Controller
{
    public function index(Request $request)
    {
        $query = Loan::with('book');

        // Cek apakah ada input pencarian nama peminjam
        if ($request->has('search') && $request->search != '') {
            $query->where('borrower_name', 'like', '%' . $request->search . '%');
        }

        $loans = $query->get();

        return view('loans.index', compact('loans'));
    }

    public function create()
    {
        $books = Book::all();
        return view('loans.create', compact('books'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'book_id' => 'required|exists:books,id',
            'borrower_name' => 'required|string|max:255',
            'borrowed_at' => 'required|date',
            'returned_at' => 'required|date',
        ]);

        Loan::create([
            'book_id' => $request->book_id,
            'borrower_name' => $request->borrower_name,
            'borrowed_at' => $request->borrowed_at,
            'returned_at' => $request->returned_at,
        ]);

        return redirect()->route('loans.index')->with('success', 'Peminjaman berhasil dicatat');
    }

    public function show(Loan $loan)
    {
        return view('loans.show', compact('loan'));
    }

    public function edit(Loan $loan)
    {
        $books = Book::all();
        return view('loans.edit', compact('loan', 'books'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'book_id' => 'required|exists:books,id',
            'borrower_name' => 'required|string|max:255',
            'borrowed_at' => 'required|date',
            'returned_at' => 'required|date',
        ]);

        $loan = Loan::findOrFail($id);

        $loan->update([
            'book_id' => $request->book_id,
            'borrower_name' => $request->borrower_name,
            'borrowed_at' => $request->borrowed_at,
            'returned_at' => $request->returned_at,
        ]);

        return redirect()->route('loans.index')->with('success', 'Peminjaman berhasil diperbarui');
    }

    public function destroy(Loan $loan)
    {
        $loan->delete();
        return redirect()->route('loans.index')->with('success', 'Data peminjaman dihapus');
    }
}
