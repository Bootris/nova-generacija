<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Campaign;
use App\Models\Conference;
use App\Models\Page;
use App\Models\Post;
use App\Models\Program;

/** sitemap.xml with every page in both languages, linked as hreflang alternates. */
class SitemapController extends Controller
{
    public function index()
    {
        $entries = [];

        $add = function (callable $url, $lastmod = null, string $priority = '0.6') use (&$entries) {
            $entries[] = ['url' => $url, 'lastmod' => $lastmod ?? now(), 'priority' => $priority];
        };

        $add(fn ($l) => lroute('home', [], $l), null, '1.0');
        foreach (['about', 'team', 'partners', 'programs.index',
            'activities.index', 'blog.index', 'media', 'campaigns.index', 'join', 'contact'] as $name) {
            $add(fn ($l) => lroute($name, [], $l), null, '0.8');
        }

        Program::visible()->get()->each(fn ($m) => $add(fn ($l) => $m->url($l), $m->updated_at, '0.7'));
        Post::published()->get()->each(fn ($m) => $add(fn ($l) => $m->url($l), $m->updated_at));
        Activity::published()->get()->each(fn ($m) => $add(fn ($l) => $m->url($l), $m->updated_at));
        if (config('site.features.forum')) {
            $add(fn ($l) => lroute('forum.index', [], $l), null, '0.6');
            Conference::published()->get()->each(fn ($m) => $add(fn ($l) => $m->url($l), $m->updated_at, '0.7'));
        }
        Campaign::published()->get()->each(fn ($m) => $add(fn ($l) => $m->url($l), $m->updated_at));
        Page::all()->each(fn ($m) => $add(fn ($l) => $m->url($l), $m->updated_at, '0.3'));

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n"
            . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">' . "\n";

        foreach ($entries as $entry) {
            $urls = collect(site_locales())->mapWithKeys(fn ($l) => [$l => $entry['url']($l)]);

            foreach ($urls as $url) {
                $xml .= "  <url>\n    <loc>" . e($url) . "</loc>\n";
                foreach ($urls as $alt => $altUrl) {
                    $xml .= '    <xhtml:link rel="alternate" hreflang="' . $alt . '" href="' . e($altUrl) . "\"/>\n";
                }
                $xml .= '    <lastmod>' . $entry['lastmod']->toAtomString() . "</lastmod>\n"
                    . "    <priority>{$entry['priority']}</priority>\n  </url>\n";
            }
        }

        $xml .= '</urlset>';

        return response($xml, 200)->header('Content-Type', 'application/xml');
    }
}
