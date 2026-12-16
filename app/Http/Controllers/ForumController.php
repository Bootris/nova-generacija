<?php

namespace App\Http\Controllers;

use App\Models\Conference;

class ForumController extends Controller
{
    public function index()
    {
        $editions = Conference::published()->orderByDesc('starts_at')->get();
        $upcoming = $editions->filter->isUpcoming()->sortBy('starts_at')->values();
        $past = $editions->reject->isUpcoming()->values();

        return view('forum.index', compact('upcoming', 'past'));
    }

    public function show(string $slug)
    {
        $conference = Conference::published()->where('slug', $slug)->firstOrFail();
        $others = Conference::published()->whereKeyNot($conference->id)->orderByDesc('starts_at')->take(3)->get();

        return view('forum.show', compact('conference', 'others'));
    }
}
