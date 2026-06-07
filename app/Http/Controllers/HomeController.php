<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Testimonial;


class HomeController extends Controller
{
    public function index()
    {
        // Ambil 6 kategori terpopuler (berdasarkan jumlah produk)
        $categories = Category::where('is_active', true)
            ->withCount('products')
            ->orderByDesc('products_count')
            ->take(6)
            ->get();

        // Ambil 8 produk unggulan (is_featured = true)
        $featured_products = Product::where('is_active', true)
            ->where('is_featured', true)
            ->with(['category', 'primaryImage'])
            ->latest()
            ->take(8)
            ->get();

        // Ambil 8 produk terbaru
        $new_products = Product::where('is_active', true)
            ->with(['category', 'primaryImage'])
            ->latest()
            ->take(8)
            ->get();

            //     $testimonials = Testimonial::with([
            // 'user',
            // 'product'
            // ])
            // ->where('status','approved')
            // ->latest()
            // ->take(6)
            // ->get();
            $testimonials = Testimonial::with(['user', 'product'])
            ->where('status', 'approved')
            ->latest()
            ->take(6)
            ->get();

        return view('home.index', compact(
            'categories',
            'featured_products',
            'new_products',
            'testimonials'
        ));        
    }
}