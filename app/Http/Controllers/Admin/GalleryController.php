<?php
namespace App\Http\Controllers\Admin;
 
use App\Http\Controllers\Controller;
use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
 
class GalleryController extends Controller
{
    public function index()
    {
        $galleries = Gallery::latest()->paginate(12);
        return view('admin.galleries.index', compact('galleries'));
    }
 
    public function create()
    {
        return view('admin.galleries.create');
    }
 
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'     => 'required|string|max:255',
            'image'     => 'required|image|max:4096',
            'is_active' => 'nullable|boolean',
        ]);
        $validated['is_active'] = $request->boolean('is_active', true);
        $validated['image']     = $request->file('image')->store('galleries', 'public');
        Gallery::create($validated);
        return redirect()->route('admin.galleries.index')->with('success', 'Foto berhasil ditambahkan!');
    }
 
    public function edit(Gallery $gallery)
    {
        return view('admin.galleries.edit', compact('gallery'));
    }
 
    public function update(Request $request, Gallery $gallery)
    {
        $validated = $request->validate([
            'title'     => 'required|string|max:255',
            'image'     => 'nullable|image|max:4096',
            'is_active' => 'nullable|boolean',
        ]);
        $validated['is_active'] = $request->boolean('is_active', true);
        if ($request->hasFile('image')) {
            if ($gallery->image) Storage::disk('public')->delete($gallery->image);
            $validated['image'] = $request->file('image')->store('galleries', 'public');
        }
        $gallery->update($validated);
        return redirect()->route('admin.galleries.index')->with('success', 'Foto berhasil diperbarui!');
    }
 
    public function destroy(Gallery $gallery)
    {
        if ($gallery->image) Storage::disk('public')->delete($gallery->image);
        $gallery->delete();
        return redirect()->route('admin.galleries.index')->with('success', 'Foto berhasil dihapus.');
    }
}