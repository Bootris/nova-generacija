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

    /**
     * A short looping video that can stand in for a photo. MP4/WebM only:
     * those are the formats every browser plays without a plugin.
     */
    public static function video(string $name, string $directory, string $label = 'Video umesto fotografije (opciono)'): FileUpload
    {
        return FileUpload::make($name)
            ->label($label)
            ->disk('public')
            ->directory($directory)
            ->acceptedFileTypes(['video/mp4', 'video/webm'])
            ->maxSize((int) config('site.video_max_kb'))
            ->helperText('MP4 ili WebM, do ' . intdiv((int) config('site.video_max_kb'), 1024) . ' MB. Kratak snimak (10–30 sekundi) izgleda najbolje. Fotografija i dalje služi kao slika dok se video učitava i za deljenje na mrežama.');
    }

    public static function alt(string $name = 'image_alt'): TextInput
    {
        return TextInput::make($name)
            ->label('Opis fotografije (alt tekst)')
            ->maxLength(255)
            ->helperText('Šta je na slici, jednom rečenicom. Čitaju ga čitači ekrana i Google.');
    }
}
