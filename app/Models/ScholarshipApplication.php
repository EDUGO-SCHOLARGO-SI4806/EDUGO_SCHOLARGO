<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ScholarshipApplication extends Model
{
    public const STATUS_DRAFT = 'draft';
    public const STATUS_SUBMITTED = 'submitted';

    protected $fillable = ['user_id', 'scholarship_id', 'applicant_data', 'status', 'submitted_at'];

    protected function casts(): array
    {
        return ['applicant_data' => 'array', 'submitted_at' => 'datetime'];
    }

    public function student(): BelongsTo
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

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

    public function scholarship(): BelongsTo
    {
        return $this->belongsTo(Scholarship::class);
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
