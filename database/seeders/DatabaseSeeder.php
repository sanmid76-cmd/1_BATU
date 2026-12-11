<?php

namespace Database\Seeders;

use App\Models\AuditLog;
use App\Models\Feedback;
use App\Models\FinancialCategory;
use App\Models\FinancialReport;
use App\Models\FinancialTransaction;
use App\Models\Gallery;
use App\Models\News;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // 1. Users (3 Tingkatan Pengelola KADIN Kota Batu)
        $ketua = User::create([
            'name' => 'Endro Wahyu Wijoyono',
            'email' => 'ketua@kadinbatu.or.id',
            'password' => Hash::make('password123'),
            'role' => User::ROLE_SUPER_ADMIN,
            'jabatan' => 'Ketua KADIN Kota Batu',
            'phone' => '0812-3456-7001',
            'is_active' => true,
        ]);

        $adminKeuangan = User::create([
            'name' => 'Dra. Ratna Kusuma Wardani, Ak.',
            'email' => 'keuangan.admin@kadinbatu.or.id',
            'password' => Hash::make('password123'),
            'role' => User::ROLE_ADMIN,
            'jabatan' => 'Kepala Bidang Keuangan & Perbendaharaan',
            'phone' => '0812-3456-7002',
            'is_active' => true,
        ]);

        $anggotaKeuangan = User::create([
            'name' => 'Bagus Prasetyo, S.Ak.',
            'email' => 'staf.keuangan@kadinbatu.or.id',
            'password' => Hash::make('password123'),
            'role' => User::ROLE_MEMBER,
            'jabatan' => 'Anggota Staf Pelaporan Keuangan',
            'phone' => '0812-3456-7003',
            'is_active' => true,
        ]);

        // 2. Financial Categories
        $catIuran = FinancialCategory::create([
            'code' => 'INC-01',
            'name' => 'Iuran & Registrasi Anggota KADIN',
            'type' => 'income',
            'color_hex' => '#047857',
            'description' => 'Iuran wajib tahunan anggota KTA KADIN Kota Batu serta registrasi badan usaha baru.',
        ]);
        $catHibah = FinancialCategory::create([
            'code' => 'INC-02',
            'name' => 'Kemitraan & Sinergi Pemkot Batu',
            'type' => 'income',
            'color_hex' => '#0EA5E9',
            'description' => 'Dukungan program strategis sinergi pembangunan ekonomi bersama Pemerintah Kota Batu.',
        ]);
        $catSponsor = FinancialCategory::create([
            'code' => 'INC-03',
            'name' => 'Sponsorship Expo & Forum Bisnis',
            'type' => 'income',
            'color_hex' => '#F59E0B',
            'description' => 'Kontribusi sponsor perbankan dan BUMN/BUMD dalam agenda promosi dagang Kota Batu.',
        ]);
        $catSertifikasi = FinancialCategory::create([
            'code' => 'INC-04',
            'name' => 'Layanan Administrasi & SBU/KTA',
            'type' => 'income',
            'color_hex' => '#10B981',
            'description' => 'Penerimaan resmi layanan administrasi rekomendasi dan verifikasi dokumen usaha.',
        ]);

        $catUmkm = FinancialCategory::create([
            'code' => 'EXP-01',
            'name' => 'Pemberdayaan UMKM & Ekraf Batu',
            'type' => 'expense',
            'color_hex' => '#D40511',
            'description' => 'Pelatihan ekspor, digitalisasi UMKM wisata, agribisnis apel, dan pameran produk lokal.',
        ]);
        $catOperasional = FinancialCategory::create([
            'code' => 'EXP-02',
            'name' => 'Operasional Sekretariat & Tata Usaha',
            'type' => 'expense',
            'color_hex' => '#EA580C',
            'description' => 'Pemeliharaan Graha KADIN Kota Batu, utilitas, ATK, dan honorarium staf sekretariat.',
        ]);
        $catRapat = FinancialCategory::create([
            'code' => 'EXP-03',
            'name' => 'Rapat Kerja & Forum Investasi',
            'type' => 'expense',
            'color_hex' => '#7C3AED',
            'description' => 'Penyelenggaraan Rakerkab, Musyawarah Kota, dan temu investor pariwisata Kota Batu.',
        ]);
        $catAudit = FinancialCategory::create([
            'code' => 'EXP-04',
            'name' => 'Audit Independen & Publikasi Transparansi',
            'type' => 'expense',
            'color_hex' => '#1D4ED8',
            'description' => 'Biaya pemeriksaan akuntan publik dan sistem informasi pelaporan terbuka.',
        ]);

        // 3. Helper to seed report + transactions
        $reportsData = [
            [
                'report_code' => 'LKP-KB-2025-Q3',
                'title' => 'Laporan Keuangan Triwulan III Tahun 2025 KADIN Kota Batu',
                'period_type' => 'triwulan',
                'fiscal_year' => 2025,
                'period_label' => 'Triwulan III 2025 (Jul - Sep)',
                'start_date' => '2025-07-01',
                'end_date' => '2025-09-30',
                'opening_balance' => 145000000,
                'summary' => 'Realisasi anggaran Triwulan III 2025 difokuskan pada Batu Tourism & Agribusiness Expo serta pendampingan sertifikasi halal bagi 85 pelaku UMKM Kota Batu.',
                'status' => FinancialReport::STATUS_PUBLISHED,
                'created_by' => $anggotaKeuangan->id,
                'verified_by' => $adminKeuangan->id,
                'verified_at' => Carbon::parse('2025-10-08 10:15:00'),
                'approved_by' => $ketua->id,
                'approved_at' => Carbon::parse('2025-10-10 14:30:00'),
                'published_at' => Carbon::parse('2025-10-10 15:00:00'),
                'transactions' => [
                    [$catIuran, 'TRX-25Q3-01', '2025-07-12', 'income', 'Iuran KTA Anggota Periode Juli 2025 (42 Perusahaan)', 63000000, 'Anggota KADIN Kota Batu', 'KWT-2025-0701'],
                    [$catSponsor, 'TRX-25Q3-02', '2025-08-05', 'income', 'Sponsorship Bank Jatim & BPR Batu untuk Expo UMKM', 95000000, 'PT Bank Pembangunan Daerah Jatim', 'SPK-2025-0802'],
                    [$catSertifikasi, 'TRX-25Q3-03', '2025-09-14', 'income', 'Layanan Verifikasi & Rekomendasi Dokumen Usaha Q3', 28500000, 'Layanan Sekretariat KADIN', 'INV-2025-0911'],
                    [$catUmkm, 'TRX-25Q3-04', '2025-08-19', 'expense', 'Penyelenggaraan Batu Agribusiness & UMKM Expo 2025', 74500000, 'EO Shining Batu Kreasi', 'BKK-2025-0819'],
                    [$catOperasional, 'TRX-25Q3-05', '2025-09-02', 'expense', 'Operasional Sekretariat & Utilitas Graha KADIN Q3', 31200000, 'Sekretariat KADIN Kota Batu', 'BKK-2025-0902'],
                    [$catRapat, 'TRX-25Q3-06', '2025-09-22', 'expense', 'Forum Kemitraan Investasi Pariwisata Berkelanjutan', 24800000, 'Hotel Purnama Batu', 'BKK-2025-0922'],
                ],
            ],
            [
                'report_code' => 'LKP-KB-2025-Q4',
                'title' => 'Laporan Keuangan Triwulan IV & Tutup Buku 2025 KADIN Kota Batu',
                'period_type' => 'triwulan',
                'fiscal_year' => 2025,
                'period_label' => 'Triwulan IV 2025 (Okt - Des)',
                'start_date' => '2025-10-01',
                'end_date' => '2025-12-31',
                'opening_balance' => 201000000,
                'summary' => 'Laporan penutup tahun anggaran 2025 mencakup audit eksternal independen dengan opini Wajar Tanpa Pengecualian serta penyaluran dana pendampingan ekspor hortikultura.',
                'status' => FinancialReport::STATUS_PUBLISHED,
                'created_by' => $anggotaKeuangan->id,
                'verified_by' => $adminKeuangan->id,
                'verified_at' => Carbon::parse('2026-01-09 09:20:00'),
                'approved_by' => $ketua->id,
                'approved_at' => Carbon::parse('2026-01-12 11:00:00'),
                'published_at' => Carbon::parse('2026-01-12 13:00:00'),
                'transactions' => [
                    [$catIuran, 'TRX-25Q4-01', '2025-10-18', 'income', 'Perpanjangan KTA & Anggota Baru Kuartal IV', 54000000, 'Anggota KADIN Kota Batu', 'KWT-2025-1018'],
                    [$catHibah, 'TRX-25Q4-02', '2025-11-06', 'income', 'Dana Sinergi Program Penguatan Ekonomi Daerah Pemkot Batu', 120000000, 'Pemerintah Kota Batu (Diskoperindag)', 'SP2D-2025-441'],
                    [$catSertifikasi, 'TRX-25Q4-03', '2025-12-10', 'income', 'Penerimaan Layanan Administrasi SBU Konstruksi', 34500000, 'Asosiasi Kontraktor Batu', 'INV-2025-1210'],
                    [$catUmkm, 'TRX-25Q4-04', '2025-11-18', 'expense', 'Workshop Ekspor Produk Olahan Apel & Kripik Buah Batu', 68000000, 'Balai Pelatihan Ekspor Jatim', 'BKK-2025-1118'],
                    [$catOperasional, 'TRX-25Q4-05', '2025-12-05', 'expense', 'Operasional & Pemeliharaan Sistem Informasi Q4', 36500000, 'Sekretariat KADIN Kota Batu', 'BKK-2025-1205'],
                    [$catAudit, 'TRX-25Q4-06', '2025-12-23', 'expense', 'Jasa Audit Keuangan Tahunan oleh KAP Independen', 32000000, 'KAP Hendrawan & Rekan', 'BKK-2025-1223'],
                ],
            ],
            [
                'report_code' => 'LKP-KB-2026-Q1',
                'title' => 'Laporan Keuangan Triwulan I Tahun 2026 KADIN Kota Batu',
                'period_type' => 'triwulan',
                'fiscal_year' => 2026,
                'period_label' => 'Triwulan I 2026 (Jan - Mar)',
                'start_date' => '2026-01-01',
                'end_date' => '2026-03-31',
                'opening_balance' => 273000000,
                'summary' => 'Realisasi awal tahun 2026 berjalan efisien dengan serapan 89% untuk program digitalisasi kasir UMKM dan Rakerkab KADIN Kota Batu bersama Pemkot Batu.',
                'status' => FinancialReport::STATUS_PUBLISHED,
                'created_by' => $anggotaKeuangan->id,
                'verified_by' => $adminKeuangan->id,
                'verified_at' => Carbon::parse('2026-04-06 10:00:00'),
                'approved_by' => $ketua->id,
                'approved_at' => Carbon::parse('2026-04-08 16:15:00'),
                'published_at' => Carbon::parse('2026-04-08 16:30:00'),
                'transactions' => [
                    [$catIuran, 'TRX-26Q1-01', '2026-01-21', 'income', 'Iuran Tahunan Anggota KADIN Gelombang I 2026', 88500000, '76 Badan Usaha Anggota', 'KWT-2026-0121'],
                    [$catHibah, 'TRX-26Q1-02', '2026-02-14', 'income', 'Dukungan Kemitraan Inkubasi Startup Wisata Kota Batu', 110000000, 'Pemerintah Kota Batu', 'SP2D-2026-098'],
                    [$catSponsor, 'TRX-26Q1-03', '2026-03-04', 'income', 'Sponsor Utama Rapat Kerja Kabupaten/Kota (Rakerkab) 2026', 65000000, 'Konsorsium Perhotelan & Perbankan Batu', 'SPK-2026-0304'],
                    [$catUmkm, 'TRX-26Q1-04', '2026-02-25', 'expense', 'Program Go-Digital & QRIS untuk 150 Pelaku UMKM Batu', 79000000, 'Tim Akselerasi Digital KADIN', 'BKK-2026-0225'],
                    [$catRapat, 'TRX-26Q1-05', '2026-03-11', 'expense', 'Penyelenggaraan Rakerkab KADIN Kota Batu 2026', 48500000, 'Singhasari Resort Batu', 'BKK-2026-0311'],
                    [$catOperasional, 'TRX-26Q1-06', '2026-03-28', 'expense', 'Gaji Staf Sekretariat, Listrik, & Pemeliharaan Gedung Q1', 38200000, 'Sekretariat KADIN Kota Batu', 'BKK-2026-0328'],
                ],
            ],
            [
                'report_code' => 'LKP-KB-2026-Q2',
                'title' => 'Laporan Keuangan Triwulan II Tahun 2026 KADIN Kota Batu',
                'period_type' => 'triwulan',
                'fiscal_year' => 2026,
                'period_label' => 'Triwulan II 2026 (Apr - Jun)',
                'start_date' => '2026-04-01',
                'end_date' => '2026-06-30',
                'opening_balance' => 370800000,
                'summary' => 'Triwulan II mencatat peningkatan pendapatan dari layanan sertifikasi dan kontribusi forum bisnis agro-wisata, dengan alokasi terbesar pada pemberdayaan UMKM dan transparansi publik.',
                'status' => FinancialReport::STATUS_PUBLISHED,
                'created_by' => $anggotaKeuangan->id,
                'verified_by' => $adminKeuangan->id,
                'verified_at' => Carbon::parse('2026-07-05 11:10:00'),
                'approved_by' => $ketua->id,
                'approved_at' => Carbon::parse('2026-07-07 09:45:00'),
                'published_at' => Carbon::parse('2026-07-07 10:00:00'),
                'transactions' => [
                    [$catIuran, 'TRX-26Q2-01', '2026-04-16', 'income', 'Iuran Tahunan Anggota KADIN Gelombang II 2026', 74000000, '62 Badan Usaha Anggota', 'KWT-2026-0416'],
                    [$catSertifikasi, 'TRX-26Q2-02', '2026-05-12', 'income', 'Penerimaan Layanan SBU, KTA, dan Rekomendasi Dagang', 46500000, 'Pelaku Usaha Jasa Konstruksi & Niaga', 'INV-2026-0512'],
                    [$catSponsor, 'TRX-26Q2-03', '2026-06-08', 'income', 'Sponsorship Shining Batu Investment Summit 2026', 105000000, 'Mitra BUMN & Swasta Nasional', 'SPK-2026-0608'],
                    [$catUmkm, 'TRX-26Q2-04', '2026-05-20', 'expense', 'Bantuan Kemasan & Branding Produk Sentra Oleh-Oleh Batu', 82000000, 'Koperasi Ekraf Kota Batu', 'BKK-2026-0520'],
                    [$catRapat, 'TRX-26Q2-05', '2026-06-14', 'expense', 'Shining Batu Investment Summit & Business Matching 2026', 59000000, 'Golden Tulip Holland Resort Batu', 'BKK-2026-0614'],
                    [$catOperasional, 'TRX-26Q2-06', '2026-06-27', 'expense', 'Operasional Sekretariat & Pembaruan Portal Transparansi', 34500000, 'Sekretariat KADIN Kota Batu', 'BKK-2026-0627'],
                    [$catAudit, 'TRX-26Q2-07', '2026-06-29', 'expense', 'Review Kepatuhan Akuntansi Tengah Tahun 2026', 18000000, 'KAP Hendrawan & Rekan', 'BKK-2026-0629'],
                ],
            ],
            [
                'report_code' => 'LKP-KB-2026-Q3',
                'title' => 'Laporan Keuangan Triwulan III Tahun 2026 KADIN Kota Batu',
                'period_type' => 'triwulan',
                'fiscal_year' => 2026,
                'period_label' => 'Triwulan III 2026 (Jul - Sep)',
                'start_date' => '2026-07-01',
                'end_date' => '2026-09-30',
                'opening_balance' => 402800000,
                'summary' => 'Laporan Triwulan III 2026 telah diverifikasi Kepala Bidang Keuangan dan siap mendapatkan persetujuan final Ketua KADIN Kota Batu untuk dipublikasikan.',
                'status' => FinancialReport::STATUS_VERIFIED_ADMIN,
                'created_by' => $anggotaKeuangan->id,
                'verified_by' => $adminKeuangan->id,
                'verified_at' => Carbon::parse('2026-10-06 14:20:00'),
                'approved_by' => null,
                'approved_at' => null,
                'published_at' => null,
                'transactions' => [
                    [$catIuran, 'TRX-26Q3-01', '2026-07-18', 'income', 'Iuran Anggota & Registrasi Baru Triwulan III', 69000000, '58 Perusahaan Anggota', 'KWT-2026-0718'],
                    [$catHibah, 'TRX-26Q3-02', '2026-08-11', 'income', 'Sinergi Program Revitalisasi Pasar Wisata & Agro Batu', 95000000, 'Pemerintah Kota Batu', 'SP2D-2026-312'],
                    [$catUmkm, 'TRX-26Q3-03', '2026-08-27', 'expense', 'Festival Kopi & Hortikultura UMKM Kota Batu 2026', 64000000, 'Paguyuban Petani & UMKM Batu', 'BKK-2026-0827'],
                    [$catOperasional, 'TRX-26Q3-04', '2026-09-25', 'expense', 'Biaya Operasional Sekretariat Triwulan III 2026', 33000000, 'Sekretariat KADIN Kota Batu', 'BKK-2026-0925'],
                ],
            ],
            [
                'report_code' => 'LKP-KB-2026-10',
                'title' => 'Laporan Keuangan Bulanan Oktober 2026 KADIN Kota Batu',
                'period_type' => 'bulanan',
                'fiscal_year' => 2026,
                'period_label' => 'Oktober 2026',
                'start_date' => '2026-10-01',
                'end_date' => '2026-10-31',
                'opening_balance' => 469800000,
                'summary' => 'Rekapitulasi transaksi bulan Oktober 2026 yang diajukan oleh Anggota Keuangan untuk proses verifikasi Kepala Keuangan.',
                'status' => FinancialReport::STATUS_PENDING_ADMIN,
                'created_by' => $anggotaKeuangan->id,
                'verified_by' => null,
                'verified_at' => null,
                'approved_by' => null,
                'approved_at' => null,
                'published_at' => null,
                'transactions' => [
                    [$catSertifikasi, 'TRX-2610-01', '2026-10-14', 'income', 'Penerimaan Administrasi Rekomendasi Usaha Oktober', 24500000, 'Anggota KADIN Batu', 'INV-2026-1014'],
                    [$catOperasional, 'TRX-2610-02', '2026-10-28', 'expense', 'Operasional Sekretariat Bulan Oktober 2026', 12800000, 'Sekretariat KADIN Kota Batu', 'BKK-2026-1028'],
                ],
            ],
            [
                'report_code' => 'LKP-KB-2026-11',
                'title' => 'Draft Laporan Keuangan November 2026 KADIN Kota Batu',
                'period_type' => 'bulanan',
                'fiscal_year' => 2026,
                'period_label' => 'November 2026',
                'start_date' => '2026-11-01',
                'end_date' => '2026-11-30',
                'opening_balance' => 481500000,
                'summary' => 'Penyusunan awal pencatatan keuangan bulan November 2026 oleh staf keuangan (status draft).',
                'status' => FinancialReport::STATUS_DRAFT,
                'created_by' => $anggotaKeuangan->id,
                'verified_by' => null,
                'verified_at' => null,
                'approved_by' => null,
                'approved_at' => null,
                'published_at' => null,
                'transactions' => [
                    [$catIuran, 'TRX-2611-01', '2026-11-09', 'income', 'Iuran Anggota Susulan November 2026', 18000000, '14 Badan Usaha Baru', 'KWT-2026-1109'],
                    [$catUmkm, 'TRX-2611-02', '2026-11-18', 'expense', 'Uang Muka Pelatihan Pengemasan Ekspor UMKM', 11500000, 'Lembaga Pelatihan Ekraf', 'BKK-2026-1118'],
                ],
            ],
        ];

        $createdReports = [];
        foreach ($reportsData as $item) {
            $transactions = $item['transactions'];
            unset($item['transactions']);

            $report = FinancialReport::create($item);

            foreach ($transactions as $tx) {
                FinancialTransaction::create([
                    'financial_report_id' => $report->id,
                    'category_id' => $tx[0]->id,
                    'transaction_code' => $tx[1],
                    'transaction_date' => $tx[2],
                    'type' => $tx[3],
                    'description' => $tx[4],
                    'amount' => $tx[5],
                    'source_or_recipient' => $tx[6],
                    'evidence_number' => $tx[7],
                    'created_by' => $anggotaKeuangan->id,
                ]);
            }

            $report->recalculateTotals();
            $createdReports[$report->report_code] = $report;
        }

        // 4. News (Liputan Media Positif KADIN Kota Batu & Kabar Transparansi Keuangan)
        $newsList = [
            [
                'title' => 'Sinergi KADIN Malang Raya & Kota Batu Bersama Bank Indonesia di SEKARTAJI 2026 Dorong UMKM Naik Kelas',
                'slug' => 'sinergi-kadin-kota-batu-bank-indonesia-sekartaji-2026',
                'category' => 'UMKM & Investasi',
                'excerpt' => 'KADIN se-Malang Raya termasuk KADIN Kota Batu menandatangani Perjanjian Kerja Sama (MoU) dengan KPwBI Malang pada forum SEKARTAJI 2026 untuk pelatihan, sertifikasi SDM, dan perluasan pasar ekspor UMKM.',
                'content' => "Dalam rangkaian forum strategis tahunan SEKARTAJI 2026 (Sinergi Menuju Ekonomi yang Kreatif, Tangguh, Teruji dan Terdigitalisasi) yang digelar Kantor Perwakilan Bank Indonesia (KPwBI) Malang pada 1 Desember 2026, KADIN se-Malang Raya—termasuk KADIN Kota Batu—resmi menandatangani Perjanjian Kerja Sama (PKS) bersama KPwBI Malang.\n\nKolaborasi strategis ini berfokus pada peningkatan kapasitas dan sertifikasi sumber daya manusia (SDM) pelaku UMKM, penciptaan wirausaha baru, serta penguatan kemitraan dunia usaha agar produk unggulan Kota Batu dan Malang Raya mampu menembus rantai pasok nasional hingga pasar global.\n\nProgram ini sejalan dengan komitmen transparansi dan akuntabilitas anggaran KADIN Kota Batu dalam menyalurkan dukungan pembinaan sektor riil.",
                'image_path' => 'https://img.antaranews.com/cache/800x533/2026/12/02/sekartaji.jpg',
                'is_published' => true,
                'published_at' => Carbon::parse('2026-12-01 15:00:00'),
                'author_id' => $ketua->id,
                'source_name' => 'ANTARA News Jawa Timur',
                'source_url' => 'https://jatim.antaranews.com/berita/1126275/bi-malang-pemda-bangun-mesin-pertumbuhan-ekonomi-lewat-sekartaji',
            ],
            [
                'title' => 'KADIN Kota Batu Siapkan Rumah Kurasi UMKM dan Rumah Vokasi Sektor Pariwisata & Perhotelan',
                'slug' => 'kadin-kota-batu-siapkan-rumah-kurasi-dan-rumah-vokasi',
                'category' => 'Kegiatan KADIN',
                'excerpt' => 'Di bawah kepemimpinan Ketua Endro Wahyu Wijoyono periode 2024–2029, KADIN Kota Batu menyiapkan Rumah Kurasi untuk standarisasi mutu UMKM dan Rumah Vokasi bagi SDM pariwisata.',
                'content' => "Kamar Dagang dan Industri (KADIN) Kota Batu menindaklanjuti program strategis KADIN Jawa Timur dengan menyiapkan Rumah Kurasi UMKM serta Rumah Vokasi di Kota Batu.\n\nRumah Kurasi hadir sebagai pusat pembinaan dan standarisasi mutu produk lokal—mulai dari aspek branding, kemasan (packaging), legalitas usaha, hingga kelayakan ekspor. Sementara itu, Rumah Vokasi difokuskan melatih keterampilan teknis dan soft skills tenaga kerja lokal untuk mendukung industri pariwisata dan perhotelan Kota Batu.\n\nInformasi keanggotaan dan kegiatan program KADIN Kota Batu juga terhubung langsung melalui situs resmi kadinbatukabkota.org dan Instagram @kadinbatu.",
                'image_path' => 'https://tugumalang.id/wp-content/uploads/2024/07/WhatsApp-Image-2024-07-29-at-17.00.27.webp',
                'is_published' => true,
                'published_at' => Carbon::parse('2026-10-18 10:00:00'),
                'author_id' => $adminKeuangan->id,
                'source_name' => 'Tugumalang.id',
                'source_url' => 'https://tugumalang.id/maksimalkan-produk-umkm-kota-batu-kadin-akan-bangun-rumah-kurasi-dan-vokasi/',
            ],
            [
                'title' => 'KADIN Dorong Kolaborasi Strategis Pemkot Batu & Pengusaha Lokal Perkuat Ekosistem UMKM Wisata',
                'slug' => 'integrasi-pertanian-dan-umkm-kota-batu-ke-perhotelan',
                'category' => 'UMKM & Investasi',
                'excerpt' => 'KADIN Kota Batu konsisten mendorong sinergi pemerintah daerah dan pelaku usaha untuk memperluas serapan produk olahan UMKM, desa wisata, serta investasi daerah.',
                'content' => "KADIN Kota Batu aktif memperkuat rantai pasok ekonomi daerah dengan menghubungkan petani hortikultura dan pelaku UMKM olahan pangan dengan sektor perhotelan, restoran, dan destinasi wisata di Kota Batu.\n\nSelain mendorong pengembangan produk turunan apel dan olahan agro lokal, KADIN Kota Batu juga konsisten menyuarakan kolaborasi erat antara pemerintah daerah dan pelaku usaha dalam memacu desa wisata, digitalisasi UMKM, serta investasi ramah lingkungan.\n\nDukungan pendanaan program pemberdayaan UMKM dapat dipantau secara transparan pada Dashboard Keuangan Publik.",
                'image_path' => 'https://cdn2.timesmedia.co.id/cdn-times/uploads/news-thumbnail/2026/03/13/qdXD3Kt7SyVJDQTGdyvgFNGFzIVdNY8Wg5Chh0JP.webp',
                'is_published' => true,
                'published_at' => Carbon::parse('2026-09-20 11:30:00'),
                'author_id' => $adminKeuangan->id,
                'source_name' => 'TIMES Indonesia',
                'source_url' => 'https://timesindonesia.co.id/ekonomi/581970/kadin-pemkot-batu-tak-perlu-gengsi-gandeng-pengusaha',
            ],
            [
                'title' => 'KADIN dan Bank Indonesia Malang Siapkan UMKM Tembus Pasar Global & Rantai Pasok Ekspor',
                'slug' => 'kadin-dan-bi-siapkan-umkm-malang-tembus-pasar-global',
                'category' => 'UMKM & Investasi',
                'excerpt' => 'Sinergi KADIN se-Malang Raya termasuk Kota Batu bersama Bank Indonesia membuka jalan bagi pelaku UMKM lokal meningkatkan kualitas ekspor dan sertifikasi.',
                'content' => "Melalui kerja sama resmi antara KADIN se-Malang Raya dan Kantor Perwakilan Bank Indonesia Malang, para pelaku UMKM Kota Batu mendapat pendampingan terstruktur mulai dari kurasi produk, pelatihan ekspor, hingga akses pembiayaan.\n\nProgram ini melengkapi fasilitas ekspor dan sertifikasi keanggotaan yang juga dipublikasikan melalui website resmi KADIN Batu Kota (kadinbatukabkota.org).",
                'image_path' => 'https://malang.disway.id/upload/90d241bc5cb9f7cc2098ea2cc5ba1c1a.png',
                'is_published' => true,
                'published_at' => Carbon::parse('2026-12-02 10:15:00'),
                'author_id' => $adminKeuangan->id,
                'source_name' => 'Malang Disway',
                'source_url' => 'https://malang.disway.id/bisnis-keuangan/read/27611/kadin-dan-bi-siapkan-umkm-malang-tembus-pasar-global',
            ],
            [
                'title' => 'Kembali Terpilih Ketua KADIN Kota Batu 2024–2029, Endro Wahyu Perkuat Sinergi Pembangunan Ekonomi',
                'slug' => 'ketua-kadin-kota-batu-2024-2029-bangun-sinergi-pemerintahan',
                'category' => 'Transparansi Anggaran',
                'excerpt' => 'Musyawarah Kota (Muskot) menetapkan kembali Endro Wahyu Wijoyono memimpin KADIN Kota Batu periode 2024–2029 dengan komitmen sinergi bersama Pemkot Batu dan tata kelola akuntabel.',
                'content' => "Musyawarah Kota (Muskot) KADIN Kota Batu menetapkan kembali Endro Wahyu Wijoyono secara aklamasi sebagai Ketua KADIN Kota Batu masa bakti 2024–2029.\n\nKepengurusan periode ini menegaskan komitmen membangun kemitraan konstruktif dengan Pemerintah Kota Batu sekaligus menghadirkan transparansi pelaporan keuangan organisasi melalui portal digital yang terhubung dengan kadinbatukabkota.org.",
                'image_path' => 'https://bidik.news/wp-content/uploads/2024/07/IMG-20240729-WA01461.jpg',
                'is_published' => true,
                'published_at' => Carbon::parse('2026-07-10 09:00:00'),
                'author_id' => $ketua->id,
                'source_name' => 'Bidik.news',
                'source_url' => 'https://bidik.news/kembali-terpilih-ketua-kadin-batu-periode-2024-2029-endro-janji-bangun-sinergi-dengan-pemerintahan/',
            ],
            [
                'title' => 'Portal Layanan Keanggotaan, Sertifikasi & Transparansi Keuangan KADIN Batu Kota',
                'slug' => 'portal-layanan-keanggotaan-dan-transparansi-keuangan-kadin-batu',
                'category' => 'Pengumuman',
                'excerpt' => 'Akses informasi keanggotaan KTA, layanan sertifikat usaha, agenda acara resmi, dan laporan keuangan teraudit KADIN Kota Batu kini terintegrasi.',
                'content' => "KADIN Kota Batu menghadirkan integrasi antara portal informasi keanggotaan resmi di kadinbatukabkota.org dengan Portal Transparansi Laporan Keuangan.\n\nSeluruh laporan keuangan periode triwulanan telah melalui pemeriksaan Anggota Keuangan, verifikasi Kepala Bidang Keuangan, dan persetujuan Ketua KADIN Kota Batu sebelum dibuka untuk publik.",
                'image_path' => 'https://kadinbatukabkota.org/assets/img1.jpg',
                'is_published' => true,
                'published_at' => Carbon::parse('2026-11-02 08:30:00'),
                'author_id' => $adminKeuangan->id,
                'source_name' => 'Website Resmi kadinbatukabkota.org',
                'source_url' => 'https://kadinbatukabkota.org/',
            ],
            [
                'title' => 'KADIN Kota Batu Berharap Pemkot Beri Izin UMKM Produksi Wine Apel',
                'slug' => 'kadin-kota-batu-berharap-pemkot-beri-izin-umkm-produksi-wine-apel',
                'category' => 'UMKM & Investasi',
                'excerpt' => 'Ketua KADIN Kota Batu Endro Wahyu Wijoyono berharap Pemkot Batu memberi izin khusus produksi wine buah apel, sekaligus memperkuat kerja sama BUMDes dan pelatihan UMKM dari Jerman untuk memperluas pasar produk lokal.',
                'content' => "Ketua KADIN Kota Batu, Endro Wahyu Wijoyono, berharap Pemerintah Kota Batu memberikan izin khusus untuk produksi minuman fermentasi (wine) dari buah apel. Ia menilai produk turunan apel adalah peluang besar bagi UMKM Kota Batu, asalkan diatur dan dibina dengan baik.\n\nKADIN Kota Batu juga tengah membangun kerja sama dengan berbagai pihak, termasuk BUMDes, untuk mengangkat potensi produk UMKM dari desa-desa. Produk-produk UMKM tersebut diharapkan dapat masuk ke restoran dan hotel-hotel di Kota Batu, sehingga petani apel dan pelaku usaha olahan lokal mendapat pasar yang lebih luas.\n\nUpaya ini sejalan dengan program Rumah Kurasi UMKM dan Rumah Vokasi yang disiapkan KADIN Kota Batu untuk standarisasi mutu produk dan peningkatan keterampilan tenaga kerja pariwisata.",
                // Foto: og:image artikel Kompas.com (Ketua KADIN Kota Batu Endro Wahyu Wijoyono) — terverifikasi HTTP 200.
                'image_path' => 'https://asset.kompas.com/crops/NiQuQFF66qX2fD3yFYOCSuWbQNo=/0x0:0x0/1200x675/data/photo/2024/07/29/66a72eb390fe5.jpg',
                'is_published' => true,
                'published_at' => Carbon::parse('2024-07-30 17:52:00'),
                'author_id' => $ketua->id,
                'source_name' => 'Kompas.com',
                'source_url' => 'https://umkm.kompas.com/read/2024/07/30/175234383/kadin-kota-batu-berharap-pemkot-beri-izin-umkm-produksi-wine-apel',
            ],
            [
                'title' => 'Kota Batu Didorong Punya Rumah Kurasi dan Rumah Vokasi, KADIN Siapkan Program UMKM',
                'slug' => 'kota-batu-didorong-punya-rumah-kurasi-dan-rumah-vokasi',
                'category' => 'Kegiatan KADIN',
                'excerpt' => 'Muskot KADIN Kota Batu menyoroti penyiapan Rumah Kurasi untuk daya saing produk UMKM dan Rumah Vokasi pariwisata, dengan dukungan kolaborasi pemerintah daerah dan dunia usaha.',
                'content' => "Musyawarah Kota (Muskot) KADIN Kota Batu membahas penyiapan Rumah Kurasi dan Rumah Vokasi sebagai langkah konkret meningkatkan serapan dan daya saing produk UMKM Kota Batu.\n\nRumah Kurasi difokuskan pada standarisasi mutu, branding, dan kemasan produk lokal, sedangkan Rumah Vokasi menyiapkan SDM pariwisata dan perhotelan. Keduanya menjadi bagian dari komitmen KADIN Kota Batu memperkuat ekosistem UMKM wisata bersama Pemkot Batu.",
                // Foto: CDN JatimTIMES dari artikel Muskot KADIN Kota Batu — terverifikasi HTTP 200.
                'image_path' => 'https://i0.wp.com/risetcdn.jatimtimes.com/images/2024/07/29/Muskota-Kadin-Kota-Batu-di-Senyum-Hotel-Jatim-Park-3-menyoroti-pada-pekerjajatimtimes-Pf8f0a1717eeb59e6.jpg?quality=85&strip=all&resize=1200,675',
                'is_published' => true,
                'published_at' => Carbon::parse('2024-07-29 23:11:00'),
                'author_id' => $adminKeuangan->id,
                'source_name' => 'JatimTIMES',
                'source_url' => 'https://jatimtimes.com/baca/317365/20240729/231100/siapkan-rumah-kurasi-serapan-dan-daya-saing-produk-umkm-jadi-pr-kadin-kota-batu',
            ],
            [
                'title' => 'Punya Wali Kota dan Wakil Wali Kota Baru, Begini Harapan Ketua KADIN Kota Batu',
                'slug' => 'harapan-ketua-kadin-kota-batu-ke-wali-kota-baru-mbatu-sae',
                'category' => 'Kegiatan KADIN',
                'excerpt' => 'Ketua KADIN Kota Batu Endro Wahyu Wijoyono berharap Wali Kota dan Wakil Wali Kota Batu terpilih, Nurochman dan Heli Suyanto, meningkatkan efektivitas distribusi produk lokal lewat koperasi produsen di setiap desa/kelurahan, dan menyatakan KADIN siap berkolaborasi mewujudkan visi mBatu SAE.',
                'content' => "Ketua KADIN Kota Batu, Endro Wahyu Wijoyono, berharap Wali Kota dan Wakil Wali Kota Batu terpilih, Nurochman dan Heli Suyanto, segera meningkatkan efektivitas distribusi produk lokal. Menurutnya, KADIN Kota Batu siap berkolaborasi mewujudkan visi misi mBatu SAE.\n\nEndro menekankan pentingnya pemberdayaan UMKM melalui sistem koperasi di setiap desa/kelurahan. Koperasi produsen dinilai dapat menampung dan mengelola kearifan lokal — sayuran, keripik, hasil pertanian, kuliner khas desa, hingga kerajinan — agar lebih mudah tersalurkan ke tempat wisata, restoran, hotel, pusat oleh-oleh, supermarket, dan hypermart.\n\nIa juga berharap Kota Batu bisa menjadi pelopor konsep koperasi produsen yang kuat, dengan peningkatan komunikasi antara pemerintah daerah dan pelaku usaha.",
                // Foto: og:image artikel SurabayaPost.id (Ketua KADIN Kota Batu Endro Wahyu Wijoyono) — terverifikasi HTTP 200.
                'image_path' => 'https://surabayapost.id/wp-content/uploads/2025/02/WhatsApp-Image-2025-02-22-at-17.05.25.jpeg',
                'is_published' => true,
                'published_at' => Carbon::parse('2025-02-22 18:37:08'),
                'author_id' => $ketua->id,
                'source_name' => 'SurabayaPost.id',
                'source_url' => 'https://surabayapost.id/punya-walikota-dan-wakil-walikota-baru-begini-harapan-ketua-kadin-kota-batu',
            ],
            [
                'title' => 'Mitra Strategis Pemerintah, KADIN Kota Batu Perlu Sumbangkan Gagasan Peta Jalan Pariwisata',
                'slug' => 'kadin-kota-batu-sumbangkan-gagasan-peta-jalan-pariwisata',
                'category' => 'Kegiatan KADIN',
                'excerpt' => 'Usai dilantik kembali memimpin KADIN Kota Batu periode 2024–2029 oleh Ketua KADIN Jatim Adik Dwi Putranto, Endro Wahyu Wijoyono diajak mempererat sinergi dengan Pemkot Batu dan menyumbangkan gagasan peta jalan pariwisata 10–20 tahun ke depan.',
                'content' => "KADIN Kota Batu kembali diketuai Endro Wahyu Wijoyono. Pelantikannya dipimpin langsung oleh Ketua KADIN Jawa Timur, Adik Dwi Putranto, saat Musyawarah Kota (Muskot) Dewan Pengurus KADIN Kota Batu periode 2024–2029, Senin (29/7/2024).\n\nSebagai mitra strategis pemerintah, pengurus KADIN Kota Batu diminta mempererat sinergi dengan Pemkot Batu, mengingat Kota Batu berkembang sebagai destinasi wisata dengan potensi unggulan pertanian. Adik Dwi Putranto menekankan pentingnya peta jalan 10–20 tahun agar pembangunan pariwisata tidak menggerus budaya lokal dan lingkungan, serta mengajak pengurus KADIN Kota Batu menyumbangkan gagasan kepada Pemkot Batu dalam penyusunannya.",
                // Foto: og:image MalangVoice (penyerahan pataka oleh Ketua KADIN Jatim Adik Dwi Putranto) — terverifikasi HTTP 200.
                'image_path' => 'https://malangvoice.com/wp-content/uploads/2024/07/IMG_20240729_181812.jpg',
                'is_published' => true,
                'published_at' => Carbon::parse('2024-07-29 18:48:32'),
                'author_id' => $ketua->id,
                'source_name' => 'MalangVoice',
                'source_url' => 'https://malangvoice.com/mitra-strategis-pemerintah-kadin-kota-batu-perlu-sumbangkan-gagasan-peta-jalan-pariwisata',
            ],
            [
                'title' => 'Endro Wahyu Wijoyono Kembali Terpilih Jadi Ketua KADIN Kota Batu Periode 2024–2029',
                'slug' => 'endro-wahyu-kembali-terpilih-ketua-kadin-kota-batu-2024-2029-kabarbaik',
                'category' => 'Kegiatan KADIN',
                'excerpt' => 'Muskota KADIN Kota Batu menetapkan kembali Endro Wahyu Wijoyono sebagai Ketua KADIN Kota Batu 2024–2029, dengan komitmen memperkuat sinergi pemerintah dan pengusaha serta memperjuangkan nasib UMKM agar terwujud desa berdaya, kota berjaya.',
                'content' => "Endro Wahyu Wijoyono terpilih kembali menjadi Ketua Kamar Dagang dan Industri Indonesia (KADIN) Kota Batu periode 2024–2029 berdasarkan Musyawarah Kota (Muskota) KADIN Kota Batu di sebuah hotel di Kota Batu, Senin (29/7/2024).\n\nEndro menyatakan Muskota KADIN 2024 menjadi momentum untuk semakin bersinergi dengan Pemerintah Kota Batu terkait permasalahan UMKM, pertanian, dan perhotelan. Ia menegaskan nasib UMKM di Kota Batu harus diperjuangkan secara serius agar terwujud desa berdaya dan kota berjaya.",
                // Foto: og:image KabarBaik.co (Muskota KADIN Kota Batu) — terverifikasi HTTP 200.
                'image_path' => 'https://kabarbaik.co/wp-content/uploads/2024/07/WhatsApp-Image-2024-07-29-at-14.17.45.jpeg',
                'is_published' => true,
                'published_at' => Carbon::parse('2024-07-29 16:24:04'),
                'author_id' => $adminKeuangan->id,
                'source_name' => 'KabarBaik.co',
                'source_url' => 'https://kabarbaik.co/endro-wahyu-wijoyono-kembali-terpilih-jadi-ketua-kadin-kota-batu-periode-2024-2029',
            ],
        ];

        foreach ($newsList as $news) {
            News::create($news);
        }

        // 5. Gallery (Foto Asli dari Pemberitaan Media & Website Resmi KADIN Kota Batu)
        $galleries = [
            [
                'title' => 'Muskota & Penyiapan Rumah Kurasi UMKM KADIN Kota Batu',
                'category' => 'Rapat Anggaran',
                'description' => 'Dokumentasi Musyawarah Kota (Muskot) KADIN Kota Batu dalam merumuskan program Rumah Kurasi serta penguatan daya saing UMKM lokal.',
                'image_path' => 'https://i0.wp.com/risetcdn.jatimtimes.com/images/2024/07/29/Muskota-Kadin-Kota-Batu-di-Senyum-Hotel-Jatim-Park-3-menyoroti-pada-pekerjajatimtimes-Pf8f0a1717eeb59e6.jpg?quality=85&strip=all&resize=1200,675',
                'source_name' => 'JatimTIMES',
                'source_url' => 'https://jatimtimes.com/baca/317365/20240729/231100/siapkan-rumah-kurasi-serapan-dan-daya-saing-produk-umkm-jadi-pr-kadin-kota-batu',
                'event_date' => '2026-07-06',
                'uploaded_by' => $adminKeuangan->id,
            ],
            [
                'title' => 'Penandatanganan MoU KADIN & Bank Indonesia pada SEKARTAJI 2026',
                'category' => 'Kunjungan Pemkot Batu',
                'description' => 'Sinergi KADIN Malang Raya termasuk KADIN Kota Batu bersama Bank Indonesia dan pemerintah daerah dalam membangun mesin pertumbuhan ekonomi regional.',
                'image_path' => 'https://img.antaranews.com/cache/800x533/2026/12/02/sekartaji.jpg',
                'source_name' => 'ANTARA News Jawa Timur',
                'source_url' => 'https://jatim.antaranews.com/berita/1126275/bi-malang-pemda-bangun-mesin-pertumbuhan-ekonomi-lewat-sekartaji',
                'event_date' => '2026-12-01',
                'uploaded_by' => $adminKeuangan->id,
            ],
            [
                'title' => 'Kolaborasi KADIN & BI Malang Siapkan UMKM Tembus Pasar Global',
                'category' => 'Pemberdayaan UMKM',
                'description' => 'Sesi foto bersama pimpinan KADIN dan KPwBI Malang usai penandatanganan kerja sama peningkatan kapasitas SDM & ekspor UMKM.',
                'image_path' => 'https://malang.disway.id/upload/90d241bc5cb9f7cc2098ea2cc5ba1c1a.png',
                'source_name' => 'Malang Disway',
                'source_url' => 'https://malang.disway.id/bisnis-keuangan/read/27611/kadin-dan-bi-siapkan-umkm-malang-tembus-pasar-global',
                'event_date' => '2026-12-01',
                'uploaded_by' => $adminKeuangan->id,
            ],
            [
                'title' => 'Layanan Sertifikasi & Keanggotaan Resmi KADIN Batu Kota',
                'category' => 'Audit & Publikasi',
                'description' => 'Pratinjau resmi layanan sertifikasi usaha dan tata kelola keanggotaan KADIN Batu Kota pada laman kadinbatukabkota.org.',
                'image_path' => 'https://kadinbatukabkota.org/assets/sertifikat.webp',
                'source_name' => 'kadinbatukabkota.org',
                'source_url' => 'https://kadinbatukabkota.org/',
                'event_date' => '2026-05-15',
                'uploaded_by' => $ketua->id,
            ],
            [
                'title' => 'Program Pendampingan Ekspor & UMKM Go-Global KADIN Batu',
                'category' => 'Pemberdayaan UMKM',
                'description' => 'Dokumentasi program pembinaan ekspor dan penguatan produk unggulan Kota Batu yang terhubung dengan kadinbatukabkota.org.',
                'image_path' => 'https://kadinbatukabkota.org/assets/export.jpg',
                'source_name' => 'kadinbatukabkota.org',
                'source_url' => 'https://kadinbatukabkota.org/acara/',
                'event_date' => '2026-06-14',
                'uploaded_by' => $anggotaKeuangan->id,
            ],
            [
                'title' => 'Pelantikan & Sinergi Kepengurusan KADIN Kota Batu 2024–2029',
                'category' => 'Rapat Anggaran',
                'description' => 'Ketua KADIN Kota Batu Endro Wahyu Wijoyono bersama jajaran pengurus memperkuat sinergi dunia usaha dan Pemerintah Kota Batu.',
                'image_path' => 'https://bidik.news/wp-content/uploads/2024/07/IMG-20240729-WA01461.jpg',
                'source_name' => 'Bidik.news',
                'source_url' => 'https://bidik.news/kembali-terpilih-ketua-kadin-batu-periode-2024-2029-endro-janji-bangun-sinergi-dengan-pemerintahan/',
                'event_date' => '2026-03-11',
                'uploaded_by' => $adminKeuangan->id,
            ],
            [
                'title' => 'Ketua KADIN Endro Wahyu soal Izin Wine Apel & Pasar UMKM Kota Batu',
                'category' => 'Pemberdayaan UMKM',
                'description' => 'Ketua KADIN Kota Batu Endro Wahyu Wijoyono menyampaikan harapan izin produksi wine apel dan kerja sama dengan BUMDes agar produk UMKM desa masuk hotel dan restoran di Kota Batu.',
                // Foto: og:image artikel Kompas.com — terverifikasi HTTP 200 (image/jpeg).
                'image_path' => 'https://asset.kompas.com/crops/NiQuQFF66qX2fD3yFYOCSuWbQNo=/0x0:0x0/1200x675/data/photo/2024/07/29/66a72eb390fe5.jpg',
                'source_name' => 'Kompas.com',
                'source_url' => 'https://umkm.kompas.com/read/2024/07/30/175234383/kadin-kota-batu-berharap-pemkot-beri-izin-umkm-produksi-wine-apel',
                'event_date' => '2024-07-29',
                'uploaded_by' => $ketua->id,
            ],
            [
                'title' => 'Layanan Certificate of Origin (COO) Resmi KADIN Batu Kota',
                'category' => 'Audit & Publikasi',
                'description' => 'Pratinjau layanan Surat Keterangan Asal (Certificate of Origin) KADIN Batu Kota untuk kelancaran proses ekspor-impor pelaku usaha, dari situs resmi kadinbatukabkota.org.',
                // Aset resmi situs KADIN Batu Kota (bagian Layanan) — terverifikasi HTTP 200 (image/webp).
                'image_path' => 'https://kadinbatukabkota.org/assets/coo.webp',
                'source_name' => 'kadinbatukabkota.org',
                'source_url' => 'https://kadinbatukabkota.org/',
                'event_date' => '2026-05-15',
                'uploaded_by' => $anggotaKeuangan->id,
            ],
            [
                'title' => 'Indonesia International Sustainability Forum — Event Terkini KADIN Batu Kota',
                'category' => 'Kunjungan Pemkot Batu',
                'description' => 'Dokumentasi event terkini Indonesia International Sustainability Forum yang ditampilkan pada laman resmi KADIN Batu Kota.',
                // Aset resmi situs KADIN Batu Kota (bagian Event Terkini) — terverifikasi HTTP 200 (image/png).
                'image_path' => 'https://kadinbatukabkota.org/assets/seminar.png',
                'source_name' => 'kadinbatukabkota.org',
                'source_url' => 'https://kadinbatukabkota.org/acara/',
                'event_date' => '2026-06-14',
                'uploaded_by' => $adminKeuangan->id,
            ],
            [
                'title' => 'RAPIMNAS KADIN 2024 — Dokumentasi Event Resmi KADIN Batu Kota',
                'category' => 'Rapat Anggaran',
                'description' => 'Dokumentasi RAPIMNAS KADIN 2024 dari bagian Event Terkini situs resmi KADIN Batu Kota, wadah perumusan program kerja dan anggaran organisasi.',
                // Aset resmi situs KADIN Batu Kota (bagian Event Terkini) — terverifikasi HTTP 200 (image/jpeg).
                'image_path' => 'https://kadinbatukabkota.org/assets/yuk.jpg',
                'source_name' => 'kadinbatukabkota.org',
                'source_url' => 'https://kadinbatukabkota.org/acara/',
                'event_date' => '2026-03-11',
                'uploaded_by' => $adminKeuangan->id,
            ],
            [
                'title' => 'GEN8 TALK — Forum Diskusi & Pemberdayaan Pelaku Usaha',
                'category' => 'Pemberdayaan UMKM',
                'description' => 'Dokumentasi GEN8 TALK dari bagian Event Terkini situs resmi KADIN Batu Kota sebagai ruang diskusi dan penguatan jejaring pelaku usaha.',
                // Aset resmi situs KADIN Batu Kota (bagian Event Terkini) — terverifikasi HTTP 200 (image/jpeg).
                'image_path' => 'https://kadinbatukabkota.org/assets/dokumen.jpg',
                'source_name' => 'kadinbatukabkota.org',
                'source_url' => 'https://kadinbatukabkota.org/acara/',
                'event_date' => '2026-07-06',
                'uploaded_by' => $anggotaKeuangan->id,
            ],
        ];

        foreach ($galleries as $gal) {
            Gallery::create(array_merge($gal, ['is_published' => true]));
        }

        // 6. Public Feedbacks
        Feedback::create([
            'ticket_code' => 'FB-KB-2026-0001',
            'sender_name' => 'Ahmad Fauzi',
            'sender_email' => 'fauzi.apelbatu@example.com',
            'sender_phone' => '0813-5566-1122',
            'organization' => 'Koperasi Tani Apel Makmur Batu',
            'category' => 'Pertanyaan Laporan Keuangan',
            'financial_report_id' => $createdReports['LKP-KB-2026-Q2']->id,
            'subject' => 'Rincian Penerima Bantuan Kemasan Produk UMKM Triwulan II',
            'message' => 'Mohon informasi bagaimana mekanisme seleksi pelaku UMKM sentra oleh-oleh yang menerima fasilitasi branding pada pos belanja BKK-2026-0520.',
            'status' => 'dijawab',
            'admin_reply' => 'Terima kasih atas pertanyaannya Bapak Fauzi. Seleksi dilakukan melalui kurasi terbuka bersama Diskoperindag Kota Batu dengan kriteria memiliki NIB aktif dan produk olahan lokal. Daftar penerima dan bukti penyaluran dapat ditinjau di Sekretariat Graha KADIN Kota Batu.',
            'is_public' => true,
            'replied_by' => $adminKeuangan->id,
            'replied_at' => Carbon::parse('2026-07-15 10:30:00'),
        ]);

        Feedback::create([
            'ticket_code' => 'FB-KB-2026-0002',
            'sender_name' => 'Siti Nurhaliza, S.E.',
            'sender_email' => 'siti.nurhaliza@akuntanpublik.id',
            'sender_phone' => '0856-7788-9900',
            'organization' => 'Masyarakat Pemerhati Tata Kelola Daerah',
            'category' => 'Apresiasi & Dukungan',
            'financial_report_id' => $createdReports['LKP-KB-2026-Q1']->id,
            'subject' => 'Apresiasi Keterbukaan Data Arus Kas per Kategori',
            'message' => 'Penyajian grafik perbandingan pemasukan dan pengeluaran per triwulan sangat informatif dan mudah dipahami oleh masyarakat awam maupun pelaku bisnis.',
            'status' => 'dijawab',
            'admin_reply' => 'Terima kasih atas dukungan dan apresiasinya. Kami berkomitmen terus meningkatkan kualitas keterbukaan data keuangan KADIN Kota Batu setiap triwulan.',
            'is_public' => true,
            'replied_by' => $ketua->id,
            'replied_at' => Carbon::parse('2026-04-14 15:00:00'),
        ]);

        Feedback::create([
            'ticket_code' => 'FB-KB-2026-0003',
            'sender_name' => 'Budi Santoso',
            'sender_email' => 'budi.homestay@batutourism.id',
            'sender_phone' => '0812-9988-1144',
            'organization' => 'Paguyuban Homestay Oro-Oro Ombo',
            'category' => 'Saran Transparansi',
            'financial_report_id' => null,
            'subject' => 'Usulan Penambahan Ringkasan Anggaran Program Pelatihan Pemandu Wisata',
            'message' => 'Untuk tahun anggaran mendatang, kami mengusulkan adanya pos khusus pelatihan hospitality dan promosi digital bagi homestay lokal.',
            'status' => 'diproses',
            'admin_reply' => 'Masukan telah kami catat untuk dibahas dalam Raker Penyusunan RKA 2027 bersama komite pariwisata.',
            'is_public' => false,
            'replied_by' => $adminKeuangan->id,
            'replied_at' => Carbon::parse('2026-11-18 11:20:00'),
        ]);

        Feedback::create([
            'ticket_code' => 'FB-KB-2026-0004',
            'sender_name' => 'Rina Wijaya',
            'sender_email' => 'rina.wijaya@ekrafbatu.org',
            'sender_phone' => '0821-3344-5566',
            'organization' => 'Komunitas Ekraf Kota Batu',
            'category' => 'Pertanyaan Laporan Keuangan',
            'financial_report_id' => $createdReports['LKP-KB-2026-Q2']->id,
            'subject' => 'Ketersediaan Unduhan Ringkasan Laporan Triwulan II',
            'message' => 'Apakah versi ringkasan cetak laporan keuangan Triwulan II 2026 bisa diunduh langsung untuk bahan referensi diskusi UMKM?',
            'status' => 'baru',
            'admin_reply' => null,
            'is_public' => false,
            'replied_by' => null,
            'replied_at' => null,
        ]);

        // 7. Audit Logs
        AuditLog::record($anggotaKeuangan->id, 'CREATE_REPORT', 'FinancialReport', $createdReports['LKP-KB-2026-Q2']->id, 'Menyusun laporan LKP-KB-2026-Q2 beserta 7 rincian transaksi.', '127.0.0.1');
        AuditLog::record($adminKeuangan->id, 'VERIFY_REPORT', 'FinancialReport', $createdReports['LKP-KB-2026-Q2']->id, 'Memverifikasi kelengkapan bukti kas laporan LKP-KB-2026-Q2.', '127.0.0.1');
        AuditLog::record($ketua->id, 'PUBLISH_REPORT', 'FinancialReport', $createdReports['LKP-KB-2026-Q2']->id, 'Menyetujui dan mempublikasikan laporan LKP-KB-2026-Q2 ke Dashboard Publik.', '127.0.0.1');
        AuditLog::record($adminKeuangan->id, 'VERIFY_REPORT', 'FinancialReport', $createdReports['LKP-KB-2026-Q3']->id, 'Memverifikasi laporan LKP-KB-2026-Q3 dan meneruskan ke Ketua KADIN.', '127.0.0.1');
        AuditLog::record($anggotaKeuangan->id, 'SUBMIT_REPORT', 'FinancialReport', $createdReports['LKP-KB-2026-10']->id, 'Mengajukan laporan bulanan LKP-KB-2026-10 untuk diperiksa Kepala Keuangan.', '127.0.0.1');
    }
}
