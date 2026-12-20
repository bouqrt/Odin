<?php

namespace App\Http\Controllers;

use App\Models\category;
use App\Models\link;
use App\Models\Tag;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'search' => 'nullable|string|max:150', 'category' => 'nullable|integer',
            'tag' => 'nullable|integer', 'favorite' => 'nullable|boolean',
            'view' => 'nullable|in:grid,list', 'sort' => 'nullable|in:recent,title',
        ]);
        $id = $request->user()->id;
        $categories = category::where('user_id', $id)->orderBy('name')->get();
        $tags = Tag::where('user_id', $id)->orderBy('name')->get();
        $query = link::where('user_id', $id);
        $total = $query->count();
        $favorites = (clone $query)->where('favorite', true)->count();
        if ($request->filled('search')) {
            $q = '%'.$request->search.'%';
            $query->where(fn ($builder) => $builder->where('title', 'like', $q)
                ->orWhere('url', 'like', $q)->orWhere('description', 'like', $q)
                ->orWhereHas('tags', fn ($tag) => $tag->where('name', 'like', $q)));
        }
        if ($request->filled('tag')) {
            $query->whereHas('tags', fn ($tag) => $tag->whereKey($request->tag));
        }
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }
        if ($request->boolean('favorite')) {
            $query->where('favorite', true);
        }
        if ($request->sort === 'title') {
            $query->orderBy('title');
        }
        $links = $query->with('category', 'tags')->orderByDesc('id')->paginate(12)->withQueryString();

        return view('dashboard', compact('categories','links','tags','total','favorites'));
    }
}
