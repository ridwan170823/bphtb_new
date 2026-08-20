<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['status']));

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

foreach (array_filter((['status']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    // Mapping kode status_pembayaran pada tabel bphtb.sspd:
    // 0 = Belum Lunas, 1 = Lunas
    $isLunas = (string) $status === '1';
    $label = is_null($status) ? '-' : ($isLunas ? 'Lunas' : 'Belum Lunas');
?>

<span class="px-2 py-1 text-xs font-semibold rounded-full
         <?php if(is_null($status)): ?> bg-gray-100 text-gray-500
         <?php elseif($isLunas): ?> bg-green-100 text-green-700
         <?php else: ?> bg-yellow-100 text-yellow-700 <?php endif; ?>">
    <?php echo e($label); ?>

</span>
<?php /**PATH C:\xampp\htdocs\BPHTB-main\resources\views/components/sspd-payment-badge.blade.php ENDPATH**/ ?>