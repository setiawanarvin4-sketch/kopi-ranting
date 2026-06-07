<?php
// ═══════════════════════════════════════════════════════════════
// FILE: app/Http/Controllers/Admin/ProductController.php
// GANTI SELURUH ISI FILE
// ═══════════════════════════════════════════════════════════════
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category')->latest();
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }
        $products   = $query->get();
        $categories = Category::orderBy('name')->get();
        return view('admin.products.index', compact('products', 'categories'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'         => 'required|string|max:255|unique:products,name',
            'category_id'  => 'required|exists:categories,id',
            'price'        => 'required|integer|min:0',
            'price_ice'    => 'nullable|integer|min:0',
            'stock'        => 'required|integer|min:0',
            'description'  => 'nullable|string|max:1000',
            'image'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_featured'  => 'nullable|boolean',
            'variant_type' => 'required|in:none,ice_hot',
            'variant_note' => 'nullable|string|max:255',
        ], [
            'name.required'        => 'Nama produk wajib diisi.',
            'name.unique'          => 'Nama produk sudah digunakan.',
            'category_id.required' => 'Kategori wajib dipilih.',
            'price.required'       => 'Harga wajib diisi.',
            'image.max'            => 'Ukuran gambar maksimal 2MB.',
        ]);

        $validated['slug']        = $this->uniqueSlug($validated['name']);
        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['is_active']   = true;

        // Jika bukan ice_hot, kosongkan price_ice
        if ($validated['variant_type'] !== 'ice_hot') {
            $validated['price_ice'] = null;
        }

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        Product::create($validated);

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk "' . $validated['name'] . '" berhasil ditambahkan!');
    }

    public function edit(Product $product)
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name'         => 'required|string|max:255|unique:products,name,' . $product->id,
            'category_id'  => 'required|exists:categories,id',
            'price'        => 'required|integer|min:0',
            'price_ice'    => 'nullable|integer|min:0',
            'stock'        => 'required|integer|min:0',
            'description'  => 'nullable|string|max:1000',
            'image'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_featured'  => 'nullable|boolean',
            'is_active'    => 'nullable|boolean',
            'variant_type' => 'required|in:none,ice_hot',
            'variant_note' => 'nullable|string|max:255',
        ]);

        $validated['slug']        = $this->uniqueSlug($validated['name'], $product->id);
        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['is_active']   = $request->boolean('is_active');

        if ($validated['variant_type'] !== 'ice_hot') {
            $validated['price_ice'] = null;
        }

        if ($request->hasFile('image')) {
            if ($product->image) Storage::disk('public')->delete($product->image);
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($validated);

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk "' . $product->name . '" berhasil diperbarui!');
    }

    public function destroy(Product $product)
    {
        $name = $product->name;
        if ($product->image) Storage::disk('public')->delete($product->image);
        $product->delete();
        return redirect()->route('admin.products.index')
            ->with('success', 'Produk "' . $name . '" berhasil dihapus.');
    }

    public function toggleActive(Product $product)
    {
        $product->update(['is_active' => !$product->is_active]);
        $status = $product->is_active ? 'diaktifkan' : 'dinonaktifkan';
        return back()->with('success', 'Produk berhasil ' . $status . '.');
    }

    private function uniqueSlug(string $name, ?int $exceptId = null): string
    {
        $slug = $original = Str::slug($name);
        $i    = 1;
        while (true) {
            $q = Product::where('slug', $slug);
            if ($exceptId) $q->where('id', '!=', $exceptId);
            if (!$q->exists()) break;
            $slug = $original . '-' . $i++;
        }
        return $slug;
    }
}