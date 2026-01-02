<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    /**
     * Display settings page
     */
    public function index()
    {
        $settings = Setting::getAllSettings();
        
        // Set defaults if not exist
        $defaults = [
            'general' => [
                'theme' => 'light',
                'primary_color' => '#009966',
                'font_size' => 'medium',
                'compact_mode' => 'false',
            ],
            'toko' => [
                'nama_usaha' => 'Toko Amira',
                'alamat' => 'Jl. Raya Cibadak No. 123, Sukabumi',
                'telepon' => '0266-123456',
                'email' => 'admin@tokoamira.com',
                'npwp' => '12.345.678.9-012.000',
                'kode_pos' => '43100',
            ],
            'notification' => [
                'email_notif' => 'true',
                'stock_alert' => 'true',
                'sales_report' => 'true',
                'low_stock_alert' => 'true',
                'daily_report' => 'false',
            ],
        ];

        // Merge defaults with database settings (database values override defaults)
        foreach ($defaults as $group => $values) {
            if (!isset($settings[$group])) {
                $settings[$group] = [];
            }
            foreach ($values as $key => $defaultValue) {
                if (!isset($settings[$group][$key])) {
                    $settings[$group][$key] = $defaultValue;
                }
            }
        }

        return view('settings.index', compact('settings'));
    }

    /**
     * Update settings
     */
    public function update(Request $request)
    {
        $group = $request->input('group', 'general');
        $settings = $request->except(['_token', '_method', 'group']);

        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value, $group);
        }

        return redirect()->back()->with('success', 'Pengaturan berhasil disimpan!');
    }

    /**
     * Update store settings
     */
    public function updateStore(Request $request)
    {
        $validated = $request->validate([
            'nama_usaha' => 'required|string|max:255',
            'alamat' => 'required|string|max:500',
            'telepon' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'npwp' => 'nullable|string|max:50',
            'kode_pos' => 'nullable|string|max:10',
        ]);

        foreach ($validated as $key => $value) {
            Setting::setValue($key, $value, 'toko');
        }

        return redirect()->back()->with('success', 'Informasi toko berhasil disimpan!');
    }

    /**
     * Update notification settings
     */
    public function updateNotifications(Request $request)
    {
        $settings = [
            'email_notif' => $request->boolean('email_notif') ? 'true' : 'false',
            'stock_alert' => $request->boolean('stock_alert') ? 'true' : 'false',
            'sales_report' => $request->boolean('sales_report') ? 'true' : 'false',
            'low_stock_alert' => $request->boolean('low_stock_alert') ? 'true' : 'false',
            'daily_report' => $request->boolean('daily_report') ? 'true' : 'false',
        ];

        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value, 'notification');
        }

        return redirect()->back()->with('success', 'Pengaturan notifikasi berhasil disimpan!');
    }
}
