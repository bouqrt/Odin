<?php

namespace App\Http\Controllers;

use App\Models\category;
use App\Models\link;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class linkcontroller extends Controller
{
    public function index()
    {
        $links = link::with('category')->where('user_id', auth()->id())->get();

        return view('links.index', compact('links'));
    }

    public function create()
    {
        $categories = category::where('user_id', auth()->id())->get();

        return view('links.create', compact('categories'));
    }

    public function store(Request $request)
    {
        link::create($this->validatedLink($request) + ['user_id' => auth()->id()]);

        return redirect()->route('links.index')->with('success', 'Link created successfully.');
    }

    public function edit(string $id)
    {
        $link = $this->ownedLink($id);
        $categories = category::where('user_id', auth()->id())->get();

        return view('links.edit', compact('link', 'categories'));
    }

    public function update(Request $request, string $id)
    {
        $link = $this->ownedLink($id);
        $link->update($this->validatedLink($request));

        return redirect()->route('links.index')->with('success', 'Link updated successfully.');
    }

    public function destroy(string $id)
    {
        $this->ownedLink($id)->delete();

        return redirect()->route('links.index')->with('success', 'Link deleted successfully.');
    }

    private function ownedLink(string $id): link
    {
        return link::where('user_id', auth()->id())->findOrFail($id);
    }

    private function validatedLink(Request $request): array
    {
        return $request->validate([
            'title' => 'required|string|max:255',
            'url' => 'required|url:http,https|max:255',
            'category_id' => [
                'required',
                'integer',
                Rule::exists('categories', 'id')->where('user_id', auth()->id()),
            ],
        ]);
    }
}
