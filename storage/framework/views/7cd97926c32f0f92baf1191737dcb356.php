

<?php $__env->startSection('title', 'Katalog Produk'); ?>
<?php $__env->startSection('page-title', 'Katalog Produk'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <p class="text-gray-500">Kelola informasi produk dan harga</p>
        </div>
        <a href="<?php echo e(route('products.create')); ?>" class="bg-primary text-white px-4 py-2.5 rounded-lg flex items-center gap-2 hover:bg-primary-hover transition-colors">
            <i data-lucide="plus" class="w-5 h-5"></i>
            Tambah Produk
        </a>
    </div>
    
    <!-- Filters -->
    <div class="bg-white rounded-xl border border-gray-200 p-4">
        <form action="<?php echo e(route('products.index')); ?>" method="GET" class="flex flex-wrap items-center gap-4">
            <div class="flex-1 min-w-[200px]">
                <div class="relative">
                    <i data-lucide="search" class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400"></i>
                    <input type="text" name="search" value="<?php echo e(request('search')); ?>" placeholder="Cari produk atau SKU..." 
                           class="w-full pl-10 pr-4 py-2.5 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                </div>
            </div>
            
            <select name="category" class="px-4 py-2.5 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary">
                <option value="">Semua Kategori</option>
                <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($category); ?>" <?php echo e(request('category') == $category ? 'selected' : ''); ?>><?php echo e($category); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            
            <select name="stock_status" class="px-4 py-2.5 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary">
                <option value="">Semua Status</option>
                <option value="low" <?php echo e(request('stock_status') == 'low' ? 'selected' : ''); ?>>Stok Rendah</option>
                <option value="critical" <?php echo e(request('stock_status') == 'critical' ? 'selected' : ''); ?>>Stok Kritis</option>
            </select>
            
            <button type="submit" class="bg-gray-100 text-gray-700 px-4 py-2.5 rounded-lg hover:bg-gray-200 transition-colors">
                Filter
            </button>
            
            <?php if(request()->hasAny(['search', 'category', 'stock_status'])): ?>
                <a href="<?php echo e(route('products.index')); ?>" class="text-gray-500 hover:text-gray-700">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </a>
            <?php endif; ?>
        </form>
    </div>
    
    <!-- Products Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden hover:shadow-lg transition-shadow">
                <!-- Product Image -->
                <div class="bg-gray-100 aspect-square flex items-center justify-center">
                    <?php if($product->image): ?>
                        <img src="<?php echo e(Storage::url($product->image)); ?>" alt="<?php echo e($product->name); ?>" class="w-full h-full object-cover">
                    <?php else: ?>
                        <div class="text-center text-gray-400">
                            <i data-lucide="package" class="w-16 h-16 mx-auto mb-2"></i>
                            <p class="text-xs">Foto Produk</p>
                        </div>
                    <?php endif; ?>
                </div>
                
                <!-- Product Info -->
                <div class="p-5 space-y-3">
                    <div>
                        <p class="text-gray-500 text-xs mb-1"><?php echo e($product->sku); ?></p>
                        <h3 class="text-gray-900 text-base leading-6 mb-2 line-clamp-2 min-h-[3rem]">
                            <?php echo e($product->name); ?>

                        </h3>
                    </div>
                    
                    <div class="space-y-2">
                        <div class="flex items-baseline gap-2">
                            <span class="text-primary text-xl font-semibold">
                                Rp <?php echo e(number_format($product->price, 0, ',', '.')); ?>

                            </span>
                            <span class="text-primary text-xs">
                                Margin <?php echo e($product->margin); ?>%
                            </span>
                        </div>
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-gray-500">Stok: <?php echo e($product->stock); ?></span>
                            <span class="inline-flex items-center px-2 py-0.5 text-xs rounded-full 
                                <?php echo e($product->isCriticalStock() ? 'bg-red-100 text-red-800' : ($product->isLowStock() ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800')); ?>">
                                <?php echo e($product->status); ?>

                            </span>
                        </div>
                    </div>
                    
                    <!-- Action Buttons -->
                    <div class="flex gap-2 pt-3 border-t border-gray-200">
                        <a href="<?php echo e(route('products.edit', $product)); ?>" 
                           class="flex-1 border border-gray-200 text-gray-700 py-2 rounded-lg flex items-center justify-center gap-2 hover:bg-gray-50 transition-colors text-sm">
                            <i data-lucide="edit" class="w-4 h-4"></i>
                            Edit
                        </a>
                        <form action="<?php echo e(route('products.destroy', $product)); ?>" method="POST" 
                              onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="submit" class="border border-gray-200 text-red-600 p-2 rounded-lg hover:bg-red-50 transition-colors">
                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="col-span-full py-12 text-center text-gray-500">
                <i data-lucide="package-x" class="w-16 h-16 mx-auto mb-4 opacity-50"></i>
                <p class="text-lg font-medium">Tidak ada produk</p>
                <p class="text-sm">Belum ada produk yang tersedia</p>
            </div>
        <?php endif; ?>
    </div>
    
    <!-- Pagination -->
    <div class="flex justify-center">
        <?php echo e($products->withQueryString()->links()); ?>

    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\andre\Downloads\laravel-pos\resources\views/products/index.blade.php ENDPATH**/ ?>