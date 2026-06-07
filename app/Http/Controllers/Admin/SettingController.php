<?php
// ═══════════════════════════════════════════════════════
// FILE 2: app/Http/Controllers/Admin/SettingController.php
// GANTI SELURUH ISI
// ═══════════════════════════════════════════════════════
namespace App\Http\Controllers\Admin;
 
use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
 
class SettingController extends Controller
{
    public function uploadQris(Request $request)
{
    $request->validate([
        'qris_image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048'
    ]);

    // Hapus file lama
    $old = Setting::get('qris_image');
    if ($old && file_exists(public_path('images/' . $old))) {
        unlink(public_path('images/' . $old));
    }

    $file = $request->file('qris_image');
    $filename = 'qris_' . time() . '.' . $file->getClientOriginalExtension();
    $file->move(public_path('images'), $filename);
    Setting::set('qris_image', $filename);

    return redirect()->route('admin.settings.index')
                     ->with('success', 'QRIS berhasil diupload!');
}
    /**
     * Tampilkan halaman pengaturan
     * Jika belum ada data, seed default dulu
     */
    public function index()
    {
        // Seed default jika belum ada sama sekali
        $this->seedDefaults();
 
        return view('admin.settings.index');
    }
 
    /**
     * Simpan pengaturan
     */
    public function update(Request $request)
    {
        $request->validate([
            'cafe_name'       => 'required|string|max:100',
            'whatsapp_number' => 'required|string|max:20',
            'address'         => 'required|string|max:500',
        ], [
            'cafe_name.required'       => 'Nama cafe wajib diisi.',
            'whatsapp_number.required' => 'Nomor WhatsApp wajib diisi.',
            'address.required'         => 'Alamat wajib diisi.',
        ]);
 
        // Kunci yang boleh disimpan (whitelist)
        $allowed = [
            'cafe_name', 'tagline', 'whatsapp_number', 'whatsapp_display',
            'address', 'email', 'maps_embed',
            'hours_weekday_label', 'hours_weekday_time',
            'hours_weekend_label', 'hours_weekend_time',

            // Ongkir
            'ongkir_1_km_max',
            'ongkir_1_price',
            'ongkir_2_km_max',
            'ongkir_2_price',
            'ongkir_3_price',
            'ongkir_1_estimasi',
            'ongkir_2_estimasi',
            'ongkir_3_estimasi',
        ];
 
foreach ($allowed as $key) {
            if ($request->has($key)) {
                Setting::set($key, $request->input($key, ''));
            }
        }
        

        // Sinkron ongkir ke FooterSetting otomatis
        $o1km = $request->input('ongkir_1_km_max', Setting::get('ongkir_1_km_max', 2));
        $o1p  = $request->input('ongkir_1_price',  Setting::get('ongkir_1_price', 5000));
        $o2km = $request->input('ongkir_2_km_max', Setting::get('ongkir_2_km_max', 5));
        $o2p  = $request->input('ongkir_2_price',  Setting::get('ongkir_2_price', 10000));
        $o3p  = $request->input('ongkir_3_price',  Setting::get('ongkir_3_price', 15000));

        \App\Models\FooterSetting::set('ongkir_1_range', '0 – ' . $o1km . ' km');
        \App\Models\FooterSetting::set('ongkir_1_price', 'Rp ' . number_format($o1p, 0, ',', '.'));
        \App\Models\FooterSetting::set('ongkir_2_range', $o1km . ' – ' . $o2km . ' km');
        \App\Models\FooterSetting::set('ongkir_2_price', 'Rp ' . number_format($o2p, 0, ',', '.'));
        \App\Models\FooterSetting::set('ongkir_3_range', '> ' . $o2km . ' km');
        \App\Models\FooterSetting::set('ongkir_3_price', 'Rp ' . number_format($o3p, 0, ',', '.'));

        // Hapus semua cache
        Cache::forget('site_settings');
        \App\Models\FooterSetting::clearCache();

        return redirect()
            ->route('admin.settings.index')
            ->with('success', '✅ Pengaturan & ongkir footer berhasil disimpan!'); 
        }
 
    /**
     * Seed data default kalau belum ada
     */
    private function seedDefaults(): void
    {
        $defaults = [
            'cafe_name'           => 'Kopi Ranting',
            'tagline'             => 'Nikmati setiap tegukan kopi terbaik dengan suasana yang hangat dan nyaman.',
            'whatsapp_number'     => '6281234567890',
            'whatsapp_display'    => '0812-3456-7890',
            'address'             => 'Jl. Ranting No. 01, Bengkulu',
            'email'               => '',
            'maps_embed'          => '',
            'hours_weekday_label' => 'Senin – Jumat',
            'hours_weekday_time'  => '08.00 – 22.00',
            'hours_weekend_label' => 'Sabtu – Minggu',
            'hours_weekend_time'  => '07.00 – 23.00',
            'ongkir_1_estimasi'=> '10 – 15 menit',
            'ongkir_2_estimasi'=> '20 – 30 menit',
            'ongkir_3_estimasi'=> '30 – 60 menit',
        ];
 
        foreach ($defaults as $key => $value) {
            // firstOrCreate — tidak overwrite yang sudah ada
            \App\Models\Setting::firstOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }
 
        // Hapus cache agar fresh
        Cache::forget('site_settings');
    }
}
