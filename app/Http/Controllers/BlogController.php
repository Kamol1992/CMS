<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index()
    {
        $posts = Post::getPaginatedPosts(10);
        return view('blog.index', compact('posts'));
    }

    public function show(Post $post)
    {
        // Logic to retrieve the blog post by slug can be added here
        return view('blog.show', compact('post'));
    }
}
