<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Notifications\ApplicationStatusChanged;
use App\Notifications\RevisionRequested;

class ScholarshipApplication extends Model
{
    use HasFactory;

    public const STATUS_DRAFT     = 'draft';
    public const STATUS_SUBMITTED = 'submitted';
    public const STATUS_VERIFIED  = 'verified';
    public const STATUS_REVISION  = 'revision';
    public const STATUS_PASSED    = 'passed';
    public const STATUS_FAILED    = 'failed';

    public const STATUS_LABELS = [
        self::STATUS_DRAFT     => 'Draft',
        self::STATUS_SUBMITTED => 'Menunggu Verifikasi',
        self::STATUS_VERIFIED  => 'Diverifikasi',
        self::STATUS_REVISION  => 'Perlu Revisi',
        self::STATUS_PASSED    => 'Lolos',
        self::STATUS_FAILED    => 'Tidak Lolos',
    ];

    protected $table = 'scholarship_applications';

    // PBI-37 & PBI-38: kirim notifikasi ke mahasiswa saat status/catatan revisi berubah
    protected static function booted(): void
    {
        static::updated(function (self $app) {
            if (! $app->user) {
                return;
            }

            // PBI-38: diminta revisi, atau catatan revisi diperbarui
            if ($app->status === self::STATUS_REVISION && ($app->wasChanged('status') || $app->wasChanged('reviewer_note'))) {
                $app->user->notify(new RevisionRequested($app));
                return;
            }

            // PBI-37: perubahan status & hasil seleksi
            if ($app->wasChanged('status') && $app->status !== self::STATUS_DRAFT) {
                $app->user->notify(new ApplicationStatusChanged($app));
            }
        });
    }

    protected $fillable = [
        'scholarship_id',
        'user_id',
        'registration_code',
        'status',
        'motivation',
        'reviewer_note',
        'submitted_at',
        'verified_at',
    ];

    protected function casts(): array
    {
        return [
            'submitted_at' => 'datetime',
            'verified_at'  => 'datetime',
        ];
    }

    public function scholarship(): BelongsTo
    {
        return $this->belongsTo(Scholarship::class, 'scholarship_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function documents(): HasMany
    {
        return $this->hasMany(ApplicationDocument::class, 'scholarship_application_id');
    }

    /**
     * Hanya pendaftaran yang sudah dikirim (bukan draft).
     */
    public function scopeSubmittedOnly(Builder $query): Builder
    {
        return $query->where('status', '!=', self::STATUS_DRAFT);
    }

    public function statusLabel(): string
    {
        return self::STATUS_LABELS[$this->status] ?? ucfirst((string) $this->status);
    }

    /**
     * Status pendaftaran tersinkron dengan hasil verifikasi dokumen PBI-31.
     */
    public function syncedStatus(): string
    {
        if (in_array($this->status, [self::STATUS_DRAFT, self::STATUS_PASSED, self::STATUS_FAILED], true)) {
            return (string) $this->status;
        }

        $docs = $this->relationLoaded('documents') ? $this->documents : $this->documents()->get();
        if ($docs->isEmpty()) {
            return (string) $this->status;
        }

        if ($docs->contains(fn (ApplicationDocument $d): bool => $d->is_valid === false || $d->verification_status === ApplicationDocument::VERIFICATION_INVALID)) {
            return self::STATUS_REVISION;
        }

        if ($docs->every(fn (ApplicationDocument $d): bool => $d->is_valid === true || $d->verification_status === ApplicationDocument::VERIFICATION_VALID)) {
            return self::STATUS_VERIFIED;
        }

        return self::STATUS_SUBMITTED;
    }

    public function studentStatusLabel(): string
    {
        return match ($this->syncedStatus()) {
            self::STATUS_SUBMITTED => 'Menunggu Verifikasi',
            self::STATUS_VERIFIED  => 'Terverifikasi',
            self::STATUS_REVISION  => 'Perlu Revisi',
            self::STATUS_PASSED    => 'Lolos',
            self::STATUS_FAILED    => 'Tidak Lolos',
            default                => 'Draft',
        };
    }

    public function studentStatusBadgeStyle(): string
    {
        return match ($this->syncedStatus()) {
            self::STATUS_SUBMITTED => 'bg-amber-50 text-amber-700 border-amber-200',
            self::STATUS_VERIFIED  => 'bg-blue-50 text-blue-700 border-blue-200',
            self::STATUS_REVISION  => 'bg-rose-50 text-rose-700 border-rose-200',
            self::STATUS_PASSED    => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            self::STATUS_FAILED    => 'bg-gray-100 text-gray-600 border-gray-200',
            default                => 'bg-gray-100 text-gray-600 border-gray-200',
        };
    }

    public function statusBadgeClass(): string
    {
        return match ($this->status) {
            self::STATUS_SUBMITTED => 'bg-blue-50 text-blue-700 border-blue-200',
            self::STATUS_VERIFIED  => 'bg-indigo-50 text-indigo-700 border-indigo-200',
            self::STATUS_REVISION  => 'bg-amber-50 text-amber-700 border-amber-200',
            self::STATUS_PASSED    => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            self::STATUS_FAILED    => 'bg-rose-50 text-rose-700 border-rose-200',
            default                => 'bg-gray-100 text-gray-600 border-gray-200',
        };
    }
}
