<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;

/** The blog, analyses and policy papers included (as categories). */
class PostController extends Controller
{
    public function index(Request $request)
    {
        $active = $request->query('kategorija');

        $filters = Category::whereHas('posts', fn ($q) => $q->published())->orderBy('name')->get();

        $posts = Post::published()
            ->with(['category', 'program', 'author'])
            ->when($active, fn ($query) => $query->whereHas('category', fn ($q) => $q->where('slug', $active)))
            ->orderByDesc('published_at')
            ->paginate(9)
            ->withQueryString();

        return view('posts.index', compact('posts', 'filters', 'active'));
    }

    public function show(Request $request, string $slug)
    {
        $preview = $this->isPreview($request);
        $post = ($preview ? Post::query() : Post::published())
            ->with(['category', 'program', 'author'])
            ->where('slug', $slug)
            ->firstOrFail();

        // Same category first, topped up with the newest texts.
        $related = Post::published()->with('category')->whereKeyNot($post->id)
            ->where('category_id', $post->category_id)
            ->orderByDesc('published_at')->take(3)->get();

        if ($related->count() < 3) {
            $related = $related->concat(Post::published()->with('category')
                ->whereKeyNot([$post->id, ...$related->modelKeys()])
                ->orderByDesc('published_at')->take(3 - $related->count())->get());
        }

        return view('posts.show', compact('post', 'related', 'preview'));
    }

    /** Old /analize and /javne-politike addresses → the blog (filtered by that category). */
    public function legacy(Request $request)
    {
        // `category` is a route default; defaults arrive after URI parameters, so read both by name.
        $category = $request->route('category');
        $slug = $request->route('slug');

        return $slug
            ? redirect()->to(lroute('blog.show', ['slug' => $slug]), 301)
            : redirect()->to(lroute('blog.index', ['kategorija' => $category]), 301);
    }
}
