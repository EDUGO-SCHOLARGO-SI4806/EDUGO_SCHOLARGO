<?php

namespace App\Models;

use App\Services\PendaftaranDokumenService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class ApplicationDocument extends Model
{
    use HasFactory;

    public const VERIFICATION_PENDING = 'pending';
    public const VERIFICATION_VALID   = 'valid';
    public const VERIFICATION_INVALID = 'invalid';

    public const VERIFICATION_LABELS = [
        self::VERIFICATION_PENDING => 'Belum diperiksa',
        self::VERIFICATION_VALID   => 'Valid',
        self::VERIFICATION_INVALID => 'Tidak Valid',
    ];

    protected $table = 'application_documents';

    protected $fillable = [
        'scholarship_application_id',
        'required_document_id',
        'document_name',
        'file_path',
        'original_name',
        'mime_type',
        'file_size',
        'verification_status',
        'verification_note',
        'is_valid',
        'validation_note',
        'verified_by',
        'verified_at',
    ];

    protected function casts(): array
    {
        return [
            'file_size'   => 'integer',
            'is_valid'    => 'boolean',
            'verified_at' => 'datetime',
        ];
    }

    /** Disk tempat berkas tersimpan: publik, atau privat untuk unggahan FR-09. Null jika berkas tidak ada. */
    public function diskBerkas(): ?string
    {
        if (! $this->file_path) {
            return null;
        }

        foreach (['public', PendaftaranDokumenService::DISK] as $disk) {
            if (Storage::disk($disk)->exists($this->file_path)) {
                return $disk;
            }
        }

        return null;
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function application(): BelongsTo
    {
        return $this->belongsTo(ScholarshipApplication::class, 'scholarship_application_id');
    }

    public function requiredDocument(): BelongsTo
    {
        return $this->belongsTo(RequiredDocument::class, 'required_document_id');
    }

    public function verificationLabel(): string
    {
        return self::VERIFICATION_LABELS[$this->verification_status] ?? ucfirst((string) $this->verification_status);
    }

    public function verificationBadgeClass(): string
    {
        return match ($this->verification_status) {
            self::VERIFICATION_VALID   => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            self::VERIFICATION_INVALID => 'bg-rose-50 text-rose-700 border-rose-200',
            default                    => 'bg-amber-50 text-amber-700 border-amber-200',
        };
    }
}
