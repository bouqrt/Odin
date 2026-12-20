<?php

namespace App\Http\Controllers;

use App\Models\category;
use App\Models\link;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class linkcontroller extends Controller
{
    private function owned(string $id): link
    {
        return link::where('user_id', auth()->id())->findOrFail($id);
    }

    public function index(Request $request)
    {
        return redirect()->route('dashboard', $request->query());
    }

    public function create()
    {
        return $this->form(new link);
    }

    public function edit(string $id)
    {
        return $this->form($this->owned($id));
    }

    private function form(link $link)
    {
        return view('links.create', [
            'link' => $link,
            'categories' => category::where('user_id', auth()->id())->orderBy('name')->get(),
            'tags' => Tag::where('user_id', auth()->id())->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        return $this->save($request, new link);
    }

    public function update(Request $request, string $id)
    {
        return $this->save($request, $this->owned($id));
    }

    private function save(Request $request, link $link)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255', 'url' => 'required|url:http,https|max:255',
            'description' => 'nullable|string|max:1500', 'favorite' => 'sometimes|boolean',
            'category_id' => ['required', 'integer', Rule::exists('categories', 'id')->where('user_id', auth()->id())],
            'tags' => 'nullable|array|max:20',
            'tags.*' => ['integer', 'distinct', Rule::exists('tags', 'id')->where('user_id', auth()->id())],
        ]);
        DB::transaction(function () use ($link, $data) {
            $tagIds = $data['tags'] ?? [];
            unset($data['tags']);
            $link->fill($data + ['user_id' => auth()->id(), 'favorite' => false])->save();
            $link->tags()->sync($tagIds);
        });

        return redirect()->route('dashboard')->with('success', 'Favori enregistré.');
    }

    public function favorite(string $id)
    {
        $item = $this->owned($id);
        $item->update(['favorite' => ! $item->favorite]);

        return back()->with('success', 'Sélection mise à jour.');
    }

    public function destroy(string $id)
    {
        $this->owned($id)->delete();

        return redirect()->route('dashboard')->with('success', 'Lien supprimé.');
    }

    public function export()
    {
        $items = link::where('user_id', auth()->id())->with('category', 'tags')->get()->map(fn ($item) => [
            'title' => $item->title, 'url' => $item->url, 'description' => $item->description,
            'category' => $item->category->name, 'tags' => $item->tags->pluck('name'), 'favorite' => (bool) $item->favorite,
        ]);

        return response()->json($items, 200, ['Content-Disposition' => 'attachment; filename=odin.json', 'Cache-Control' => 'no-store']);
    }

    public function import(Request $request)
    {
        $request->validate(['file' => 'required|file|max:2048']);
        $items = json_decode($request->file('file')->get(), true);
        validator(['items' => $items], [
            'items' => 'required|array|list|max:500', 'items.*' => 'array',
            'items.*.title' => 'required|string|max:255', 'items.*.url' => 'required|url:http,https|max:255',
            'items.*.description' => 'nullable|string|max:1500', 'items.*.category' => 'required|string|max:255',
            'items.*.tags' => 'nullable|array|max:20', 'items.*.tags.*' => 'required|string|max:80',
            'items.*.favorite' => 'sometimes|boolean',
        ])->validate();
        DB::transaction(function () use ($items) {
            $owner = ['user_id' => auth()->id()];
            foreach ($items as $row) {
                $category = category::firstOrCreate($owner + ['name' => $row['category']]);
                $link = link::firstOrCreate($owner + ['url' => $row['url']], [
                    'title' => $row['title'], 'category_id' => $category->id,
                    'description' => $row['description'] ?? null, 'favorite' => $row['favorite'] ?? false,
                ]);
                if ($link->wasRecentlyCreated) {
                    $link->tags()->sync(collect($row['tags'] ?? [])->map(fn ($name) => Tag::firstOrCreate($owner + ['name' => $name])->id)->all());
                }
            }
        });

        return redirect()->route('dashboard')->with('success','Import terminé. Les adresses existantes ont été conservées.');
    }
}
