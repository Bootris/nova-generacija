<?php

namespace App\Filament\Resources\MediaMentions;

use App\Filament\Concerns\EditorsOnly;
use App\Filament\Resources\MediaMentions\Pages\ManageMediaMentions;
use App\Filament\Resources\MediaMentions\Schemas\MediaMentionForm;
use App\Filament\Resources\MediaMentions\Tables\MediaMentionsTable;
use App\Models\MediaMention;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

/** Small records edited in a modal on one page. */
class MediaMentionResource extends Resource
{
    use EditorsOnly;

    protected static ?string $model = MediaMention::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedNewspaper;

    protected static string|\UnitEnum|null $navigationGroup = 'O nama';

    protected static ?int $navigationSort = 12;

    protected static ?string $navigationLabel = 'U medijima';

    protected static ?string $modelLabel = 'medijski link';

    protected static ?string $pluralModelLabel = 'u medijima';

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return MediaMentionForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MediaMentionsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageMediaMentions::route('/'),
        ];
    }
}
