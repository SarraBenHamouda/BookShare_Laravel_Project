<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Wishlist;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    /**
     * Display a listing of the resource.
     */
   public function index()
{
    $wishlists = Wishlist::with('user')->get();
    return view('backend.wishlist.index', compact('wishlists'));


}

public function show($id)
{
    $wishlist = Wishlist::with('user')->findOrFail($id);
    return view('backend.wishlist.show', compact('wishlist'));
}

public function create()
{
    return view('backend.wishlist.create');
}

public function store(Request $request)
{
    $validated = $request->validate([
        'user_id' => 'required|exists:users,id',
        'book_title' => 'required|string|max:255',
        'author' => 'required|string|max:255',
    ]);

    Wishlist::create($validated);

    return redirect()->route('backend.wishlist.index')->with('success', 'Livre ajouté avec succès !');
}

public function edit($id)
{
    $wishlist = Wishlist::findOrFail($id);
    return view('backend.wishlist.edit', compact('wishlist'));
}

public function update(Request $request, $id)
{
    $wishlist = Wishlist::findOrFail($id);

    $validated = $request->validate([
        'book_title' => 'sometimes|required|string|max:255',
        'author' => 'sometimes|required|string|max:255',
    ]);

    $wishlist->update($validated);

    return redirect()->route('backend.wishlist.index')->with('success', 'Livre modifié avec succès !');
}

public function destroy($id)
{
    $wishlist = Wishlist::findOrFail($id);
    $wishlist->delete();

    return redirect()->route('backend.wishlist.index')->with('success', 'Livre supprimé avec succès !');
}

}
