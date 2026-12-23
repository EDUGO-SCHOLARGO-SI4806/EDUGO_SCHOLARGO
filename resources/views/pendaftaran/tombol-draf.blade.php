{{--
    Tombol simpan draf untuk langkah 2 dan 3, sama seperti di langkah 1 dan 4.
    Isian formulir tidak dikirim dari sini; saveDraft() memakai isian yang sudah ada.
--}}
<form method="POST" action="{{ route('student.applications.drafts.store', $beasiswaDidaftar) }}">
    @csrf
    <button type="submit" class="btn btn-kedua" dusk="simpan-draf">Simpan sebagai draf</button>
</form>
