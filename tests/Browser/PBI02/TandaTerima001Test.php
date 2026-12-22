<?php

namespace Tests\Browser\PBI02;

use App\Enums\OrganizerDocumentType;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Laravel\Dusk\Browser;
use Tests\Browser\Support\RecordsResult;
use Tests\DuskTestCase;

/**
 * FR-01 / PBI-02 - Tanda terima pengajuan verifikasi (Salsabila)
 */
class TandaTerima001Test extends DuskTestCase
{
    use RecordsResult;

    public function test_penyelenggara_melihat_tanda_terima_setelah_mengajukan(): void
    {
        $this->runCase(
            'PBI #2',
            'TC.TandaTerima.001',
            'Melihat tanda terima setelah mengajukan verifikasi akun',
            'Positive',
            function () {
                $organizer = User::factory()->create(['role' => User::ROLE_ORGANIZER]);

                $directory = sys_get_temp_dir().DIRECTORY_SEPARATOR.uniqid('pbi02-');
                mkdir($directory);
                $pdf = "%PDF-1.4\n1 0 obj\n<< /Type /Catalog >>\nendobj\n%%EOF";
                $jpg = base64_decode('/9j/4AAQSkZJRgABAQEASABIAAD/2wBDAP//////////////////////////////////////////////////////////////////////////////////////wgALCAABAAEBAREA/8QAFBABAAAAAAAAAAAAAAAAAAAAAP/aAAgBAQABPxA=');

                $files = [];
                foreach (OrganizerDocumentType::cases() as $type) {
                    $ext = $type === OrganizerDocumentType::IdentitasPerwakilan ? 'jpg' : 'pdf';
                    $files[$type->value] = $directory.DIRECTORY_SEPARATOR.$type->value.'.'.$ext;
                    file_put_contents($files[$type->value], $ext === 'jpg' ? $jpg : $pdf);
                }

                try {
                    $this->browse(function (Browser $browser) use ($organizer, $files) {
                        $browser->loginAs($organizer)
                            ->visit(route('organizer.documents.create'))
                            ->waitFor('@submit-upload')
                            ->type('institution_name', 'Yayasan Cendekia Nusantara')
                            ->type('representative_name', 'Dimas Prakoso');

                        foreach ($files as $type => $path) {
                            $browser->attach("documents[{$type}]", $path);
                        }

                        // Unggah 5 file butuh waktu: tunggu sampai pindah ke halaman status.
                        $browser->click('@submit-upload')
                            ->waitForLocation('/organizer/documents', 15)
                            ->waitFor('@lihat-tanda-terima')
                            ->click('@lihat-tanda-terima')
                            ->waitForLocation('/organizer/documents/receipt')
                            ->assertSeeIn('@nomor-pengajuan', 'VRF-')
                            ->assertSeeIn('@identitas-lembaga', 'Yayasan Cendekia Nusantara')
                            ->assertSeeIn('@identitas-lembaga', 'Dimas Prakoso')
                            ->assertSeeIn('@status-tanda-terima', 'Menunggu')
                            ->assertSeeIn('@daftar-dokumen', 'Akta Pendirian Lembaga')
                            ->assertSeeIn('@daftar-dokumen', 'identitas_perwakilan.jpg')
                            ->assertPresent('@tombol-print');

                        foreach (OrganizerDocumentType::cases() as $type) {
                            $browser->assertSeeIn("@dokumen-{$type->value}", $type->label());
                        }

                        $this->shot($browser, 'PBI02_TC.TandaTerima.001');
                    });
                } finally {
                    $paths = $organizer->organizerProfile()->first()?->documents()->pluck('path')->all() ?? [];
                    Storage::disk('local')->delete($paths);
                    $organizer->delete();

                    foreach ($files as $path) {
                        @unlink($path);
                    }
                    @rmdir($directory);
                }
            }
        );
    }
}