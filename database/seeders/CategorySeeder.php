<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder {
    public function run(): void {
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
            DB::table('categories')->updateOrInsert(
                ['slug' => $cat['slug']],
                array_merge($cat, [
                    'created_at' => now(),
                    'updated_at' => now(),
                ])
            );
        }
    }
}