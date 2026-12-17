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
            // Texts and activity reports together: an author writes both.
            $mine = fn (string $status) => Post::where('user_id', $user->id)->where('status', $status)->count()
                + Activity::where('user_id', $user->id)->where('status', $status)->count();

            return [
                Stat::make('Moji nacrti', $mine(Post::STATUS_DRAFT))
                    ->description('Tekstovi i izveštaji na kojima radiš')
                    ->url(route('filament.admin.resources.posts.index')),
                Stat::make('Poslato uredniku', $mine(Post::STATUS_REVIEW))
                    ->description('Čeka odobrenje')
                    ->color('warning'),
                Stat::make('Objavljeno', $mine(Post::STATUS_PUBLISHED))
                    ->description('Tekstovi i izveštaji')
                    ->color('success'),
            ];
        }

        $newApplications = MembershipApplication::where('status', 'new')->count();
        $unread = ContactMessage::whereNull('read_at')->count();
        $review = Post::awaitingReview()->count() + Activity::awaitingReview()->count();
        $monthPosts = Post::published()->where('published_at', '>=', now()->startOfMonth())->count();
        // Activities have no publish date: count published reports of this month's activities.
        $monthReports = Activity::published()->where('happened_on', '>=', now()->startOfMonth()->toDateString())->count();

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
            Stat::make('Objavljeno ovog meseca', "{$monthPosts} + {$monthReports}")
                ->description("Tekstova: {$monthPosts}, izveštaja: {$monthReports}. Cilj: 2 + 2 mesečno")
                ->color($monthPosts >= 2 && $monthReports >= 2 ? 'success' : 'gray'),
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
