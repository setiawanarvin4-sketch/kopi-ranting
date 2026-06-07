<?php
// ═══════════════════════════════════════════════════════════════
// FILE: app/Http/Controllers/Admin/FooterController.php
// ═══════════════════════════════════════════════════════════════
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FooterSetting;
use Illuminate\Http\Request;

class FooterController extends Controller
{
    /**
     * Tampilkan halaman kelola footer
     */
    public function index()
    {
        // Ambil semua settings, dikelompokkan per group
        $groups = FooterSetting::orderBy('group')
            ->orderBy('order')
            ->get()
            ->groupBy('group');

        // Label per group untuk tampilan di UI
        $groupLabels = [
            'general' => ['label' => 'Informasi Umum',   'icon' => '🏷️', 'desc' => 'Nama brand, tagline, dan teks copyright'],
            'contact' => ['label' => 'Kontak',            'icon' => '📱', 'desc' => 'WhatsApp, alamat, dan email'],
            'hours'   => ['label' => 'Jam Operasional',   'icon' => '🕐', 'desc' => 'Jam buka hari kerja dan akhir pekan'],
            'links'   => ['label' => 'Menu Link Footer',  'icon' => '🔗', 'desc' => 'Hingga 6 link navigasi di footer'],
            'social'  => ['label' => 'Media Sosial',      'icon' => '📲', 'desc' => 'Instagram, Facebook, TikTok, Twitter/X'],
            'ongkir'  => ['label' => 'Info Ongkir',       'icon' => '🛵', 'desc' => 'Tarif ongkos kirim berdasarkan jarak'],
        ];

        return view('admin.footer.index', compact('groups', 'groupLabels'));
    }

    /**
     * Simpan semua perubahan footer
     */
    public function update(Request $request)
    {
        // Validasi field yang wajib diisi
        $request->validate([
            'settings.brand_name'        => 'required|string|max:100',
            'settings.whatsapp_number'   => 'required|string|max:20',
            'settings.address'           => 'required|string|max:500',
        ], [
            'settings.brand_name.required'      => 'Nama brand wajib diisi.',
            'settings.whatsapp_number.required' => 'Nomor WhatsApp wajib diisi.',
            'settings.address.required'         => 'Alamat wajib diisi.',
        ]);

        // Simpan semua settings
        $settings = $request->input('settings', []);
        foreach ($settings as $key => $value) {
            // Sanitasi key — hanya huruf, angka, underscore
            $key = preg_replace('/[^a-z0-9_]/', '', strtolower($key));
            if (empty($key)) continue;

            FooterSetting::updateOrCreate(
                ['key' => $key],
                ['value' => $value ?? '']
            );
        }

        // Clear cache agar footer langsung update
        FooterSetting::clearCache();

        return redirect()
            ->route('admin.footer.index')
            ->with('success', '✅ Footer berhasil diperbarui! Perubahan langsung tampil di website.');
    }

    /**
     * Preview footer (iframe dalam admin)
     */
    public function preview()
    {
        return redirect()->route('home');
    }

    /**
     * Reset ke default
     */
    public function reset()
    {
        FooterSetting::clearCache();
        return back()->with('success', 'Cache footer berhasil direset.');
    }
}