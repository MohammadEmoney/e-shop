<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Blog;

class BlogController extends Controller
{
    public function index()
    {
        $posts = Blog::query()
            ->where('is_published', true)
            ->orderByDesc('published_at')
            ->paginate(9);

        return view('storefront.blog', ['posts' => $posts])->with('title', 'مقالات');
    }

    public function show(string $slug)
    {
        $post = Blog::query()
            ->where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        return view('storefront.blog-post', ['post' => $post])->with('title', $post->title);
    }
}