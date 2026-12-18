<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['user']));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter((['user']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $classes = match ($user->verification_status) {
        'menunggu' => 'bg-yellow-100 text-yellow-800',
        'disetujui' => 'bg-green-100 text-green-700',
        'ditolak' => 'bg-red-100 text-red-700',
        default => null,
    };
?>

<?php if($classes): ?>
    <span class="inline-block rounded-full px-2.5 py-0.5 text-xs font-medium <?php echo e($classes); ?>">
        <?php echo e($user->verificationLabel()); ?>

    </span>
<?php else: ?>
    <span class="text-gray-400">-</span>
<?php endif; ?><?php /**PATH C:\Users\DANN\Downloads\EDUGO_SCHOLARGO_final\resources\views\components\status-badge.blade.php ENDPATH**/ ?>