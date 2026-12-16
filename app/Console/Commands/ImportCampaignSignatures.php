<?php

namespace App\Console\Commands;

use App\Models\Campaign;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * One-off migration of petition signatures exported from the old WordPress
 * site (Fluent Forms → Entries → Export → CSV). Columns are matched by header
 * name, in Serbian or English; an email already on the petition is skipped.
 */
class ImportCampaignSignatures extends Command
{
    protected $signature = 'campaign:import-signatures
        {file : CSV export from Fluent Forms}
        {--campaign=zahtevamo-vanredne-izbore-u-nisu : Slug of the campaign to attach the signatures to}
        {--dry-run : Only report what would be imported}';

    protected $description = 'Import petition signatures from the old site (CSV)';

    /** Normalized header → column. The first matching header wins. */
    private const COLUMNS = [
        'first_name' => ['ime', 'first name', 'first_name', 'names first name'],
        'last_name' => ['prezime', 'last name', 'last_name', 'names last name'],
        'city' => ['grad', 'city'],
        'country' => ['drzava', 'country'],
        'email' => ['imejl', 'email', 'e mail', 'email adresa'],
        'phone' => ['broj telefona', 'telefon', 'phone'],
        'reason' => ['potpisujem zato sto', 'potpisujem zato sto opciono', 'reason', 'message'],
        'created_at' => ['entry date', 'datum', 'created at', 'submitted at', 'date'],
    ];

    public function handle(): int
    {
        $campaign = Campaign::where('slug', $this->option('campaign'))->first();
        if (! $campaign) {
            $this->error('Kampanja "' . $this->option('campaign') . '" ne postoji.');

            return self::FAILURE;
        }

        $handle = @fopen($this->argument('file'), 'r');
        if (! $handle) {
            $this->error('Ne mogu da otvorim fajl: ' . $this->argument('file'));

            return self::FAILURE;
        }

        $headers = fgetcsv($handle) ?: [];
        $map = $this->mapHeaders($headers);

        foreach (['first_name', 'last_name', 'email'] as $required) {
            if (! isset($map[$required])) {
                $this->error("U CSV-u nedostaje kolona za \"{$required}\". Zaglavlja: " . implode(', ', $headers));
                fclose($handle);

                return self::FAILURE;
            }
        }

        $existing = $campaign->signatures()->pluck('email')->map(fn ($e) => mb_strtolower($e))->flip();
        $imported = $skipped = $invalid = 0;

        while (($row = fgetcsv($handle)) !== false) {
            $data = [];
            foreach ($map as $column => $index) {
                $data[$column] = isset($row[$index]) ? trim($row[$index]) : null;
            }

            $email = mb_strtolower((string) $data['email']);
            if (! filter_var($email, FILTER_VALIDATE_EMAIL) || blank($data['first_name']) || blank($data['last_name'])) {
                $invalid++;

                continue;
            }
            if ($existing->has($email)) {
                $skipped++;

                continue;
            }

            $existing[$email] = true;
            $imported++;

            if ($this->option('dry-run')) {
                continue;
            }

            $signature = $campaign->signatures()->make([
                'first_name' => Str::limit($data['first_name'], 100, ''),
                'last_name' => Str::limit($data['last_name'], 100, ''),
                'city' => $data['city'] ?? null ?: null,
                'country' => $data['country'] ?? null ?: null,
                'email' => $email,
                'phone' => $data['phone'] ?? null ?: null,
                'reason' => $data['reason'] ?? null ?: null,
            ]);
            $signature->source = 'wordpress';
            if ($date = $this->parseDate($data['created_at'] ?? null)) {
                $signature->created_at = $date;
                $signature->updated_at = $date;
            }
            $signature->save();
        }

        fclose($handle);

        $prefix = $this->option('dry-run') ? '[dry-run] Bilo bi uvezeno' : 'Uvezeno';
        $this->info("{$prefix}: {$imported}. Već postoji: {$skipped}. Neispravnih redova: {$invalid}.");

        return self::SUCCESS;
    }

    /** @return array<string, int> */
    private function mapHeaders(array $headers): array
    {
        $normalized = array_map(
            fn ($h) => trim(preg_replace('/[^a-z0-9]+/', ' ', Str::lower(Str::ascii(preg_replace('/^\xEF\xBB\xBF/', '', (string) $h))))),
            $headers,
        );

        $map = [];
        foreach (self::COLUMNS as $column => $aliases) {
            foreach ($aliases as $alias) {
                $index = array_search($alias, $normalized, true);
                if ($index !== false) {
                    $map[$column] = $index;
                    break;
                }
            }
        }

        return $map;
    }

    private function parseDate(?string $value): ?Carbon
    {
        if (blank($value)) {
            return null;
        }

        try {
            return Carbon::parse($value);
        } catch (\Throwable) {
            return null;
        }
    }
}
