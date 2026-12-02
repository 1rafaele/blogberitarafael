<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PostSeeder extends Seeder
{
    /**
     * Mengisi contoh berita (10 berita: 4 tampil di slider, 1 draft).
     * Gambar contoh ada di storage/app/public/posts (seed-*.svg).
     */
    public function run(): void
    {
        // Hanya mengisi jika belum ada berita sama sekali
        if (Post::exists()) {
            return;
        }

        $admin = User::where('email', 'admin@blog.test')->firstOrFail();
        $categories = Category::pluck('id', 'name');

        // [judul, kategori, tampil di slider?, terbit?]
        $items = [
            ['Atlet Pelajar Raih Medali Emas Kejuaraan Renang', 'Olahraga', false, true],
            ['Startup Pertanian Perkenalkan Sensor Tanah Berbasis IoT', 'Teknologi', false, true],
            ['Harga Kebutuhan Pokok Stabil Menjelang Akhir Tahun', 'Ekonomi', false, true],
            ['Pantai Selatan Bersiap Sambut Musim Liburan Akhir Tahun', 'Nasional', false, false],
            ['Tim Muda Daerah Juarai Turnamen Sepak Bola Antarprovinsi', 'Olahraga', true, true],
            ['UMKM Digital Tumbuh Pesat, Transaksi Daring Naik Dua Kali Lipat', 'Ekonomi', false, true],
            ['Konser Musik Amal Galang Dana untuk Pendidikan Anak', 'Hiburan', true, true],
            ['Wisata Pegunungan Jadi Pilihan Favorit Libur Panjang Akhir Tahun', 'Nasional', false, true],
            ['Festival Budaya Nusantara Ramaikan Akhir Pekan di Ibu Kota', 'Nasional', true, true],
            ['Kampus Lokal Kembangkan Aplikasi Pemantau Kualitas Udara', 'Teknologi', true, true],
        ];

        foreach ($items as $i => [$title, $category, $featured, $published]) {
            $admin->posts()->create([
                'category_id' => $categories[$category],
                'title' => $title,
                'slug' => Str::slug($title),
                'excerpt' => $title . '. Simak informasi selengkapnya di sini.',
                'body' => $title . ".\n\n"
                    . "Informasi ini disusun sebagai contoh isi berita untuk praktikum Framework Programming. "
                    . "Setiap paragraf dipisahkan oleh satu baris kosong agar tampil rapi di halaman detail.\n\n"
                    . "Pembaca dapat mengikuti perkembangan selanjutnya di portal ini.",
                'image' => 'posts/seed-' . Str::slug($category) . '.svg',
                'is_featured' => $featured,
                'is_published' => $published,
                'published_at' => $published ? now()->subMinutes($i * 10) : null,
            ]);
        }
    }
}
