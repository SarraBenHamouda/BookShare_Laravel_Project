<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\BorrowRequest;
use App\Models\Book;
use App\Models\Transaction;
use Illuminate\Http\Request;

class BorrowRequestController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $borrowRequests = BorrowRequest::with(['book', 'borrower', 'transaction'])
            ->latest()
            ->paginate(10);

        return view('backend.borrow_requests.index', compact('borrowRequests'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
       

        // Remplacer cette ligne :
    // $books = Book::available()->get();
    
    // Par cette ligne :
        $books = Book::where('available', true)->where('quantity', '>', 0)->get();
        $users = \App\Models\User::all();
        
        return view('backend.borrow_requests.create', compact('books', 'users'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'book_id' => 'required|exists:books,id',
            'borrower_id' => 'required|exists:users,id',
            'request_date' => 'required|date',
        ]);

        BorrowRequest::create([
            'book_id' => $request->book_id,
            'borrower_id' => $request->borrower_id,
            'request_date' => $request->request_date,
            'status' => 'pending',
        ]);

        return redirect()->route('backend.borrow-requests.index')
            ->with('success', 'Borrow request created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(BorrowRequest $borrowRequest)
    {
        $borrowRequest->load(['book', 'borrower', 'transaction']);
        
        return view('backend.borrow_requests.show', compact('borrowRequest'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(BorrowRequest $borrowRequest)
    {
        $books = Book::where('available', true)->where('quantity', '>', 0)->get();
        $users = \App\Models\User::all();
        
        return view('backend.borrow_requests.edit', compact('borrowRequest', 'books', 'users'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, BorrowRequest $borrowRequest)
    {
        $request->validate([
            'book_id' => 'required|exists:books,id',
            'borrower_id' => 'required|exists:users,id',
            'request_date' => 'required|date',
            'status' => 'required|in:pending,approved,rejected',
        ]);

        $borrowRequest->update($request->all());

        return redirect()->route('backend.borrow-requests.index')
            ->with('success', 'Borrow request updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(BorrowRequest $borrowRequest)
    {
        $borrowRequest->delete();

        return redirect()->route('backend.borrow-requests.index')
            ->with('success', 'Borrow request deleted successfully.');
    }

    /**
     * Approve a borrow request and create transaction
     */
    public function approve(BorrowRequest $borrowRequest)
    {
        $borrowRequest->update(['status' => 'approved']);
        
        // Create transaction
        Transaction::create([
            'borrow_request_id' => $borrowRequest->id,
            'start_date' => now(),
            'due_date' => now()->addDays(14), // 2 weeks borrowing period
            'status' => 'active',
        ]);

        // Update book quantity
        $borrowRequest->book->markAsBorrowed();

        return redirect()->back()
            ->with('success', 'Borrow request approved and transaction created.');
    }

    /**
     * Reject a borrow request
     */
    public function reject(BorrowRequest $borrowRequest)
    {
        $borrowRequest->update(['status' => 'rejected']);

        return redirect()->back()
            ->with('success', 'Borrow request rejected.');
    }
}