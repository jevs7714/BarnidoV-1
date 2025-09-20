<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;

class PostController extends Controller
{
    //show all
    public function getAllPost(){
        $posts = Post::all();
        return response() ->json($posts);
    }

    //show by id
    public function show($id)
{
    $item = Post::findOrFail($id);

    return response()->json($item);
}

//create
public function store(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'title' => 'required|string|max:255',
        'description' => 'nullable|string',
    ]);

    Post::create($validated);

    return response()->json(['message' => 'Created successfully.']);
}
}
