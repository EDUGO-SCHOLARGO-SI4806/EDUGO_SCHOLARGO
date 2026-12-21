<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Scholarship;
use App\Models\ScholarshipApplication;
use App\Models\StudentProfile;
use App\Models\User;
use App\Services\EligibilityService;
use App\Services\ApplicationReceiptPdf;
use App\Services\PendaftaranDokumenService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Illuminate\Http\Response;

class ScholarshipApplicationController extends Controller
{
    public function receipt(Request $request, Scholarship $scholarship, ApplicationReceiptPdf $pdf): Response
    {
        $user = $this->student($request);
        $application = ScholarshipApplication::with('scholarship')
            ->where('user_id', $user->id)
            ->where('scholarship_id', $scholarship->id)
            ->where('status', ScholarshipApplication::STATUS_SUBMITTED)
            ->whereNotNull('submitted_at')
            ->firstOrFail();

        $filename = 'bukti-pendaftaran-SG-' . str_pad((string) $application->id, 6, '0', STR_PAD_LEFT) . '.pdf';

        return response($pdf->generate($application), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control' => 'private, no-store',
        ]);

class ScholarshipApplicationController extends Controller
{
    /**
     * Langkah 2-3 pendaftaran dikerjakan di FR-09 (Salsabila):
     * 2 Dokumen wajib -> 3 Lampiran prestasi (opsional).
     * Formulir + dokumen dikirim bersamaan di langkah 4 (submit).
     */
    public function __construct(private PendaftaranDokumenService $pendaftaranDokumen)
    {
    }

    public function create(Request $request, Scholarship $scholarship, EligibilityService $eligibility): View|RedirectResponse
    {
        $user = $this->student($request);
        $this->loadApplicationRelations($scholarship);

        $application = ScholarshipApplication::where('user_id', $user->id)
            ->where('scholarship_id', $scholarship->id)->first();

        if ($application?->status === ScholarshipApplication::STATUS_SUBMITTED) {
            return redirect()->route('student.scholarships.show', $scholarship)
                ->with('application_status', 'Kamu sudah mengirim pendaftaran untuk beasiswa ini.');
        }

        // Existing drafts remain editable after the registration window closes.
        if (! $application && ($redirect = $this->applicationGate($user, $scholarship, $eligibility))) {
            return $redirect;
        }

        $profile = $user->studentProfile ?? new StudentProfile();
        $values = array_merge($profile->only([
            'nim', 'kampus', 'program_studi', 'jenjang', 'phone', 'tanggal_lahir', 'alamat',
        ]), $application?->applicant_data ?? [], $request->session()->get($this->reviewSessionKey($scholarship), []));
        $birthDate = $values['tanggal_lahir'] ?? null;
        $values['tanggal_lahir'] = $birthDate instanceof \DateTimeInterface
            ? $birthDate->format('Y-m-d')
            : (string) $birthDate;

        $isRegistrationOpen = $this->registrationIsOpen($scholarship);

        return view('student.applications.create', compact('scholarship', 'profile', 'values', 'isRegistrationOpen'));
    }

    public function drafts(Request $request): View
    {
        $user = $this->student($request);
        $applications = ScholarshipApplication::with('scholarship')
            ->where('user_id', $user->id)
            ->where('status', ScholarshipApplication::STATUS_DRAFT)
            ->latest('updated_at')
            ->paginate(12);

        return view('student.applications.drafts', compact('applications'));
    }

    public function saveDraft(Request $request, Scholarship $scholarship): RedirectResponse
    {
        $user = $this->student($request);
        $this->loadApplicationRelations($scholarship);

        if ($this->alreadySubmitted($user, $scholarship)) {
            return redirect()->route('student.scholarships.show', $scholarship)
                ->with('application_status', 'Pendaftaran untuk beasiswa ini sudah dikirim.');
        }

        $data = $this->validateDraft($request);
        $applicant = $this->applicantSnapshot($user, $user->studentProfile, $data);

        $saved = DB::transaction(function () use ($user, $scholarship, $applicant): bool {
            $application = ScholarshipApplication::firstOrNew([
                'user_id' => $user->id,
                'scholarship_id' => $scholarship->id,
            ]);

            if ($application->status === ScholarshipApplication::STATUS_SUBMITTED) {
                return false;
            }

            $application->applicant_data = $applicant;
            $application->status = ScholarshipApplication::STATUS_DRAFT;
            $application->submitted_at = null;
            $application->save();

            return true;
        });

        if (! $saved) {
            return redirect()->route('student.scholarships.show', $scholarship)
                ->with('application_status', 'Pendaftaran untuk beasiswa ini sudah dikirim.');
        }

        $request->session()->forget($this->reviewSessionKey($scholarship));

        return redirect()->route('student.applications.drafts.index')
            ->with('draft_status', 'Draf pendaftaran berhasil disimpan. Kamu bisa melanjutkannya kapan saja.');
    }

    public function review(Request $request, Scholarship $scholarship, EligibilityService $eligibility): View|RedirectResponse
    {
        $user = $this->student($request);
        $this->loadApplicationRelations($scholarship);

        if ($redirect = $this->applicationGate($user, $scholarship, $eligibility)) {
            return $redirect;
        }

        if ($this->alreadySubmitted($user, $scholarship)) {
            return redirect()->route('student.scholarships.show', $scholarship)
                ->with('application_status', 'Kamu sudah mengirim pendaftaran untuk beasiswa ini.');
        }

        $data = $this->validateApplication($request);
        $request->session()->put($this->reviewSessionKey($scholarship), $data);

        return redirect()->route('student.applications.confirm', $scholarship);
        // Lanjut ke langkah 2: unggah dokumen wajib (FR-09).
        $pendaftaran = $this->pendaftaranDokumen->siapkan($user, $scholarship);

        return redirect()->route('pendaftaran.dokumen.index', $pendaftaran)
            ->with('success', 'Formulir sudah diisi. Sekarang unggah dokumen wajib.');
    }

    public function confirm(Request $request, Scholarship $scholarship, EligibilityService $eligibility): View|RedirectResponse
    {
        $user = $this->student($request);
        $this->loadApplicationRelations($scholarship);

        if ($redirect = $this->applicationGate($user, $scholarship, $eligibility)) {
            return $redirect;
        }

        if ($this->alreadySubmitted($user, $scholarship)) {
            return redirect()->route('student.scholarships.show', $scholarship)
                ->with('application_status', 'Kamu sudah mengirim pendaftaran untuk beasiswa ini.');
        }

        $data = $request->session()->get($this->reviewSessionKey($scholarship));
        if (! is_array($data)) {
            return redirect()->route('student.applications.create', $scholarship)
                ->with('application_error', 'Isi formulir pendaftaran terlebih dahulu.');
        }

        $applicant = $this->applicantSnapshot($user, $user->studentProfile, $data);

        return view('student.applications.review', compact('scholarship', 'applicant', 'data'));
        // Langkah 2 (dokumen wajib) harus lengkap dulu.
        $pendaftaran = $this->pendaftaranDokumen->siapkan($user, $scholarship);
        if ($belum = $this->pendaftaranDokumen->langkahBelumSelesai($pendaftaran)) {
            return redirect()->route($belum['route'], $pendaftaran)->with('error', $belum['pesan']);
        }

        $applicant = $this->applicantSnapshot($user, $user->studentProfile, $data);

        return view('student.applications.review', compact('scholarship', 'applicant', 'data', 'pendaftaran'));
    }

    public function submit(Request $request, Scholarship $scholarship, EligibilityService $eligibility): RedirectResponse
    {
        $user = $this->student($request);
        $this->loadApplicationRelations($scholarship);

        if ($redirect = $this->applicationGate($user, $scholarship, $eligibility)) {
            return $redirect;
        }

        if ($this->alreadySubmitted($user, $scholarship)) {
            return redirect()->route('student.scholarships.show', $scholarship)
                ->with('application_status', 'Kamu sudah mengirim pendaftaran untuk beasiswa ini.');
        }

        $data = $request->session()->get($this->reviewSessionKey($scholarship));
        if (! is_array($data)) {
            return redirect()->route('student.applications.create', $scholarship)
                ->with('application_error', 'Isi formulir pendaftaran terlebih dahulu.');
        }

        $request->validate(['confirmation' => ['required', 'accepted']], [
            'confirmation.accepted' => 'Konfirmasi pendaftaran wajib dicentang.',
        ]);
        $applicant = $this->applicantSnapshot($user, $user->studentProfile, $data);

        $submitted = DB::transaction(function () use ($user, $scholarship, $applicant): bool {

        // Langkah 2 (dokumen wajib) harus lengkap dulu.
        $pendaftaran = $this->pendaftaranDokumen->siapkan($user, $scholarship);
        if ($belum = $this->pendaftaranDokumen->langkahBelumSelesai($pendaftaran)) {
            return redirect()->route($belum['route'], $pendaftaran)->with('error', $belum['pesan']);
        }

        $applicant = $this->applicantSnapshot($user, $user->studentProfile, $data);

        $submitted = DB::transaction(function () use ($user, $scholarship, $applicant, $pendaftaran): bool {
            $application = ScholarshipApplication::firstOrNew([
                'user_id' => $user->id,
                'scholarship_id' => $scholarship->id,
            ]);

            if ($application->status === ScholarshipApplication::STATUS_SUBMITTED) {
                return false;
            }

            $application->applicant_data = $applicant;
            $application->status = ScholarshipApplication::STATUS_SUBMITTED;
            $application->submitted_at = now();
            $application->save();

            // Dokumen ikut terkirim bersama formulir, lalu dikunci.
            $this->pendaftaranDokumen->tandaiTerkirim($pendaftaran);

            return true;
        });

        if (! $submitted) {
            return redirect()->route('student.scholarships.show', $scholarship)
                ->with('application_status', 'Kamu sudah mengirim pendaftaran untuk beasiswa ini.');
        }

        $request->session()->forget($this->reviewSessionKey($scholarship));

        return redirect()->route('student.scholarships.show', $scholarship)
            ->with('application_status', 'Pendaftaranmu berhasil dikirim ke sistem.');
            ->with('application_status', 'Pendaftaran dan dokumen persyaratan berhasil dikirim.');
    }

    private function student(Request $request): User
    {
        abort_unless($request->user()?->role === User::ROLE_STUDENT, 403);

        return $request->user();
    }

    private function loadApplicationRelations(Scholarship $scholarship): void
    {
        abort_if($scholarship->status !== 'published', 404);
        $scholarship->loadMissing(['requirement', 'registrationPeriod']);
    }

    private function applicationGate(User $user, Scholarship $scholarship, EligibilityService $eligibility): ?RedirectResponse
    {
        if (! $this->registrationIsOpen($scholarship)) {
            return redirect()->route('student.scholarships.show', $scholarship)
                ->with('application_error', 'Pendaftaran beasiswa ini sedang tidak dibuka.');
        }

        $result = $eligibility->check($user->studentProfile, $scholarship);
        if (! in_array($result['status'], ['eligible', 'no_requirement'], true)) {
            $message = $result['status'] === 'incomplete_profile'
                ? 'Lengkapi data IPK dan semester di profil sebelum mendaftar.'
                : 'Profil akademikmu belum memenuhi syarat beasiswa ini.';

            return redirect()->route('student.scholarships.show', $scholarship)
                ->with('application_error', $message);
        }

        return null;
    }

    private function registrationIsOpen(Scholarship $scholarship): bool
    {
        if ($scholarship->registrationPeriod) {
            return $scholarship->registrationPeriod->isOpen();
        }

        return $scholarship->start_date !== null
            && $scholarship->end_date !== null
            && today()->greaterThanOrEqualTo($scholarship->start_date)
            && today()->lessThanOrEqualTo($scholarship->end_date);
    }

    private function validateApplication(Request $request): array
    {
        $this->useProfileFields($request);
        $rules = [
            'nim' => ['required', 'string', 'max:20', 'regex:/^[0-9]+$/'],
            'kampus' => ['required', 'string', 'max:255'],
            'program_studi' => ['required', 'string', 'max:255'],
            'jenjang' => ['required', 'in:D3,D4,S1,S2,S3'],
            'phone' => ['required', 'string', 'max:20', 'regex:/^[0-9]+$/'],
        $rules = [
            'nim' => ['required', 'string', 'max:20'],
            'kampus' => ['required', 'string', 'max:255'],
            'program_studi' => ['required', 'string', 'max:255'],
            'jenjang' => ['required', 'in:D3,D4,S1,S2,S3'],
            'phone' => ['required', 'string', 'max:20'],
            'tanggal_lahir' => ['required', 'date', 'before:today'],
            'alamat' => ['required', 'string', 'max:500'],
            'motivation' => ['required', 'string', 'min:20', 'max:2000'],
        ];

        return $request->validate($rules, [
            'required' => ':attribute wajib diisi.',
            'nim.regex' => 'NIM hanya boleh berisi angka.',
            'phone.regex' => 'Nomor telepon hanya boleh berisi angka.',
            'jenjang.in' => 'Pilih jenjang studi yang tersedia.',
            'tanggal_lahir.before' => 'Tanggal lahir harus sebelum hari ini.',
            'motivation.min' => 'Alasan mendaftar minimal 20 karakter.',
        ], [
            'nim' => 'NIM', 'kampus' => 'kampus', 'program_studi' => 'program studi',
            'jenjang' => 'jenjang', 'phone' => 'nomor telepon', 'tanggal_lahir' => 'tanggal lahir',
            'alamat' => 'alamat', 'motivation' => 'alasan mendaftar',
        ]);
    }

    private function validateDraft(Request $request): array
    {
        $this->useProfileFields($request);
        return $request->validate([
            'nim' => ['nullable', 'string', 'max:20', 'regex:/^[0-9]+$/'],
            'kampus' => ['nullable', 'string', 'max:255'],
            'program_studi' => ['nullable', 'string', 'max:255'],
            'jenjang' => ['nullable', 'in:D3,D4,S1,S2,S3'],
            'phone' => ['nullable', 'string', 'max:20', 'regex:/^[0-9]+$/'],
        return $request->validate([
            'nim' => ['nullable', 'string', 'max:20'],
            'kampus' => ['nullable', 'string', 'max:255'],
            'program_studi' => ['nullable', 'string', 'max:255'],
            'jenjang' => ['nullable', 'in:D3,D4,S1,S2,S3'],
            'phone' => ['nullable', 'string', 'max:20'],
            'tanggal_lahir' => ['nullable', 'date', 'before:today'],
            'alamat' => ['nullable', 'string', 'max:500'],
            'motivation' => ['nullable', 'string', 'max:2000'],
        ], [
            'nim.regex' => 'NIM hanya boleh berisi angka.',
            'phone.regex' => 'Nomor telepon hanya boleh berisi angka.',
            'tanggal_lahir.before' => 'Tanggal lahir harus sebelum hari ini.',
            'jenjang.in' => 'Pilih jenjang studi yang tersedia.',
        ]);
    }

    private function useProfileFields(Request $request): void
    {
        $profile = $request->user()->studentProfile;
        $request->merge([
            'nim' => $profile?->nim,
            'kampus' => $profile?->kampus,
            'program_studi' => $profile?->program_studi,
            'jenjang' => $profile?->jenjang,
            'phone' => $profile?->phone,
            'tanggal_lahir' => $profile?->tanggal_lahir?->format('Y-m-d'),
            'alamat' => $profile?->alamat,
        ]);
    }

    private function applicantSnapshot(User $user, ?StudentProfile $profile, array $data): array
    {
        return [
            'name' => $user->name,
            'email' => $user->email,
            'nim' => $profile?->nim,
            'kampus' => $profile?->kampus,
            'program_studi' => $profile?->program_studi,
            'jenjang' => $profile?->jenjang,
            'phone' => $profile?->phone,
            'ipk' => $profile?->ipk,
            'semester' => $profile?->semester,
            'tanggal_lahir' => $profile?->tanggal_lahir?->format('Y-m-d'),
            'alamat' => $profile?->alamat,
            'nim' => $data['nim'] ?? null,
            'kampus' => $data['kampus'] ?? null,
            'program_studi' => $data['program_studi'] ?? null,
            'jenjang' => $data['jenjang'] ?? null,
            'phone' => $data['phone'] ?? null,
            'ipk' => $profile?->ipk,
            'semester' => $profile?->semester,
            'tanggal_lahir' => $data['tanggal_lahir'] ?? null,
            'alamat' => $data['alamat'] ?? null,
            'motivation' => $data['motivation'] ?? null,
        ];
    }

    private function alreadySubmitted(User $user, Scholarship $scholarship): bool
    {
        return ScholarshipApplication::where('user_id', $user->id)
            ->where('scholarship_id', $scholarship->id)
            ->where('status', ScholarshipApplication::STATUS_SUBMITTED)
            ->exists();
    }

    private function reviewSessionKey(Scholarship $scholarship): string
    {
        return 'scholarship_application_review_' . $scholarship->id;
    }
}
