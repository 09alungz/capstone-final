<?php

namespace Database\Seeders;

use App\Models\Notification;
use Illuminate\Database\Seeder;

class NotificationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $notifications = [
            [
                'type' => 'alert',
                'title' => 'Stok Kritis',
                'message' => 'Gelas Kaca Set 6pcs stok tinggal 5. Segera lakukan restock.',
                'is_read' => false,
            ],
            [
                'type' => 'warning',
                'title' => 'Stok Rendah',
                'message' => 'Garpu Set 24pcs stok di bawah minimum (8/15).',
                'is_read' => false,
            ],
            [
                'type' => 'success',
                'title' => 'Transaksi Berhasil',
                'message' => 'Penjualan INV-2024-089 sebesar Rp 385.000 berhasil diproses.',
                'is_read' => true,
            ],
            [
                'type' => 'info',
                'title' => 'Update Sistem',
                'message' => 'Sistem POS telah diperbarui ke versi terbaru.',
                'is_read' => true,
            ],
        ];

        foreach ($notifications as $notification) {
            Notification::create($notification);
        }
    }
}
