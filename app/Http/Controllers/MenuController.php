<?php
namespace App\Http\Controllers;
 
use App\Models\Product;
use App\Models\Category;
 
class MenuController extends Controller
{

   public function ongkirSettings()
{
    return response()->json([
        'tier1_km'       => (float) \App\Models\Setting::get('ongkir_1_km_max', 2),
        'tier1_price'    => (int)   \App\Models\Setting::get('ongkir_1_price', 5000),
        'tier1_estimasi' =>         \App\Models\Setting::get('ongkir_1_estimasi', '10 – 15 menit'),
        'tier2_km'       => (float) \App\Models\Setting::get('ongkir_2_km_max', 5),
        'tier2_price'    => (int)   \App\Models\Setting::get('ongkir_2_price', 10000),
        'tier2_estimasi' =>         \App\Models\Setting::get('ongkir_2_estimasi', '20 – 30 menit'),
        'tier3_price'    => (int)   \App\Models\Setting::get('ongkir_3_price', 15000),
        'tier3_estimasi' =>         \App\Models\Setting::get('ongkir_3_estimasi', '30 – 60 menit'),
    ]);
}

    public function index()
    {
        $categories = Category::withCount(['products' => function ($q) {
            $q->where('is_active', true);
        }])->orderBy('name')->get();
 
        // Ambil SEMUA produk aktif (filter via JS di frontend)
        $products = Product::with('category')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();
 
        $totalProducts   = $products->count();
        $totalCategories = $categories->count();
 
        return view('menu', compact('categories', 'products', 'totalProducts', 'totalCategories'));
    }
}