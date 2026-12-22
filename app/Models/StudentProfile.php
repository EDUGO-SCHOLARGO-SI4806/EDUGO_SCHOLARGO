<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'ipk',
        'semester',
        'program_studi',
        'kampus',
        'nim',
        'jenjang',
        'phone',
        'tanggal_lahir',
        'alamat',
    ];

    protected function casts(): array
    {
        return [
            'ipk' => 'decimal:2',
            'semester' => 'integer',
            'tanggal_lahir' => 'date',
        ];
    }

    /**
     * Relasi ke User
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Cek apakah profil sudah lengkap
     */
    public function isComplete(): bool
    {
        return !empty($this->ipk)
            && !empty($this->semester)
            && !empty($this->program_studi)
            && !empty($this->kampus);
    }

    /**
     * PBI-09: daftar data dan dokumen utama yang belum dilengkapi
     *
     * @return list<string>
     */
    public function daftarBelumLengkap(): array
    {
        $data = [
            'nim' => 'NIM', 'kampus' => 'Kampus', 'program_studi' => 'Program Studi', 'jenjang' => 'Jenjang',
            'semester' => 'Semester', 'ipk' => 'IPK', 'phone' => 'No. HP',
            'tanggal_lahir' => 'Tanggal Lahir', 'alamat' => 'Alamat',
        ];
        $dokumen = array_diff_key(
            array_intersect_key(ProfileDocument::DOCUMENT_TYPES, array_flip(['ktm', 'transkrip', 'foto'])),
            array_flip(ProfileDocument::where('user_id', $this->user_id)->pluck('document_type')->all())
        );

        return array_values(array_filter($data, fn ($field) => empty($this->$field), ARRAY_FILTER_USE_KEY) + $dokumen);
    }

    /**
     * Hitung persentase kelengkapan profil
     */
    public function completionPercentage(): int
    {
        $fields = ['ipk', 'semester', 'program_studi', 'kampus', 'nim', 'jenjang', 'phone', 'tanggal_lahir', 'alamat'];
        $filled = 0;

        foreach ($fields as $field) {
            if (!empty($this->$field)) {
                $filled++;
            }
        }

        return (int) round(($filled / count($fields)) * 100);
    }
}
