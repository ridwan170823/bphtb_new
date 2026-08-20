<nav class="bg-white shadow border-b border-gray-200 mb-6">
    <?php
        $segments = explode('-', str_replace('_', ' ', request()->segment(1)));
        $title = collect($segments)->map(fn($s) => ucfirst($s))->implode(' ');
    ?>
    <div class="flex items-center justify-between p-4">
        <div class="flex items-center space-x-3">
            <button onclick="toggleSidebar()" class="md:hidden text-gray-600 hover:text-blue-600">
                <i class="bi bi-list text-2xl"></i>
            </button>
            <div>
                <h1 class="text-xl md:text-2xl font-bold text-gray-800"><?php echo e($title); ?></h1>
                <p class="text-xs md:text-sm text-gray-500 mt-1">Selamat datang di halaman <?php echo e(strtolower($title)); ?>.</p>
            </div>
        </div>
        <div class="flex items-center space-x-4">
            <?php echo $__env->yieldPushContent('header-actions'); ?>
             <div class="relative">
                <button id="notificationButton" class="relative text-gray-600 hover:text-blue-600">
                    <i class="bi bi-bell text-2xl"></i>
                    <?php if(Auth::user()->unreadNotifications->count()): ?>
                        <span class="absolute -top-1 -right-1 inline-flex items-center justify-center px-1 text-xs font-bold leading-none text-white bg-red-600 rounded-full"><?php echo e(Auth::user()->unreadNotifications->count()); ?></span>
                    <?php endif; ?>
                </button>
                 <div id="notificationDropdown" class="hidden absolute right-0 mt-2 w-72 bg-white rounded-md ring-1 ring-black ring-opacity-5 max-h-64 overflow-y-auto transform transition origin-top-right scale-95 opacity-0">
                    <?php $__empty_1 = true; $__currentLoopData = Auth::user()->notifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notification): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="px-4 py-2 hover:bg-gray-100">
                            <span class="text-sm text-gray-700"><?php echo e($notification->data['message'] ?? ''); ?></span>
                             <?php if(!empty($notification->data['url'])): ?>
                                <a href="<?php echo e($notification->data['url']); ?>" class="block text-xs text-blue-600 hover:underline mt-1" target="_blank" rel="noopener">
                                    Unduh sertifikat
                                </a>
                            <?php endif; ?>
                            <span class="block text-xs text-gray-400"><?php echo e($notification->created_at->diffForHumans()); ?></span>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="px-4 py-2 text-sm text-gray-500">Tidak ada notifikasi.</div>
                    <?php endif; ?>
                </div>
            </div>
            <div class="flex items-center">
                <div class="bg-blue-600 text-white w-8 h-8 rounded-full flex items-center justify-center font-bold">
                    <?php echo e(strtoupper(substr(Auth::user()->name, 0, 2))); ?>

                </div>
                <span class="ml-2 text-sm font-medium text-gray-700 hidden sm:block"><?php echo e(Auth::user()->name); ?></span>
            </div>
        </div>
    </div>
    <?php $__env->startPush('header-scripts'); ?>
    <script>
        document.addEventListener('click', function(event) {
            const button = document.getElementById('notificationButton');
            const dropdown = document.getElementById('notificationDropdown');
            if (button && button.contains(event.target)) {
               const isHidden = dropdown.classList.contains('hidden');
                if (isHidden) {
                    dropdown.classList.remove('hidden', 'scale-95', 'opacity-0');
                    dropdown.classList.add('scale-100', 'opacity-100', 'shadow-lg');
                } else {
                    dropdown.classList.add('hidden', 'scale-95', 'opacity-0');
                    dropdown.classList.remove('scale-100', 'opacity-100', 'shadow-lg');
                }
            } else if (dropdown && !dropdown.contains(event.target)) {
               dropdown.classList.add('hidden', 'scale-95', 'opacity-0');
                dropdown.classList.remove('scale-100', 'opacity-100', 'shadow-lg');
            }
        });
    </script>
    <?php $__env->stopPush(); ?>
    <?php echo $__env->yieldPushContent('header-scripts'); ?>
</nav><?php /**PATH C:\xampp\htdocs\BPHTB-main\resources\views/layouts/header.blade.php ENDPATH**/ ?>