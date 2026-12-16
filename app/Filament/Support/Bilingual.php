<?php

namespace App\Filament\Support;

use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;

/**
 * "Srpski | English" tabs for translatable fields. The callback builds the
 * fields for one language: it receives the column suffix ('' or '_en') and
 * whether this is the primary (required) language.
 *
 *   Bilingual::tabs(fn (string $s, bool $primary) => [
 *       TextInput::make("title{$s}")->required($primary),
 *   ])
 */
class Bilingual
{
    public static function tabs(callable $fields, ?string $label = null): Tabs
    {
        $english = $fields('_en', false);
        $probe = ($english[0] ?? null)?->getName() ?? 'title_en';

        return Tabs::make($label ?? 'Jezik')
            ->contained(false)
            ->tabs([
                Tab::make('Srpski')
                    ->icon('heroicon-o-language')
                    ->schema($fields('', true)),
                Tab::make('English')
                    ->icon('heroicon-o-globe-europe-africa')
                    ->badge(fn ($record) => $record && blank($record->{$probe}) ? 'nije prevedeno' : null)
                    ->badgeColor('gray')
                    ->schema($english),
            ]);
    }

    /** Helper text that explains the English fallback once per form. */
    public static function englishHint(): string
    {
        return 'Ako je prazno, na engleskoj verziji sajta prikazuje se srpski tekst.';
    }
}
