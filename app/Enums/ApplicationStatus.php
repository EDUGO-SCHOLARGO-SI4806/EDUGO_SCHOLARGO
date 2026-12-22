<?php

namespace App\Enums;

/**
 * Satu-satunya sumber nilai status seleksi pendaftaran beasiswa (PBI-33).
 */
enum ApplicationStatus: string
{
    case Draft = 'draft';
    case Submitted = 'submitted';
    case Verified = 'verified';
    case Passed = 'passed';
    case Failed = 'failed';

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Draft',
            self::Submitted => 'Menunggu Verifikasi',
            self::Verified => 'Diverifikasi',
            self::Passed => 'Lolos',
            self::Failed => 'Tidak Lolos',
        };
    }

    // Label untuk mahasiswa (Pendaftaranku, notifikasi): Diverifikasi tampil sebagai "Dalam Seleksi".
    public function studentLabel(): string
    {
        return $this === self::Verified ? 'Dalam Seleksi' : $this->label();
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::Submitted => 'bg-blue-50 text-blue-700 border-blue-200',
            self::Verified => 'bg-indigo-50 text-indigo-700 border-indigo-200',
            self::Passed => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            self::Failed => 'bg-rose-50 text-rose-700 border-rose-200',
            self::Draft => 'bg-gray-100 text-gray-600 border-gray-200',
        };
    }

    public function studentBadgeClass(): string
    {
        return match ($this) {
            self::Submitted => 'bg-amber-50 text-amber-700 border-amber-200',
            self::Verified => 'bg-blue-50 text-blue-700 border-blue-200',
            self::Passed => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            self::Failed => 'bg-rose-50 text-rose-700 border-rose-200',
            self::Draft => 'bg-gray-100 text-gray-600 border-gray-200',
        };
    }

    public function isFinal(): bool
    {
        return in_array($this, [self::Passed, self::Failed], true);
    }

    /**
     * Daftar status yang boleh dipilih penyelenggara melalui form ubah status.
     *
     * @return list<self>
     */
    public static function selectableByOrganizer(): array
    {
        return [
            self::Verified,
            self::Passed,
            self::Failed,
        ];
    }

    /**
     * Daftar transisi status yang valid dari status saat ini.
     *
     * @return list<self>
     */
    public function allowedTransitions(bool $allDocumentsValid): array
    {
        return match ($this) {
            self::Submitted => $allDocumentsValid
                ? [self::Verified, self::Failed]
                : [self::Failed],
            self::Verified => [self::Passed, self::Failed],
            self::Draft, self::Passed, self::Failed => [],
        };
    }

    /**
     * Memetakan nilai status dari database ke enum kanonik.
     */
    public static function fromDatabase(?string $value): self
    {
        return self::tryFrom((string) $value) ?? self::Draft;
    }
}
