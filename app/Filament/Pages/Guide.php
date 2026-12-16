<?php

namespace App\Filament\Pages;

use BackedEnum;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;
use League\CommonMark\Extension\HeadingPermalink\HeadingPermalinkExtension;
use League\CommonMark\Extension\TableOfContents\TableOfContentsExtension;

/**
 * The admin user guide, for every role. The text lives in docs/UPUTSTVO.md so
 * it is edited in one place and also readable on GitHub.
 */
class Guide extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedQuestionMarkCircle;

    protected static ?string $navigationLabel = 'Uputstvo';

    protected static ?string $title = 'Uputstvo za admin panel';

    protected static ?string $slug = 'uputstvo';

    protected static ?int $navigationSort = 99;

    protected string $view = 'filament.pages.guide';

    public function guideHtml(): HtmlString
    {
        $markdown = (string) file_get_contents(base_path('docs/UPUTSTVO.md'));

        // The page already shows the title.
        $markdown = preg_replace('/\A# .*\R/u', '', $markdown);

        return new HtmlString(Str::markdown($markdown, [
            'html_input' => 'strip',
            'allow_unsafe_links' => false,
            'heading_permalink' => ['symbol' => '', 'id_prefix' => '', 'fragment_prefix' => '', 'min_heading_level' => 2, 'max_heading_level' => 3],
            'table_of_contents' => ['position' => 'placeholder', 'placeholder' => '[[_TOC_]]', 'min_heading_level' => 2, 'max_heading_level' => 2],
        ], [
            new HeadingPermalinkExtension,
            new TableOfContentsExtension,
        ]));
    }
}
