<div class="h-full flex flex-col justify-between p-4">

    
    <div>
        <div class="flex items-center mb-6">
            <div class="bg-blue-600 text-white w-10 h-10 rounded-full flex items-center justify-center font-bold mr-3">
                <?php echo e(strtoupper(substr(Auth::user()->name, 0, 2))); ?>

            </div>
            <div>
                <div class="text-sm font-semibold text-gray-800"><?php echo e(Auth::user()->name); ?></div>
                <div class="text-xs text-gray-500 capitalize"><?php echo e(Auth::user()->role); ?></div>
            </div>
        </div>

        
        <p class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Menu</p>

        
        <ul class="space-y-1">
            <?php $__empty_1 = true; $__currentLoopData = $menus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $menu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
             <?php $isActive = request()->is(ltrim($menu->url, '/').'*'); ?>
                <li>
                    <a href="<?php echo e(url($menu->url)); ?>" class="flex items-center px-3 py-2 rounded-lg text-sm transition-colors duration-200 <?php echo e($isActive ? 'bg-blue-100 text-blue-700 font-semibold' : 'text-gray-700 hover:bg-blue-100 hover:text-blue-700'); ?>">
                        
                        <i class="<?php echo e($menu->icon); ?> mr-2 text-base"></i>
                        <span><?php echo e($menu->title); ?></span>
                    </a>
                </li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <li><span class="text-sm text-gray-400">Tidak ada menu</span></li>
            <?php endif; ?>
        </ul>
    </div>

    
    <div class="border-t pt-4">
        <form method="POST" action="<?php echo e(route('logout')); ?>">
            <?php echo csrf_field(); ?>
            <button type="submit" class="w-full flex items-center justify-center px-4 py-2 text-sm font-medium text-white bg-red-600 rounded-md hover:bg-red-700">
                <i class="bi bi-box-arrow-right mr-2"></i> Logout
            </button>
        </form>
    </div>
</div>
<?php /**PATH C:\xampp\htdocs\BPHTB-main\resources\views/layouts/sidebar.blade.php ENDPATH**/ ?>