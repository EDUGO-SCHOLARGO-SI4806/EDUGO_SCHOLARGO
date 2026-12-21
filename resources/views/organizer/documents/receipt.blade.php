{{--
    FR-01 / PBI-02 - Tanda Terima Pengajuan Verifikasi (Sprint 1, Salsabila)
    Halaman berdiri sendiri (tanpa sidebar) supaya rapi saat dicetak atau disimpan sebagai PDF
    lewat menu Print browser. Tidak perlu package PDF tambahan.
--}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $profile ? 'Tanda Terima '.$nomorPengajuan : 'Tanda Terima Pengajuan' }} - ScholarGo</title>
    <style>
        @page { size: A4; margin: 2cm; }
        * { box-sizing: border-box; }
        body { margin: 0; background: #f1f5f9; color: #0f172a; font-family: "Segoe UI", system-ui, -apple-system, sans-serif; font-size: 14px; line-height: 1.55; }
        .aksi { max-width: 21cm; margin: 20px auto 0; padding: 0 16px; display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap; }
        .aksi a { color: #0d6b5e; font-weight: 600; text-decoration: none; }
        .tombol { background: #0d6b5e; color: #fff; border: 0; border-radius: 10px; padding: 10px 18px; font: inherit; font-weight: 600; cursor: pointer; text-decoration: none; }
        .kertas { max-width: 21cm; margin: 16px auto 32px; background: #fff; border-radius: 14px; padding: 40px 48px; box-shadow: 0 2px 12px rgba(15, 23, 42, .08); }
        .kop { display: flex; justify-content: space-between; align-items: flex-start; gap: 16px; border-bottom: 2px solid #0d6b5e; padding-bottom: 16px; }
        .logo { font-size: 22px; font-weight: 800; color: #0d6b5e; }
        .logo span { color: #0f172a; }
        .kop small { display: block; color: #64748b; font-size: 12px; }
        h1 { font-size: 17px; letter-spacing: .03em; text-align: center; margin: 24px 0 4px; }
        .nomor { text-align: center; font-size: 15px; font-weight: 700; color: #0d6b5e; margin-bottom: 24px; letter-spacing: .04em; }
        table { width: 100%; border-collapse: collapse; }
        .identitas td { padding: 6px 0; vertical-align: top; }
        .identitas td:first-child { width: 190px; color: #64748b; }
        .dokumen { margin-top: 8px; font-size: 13px; }
        .dokumen th { background: #f1f5f9; text-align: left; padding: 8px 10px; font-size: 12px; text-transform: uppercase; letter-spacing: .03em; color: #475569; }
        .dokumen td { border-bottom: 1px solid #e2e8f0; padding: 8px 10px; }
        h2 { font-size: 14px; margin: 28px 0 6px; }
        .status { display: inline-block; border-radius: 999px; padding: 2px 12px; font-size: 12px; font-weight: 700; background: #fef3c7; color: #92400e; }
        .status.approved { background: #dcfce7; color: #166534; }
        .status.rejected { background: #fee2e2; color: #991b1b; }
        .catatan { margin-top: 24px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 12px 14px; font-size: 12.5px; color: #475569; }
        .kaki { margin-top: 28px; font-size: 11.5px; color: #94a3b8; display: flex; justify-content: space-between; gap: 12px; flex-wrap: wrap; }
        .kosong { text-align: center; padding: 24px 0; }
        .kosong p { color: #475569; }
        .kosong a { display: inline-block; margin-top: 8px; }
        @media print {
            body { background: #fff; }
            .aksi { display: none; }
            .kertas { margin: 0; padding: 0; box-shadow: none; border-radius: 0; max-width: none; }
        }
    </style>
</head>
<body>
    <div class="aksi">
        <a href="{{ $profile ? route('organizer.documents.index') : route('organizer.documents.create') }}" dusk="kembali">
            &larr; {{ $profile ? 'Kembali ke Status Verifikasi' : 'Kembali' }}
        </a>
        @if ($profile)
            <button type="button" class="tombol" onclick="window.print()" dusk="tombol-print">Cetak / Simpan PDF</button>
        @endif
    </div>

    <div class="kertas" dusk="kertas-tanda-terima">
        <div class="kop">
            <div>
                <div class="logo">Scholar<span>GO</span></div>
                <small>Portal Mitra Penyelenggara Beasiswa</small>
            </div>
            @if ($profile)
                <small style="text-align: right;">Tanggal pengajuan<br><strong style="color:#0f172a;">{{ $waktuPengajuan->locale('id')->translatedFormat('d F Y, H:i') }} WIB</strong></small>
            @endif
        </div>

        @if (! $profile)
            <div class="kosong" dusk="tanda-terima-kosong">
                <h1>Belum Ada Pengajuan Verifikasi</h1>
                <p>Tanda terima tersedia setelah Anda mengunggah dokumen legalitas dan mengajukan verifikasi akun.</p>
                <a href="{{ route('organizer.documents.create') }}" class="tombol" dusk="ke-unggah-dokumen">Unggah Dokumen Legalitas</a>
            </div>
        @else
            <h1>TANDA TERIMA PENGAJUAN VERIFIKASI AKUN</h1>
            <div class="nomor" dusk="nomor-pengajuan">{{ $nomorPengajuan }}</div>

            <table class="identitas" dusk="identitas-lembaga">
                <tr><td>Nomor pengajuan</td><td>: {{ $nomorPengajuan }}</td></tr>
                <tr><td>Nama lembaga</td><td>: <strong>{{ $profile->institution_name }}</strong></td></tr>
                <tr><td>Nama perwakilan</td><td>: {{ $profile->representative_name }}</td></tr>
                <tr><td>Email akun</td><td>: {{ $profile->user->email }}</td></tr>
                <tr>
                    <td>Status saat ini</td>
                    <td>: <span class="status {{ $profile->verification_status }}" dusk="status-tanda-terima">{{ $profile->statusLabel() }}</span></td>
                </tr>
            </table>

            <h2>Dokumen yang diterima</h2>
            <table class="dokumen" dusk="daftar-dokumen">
                <thead>
                    <tr><th style="width: 36px;">No</th><th>Jenis dokumen</th><th>Nama file</th><th>Format</th><th>Ukuran</th></tr>
                </thead>
                <tbody>
                    @foreach ($types as $type)
                        @php
                            $document = $documents->get($type->value);
                            $format = $document ? strtoupper(pathinfo($document->original_name, PATHINFO_EXTENSION)) : null;
                        @endphp
                        <tr dusk="dokumen-{{ $type->value }}">
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $type->label() }}</td>
                            @if ($document)
                                <td>{{ $document->original_name }}</td>
                                <td>{{ $format === 'JPEG' ? 'JPG' : $format }}</td>
                                <td>{{ $document->sizeForHumans() }}</td>
                            @else
                                <td colspan="3" style="color:#b45309;">Tidak ada</td>
                            @endif
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="catatan">
                Tanda terima ini menunjukkan bahwa dokumen legalitas lembaga di atas sudah <strong>diterima oleh sistem ScholarGo</strong>
                dan akan diverifikasi oleh Admin. Tanda terima ini <strong>bukan</strong> bukti bahwa akun sudah disetujui.
                Pantau hasil verifikasi di halaman Status Verifikasi.
            </div>

            <div class="kaki">
                <span>Dicetak dari ScholarGo pada {{ now()->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB</span>
                <span>{{ $nomorPengajuan }}</span>
            </div>
        @endif
    </div>
</body>
</html>