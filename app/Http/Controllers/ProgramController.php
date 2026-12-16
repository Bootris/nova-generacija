<?php

namespace App\Http\Controllers;

use App\Models\Program;

class ProgramController extends Controller
{
    public function index()
    {
        $programs = Program::visible()->get();

        return view('programs.index', compact('programs'));
    }

    public function show(string $slug)
    {
        $program = Program::visible()->where('slug', $slug)->firstOrFail();

        $activities = $program->activities()->published()->orderByDesc('happened_on')->take(6)->get();
        $posts = $program->posts()->published()->with('category')->orderByDesc('published_at')->take(3)->get();

        // Cards show their programme; it is this one, so hand it over instead of querying it per card.
        $activities->each->setRelation('program', $program);
        $posts->each->setRelation('program', $program);
        $others = Program::visible()->whereKeyNot($program->id)->get();

        return view('programs.show', compact('program', 'activities', 'posts', 'others'));
    }
}
