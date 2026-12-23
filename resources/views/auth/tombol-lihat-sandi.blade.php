{{-- Tombol mata untuk menampilkan/menyembunyikan isi kolom kata sandi. Kirim 'target' = id kolomnya. --}}
<button type="button" class="js-lihat-sandi absolute inset-y-0 right-0 px-3.5 flex items-center text-gray-400 hover:text-gray-600"
        data-target="{{ $target }}" aria-label="Tampilkan kata sandi" aria-pressed="false" title="Tampilkan kata sandi">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
        <path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
        <path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
        <path class="js-coret hidden" d="M4 4l16 16" />
    </svg>
</button>
@once
    <script>
        document.addEventListener('click', function (event) {
            const tombol = event.target.closest('.js-lihat-sandi');
            if (!tombol) return;
            const kolom = document.getElementById(tombol.dataset.target);
            const tampil = kolom.type === 'password';
            const label = tampil ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi';
            kolom.type = tampil ? 'text' : 'password';
            tombol.setAttribute('aria-pressed', tampil);
            tombol.setAttribute('aria-label', label);
            tombol.title = label;
            tombol.querySelector('.js-coret').classList.toggle('hidden', !tampil);
        });
    </script>
@endonce
