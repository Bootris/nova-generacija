<?php

namespace App\Filament\Support;

use Filament\Actions\Action;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Builder;

/**
 * "Preuzmi CSV" header action — a plain download (UTF-8 with BOM so Excel
 * shows č/ć/š/ž/đ correctly), no queues or extra tables needed.
 *
 * @param  callable(): Builder  $query
 * @param  array<string, callable|string>  $columns  heading => attribute or fn ($record)
 */
class CsvExport
{
    public static function action(string $filename, callable $query, array $columns): Action
    {
        return Action::make('export_csv')
            ->label('Preuzmi CSV')
            ->icon(Heroicon::OutlinedArrowDownTray)
            ->color('gray')
            ->action(function () use ($filename, $query, $columns) {
                return response()->streamDownload(function () use ($query, $columns) {
                    $out = fopen('php://output', 'w');
                    fwrite($out, "\xEF\xBB\xBF");
                    fputcsv($out, array_keys($columns));

                    $query()->chunk(500, function ($records) use ($out, $columns) {
                        foreach ($records as $record) {
                            fputcsv($out, array_map(
                                fn ($column) => is_callable($column) ? $column($record) : data_get($record, $column),
                                array_values($columns),
                            ));
                        }
                    });

                    fclose($out);
                }, $filename . '-' . now()->format('Y-m-d') . '.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
            });
    }
}
