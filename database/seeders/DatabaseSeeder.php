<?php
// ═══════════════════════════════════════════════════════════════
// FILE: database/seeders/DatabaseSeeder.php
// ═══════════════════════════════════════════════════════════════

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── Admin default ──
        User::firstOrCreate(
            ['email' => 'admin@kopiranting.com'],
            ['name' => 'Admin', 'password' => Hash::make('password')]
        );

        // ── Kategori ──
        $categories = [
            ['name' => 'Espresso',  'slug' => 'espresso'],
            ['name' => 'Kopsu',     'slug' => 'kopsu'],
            ['name' => 'Signature', 'slug' => 'signature'],
            ['name' => 'Matcha',    'slug' => 'matcha'],
            ['name' => 'Choco',     'slug' => 'choco'],
            ['name' => 'Tea',       'slug' => 'tea'],
            ['name' => 'Food',      'slug' => 'food'],
            ['name' => 'Snack',     'slug' => 'snack'],
        ];
        foreach ($categories as $cat) {
            Category::firstOrCreate(['slug' => $cat['slug']], $cat);
        }

        // ── Produk sample ──
        $catMap = Category::pluck('id', 'slug');

        $products = [
            ['name'=>'Kopsu Aren',         'slug'=>'kopsu-aren',        'cat'=>'kopsu',     'price'=>18000,'stock'=>25,'featured'=>true],
            ['name'=>'Signature Ranting',  'slug'=>'signature-ranting', 'cat'=>'signature', 'price'=>20000,'stock'=>18,'featured'=>true],
            ['name'=>'Matcha Latte',       'slug'=>'matcha-latte',      'cat'=>'matcha',    'price'=>18000,'stock'=>20,'featured'=>true],
            ['name'=>'Caramel Macchiato',  'slug'=>'caramel-macchiato', 'cat'=>'espresso',  'price'=>22000,'stock'=>15,'featured'=>true],
            ['name'=>'Americano',          'slug'=>'americano',         'cat'=>'espresso',  'price'=>15000,'stock'=>30,'featured'=>false],
            ['name'=>'Cappuccino',         'slug'=>'cappuccino',        'cat'=>'espresso',  'price'=>20000,'stock'=>25,'featured'=>false],
            ['name'=>'Kopsu Original',     'slug'=>'kopsu-original',    'cat'=>'kopsu',     'price'=>16000,'stock'=>20,'featured'=>false],
            ['name'=>'Choco Hazelnut',     'slug'=>'choco-hazelnut',    'cat'=>'choco',     'price'=>20000,'stock'=>15,'featured'=>false],
            ['name'=>'Matcha Aren',        'slug'=>'matcha-aren',       'cat'=>'matcha',    'price'=>20000,'stock'=>12,'featured'=>false],
            ['name'=>'Lemon Tea',          'slug'=>'lemon-tea',         'cat'=>'tea',       'price'=>10000,'stock'=>30,'featured'=>false],
            ['name'=>'Roti Bakar Coklat',  'slug'=>'roti-bakar-coklat', 'cat'=>'food',      'price'=>15000,'stock'=>12,'featured'=>false],
            ['name'=>'Cookies Ranting',    'slug'=>'cookies-ranting',   'cat'=>'snack',     'price'=>12000,'stock'=>20,'featured'=>false],
        ];

        foreach ($products as $p) {
            Product::firstOrCreate(
                ['slug' => $p['slug']],
                [
                    'name'        => $p['name'],
                    'category_id' => $catMap[$p['cat']] ?? 1,
                    'price'       => $p['price'],
                    'stock'       => $p['stock'],
                    'is_featured' => $p['featured'],
                    'is_active'   => true,
                    'description' => '',
                ]
            );
        }
                // ── Seeder tambahan ──
        $this->call([
            FooterSettingSeeder::class,
        ]);
    }
}