<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Formulir Pendaftaran - ScholarGO</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root { --green:#047857; --green-btn:#059669; --navy:#0f2744; --bg:#f5f7fb; --muted:#6b7280; }
        * { box-sizing:border-box; }
        body { margin:0; font-family:'Plus Jakarta Sans',system-ui,sans-serif; background:var(--bg); color:var(--navy); }
        a { color:inherit; text-decoration:none; }
        header { background:#fff; border-bottom:1px solid #e5e7eb; min-height:64px; padding:12px 32px; display:flex; align-items:center; }
        .logo { font-size:20px; font-weight:700; }.logo b { color:var(--green-btn); font-weight:500; }
        main { max-width:900px; margin:32px auto; padding:0 20px 48px; }
        .back { color:var(--green); font-size:13px; font-weight:600; }
        h1 { margin:20px 0 6px; font-size:26px; }.subtitle { color:var(--muted); font-size:14px; margin:0 0 22px; }
        .steps { display:flex; gap:10px; margin:20px 0; }
        .step { flex:1; padding:12px; border-radius:10px; background:#fff; border:1px solid #e5e7eb; color:var(--muted); font-size:12px; font-weight:600; }
        .step.active { border-color:#6ee7b7; background:#ecfdf5; color:var(--green); }
        .card { background:#fff; border:1px solid #e5e7eb; border-radius:16px; padding:24px; margin-bottom:18px; }
        h2 { font-size:16px; margin:0 0 16px; }.scholarship { color:var(--green); font-weight:600; }
        .grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:16px; }
        label { display:block; font-size:12px; font-weight:600; margin-bottom:7px; }
        input,select,textarea { display:block; width:100%; border:1px solid #cbd5e1; border-radius:9px; padding:11px 12px; color:#1f2937; font:inherit; font-size:13px; background:#fff; }
        textarea { min-height:115px; resize:vertical; }.field.full { grid-column:1/-1; }
        .hint { color:var(--muted); font-size:11px; margin-top:6px; }.error { color:#b91c1c; font-size:11px; margin-top:5px; }
        .readonly { background:#f8fafc; }
        .actions { display:flex; justify-content:space-between; align-items:center; gap:12px; }
        .btn { border:0; border-radius:9px; padding:12px 18px; font:inherit; font-size:13px; font-weight:700; cursor:pointer; }
        .primary { background:var(--green-btn); color:#fff; }.secondary { background:#fff; border:1px solid #cbd5e1; color:#334155; }
        @media(max-width:600px) { header{padding:15px 18px} main{margin-top:24px;padding:0 14px 36px}.grid{grid-template-columns:1fr}.field.full{grid-column:auto}.card{padding:18px}.steps{gap:6px}.step{padding:10px 6px;text-align:center;font-size:10px}.actions{align-items:stretch;flex-direction:column-reverse}.btn{width:100%} }
    </style>
</head>
<body>
<header><?php echo $__env->make('partials.brand', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></header>
<main>
    <a class="back" href="<?php echo e(route('student.scholarships.show', $scholarship)); ?>">← Kembali ke detail beasiswa</a>
    <?php if(session('application_error')): ?>
        <div role="alert" style="margin-top:16px;padding:12px 16px;background:#fffbeb;border:1px solid #fde68a;border-radius:10px;color:#92400e;font-size:13px"><?php echo e(session('application_error')); ?></div>
    <?php endif; ?>
    <h1>Formulir Pendaftaran</h1>
    <p class="subtitle">Lengkapi dan tinjau data sebelum mengirim pendaftaran.</p>
    <div class="steps"><div class="step active">1 · Isi formulir</div><div class="step">2 · Tinjau data</div><div class="step">3 · Kirim</div></div>

    <form method="POST" action="<?php echo e(route('student.applications.review', $scholarship)); ?>">
        <?php echo csrf_field(); ?>
        <section class="card">
            <h2>Beasiswa yang dipilih</h2>
            <div class="scholarship"><?php echo e($scholarship->name); ?></div>
            <div class="hint">Penyelenggara: <?php echo e($scholarship->organizer); ?></div>
            <?php if($isRegistrationOpen): ?>
                <div class="hint">Periode pendaftaran sedang dibuka.</div>
            <?php else: ?>
                <div class="hint" style="color:#b45309">Periode pendaftaran sudah ditutup. Draf tetap bisa disimpan, tetapi belum bisa dikirim.</div>
            <?php endif; ?>
        </section>

        <section class="card">
            <h2>Data diri dan akademik</h2>
            <p class="hint" style="margin-bottom:16px">Data ini diambil dari profil. <a href="<?php echo e(route('profile.edit')); ?>" style="color:#047857;text-decoration:underline">Ubah di profil</a> jika ada data yang perlu diperbarui.</p>
            <div class="grid">
                <div class="field"><label>Nama lengkap</label><input class="readonly" readonly value="<?php echo e(auth()->user()->name); ?>"></div>
                <div class="field"><label>Email</label><input class="readonly" readonly value="<?php echo e(auth()->user()->email); ?>"></div>
                <?php $__currentLoopData = [
                    'nim' => ['NIM', 'text', 'contoh: 123456789'],
                    'kampus' => ['Nama kampus', 'text', 'Nama perguruan tinggi'],
                    'program_studi' => ['Program studi', 'text', 'Program studi yang sedang ditempuh'],
                    'phone' => ['Nomor telepon', 'tel', 'Nomor yang dapat dihubungi'],
                    'jenjang' => ['Jenjang studi', 'text', 'Belum diisi di profil'],
                    'tanggal_lahir' => ['Tanggal lahir', 'date', ''],
                    'alamat' => ['Alamat domisili', 'text', 'Alamat lengkap'],
                ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $field => [$label, $type, $placeholder]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="field <?php echo e($field === 'alamat' ? 'full' : ''); ?>">
                        <label for="<?php echo e($field); ?>"><?php echo e($label); ?> <span style="color:#dc2626">*</span></label>
                        <input id="<?php echo e($field); ?>" name="<?php echo e($field); ?>" class="readonly" type="<?php echo e($type); ?>" value="<?php echo e($field === 'tanggal_lahir' ? $profile->tanggal_lahir?->format('Y-m-d') : ($profile->$field ?? '')); ?>" readonly>
                        <?php $__errorArgs = [$field];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="error"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <div class="field"><label>IPK saat ini</label><input class="readonly" value="<?php echo e($profile->ipk ?? ''); ?>" readonly><div class="hint">Diambil dari profil dan digunakan untuk memeriksa syarat.</div></div>
                <div class="field"><label>Semester saat ini</label><input class="readonly" value="<?php echo e($profile->semester ?? ''); ?>" readonly><div class="hint">Diambil dari profil dan digunakan untuk memeriksa syarat.</div></div>
                <div class="field full">
                    <label for="motivation">Alasan mendaftar beasiswa ini <span style="color:#dc2626">*</span></label>
                    <textarea id="motivation" name="motivation" minlength="20" maxlength="2000" placeholder="Ceritakan alasan dan tujuanmu mendaftar (20–2.000 karakter)." required><?php echo e(old('motivation', $values['motivation'] ?? '')); ?></textarea>
                    <?php $__errorArgs = ['motivation'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="error"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
            </div>
        </section>

        <div class="actions">
            <a class="btn secondary" href="<?php echo e(route('student.applications.drafts.index')); ?>">Draf Saya</a>
            <div style="display:flex;gap:10px;flex-wrap:wrap;justify-content:flex-end">
                <button class="btn secondary" type="submit" formaction="<?php echo e(route('student.applications.drafts.store', $scholarship)); ?>" formnovalidate>Simpan sebagai draf</button>
                <button class="btn primary" type="submit">Tinjau Pendaftaran →</button>
            </div>
        </div>
    </form>
</main>
</body>
</html>
<?php /**PATH C:\laragon\www\EDUGO_SCHOLARGO\resources\views/student/applications/create.blade.php ENDPATH**/ ?>