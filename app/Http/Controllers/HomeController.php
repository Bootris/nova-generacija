<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Conference;
use App\Models\MediaMention;
use App\Models\Partner;
use App\Models\Photo;
use App\Models\Post;
use App\Models\Program;

class HomeController extends Controller
{
    public function index()
    {
        $programs = Program::visible()->where('show_on_home', true)->take(6)->get();

        // Blog texts in the "Analize" and "Javne politike" categories.
        $publications = Post::published()->publications()
            ->with(['category', 'program'])->orderByDesc('published_at')->take(3)->get();

        $activities = Activity::published()->with('program')->orderByDesc('happened_on')->take(4)->get();

        // The rest of the blog: featured first, then the newest.
        $blogPosts = Post::published()->publications(false)->with('category')
            ->orderByDesc('show_on_home')->orderByDesc('published_at')->take(2)->get();

        $forum = config('site.features.forum')
            ? Conference::published()->where('starts_at', '>=', now()->startOfDay())->orderBy('starts_at')->first()
                ?? Conference::published()->orderByDesc('starts_at')->first()
            : null;

        $photos = Photo::visible()->take(10)->get();
        $mentions = MediaMention::where('show_on_home', true)->orderByDesc('published_on')->take(10)->get();
        $partners = Partner::visible()->get();

        return view('home', compact('programs', 'publications', 'activities', 'blogPosts', 'forum', 'photos', 'mentions', 'partners'));
    }
}
