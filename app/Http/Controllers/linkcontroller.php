<?php

namespace App\Http\Controllers;

use App\Models\category;
use App\Models\link;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class linkcontroller extends Controller
{
    public function index()
    {
        $links = link::with(['category','tags'])->where('user_id', auth()->id())->get();

        return view('links.index', compact('links'));
    }

    public function create()
    {
        $categories = category::where('user_id', auth()->id())->get();

        $tags = Tag::where('user_id', auth()->id())->get();
        return view('links.create', compact('categories', 'tags'));
    }

    public function store(Request $request)
    {
        $data = $this->validatedLink($request);
        $link = link::create([...$data, 'user_id'=>auth()->id()]);
        $link->tags()->sync($data['tags'] ?? []);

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
            'tags' => 'nullable|array|max:20',
            'tags.*' => ['integer','distinct',Rule::exists('tags','id')->where('user_id',auth()->id())],
            'category_id' => [
                'required',
                'integer',
                Rule::exists('categories', 'id')->where('user_id', auth()->id()),
            ],
        ]);
    }
}
