<?php

namespace App\Filament\Resources\NewsletterSubscribers\Pages;

use App\Filament\Resources\NewsletterSubscribers\NewsletterSubscriberResource;
use App\Filament\Support\CsvExport;
use App\Models\NewsletterSubscriber;
use Filament\Resources\Pages\ListRecords;

class ListNewsletterSubscribers extends ListRecords
{
    protected static string $resource = NewsletterSubscriberResource::class;

    public function getSubheading(): ?string
    {
        return 'Aktivni pretplatnici se izvoze u CSV i uvoze u MailerLite ili Brevo.';
    }

    protected function getHeaderActions(): array
    {
        return [
            CsvExport::action('newsletter', fn () => NewsletterSubscriber::active()->oldest(), [
                'email' => 'email',
                'language' => 'locale',
                'subscribed_at' => fn ($r) => $r->created_at->format('Y-m-d'),
            ]),
        ];
    }
}
