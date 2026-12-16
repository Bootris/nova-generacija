<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\ActivityController;
use App\Http\Controllers\CampaignController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ForumController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\JoinController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->to(lroute('home', [], config('app.locale'))));

Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');

// Dynamic so the sitemap line carries the absolute URL of whichever domain APP_URL points to.
Route::get('/robots.txt', fn () => response(
    "User-agent: *\nDisallow: /api/\nDisallow: /forms/\n\nSitemap: " . route('sitemap') . "\n",
    200,
    ['Content-Type' => 'text/plain; charset=UTF-8'],
));

// Old WordPress addresses (novageneracija.rs) → new pages.
foreach (config('site.redirects', []) as $from => $to) {
    Route::permanentRedirect($from, $to);
    Route::permanentRedirect(rtrim($from, '/') . '/', $to);
}

// Forms (honeypot + rate limit). Each redirects back to the page it came from.
Route::middleware('throttle:5,1')->prefix('forms')->name('forms.')->group(function () {
    Route::post('/contact', [ContactController::class, 'submit'])->name('contact');
    Route::post('/join', [JoinController::class, 'submit'])->name('join');
    Route::post('/newsletter', [NewsletterController::class, 'subscribe'])->name('newsletter');
    Route::post('/campaigns/{campaign:slug}/sign', [CampaignController::class, 'sign'])->name('campaign.sign');
});
Route::get('/newsletter/unsubscribe/{token}', [NewsletterController::class, 'unsubscribe'])->name('newsletter.unsubscribe');

/*
| Every public page exists once per language with translated segments
| (resources/lang/{sr,en}/routes.php): sr.about → /sr/o-nama, en.about → /en/about.
| Link with lroute('about'); the language switch uses switch_locale_url().
*/
foreach (array_keys(config('site.locales')) as $locale) {
    $segment = fn (string $key): string => trans("routes.{$key}", [], $locale);

    Route::prefix($locale)->name("{$locale}.")->middleware("setlocale:{$locale}")->group(function () use ($segment) {
        Route::get('/', [HomeController::class, 'index'])->name('home');

        Route::get($segment('about'), [AboutController::class, 'index'])->name('about');
        Route::get($segment('team'), [AboutController::class, 'team'])->name('team');
        Route::get($segment('partners'), [AboutController::class, 'partners'])->name('partners');

        Route::get($segment('programs'), [ProgramController::class, 'index'])->name('programs.index');
        Route::get($segment('programs') . '/{slug}', [ProgramController::class, 'show'])->name('programs.show');

        Route::get($segment('blog'), [PostController::class, 'index'])->name('blog.index');
        Route::get($segment('blog') . '/{slug}', [PostController::class, 'show'])->name('blog.show');

        // Analyses and policy papers used to be separate sections; they are blog categories now.
        foreach (['analysis' => 'analize', 'policy' => 'javne-politike'] as $old => $category) {
            Route::get($segment($old) . '/{slug?}', [PostController::class, 'legacy'])->defaults('category', $category);
        }

        Route::get($segment('activities'), [ActivityController::class, 'index'])->name('activities.index');
        Route::get($segment('activities') . '/{slug}', [ActivityController::class, 'show'])->name('activities.show');

        if (config('site.features.forum')) {
            Route::get($segment('forum'), [ForumController::class, 'index'])->name('forum.index');
            Route::get($segment('forum') . '/{slug}', [ForumController::class, 'show'])->name('forum.show');
        }

        Route::get($segment('media'), [MediaController::class, 'index'])->name('media');

        Route::get($segment('campaigns'), [CampaignController::class, 'index'])->name('campaigns.index');
        Route::get($segment('campaigns') . '/{slug}', [CampaignController::class, 'show'])->name('campaigns.show');

        Route::get($segment('join'), [JoinController::class, 'index'])->name('join');
        Route::get($segment('contact'), [ContactController::class, 'index'])->name('contact');

        Route::get($segment('privacy'), [PageController::class, 'privacy'])->name('privacy');
        Route::get($segment('cookies'), [PageController::class, 'cookies'])->name('cookies');
        Route::get($segment('page') . '/{slug}', [PageController::class, 'show'])->name('page');
    });
}
