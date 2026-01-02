<!-- Sidebar -->
<aside class="fixed left-0 top-0 h-full w-64 bg-white border-r border-gray-200 z-50">
    <!-- Logo -->
    <div class="p-6 border-b border-gray-200">
        <a href="<?php echo e(route('dashboard')); ?>" class="flex items-center gap-3">
            <div class="w-10 h-10 bg-primary rounded-lg flex items-center justify-center">
                <span class="text-white font-bold text-lg">TA</span>
            </div>
            <div>
                <h1 class="font-bold text-gray-900">Toko Amira</h1>
                <p class="text-xs text-gray-500">POS System</p>
            </div>
        </a>
    </div>
    
    <!-- Navigation -->
    <nav class="p-4 space-y-1">
        <a href="<?php echo e(route('dashboard')); ?>" 
           class="flex items-center gap-3 px-4 py-3 rounded-lg transition-colors <?php echo e(request()->routeIs('dashboard') ? 'bg-green-50 text-primary' : 'text-gray-600 hover:bg-gray-50'); ?>">
            <i data-lucide="layout-dashboard" class="w-5 h-5"></i>
            <span>Dashboard</span>
        </a>
        
        <a href="<?php echo e(route('pos.index')); ?>" 
           class="flex items-center gap-3 px-4 py-3 rounded-lg transition-colors <?php echo e(request()->routeIs('pos.*') ? 'bg-green-50 text-primary' : 'text-gray-600 hover:bg-gray-50'); ?>">
            <i data-lucide="shopping-cart" class="w-5 h-5"></i>
            <span>Kasir / POS</span>
        </a>
        
        <a href="<?php echo e(route('products.index')); ?>" 
           class="flex items-center gap-3 px-4 py-3 rounded-lg transition-colors <?php echo e(request()->routeIs('products.*') ? 'bg-green-50 text-primary' : 'text-gray-600 hover:bg-gray-50'); ?>">
            <i data-lucide="package" class="w-5 h-5"></i>
            <span>Produk</span>
        </a>
        
        <a href="<?php echo e(route('inventory.index')); ?>" 
           class="flex items-center gap-3 px-4 py-3 rounded-lg transition-colors <?php echo e(request()->routeIs('inventory.*') ? 'bg-green-50 text-primary' : 'text-gray-600 hover:bg-gray-50'); ?>">
            <i data-lucide="warehouse" class="w-5 h-5"></i>
            <span>Inventory</span>
        </a>
        
        <a href="<?php echo e(route('transactions.index')); ?>" 
           class="flex items-center gap-3 px-4 py-3 rounded-lg transition-colors <?php echo e(request()->routeIs('transactions.*') ? 'bg-green-50 text-primary' : 'text-gray-600 hover:bg-gray-50'); ?>">
            <i data-lucide="receipt" class="w-5 h-5"></i>
            <span>Transaksi</span>
        </a>
        
        <a href="<?php echo e(route('reports.index')); ?>" 
           class="flex items-center gap-3 px-4 py-3 rounded-lg transition-colors <?php echo e(request()->routeIs('reports.*') ? 'bg-green-50 text-primary' : 'text-gray-600 hover:bg-gray-50'); ?>">
            <i data-lucide="bar-chart-3" class="w-5 h-5"></i>
            <span>Laporan</span>
        </a>
        
        <div class="pt-4 border-t border-gray-200 mt-4">
            <a href="<?php echo e(route('settings.index')); ?>" 
               class="flex items-center gap-3 px-4 py-3 rounded-lg transition-colors <?php echo e(request()->routeIs('settings.*') ? 'bg-green-50 text-primary' : 'text-gray-600 hover:bg-gray-50'); ?>">
                <i data-lucide="settings" class="w-5 h-5"></i>
                <span>Pengaturan</span>
            </a>
        </div>
    </nav>
    
    <!-- User Info -->
    <div class="absolute bottom-0 left-0 right-0 p-4 border-t border-gray-200 bg-white">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-gray-200 rounded-full flex items-center justify-center">
                <i data-lucide="user" class="w-5 h-5 text-gray-600"></i>
            </div>
            <div class="flex-1 min-w-0">
                <p class="text-sm font-medium text-gray-900 truncate">Admin Toko</p>
                <p class="text-xs text-gray-500 truncate">Administrator</p>
            </div>
        </div>
    </div>
</aside>
<?php /**PATH C:\Users\andre\Downloads\laravel-pos\resources\views/layouts/sidebar.blade.php ENDPATH**/ ?>