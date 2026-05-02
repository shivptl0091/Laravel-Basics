<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    // READ - Show all posts
    public function index()
    {
        $posts = Post::latest()->get();
        return view('posts.index', compact('posts'));
    }

    // Show form to create post
    public function create()
    {
        return view('posts.create');
    }

    // INSERT - Save new post
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
            'body'  => 'required',
        ]);

        Post::create($request->only('title', 'body'));

        return redirect()->route('posts.index')
                         ->with('success', 'Post created successfully!');
    }

    // Show form to edit post
    public function edit(Post $post)
    {
        return view('posts.edit', compact('post'));
    }

    // UPDATE - Update existing post
    public function update(Request $request, Post $post)
    {
        $request->validate([
            'title' => 'required|max:255',
            'body'  => 'required',
        ]);

        $post->update($request->only('title', 'body'));

        return redirect()->route('posts.index')
                         ->with('success', 'Post updated successfully!');
    }

    // DELETE - Delete a post
    public function destroy(Post $post)
    {
        $post->delete();

        return redirect()->route('posts.index')
                         ->with('success', 'Post deleted successfully!');
    }
}
