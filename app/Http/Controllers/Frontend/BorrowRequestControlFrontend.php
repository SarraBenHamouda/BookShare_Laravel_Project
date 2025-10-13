<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\BorrowRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BorrowRequestControlFrontend extends Controller
{
    /**
     * Display a listing of available books for borrowing
     */
    public function index()
    {
        $books = Book::where('available', true)
                    ->where('quantity', '>', 0)
                    ->with('borrowRequests') // Charger les relations si besoin
                    ->latest()
                    ->paginate(12);

        return view('frontend.borrow.index', compact('books'));
    }

    /**
     * Show the form for creating a borrow request
     */
    public function create(Book $book)
    {
        // Vérifier si l'utilisateur a déjà une demande en attente pour ce livre
        $existingRequest = BorrowRequest::where('book_id', $book->id)
            ->where('borrower_id', Auth::id())
            ->where('status', 'pending')
            ->first();

        if ($existingRequest) {
            return redirect()->route('frontend.borrow.index')
                ->with('warning', 'You already have a pending request for this book.');
        }

        return view('frontend.borrow.create', compact('book'));
    }

    /**
     * Store a newly created borrow request
     */
    public function store(Request $request, Book $book)
    {
        // Validation
        $request->validate([
            'request_date' => 'required|date|after_or_equal:today',
        ]);

        // Vérifier la disponibilité
        if (!$book->available || $book->quantity <= 0) {
            return redirect()->back()
                ->with('error', 'This book is no longer available for borrowing.');
        }

        // Créer la demande d'emprunt
        BorrowRequest::create([
            'book_id' => $book->id,
            'borrower_id' => Auth::id(),
            'request_date' => $request->request_date,
            'status' => 'pending',
        ]);

        return redirect()->route('frontend.borrow.my-requests')
            ->with('success', 'Borrow request submitted successfully! It will be reviewed by the admin.');
    }

    /**
     * Display user's borrow requests
     */
    public function myRequests()
    {
        $borrowRequests = BorrowRequest::with(['book', 'transaction'])
            ->where('borrower_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('frontend.borrow.my-requests', compact('borrowRequests'));
    }

    /**
     * Show details of a specific borrow request
     */
    public function show(BorrowRequest $borrowRequest)
    {
        // Vérifier que l'utilisateur peut voir cette demande
        if ($borrowRequest->borrower_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        $borrowRequest->load(['book', 'transaction']);

        return view('frontend.borrow.show', compact('borrowRequest'));
    }

    /**
     * Cancel a pending borrow request
     */
    public function cancel(BorrowRequest $borrowRequest)
    {
        // Vérifier les autorisations
        if ($borrowRequest->borrower_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        // Seulement les demandes en attente peuvent être annulées
        if ($borrowRequest->status !== 'pending') {
            return redirect()->back()
                ->with('error', 'Only pending requests can be cancelled.');
        }

        $borrowRequest->delete();

        return redirect()->route('frontend.borrow.my-requests')
            ->with('success', 'Borrow request cancelled successfully.');
    }
}