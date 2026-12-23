{{--
    Pop-up beranimasi "... berhasil dihapus" atau "... berhasil dibatalkan". Muncul kalau controller
    mengirim ->with('dihapus', 'nama') atau ->with('dibatalkan', 'nama'), lalu menutup sendiri.
    Klik untuk menutup lebih cepat.
--}}
@if (session('dihapus') || session('dibatalkan'))
    <div class="popup-dihapus" id="popup-dihapus" role="status">
        <div class="popup-kartu">
            <svg viewBox="0 0 64 64" aria-hidden="true">
                <circle class="popup-lingkaran" cx="32" cy="32" r="28" pathLength="100" />
                <path class="popup-centang" d="M20 33l8.5 8.5L45 25" pathLength="100" />
            </svg>
            <p><strong>{{ session('dibatalkan') ?? session('dihapus') }}</strong> berhasil {{ session('dibatalkan') ? 'dibatalkan' : 'dihapus' }}</p>
        </div>
    </div>
    <style>
        .popup-dihapus { position:fixed; inset:0; z-index:2000; display:flex; align-items:center; justify-content:center; padding:20px; pointer-events:none; animation:popup-selesai .3s ease 3s forwards; }
        .popup-dihapus .popup-kartu {
            width:min(340px,100%); padding:28px 24px; border:1px solid #e5e7eb; border-radius:20px; background:#fff; color:#0f2744;
            box-shadow:0 24px 60px rgba(15,39,68,.25); text-align:center; cursor:pointer; pointer-events:auto;
            font-family:'Plus Jakarta Sans',system-ui,sans-serif; animation:popup-masuk .45s cubic-bezier(.34,1.56,.64,1) both;
        }
        .popup-dihapus svg { display:block; width:72px; height:72px; margin:0 auto 16px; fill:none; stroke:#059669; stroke-width:4; stroke-linecap:round; stroke-linejoin:round; }
        .popup-dihapus .popup-lingkaran { fill:#ecfdf5; stroke-dasharray:100; animation:popup-gambar .5s ease-out .2s both; }
        .popup-dihapus .popup-centang { stroke-dasharray:100; animation:popup-gambar .3s ease-out .65s both; }
        .popup-dihapus p { margin:0; font-size:16px; line-height:1.5; overflow-wrap:anywhere; }
        @keyframes popup-masuk { from { opacity:0; transform:translateY(24px) scale(.8); } }
        @keyframes popup-gambar { from { stroke-dashoffset:101; } to { stroke-dashoffset:0; } }
        @keyframes popup-selesai { to { opacity:0; visibility:hidden; } }
        @media (prefers-reduced-motion:reduce) {
            .popup-dihapus .popup-kartu, .popup-dihapus .popup-lingkaran, .popup-dihapus .popup-centang { animation:none; }
        }
    </style>
    <script>
        document.querySelector('#popup-dihapus .popup-kartu').addEventListener('click', function () {
            document.getElementById('popup-dihapus').remove();
        });
    </script>
@endif
