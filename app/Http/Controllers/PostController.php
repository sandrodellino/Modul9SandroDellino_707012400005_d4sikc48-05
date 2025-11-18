<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    /**
     * Get all posts
     */
    public function index()
    {
        return Post::all();
    }

    /**
     * Create a new post
     */
    public function store(Request $request)
    {
        // Validasi input
        $validatedData = $request->validate([
            'title'   => 'required|string|max:255',
            'author'  => 'required|string|max:255',
            'article' => 'required',
        ]);

        // Simpan data ke database
        return Post::create($validatedData);
    }

    /**
 * Get a single post by ID
 */
public function show($id)
{
    return Post::findOrFail($id);
}

/**
 * Update a post by ID
 */
public function update(Request $request, $id)
{
    $post = Post::findOrFail($id);

    // Validasi input
    $validatedData = $request->validate([
        'title'   => 'sometimes|string|max:255',
        'author'  => 'sometimes|string|max:255',
        'article' => 'nullable|string',
    ]);

    // Update data
    $post->update($validatedData);

    return $post;
}

/**
 * Delete a post by ID
 */
public function destroy($id)
{
    return Post::destroy($id);
}

}
