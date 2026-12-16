<?php

namespace App\Filament\Resources\CampaignSignatures;

use App\Filament\Concerns\EditorsOnly;
use App\Filament\Resources\CampaignSignatures\Pages\ListCampaignSignatures;
use App\Filament\Resources\CampaignSignatures\Tables\CampaignSignaturesTable;
use App\Models\CampaignSignature;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

/** Petition signatures — personal data of citizens: view, export, delete. */
class CampaignSignatureResource extends Resource
{
    use EditorsOnly;

    protected static ?string $model = CampaignSignature::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPencil;

    protected static string|\UnitEnum|null $navigationGroup = 'Prijave';

    protected static ?int $navigationSort = 2;

    protected static ?string $navigationLabel = 'Potpisi peticija';

    protected static ?string $modelLabel = 'potpis';

    protected static ?string $pluralModelLabel = 'potpisi';

    public static function canCreate(): bool
    {
        return false;
    }

    public static function table(Table $table): Table
    {
        return CampaignSignaturesTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCampaignSignatures::route('/'),
        ];
    }
}
