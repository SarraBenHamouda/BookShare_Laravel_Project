<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;

use App\Models\Book;
use App\Models\Review;

class ReviewController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index($bookId)
    {
        // Get the book or fail
        $book = Book::findOrFail($bookId);

        // Get all reviews for that book
        $reviews = Review::where('book_id', $bookId)->with('user')->get();

        // Pass both to the frontend view
        return view('frontend.reviews.index', compact('book', 'reviews'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create($bookId)
    {
        $book = Book::findOrFail($bookId);
        $reviews = Review::where('book_id', $bookId)->with('user')->get();
        return view('frontend.reviews.create', compact('book', 'reviews'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    $request->validate([
        'book_id' => 'required|exists:books,id',
        'rating' => 'required|integer|min:1|max:5',
        'comment' => 'nullable|string',
    ]);

    Review::create([
        'book_id' => $request->book_id,
        'user_id' => auth()->id(),
        'rating' => $request->rating,
        'comment' => $request->comment,
    ]);

    // Redirect to the book's reviews page
    return redirect()->route('reviews.index', ['book' => $request->book_id])
                    ->with('success', 'Review submitted successfully!');
}



    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Review $review)
    {
        // Check if the logged-in user is the owner
        if ($review->user_id !== auth()->id() && !auth()->user()->can('delete_reviews')) {
            abort(403, 'Unauthorized action.');
        }

        $review->delete();

        // Redirect back to the book's reviews page
        return redirect()->route('reviews.index', $review->book_id)
                        ->with('success', 'Review deleted successfully.');
    }
    
    public function reviewsPreview()
    {
    // Get 3 books, each with up to 3 reviews
        $books = Book::with(['reviews' => function($query) {
            $query->latest()->limit(3);
        }])->limit(3)->get();
        return view('frontend.reviews.preview', compact('books'));
    }

    public function myReviews()
    {
        // Get the logged-in user
        $user = auth()->user();
        // Fetch all reviews by this user, optionally eager load the book
        $reviews = \App\Models\Review::with('book')
                    ->where('user_id', $user->id)
                    ->latest()
                    ->get();
        return view('frontend.reviews.my', compact('reviews'));
    }



}
