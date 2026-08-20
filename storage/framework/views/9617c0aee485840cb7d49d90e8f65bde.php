<?php $__env->startSection('content'); ?>
<div class="p-6">
    <h1 class="text-2xl font-bold mb-6 text-gray-800">Riwayat Pengajuan</h1>

    <?php if(isset($message)): ?>
        <div class="mb-4 p-3 bg-blue-100 text-blue-800 rounded">
            <?php echo e($message); ?>

        </div>
    <?php endif; ?>

    <div class="bg-white shadow rounded-lg overflow-x-auto">
        <table class="min-w-full text-sm divide-y divide-gray-200" id="riwayatTable">
            <thead class="bg-gray-100 text-gray-600 uppercase text-xs font-bold">
                <tr>
                    <th class="px-4 py-3 text-left">No</th>
                    <th class="px-4 py-3 text-left">No Urut Surat</th>
                    <th class="px-4 py-3 text-left">NOP</th>
                    <th class="px-4 py-3 text-left">Nama SPPT</th>
                    <th class="px-4 py-3 text-left">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                <?php $__currentLoopData = $pengajuans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pengajuan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td class="px-4 py-3"><?php echo e($loop->iteration); ?></td>
                        <td class="px-4 py-3"><?php echo e($pengajuan->no_urut_p); ?></td>
                        
                        <td class="px-4 py-2 text-gray-800 dark:text-gray-100">
                            <?php echo e(str_pad($pengajuan->kd_propinsi ?? '', 2, '0', STR_PAD_LEFT) . '.' .
                                str_pad($pengajuan->kd_dati2 ?? '', 2, '0', STR_PAD_LEFT) . '.' .
                                str_pad($pengajuan->kd_kecamatan ?? '', 3, '0', STR_PAD_LEFT) . '.' .
                                str_pad($pengajuan->kd_kelurahan ?? '', 3, '0', STR_PAD_LEFT) . '.' .
                                str_pad($pengajuan->kd_blok ?? '', 3, '0', STR_PAD_LEFT) . '.' .
                                str_pad($pengajuan->no_urut ?? '', 4, '0', STR_PAD_LEFT) . '.' .
                                str_pad($pengajuan->kd_jns_op ?? '', 1, '0', STR_PAD_LEFT)); ?>

                        </td>
                        <td class="px-4 py-3"><?php echo e($pengajuan->nama_sppt); ?></td>
                        <td class="px-4 py-3">
                            <?php if (isset($component)) { $__componentOriginal8c81617a70e11bcf247c4db924ab1b62 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8c81617a70e11bcf247c4db924ab1b62 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.status-badge','data' => ['status' => $pengajuan->status]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('status-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($pengajuan->status)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8c81617a70e11bcf247c4db924ab1b62)): ?>
<?php $attributes = $__attributesOriginal8c81617a70e11bcf247c4db924ab1b62; ?>
<?php unset($__attributesOriginal8c81617a70e11bcf247c4db924ab1b62); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8c81617a70e11bcf247c4db924ab1b62)): ?>
<?php $component = $__componentOriginal8c81617a70e11bcf247c4db924ab1b62; ?>
<?php unset($__componentOriginal8c81617a70e11bcf247c4db924ab1b62); ?>
<?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>

    <h2 class="text-xl font-bold mt-10 mb-4 text-gray-800">Riwayat SSPD</h2>
    <p class="text-sm text-gray-500 mb-4">Daftar SSPD (semua tahun) untuk PPAT ini.</p>

    <div class="bg-white shadow rounded-lg overflow-x-auto">
        <table class="min-w-full text-sm divide-y divide-gray-200" id="sspdHistoryTable">
            <thead class="bg-gray-100 text-gray-600 uppercase text-xs font-bold">
                <tr>
                    <th class="px-4 py-3 text-left">No</th>
                    <th class="px-4 py-3 text-left">No Urut Surat</th>
                    <th class="px-4 py-3 text-left">Tahun Pajak</th>
                    <th class="px-4 py-3 text-left">Nama SPPT</th>
                    <th class="px-4 py-3 text-left">Status</th>
                    <th class="px-4 py-3 text-left">Status Pembayaran</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                <?php $__currentLoopData = $sspds; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sspd): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td class="px-4 py-3"><?php echo e($loop->iteration); ?></td>
                        <td class="px-4 py-3"><?php echo e($sspd->no_urut_surat ?? '-'); ?></td>
                        <td class="px-4 py-3"><?php echo e($sspd->thn_pajak ?? $sspd->tahun_p ?? '-'); ?></td>
                        <td class="px-4 py-3"><?php echo e($sspd->nama_sppt ?? '-'); ?></td>
                        <td class="px-4 py-3"><?php echo e($sspd->status ?? '-'); ?></td>
                        <td class="px-4 py-3">
                            <?php if (isset($component)) { $__componentOriginal4180e614e435a39552d0f20657d6d3e1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4180e614e435a39552d0f20657d6d3e1 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.sspd-payment-badge','data' => ['status' => $sspd->status_pembayaran]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('sspd-payment-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($sspd->status_pembayaran)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal4180e614e435a39552d0f20657d6d3e1)): ?>
<?php $attributes = $__attributesOriginal4180e614e435a39552d0f20657d6d3e1; ?>
<?php unset($__attributesOriginal4180e614e435a39552d0f20657d6d3e1); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal4180e614e435a39552d0f20657d6d3e1)): ?>
<?php $component = $__componentOriginal4180e614e435a39552d0f20657d6d3e1; ?>
<?php unset($__componentOriginal4180e614e435a39552d0f20657d6d3e1); ?>
<?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script>
    const bphtbDataTableLanguage = {
        search: 'Cari:',
        lengthMenu: 'Tampilkan _MENU_ data',
        info: 'Menampilkan _START_ - _END_ dari _TOTAL_ data',
        infoEmpty: 'Menampilkan 0 - 0 dari 0 data',
        infoFiltered: '(disaring dari _MAX_ total data)',
        paginate: {
            next: 'Berikutnya',
            previous: 'Sebelumnya'
        }
    };

    new DataTable('#riwayatTable', {
        language: {
            ...bphtbDataTableLanguage,
            emptyTable: 'Belum ada riwayat pengajuan.',
            zeroRecords: 'Data tidak ditemukan.'
        }
    });
    new DataTable('#sspdHistoryTable', {
        language: {
            ...bphtbDataTableLanguage,
            emptyTable: 'Belum ada data SSPD untuk PPAT ini.',
            zeroRecords: 'Data tidak ditemukan.'
        }
    });
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\BPHTB-main\resources\views/notaris/riwayat.blade.php ENDPATH**/ ?>