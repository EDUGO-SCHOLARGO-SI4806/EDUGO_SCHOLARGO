<?php

namespace App\Services;

use App\Models\Scholarship;
use App\Models\ScholarshipRequirement;
use App\Models\StudentProfile;

/**
 * PBI-22: cek kesesuaian profil mahasiswa (IPK, semester) dengan syarat beasiswa.
 * Hanya menilai syarat kualifikasi. Status periode pendaftaran dicek terpisah (PBI-23).
 */
class EligibilityService
{
    public const STATUS_NO_REQUIREMENT     = 'no_requirement';
    public const STATUS_INCOMPLETE_PROFILE = 'incomplete_profile';
    public const STATUS_ELIGIBLE           = 'eligible';
    public const STATUS_NOT_ELIGIBLE       = 'not_eligible';

    /**
     * @return array{status: string, checks: array<int, array{label: string, required: mixed, actual: mixed, passed: bool}>}
     *   status: no_requirement | incomplete_profile | eligible | not_eligible
     */
    public function check(?StudentProfile $profile, Scholarship $scholarship): array
    {
        $requirement = $scholarship->requirement;

        if (! $requirement) {
            return $this->result(self::STATUS_NO_REQUIREMENT);
        }

        if (! $this->isProfileComplete($profile)) {
            return $this->result(self::STATUS_INCOMPLETE_PROFILE);
        }

        $checks = $this->buildChecks($profile, $requirement);

        return $this->result($this->resolveStatus($checks), $checks);
    }

    /**
     * Profil dianggap lengkap jika ada dan IPK serta semester sudah diisi.
     */
    private function isProfileComplete(?StudentProfile $profile): bool
    {
        return $profile !== null
            && $profile->ipk !== null
            && $profile->semester !== null;
    }

    /**
     * @return array<int, array{label: string, required: mixed, actual: mixed, passed: bool}>
     */
    private function buildChecks(StudentProfile $profile, ScholarshipRequirement $requirement): array
    {
        return [
            $this->gpaCheck($profile, $requirement),
            $this->semesterCheck($profile, $requirement),
        ];
    }

    /**
     * @return array{label: string, required: string, actual: string, passed: bool}
     */
    private function gpaCheck(StudentProfile $profile, ScholarshipRequirement $requirement): array
    {
        $required = (float) $requirement->min_gpa;
        $actual   = (float) $profile->ipk;

        return [
            'label'    => 'IPK minimum',
            'required' => number_format($required, 2),
            'actual'   => number_format($actual, 2),
            'passed'   => round($actual, 2) >= round($required, 2),
        ];
    }

    /**
     * @return array{label: string, required: int, actual: int, passed: bool}
     */
    private function semesterCheck(StudentProfile $profile, ScholarshipRequirement $requirement): array
    {
        $required = (int) $requirement->min_semester;
        $actual   = (int) $profile->semester;

        return [
            'label'    => 'Semester minimum',
            'required' => $required,
            'actual'   => $actual,
            'passed'   => $actual >= $required,
        ];
    }

    /**
     * @param array<int, array{passed: bool}> $checks
     */
    private function resolveStatus(array $checks): string
    {
        $allPassed = collect($checks)->every(fn (array $c): bool => $c['passed']);

        return $allPassed ? self::STATUS_ELIGIBLE : self::STATUS_NOT_ELIGIBLE;
    }

    /**
     * @param array<int, array{label: string, required: mixed, actual: mixed, passed: bool}> $checks
     * @return array{status: string, checks: array<int, array{label: string, required: mixed, actual: mixed, passed: bool}>}
     */
    private function result(string $status, array $checks = []): array
    {
        return ['status' => $status, 'checks' => $checks];
    }
}
