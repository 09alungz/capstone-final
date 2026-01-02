

<?php $__env->startSection('title', 'Laporan Penjualan'); ?>
<?php $__env->startSection('page-title', 'Laporan Penjualan'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-4">
            <a href="<?php echo e(route('reports.index', ['period' => 'today'])); ?>" 
               class="px-4 py-2 rounded-lg transition-colors <?php echo e($period === 'today' ? 'bg-primary text-white' : 'bg-white border border-gray-200 text-gray-700 hover:bg-gray-50'); ?>">
                Hari Ini
            </a>
            <a href="<?php echo e(route('reports.index', ['period' => 'week'])); ?>" 
               class="px-4 py-2 rounded-lg transition-colors <?php echo e($period === 'week' ? 'bg-primary text-white' : 'bg-white border border-gray-200 text-gray-700 hover:bg-gray-50'); ?>">
                Minggu Ini
            </a>
            <a href="<?php echo e(route('reports.index', ['period' => 'month'])); ?>" 
               class="px-4 py-2 rounded-lg transition-colors <?php echo e($period === 'month' ? 'bg-primary text-white' : 'bg-white border border-gray-200 text-gray-700 hover:bg-gray-50'); ?>">
                Bulan Ini
            </a>
        </div>
        <a href="<?php echo e(route('reports.export-pdf', ['period' => $period])); ?>" class="bg-primary text-white px-4 py-2 rounded-lg flex items-center gap-2 hover:bg-primary-hover transition-colors">
            <i data-lucide="download" class="w-5 h-5"></i>
            Export PDF
        </a>
    </div>
    
    <!-- Stats -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white border border-gray-200 rounded-2xl p-6">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                    <i data-lucide="dollar-sign" class="w-6 h-6 text-green-600"></i>
                </div>
                <span class="text-xs px-2 py-1 rounded-full <?php echo e($stats['revenue_growth'] >= 0 ? 'bg-green-50 text-green-600' : 'bg-red-50 text-red-600'); ?>">
                    <?php echo e($stats['revenue_growth'] >= 0 ? '+' : ''); ?><?php echo e($stats['revenue_growth']); ?>%
                </span>
            </div>
            <p class="text-sm text-gray-500 mb-1">Total Penjualan</p>
            <p class="text-2xl font-bold text-gray-900">Rp <?php echo e(number_format($stats['total_revenue'], 0, ',', '.')); ?></p>
        </div>
        
        <div class="bg-white border border-gray-200 rounded-2xl p-6">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                    <i data-lucide="shopping-cart" class="w-6 h-6 text-blue-600"></i>
                </div>
                <span class="text-xs px-2 py-1 rounded-full <?php echo e($stats['transaction_growth'] >= 0 ? 'bg-green-50 text-green-600' : 'bg-red-50 text-red-600'); ?>">
                    <?php echo e($stats['transaction_growth'] >= 0 ? '+' : ''); ?><?php echo e($stats['transaction_growth']); ?>%
                </span>
            </div>
            <p class="text-sm text-gray-500 mb-1">Total Transaksi</p>
            <p class="text-2xl font-bold text-gray-900"><?php echo e($stats['total_transactions']); ?></p>
        </div>
        
        <div class="bg-white border border-gray-200 rounded-2xl p-6">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center">
                    <i data-lucide="trending-up" class="w-6 h-6 text-purple-600"></i>
                </div>
            </div>
            <p class="text-sm text-gray-500 mb-1">Rata-rata Transaksi</p>
            <p class="text-2xl font-bold text-gray-900">Rp <?php echo e(number_format($stats['average_transaction'], 0, ',', '.')); ?></p>
        </div>
        
        <div class="bg-white border border-gray-200 rounded-2xl p-6">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-orange-100 rounded-xl flex items-center justify-center">
                    <i data-lucide="package" class="w-6 h-6 text-orange-600"></i>
                </div>
            </div>
            <p class="text-sm text-gray-500 mb-1">Produk Terjual</p>
            <p class="text-2xl font-bold text-gray-900"><?php echo e($stats['products_sold']); ?> unit</p>
        </div>
    </div>
    
    <!-- Charts -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Sales Chart -->
        <div class="bg-white border border-gray-200 rounded-2xl p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Grafik Penjualan</h3>
            <div class="h-64">
                <canvas id="salesChart"></canvas>
            </div>
        </div>
        
        <!-- Transaction Chart -->
        <div class="bg-white border border-gray-200 rounded-2xl p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Grafik Transaksi</h3>
            <div class="h-64">
                <canvas id="transactionChart"></canvas>
            </div>
        </div>
    </div>
    
    <!-- Top Products -->
    <div class="bg-white border border-gray-200 rounded-2xl">
        <div class="p-6 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900">Produk Terlaris</h3>
        </div>
        <div class="divide-y divide-gray-100">
            <?php $__empty_1 = true; $__currentLoopData = $topProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="p-4 hover:bg-gray-50">
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 bg-primary text-white rounded-xl flex items-center justify-center font-bold">
                            <?php echo e($product['rank']); ?>

                        </div>
                        <div class="flex-1">
                            <p class="font-medium text-gray-900"><?php echo e($product['name']); ?></p>
                            <p class="text-sm text-gray-500"><?php echo e($product['sold']); ?> unit terjual</p>
                        </div>
                        <div class="text-right">
                            <p class="font-semibold text-primary">Rp <?php echo e(number_format($product['revenue'], 0, ',', '.')); ?></p>
                            <div class="w-32 h-2 bg-gray-200 rounded-full mt-2">
                                <div class="h-full bg-primary rounded-full" style="width: <?php echo e($product['performance']); ?>%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="p-8 text-center text-gray-500">
                    <i data-lucide="bar-chart-3" class="w-12 h-12 mx-auto mb-3 opacity-50"></i>
                    <p>Belum ada data penjualan</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const salesData = <?php echo json_encode($salesChartData, 15, 512) ?>;
    const transactionData = <?php echo json_encode($transactionChartData, 15, 512) ?>;
    
    // Sales Chart
    new Chart(document.getElementById('salesChart'), {
        type: 'line',
        data: {
            labels: salesData.map(d => d.name),
            datasets: [{
                label: 'Penjualan',
                data: salesData.map(d => d.value),
                borderColor: '#009966',
                backgroundColor: 'rgba(0, 153, 102, 0.1)',
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: value => 'Rp ' + value.toLocaleString('id-ID')
                    }
                }
            }
        }
    });
    
    // Transaction Chart
    new Chart(document.getElementById('transactionChart'), {
        type: 'bar',
        data: {
            labels: transactionData.map(d => d.name),
            datasets: [{
                label: 'Transaksi',
                data: transactionData.map(d => d.value),
                backgroundColor: '#155dfc'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: { beginAtZero: true }
            }
        }
    });
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\andre\Downloads\laravel-pos\resources\views/reports/index.blade.php ENDPATH**/ ?>