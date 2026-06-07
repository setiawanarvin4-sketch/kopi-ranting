<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class ContentController extends Controller
{
    public function index()
    {
        return view('admin.content.index');
    }

    public function update(Request $request)
    {

        // Handle hero image upload
if ($request->hasFile('hero_image')) {
    $file = $request->file('hero_image');
    $file->move(public_path('images'), 'hero.jpg');
}
        $allowed = [
            // Home
            'home_tagline',
            'home_hero_subtitle',
            'home_cta_text',
            'home_stat_1_num', 'home_stat_1_label',
            'home_stat_2_num', 'home_stat_2_label',
            'home_stat_3_num', 'home_stat_3_label',
            'home_stat_4_num', 'home_stat_4_label',
            // About
            'about_story_1',
            'about_story_2',
            'about_story_3',
            'about_stat_1_num', 'about_stat_1_label',
            'about_stat_2_num', 'about_stat_2_label',
            'about_stat_3_num', 'about_stat_3_label',
            'about_keunggulan_1_title', 'about_keunggulan_1_desc',
            'about_keunggulan_2_title', 'about_keunggulan_2_desc',
            'about_keunggulan_3_title', 'about_keunggulan_3_desc',
            'about_keunggulan_4_title', 'about_keunggulan_4_desc',
        ];

        foreach ($allowed as $key) {
            if ($request->has($key)) {
                Setting::set($key, $request->input($key, ''));
            }
        }

        Cache::forget('site_settings');

        return redirect()
            ->route('admin.content.index')
            ->with('success', '✅ Konten berhasil disimpan!');
    }
}