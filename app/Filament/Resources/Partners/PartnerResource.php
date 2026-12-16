<?php

namespace App\Filament\Resources\Partners;

use App\Filament\Concerns\EditorsOnly;
use App\Filament\Resources\Partners\Pages\ManagePartners;
use App\Filament\Resources\Partners\Schemas\PartnerForm;
use App\Filament\Resources\Partners\Tables\PartnersTable;
use App\Models\Partner;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

/** Small records edited in a modal on one page. */
class PartnerResource extends Resource
{
    use EditorsOnly;

    protected static ?string $model = Partner::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBuildingLibrary;

    protected static string|\UnitEnum|null $navigationGroup = 'O nama';

    protected static ?int $navigationSort = 11;

    protected static ?string $navigationLabel = 'Partneri';

    protected static ?string $modelLabel = 'partner';

    protected static ?string $pluralModelLabel = 'partneri';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return PartnerForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PartnersTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManagePartners::route('/'),
        ];
    }
}
