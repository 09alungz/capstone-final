<!-- Top Navigation Bar -->
<header class="sticky top-0 z-40 bg-white border-b border-gray-200">
    <div class="flex items-center justify-between px-6 py-4">
        <!-- Page Title -->
        <div>
            <h2 class="text-xl font-semibold text-gray-900"><?php echo $__env->yieldContent('page-title', 'Dashboard'); ?></h2>
        </div>
        
        <!-- Right Side -->
        <div class="flex items-center gap-4">
            <!-- Date -->
            <div class="text-sm text-gray-500">
                <?php echo e(now()->translatedFormat('l, d F Y')); ?>

            </div>
            
            <!-- Notifications -->
            <div x-data="{ open: false }" class="relative">
                <button @click="open = !open" class="relative p-2 text-gray-600 hover:bg-gray-100 rounded-lg transition-colors">
                    <i data-lucide="bell" class="w-5 h-5"></i>
                    <?php
                        $unreadCount = \App\Models\Notification::unread()->count();
                    ?>
                    <?php if($unreadCount > 0): ?>
                        <span class="absolute -top-1 -right-1 w-5 h-5 bg-red-500 text-white text-xs rounded-full flex items-center justify-center">
                            <?php echo e($unreadCount > 9 ? '9+' : $unreadCount); ?>

                        </span>
                    <?php endif; ?>
                </button>
                
                <!-- Dropdown -->
                <div x-show="open" @click.away="open = false" x-transition
                     class="absolute right-0 mt-2 w-80 bg-white rounded-lg shadow-lg border border-gray-200 py-2">
                    <div class="px-4 py-2 border-b border-gray-200 flex items-center justify-between">
                        <span class="font-semibold text-gray-900">Notifikasi</span>
                        <a href="<?php echo e(route('notifications.index')); ?>" class="text-sm text-primary hover:underline">Lihat Semua</a>
                    </div>
                    
                    <?php
                        $latestNotifications = \App\Models\Notification::latest()->take(5)->get();
                    ?>
                    
                    <?php $__empty_1 = true; $__currentLoopData = $latestNotifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notification): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="px-4 py-3 hover:bg-gray-50 border-b border-gray-100 last:border-0">
                            <div class="flex items-start gap-3">
                                <div class="w-2 h-2 mt-2 rounded-full <?php echo e($notification->is_read ? 'bg-gray-300' : 'bg-primary'); ?>"></div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium text-gray-900"><?php echo e($notification->title); ?></p>
                                    <p class="text-xs text-gray-500 truncate"><?php echo e($notification->message); ?></p>
                                    <p class="text-xs text-gray-400 mt-1"><?php echo e($notification->time_ago); ?></p>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="px-4 py-8 text-center text-gray-500">
                            <i data-lucide="bell-off" class="w-8 h-8 mx-auto mb-2 opacity-50"></i>
                            <p class="text-sm">Tidak ada notifikasi</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- User Menu -->
            <div x-data="{ open: false }" class="relative">
                <button @click="open = !open" class="flex items-center gap-2 p-2 hover:bg-gray-100 rounded-lg transition-colors">
                    <div class="w-8 h-8 bg-primary rounded-full flex items-center justify-center">
                        <span class="text-white text-sm font-medium"><?php echo e(substr(Auth::user()->name, 0, 1)); ?></span>
                    </div>
                    <span class="text-sm text-gray-700"><?php echo e(Auth::user()->name); ?></span>
                    <i data-lucide="chevron-down" class="w-4 h-4 text-gray-600"></i>
                </button>
                
                <div x-show="open" @click.away="open = false" x-transition
                     class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-gray-200 py-2">
                    <div class="px-4 py-2 border-b border-gray-100">
                        <p class="text-sm font-medium text-gray-900"><?php echo e(Auth::user()->name); ?></p>
                        <p class="text-xs text-gray-500"><?php echo e(Auth::user()->email); ?></p>
                        <span class="inline-block mt-1 px-2 py-0.5 text-xs rounded-full <?php echo e(Auth::user()->role === 'admin' ? 'bg-purple-100 text-purple-700' : 'bg-blue-100 text-blue-700'); ?>">
                            <?php echo e(ucfirst(Auth::user()->role)); ?>

                        </span>
                    </div>
                    <a href="<?php echo e(route('settings.index')); ?>" class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                        <i data-lucide="settings" class="w-4 h-4"></i>
                        Pengaturan
                    </a>
                    <hr class="my-2">
                    <form method="POST" action="<?php echo e(route('logout')); ?>">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="w-full flex items-center gap-2 px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                            <i data-lucide="log-out" class="w-4 h-4"></i>
                            Keluar
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</header>
<?php /**PATH C:\Users\andre\Downloads\laravel-pos\resources\views/layouts/navbar.blade.php ENDPATH**/ ?>