

<?php $__env->startSection('title', 'Riwayat Transaksi'); ?>
<?php $__env->startSection('page-title', 'Riwayat Transaksi'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6">
    <!-- Filters -->
    <div class="bg-white rounded-xl border border-gray-200 p-4">
        <form action="<?php echo e(route('transactions.index')); ?>" method="GET" class="flex flex-wrap items-center gap-4">
            <div class="flex-1 min-w-[200px]">
                <div class="relative">
                    <i data-lucide="search" class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400"></i>
                    <input type="text" name="search" value="<?php echo e(request('search')); ?>" placeholder="Cari invoice..." 
                           class="w-full pl-10 pr-4 py-2.5 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary">
                </div>
            </div>
            
            <select name="status" class="px-4 py-2.5 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary">
                <option value="">Semua Status</option>
                <option value="selesai" <?php echo e(request('status') == 'selesai' ? 'selected' : ''); ?>>Selesai</option>
                <option value="pending" <?php echo e(request('status') == 'pending' ? 'selected' : ''); ?>>Pending</option>
                <option value="dibatalkan" <?php echo e(request('status') == 'dibatalkan' ? 'selected' : ''); ?>>Dibatalkan</option>
            </select>
            
            <select name="payment_method" class="px-4 py-2.5 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary">
                <option value="">Semua Metode</option>
                <option value="tunai" <?php echo e(request('payment_method') == 'tunai' ? 'selected' : ''); ?>>Tunai</option>
                <option value="transfer" <?php echo e(request('payment_method') == 'transfer' ? 'selected' : ''); ?>>Transfer</option>
                <option value="ewallet" <?php echo e(request('payment_method') == 'ewallet' ? 'selected' : ''); ?>>E-Wallet</option>
            </select>
            
            <input type="date" name="date_from" value="<?php echo e(request('date_from')); ?>" 
                   class="px-4 py-2.5 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary">
            <input type="date" name="date_to" value="<?php echo e(request('date_to')); ?>" 
                   class="px-4 py-2.5 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary">
            
            <button type="submit" class="bg-gray-100 text-gray-700 px-4 py-2.5 rounded-lg hover:bg-gray-200 transition-colors">
                Filter
            </button>
        </form>
    </div>
    
    <!-- Transactions Table -->
    <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-4 text-left text-sm font-medium text-gray-500">Invoice</th>
                        <th class="px-6 py-4 text-left text-sm font-medium text-gray-500">Tanggal</th>
                        <th class="px-6 py-4 text-left text-sm font-medium text-gray-500">Waktu</th>
                        <th class="px-6 py-4 text-left text-sm font-medium text-gray-500">Items</th>
                        <th class="px-6 py-4 text-left text-sm font-medium text-gray-500">Total</th>
                        <th class="px-6 py-4 text-left text-sm font-medium text-gray-500">Pembayaran</th>
                        <th class="px-6 py-4 text-center text-sm font-medium text-gray-500">Status</th>
                        <th class="px-6 py-4 text-center text-sm font-medium text-gray-500">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php $__empty_1 = true; $__currentLoopData = $transactions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $transaction): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 text-sm font-medium text-gray-900"><?php echo e($transaction->invoice_number); ?></td>
                            <td class="px-6 py-4 text-sm text-gray-500"><?php echo e($transaction->transaction_date->format('d M Y')); ?></td>
                            <td class="px-6 py-4 text-sm text-gray-500"><?php echo e($transaction->transaction_time); ?></td>
                            <td class="px-6 py-4 text-sm text-gray-500"><?php echo e($transaction->items->count()); ?> item</td>
                            <td class="px-6 py-4 text-sm font-semibold text-primary">Rp <?php echo e(number_format($transaction->total, 0, ',', '.')); ?></td>
                            <td class="px-6 py-4 text-sm text-gray-500"><?php echo e($transaction->payment_method_label); ?></td>
                            <td class="px-6 py-4 text-center">
                                <span class="inline-flex items-center px-2.5 py-0.5 text-xs font-medium rounded-full 
                                    <?php echo e($transaction->status === 'selesai' ? 'bg-green-100 text-green-800' : ($transaction->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800')); ?>">
                                    <?php echo e($transaction->status_label); ?>

                                </span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <a href="<?php echo e(route('transactions.show', $transaction)); ?>" class="text-primary hover:text-primary-hover">
                                    <i data-lucide="eye" class="w-4 h-4 inline"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="8" class="px-6 py-12 text-center text-gray-500">
                                <i data-lucide="receipt" class="w-12 h-12 mx-auto mb-3 opacity-50"></i>
                                <p>Tidak ada transaksi</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- Pagination -->
    <div class="flex justify-center">
        <?php echo e($transactions->withQueryString()->links()); ?>

    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\andre\Downloads\laravel-pos\resources\views/transactions/index.blade.php ENDPATH**/ ?>