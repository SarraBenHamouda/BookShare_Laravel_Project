<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BackendBookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Book::with(['category'])->withCount('borrowRequests');

        // Filtre de recherche
        if ($request->has('search') && $request->search) {
            $query->where(function($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('author', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
            });
        }

        // Filtre de disponibilité
        if ($request->has('availability') && $request->availability) {
            if ($request->availability === 'available') {
                $query->where('available', true)->where('quantity', '>', 0);
            } else {
                $query->where(function($q) {
                    $q->where('available', false)->orWhere('quantity', 0);
                });
            }
        }

        // Tri
        switch ($request->get('sort', 'latest')) {
            case 'oldest':
                $query->oldest();
                break;
            case 'title':
                $query->orderBy('title');
                break;
            case 'quantity':
                $query->orderBy('quantity', 'desc');
                break;
            default:
                $query->latest();
        }

        $books = $query->paginate(10);

        // Statistiques
        $availableBooks = Book::where('available', true)->where('quantity', '>', 0)->count();
        $booksWithPDF = Book::whereNotNull('pdf_file')->count();
        $outOfStockBooks = Book::where('quantity', 0)->orWhere('available', false)->count();

        return view('backend.book.index', compact(
            'books',
            'availableBooks',
            'booksWithPDF',
            'outOfStockBooks'
        ));
    }
    /**
 * Display the specified book.
 */
    public function show(Book $book)
    {
    return view('backend.book.show', compact('book'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('backend.book.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id', // ✅ obligatoire
            'description' => 'nullable|string|max:1000',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'video_url' => 'nullable|url|max:500',
            'pdf_file' => 'nullable|file|mimes:pdf|max:10240',
            'moral' => 'nullable|string|max:500',
            'available' => 'boolean',
            'quantity' => 'required|integer|min:0',
        ]);

        // Uploads
        if ($request->hasFile('cover_image')) {
            $validated['cover_image'] = $request->file('cover_image')->store('books/covers', 'public');
        }
        if ($request->hasFile('pdf_file')) {
            $validated['pdf_file'] = $request->file('pdf_file')->store('books/pdfs', 'public');
        }

        $validated['available'] = $request->has('available') && $validated['quantity'] > 0;

        Book::create($validated);

        return redirect()->route('backend.books.index')->with('success', 'Book created successfully.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Book $book)
    {
        $categories = Category::orderBy('name')->get();
        return view('backend.book.edit', compact('book', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Book $book)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id', // ✅ ici aussi
            'description' => 'nullable|string|max:1000',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'video_url' => 'nullable|url|max:500',
            'pdf_file' => 'nullable|file|mimes:pdf|max:10240',
            'moral' => 'nullable|string|max:500',
            'available' => 'boolean',
            'quantity' => 'required|integer|min:0',
            'remove_cover' => 'nullable|boolean',
            'remove_pdf' => 'nullable|boolean',
        ]);

        // Gestion des fichiers (comme avant)
        if ($request->has('remove_cover') && $request->remove_cover) {
            if ($book->cover_image) {
                Storage::disk('public')->delete($book->cover_image);
            }
            $validated['cover_image'] = null;
        } elseif ($request->hasFile('cover_image')) {
            if ($book->cover_image) {
                Storage::disk('public')->delete($book->cover_image);
            }
            $validated['cover_image'] = $request->file('cover_image')->store('books/covers', 'public');
        } else {
            $validated['cover_image'] = $book->cover_image;
        }

        if ($request->has('remove_pdf') && $request->remove_pdf) {
            if ($book->pdf_file) {
                Storage::disk('public')->delete($book->pdf_file);
            }
            $validated['pdf_file'] = null;
        } elseif ($request->hasFile('pdf_file')) {
            if ($book->pdf_file) {
                Storage::disk('public')->delete($book->pdf_file);
            }
            $validated['pdf_file'] = $request->file('pdf_file')->store('books/pdfs', 'public');
        } else {
            $validated['pdf_file'] = $book->pdf_file;
        }

        $validated['available'] = $request->has('available') && $validated['quantity'] > 0;

        $book->update($validated);

        return redirect()->route('backend.books.index')->with('success', 'Book updated successfully.');
    }

    /**
     * Remove the specified resource.
     */
    public function destroy(Book $book)
    {
        if ($book->borrowRequests()->whereIn('status', ['pending', 'approved'])->exists()) {
            return redirect()->route('backend.books.index')
                ->with('error', 'Cannot delete book with active borrow requests.');
        }

        if ($book->cover_image) {
            Storage::disk('public')->delete($book->cover_image);
        }
        if ($book->pdf_file) {
            Storage::disk('public')->delete($book->pdf_file);
        }

        $book->delete();

        return redirect()->route('backend.books.index')->with('success', 'Book deleted successfully.');
    }
}
