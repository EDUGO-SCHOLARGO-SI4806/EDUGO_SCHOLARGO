<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Scholarship extends Model
{
    use HasFactory;

    protected $table = 'scholarships';

    protected $fillable = [
        'user_id',
        'name',
        'organizer',
        'description',
        'level',
        'category',
        'status',
        'start_date',
        'end_date',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date'   => 'date',
    ];

    public function scopeOwnedBy($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Accessor: organizer_name adalah alias organizer (kompatibel dengan view Fira)
    public function getOrganizerNameAttribute(): ?string
    {
        return $this->organizer;
    }

    public function requirement()
    {
        return $this->hasOne(ScholarshipRequirement::class, 'scholarship_id');
    }

    /**
     * Relasi daftar dokumen wajib per beasiswa (PBI-14 / ED-14)
     */
    public function requiredDocuments()
    {
        return $this->hasMany(RequiredDocument::class, 'scholarship_id');
    }

    /**
     * Relasi periode pendaftaran per beasiswa (PBI-15)
     */
    public function registrationPeriod()
    {
        return $this->hasOne(RegistrationPeriod::class, 'scholarship_id');
    }

    public function applications(): HasMany
    {
        return $this->hasMany(ScholarshipApplication::class);
    /**
     * Relasi daftar pendaftar beasiswa (PBI-28 / FR-10)
     */
    public function applications()
    {
        return $this->hasMany(ScholarshipApplication::class, 'scholarship_id');
    }
}
