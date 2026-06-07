<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $fillable = ['key', 'value'];

    /*
    |--------------------------------------------------------------------------
    | GET SINGLE VALUE
    |--------------------------------------------------------------------------
    */
    public static function get(string $key, $default = null)
    {
        $all = Cache::remember('site_settings', 3600, function () {
            return static::pluck('value', 'key')->toArray();
        });

        return $all[$key] ?? $default;
    }

    /*
    |--------------------------------------------------------------------------
    | SET SINGLE VALUE
    |--------------------------------------------------------------------------
    */
    public static function set(string $key, $value): void
    {
        static::updateOrCreate(
            ['key' => $key],
            ['value' => $value]
        );

        static::clearCache();
    }

    /*
    |--------------------------------------------------------------------------
    | GET MANY
    |--------------------------------------------------------------------------
    */
    public static function getMany(array $keys): array
    {
        $all = Cache::remember('site_settings', 3600, function () {
            return static::pluck('value', 'key')->toArray();
        });

        $result = [];

        foreach ($keys as $key => $default) {
            $result[$key] = $all[$key] ?? $default;
        }

        return $result;
    }

    /*
    |--------------------------------------------------------------------------
    | SET MANY
    |--------------------------------------------------------------------------
    */
    public static function setMany(array $data): void
    {
        foreach ($data as $key => $value) {
            static::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }

        static::clearCache();
    }

    /*
    |--------------------------------------------------------------------------
    | FOOTER LINKS
    |--------------------------------------------------------------------------
    */
    public static function getLinks(): array
    {
        return [
            [
                'label' => 'Home',
                'url'   => route('home'),
            ],
            [
                'label' => 'Menu',
                'url'   => route('menu'),
            ],
            [
                'label' => 'Promo',
                'url'   => route('promo'),
            ],
            [
                'label' => 'Galeri',
                'url'   => route('gallery'),
            ],
            [
                'label' => 'About',
                'url'   => route('about'),
            ],
            [
                'label' => 'Contact',
                'url'   => route('contact'),
            ],
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | CLEAR CACHE
    |--------------------------------------------------------------------------
    */
    public static function clearCache(): void
    {
        Cache::forget('site_settings');
    }
}