<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Tag;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index(){
        $posts = Post::with('tags')->get();
        return view('posts.index', compact('posts'));
    }

    public function create(){
        $tags = Tag::all();
        return view('posts.create', compact('tags'));
    }

    public function store(Request $request)
    {
        $post = Post::create($request->only('title', 'content'));
        $tagIds = $request->tags ?? [];

        if ($request->filled('new_tag')) {
            $newTag = \App\Models\Tag::create(['name' => $request->new_tag]);
            $tagIds[] = $newTag->id;
        }

        $post->tags()->attach($tagIds);

        return redirect()->route('posts.index');
    }

    public function edit(Post $post){
        $tags = Tag::all();
        return view('posts.edit', compact('post','tags'));
    }

    public function update(Request $request, Post $post)
    {
        $post->update($request->only('title', 'content'));
        $tagIds = $request->tags ?? [];

        if ($request->filled('new_tag')) {
            $newTag = \App\Models\Tag::create(['name' => $request->new_tag]);
            $tagIds[] = $newTag->id;
        }

        $post->tags()->sync($tagIds);

        return redirect()->route('posts.index');
    }

    public function destroy(Post $post){
        $post->tags()->detach();
        $post->delete();
        return redirect()->route('posts.index');
    }
}