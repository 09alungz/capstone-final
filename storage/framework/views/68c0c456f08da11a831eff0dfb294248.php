

<?php $__env->startSection('title', 'Dashboard'); ?>
<?php $__env->startSection('page-title', 'Dashboard'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6">
    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Total Penjualan Hari Ini -->
        <div class="bg-white rounded-2xl border border-gray-200 p-6">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                    <i data-lucide="dollar-sign" class="w-6 h-6 text-primary"></i>
                </div>
                <span class="text-xs text-green-600 bg-green-50 px-2 py-1 rounded-full">Hari Ini</span>
            </div>
            <p class="text-sm text-gray-500 mb-1">Total Penjualan</p>
            <p class="text-2xl font-bold text-gray-900">Rp <?php echo e(number_format($stats['today_revenue'], 0, ',', '.')); ?></p>
        </div>
        
        <!-- Transaksi Hari Ini -->
        <div class="bg-white rounded-2xl border border-gray-200 p-6">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                    <i data-lucide="shopping-cart" class="w-6 h-6 text-blue-600"></i>
                </div>
                <span class="text-xs text-blue-600 bg-blue-50 px-2 py-1 rounded-full">Hari Ini</span>
            </div>
            <p class="text-sm text-gray-500 mb-1">Total Transaksi</p>
            <p class="text-2xl font-bold text-gray-900"><?php echo e($stats['today_transactions']); ?></p>
        </div>
        
        <!-- Total Produk -->
        <div class="bg-white rounded-2xl border border-gray-200 p-6">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center">
                    <i data-lucide="package" class="w-6 h-6 text-purple-600"></i>
                </div>
            </div>
            <p class="text-sm text-gray-500 mb-1">Total Produk</p>
            <p class="text-2xl font-bold text-gray-900"><?php echo e($stats['total_products']); ?></p>
        </div>
        
        <!-- Stok Rendah -->
        <div class="bg-white rounded-2xl border border-gray-200 p-6">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-red-100 rounded-xl flex items-center justify-center">
                    <i data-lucide="alert-triangle" class="w-6 h-6 text-red-600"></i>
                </div>
                <?php if($stats['critical_stock_count'] > 0): ?>
                    <span class="text-xs text-red-600 bg-red-50 px-2 py-1 rounded-full">Perhatian!</span>
                <?php endif; ?>
            </div>
            <p class="text-sm text-gray-500 mb-1">Stok Rendah / Kritis</p>
            <p class="text-2xl font-bold text-gray-900"><?php echo e($stats['low_stock_count']); ?> / <?php echo e($stats['critical_stock_count']); ?></p>
        </div>
    </div>
    
    <!-- Main Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Recent Transactions -->
        <div class="lg:col-span-2 bg-white rounded-2xl border border-gray-200">
            <div class="p-6 border-b border-gray-200 flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-900">Transaksi Terakhir</h3>
                <a href="<?php echo e(route('transactions.index')); ?>" class="text-sm text-primary hover:underline">Lihat Semua</a>
            </div>
            <div class="divide-y divide-gray-100">
                <?php $__empty_1 = true; $__currentLoopData = $recentTransactions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $transaction): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="p-4 hover:bg-gray-50">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="font-medium text-gray-900"><?php echo e($transaction->invoice_number); ?></p>
                                <p class="text-sm text-gray-500"><?php echo e($transaction->transaction_date->format('d M Y')); ?> - <?php echo e($transaction->transaction_time); ?></p>
                            </div>
                            <div class="text-right">
                                <p class="font-semibold text-primary">Rp <?php echo e(number_format($transaction->total, 0, ',', '.')); ?></p>
                                <span class="inline-flex items-center px-2 py-0.5 text-xs rounded-full 
                                    <?php echo e($transaction->status === 'selesai' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800'); ?>">
                                    <?php echo e($transaction->status_label); ?>

                                </span>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="p-8 text-center text-gray-500">
                        <i data-lucide="receipt" class="w-12 h-12 mx-auto mb-3 opacity-50"></i>
                        <p>Belum ada transaksi</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Low Stock Alert -->
        <div class="bg-white rounded-2xl border border-gray-200">
            <div class="p-6 border-b border-gray-200 flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-900">Stok Menipis</h3>
                <a href="<?php echo e(route('inventory.index')); ?>?status=low" class="text-sm text-primary hover:underline">Lihat Semua</a>
            </div>
            <div class="divide-y divide-gray-100">
                <?php $__empty_1 = true; $__currentLoopData = $lowStockProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="p-4 hover:bg-gray-50">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="font-medium text-gray-900"><?php echo e($product->name); ?></p>
                                <p class="text-sm text-gray-500"><?php echo e($product->sku); ?></p>
                            </div>
                            <div class="text-right">
                                <p class="font-semibold <?php echo e($product->isCriticalStock() ? 'text-red-600' : 'text-yellow-600'); ?>">
                                    <?php echo e($product->stock); ?> / <?php echo e($product->min_stock); ?>

                                </p>
                                <span class="inline-flex items-center px-2 py-0.5 text-xs rounded-full 
                                    <?php echo e($product->isCriticalStock() ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800'); ?>">
                                    <?php echo e($product->status); ?>

                                </span>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="p-8 text-center text-gray-500">
                        <i data-lucide="check-circle" class="w-12 h-12 mx-auto mb-3 text-green-500"></i>
                        <p>Semua stok aman</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <!-- Quick Actions -->
    <div class="bg-white rounded-2xl border border-gray-200 p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Aksi Cepat</h3>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <a href="<?php echo e(route('pos.index')); ?>" class="flex flex-col items-center p-4 bg-green-50 rounded-xl hover:bg-green-100 transition-colors">
                <div class="w-12 h-12 bg-primary rounded-xl flex items-center justify-center mb-3">
                    <i data-lucide="plus-circle" class="w-6 h-6 text-white"></i>
                </div>
                <span class="text-sm font-medium text-gray-900">Transaksi Baru</span>
            </a>
            
            <a href="<?php echo e(route('products.create')); ?>" class="flex flex-col items-center p-4 bg-blue-50 rounded-xl hover:bg-blue-100 transition-colors">
                <div class="w-12 h-12 bg-blue-600 rounded-xl flex items-center justify-center mb-3">
                    <i data-lucide="package-plus" class="w-6 h-6 text-white"></i>
                </div>
                <span class="text-sm font-medium text-gray-900">Tambah Produk</span>
            </a>
            
            <a href="<?php echo e(route('reports.index')); ?>" class="flex flex-col items-center p-4 bg-purple-50 rounded-xl hover:bg-purple-100 transition-colors">
                <div class="w-12 h-12 bg-purple-600 rounded-xl flex items-center justify-center mb-3">
                    <i data-lucide="bar-chart-3" class="w-6 h-6 text-white"></i>
                </div>
                <span class="text-sm font-medium text-gray-900">Lihat Laporan</span>
            </a>
            
            <a href="<?php echo e(route('inventory.index')); ?>" class="flex flex-col items-center p-4 bg-orange-50 rounded-xl hover:bg-orange-100 transition-colors">
                <div class="w-12 h-12 bg-orange-600 rounded-xl flex items-center justify-center mb-3">
                    <i data-lucide="warehouse" class="w-6 h-6 text-white"></i>
                </div>
                <span class="text-sm font-medium text-gray-900">Kelola Stok</span>
            </a>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\andre\Downloads\laravel-pos\resources\views/dashboard/index.blade.php ENDPATH**/ ?>