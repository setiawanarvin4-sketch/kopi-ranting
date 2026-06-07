<?php
// ═══════════════════════════════════════════════════════════════
// FILE: database/seeders/FooterSettingSeeder.php
// ═══════════════════════════════════════════════════════════════
namespace Database\Seeders;
 
use Illuminate\Database\Seeder;
use App\Models\FooterSetting;
 
class FooterSettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
 
            // ── GROUP: general ────────────────────────────────
            [
                'key'   => 'brand_name',
                'value' => 'Kopi Ranting',
                'group' => 'general',
                'label' => 'Nama Brand / Cafe',
                'type'  => 'text',
                'order' => 1,
            ],
            [
                'key'   => 'tagline',
                'value' => 'Nikmati setiap tegukan kopi terbaik dengan suasana yang hangat dan nyaman. Sejak 2023.',
                'group' => 'general',
                'label' => 'Tagline / Deskripsi Singkat',
                'type'  => 'textarea',
                'order' => 2,
            ],
            [
                'key'   => 'copyright_text',
                'value' => '© 2025 Kopi Ranting. All rights reserved.',
                'group' => 'general',
                'label' => 'Teks Copyright (bawah footer)',
                'type'  => 'text',
                'order' => 3,
            ],
            [
                'key'   => 'made_with_text',
                'value' => 'Made with ☕ in Bengkulu',
                'group' => 'general',
                'label' => 'Teks Kanan Bawah Footer',
                'type'  => 'text',
                'order' => 4,
            ],
 
            // ── GROUP: contact ─────────────────────────────────
            [
                'key'   => 'whatsapp_number',
                'value' => '6281234567890',
                'group' => 'contact',
                'label' => 'Nomor WhatsApp (format: 628xxx)',
                'type'  => 'text',
                'order' => 1,
            ],
            [
                'key'   => 'whatsapp_display',
                'value' => '0812-3456-7890',
                'group' => 'contact',
                'label' => 'Tampilan Nomor WA di Footer',
                'type'  => 'text',
                'order' => 2,
            ],
            [
                'key'   => 'address',
                'value' => 'Jl. Ranting No. 01, Bengkulu',
                'group' => 'contact',
                'label' => 'Alamat Cafe',
                'type'  => 'textarea',
                'order' => 3,
            ],
            [
                'key'   => 'email',
                'value' => 'hello@kopiranting.com',
                'group' => 'contact',
                'label' => 'Email (opsional)',
                'type'  => 'email',
                'order' => 4,
            ],
 
            // ── GROUP: hours ───────────────────────────────────
            [
                'key'   => 'hours_weekday_label',
                'value' => 'Senin – Jumat',
                'group' => 'hours',
                'label' => 'Label Hari Kerja',
                'type'  => 'text',
                'order' => 1,
            ],
            [
                'key'   => 'hours_weekday_time',
                'value' => '08.00 – 22.00',
                'group' => 'hours',
                'label' => 'Jam Buka Hari Kerja',
                'type'  => 'text',
                'order' => 2,
            ],
            [
                'key'   => 'hours_weekend_label',
                'value' => 'Sabtu – Minggu',
                'group' => 'hours',
                'label' => 'Label Akhir Pekan',
                'type'  => 'text',
                'order' => 3,
            ],
            [
                'key'   => 'hours_weekend_time',
                'value' => '07.00 – 23.00',
                'group' => 'hours',
                'label' => 'Jam Buka Akhir Pekan',
                'type'  => 'text',
                'order' => 4,
            ],
 
            // ── GROUP: links ───────────────────────────────────
            [
                'key'   => 'link_1_label',
                'value' => 'Home',
                'group' => 'links',
                'label' => 'Link 1 — Label',
                'type'  => 'text',
                'order' => 1,
            ],
            [
                'key'   => 'link_1_url',
                'value' => '/',
                'group' => 'links',
                'label' => 'Link 1 — URL',
                'type'  => 'text',
                'order' => 2,
            ],
            [
                'key'   => 'link_2_label',
                'value' => 'Menu Kami',
                'group' => 'links',
                'label' => 'Link 2 — Label',
                'type'  => 'text',
                'order' => 3,
            ],
            [
                'key'   => 'link_2_url',
                'value' => '/menu',
                'group' => 'links',
                'label' => 'Link 2 — URL',
                'type'  => 'text',
                'order' => 4,
            ],
            [
                'key'   => 'link_3_label',
                'value' => 'Promo Spesial',
                'group' => 'links',
                'label' => 'Link 3 — Label',
                'type'  => 'text',
                'order' => 5,
            ],
            [
                'key'   => 'link_3_url',
                'value' => '/promo',
                'group' => 'links',
                'label' => 'Link 3 — URL',
                'type'  => 'text',
                'order' => 6,
            ],
            [
                'key'   => 'link_4_label',
                'value' => 'Dokumentasi',
                'group' => 'links',
                'label' => 'Link 4 — Label',
                'type'  => 'text',
                'order' => 7,
            ],
            [
                'key'   => 'link_4_url',
                'value' => '/dokumentasi',
                'group' => 'links',
                'label' => 'Link 4 — URL',
                'type'  => 'text',
                'order' => 8,
            ],
            [
                'key'   => 'link_5_label',
                'value' => 'Tentang Kami',
                'group' => 'links',
                'label' => 'Link 5 — Label',
                'type'  => 'text',
                'order' => 9,
            ],
            [
                'key'   => 'link_5_url',
                'value' => '/about',
                'group' => 'links',
                'label' => 'Link 5 — URL',
                'type'  => 'text',
                'order' => 10,
            ],
            [
                'key'   => 'link_6_label',
                'value' => 'Hubungi Kami',
                'group' => 'links',
                'label' => 'Link 6 — Label',
                'type'  => 'text',
                'order' => 11,
            ],
            [
                'key'   => 'link_6_url',
                'value' => '/contact',
                'group' => 'links',
                'label' => 'Link 6 — URL',
                'type'  => 'text',
                'order' => 12,
            ],
 
            // ── GROUP: social ──────────────────────────────────
            [
                'key'   => 'social_instagram',
                'value' => 'https://instagram.com/kopiranting',
                'group' => 'social',
                'label' => 'Instagram URL',
                'type'  => 'url',
                'order' => 1,
            ],
            [
                'key'   => 'social_facebook',
                'value' => '',
                'group' => 'social',
                'label' => 'Facebook URL (kosongkan jika tidak ada)',
                'type'  => 'url',
                'order' => 2,
            ],
            [
                'key'   => 'social_tiktok',
                'value' => '',
                'group' => 'social',
                'label' => 'TikTok URL (kosongkan jika tidak ada)',
                'type'  => 'url',
                'order' => 3,
            ],
            [
                'key'   => 'social_twitter',
                'value' => '',
                'group' => 'social',
                'label' => 'Twitter/X URL (kosongkan jika tidak ada)',
                'type'  => 'url',
                'order' => 4,
            ],
            [
                'key'   => 'social_label',
                'value' => '@kopiranting',
                'group' => 'social',
                'label' => 'Label Instagram (tampil di footer)',
                'type'  => 'text',
                'order' => 5,
            ],
 
            // ── GROUP: ongkir ──────────────────────────────────
            [
                'key'   => 'ongkir_1_range',
                'value' => '0 – 2 km',
                'group' => 'ongkir',
                'label' => 'Ongkir 1 — Range Jarak',
                'type'  => 'text',
                'order' => 1,
            ],
            [
                'key'   => 'ongkir_1_price',
                'value' => 'Rp 5.000',
                'group' => 'ongkir',
                'label' => 'Ongkir 1 — Harga',
                'type'  => 'text',
                'order' => 2,
            ],
            [
                'key'   => 'ongkir_2_range',
                'value' => '3 – 5 km',
                'group' => 'ongkir',
                'label' => 'Ongkir 2 — Range Jarak',
                'type'  => 'text',
                'order' => 3,
            ],
            [
                'key'   => 'ongkir_2_price',
                'value' => 'Rp 10.000',
                'group' => 'ongkir',
                'label' => 'Ongkir 2 — Harga',
                'type'  => 'text',
                'order' => 4,
            ],
            [
                'key'   => 'ongkir_3_range',
                'value' => '> 5 km',
                'group' => 'ongkir',
                'label' => 'Ongkir 3 — Range Jarak',
                'type'  => 'text',
                'order' => 5,
            ],
            [
                'key'   => 'ongkir_3_price',
                'value' => 'Rp 15.000',
                'group' => 'ongkir',
                'label' => 'Ongkir 3 — Harga',
                'type'  => 'text',
                'order' => 6,
            ],
        ];
 
        foreach ($settings as $setting) {
            FooterSetting::firstOrCreate(
                ['key' => $setting['key']],
                $setting
            );
        }
    }
}