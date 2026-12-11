<?php

namespace Database\Seeders;

use App\Models\Gallery;
use App\Models\News;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Terapkan foto berita & galeri asli (media pemberitaan + situs resmi
 * kadinbatukabkota.org, semuanya terverifikasi HTTP 200 saat ditambahkan)
 * ke database yang SUDAH ter-seed, tanpa menghapus data lain.
 *
 * Pakai pada instalasi yang sudah berisi data:
 *   php artisan db:seed --class=RealImagesSeeder
 * Instalasi baru cukup menjalankan DatabaseSeeder seperti biasa.
 */
class RealImagesSeeder extends Seeder
{
    public function run(): void
    {
        $fallbackAuthorId = User::query()->value('id');
        if (! $fallbackAuthorId) {
            $this->command?->warn('RealImagesSeeder: belum ada user, jalankan DatabaseSeeder dulu.');

            return;
        }

        // Berita lama: perbarui foto & atribusi sumber berdasarkan slug.
        $newsImages = [
            'sinergi-kadin-kota-batu-bank-indonesia-sekartaji-2026' => 'https://img.antaranews.com/cache/800x533/2026/12/02/sekartaji.jpg',
            'kadin-kota-batu-siapkan-rumah-kurasi-dan-rumah-vokasi' => 'https://tugumalang.id/wp-content/uploads/2024/07/WhatsApp-Image-2024-07-29-at-17.00.27.webp',
            'integrasi-pertanian-dan-umkm-kota-batu-ke-perhotelan' => 'https://cdn2.timesmedia.co.id/cdn-times/uploads/news-thumbnail/2026/03/13/qdXD3Kt7SyVJDQTGdyvgFNGFzIVdNY8Wg5Chh0JP.webp',
            'kadin-dan-bi-siapkan-umkm-malang-tembus-pasar-global' => 'https://malang.disway.id/upload/90d241bc5cb9f7cc2098ea2cc5ba1c1a.png',
            'ketua-kadin-kota-batu-2024-2029-bangun-sinergi-pemerintahan' => 'https://bidik.news/wp-content/uploads/2024/07/IMG-20240729-WA01461.jpg',
            'portal-layanan-keanggotaan-dan-transparansi-keuangan-kadin-batu' => 'https://kadinbatukabkota.org/assets/img1.jpg',
        ];

        foreach ($newsImages as $slug => $url) {
            News::where('slug', $slug)->update(['image_path' => $url]);
        }

        // Berita baru dari pemberitaan nyata (Kompas.com & JatimTIMES).
        News::updateOrCreate(
            ['slug' => 'kadin-kota-batu-berharap-pemkot-beri-izin-umkm-produksi-wine-apel'],
            [
                'title' => 'KADIN Kota Batu Berharap Pemkot Beri Izin UMKM Produksi Wine Apel',
                'category' => 'UMKM & Investasi',
                'excerpt' => 'Ketua KADIN Kota Batu Endro Wahyu Wijoyono berharap Pemkot Batu memberi izin khusus produksi wine buah apel, sekaligus memperkuat kerja sama BUMDes dan pelatihan UMKM.',
                'content' => "Ketua KADIN Kota Batu, Endro Wahyu Wijoyono, berharap Pemerintah Kota Batu memberikan izin khusus untuk produksi minuman fermentasi (wine) dari buah apel.\n\nKADIN Kota Batu juga membangun kerja sama dengan BUMDes agar produk UMKM desa masuk ke restoran dan hotel di Kota Batu.",
                'image_path' => 'https://asset.kompas.com/crops/NiQuQFF66qX2fD3yFYOCSuWbQNo=/0x0:0x0/1200x675/data/photo/2024/07/29/66a72eb390fe5.jpg',
                'is_published' => true,
                'published_at' => now()->setDate(2024, 7, 30),
                'author_id' => $fallbackAuthorId,
                'source_name' => 'Kompas.com',
                'source_url' => 'https://umkm.kompas.com/read/2024/07/30/175234383/kadin-kota-batu-berharap-pemkot-beri-izin-umkm-produksi-wine-apel',
            ]
        );

        News::updateOrCreate(
            ['slug' => 'kota-batu-didorong-punya-rumah-kurasi-dan-rumah-vokasi'],
            [
                'title' => 'Kota Batu Didorong Punya Rumah Kurasi dan Rumah Vokasi, KADIN Siapkan Program UMKM',
                'category' => 'Kegiatan KADIN',
                'excerpt' => 'Muskot KADIN Kota Batu menyoroti penyiapan Rumah Kurasi untuk daya saing produk UMKM dan Rumah Vokasi pariwisata.',
                'content' => "Musyawarah Kota (Muskot) KADIN Kota Batu membahas penyiapan Rumah Kurasi dan Rumah Vokasi sebagai langkah konkret meningkatkan serapan dan daya saing produk UMKM Kota Batu.",
                'image_path' => 'https://i0.wp.com/risetcdn.jatimtimes.com/images/2024/07/29/Muskota-Kadin-Kota-Batu-di-Senyum-Hotel-Jatim-Park-3-menyoroti-pada-pekerjajatimtimes-Pf8f0a1717eeb59e6.jpg?quality=85&strip=all&resize=1200,675',
                'is_published' => true,
                'published_at' => now()->setDate(2024, 7, 29),
                'author_id' => $fallbackAuthorId,
                'source_name' => 'JatimTIMES',
                'source_url' => 'https://jatimtimes.com/baca/317365/20240729/231100/siapkan-rumah-kurasi-serapan-dan-daya-saing-produk-umkm-jadi-pr-kadin-kota-batu',
            ]
        );

        // Galeri baru dari aset resmi kadinbatukabkota.org + pemberitaan Kompas.com.
        $newGalleries = [
            ['Ketua KADIN Endro Wahyu soal Izin Wine Apel & Pasar UMKM Kota Batu', 'Pemberdayaan UMKM', 'https://asset.kompas.com/crops/NiQuQFF66qX2fD3yFYOCSuWbQNo=/0x0:0x0/1200x675/data/photo/2024/07/29/66a72eb390fe5.jpg', 'Kompas.com', 'https://umkm.kompas.com/read/2024/07/30/175234383/kadin-kota-batu-berharap-pemkot-beri-izin-umkm-produksi-wine-apel'],
            ['Layanan Certificate of Origin (COO) Resmi KADIN Batu Kota', 'Audit & Publikasi', 'https://kadinbatukabkota.org/assets/coo.webp', 'kadinbatukabkota.org', 'https://kadinbatukabkota.org/'],
            ['Indonesia International Sustainability Forum — Event Terkini KADIN Batu Kota', 'Kunjungan Pemkot Batu', 'https://kadinbatukabkota.org/assets/seminar.png', 'kadinbatukabkota.org', 'https://kadinbatukabkota.org/acara/'],
            ['RAPIMNAS KADIN 2024 — Dokumentasi Event Resmi KADIN Batu Kota', 'Rapat Anggaran', 'https://kadinbatukabkota.org/assets/yuk.jpg', 'kadinbatukabkota.org', 'https://kadinbatukabkota.org/acara/'],
            ['GEN8 TALK — Forum Diskusi & Pemberdayaan Pelaku Usaha', 'Pemberdayaan UMKM', 'https://kadinbatukabkota.org/assets/dokumen.jpg', 'kadinbatukabkota.org', 'https://kadinbatukabkota.org/acara/'],
        ];

        foreach ($newGalleries as [$title, $category, $url, $sourceName, $sourceUrl]) {
            Gallery::firstOrCreate(
                ['title' => $title],
                [
                    'category' => $category,
                    'description' => 'Foto dokumentasi resmi KADIN Kota Batu dari pemberitaan media / situs resmi kadinbatukabkota.org.',
                    'image_path' => $url,
                    'source_name' => $sourceName,
                    'source_url' => $sourceUrl,
                    'event_date' => now()->toDateString(),
                    'is_published' => true,
                    'uploaded_by' => $fallbackAuthorId,
                ]
            );
        }
    }
}
