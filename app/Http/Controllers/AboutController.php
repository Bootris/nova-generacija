<?php

namespace App\Http\Controllers;

use App\Models\Partner;
use App\Models\TeamMember;

class AboutController extends Controller
{
    public function index()
    {
        $board = TeamMember::visible()->where('group', 'board')->get();
        $partners = Partner::visible()->take(12)->get();

        return view('about.index', compact('board', 'partners'));
    }

    public function team()
    {
        $groups = TeamMember::visible()->get()->groupBy('group');

        return view('about.team', compact('groups'));
    }

    public function partners()
    {
        $groups = Partner::visible()->get()->groupBy('kind');

        return view('about.partners', compact('groups'));
    }
}
