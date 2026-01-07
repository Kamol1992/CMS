<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function create()
    {
        return view('panel.posts.create');
    }

    public function edit(Post $post)
    {
        return view('panel.posts.edit', compact('post'));
    }

    public function update(UpdatePostRequest $request, Post $post)
    {
        // $post = Post::findOrFail($id);
        $post = Post::updateFromRequest($request, $post);
        return redirect()->route('panel.post.edit', $post)->with('success', 'Post został zaktualizowany!');
    }

    public function store(StorePostRequest $request)
    {
        $post = Post::createFromRequest($request);
        return redirect()->route('panel.post.edit', $post)->with('success', 'Post został zapisany!');
    }

    public function index()
    {
        // $posts = Post::with(['user','status'])->latest()->paginate(10);
        $posts = Post::active()->with(['user', 'status'])->latest()->paginate(10);
        return view('panel.posts.index', compact('posts'));
    }

    public function remove($id)
    {
        $post = Post::findOrFail($id);
        if ($post->status_id === Post::STATUS_REMOVED) {
            return redirect()->route('panel.post')
                            ->with('info', __('post.removed_post_info'));
        }
        $post->updateStatus(Post::STATUS_REMOVED);
        return redirect()->route('panel.post.index')
                        ->with('success', __('post.removed_post_success'));
    }

}
