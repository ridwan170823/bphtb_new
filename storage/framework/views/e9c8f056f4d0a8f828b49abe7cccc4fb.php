<?php $__env->startSection('content'); ?>
<div class="p-6 space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Laporan SLA Pemeriksaan &amp; Penerbitan Kode Billing</h1>
        <p class="text-gray-600 mt-1">
            Batas waktu pemeriksaan dihitung sejak persetujuan akhir Kepala BKD:
            nilai transaksi <strong>wajar</strong> maksimal <strong>1 hari</strong>,
            <strong>tidak wajar</strong> maksimal <strong>3 hari</strong>.
        </p>
    </div>

    <?php
        $cards = [
            'LEWAT_BATAS' => ['label' => 'Lewat Batas Waktu', 'gradient' => 'from-rose-500 to-rose-700', 'icon' => 'bi-exclamation-triangle'],
            'DALAM_BATAS' => ['label' => 'Dalam Batas Waktu', 'gradient' => 'from-amber-500 to-amber-700', 'icon' => 'bi-hourglass-split'],
            'MENUNGGU_PENILAIAN' => ['label' => 'Menunggu Penilaian', 'gradient' => 'from-sky-500 to-sky-700', 'icon' => 'bi-inboxes'],
            'SELESAI_TEPAT_WAKTU' => ['label' => 'Selesai Tepat Waktu', 'gradient' => 'from-emerald-500 to-emerald-700', 'icon' => 'bi-check-circle'],
            'SELESAI_TERLAMBAT' => ['label' => 'Selesai Terlambat', 'gradient' => 'from-orange-500 to-orange-700', 'icon' => 'bi-clock-history'],
        ];
    ?>

    <div class="grid grid-cols-1 gap-4 md:grid-cols-3 xl:grid-cols-5">
        <?php $__currentLoopData = $cards; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $card): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="p-4 rounded-xl shadow-lg text-white bg-gradient-to-r <?php echo e($card['gradient']); ?> flex items-center gap-4">
                <div class="text-3xl"><i class="bi <?php echo e($card['icon']); ?>"></i></div>
                <div>
                    <p class="text-sm opacity-90"><?php echo e($card['label']); ?></p>
                    <p class="text-2xl font-bold"><?php echo e(number_format($summary[$key] ?? 0)); ?></p>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <form method="GET" class="flex flex-wrap items-end gap-2">
        <input type="text" name="search" value="<?php echo e(request('search')); ?>" placeholder="Cari No Urut" class="border rounded px-2 py-1 text-xs">
        <select name="sla_status" class="border rounded px-2 py-1 text-xs">
            <option value="">Semua Status SLA</option>
            <?php $__currentLoopData = $statusLabels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($value); ?>" <?php if(request('sla_status') == $value): echo 'selected'; endif; ?>><?php echo e($label); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <button type="submit" class="px-3 py-1 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold rounded">Filter</button>
    </form>

    <div class="overflow-x-auto bg-white shadow rounded-xl border border-gray-200">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50 text-gray-600 uppercase text-xs font-bold">
                <tr>
                    <th class="px-4 py-3 text-left">No Urut</th>
                    <th class="px-4 py-3 text-left">Nilai Transaksi</th>
                    <th class="px-4 py-3 text-left">Mulai Pemeriksaan</th>
                    <th class="px-4 py-3 text-left">Batas Waktu</th>
                    <th class="px-4 py-3 text-left">Kode Billing Terbit</th>
                    <th class="px-4 py-3 text-left">Status SLA</th>
                    <th class="px-4 py-3 text-left">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php $__empty_1 = true; $__currentLoopData = $billings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $billing): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <?php
                        $rowClass = match ($billing->_sla_status) {
                            'LEWAT_BATAS', 'SELESAI_TERLAMBAT' => 'bg-red-50',
                            'DALAM_BATAS' => 'bg-amber-50',
                            default => '',
                        };
                        $badgeClass = match ($billing->_sla_status) {
                            'LEWAT_BATAS' => 'bg-red-100 text-red-800',
                            'SELESAI_TERLAMBAT' => 'bg-orange-100 text-orange-800',
                            'DALAM_BATAS' => 'bg-amber-100 text-amber-800',
                            'SELESAI_TEPAT_WAKTU' => 'bg-emerald-100 text-emerald-800',
                            default => 'bg-sky-100 text-sky-800',
                        };
                    ?>
                    <tr class="<?php echo e($rowClass); ?> hover:bg-gray-100 transition">
                        <td class="px-4 py-3 font-medium text-gray-900"><?php echo e($billing->pelayanan_id); ?></td>
                        <td class="px-4 py-3"><?php echo e($billing->nilai_transaksi ?? '-'); ?></td>
                        <td class="px-4 py-3"><?php echo e(optional($billing->_mulai)->format('d-m-Y H:i') ?? '-'); ?></td>
                        <td class="px-4 py-3"><?php echo e(optional($billing->_batas_waktu)->format('d-m-Y H:i') ?? '-'); ?></td>
                        <td class="px-4 py-3"><?php echo e(optional($billing->tgl_terbit_billing)->format('d-m-Y H:i') ?? 'Belum terbit'); ?></td>
                        <td class="px-4 py-3">
                            <span class="inline-block px-2 py-1 text-xs font-medium rounded <?php echo e($badgeClass); ?>">
                                <?php echo e($statusLabels[$billing->_sla_status] ?? $billing->_sla_status); ?>

                            </span>
                        </td>
                        <td class="px-4 py-3">
                            <a href="<?php echo e(route('pelayanan.billing.show', $billing->pelayanan_id)); ?>" class="inline-block px-3 py-1 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold rounded">
                                Detail
                            </a>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="7" class="px-4 py-6 text-center text-gray-500">Belum ada data untuk ditampilkan.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\BPHTB-main\resources\views/reports/sla.blade.php ENDPATH**/ ?>