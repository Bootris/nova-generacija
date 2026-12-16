<?php

namespace App\Filament\Widgets;

use App\Models\Activity;
use App\Models\Conference;
use App\Models\ContactMessage;
use App\Models\MembershipApplication;
use App\Models\NewsletterSubscriber;
use App\Models\Post;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

/** Dashboard at a glance: what needs attention (editors) or my drafts (authors). */
class Overview extends StatsOverviewWidget
{
    protected static ?int $sort = -1;

    protected ?string $heading = 'Pregled';

    protected function getStats(): array
    {
        $user = auth()->user();

        if (! $user->canPublish()) {
            $mine = Post::where('user_id', $user->id);

            return [
                Stat::make('Moji nacrti', (clone $mine)->where('status', Post::STATUS_DRAFT)->count())
                    ->description('Tekstovi na kojima radiš')
                    ->url(route('filament.admin.resources.posts.index')),
                Stat::make('Poslato uredniku', (clone $mine)->where('status', Post::STATUS_REVIEW)->count())
                    ->description('Čeka odobrenje')
                    ->color('warning'),
                Stat::make('Objavljeni tekstovi', (clone $mine)->where('status', Post::STATUS_PUBLISHED)->count())
                    ->color('success'),
            ];
        }

        $newApplications = MembershipApplication::where('status', 'new')->count();
        $unread = ContactMessage::whereNull('read_at')->count();
        $review = Post::awaitingReview()->count() + Activity::awaitingReview()->count();
        $monthPosts = Post::published()->where('published_at', '>=', now()->startOfMonth())->count();

        $stats = [
            Stat::make('Nove prijave (Pridruži se)', $newApplications)
                ->description($newApplications ? 'Čekaju odgovor' : 'Sve prijave su obrađene')
                ->color($newApplications ? 'warning' : 'success')
                ->url(route('filament.admin.resources.membership-applications.index')),
            Stat::make('Čeka odobrenje', $review)
                ->description('Tekstovi i izveštaji od autora')
                ->color($review ? 'warning' : 'gray')
                ->url(route('filament.admin.resources.posts.index', ['tab' => 'review'])),
            Stat::make('Nepročitane poruke', $unread)
                ->description('Kontakt forma')
                ->color($unread ? 'warning' : 'gray')
                ->url(route('filament.admin.resources.contact-messages.index')),
            Stat::make('Objavljeno ovog meseca', $monthPosts)
                ->description('Cilj: 2 bloga i 2 izveštaja mesečno')
                ->color($monthPosts >= 2 ? 'success' : 'gray'),
            Stat::make('Newsletter', NewsletterSubscriber::active()->count())
                ->description('aktivnih pretplatnika')
                ->url(route('filament.admin.resources.newsletter-subscribers.index')),
        ];

        if (config('site.features.forum')) {
            $nextForum = Conference::published()->where('starts_at', '>=', now())->orderBy('starts_at')->first();
            $stats[] = Stat::make('Sledeći forum', $nextForum?->edition ?: ($nextForum ? $nextForum->starts_at->format('d.m.Y') : '—'))
                ->description($nextForum ? $nextForum->title : 'Nema najavljenog izdanja')
                ->url(route('filament.admin.resources.conferences.index'));
        }

        return $stats;
    }
}
