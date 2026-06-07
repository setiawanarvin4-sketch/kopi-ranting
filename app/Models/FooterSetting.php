<?php
// ═══════════════════════════════════════════════════════════════
// FILE: app/Models/FooterSetting.php
// ═══════════════════════════════════════════════════════════════
namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
 
class FooterSetting extends Model
{
    protected $fillable = ['key', 'value', 'group', 'label', 'type', 'order'];
 
    /**
     * Ambil value footer berdasarkan key, dengan cache 60 menit
     */
    public static function get(string $key, $default = null): mixed
    {
        $all = static::getAllCached();
        return $all[$key] ?? $default;
    }
 
    /**
     * Simpan/update value footer dan clear cache
     */
    public static function set(string $key, $value): void
    {
        static::updateOrCreate(
            ['key' => $key],
            ['value' => $value]
        );
        Cache::forget('footer_settings_all');
    }
 
    /**
     * Ambil semua footer settings sebagai key=>value array (dengan cache)
     */
    public static function getAllCached(): array
    {
        return Cache::remember('footer_settings_all', 3600, function () {
            return static::pluck('value', 'key')->toArray();
        });
    }
 
    /**
     * Ambil settings grouped by group
     */
    public static function getGrouped(): array
    {
        return static::orderBy('group')->orderBy('order')
            ->get()
            ->groupBy('group')
            ->toArray();
    }
 
    /**
     * Clear cache setelah update
     */
    public static function clearCache(): void
    {
        Cache::forget('footer_settings_all');
    }
 
    /**
     * Ambil footer links sebagai array (untuk footer blade)
     */
    public static function getLinks(): array
    {
        $links = [];
        for ($i = 1; $i <= 6; $i++) {
            $label = static::get("link_{$i}_label");
            $url   = static::get("link_{$i}_url");
            if ($label && $url) {
                $links[] = ['label' => $label, 'url' => $url];
            }
        }
        return $links;
    }
 
    /**
     * Ambil social media sebagai array
     */
    public static function getSocials(): array
    {
        $socials = [];
        $platforms = ['instagram', 'facebook', 'tiktok', 'twitter'];
        foreach ($platforms as $platform) {
            $url = static::get("social_{$platform}");
            if ($url) {
                $socials[$platform] = $url;
            }
        }
        return $socials;
    }
}