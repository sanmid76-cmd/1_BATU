<?php

namespace Database\Seeders;

use App\Models\News;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

/**
 * Tambahkan berita KADIN Kota Batu terbaru dari internet (SurabayaPost.id,
 * MalangVoice, KabarBaik.co) ke database yang sudah ter-seed.
 * Thumbnail = og:image artikel asal (terverifikasi HTTP 200), sumber
 * dicatat di source_name/source_url. Idempoten (updateOrCreate per slug).
 *
 * Pakai pada instalasi yang sudah berisi data:
 *   php artisan db:seed --class=LatestKadinNewsSeeder
 * Instalasi baru otomatis mendapatkannya dari DatabaseSeeder.
 */
class LatestKadinNewsSeeder extends Seeder
{
    public function run(): void
    {
        $authorId = User::query()->value('id');
        if (! $authorId) {
            $this->command?->warn('LatestKadinNewsSeeder: belum ada user, jalankan DatabaseSeeder dulu.');

            return;
        }

        $items = [
            [
                'slug' => 'harapan-ketua-kadin-kota-batu-ke-wali-kota-baru-mbatu-sae',
                'title' => 'Punya Wali Kota dan Wakil Wali Kota Baru, Begini Harapan Ketua KADIN Kota Batu',
                'category' => 'Kegiatan KADIN',
                'excerpt' => 'Ketua KADIN Kota Batu Endro Wahyu Wijoyono berharap Wali Kota dan Wakil Wali Kota Batu terpilih, Nurochman dan Heli Suyanto, meningkatkan efektivitas distribusi produk lokal lewat koperasi produsen di setiap desa/kelurahan, dan menyatakan KADIN siap berkolaborasi mewujudkan visi mBatu SAE.',
                'content' => "Ketua KADIN Kota Batu, Endro Wahyu Wijoyono, berharap Wali Kota dan Wakil Wali Kota Batu terpilih, Nurochman dan Heli Suyanto, segera meningkatkan efektivitas distribusi produk lokal. Menurutnya, KADIN Kota Batu siap berkolaborasi mewujudkan visi misi mBatu SAE.\n\nEndro menekankan pentingnya pemberdayaan UMKM melalui sistem koperasi di setiap desa/kelurahan. Koperasi produsen dinilai dapat menampung dan mengelola kearifan lokal — sayuran, keripik, hasil pertanian, kuliner khas desa, hingga kerajinan — agar lebih mudah tersalurkan ke tempat wisata, restoran, hotel, pusat oleh-oleh, supermarket, dan hypermart.\n\nIa juga berharap Kota Batu bisa menjadi pelopor konsep koperasi produsen yang kuat, dengan peningkatan komunikasi antara pemerintah daerah dan pelaku usaha.",
                'image_path' => 'https://surabayapost.id/wp-content/uploads/2025/02/WhatsApp-Image-2025-02-22-at-17.05.25.jpeg',
                'published_at' => Carbon::parse('2025-02-22 18:37:08'),
                'source_name' => 'SurabayaPost.id',
                'source_url' => 'https://surabayapost.id/punya-walikota-dan-wakil-walikota-baru-begini-harapan-ketua-kadin-kota-batu',
            ],
            [
                'slug' => 'kadin-kota-batu-sumbangkan-gagasan-peta-jalan-pariwisata',
                'title' => 'Mitra Strategis Pemerintah, KADIN Kota Batu Perlu Sumbangkan Gagasan Peta Jalan Pariwisata',
                'category' => 'Kegiatan KADIN',
                'excerpt' => 'Usai dilantik kembali memimpin KADIN Kota Batu periode 2024–2029 oleh Ketua KADIN Jatim Adik Dwi Putranto, Endro Wahyu Wijoyono diajak mempererat sinergi dengan Pemkot Batu dan menyumbangkan gagasan peta jalan pariwisata 10–20 tahun ke depan.',
                'content' => "KADIN Kota Batu kembali diketuai Endro Wahyu Wijoyono. Pelantikannya dipimpin langsung oleh Ketua KADIN Jawa Timur, Adik Dwi Putranto, saat Musyawarah Kota (Muskot) Dewan Pengurus KADIN Kota Batu periode 2024–2029, Senin (29/7/2024).\n\nSebagai mitra strategis pemerintah, pengurus KADIN Kota Batu diminta mempererat sinergi dengan Pemkot Batu, mengingat Kota Batu berkembang sebagai destinasi wisata dengan potensi unggulan pertanian. Adik Dwi Putranto menekankan pentingnya peta jalan 10–20 tahun agar pembangunan pariwisata tidak menggerus budaya lokal dan lingkungan, serta mengajak pengurus KADIN Kota Batu menyumbangkan gagasan kepada Pemkot Batu dalam penyusunannya.",
                'image_path' => 'https://malangvoice.com/wp-content/uploads/2024/07/IMG_20240729_181812.jpg',
                'published_at' => Carbon::parse('2024-07-29 18:48:32'),
                'source_name' => 'MalangVoice',
                'source_url' => 'https://malangvoice.com/mitra-strategis-pemerintah-kadin-kota-batu-perlu-sumbangkan-gagasan-peta-jalan-pariwisata',
            ],
            [
                'slug' => 'endro-wahyu-kembali-terpilih-ketua-kadin-kota-batu-2024-2029-kabarbaik',
                'title' => 'Endro Wahyu Wijoyono Kembali Terpilih Jadi Ketua KADIN Kota Batu Periode 2024–2029',
                'category' => 'Kegiatan KADIN',
                'excerpt' => 'Muskota KADIN Kota Batu menetapkan kembali Endro Wahyu Wijoyono sebagai Ketua KADIN Kota Batu 2024–2029, dengan komitmen memperkuat sinergi pemerintah dan pengusaha serta memperjuangkan nasib UMKM agar terwujud desa berdaya, kota berjaya.',
                'content' => "Endro Wahyu Wijoyono terpilih kembali menjadi Ketua Kamar Dagang dan Industri Indonesia (KADIN) Kota Batu periode 2024–2029 berdasarkan Musyawarah Kota (Muskota) KADIN Kota Batu di sebuah hotel di Kota Batu, Senin (29/7/2024).\n\nEndro menyatakan Muskota KADIN 2024 menjadi momentum untuk semakin bersinergi dengan Pemerintah Kota Batu terkait permasalahan UMKM, pertanian, dan perhotelan. Ia menegaskan nasib UMKM di Kota Batu harus diperjuangkan secara serius agar terwujud desa berdaya dan kota berjaya.",
                'image_path' => 'https://kabarbaik.co/wp-content/uploads/2024/07/WhatsApp-Image-2024-07-29-at-14.17.45.jpeg',
                'published_at' => Carbon::parse('2024-07-29 16:24:04'),
                'source_name' => 'KabarBaik.co',
                'source_url' => 'https://kabarbaik.co/endro-wahyu-wijoyono-kembali-terpilih-jadi-ketua-kadin-kota-batu-periode-2024-2029',
            ],
        ];

        foreach ($items as $item) {
            News::updateOrCreate(
                ['slug' => $item['slug']],
                array_merge($item, [
                    'is_published' => true,
                    'author_id' => $authorId,
                ])
            );
        }
    }
}
