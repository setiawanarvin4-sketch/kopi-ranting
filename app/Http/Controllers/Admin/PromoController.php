<?php
namespace App\Http\Controllers\Admin;
 
use App\Http\Controllers\Controller;
use App\Models\Promo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
 
class PromoController extends Controller
{
    public function index()
    {
        $promos = Promo::latest()->paginate(10);
        return view('admin.promos.index', compact('promos'));
    }
 
    public function create()
{
    $products = \App\Models\Product::orderBy('name')->get();

    return view('admin.promos.create', compact('products'));
}
 
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'          => 'required|string|max:255',
            'description'    => 'nullable|string',
            'discount_label' => 'nullable|string|max:50',
            'image'          => 'nullable|image|max:2048',
            'is_active'      => 'nullable|boolean',
        ]);

        $validated['product_id']       = $request->product_id ?: null;
        $validated['promo_price']      = $request->promo_price ?: null;
        $validated['discount_percent'] = $request->discount_percent ?: null;
        $validated['is_active']        = $request->boolean('is_active', true);
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('promos', 'public');
        }
        Promo::create($validated);
        return redirect()->route('admin.promos.index')->with('success', 'Promo berhasil ditambahkan!');
    }
 
    public function edit(Promo $promo)
{
    $products = \App\Models\Product::orderBy('name')->get();

    return view('admin.promos.edit', compact('promo', 'products'));
}
 
    public function update(Request $request, Promo $promo)
    {
        $validated = $request->validate([
            'title'          => 'required|string|max:255',
            'description'    => 'nullable|string',
            'discount_label' => 'nullable|string|max:50',
            'image'          => 'nullable|image|max:2048',
            'is_active'      => 'nullable|boolean',
        ]);
        $validated['is_active']        = $request->boolean('is_active', true);
        $validated['product_id']       = $request->product_id ?: null;
        $validated['promo_price']      = $request->promo_price ?: null;
        $validated['discount_percent'] = $request->discount_percent ?: null;
        if ($request->hasFile('image')) {
            if ($promo->image) Storage::disk('public')->delete($promo->image);
            $validated['image'] = $request->file('image')->store('promos', 'public');
        }
        $promo->update($validated);
        return redirect()->route('admin.promos.index')->with('success', 'Promo berhasil diperbarui!');
    }
 
    public function destroy(Promo $promo)
    {
        if ($promo->image) Storage::disk('public')->delete($promo->image);
        $promo->delete();
        return redirect()->route('admin.promos.index')->with('success', 'Promo berhasil dihapus.');
    }
}