<?php

namespace App\Http\Controllers;

use App\Models\Page;

class PageController extends Controller
{
    public function privacy()
    {
        return $this->render(config('site.pages.privacy'));
    }

    public function cookies()
    {
        return $this->render(config('site.pages.cookies'));
    }

    public function show(string $slug)
    {
        // The fixed pages keep their own, translated addresses.
        if (in_array($slug, config('site.pages'), true)) {
            return redirect()->to(Page::where('slug', $slug)->firstOrFail()->url(), 301);
        }

        return $this->render($slug);
    }

    private function render(string $slug)
    {
        $page = Page::where('slug', $slug)->firstOrFail();

        return view('pages.show', compact('page'));
    }
}
