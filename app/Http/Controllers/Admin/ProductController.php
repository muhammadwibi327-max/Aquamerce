<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductRequest;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Http\Request;


class ProductController extends Controller
{
    // ════════════════════════════════════════
    // INDEX — Tampilkan semua produk
    // GET /admin/products
    // ════════════════════════════════════════
  public function index(Request $request)
{
    $stats = [
        'total'     => Product::count(),
        'active'    => Product::where('is_active', true)->count(),
        'low_stock' => Product::whereBetween('stock', [1, 5])->count(),
        'out_stock' => Product::where('stock', 0)->count(),
    ];

    $query = Product::with(['category', 'primaryImage']);

    if ($request->filled('search')) {
        $query->where('name', 'like', '%' . $request->search . '%');
    }

    if ($request->filled('category')) {
        $query->where('category_id', $request->category);
    }

    if ($request->filled('status')) {
        $query->where('is_active', $request->status);
    }

    $products = $query
        ->latest()
        ->paginate(10)
        ->withQueryString();

    $categories = Category::orderBy('name')->get();

    return view('admin.products.index', compact(
        'products',
        'stats',
        'categories'
    ));
}

    // ════════════════════════════════════════
    // CREATE — Tampilkan form tambah produk
    // GET /admin/products/create
    // ════════════════════════════════════════
    public function create()
    {
        $categories = Category::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('admin.products.create', compact('categories'));
    }

    // ════════════════════════════════════════
    // STORE — Simpan produk baru ke database
    // POST /admin/products
    // ════════════════════════════════════════
    public function store(ProductRequest $request)
    {
        // LANGKAH 1: Buat slug unik dari nama produk
        $slug = Str::slug($request->name);

        // Kalau slug sudah ada, tambahkan timestamp agar unik
        if (Product::where('slug', $slug)->exists()) {
            $slug = $slug . '-' . time();
        }

        // LANGKAH 2: Simpan data produk ke tabel products
        $product = Product::create([
            'category_id'       => $request->category_id,
            'name'              => $request->name,
            'slug'              => $slug,
            'description'       => $request->description,
            'short_description' => $request->short_description,
            'price'             => $request->price,
            'discount_price'    => $request->discount_price ?: null,
            'stock'             => $request->stock,
            'weight'            => $request->weight,
            'is_active'         => $request->boolean('is_active'),
            'is_featured'       => $request->boolean('is_featured'),
        ]);

        // LANGKAH 3: Upload gambar kalau ada
        if ($request->hasFile('image')) {
            // Simpan file ke storage/app/public/products/
            // Laravel otomatis generate nama file yang unik
            $path = $request->file('image')->store('products', 'public');

            // Simpan path ke tabel product_images
            ProductImage::create([
                'product_id' => $product->id,
                'image_path' => $path,
                'is_primary' => true,
                'sort_order' => 0,
            ]);
        }

        // Redirect ke daftar produk dengan pesan sukses
        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk "' . $product->name . '" berhasil ditambahkan! 🎉');
    }

    // ════════════════════════════════════════
    // EDIT — Tampilkan form edit produk
    // GET /admin/products/{product}/edit
    // ════════════════════════════════════════
    public function edit(Product $product)
    {
        // Load relasi yang dibutuhkan form
        $product->load('primaryImage', 'images');

        $categories = Category::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('admin.products.edit', compact('product', 'categories'));
    }

    // ════════════════════════════════════════
    // UPDATE — Simpan perubahan produk
    // PUT/PATCH /admin/products/{product}
    // ════════════════════════════════════════
    public function update(ProductRequest $request, Product $product)
    {
        // LANGKAH 1: Update data produk
        $product->update([
            'category_id'       => $request->category_id,
            'name'              => $request->name,
            'description'       => $request->description,
            'short_description' => $request->short_description,
            'price'             => $request->price,
            'discount_price'    => $request->discount_price ?: null,
            'stock'             => $request->stock,
            'weight'            => $request->weight,
            'is_active'         => $request->boolean('is_active'),
            'is_featured'       => $request->boolean('is_featured'),
        ]);

        // LANGKAH 2: Ganti gambar jika ada file baru diupload
        if ($request->hasFile('image')) {

            // Hapus gambar lama dari storage (hemat space)
            if ($product->primaryImage) {
                Storage::disk('public')->delete($product->primaryImage->image_path);
                $product->primaryImage->delete();
            }

            // Simpan gambar baru
            $path = $request->file('image')->store('products', 'public');

            ProductImage::create([
                'product_id' => $product->id,
                'image_path' => $path,
                'is_primary' => true,
                'sort_order' => 0,
            ]);
        }

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk "' . $product->name . '" berhasil diperbarui!');
    }

    // ════════════════════════════════════════
    // DESTROY — Hapus produk
    // DELETE /admin/products/{product}
    // ════════════════════════════════════════
    public function destroy(Product $product)
    {
        // LANGKAH 1: Hapus semua file gambar dari storage dulu
        // (database cascade akan hapus record product_images otomatis)
        foreach ($product->images as $image) {
            Storage::disk('public')->delete($image->image_path);
        }

        // LANGKAH 2: Hapus produk (product_images terhapus otomatis via onDelete cascade)
        $product->delete();

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil dihapus dari katalog.');
    }
}