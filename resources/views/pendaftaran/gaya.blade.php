{{--
    Gaya bersama alur pendaftaran, supaya semua langkah dan tombolnya sama dengan Pendaftaranku.
    Dipakai oleh formulir, dokumen wajib, lampiran prestasi, tinjau & kirim, draf, dan dokumen terkirim.
    Halaman yang memakainya cukup dibungkus class "alur-daftar".
--}}
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
    body { margin:0; background:#f7f9fc; }
    .sg-main { padding:0; }
    /* Kotak pesan dari layouts.app: selebar isi halaman, dan tidak memakan tempat saat kosong. */
    body > .container.mt-3 { max-width:900px; margin-top:0 !important; padding:0 20px; }
    body > .container.mt-3 > .sg-alert { margin:16px 0 0; }
    .sg-main > .container { max-width:none; padding:0; }
    .alur-daftar, .alur-daftar *, .alur-daftar *::before { box-sizing:border-box; }
    .alur-daftar {
        --sg-primary:#059669; --sg-primary-dark:#047857; --sg-secondary:#0f2744; --muted:#6b7280;
        width:100%; max-width:900px; margin:0 auto; padding:32px 20px 48px;
        font-family:'Plus Jakarta Sans',system-ui,sans-serif; font-size:14px; line-height:1.5; color:#0f2744;
    }
    /* Pop-up berada di luar .alur-daftar, jadi warna dan fontnya diatur di sini. */
    .modal-content { --sg-primary:#059669; --sg-secondary:#0f2744; border-radius:16px; font-family:'Plus Jakarta Sans',system-ui,sans-serif; }
    .alur-daftar.lebar { max-width:1000px; }
    .alur-daftar h1 { margin:0 0 4px; font-size:26px; font-weight:700; line-height:1.25; }
    .alur-daftar h2 { margin:0 0 12px; font-size:16px; font-weight:700; line-height:1.4; }
    .alur-daftar .subtitle { margin:0 0 24px; color:var(--muted); font-size:14px; }
    .alur-daftar .alur-kembali { display:inline-block; margin-bottom:12px; color:#6b7280; font-size:14px; font-weight:500; text-decoration:none; }
    .alur-daftar .alur-kembali:hover { color:#047857; }

    /* Kartu */
    .alur-daftar .card { background:#fff; border:1px solid #e5e7eb !important; border-radius:16px !important; box-shadow:none !important; margin-bottom:16px !important; }
    .alur-daftar .card.border-danger { border-color:#dc2626 !important; }
    .alur-daftar section.card { padding:24px; }

    /* Tombol */
    :is(.alur-daftar, .modal-content) .btn {
        display:inline-flex; align-items:center; justify-content:center; padding:9px 16px;
        border:1px solid transparent; border-radius:8px; font-family:inherit; font-size:14px; font-weight:600; line-height:1.45;
        text-align:center; text-decoration:none; cursor:pointer; transition:background-color .15s, border-color .15s;
    }
    :is(.alur-daftar, .modal-content) .btn-sm, :is(.alur-daftar, .modal-content) .input-group-sm .btn { padding:6px 12px; font-size:13px; }
    :is(.alur-daftar, .modal-content) .btn-utama { background:#059669; border-color:#059669; color:#fff; }
    :is(.alur-daftar, .modal-content) .btn-utama:hover { background:#047857; border-color:#047857; color:#fff; }
    :is(.alur-daftar, .modal-content) .btn-kedua { background:#fff; border-color:#d1d5db; color:#334155; }
    :is(.alur-daftar, .modal-content) .btn-kedua:hover { background:#f8fafc; border-color:#9ca3af; color:#0f2744; }
    :is(.alur-daftar, .modal-content) .btn-hapus { background:#fff; border-color:#fecdd3; color:#be123c; }
    :is(.alur-daftar, .modal-content) .btn-hapus:hover { background:#fff1f2; border-color:#fda4af; color:#be123c; }
    :is(.alur-daftar, .modal-content) .btn:disabled { background:#e5e7eb; border-color:#e5e7eb; color:#6b7280; opacity:1; cursor:not-allowed; }
    :is(.alur-daftar, .modal-content) .btn:focus-visible { outline:2px solid #059669; outline-offset:2px; }

    /* Label status dan kotak info: warna lembut yang sama dengan Pendaftaranku, bukan warna bawaan Bootstrap. */
    :is(.alur-daftar, .modal-content) .badge { padding:5px 12px !important; border:1px solid #e5e7eb; background:#f8fafc !important; color:#475569 !important; font-size:12px !important; font-weight:600; line-height:1.4; }
    :is(.alur-daftar, .modal-content) .badge:is(.bg-info, .bg-warning) { background:#fffbeb !important; border-color:#fde68a; color:#b45309 !important; }
    :is(.alur-daftar, .modal-content) .badge.bg-success { background:#ecfdf5 !important; border-color:#a7f3d0; color:#047857 !important; }
    :is(.alur-daftar, .modal-content) .badge:is(.bg-danger, .bg-danger-subtle) { background:#fff1f2 !important; border-color:#fecdd3; color:#be123c !important; }
    :is(.alur-daftar, .modal-content) .alert { border-radius:10px; font-size:14px; }
    .alur-daftar .alert-info { background:#ecfdf5; border-color:#a7f3d0; color:#065f46; }
    .alur-daftar .progress-bar { background-color:#059669 !important; }
    .alur-daftar .text-success { color:#047857 !important; }
    .alur-daftar .small { font-size:13px; }

    /* Baris tombol di bawah tiap langkah */
    .alur-navigasi { display:flex; flex-wrap:wrap; justify-content:space-between; align-items:center; gap:12px; margin-top:24px; }
    .alur-navigasi form { margin:0; }
    .alur-navigasi .kanan { display:flex; flex-wrap:wrap; justify-content:flex-end; gap:10px; }

    /* Isian */
    :is(.alur-daftar, .modal-content) .form-control, :is(.alur-daftar, .modal-content) .field input, :is(.alur-daftar, .modal-content) .field textarea { border:1px solid #d1d5db; border-radius:8px; font-family:inherit; font-size:14px; color:#1f2937; }
    :is(.alur-daftar, .modal-content) .form-control:focus, :is(.alur-daftar, .modal-content) .field input:focus, :is(.alur-daftar, .modal-content) .field textarea:focus { border-color:#059669; outline:0; box-shadow:0 0 0 3px rgba(5,150,105,.15); }
    :is(.alur-daftar, .modal-content) .form-control.is-invalid { border-color:#dc2626; }

    /* Penanda langkah */
    .sg-langkah { display:flex; flex-wrap:wrap; gap:8px; margin:0 0 24px; }
    .sg-langkah-item {
        flex:1 1 0; min-width:140px; display:flex; align-items:center; gap:8px; padding:10px 12px;
        border:1px solid #e5e7eb; border-radius:12px; background:#fff; color:#64748b; font-size:13px; font-weight:600; text-decoration:none;
    }
    a.sg-langkah-item:hover { border-color:#059669; color:#059669; }
    .sg-langkah-item.terkunci { opacity:.55; }
    .sg-langkah-item.selesai { color:#047857; border-color:#a7f3d0; }
    .sg-langkah-item.aktif { background:#ecfdf5; border-color:#6ee7b7; color:#047857; }
    .sg-langkah-nomor { width:24px; height:24px; flex:0 0 24px; border-radius:50%; display:inline-flex; align-items:center; justify-content:center; background:#f1f5f9; font-size:12px; }
    .sg-langkah-item.selesai .sg-langkah-nomor { background:#d1fae5; }
    .sg-langkah-item.aktif .sg-langkah-nomor { background:#059669; color:#fff; }

    @media(max-width:600px) {
        .alur-daftar { padding:24px 14px 36px; }
        .alur-daftar section.card { padding:18px; }
        .alur-navigasi { flex-direction:column-reverse; align-items:stretch; }
        .alur-navigasi .kanan { flex-direction:column-reverse; }
        .alur-navigasi .btn { width:100%; }
    }
</style>
