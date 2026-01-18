<?php

namespace App\Http\Controllers;

use App\Models\Fine;
use App\Models\BorrowRecord;
use Illuminate\Http\Request;
use Carbon\Carbon;

class FineController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $fines = Fine::with(['borrowRecord.book', 'borrowRecord.member'])
                    ->orderBy('created_at', 'desc')
                    ->paginate(10);
        
        $totalUnpaid = Fine::where('is_paid', false)->sum('amount');
        $totalPaid = Fine::where('is_paid', true)->sum('amount');
        $totalAll = Fine::sum('amount');
        
        return view('fines.index', compact('fines', 'totalUnpaid', 'totalPaid', 'totalAll'));
    }

    public function create()
    {
        // Check authorization
        if (auth()->user()->role !== 'librarian' && auth()->user()->role !== 'admin') {
            return redirect()->route('fines.index')
                ->with('error', 'Only librarians can create fines.');
        }
        
        $borrows = BorrowRecord::where('is_returned', false)
                    ->where('due_date', '<', now())
                    ->whereDoesntHave('fines')
                    ->with(['book', 'member'])
                    ->get();
        
        return view('fines.create', compact('borrows'));
    }

    public function store(Request $request)
    {
        // Check authorization
        if (auth()->user()->role !== 'librarian' && auth()->user()->role !== 'admin') {
            return redirect()->route('fines.index')
                ->with('error', 'Unauthorized action.');
        }
        
        $validated = $request->validate([
            'record_id' => 'required|exists:borrow_records,id',
            'amount' => 'required|numeric|min:0|max:1000',
            'reason' => 'required|string|max:255',
        ]);

        // Check if fine already exists for this record
        $existingFine = Fine::where('record_id', $validated['record_id'])->first();
        if ($existingFine) {
            return back()->with('error', 'A fine already exists for this borrow record.');
        }

        $fine = Fine::create([
            'record_id' => $validated['record_id'],
            'amount' => $validated['amount'],
            'reason' => $validated['reason'],
            'issued_date' => now(),
            'is_paid' => false,
        ]);

        // Update borrow record with fine amount
        $borrow = BorrowRecord::find($validated['record_id']);
        $borrow->update([
            'fine_amount' => $validated['amount'],
            'fine_paid' => false,
        ]);

        return redirect()->route('fines.index')
            ->with('success', 'Fine issued successfully.');
    }

    public function show($id)
    {
        $fine = Fine::with(['borrowRecord.book', 'borrowRecord.member'])->findOrFail($id);
        return view('fines.show', compact('fine'));
    }

    public function pay($id)
    {
        // Check authorization
        if (auth()->user()->role !== 'librarian' && auth()->user()->role !== 'admin') {
            return redirect()->route('fines.index')
                ->with('error', 'Only librarians can process payments.');
        }
        
        $fine = Fine::findOrFail($id);
        
        if ($fine->is_paid) {
            return redirect()->route('fines.index')
                ->with('error', 'Fine already paid.');
        }

        $fine->update([
            'is_paid' => true,
            'paid_date' => now(),
        ]);

        // Update borrow record
        $fine->borrowRecord->update(['fine_paid' => true]);

        return redirect()->route('fines.index')
            ->with('success', 'Fine marked as paid.');
    }

    public function destroy($id)
    {
        // Check authorization
        if (auth()->user()->role !== 'librarian' && auth()->user()->role !== 'admin') {
            return redirect()->route('fines.index')
                ->with('error', 'Unauthorized action.');
        }
        
        $fine = Fine::findOrFail($id);
        $fine->delete();

        return redirect()->route('fines.index')
            ->with('success', 'Fine deleted successfully.');
    }
}