<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // ════════════════════════════════════════
    // INDEX — Daftar semua produk + filter
    // GET /products
    // ════════════════════════════════════════
public function index(Request $request)
{
    $query = Product::with('category');

    // FILTER PENCARIAN
    if ($request->filled('search')) {

    $query->where('name', 'like', '%' . $request->search . '%');

}

    // VARIABLE ACTIVE CATEGORY
    $activeCategory = null;

    // FILTER CATEGORY
    if ($request->category) {

        $activeCategory = Category::where(
            'slug',
            $request->category
        )->first();

        $query->whereHas('category', function ($q) use ($request) {

            $q->where('slug', $request->category);

        });
    }

            // FILTER HARGA MINIMUM
        if ($request->min_price) {

            $query->where('price', '>=', $request->min_price);
        }

        // FILTER HARGA MAXIMUM
        if ($request->max_price) {

            $query->where('price', '<=', $request->max_price);
        }
        
                // ── FILTER: Hanya produk diskon ──
        if ($request->boolean('on_sale')) {
            $query->whereNotNull('discount_price');
        }

        // ── FILTER: Hanya produk unggulan ──
        if ($request->boolean('featured')) {
            $query->where('is_featured', true);
        }

        // ── FILTER: Hanya produk tersedia (stok > 0) ──
        if ($request->boolean('in_stock')) {
            $query->where('stock', '>', 0);
        }

    // SORTING
    switch ($request->sort) {

        case 'price_asc':
            $query->orderBy('price', 'asc');
            break;

        case 'price_desc':
            $query->orderBy('price', 'desc');
            break;

        case 'name_asc':
            $query->orderBy('name', 'asc');
            break;

        default:
            $query->latest();
            break;
    }

    // PAGINATION
    $products = $query
                    ->paginate(12)
                    ->withQueryString();

    // CATEGORIES
    $categories = Category::where('is_active', 1)
                    ->withCount('products')
                    ->get();

    return view('products.index', compact(
        'products',
        'categories',
        'activeCategory'
    ));


    $products = $query->latest()->paginate(12);

    return view('products.index', [
        'products' => $products,
        'activeCategory' => $activeCategory,
    ]);
        // Mulai dari query dasar: produk aktif
        $query = Product::where('is_active', true)
            ->with(['category', 'primaryImage']); // eager load relasi (hemat query!)

        // ── FILTER: Kategori ──
        if ($request->filled('category')) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        // ── FILTER: Harga minimum ──
        if ($request->filled('min_price')) {
            $query->where(function ($q) use ($request) {
                // Cek harga diskon dulu, kalau tidak ada pakai harga normal
                $q->where('discount_price', '>=', $request->min_price)
                  ->orWhere(function ($q2) use ($request) {
                      $q2->whereNull('discount_price')
                         ->where('price', '>=', $request->min_price);
                  });
            });
        }

        // ── FILTER: Harga maksimum ──
        if ($request->filled('max_price')) {
            $query->where(function ($q) use ($request) {
                $q->where('discount_price', '<=', $request->max_price)
                  ->orWhere(function ($q2) use ($request) {
                      $q2->whereNull('discount_price')
                         ->where('price', '<=', $request->max_price);
                  });
            });
        }

        // ── FILTER: Hanya produk diskon ──
        if ($request->boolean('on_sale')) {
            $query->whereNotNull('discount_price');
        }

        // ── FILTER: Hanya produk unggulan ──
        if ($request->boolean('featured')) {
            $query->where('is_featured', true);
        }

        // ── FILTER: Hanya produk tersedia (stok > 0) ──
        if ($request->boolean('in_stock')) {
            $query->where('stock', '>', 0);
        }

        // ── SORTING ──
        match ($request->sort) {
            'price_asc'  => $query->orderBy('price', 'asc'),
            'price_desc' => $query->orderBy('price', 'desc'),
            'name_asc'   => $query->orderBy('name', 'asc'),
            'oldest'     => $query->oldest(),
            default      => $query->latest(), // terbaru (default)
        };

        // Pagination 12 item/halaman, keep query string di URL
        $products   = $query->paginate(12)->withQueryString();
        $categories = Category::where('is_active', true)->withCount('products')->get();

        // Kategori yang sedang aktif di filter (untuk highlight sidebar)
        $activeCategory = $request->filled('category')
            ? $categories->firstWhere('slug', $request->category)
            : null;

        return view('products.index', compact('products', 'categories', 'activeCategory'));
    }

    // ════════════════════════════════════════
    // SHOW — Detail satu produk
    // GET /products/{slug}
    // ════════════════════════════════════════
    public function show(Product $product)
    {
        // Abort 404 kalau produk tidak aktif
        abort_if(!$product->is_active, 404);

        // Load semua relasi yang dibutuhkan halaman detail
        $product->load(['category', 'images']);

        // Produk terkait dari kategori yang sama
        $related = Product::where('is_active', true)
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id) // kecualikan produk ini sendiri
            ->with(['category', 'primaryImage'])
            ->inRandomOrder()
            ->take(4)
            ->get();

        return view('products.show', compact('product', 'related'));
    }
}