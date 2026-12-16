<?php

namespace App\Http\Controllers;

use App\Models\MediaMention;

class MediaController extends Controller
{
    public function index()
    {
        $mentions = MediaMention::orderByDesc('published_on')->paginate(20);

        return view('media.index', compact('mentions'));
    }
}
