<?php

namespace App\Http\Controllers;

use App\Models\Tag;
use Illuminate\Http\Request;

class TagController extends Controller
{
    public function store(Request $request)
    {
        Tag::firstOrCreate($request->validate(['name' => 'required|string|max:80']) + ['user_id' => auth()->id()]);

        return back();
    }

    public function destroy(string $id)
    {
        Tag::where('user_id', auth()->id())->findOrFail($id)->delete();

        return back();
    }
}
