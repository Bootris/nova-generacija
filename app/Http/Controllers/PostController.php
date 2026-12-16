<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use App\Models\Program;
use Illuminate\Http\Request;

/** Analyses, policy papers and the blog — `type` is set by the route. */
class PostController extends Controller
{
    public function index(Request $request, string $type)
    {
        // Blog filters by category; analyses and policy papers by program (area of work).
        $filterKey = $type === Post::TYPE_BLOG ? 'kategorija' : 'oblast';
        $active = $request->query($filterKey);

        $filters = $type === Post::TYPE_BLOG
            ? Category::whereHas('posts', fn ($q) => $q->published()->ofType($type))->orderBy('name')->get()
            : Program::visible()->whereHas('posts', fn ($q) => $q->published()->ofType($type))->get();

        $posts = Post::published()->ofType($type)
            ->with(['category', 'program', 'author'])
            ->when($active, function ($query) use ($type, $active) {
                $relation = $type === Post::TYPE_BLOG ? 'category' : 'program';
                $query->whereHas($relation, fn ($q) => $q->where('slug', $active));
            })
            ->orderByDesc('published_at')
            ->paginate($type === Post::TYPE_BLOG ? 9 : 12)
            ->withQueryString();

        return view('posts.index', compact('type', 'posts', 'filters', 'filterKey', 'active'));
    }

    public function show(Request $request, string $slug)
    {
        // `type` is a route default; defaults arrive after URI parameters, so read it by name.
        $type = $request->route('type');

        $post = Post::published()->ofType($type)
            ->with(['category', 'program', 'author'])
            ->where('slug', $slug)
            ->firstOrFail();

        $related = Post::published()->ofType($type)
            ->whereKeyNot($post->id)
            ->orderByDesc('published_at')
            ->take(3)
            ->get();

        return view('posts.show', compact('post', 'related', 'type'));
    }
}
