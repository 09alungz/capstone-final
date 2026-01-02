<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            // General Settings
            ['key' => 'theme', 'value' => 'light', 'group' => 'general'],
            ['key' => 'primary_color', 'value' => '#009966', 'group' => 'general'],
            ['key' => 'font_size', 'value' => 'medium', 'group' => 'general'],
            ['key' => 'compact_mode', 'value' => 'false', 'group' => 'general'],
            
            // Store Settings
            ['key' => 'nama_usaha', 'value' => 'Toko Amira', 'group' => 'toko'],
            ['key' => 'alamat', 'value' => 'Jl. Raya Cibadak No. 123, Sukabumi', 'group' => 'toko'],
            ['key' => 'telepon', 'value' => '0266-123456', 'group' => 'toko'],
            ['key' => 'email', 'value' => 'admin@tokoamira.com', 'group' => 'toko'],
            ['key' => 'npwp', 'value' => '12.345.678.9-012.000', 'group' => 'toko'],
            ['key' => 'kode_pos', 'value' => '43100', 'group' => 'toko'],
            
            // Notification Settings
            ['key' => 'email_notif', 'value' => 'true', 'group' => 'notification'],
            ['key' => 'stock_alert', 'value' => 'true', 'group' => 'notification'],
            ['key' => 'sales_report', 'value' => 'true', 'group' => 'notification'],
            ['key' => 'low_stock_alert', 'value' => 'true', 'group' => 'notification'],
            ['key' => 'daily_report', 'value' => 'false', 'group' => 'notification'],
        ];

        foreach ($settings as $setting) {
            Setting::create($setting);
        }
    }
}
