<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Penjualan - Toko Amira</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 12px;
            line-height: 1.5;
            color: #333;
        }
        .container {
            padding: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #009966;
            padding-bottom: 20px;
        }
        .header h1 {
            font-size: 24px;
            color: #009966;
            margin-bottom: 5px;
        }
        .header p {
            color: #666;
            font-size: 11px;
        }
        .report-info {
            margin-bottom: 20px;
            background: #f9f9f9;
            padding: 15px;
            border-radius: 5px;
        }
        .report-info h2 {
            font-size: 16px;
            color: #333;
            margin-bottom: 10px;
        }
        .report-info p {
            font-size: 11px;
            color: #666;
        }
        .stats-grid {
            display: table;
            width: 100%;
            margin-bottom: 30px;
        }
        .stat-box {
            display: table-cell;
            width: 25%;
            padding: 10px;
            text-align: center;
            border: 1px solid #ddd;
            background: #f9f9f9;
        }
        .stat-box .value {
            font-size: 18px;
            font-weight: bold;
            color: #009966;
        }
        .stat-box .label {
            font-size: 10px;
            color: #666;
            margin-top: 5px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        table th {
            background: #009966;
            color: white;
            padding: 10px 8px;
            text-align: left;
            font-size: 11px;
        }
        table td {
            padding: 8px;
            border-bottom: 1px solid #ddd;
            font-size: 11px;
        }
        table tr:nth-child(even) {
            background: #f9f9f9;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .section-title {
            font-size: 14px;
            font-weight: bold;
            color: #333;
            margin-bottom: 15px;
            padding-bottom: 5px;
            border-bottom: 1px solid #ddd;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #999;
            border-top: 1px solid #ddd;
            padding-top: 15px;
        }
        .badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 10px;
            font-size: 9px;
        }
        .badge-success {
            background: #d4edda;
            color: #155724;
        }
        .badge-warning {
            background: #fff3cd;
            color: #856404;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1>TOKO AMIRA</h1>
            <p>Sistem Point of Sale</p>
            <p>Jl. Raya Cibadak No. 123, Sukabumi | Telp: 0266-123456</p>
        </div>

        <!-- Report Info -->
        <div class="report-info">
            <h2>Laporan Penjualan</h2>
            <p>Periode: <?php echo e($periodLabel ?? 'Minggu Ini'); ?></p>
            <p>Tanggal Cetak: <?php echo e(now()->translatedFormat('d F Y H:i')); ?></p>
        </div>

        <!-- Statistics -->
        <div class="stats-grid">
            <div class="stat-box">
                <div class="value">Rp <?php echo e(number_format($stats['total_revenue'] ?? 0, 0, ',', '.')); ?></div>
                <div class="label">Total Pendapatan</div>
            </div>
            <div class="stat-box">
                <div class="value"><?php echo e($stats['total_transactions'] ?? 0); ?></div>
                <div class="label">Total Transaksi</div>
            </div>
            <div class="stat-box">
                <div class="value"><?php echo e($stats['total_items_sold'] ?? 0); ?></div>
                <div class="label">Produk Terjual</div>
            </div>
            <div class="stat-box">
                <div class="value">Rp <?php echo e(number_format($stats['average_transaction'] ?? 0, 0, ',', '.')); ?></div>
                <div class="label">Rata-rata Transaksi</div>
            </div>
        </div>

        <!-- Top Products -->
        <div class="section-title">Produk Terlaris</div>
        <table>
            <thead>
                <tr>
                    <th style="width: 40px;">No</th>
                    <th>Nama Produk</th>
                    <th class="text-center" style="width: 80px;">Terjual</th>
                    <th class="text-right" style="width: 120px;">Pendapatan</th>
                    <th class="text-center" style="width: 80px;">Performa</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $topProducts ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td class="text-center"><?php echo e($product['rank']); ?></td>
                    <td><?php echo e($product['name']); ?></td>
                    <td class="text-center"><?php echo e($product['sold']); ?></td>
                    <td class="text-right">Rp <?php echo e(number_format($product['revenue'], 0, ',', '.')); ?></td>
                    <td class="text-center"><?php echo e($product['performance']); ?>%</td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="5" class="text-center">Tidak ada data</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <!-- Sales by Payment Method -->
        <div class="section-title">Penjualan per Metode Pembayaran</div>
        <table>
            <thead>
                <tr>
                    <th>Metode Pembayaran</th>
                    <th class="text-center">Jumlah Transaksi</th>
                    <th class="text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $paymentMethods ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $method): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><?php echo e(ucfirst($method->payment_method)); ?></td>
                    <td class="text-center"><?php echo e($method->count); ?></td>
                    <td class="text-right">Rp <?php echo e(number_format($method->total, 0, ',', '.')); ?></td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="3" class="text-center">Tidak ada data</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <!-- Recent Transactions -->
        <div class="section-title">Transaksi Terakhir</div>
        <table>
            <thead>
                <tr>
                    <th>No. Invoice</th>
                    <th>Tanggal</th>
                    <th>Pembayaran</th>
                    <th class="text-right">Total</th>
                    <th class="text-center">Status</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $recentTransactions ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $transaction): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><?php echo e($transaction->invoice_number); ?></td>
                    <td><?php echo e($transaction->created_at->format('d/m/Y H:i')); ?></td>
                    <td><?php echo e(ucfirst($transaction->payment_method)); ?></td>
                    <td class="text-right">Rp <?php echo e(number_format($transaction->total, 0, ',', '.')); ?></td>
                    <td class="text-center">
                        <span class="badge <?php echo e($transaction->status == 'selesai' ? 'badge-success' : 'badge-warning'); ?>">
                            <?php echo e(ucfirst($transaction->status)); ?>

                        </span>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="5" class="text-center">Tidak ada data</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <!-- Footer -->
        <div class="footer">
            <p>Dicetak oleh: <?php echo e(auth()->user()->name ?? 'System'); ?></p>
            <p>Laporan ini digenerate secara otomatis oleh Sistem POS Toko Amira</p>
        </div>
    </div>
</body>
</html>
<?php /**PATH C:\Users\andre\Downloads\laravel-pos\resources\views/reports/pdf.blade.php ENDPATH**/ ?>