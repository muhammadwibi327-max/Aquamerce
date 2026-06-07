<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ===== ADMIN =====
        User::create([
            'name'      => 'Admin Aquamerce',
            'email'     => 'admin@aquamerce.id',
            'password'  => bcrypt('aquamerceadmin04'),
            'is_admin'  => true,
        ]);

        // ===== CATEGORIES =====
        $categories = [

            [
                'name' => 'Cupang',
                'slug' => 'cupang',
                'description' => 'Berbagai jenis ikan cupang premium'
            ],

            [
                'name' => 'Channa',
                'slug' => 'channa',
                'description' => 'Ikan predator channa berkualitas'
            ],

            [
                'name' => 'Arwana',
                'slug' => 'arwana',
                'description' => 'Ikan arwana eksklusif dan premium'
            ],

            [
                'name' => 'Guppy',
                'slug' => 'guppy',
                'description' => 'Guppy warna cantik dan sehat'
            ],

            [
                'name' => 'Discus',
                'slug' => 'discus',
                'description' => 'Ikan discus import berkualitas'
            ],

            [
                'name' => 'Koi',
                'slug' => 'koi',
                'description' => 'Ikan koi pilihan dengan warna terbaik'
            ],
        ];

        foreach ($categories as $cat) {
            Category::create($cat);
        }

        // ===== PRODUCTS =====
        $products = [

            // CUPANG
            [
                'category_id' => 1,
                'name' => 'Cupang Halfmoon Blue Rim',
                'price' => 150000,
                'discount_price' => 120000,
                'stock' => 15,
                'is_featured' => true
            ],

            [
                'category_id' => 1,
                'name' => 'Cupang Nemo Galaxy',
                'price' => 180000,
                'discount_price' => null,
                'stock' => 10,
                'is_featured' => true
            ],

            // CHANNA
            [
                'category_id' => 2,
                'name' => 'Channa Barca',
                'price' => 300000,
                'discount_price' => null,
                'stock' => 8,
                'is_featured' => true
            ],

            [
                'category_id' => 2,
                'name' => 'Channa Andrao',
                'price' => 250000,
                'discount_price' => 220000,
                'stock' => 12,
                'is_featured' => false
            ],

            // ARWANA
            [
                'category_id' => 3,
                'name' => 'Arwana Silver',
                'price' => 850000,
                'discount_price' => 780000,
                'stock' => 5,
                'is_featured' => true
            ],

            [
                'category_id' => 3,
                'name' => 'Arwana Super Red',
                'price' => 2500000,
                'discount_price' => null,
                'stock' => 3,
                'is_featured' => true
            ],

            // GUPPY
            [
                'category_id' => 4,
                'name' => 'Guppy Blue Moscow',
                'price' => 75000,
                'discount_price' => 60000,
                'stock' => 30,
                'is_featured' => false
            ],

            [
                'category_id' => 4,
                'name' => 'Guppy Full Platinum',
                'price' => 90000,
                'discount_price' => null,
                'stock' => 25,
                'is_featured' => true
            ],

            // DISCUS
            [
                'category_id' => 5,
                'name' => 'Discus Blue Diamond',
                'price' => 450000,
                'discount_price' => 399000,
                'stock' => 7,
                'is_featured' => true
            ],

            [
                'category_id' => 5,
                'name' => 'Discus Marlboro Red',
                'price' => 500000,
                'discount_price' => null,
                'stock' => 6,
                'is_featured' => false
            ],

            // KOI
            [
                'category_id' => 6,
                'name' => 'Koi Kohaku Jepang',
                'price' => 650000,
                'discount_price' => 599000,
                'stock' => 9,
                'is_featured' => true
            ],

            [
                'category_id' => 6,
                'name' => 'Koi Showa Sanshoku',
                'price' => 720000,
                'discount_price' => null,
                'stock' => 4,
                'is_featured' => true
            ],
        ];

        foreach ($products as $prod) {

            Product::create([

                'category_id'       => $prod['category_id'],
                'name'              => $prod['name'],
                'slug'              => Str::slug($prod['name']),

                'description'       =>
                    'Ikan hias ' . $prod['name'] .
                    ' berkualitas premium, sehat, aktif, dan siap kirim dari Aquamerce.',

                'short_description' =>
                    'Ikan hias premium sehat dan berkualitas.',

                'price'             => $prod['price'],
                'discount_price'    => $prod['discount_price'],
                'stock'             => $prod['stock'],
                'weight'            => rand(100, 1000),

                'is_active'         => true,
                'is_featured'       => $prod['is_featured'],
            ]);
        }
    }
}