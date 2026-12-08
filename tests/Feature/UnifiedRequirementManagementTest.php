<?php

namespace Tests\Feature;

use App\Models\Beasiswa;
use App\Models\RegistrationPeriod;
use App\Models\RequiredDocument;
use App\Models\Scholarship;
use App\Models\ScholarshipRequirement;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UnifiedRequirementManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $organizer;
    private Scholarship $scholarship;

    protected function setUp(): void
    {
        parent::setUp();

        $this->organizer = User::factory()->create([
            'role' => User::ROLE_ORGANIZER,
        ]);

        $this->scholarship = Scholarship::create([
            'name'        => 'Beasiswa Cendekia Nusantara',
            'organizer'   => 'Yayasan Cendekia',
            'description' => 'Program beasiswa mahasiswa berprestasi.',
            'level'       => 'S1',
            'category'    => 'Prestasi',
            'status'      => 'published',
        ]);
    }

    public function test_non_organizer_cannot_access_unified_requirements_pages(): void
    {
        $student = User::factory()->create(['role' => User::ROLE_STUDENT]);
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($student)
            ->get(route('requirements.index'))
            ->assertForbidden();

        $this->actingAs($admin)
            ->get(route('requirements.edit', $this->scholarship->id))
            ->assertForbidden();
    }

    public function test_index_displays_unified_kelola_persyaratan_button_and_syncs_beasiswa(): void
    {
        Beasiswa::create([
            'nama'          => 'Beasiswa Riset Nasional',
            'penyelenggara' => 'BRIN',
            'jenjang'       => 'S1',
            'status'        => 'published',
        ]);

        $response = $this->actingAs($this->organizer)
            ->get(route('requirements.index'));

        $response->assertOk();
        $response->assertSee('Kelola Persyaratan Terpadu Beasiswa');
        $response->assertSee('Kelola Persyaratan');
        $response->assertSee('Beasiswa Riset Nasional');
        $this->assertDatabaseHas('scholarships', ['name' => 'Beasiswa Riset Nasional']);
    }

    public function test_unified_manage_page_renders_all_three_tabs_and_document_presets(): void
    {
        $response = $this->actingAs($this->organizer)
            ->get(route('requirements.edit', $this->scholarship->id));

        $response->assertOk();
        $response->assertSee('PBI-13 • Kelola Persyaratan Terpadu');
        $response->assertSee('1. Kriteria Akademik (IPK & Sem)', false);
        $response->assertSee('2. Dokumen Persyaratan');
        $response->assertSee('3. Periode & Batas Waktu', false);
        $response->assertSee('Transkrip Nilai Akademik');
    }

    public function test_organizer_can_update_academic_criteria_and_redirect_to_kriteria_tab(): void
    {
        $response = $this->actingAs($this->organizer)
            ->put(route('requirements.update', $this->scholarship->id), [
                'min_gpa'      => 3.45,
                'min_semester' => 4,
                'redirect_tab' => 'kriteria',
            ]);

        $response->assertRedirect(route('requirements.edit', [
            'id'  => $this->scholarship->id,
            'tab' => 'kriteria',
        ]));

        $this->assertDatabaseHas('scholarship_requirements', [
            'scholarship_id' => $this->scholarship->id,
            'min_gpa'        => 3.45,
            'min_semester'   => 4,
        ]);
    }

    public function test_organizer_can_add_toggle_and_delete_required_document_on_dokumen_tab(): void
    {
        $storeResponse = $this->actingAs($this->organizer)
            ->post(route('requirements.documents.store', $this->scholarship->id), [
                'document_name' => 'Transkrip Nilai Akademik',
                'description'   => 'Disahkan oleh fakultas.',
                'file_format'   => 'PDF',
                'is_mandatory'  => 1,
                'redirect_tab'  => 'dokumen',
            ]);

        $storeResponse->assertRedirect(route('requirements.edit', [
            'id'  => $this->scholarship->id,
            'tab' => 'dokumen',
        ]));

        $doc = RequiredDocument::where('scholarship_id', $this->scholarship->id)->firstOrFail();
        $this->assertSame('Transkrip Nilai Akademik', $doc->document_name);
        $this->assertTrue((bool) $doc->is_mandatory);

        // Duplikasi nama dokumen (case-insensitive) ditolak & kembali ke tab dokumen
        $duplicateResponse = $this->actingAs($this->organizer)
            ->post(route('requirements.documents.store', $this->scholarship->id), [
                'document_name' => 'transkrip nilai akademik',
                'file_format'   => 'PDF',
                'is_mandatory'  => 1,
                'redirect_tab'  => 'dokumen',
            ]);

        $duplicateResponse->assertRedirect(route('requirements.edit', [
            'id'  => $this->scholarship->id,
            'tab' => 'dokumen',
        ]));
        $duplicateResponse->assertSessionHasErrors('document_name');

        // Toggle wajib -> opsional
        $toggleResponse = $this->actingAs($this->organizer)
            ->patch(route('requirements.documents.toggle', [$this->scholarship->id, $doc->id]));

        $toggleResponse->assertRedirect(route('requirements.edit', [
            'id'  => $this->scholarship->id,
            'tab' => 'dokumen',
        ]));
        $this->assertFalse((bool) $doc->fresh()->is_mandatory);

        // Hapus dokumen
        $deleteResponse = $this->actingAs($this->organizer)
            ->delete(route('requirements.documents.destroy', [$this->scholarship->id, $doc->id]));

        $deleteResponse->assertRedirect(route('requirements.edit', [
            'id'  => $this->scholarship->id,
            'tab' => 'dokumen',
        ]));
        $this->assertDatabaseMissing('required_documents', ['id' => $doc->id]);
    }

    public function test_organizer_can_update_and_toggle_registration_period_on_periode_tab(): void
    {
        $openDate = now()->toDateString();
        $closeDate = now()->addDays(21)->toDateString();

        $updateResponse = $this->actingAs($this->organizer)
            ->put(route('requirements.period.update', $this->scholarship->id), [
                'open_date'    => $openDate,
                'close_date'   => $closeDate,
                'is_active'    => 1,
                'description'  => 'Gelombang 1 2026',
                'redirect_tab' => 'periode',
            ]);

        $updateResponse->assertRedirect(route('requirements.edit', [
            'id'  => $this->scholarship->id,
            'tab' => 'periode',
        ]));

        $period = RegistrationPeriod::where('scholarship_id', $this->scholarship->id)->firstOrFail();
        $this->assertTrue((bool) $period->is_active);
        $this->assertSame('Gelombang 1 2026', $period->description);

        $toggleResponse = $this->actingAs($this->organizer)
            ->patch(route('requirements.period.toggle', $this->scholarship->id));

        $toggleResponse->assertRedirect(route('requirements.edit', [
            'id'  => $this->scholarship->id,
            'tab' => 'periode',
        ]));
        $this->assertFalse((bool) $period->fresh()->is_active);
    }

    public function test_legacy_documents_and_period_routes_redirect_to_unified_tabs(): void
    {
        $this->actingAs($this->organizer)
            ->get(route('requirements.documents', $this->scholarship->id))
            ->assertRedirect(route('requirements.edit', [
                'id'  => $this->scholarship->id,
                'tab' => 'dokumen',
            ]));

        $this->actingAs($this->organizer)
            ->get(route('requirements.period', $this->scholarship->id))
            ->assertRedirect(route('requirements.edit', [
                'id'  => $this->scholarship->id,
                'tab' => 'periode',
            ]));
    }
}
