<?php

namespace App\Http\Controllers;

use App\Models\category;
use App\Models\Tag;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = category::where('user_id', auth()->id())->withCount('links')->latest()->get();
        $tags = Tag::where('user_id', auth()->id())->orderBy('name')->get();

        return view('categories.index', compact('categories', 'tags'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        category::create([
            'name' => $request->name,
            'user_id' => auth()->id(),
        ]);

        return redirect()->route('categories.index')
            ->with('success', 'Dossier créé.');
    }

    /**
     * Display the specified resource.
     */
    public function show(category $category)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(category $category)
    {
        abort_unless((int) $category->user_id === (int) auth()->id(), 404);

        return view('categories.create', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, category $category)
    {
        abort_unless((int) $category->user_id === (int) auth()->id(), 404);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $category->update($validated);

        return redirect()->route('categories.index')
            ->with('success', 'Dossier mis à jour.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(category $category)
    {
        abort_unless((int) $category->user_id === (int) auth()->id(), 404);

        if ($category->links()->exists()) {
            return back()->withErrors(['name' => 'Déplacez les liens avant de supprimer ce dossier.']);
        }
        $category->delete();

        return redirect()->route('categories.index')
            ->with('success', 'Dossier supprimé.');
    }
}
