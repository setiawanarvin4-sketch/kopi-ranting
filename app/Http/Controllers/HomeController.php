<?php
// ═══════════════════════════════════════════════════════════════
// FILE: app/Http/Controllers/HomeController.php
// ═══════════════════════════════════════════════════════════════
namespace App\Http\Controllers;
 
use App\Models\Product;
use App\Models\Promo;
use App\Models\Gallery;
use App\Models\Setting;
 
class HomeController extends Controller
{
    public function index()
    {
        $featured = Product::with('category')
            ->where('is_featured', true)
            ->where('is_active', true)
            ->take(4)->get();
        return view('home', compact('featured'));
    }
 
    public function promo()
    {
        $promos = Promo::where('is_active', true)->latest()->get();
        return view('promo', compact('promos'));
    }
 
    public function gallery()
    {
        $galleries = Gallery::where('is_active', true)->latest()->get();
        return view('gallery', compact('galleries'));
    }
 
    public function about()
    {
        return view('about');
    }
 
    public function contact()
    {
        $wa      = Setting::get('whatsapp_number', '6281234567890');
        $address = Setting::get('address', 'Jl. Ranting No. 01, Bengkulu');
        $maps    = Setting::get('maps_embed', '');
        return view('contact', compact('wa', 'address', 'maps'));
    }
}