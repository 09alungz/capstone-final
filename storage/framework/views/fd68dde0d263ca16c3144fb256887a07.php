

<?php $__env->startSection('title', 'Pengaturan'); ?>
<?php $__env->startSection('page-title', 'Pengaturan'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Store Settings -->
    <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden">
        <div class="p-6 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900">Informasi Toko</h3>
            <p class="text-sm text-gray-500">Kelola informasi dasar toko Anda</p>
        </div>
        <form action="<?php echo e(route('settings.update-store')); ?>" method="POST" class="p-6 space-y-4">
            <?php echo csrf_field(); ?>
            
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nama Usaha</label>
                    <input type="text" name="nama_usaha" value="<?php echo e($settings['toko']['nama_usaha'] ?? ''); ?>" 
                           class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                    <input type="email" name="email" value="<?php echo e($settings['toko']['email'] ?? ''); ?>" 
                           class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary">
                </div>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Alamat</label>
                <textarea name="alamat" rows="2" 
                          class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary"><?php echo e($settings['toko']['alamat'] ?? ''); ?></textarea>
            </div>
            
            <div class="grid grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Telepon</label>
                    <input type="text" name="telepon" value="<?php echo e($settings['toko']['telepon'] ?? ''); ?>" 
                           class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">NPWP</label>
                    <input type="text" name="npwp" value="<?php echo e($settings['toko']['npwp'] ?? ''); ?>" 
                           class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Kode Pos</label>
                    <input type="text" name="kode_pos" value="<?php echo e($settings['toko']['kode_pos'] ?? ''); ?>" 
                           class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary">
                </div>
            </div>
            
            <div class="pt-4 border-t border-gray-200">
                <button type="submit" class="bg-primary text-white px-6 py-2.5 rounded-lg hover:bg-primary-hover transition-colors">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
    
    <!-- Notification Settings -->
    <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden">
        <div class="p-6 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900">Pengaturan Notifikasi</h3>
            <p class="text-sm text-gray-500">Kelola preferensi notifikasi</p>
        </div>
        <form action="<?php echo e(route('settings.update-notifications')); ?>" method="POST" class="p-6">
            <?php echo csrf_field(); ?>
            
            <div class="space-y-4">
                <label class="flex items-center justify-between p-4 bg-gray-50 rounded-lg cursor-pointer hover:bg-gray-100">
                    <div>
                        <p class="font-medium text-gray-900">Notifikasi Email</p>
                        <p class="text-sm text-gray-500">Terima notifikasi melalui email</p>
                    </div>
                    <input type="checkbox" name="email_notif" value="1" 
                           <?php echo e(($settings['notification']['email_notif'] ?? 'false') === 'true' ? 'checked' : ''); ?>

                           class="w-5 h-5 text-primary focus:ring-primary rounded">
                </label>
                
                <label class="flex items-center justify-between p-4 bg-gray-50 rounded-lg cursor-pointer hover:bg-gray-100">
                    <div>
                        <p class="font-medium text-gray-900">Alert Stok</p>
                        <p class="text-sm text-gray-500">Notifikasi saat stok rendah atau kritis</p>
                    </div>
                    <input type="checkbox" name="stock_alert" value="1" 
                           <?php echo e(($settings['notification']['stock_alert'] ?? 'false') === 'true' ? 'checked' : ''); ?>

                           class="w-5 h-5 text-primary focus:ring-primary rounded">
                </label>
                
                <label class="flex items-center justify-between p-4 bg-gray-50 rounded-lg cursor-pointer hover:bg-gray-100">
                    <div>
                        <p class="font-medium text-gray-900">Alert Stok Rendah</p>
                        <p class="text-sm text-gray-500">Peringatan saat stok di bawah minimum</p>
                    </div>
                    <input type="checkbox" name="low_stock_alert" value="1" 
                           <?php echo e(($settings['notification']['low_stock_alert'] ?? 'false') === 'true' ? 'checked' : ''); ?>

                           class="w-5 h-5 text-primary focus:ring-primary rounded">
                </label>
                
                <label class="flex items-center justify-between p-4 bg-gray-50 rounded-lg cursor-pointer hover:bg-gray-100">
                    <div>
                        <p class="font-medium text-gray-900">Laporan Penjualan</p>
                        <p class="text-sm text-gray-500">Notifikasi untuk setiap transaksi berhasil</p>
                    </div>
                    <input type="checkbox" name="sales_report" value="1" 
                           <?php echo e(($settings['notification']['sales_report'] ?? 'false') === 'true' ? 'checked' : ''); ?>

                           class="w-5 h-5 text-primary focus:ring-primary rounded">
                </label>
                
                <label class="flex items-center justify-between p-4 bg-gray-50 rounded-lg cursor-pointer hover:bg-gray-100">
                    <div>
                        <p class="font-medium text-gray-900">Laporan Harian</p>
                        <p class="text-sm text-gray-500">Ringkasan penjualan setiap hari</p>
                    </div>
                    <input type="checkbox" name="daily_report" value="1" 
                           <?php echo e(($settings['notification']['daily_report'] ?? 'false') === 'true' ? 'checked' : ''); ?>

                           class="w-5 h-5 text-primary focus:ring-primary rounded">
                </label>
            </div>
            
            <div class="pt-6 mt-6 border-t border-gray-200">
                <button type="submit" class="bg-primary text-white px-6 py-2.5 rounded-lg hover:bg-primary-hover transition-colors">
                    Simpan Pengaturan
                </button>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\andre\Downloads\laravel-pos\resources\views/settings/index.blade.php ENDPATH**/ ?>