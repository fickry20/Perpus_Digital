<?php

namespace App\Http\Controllers;

use App\Models\Borrowing;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class BorrowingController extends Controller
{
    /**
     * Display a listing of the borrowings.
     */
    public function index(Request $request)
    {
        $query = Borrowing::with(['book', 'member']);
        
        // Filter by role
        if (Auth::user()->role === 'member') {
            $query->where('member_id', Auth::id());
        }
        
        // Filter by status if provided
        if ($request->filled('status') && in_array($request->status, ['borrowed', 'returned'])) {
            $query->where('status', $request->status);
        }
        
        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('book', function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('author', 'like', "%{$search}%")
                  ->orWhere('isbn', 'like', "%{$search}%");
            });
            
            // If admin, also search by member name
            if (Auth::user()->role === 'admin') {
                $query->orWhereHas('member', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            }
        }
        
        // Order by most recent borrowings first
        $query->orderBy('borrow_date', 'desc');
        
        // Paginate results
        $borrowings = $query->paginate(10);
        
        return view('borrowings.index', compact('borrowings'));
    }

    /**
     * Show the form for borrowing a book.
     */
    public function create(Book $book)
    {
        if ($book->quantity_available <= 0) {
            return redirect()->route('books.index')->with('error', 'Buku ini sedang tidak tersedia untuk dipinjam.');
        }

        return view('borrowings.create', compact('book'));
    }

    /**
     * Store a newly created borrowing in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'book_id' => 'required|exists:books,id',
        ]);

        $book = Book::findOrFail($validated['book_id']);

        if ($book->quantity_available < 1) {
            return redirect()->back()->with('error', 'Stok buku habis.');
        }

        DB::beginTransaction();

        try {
            Borrowing::create([
                'book_id' => $book->id,
                'member_id' => Auth::id(),
                'borrow_date' => Carbon::now(),
                'due_date' => Carbon::now()->addDays(7),
                'status' => 'borrowed',
            ]);

            $book->update([
                'quantity_available' => $book->quantity_available - 1
            ]);

            DB::commit();

            return redirect()->route('borrowings.index')->with('success', 'Buku berhasil dipinjam.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Terjadi kesalahan saat memproses peminjaman.');
        }
    }

    /**
     * Show the form for editing the specified borrowing.
     */
    public function edit(Borrowing $borrowing)
    {
        return view('borrowings.edit', compact('borrowing'));
    }

    /**
     * Update the specified borrowing in storage.
     */
    public function update(Request $request, Borrowing $borrowing)
    {
        $validated = $request->validate([
            'due_date' => 'nullable|date',
            'notes' => 'nullable|string|max:500',
        ]);
        
        $borrowing->update($validated);
        
        return redirect()->route('borrowings.index')
            ->with('success', 'Data peminjaman berhasil diperbarui.');
    }

    /**
     * Return the borrowed book.
     */
    public function returnBook(Borrowing $borrowing)
    {
        if ($borrowing->status !== 'borrowed') {
            return redirect()->route('borrowings.index')
                ->with('error', 'Buku ini sudah dikembalikan sebelumnya.');
        }
        
        if (Auth::user()->role !== 'admin' && $borrowing->member_id !== Auth::id()) {
            return redirect()->route('borrowings.index')
                ->with('error', 'Anda tidak memiliki hak akses untuk mengembalikan peminjaman ini.');
        }
        
        $borrowing->update([
            'status' => 'returned',
            'return_date' => Carbon::now(),
        ]);
        
        $book = Book::find($borrowing->book_id);
        if ($book) {
            $book->update([
                'quantity_available' => $book->quantity_available + 1
            ]);
        }
        
        return redirect()->route('borrowings.index')
            ->with('success', 'Buku berhasil dikembalikan.');
    }

    /**
     * Display the borrowing history of the authenticated member.
     */
    public function history(Request $request)
    {
        $query = Borrowing::with('book')
            ->where('member_id', Auth::id());

        if ($request->filled('status') && in_array($request->status, ['borrowed', 'returned'])) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('book', function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('author', 'like', "%{$search}%")
                  ->orWhere('isbn', 'like', "%{$search}%");
            });
        }

        $query->orderBy('borrow_date', 'desc');

        $borrowings = $query->paginate(10);

        return view('borrowings.history', compact('borrowings'));
    }
}
