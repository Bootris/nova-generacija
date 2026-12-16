<?php

namespace Tests\Feature;

use App\Models\Campaign;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ImportCampaignSignaturesTest extends TestCase
{
    use RefreshDatabase;

    public function test_imports_a_fluent_forms_export_once_per_email(): void
    {
        $campaign = Campaign::create(['title' => 'Peticija', 'slug' => 'peticija', 'collect_signatures' => true, 'status' => 'published']);
        $campaign->signatures()->create(['first_name' => 'Već', 'last_name' => 'Potpisan', 'email' => 'vec@example.test']);

        $csv = tempnam(sys_get_temp_dir(), 'sig');
        file_put_contents($csv, "\xEF\xBB\xBF" . implode("\n", [
            'Ime,Prezime,Grad,Država,Imejl,Broj telefona,"Potpisujem zato što... (opciono)",Entry Date',
            'Ana,Anić,Niš,Srbija,Ana@Example.test,,Zato,2025-03-01 10:00:00',
            'Ana,Anić,Niš,Srbija,ana@example.test,,Duplikat,2025-03-01 10:05:00',
            'Već,Potpisan,Niš,Srbija,vec@example.test,,,2025-03-02 10:00:00',
            'Bez,Imejla,Niš,Srbija,nije-imejl,,,2025-03-03 10:00:00',
        ]));

        $this->artisan('campaign:import-signatures', ['file' => $csv, '--campaign' => 'peticija', '--dry-run' => true])
            ->expectsOutputToContain('Bilo bi uvezeno: 1')
            ->assertSuccessful();
        $this->assertSame(1, $campaign->signatures()->count());

        $this->artisan('campaign:import-signatures', ['file' => $csv, '--campaign' => 'peticija'])
            ->expectsOutputToContain('Uvezeno: 1. Već postoji: 2. Neispravnih redova: 1.')
            ->assertSuccessful();

        $ana = $campaign->signatures()->where('email', 'ana@example.test')->firstOrFail();
        $this->assertSame('Srbija', $ana->country);
        $this->assertSame('Zato', $ana->reason);
        $this->assertSame('wordpress', $ana->source);
        $this->assertSame('2025-03-01', $ana->created_at->toDateString());

        unlink($csv);
    }
}
