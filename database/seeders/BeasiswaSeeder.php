<?php

namespace Database\Seeders;

use App\Models\Beasiswa;
use App\Models\RegistrationPeriod;
use App\Models\ScholarshipRequirement;
use Illuminate\Database\Seeder;

class BeasiswaSeeder extends Seeder
{
        public function run(): void
    {
        $data = [
            ['Global Education Foundation', 'Beasiswa Global Leaders 2026',  'S1',      'Dalam negeri', 3.20, 4, 30],
            ['Yayasan Cendekia Indonesia',   'Beasiswa Cendekia Nusantara',   'S1, S2',  'Dalam negeri', 3.00, 2, 45],
            ['NusaTech Foundation',          'Future Innovators Scholarship', 'S1',      'Dalam negeri', 3.25, 3, 60],
            ['Merdeka Education',            'Beasiswa Pendidikan Merdeka',   'D4, S1',  'Dalam negeri', 3.00, 1, 75],
            ['Green Future Indonesia',       'Beasiswa Green Generation',     'S1',      'Dalam negeri', 3.10, 2, 45],
            ['Digital Indonesia Foundation', 'Beasiswa Talenta Digital',      'S1, S2',  'Teknologi',     3.00, 3, 60],
        ];

        $openDate = today()->subDays(7)->toDateString();

        foreach ($data as [$penyelenggara, $nama, $jenjang, $lokasi, $minGpa, $minSemester, $daysOpen]) {
            $closeDate = today()->addDays($daysOpen)->toDateString();

            $beasiswa = Beasiswa::updateOrCreate(['nama' => $nama], [
                'nama'            => $nama,
                'penyelenggara'   => $penyelenggara,
                'jenjang'         => $jenjang,
                'lokasi'          => $lokasi,
                'jenis_pendanaan' => 'Pendanaan Penuh',
                'deskripsi'       => 'Program beasiswa untuk mahasiswa berprestasi.',
                'status'          => 'published',
                'tanggal_buka'    => $openDate,
                'tanggal_tutup'   => $closeDate,
                'tanggal_buka'    => now()->subDays(7),
                'tanggal_tutup'   => now()->addDays($hari),
            ]);

            ScholarshipRequirement::updateOrCreate(
                ['scholarship_id' => $beasiswa->id],
                ['min_gpa' => $minGpa, 'min_semester' => $minSemester]
            );

            RegistrationPeriod::updateOrCreate(
                ['scholarship_id' => $beasiswa->id],
                [
                    'open_date' => $openDate,
                    'close_date' => $closeDate,
                    'is_active' => true,
                    'description' => "Periode pendaftaran {$nama}.",
                ]
            );
        }
        Beasiswa::factory()->count(4)->published()->withDates()->create();
    }
}
