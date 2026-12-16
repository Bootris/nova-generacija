<?php

namespace App\Filament\Resources\Conferences;

use App\Filament\Concerns\EditorsOnly;
use App\Filament\Resources\Conferences\Pages\CreateConference;
use App\Filament\Resources\Conferences\Pages\EditConference;
use App\Filament\Resources\Conferences\Pages\ListConferences;
use App\Filament\Resources\Conferences\Schemas\ConferenceForm;
use App\Filament\Resources\Conferences\Tables\ConferencesTable;
use App\Models\Conference;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ConferenceResource extends Resource
{
    use EditorsOnly;

    protected static ?string $model = Conference::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedMicrophone;

    protected static string|\UnitEnum|null $navigationGroup = 'Sadržaj';

    protected static ?int $navigationSort = 4;

    protected static ?string $navigationLabel = 'Forum (konferencije)';

    /** Hidden while the Forum is switched off (FEATURE_FORUM); the data stays. */
    public static function canViewAny(): bool
    {
        return config('site.features.forum') && (auth()->user()?->canPublish() ?? false);
    }

    protected static ?string $modelLabel = 'izdanje foruma';

    protected static ?string $pluralModelLabel = 'izdanja foruma';

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return ConferenceForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ConferencesTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListConferences::route('/'),
            'create' => CreateConference::route('/create'),
            'edit' => EditConference::route('/{record}/edit'),
        ];
    }
}
