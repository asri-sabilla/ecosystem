<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // ==========================
        // ADMIN
        // ==========================
        User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Administrator',
                'phone' => '081234567890',
                'password' => Hash::make('admin123'),
            ]
        );

        $products = [
            ['Bio-Gro Liquid 5L', 'Pupuk Cair', 'Nutrisi cair pekat untuk daun dan akar tanaman produktif.', 95000, 'https://images.unsplash.com/photo-1608571423902-eed4a5ad8108?auto=format&fit=crop&w=800&q=80', 34, 'Pupuk Cair'],
            ['Anyaman Industrial', 'Kerajinan', 'Panel dekorasi dari material daur ulang untuk ruang modern.', 185000, 'https://images.unsplash.com/photo-1513519245088-0e12902e5a38?auto=format&fit=crop&w=800&q=80', 18, 'Kerajinan'],
            ['Kompos Hijau 10kg', 'Pupuk Padat', 'Kompos matang untuk kebun, taman, dan media tanam.', 75000, 'https://images.unsplash.com/photo-1464226184884-fa280b87c399?auto=format&fit=crop&w=800&q=80', 64, 'Pupuk Padat'],
            ['Bio-Slurry Pro', 'Energi', 'Produk turunan digester kaya mikroba untuk kesuburan tanah.', 120000, 'https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?auto=format&fit=crop&w=800&q=80', 21, 'Energi'],
            ['Eco-Pot Premium', 'Dekorasi', 'Pot tanaman dari komposit daur ulang dengan desain minimalis.', 125000, 'https://images.unsplash.com/photo-1485955900006-10f4d324d411?auto=format&fit=crop&w=800&q=80', 28, 'Dekorasi'],
            ['Bokashi Aktif', 'Pupuk Padat', 'Fermentasi organik siap pakai untuk mempercepat siklus pemupukan.', 65000, 'https://images.unsplash.com/photo-1530595467537-0b5996c41f2d?auto=format&fit=crop&w=800&q=80', 50, 'Pupuk Padat'],
            ['POC Limbah Buah 500ml', 'Pupuk Cair', 'Pupuk organik cair dari sisa buah dan sayur terfermentasi.', 45000, 'https://images.unsplash.com/photo-1463936575829-25148e1db1b8?auto=format&fit=crop&w=800&q=80', 75, 'Pupuk Cair'],
            ['Bak Sampah Terpilah FRP', 'Kerajinan', 'Bak sampah modular tahan cuaca untuk area publik dan kantor.', 350000, 'https://images.unsplash.com/photo-1611284446314-60a58ac0deb9?auto=format&fit=crop&w=800&q=80', 12, 'Kerajinan'],
        ];

        foreach ($products as [$name, $category, $description, $price, $imageUrl, $stock, $badge]) {
            Product::updateOrCreate(
                ['name' => $name],
                compact('category', 'description', 'price', 'stock', 'badge')
                + ['image_url' => $imageUrl]
            );
        }
    }
}