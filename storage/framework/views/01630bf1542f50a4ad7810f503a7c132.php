<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['stages' => collect()]));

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

foreach (array_filter((['stages' => collect()]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<div class="bg-white rounded-lg p-4 shadow">
    <div class="flex items-center justify-between mb-3">
        <h2 class="text-lg font-semibold">SLA Pelayanan BPHTB</h2>
        <span class="text-xs uppercase tracking-wide text-gray-500">Notaris → Kabid</span>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full text-sm text-left">
            <thead>
                <tr class="text-xs font-semibold uppercase text-gray-500 border-b">
                    <th class="py-2 pr-4">Tahap</th>
                    <th class="py-2 pr-4">Rata-rata Durasi</th>
                    <th class="py-2">Jumlah Log</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $stages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stage): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr class="border-b last:border-b-0">
                        <td class="py-3 pr-4 font-medium text-gray-800"><?php echo e($stage['label']); ?></td>
                        <td class="py-3 pr-4">
                            <?php if(! is_null($stage['average_duration'])): ?>
                                <?php
                                    $seconds = (int) round($stage['average_duration']);
                                    $humanReadable = \Carbon\CarbonInterval::seconds($seconds)->cascade()->forHumans(['short' => true]);
                                ?>
                                <div class="font-semibold text-gray-900"><?php echo e($humanReadable); ?></div>
                                <div class="text-xs text-gray-500">≈ <?php echo e(number_format($seconds / 3600, 2)); ?> jam</div>
                            <?php else: ?>
                                <span class="text-sm text-gray-400 italic">Belum ada data</span>
                            <?php endif; ?>
                        </td>
                        <td class="py-3 text-gray-700"><?php echo e(number_format($stage['total_logs'])); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>
</div><?php /**PATH C:\xampp\htdocs\BPHTB-main\resources\views/components/admin/sla-table.blade.php ENDPATH**/ ?>