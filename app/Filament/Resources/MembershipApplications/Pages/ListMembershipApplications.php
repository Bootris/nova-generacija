<?php

namespace App\Filament\Resources\MembershipApplications\Pages;

use App\Filament\Resources\MembershipApplications\MembershipApplicationResource;
use App\Filament\Support\CsvExport;
use App\Models\MembershipApplication;
use Filament\Resources\Pages\ListRecords;

class ListMembershipApplications extends ListRecords
{
    protected static string $resource = MembershipApplicationResource::class;

    protected static ?string $title = 'Prijave: Pridruži se';

    protected function getHeaderActions(): array
    {
        return [
            CsvExport::action('prijave', fn () => MembershipApplication::query()->latest(), [
                'Ime i prezime' => 'full_name',
                'Imejl' => 'email',
                'Telefon' => 'phone',
                'Godine' => 'age',
                'Grad' => 'city',
                'Interesovanja' => fn ($r) => $r->interestLabels(),
                'Poruka' => 'message',
                'Status' => fn ($r) => MembershipApplication::STATUSES[$r->status] ?? $r->status,
                'Primljeno' => fn ($r) => $r->created_at->format('d.m.Y H:i'),
            ]),
        ];
    }
}
