<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        $settings = [
            ['key' => 'ongkir_1_km_max',  'value' => '2'],
            ['key' => 'ongkir_1_price',   'value' => '5000'],
            ['key' => 'ongkir_2_km_max',  'value' => '5'],
            ['key' => 'ongkir_2_price',   'value' => '10000'],
            ['key' => 'ongkir_3_price',   'value' => '15000'],
        ];

        foreach ($settings as $s) {
            DB::table('settings')->updateOrInsert(
                ['key' => $s['key']],
                ['value' => $s['value'], 'updated_at' => now(), 'created_at' => now()]
            );
        }
    }
    public function down(): void {}
};