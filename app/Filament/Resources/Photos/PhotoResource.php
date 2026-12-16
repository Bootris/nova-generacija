<?php

namespace App\Filament\Resources\Photos;

use App\Filament\Concerns\EditorsOnly;
use App\Filament\Resources\Photos\Pages\ManagePhotos;
use App\Filament\Resources\Photos\Schemas\PhotoForm;
use App\Filament\Resources\Photos\Tables\PhotosTable;
use App\Models\Photo;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

/** Small records edited in a modal on one page. */
class PhotoResource extends Resource
{
    use EditorsOnly;

    protected static ?string $model = Photo::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPhoto;

    protected static string|\UnitEnum|null $navigationGroup = 'O nama';

    protected static ?int $navigationSort = 13;

    protected static ?string $navigationLabel = 'Fotografije (početna)';

    protected static ?string $modelLabel = 'fotografija';

    protected static ?string $pluralModelLabel = 'fotografije';

    protected static ?string $recordTitleAttribute = 'alt';

    public static function form(Schema $schema): Schema
    {
        return PhotoForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PhotosTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManagePhotos::route('/'),
        ];
    }
}
