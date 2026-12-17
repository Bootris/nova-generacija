<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Program;
use Illuminate\Http\Request;

class ActivityController extends Controller
{
    public function index(Request $request)
    {
        $active = $request->query('program');
        $programs = Program::visible()->whereHas('activities', fn ($q) => $q->published())->get();

        $activities = Activity::published()->with('program')
            ->when($active, fn ($q) => $q->whereHas('program', fn ($p) => $p->where('slug', $active)))
            ->orderByDesc('happened_on')
            ->paginate(12)
            ->withQueryString();

        return view('activities.index', compact('activities', 'programs', 'active'));
    }

    public function show(Request $request, string $slug)
    {
        $preview = $this->isPreview($request);
        $activity = ($preview ? Activity::query() : Activity::published())->with('program')->where('slug', $slug)->firstOrFail();

        $more = Activity::published()->whereKeyNot($activity->id)->orderByDesc('happened_on')->take(3)->get();

        return view('activities.show', compact('activity', 'more', 'preview'));
    }
}
