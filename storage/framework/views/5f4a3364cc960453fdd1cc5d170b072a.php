<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pratinjau <?php echo e($doc->document_name); ?> - ScholarGO</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center p-6 font-sans text-gray-800">
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm max-w-lg w-full p-6 space-y-4">
        <div class="flex items-center gap-3">
            <div class="w-11 h-11 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
            </div>
            <div>
                <h1 class="text-base font-bold text-gray-900"><?php echo e($doc->document_name); ?></h1>
                <p class="text-xs text-gray-500"><?php echo e($doc->original_name ?: basename((string) $doc->file_path)); ?></p>
            </div>
        </div>

        <div class="rounded-xl bg-gray-50 border border-gray-200 p-4 text-xs space-y-2 text-gray-600">
            <div class="flex justify-between gap-2">
                <span class="text-gray-400">Lokasi File</span>
                <span class="font-mono text-gray-700 truncate"><?php echo e($doc->file_path); ?></span>
            </div>
            <div class="flex justify-between gap-2">
                <span class="text-gray-400">Tipe MIME</span>
                <span class="font-medium text-gray-700"><?php echo e($doc->mime_type ?? 'application/pdf'); ?></span>
            </div>
            <div class="flex justify-between gap-2">
                <span class="text-gray-400">Status Verifikasi</span>
                <span class="font-semibold text-gray-800"><?php echo e($doc->verificationLabel()); ?></span>
            </div>
        </div>

        <p class="text-xs text-gray-500 leading-relaxed">
            Pratinjau ini ditampilkan sebagai fallback karena berkas fisik dummy belum tersimpan di direktori storage lokal.
        </p>
    </div>
</body>
</html>
<?php /**PATH C:\Users\DANN\Downloads\EDUGO_SCHOLARGO_final\resources\views/applicants/document-preview.blade.php ENDPATH**/ ?>