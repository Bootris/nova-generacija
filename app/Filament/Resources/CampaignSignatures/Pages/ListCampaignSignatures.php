<?php

namespace App\Filament\Resources\CampaignSignatures\Pages;

use App\Filament\Resources\CampaignSignatures\CampaignSignatureResource;
use App\Filament\Support\CsvExport;
use App\Models\CampaignSignature;
use Filament\Resources\Pages\ListRecords;

class ListCampaignSignatures extends ListRecords
{
    protected static string $resource = CampaignSignatureResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CsvExport::action('potpisi', fn () => CampaignSignature::query()->with('campaign')->oldest(), [
                'Kampanja' => 'campaign.title',
                'Ime' => 'first_name',
                'Prezime' => 'last_name',
                'Grad' => 'city',
                'Država' => 'country',
                'Imejl' => 'email',
                'Telefon' => 'phone',
                'Potpisujem zato što' => 'reason',
                'Izvor' => 'source',
                'Potpisano' => fn ($r) => $r->created_at->format('d.m.Y H:i'),
            ]),
        ];
    }
}
