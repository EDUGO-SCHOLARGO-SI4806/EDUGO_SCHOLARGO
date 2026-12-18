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
    $classes = match ($user->role) {
        'admin'         => 'bg-blue-100 text-blue-700',
        'penyelenggara' => 'bg-amber-100 text-amber-700',
        default         => 'bg-gray-100 text-gray-700',
    };
?>

<span class="inline-block rounded-full px-2.5 py-0.5 text-xs font-medium <?php echo e($classes); ?>">
    <?php echo e($user->roleLabel()); ?>

</span><?php /**PATH C:\Users\DANN\Downloads\EDUGO_SCHOLARGO_final\resources\views\components\role-badge.blade.php ENDPATH**/ ?>