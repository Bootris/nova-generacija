<?php

namespace App\Filament\Support;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;

/**
 * Image fields with the site-wide rules: photos are shrunk in the browser
 * before upload (max 1920 px wide, never upscaled) and every image gets an
 * alt text for screen readers and Google.
 */
class Images
{
    public static function upload(string $name, string $directory, string $label = 'Fotografija'): FileUpload
    {
        return FileUpload::make($name)
            ->label($label)
            ->image()
            ->disk('public')
            ->directory($directory)
            ->imageEditor()
            ->automaticallyResizeImagesMode('contain')
            ->automaticallyResizeImagesToWidth('1920')
            ->automaticallyResizeImagesToHeight('1920')
            ->imageResizeUpscale(false)
            ->maxSize(8192);
    }

    public static function gallery(string $name, string $directory, string $label = 'Galerija'): FileUpload
    {
        return static::upload($name, $directory, $label)
            ->multiple()
            ->reorderable()
            ->appendFiles()
            ->panelLayout('grid')
            ->maxFiles(30)
            ->helperText('Do 30 fotografija; prevuci da promeniš redosled. Fotografije se automatski smanjuju.');
    }

    public static function alt(string $name = 'image_alt'): TextInput
    {
        return TextInput::make($name)
            ->label('Opis fotografije (alt tekst)')
            ->maxLength(255)
            ->helperText('Šta je na slici, jednom rečenicom. Čitaju ga čitači ekrana i Google.');
    }
}
