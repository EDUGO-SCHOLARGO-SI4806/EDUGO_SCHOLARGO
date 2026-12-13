<?php

namespace Tests\Feature;

use App\Models\ApplicationDocument;
use App\Models\Scholarship;
use App\Models\ScholarshipApplication;
use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApplicantListTest extends TestCase
{
    use RefreshDatabase;

    private User $organizer;
    private Scholarship $scholarshipA;
    private Scholarship $scholarshipB;

    protected function setUp(): void
    {
        parent::setUp();

        $this->organizer = User::factory()->create(['role' => User::ROLE_ORGANIZER]);

        $this->scholarshipA = Scholarship::create([
            'name'      => 'Beasiswa Alpha Nusantara',
            'organizer' => 'Yayasan Alpha',
            'level'     => 'S1',
            'status'    => 'published',
        ]);

        $this->scholarshipB = Scholarship::create([
            'name'      => 'Beasiswa Beta Riset',
            'organizer' => 'Yayasan Beta',
            'level'     => 'S1',
            'status'    => 'published',
        ]);
    }

    private function makeApplicant(string $name, Scholarship $scholarship, string $status, float $ipk = 3.5): ScholarshipApplication
    {
        $student = User::factory()->create(['name' => $name, 'role' => User::ROLE_STUDENT]);

        StudentProfile::create([
            'user_id'       => $student->id,
            'nim'           => 'NIM' . $student->id,
            'ipk'           => $ipk,
            'semester'      => 5,
            'program_studi' => 'Sistem Informasi',
            'kampus'        => 'Telkom University',
        ]);

        return ScholarshipApplication::create([
            'scholarship_id' => $scholarship->id,
            'user_id'        => $student->id,
            'status'         => $status,
            'submitted_at'   => now(),
        ]);
    }

    public function test_only_organizer_can_open_applicant_list(): void
    {
        $student = User::factory()->create(['role' => User::ROLE_STUDENT]);
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->get(route('applicants.index'))->assertRedirect();
        $this->actingAs($student)->get(route('applicants.index'))->assertForbidden();
        $this->actingAs($admin)->get(route('applicants.index'))->assertForbidden();
        $this->actingAs($this->organizer)->get(route('applicants.index'))->assertOk();
    }

    public function test_lists_submitted_applicants_and_hides_drafts(): void
    {
        $this->makeApplicant('Nadia Pendaftar', $this->scholarshipA, ScholarshipApplication::STATUS_SUBMITTED);
        $this->makeApplicant('Budi Masih Draft', $this->scholarshipA, ScholarshipApplication::STATUS_DRAFT);

        $response = $this->actingAs($this->organizer)->get(route('applicants.index'));

        $response->assertOk();
        $response->assertSee('Nadia Pendaftar');
        $response->assertDontSee('Budi Masih Draft');
        $response->assertSee('Menunggu Verifikasi');
    }

    public function test_can_filter_applicants_by_scholarship(): void
    {
        $this->makeApplicant('Pelamar Alpha', $this->scholarshipA, ScholarshipApplication::STATUS_SUBMITTED);
        $this->makeApplicant('Pelamar Beta', $this->scholarshipB, ScholarshipApplication::STATUS_VERIFIED);

        $response = $this->actingAs($this->organizer)
            ->get(route('applicants.index', ['scholarship_id' => $this->scholarshipA->id]));

        $response->assertOk();
        $response->assertSee('Pelamar Alpha');
        $response->assertDontSee('Pelamar Beta');
    }

    public function test_status_summary_counts_are_correct(): void
    {
        $this->makeApplicant('A1', $this->scholarshipA, ScholarshipApplication::STATUS_SUBMITTED);
        $this->makeApplicant('A2', $this->scholarshipA, ScholarshipApplication::STATUS_SUBMITTED);
        $this->makeApplicant('A3', $this->scholarshipA, ScholarshipApplication::STATUS_PASSED);
        $this->makeApplicant('A4', $this->scholarshipA, ScholarshipApplication::STATUS_FAILED);
        $this->makeApplicant('A5', $this->scholarshipA, ScholarshipApplication::STATUS_DRAFT);

        $response = $this->actingAs($this->organizer)->get(route('applicants.index'));

        $response->assertOk();
        $counts = $response->viewData('statusCounts');

        $this->assertSame(4, $counts['total']);
        $this->assertSame(2, $counts['submitted']);
        $this->assertSame(1, $counts['passed']);
        $this->assertSame(1, $counts['failed']);
        $this->assertSame(0, $counts['verified']);
    }

    public function test_shows_document_count_and_empty_state(): void
    {
        $empty = $this->actingAs($this->organizer)->get(route('applicants.index'));
        $empty->assertOk();
        $empty->assertSee('Belum ada mahasiswa yang mengirim pendaftaran');

        $application = $this->makeApplicant('Dokumen Lengkap', $this->scholarshipA, ScholarshipApplication::STATUS_SUBMITTED);
        foreach (['Transkrip Nilai', 'KTP'] as $docName) {
            ApplicationDocument::create([
                'scholarship_application_id' => $application->id,
                'document_name'              => $docName,
                'file_path'                  => 'applications/test/' . $docName . '.pdf',
                'verification_status'        => $docName === 'KTP'
                    ? ApplicationDocument::VERIFICATION_VALID
                    : ApplicationDocument::VERIFICATION_PENDING,
            ]);
        }

        $filled = $this->actingAs($this->organizer)->get(route('applicants.index'));
        $filled->assertOk();
        $filled->assertSee('2 Berkas');
        $filled->assertSee('1 valid');
        $filled->assertSee('Lihat Detail');
    }

    public function test_organizer_can_view_applicant_detail_and_preview_document(): void
    {
        $application = $this->makeApplicant('Aulia Detail', $this->scholarshipA, ScholarshipApplication::STATUS_SUBMITTED, 3.85);
        $doc = ApplicationDocument::create([
            'scholarship_application_id' => $application->id,
            'document_name'              => 'Transkrip Nilai Akademik',
            'file_path'                  => 'applications/test/transkrip.pdf',
            'original_name'              => 'transkrip_aulia.pdf',
            'verification_status'        => ApplicationDocument::VERIFICATION_PENDING,
        ]);

        $showRes = $this->actingAs($this->organizer)
            ->get(route('applicants.show', $application->id));
        $showRes->assertOk();
        $showRes->assertSee('Aulia Detail');
        $showRes->assertSee('3.85');
        $showRes->assertSee('Transkrip Nilai Akademik');
        $showRes->assertSee('Lihat Berkas');

        $previewRes = $this->actingAs($this->organizer)
            ->get(route('applicants.documents.preview', [$application->id, $doc->id]));
        $previewRes->assertOk();
        $previewRes->assertSee('ScholarGO · PRATINJAU DOKUMEN');
        $previewRes->assertSee('Transkrip Nilai Akademik');
    }

    public function test_draft_application_cannot_be_viewed_on_detail_or_preview(): void
    {
        $draftApp = $this->makeApplicant('Budi Draft', $this->scholarshipA, ScholarshipApplication::STATUS_DRAFT);
        $doc = ApplicationDocument::create([
            'scholarship_application_id' => $draftApp->id,
            'document_name'              => 'KTP',
            'file_path'                  => 'applications/test/ktp.pdf',
            'verification_status'        => ApplicationDocument::VERIFICATION_PENDING,
        ]);

        $this->actingAs($this->organizer)
            ->get(route('applicants.show', $draftApp->id))
            ->assertNotFound();

        $this->actingAs($this->organizer)
            ->get(route('applicants.documents.preview', [$draftApp->id, $doc->id]))
            ->assertNotFound();
    }
}
