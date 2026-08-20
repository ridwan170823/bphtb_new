<?php $__env->startSection('content'); ?>
<div class="p-6">
    <h1 class="text-2xl font-bold mb-6 text-gray-800 dark:text-white">Daftar Pengajuan Pelayanan</h1>

    <?php if(session('success')): ?>
        <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

     <?php if(isset($message)): ?>
        <div class="mb-4 p-3 bg-blue-100 text-blue-800 rounded">
            <?php echo e($message); ?>

        </div>
    <?php endif; ?>

    <div class="flex items-center justify-between mb-6">
        <a href="<?php echo e(route('notaris.pengajuan.create')); ?>"
           class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg shadow-sm transition">
            <i class="bi bi-plus-circle"></i> Tambah Pengajuan
        </a>
    </div>

    <!-- <div class="bg-white dark:bg-gray-800 shadow rounded-lg overflow-x-auto">
        <table class="min-w-full text-sm divide-y divide-gray-200 dark:divide-gray-700" id="pengajuanTable">
            <thead class="bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-200 uppercase text-xs font-bold">
                <tr>
                    <th class="px-4 py-3 text-left">No</th>
                    <th class="px-4 py-3 text-left">No Urut Surat</th>
                    <th class="px-4 py-3 text-left">NOP</th>
                    <th class="px-4 py-3 text-left">Nama SPPT</th>
                    <th class="px-4 py-3 text-left">Alamat OP</th>
                    <th class="px-4 py-3 text-left">Harga Transaksi</th>
                    <th class="px-4 py-3 text-left">Tanggal Verifikasi</th>
                    <th class="px-4 py-3 text-left">No. SSPD</th>
                    <th class="px-4 py-3 text-left">Status SSPD</th>
                    <th class="px-4 py-3 text-left">Status</th>
                     <th class="px-4 py-3 text-left">Catatan Penolakan</th>
                    <th class="px-4 py-3 text-left">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                <?php $__currentLoopData = $pengajuans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                        <td class="px-4 py-2 text-gray-800 dark:text-gray-100"><?php echo e($loop->iteration); ?></td>
                        <td class="px-4 py-3"><?php echo e($item->no_urut_p); ?></td>
                        
                        <td class="px-4 py-2 text-gray-800 dark:text-gray-100">
                            <?php echo e(str_pad($item->kd_propinsi ?? '', 2, '0', STR_PAD_LEFT) . '.' .
                                str_pad($item->kd_dati2 ?? '', 2, '0', STR_PAD_LEFT) . '.' .
                                str_pad($item->kd_kecamatan ?? '', 3, '0', STR_PAD_LEFT) . '.' .
                                str_pad($item->kd_kelurahan ?? '', 3, '0', STR_PAD_LEFT) . '.' .
                                str_pad($item->kd_blok ?? '', 3, '0', STR_PAD_LEFT) . '.' .
                                str_pad($item->no_urut ?? '', 4, '0', STR_PAD_LEFT) . '.' .
                                str_pad($item->kd_jns_op ?? '', 1, '0', STR_PAD_LEFT)); ?>

                        </td>

                        <td class="px-4 py-2 text-gray-800 dark:text-gray-100"><?php echo e($item->nama_sppt ?? '-'); ?></td>
                        <td class="px-4 py-2 text-gray-800 dark:text-gray-100"><?php echo e($item->alamat_op ?? '-'); ?></td>
                        <td class="px-4 py-2 text-gray-800 dark:text-gray-100">Rp <?php echo e(is_numeric($item->harga_trk) ? number_format($item->harga_trk, 0, ',', '.') : '-'); ?></td>
                        <td class="px-4 py-2 text-gray-800 dark:text-gray-100"><?php echo e($item->tgl_verifikasi ?? '-'); ?></td>
                        <td class="px-4 py-2 text-gray-800 dark:text-gray-100"><?php echo e($item->sspd->no_urut_surat ?? '-'); ?></td>
                        <td class="px-4 py-2 text-gray-800 dark:text-gray-100"><?php echo e($item->sspd->status_pembayaran ?? 'Belum terbit'); ?></td>
                        <td class="px-4 py-2 text-gray-800 dark:text-gray-100"><?php echo e($item->status ?? '-'); ?></td>
                         <td class="px-4 py-2 text-gray-800 dark:text-gray-100"><?php echo e($item->catatan_penolakan ?? '-'); ?></td>
                        <td class="px-4 py-2 whitespace-nowrap">
                            <a href="<?php echo e(route('notaris.pengajuan.show', $item->no_urut_p)); ?>"
                               class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded text-sm">Lihat</a>
                             <?php if(\Illuminate\Support\Str::startsWith($item->status, 'DITOLAK')): ?>
                                <a href="<?php echo e(route('notaris.pengajuan.edit', $item->no_urut_p)); ?>"
                                   class="bg-green-600 hover:bg-green-700 text-white px-3 py-1 rounded text-sm">Ajukan Ulang</a>
                            <?php else: ?>
                                <a href="<?php echo e(route('notaris.pengajuan.edit', $item->no_urut_p)); ?>"
                                   class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded text-sm">Edit</a>
                            <?php endif; ?>
                            <form action="<?php echo e(route('notaris.pengajuan.destroy', $item->no_urut_p)); ?>" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded text-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div> -->

    <h2 class="text-xl font-bold mt-10 mb-4 text-gray-800 dark:text-white">Riwayat SSPD</h2>
    <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">
        Daftar SSPD (semua tahun) untuk PPAT ini, diambil langsung dari data SSPD.
    </p>

    <div class="bg-white dark:bg-gray-800 shadow rounded-lg overflow-x-auto">
        <table class="min-w-full text-sm divide-y divide-gray-200 dark:divide-gray-700" id="sspdTable">
            <thead class="bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-200 uppercase text-xs font-bold">
                <tr>
                    <th class="px-4 py-3 text-left">No</th>
                    <th class="px-4 py-3 text-left">No Urut Surat</th>
                    <th class="px-4 py-3 text-left">Tahun Pajak</th>
                    <th class="px-4 py-3 text-left">Nama SPPT</th>
                    <th class="px-4 py-3 text-left">Alamat OP</th>
                    <th class="px-4 py-3 text-left">Harga Transaksi</th>
                    <th class="px-4 py-3 text-left">Tanggal Pelayanan</th>
                    <th class="px-4 py-3 text-left">Status</th>
                    <th class="px-4 py-3 text-left">Status Pembayaran</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                <?php $__currentLoopData = $sspds; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sspd): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                        <td class="px-4 py-2 text-gray-800 dark:text-gray-100"><?php echo e($loop->iteration); ?></td>
                       <td class="px-4 py-2 text-gray-800 dark:text-gray-100">
    <?php echo e(($sspd->thn_pajak ?? '-') . '.' . ($sspd->no_urut_p ?? '-')); ?>

</td>
                        <td class="px-4 py-2 text-gray-800 dark:text-gray-100"><?php echo e($sspd->thn_pajak ?? $sspd->tahun_p ?? '-'); ?></td>
                        <td class="px-4 py-2 text-gray-800 dark:text-gray-100"><?php echo e($sspd->nama_sppt ?? '-'); ?></td>
                        <td class="px-4 py-2 text-gray-800 dark:text-gray-100"><?php echo e($sspd->alamat_op ?? '-'); ?></td>
                        <td class="px-4 py-2 text-gray-800 dark:text-gray-100">Rp <?php echo e(is_numeric($sspd->harga_trk) ? number_format($sspd->harga_trk, 0, ',', '.') : '-'); ?></td>
                        <td class="px-4 py-2 text-gray-800 dark:text-gray-100"><?php echo e($sspd->tgl_pelayanan ?? '-'); ?></td>
                        <td class="px-4 py-2 text-gray-800 dark:text-gray-100"><?php echo e($sspd->status ?? '-'); ?></td>
                        <td class="px-4 py-2 text-gray-800 dark:text-gray-100">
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
    $(document).ready(function () {
        $('#pengajuanTable').DataTable({
            responsive: true,
            pageLength: 25,
            scrollX: true,
            columnDefs: [
                { targets: "_all", defaultContent: "-" }
            ],
            language: {
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
                infoEmpty: "Menampilkan 0 - 0 dari 0 data",
                infoFiltered: "(disaring dari _MAX_ total data)",
                emptyTable: "Tidak ada data tersedia.",
                zeroRecords: "Data tidak ditemukan.",
                paginate: {
                    next: "Berikutnya",
                    previous: "Sebelumnya"
                }
            }
        });

        $('#sspdTable').DataTable({
            responsive: true,
            pageLength: 25,
            scrollX: true,
            language: {
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
                infoEmpty: "Menampilkan 0 - 0 dari 0 data",
                infoFiltered: "(disaring dari _MAX_ total data)",
                emptyTable: "Belum ada data SSPD untuk PPAT ini.",
                zeroRecords: "Data tidak ditemukan.",
                paginate: {
                    next: "Berikutnya",
                    previous: "Sebelumnya"
                }
            }
        });
    });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\BPHTB-main\resources\views/notaris/pengajuan/index.blade.php ENDPATH**/ ?>