<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tinjau Pendaftaran - ScholarGO</title>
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
        .steps { display:flex; gap:10px; margin:20px 0; }.step { flex:1; padding:12px; border-radius:10px; background:#fff; border:1px solid #e5e7eb; color:var(--muted); font-size:12px; font-weight:600; }.step.active { border-color:#6ee7b7; background:#ecfdf5; color:var(--green); }
        .card { background:#fff; border:1px solid #e5e7eb; border-radius:16px; padding:24px; margin-bottom:18px; }
        h2 { font-size:16px; margin:0 0 16px; }.scholarship { color:var(--green); font-weight:600; }
        dl { display:grid; grid-template-columns:200px 1fr; gap:12px 20px; margin:0; font-size:13px; }
        dt { color:var(--muted); } dd { margin:0; font-weight:600; overflow-wrap:anywhere; }
        .motivation { white-space:pre-wrap; line-height:1.6; font-weight:400; }
        .confirm { display:flex; align-items:flex-start; gap:10px; color:#334155; font-size:13px; line-height:1.5; }
        .confirm input { margin-top:3px; accent-color:var(--green-btn); }
        .actions { display:flex; justify-content:space-between; align-items:center; gap:12px; }
        .btn { border:0; border-radius:9px; padding:12px 18px; font:inherit; font-size:13px; font-weight:700; cursor:pointer; }
        .primary { background:var(--green-btn); color:#fff; }.secondary { background:#fff; border:1px solid #cbd5e1; color:#334155; }
        @media(max-width:600px) { header{padding:15px 18px} main{margin-top:24px;padding:0 14px 36px}.card{padding:18px}dl{grid-template-columns:1fr;gap:4px}dd{margin-bottom:8px}.steps{gap:6px}.step{padding:10px 6px;text-align:center;font-size:10px}.actions{align-items:stretch;flex-direction:column-reverse}.btn{width:100%} }
    </style>
</head>
<body>
<?php echo $__env->make('partials.student-header', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<main>
    <a class="back" href="<?php echo e(route('student.applications.create', $scholarship)); ?>">← Kembali ke formulir</a>
    <h1>Tinjau Pendaftaran</h1>
    <p class="subtitle">Pastikan data di bawah ini benar sebelum mengirim.</p>
    <div class="steps"><div class="step">1 · Isi formulir</div><div class="step active">2 · Tinjau data</div><div class="step">3 · Kirim</div></div>

    <section class="card">
        <h2>Beasiswa yang dipilih</h2>
        <div class="scholarship"><?php echo e($scholarship->name); ?></div>
        <div style="margin-top:6px;color:var(--muted);font-size:12px">Penyelenggara: <?php echo e($scholarship->organizer); ?></div>
    </section>

    <section class="card">
        <h2>Data pendaftar</h2>
        <dl>
            <dt>Nama lengkap</dt><dd><?php echo e($applicant['name']); ?></dd>
            <dt>Email</dt><dd><?php echo e($applicant['email']); ?></dd>
            <dt>NIM</dt><dd><?php echo e($applicant['nim']); ?></dd>
            <dt>Kampus</dt><dd><?php echo e($applicant['kampus']); ?></dd>
            <dt>Program studi</dt><dd><?php echo e($applicant['program_studi']); ?> (<?php echo e($applicant['jenjang']); ?>)</dd>
            <dt>Nomor telepon</dt><dd><?php echo e($applicant['phone']); ?></dd>
            <dt>IPK</dt><dd><?php echo e($applicant['ipk'] !== null ? number_format((float) $applicant['ipk'], 2) : 'Belum diisi'); ?></dd>
            <dt>Semester</dt><dd><?php echo e($applicant['semester'] ?? 'Belum diisi'); ?></dd>
            <dt>Tanggal lahir</dt><dd><?php echo e(\Illuminate\Support\Carbon::parse($applicant['tanggal_lahir'])->translatedFormat('d F Y')); ?></dd>
            <dt>Alamat</dt><dd><?php echo e($applicant['alamat']); ?></dd>
            <dt>Alasan mendaftar</dt><dd class="motivation"><?php echo e($applicant['motivation']); ?></dd>
        </dl>
    </section>

    <?php $__errorArgs = ['application'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div role="alert" style="margin-bottom:12px;color:#b91c1c;font-size:12px"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    <div style="display:flex;justify-content:flex-end;margin-bottom:12px">
        <form method="POST" action="<?php echo e(route('student.applications.drafts.store', $scholarship)); ?>">
            <?php echo csrf_field(); ?>
            <?php $__currentLoopData = ['nim', 'kampus', 'program_studi', 'jenjang', 'phone', 'tanggal_lahir', 'alamat', 'motivation']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $field): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <input type="hidden" name="<?php echo e($field); ?>" value="<?php echo e($data[$field]); ?>">
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <button class="btn secondary" type="submit">Simpan perubahan sebagai draf</button>
        </form>
    </div>
    <form method="POST" action="<?php echo e(route('student.applications.submit', $scholarship)); ?>">
        <?php echo csrf_field(); ?>
        <section class="card">
            <label class="confirm">
                <input type="checkbox" name="confirmation" value="1" required>
                <span>Saya menyatakan data pendaftaran ini benar dan bersedia mengirimkannya untuk ditinjau.</span>
            </label>
            <?php $__errorArgs = ['confirmation'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div style="margin-top:8px;color:#b91c1c;font-size:12px"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </section>
        <div class="actions">
            <a class="btn secondary" href="<?php echo e(route('student.applications.create', $scholarship)); ?>">Ubah data</a>
            <button class="btn primary" type="submit">Kirim Pendaftaran →</button>
        </div>
    </form>
</main>
</body>
</html>
<?php /**PATH C:\laragon\www\EDUGO_SCHOLARGO\resources\views/student/applications/review.blade.php ENDPATH**/ ?>