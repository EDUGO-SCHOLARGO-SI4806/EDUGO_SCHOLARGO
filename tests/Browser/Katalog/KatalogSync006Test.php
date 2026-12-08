<?php

namespace Tests\Browser\Katalog;

use App\Models\Beasiswa;
use App\Models\RegistrationPeriod;
use App\Models\RequiredDocument;
use App\Models\Scholarship;
use App\Models\ScholarshipRequirement;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class KatalogSync006Test extends DuskTestCase
{
    public function testForceDeleteRemovesCatalogPosterMirrorAndRelations(): void
    {
        $organizer = User::factory()->create([
            'name' => 'DUSK Organizer 006',
            'email' => 'dusk.org006@example.com',
            'role' => User::ROLE_ORGANIZER,
        ]);

        $posterPath = 'posters/dusk_poster_006.jpg';
        Storage::disk('public')->put($posterPath, 'dummy-poster-content');

        $nama = 'DUSK Beasiswa ForceDelete 006';
        $beasiswa = Beasiswa::factory()->published()->create([
            'nama' => $nama,
            'penyelenggara' => 'DUSK Lembaga 006',
            'jenjang' => 'S1',
            'poster' => $posterPath,
            'tanggal_tutup' => now()->addDays(20)->format('Y-m-d'),
        ]);

        ScholarshipRequirement::create([
            'scholarship_id' => $beasiswa->id,
            'min_gpa' => 3.20,
            'min_semester' => 2,
        ]);
        RequiredDocument::create([
            'scholarship_id' => $beasiswa->id,
            'document_name' => 'DUSK Transkrip 006',
            'file_format' => 'PDF',
            'is_mandatory' => true,
        ]);
        RegistrationPeriod::create([
            'scholarship_id' => $beasiswa->id,
            'open_date' => now()->subDay()->toDateString(),
            'close_date' => now()->addDays(20)->toDateString(),
            'is_active' => true,
        ]);

        $beasiswa->delete();

        try {
            $this->browse(function (Browser $browser) use ($organizer, $beasiswa, $nama) {
                $browser->loginAs($organizer)
                    ->visit('/admin/scholarships/trashed')
                    ->assertSee($nama)
                    ->click('form[action$="/admin/scholarships/' . $beasiswa->id . '/force-delete"] button[type="submit"]')
                    ->waitForDialog()
                    ->acceptDialog()
                    ->waitForText('telah dihapus permanen dari sistem', 10)
                    ->visit('/beasiswa?q=DUSK+Beasiswa+ForceDelete+006')
                    ->assertDontSee($nama);
            });

            $this->assertDatabaseMissing('beasiswas', ['id' => $beasiswa->id]);
            $this->assertDatabaseMissing('scholarships', ['id' => $beasiswa->id]);
            $this->assertDatabaseMissing('scholarship_requirements', ['scholarship_id' => $beasiswa->id]);
            $this->assertDatabaseMissing('required_documents', ['scholarship_id' => $beasiswa->id]);
            $this->assertDatabaseMissing('registration_periods', ['scholarship_id' => $beasiswa->id]);
            $this->assertFalse(Storage::disk('public')->exists($posterPath));
        } finally {
            Storage::disk('public')->delete($posterPath);
            Beasiswa::withTrashed()->where('id', $beasiswa->id)->forceDelete();
            Scholarship::where('id', $beasiswa->id)->delete();
            $organizer->delete();
        }
    }
}
