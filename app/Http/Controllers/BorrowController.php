<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Member;
use App\Models\BorrowRecord;
use Illuminate\Http\Request;
use Carbon\Carbon;

class BorrowController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $borrows = BorrowRecord::with(['book', 'member'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        return view('borrows.index', compact('borrows'));
    }

    public function create()
    {
        // Check authorization
        if (auth()->user()->role !== 'librarian' && auth()->user()->role !== 'admin') {
            return redirect()->route('borrows.index')
                ->with('error', 'Only librarians can create borrow records.');
        }
        
        $books = Book::where('status', 'AVAILABLE')->get();
        $members = Member::where('status', 'ACTIVE')->get();
        
        return view('borrows.create', compact('books', 'members'));
    }

    public function store(Request $request)
    {
        // Check authorization
        if (auth()->user()->role !== 'librarian' && auth()->user()->role !== 'admin') {
            return redirect()->route('borrows.index')
                ->with('error', 'Unauthorized action.');
        }
        
        $validated = $request->validate([
            'book_id' => 'required|exists:books,id',
            'member_id' => 'required|exists:members,id',
            'due_date' => 'required|date|after:today',
        ]);

        // Check book availability
        $book = Book::find($validated['book_id']);
        if ($book->status !== 'AVAILABLE') {
            return back()->with('error', 'Book is not available for borrowing.');
        }

        // Check member eligibility
        $member = Member::find($validated['member_id']);
        if ($member->status !== 'ACTIVE') {
            return back()->with('error', 'Member is not active.');
        }
        
        if ($member->current_borrowed >= $member->books_allowed) {
            return back()->with('error', 'Member has reached borrowing limit.');
        }

        // Create borrow record
        $borrowRecord = BorrowRecord::create([
            'book_id' => $validated['book_id'],
            'member_id' => $validated['member_id'],
            'borrow_date' => Carbon::now(),
            'due_date' => $validated['due_date'],
            'transaction_type' => 'BORROW',
            'is_returned' => false,
            'fine_amount' => 0,
            'fine_paid' => true,
        ]);

        // Update book status
        $book->update(['status' => 'BORROWED']);

        // Update member's borrowed count
        $member->increment('current_borrowed');

        return redirect()->route('borrows.index')
            ->with('success', 'Book borrowed successfully. Due date: ' . $validated['due_date']);
    }

    public function show($id)
    {
    // Get the borrow record with book and member data
    $borrow = \App\Models\BorrowRecord::with(['book', 'member'])->find($id);
    
    if (!$borrow) {
        return redirect()->route('borrows.index')
            ->with('error', 'Borrow record not found.');
    }
    
    return view('borrows.show', compact('borrow'));
    }

    public function returnBook($id)
    {
        // Check authorization
        if (auth()->user()->role !== 'librarian' && auth()->user()->role !== 'admin') {
            return redirect()->route('borrows.index')
                ->with('error', 'Only librarians can process returns.');
        }
        
        $borrow = BorrowRecord::findOrFail($id);
        
        if ($borrow->is_returned) {
            return redirect()->route('borrows.index')
                ->with('error', 'Book already returned.');
        }

        // Calculate fine if overdue
        $fineAmount = 0;
        if (Carbon::now()->greaterThan($borrow->due_date)) {
            $daysOverdue = Carbon::now()->diffInDays($borrow->due_date);
            $fineAmount = $daysOverdue * 10; // 10 per day fine
        }

        // Update borrow record
        $borrow->update([
            'is_returned' => true,
            'return_date' => Carbon::now(),
            'fine_amount' => $fineAmount,
            'fine_paid' => $fineAmount == 0,
        ]);

        // Update book status
        $borrow->book->update(['status' => 'AVAILABLE']);

        // Update member's borrowed count
        $borrow->member->decrement('current_borrowed');

        $message = 'Book returned successfully.';
        if ($fineAmount > 0) {
            $message .= ' Fine applied: $' . $fineAmount;
        }

        return redirect()->route('borrows.index')
            ->with('success', $message);
    }

    public function destroy(BorrowRecord $borrow)
    {
        // Check authorization
        if (auth()->user()->role !== 'librarian' && auth()->user()->role !== 'admin') {
            return redirect()->route('borrows.index')
                ->with('error', 'Unauthorized action.');
        }
        
        $borrow->delete();

        return redirect()->route('borrows.index')
            ->with('success', 'Borrow record deleted successfully.');
    }
}