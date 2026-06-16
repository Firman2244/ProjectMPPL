<?php

namespace Database\Seeders;

use App\Models\MenuItem;
use Illuminate\Database\Seeder;

class MenuItemSeeder extends Seeder
{
    public function run(): void
    {
        $menus = [
            [
                'name' => 'Classic Espresso',
                'category' => 'Kopi',
                'price' => 25000,
                'short_desc' => 'Ekstraksi kopi murni dari biji kopi Arabika pilihan.',
                'long_desc' => 'Dibuat dengan takaran yang presisi dan tekanan 9 bar, menghasilkan crema yang kaya dan rasa yang kuat. Cocok untuk Anda yang membutuhkan dorongan energi di pagi hari. Kami menggunakan campuran house blend \'Lugo Dark\' yang memiliki notes cokelat hitam dan sedikit karamel.',
                'image' => 'https://images.unsplash.com/photo-1650967229895-dc2f27f89813?w=800&q=80',
                'ingredients' => ['100% Arabica House Blend (Lugo Dark)'],
                'calories' => '5 kcal',
                'rating' => 4.8
            ],
            [
                'name' => 'Artisan Cappuccino',
                'category' => 'Kopi',
                'price' => 40000,
                'short_desc' => 'Keseimbangan sempurna antara espresso, susu steam, dan foam tebal.',
                'long_desc' => 'Minuman klasik Italia yang diracik oleh barista kami dengan seni latte yang indah. Menggunakan rasio 1:1:1 antara espresso, susu panas, dan foam susu yang lembut. Anda bisa memilih susu sapi murni, oat milk, atau almond milk sebagai pilihan alternatif.',
                'image' => 'https://images.unsplash.com/photo-1602531151551-c51e384ff73c?w=800&q=80',
                'ingredients' => ['Espresso', 'Fresh Milk / Oat / Almond'],
                'calories' => '120 kcal',
                'rating' => 4.9
            ],
            [
                'name' => 'Lugo Signature Latte',
                'category' => 'Kopi',
                'price' => 48000,
                'short_desc' => 'Paduan rahasia dengan vanilla bean asli dan creamy milk.',
                'long_desc' => 'Menu andalan kami! Kami menggunakan biji vanila madagaskar asli yang diekstrak menjadi sirup buatan sendiri, tanpa perisa buatan. Dipadukan dengan espresso ganda dan susu yang di-steam hingga suhu optimal untuk mengeluarkan rasa manis alaminya.',
                'image' => 'https://images.unsplash.com/photo-1774529239747-125d7a0bf928?w=800&q=80',
                'ingredients' => ['Double Shot Espresso', 'Madagascar Vanilla Bean', 'Fresh Milk', 'Brown Sugar'],
                'calories' => '180 kcal',
                'rating' => 5.0
            ],
            [
                'name' => 'Premium Uji Matcha',
                'category' => 'Non Kopi',
                'price' => 45000,
                'short_desc' => 'Teh hijau matcha asli dari Kyoto, Jepang, disajikan dengan susu.',
                'long_desc' => 'Menggunakan bubuk teh hijau kualitas ceremonial grade yang diimpor langsung dari Uji, Kyoto. Dikocok menggunakan chasen (bambu pengocok tradisional) untuk menghasilkan buih yang halus, kemudian dituangkan ke atas susu segar.',
                'image' => 'https://images.unsplash.com/photo-1751956066306-c5684cbcf385?w=800&q=80',
                'ingredients' => ['Ceremonial Grade Uji Matcha', 'Simple Syrup', 'Fresh Milk'],
                'calories' => '145 kcal',
                'rating' => 4.7
            ],
            [
                'name' => 'Butter Croissant',
                'category' => 'Kue & Roti',
                'price' => 28000,
                'short_desc' => 'Croissant ala Prancis yang renyah dan kaya akan mentega.',
                'long_desc' => 'Dipanggang setiap pagi (freshly baked) di dapur kami menggunakan mentega Prancis premium (Elle & Vire). Menghasilkan tekstur yang sangat renyah di luar dan berongga (honeycomb) serta lembut di dalam. Sangat cocok disajikan bersama secangkir cappuccino hangat.',
                'image' => 'https://images.unsplash.com/photo-1712723246766-3eaea22e52ff?w=800&q=80',
                'ingredients' => ['Wheat Flour', 'French Butter', 'Water', 'Salt', 'Yeast'],
                'calories' => '270 kcal',
                'rating' => 4.9
            ],
            [
                'name' => 'Truffle Mushroom Pasta',
                'category' => 'Hidangan Utama',
                'price' => 75000,
                'short_desc' => 'Fettuccine krim jamur dengan aroma minyak truffle.',
                'long_desc' => 'Pasta al dente yang dimasak dengan tiga jenis jamur pilihan (champignon, shimeji, portobello) dalam balutan saus krim Parmesan yang kental. Disempurnakan dengan tetesan minyak truffle putih dan taburan peterseli segar.',
                'image' => 'https://images.unsplash.com/photo-1563385208-c07972e17703?w=800&q=80',
                'ingredients' => ['Fettuccine', 'Truffle Oil', 'Mixed Mushrooms', 'Cooking Cream', 'Parmesan Cheese'],
                'calories' => '550 kcal',
                'rating' => 4.8
            ]
        ];

        foreach ($menus as $menu) {
            MenuItem::create($menu);
        }
    }
}
