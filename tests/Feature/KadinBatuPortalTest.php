<?php

namespace Tests\Feature;

use App\Models\Feedback;
use App\Models\FinancialCategory;
use App\Models\FinancialReport;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class KadinBatuPortalTest extends TestCase
{
    use DatabaseTransactions;

    public function test_public_pages_render_successfully_and_hide_unpublished_reports()
    {
        $this->get('/')->assertStatus(200)
            ->assertSee('LKP-KB-2026-Q2')
            ->assertDontSee('LKP-KB-2026-11'); // Draft report must stay hidden from public

        $this->get('/laporan/LKP-KB-2026-Q2')->assertStatus(200)->assertSee('LKP-KB-2026-Q2');
        $this->get('/laporan/LKP-KB-2026-11')->assertStatus(404);

        $this->get('/berita')->assertStatus(200)
            ->assertSee('SEKARTAJI 2026')
            ->assertSee('Rumah Kurasi');
        $this->get('/tentang-kadin')->assertStatus(200)
            ->assertSee('KADIN Kota Batu')
            ->assertSee('kadinbatukabkota.org')
            ->assertSee('@kadinbatu')
            ->assertSee('Jl. Kartini No. 10')
            ->assertSee('(0341) 593039')
            ->assertSee('kadinbatu@yahoo.com')
            ->assertSee('admin@kadinbatukabkota.org');
        $this->get('/galeri')->assertStatus(200)->assertSee('Certificate of Origin');
        $this->get('/feedback')->assertStatus(200)->assertSee('FB-KB-2026-0001');
    }

    public function test_public_can_submit_and_track_feedback()
    {
        $response = $this->post('/feedback', [
            'sender_name' => 'Dian Kusuma',
            'sender_email' => 'dian@umkmbatu.id',
            'organization' => 'UMKM Batu',
            'category' => 'Pertanyaan Laporan Keuangan',
            'subject' => 'Permintaan Penjelasan Pos Pelatihan',
            'message' => 'Mohon informasi jadwal pendaftaran pelatihan UMKM berikutnya.',
        ]);

        $feedback = Feedback::where('sender_email', 'dian@umkmbatu.id')->first();
        $this->assertNotNull($feedback);
        $response->assertRedirect(route('public.feedback', ['ticket' => $feedback->ticket_code]));

        $this->get('/feedback?ticket=' . $feedback->ticket_code)
            ->assertStatus(200)
            ->assertSee($feedback->ticket_code)
            ->assertSee('Permintaan Penjelasan Pos Pelatihan');
    }

    public function test_guest_cannot_access_internal_portal()
    {
        $this->get('/portal')->assertRedirect('/login');
        $this->get('/portal/laporan')->assertRedirect('/login');
    }

    public function test_three_tier_role_governance_and_approval_workflow()
    {
        $member = User::where('role', User::ROLE_MEMBER)->firstOrFail();
        $admin = User::where('role', User::ROLE_ADMIN)->firstOrFail();
        $superAdmin = User::where('role', User::ROLE_SUPER_ADMIN)->firstOrFail();
        $incomeCat = FinancialCategory::where('type', 'income')->firstOrFail();

        // 1. Member (Anggota Keuangan) permissions & workflow
        $this->actingAs($member)->get('/portal')->assertStatus(200);
        $this->actingAs($member)->get('/portal/berita')->assertStatus(403);
        $this->actingAs($member)->get('/portal/galeri')->assertStatus(403);
        $this->actingAs($member)->get('/portal/pengguna')->assertStatus(403);
        $this->actingAs($member)->get('/portal/audit-log')->assertStatus(403);

        $this->actingAs($member)->post('/portal/laporan', [
            'report_code' => 'LKP-KB-TEST-01',
            'title' => 'Laporan Uji Coba Anggota Keuangan',
            'period_type' => 'bulanan',
            'fiscal_year' => 2026,
            'period_label' => 'Desember 2026',
            'start_date' => '2026-12-01',
            'end_date' => '2026-12-31',
            'opening_balance' => 10000000,
            'summary' => 'Uji coba penyusunan laporan.',
        ])->assertRedirect();

        $report = FinancialReport::where('report_code', 'LKP-KB-TEST-01')->firstOrFail();
        $this->assertEquals(FinancialReport::STATUS_DRAFT, $report->status);

        // Add transaction & verify automatic total calculation
        $this->actingAs($member)->post("/portal/laporan/{$report->id}/transaksi", [
            'category_id' => $incomeCat->id,
            'transaction_code' => 'TRX-TEST-01',
            'transaction_date' => '2026-12-05',
            'description' => 'Iuran Uji Coba',
            'amount' => 5000000,
            'source_or_recipient' => 'Anggota Uji',
            'evidence_number' => 'KWT-TEST-01',
        ])->assertRedirect();

        $report->refresh();
        $this->assertEquals(5000000.00, (float) $report->total_income);
        $this->assertEquals(15000000.00, (float) $report->closing_balance);

        // Member submits to Kepala Keuangan
        $this->actingAs($member)->post("/portal/laporan/{$report->id}/submit")->assertRedirect();
        $report->refresh();
        $this->assertEquals(FinancialReport::STATUS_PENDING_ADMIN, $report->status);

        // Member cannot verify or approve
        $this->actingAs($member)->post("/portal/laporan/{$report->id}/verify", ['decision' => 'verify'])->assertStatus(403);
        $this->actingAs($member)->post("/portal/laporan/{$report->id}/approve", ['decision' => 'publish'])->assertStatus(403);

        // 2. Admin (Kepala Keuangan) permissions & verification
        $this->actingAs($admin)->get('/portal/berita')->assertStatus(200);
        $this->actingAs($admin)->get('/portal/galeri')->assertStatus(200);
        $this->actingAs($admin)->get('/portal/pengguna')->assertStatus(403);
        $this->actingAs($admin)->get('/portal/audit-log')->assertStatus(403);

        $this->actingAs($admin)->post("/portal/laporan/{$report->id}/verify", ['decision' => 'verify'])->assertRedirect();
        $report->refresh();
        $this->assertEquals(FinancialReport::STATUS_VERIFIED_ADMIN, $report->status);

        // Admin cannot final-approve/publish
        $this->actingAs($admin)->post("/portal/laporan/{$report->id}/approve", ['decision' => 'publish'])->assertStatus(403);

        // 3. Super Admin (Ketua KADIN) final approval & publication
        $this->actingAs($superAdmin)->get('/portal/pengguna')->assertStatus(200);
        $this->actingAs($superAdmin)->get('/portal/audit-log')->assertStatus(200);

        $this->actingAs($superAdmin)->post("/portal/laporan/{$report->id}/approve", ['decision' => 'publish'])->assertRedirect();
        $report->refresh();
        $this->assertEquals(FinancialReport::STATUS_PUBLISHED, $report->status);

        // Published report now appears on Public Dashboard!
        $this->get('/')->assertStatus(200)->assertSee('LKP-KB-TEST-01');
    }

    public function test_managers_can_download_report_pdf_and_word_but_guests_cannot()
    {
        $report = FinancialReport::where('report_code', 'LKP-KB-2026-Q2')->firstOrFail();
        $member = User::where('role', User::ROLE_MEMBER)->firstOrFail();
        $admin = User::where('role', User::ROLE_ADMIN)->firstOrFail();
        $superAdmin = User::where('role', User::ROLE_SUPER_ADMIN)->firstOrFail();

        // Guest cannot download
        $this->get(route('portal.reports.download.pdf', $report))->assertRedirect('/login');
        $this->get(route('portal.reports.download.word', $report))->assertRedirect('/login');

        // Authenticated NON-manager (e.g. public account) is forbidden too
        $outsider = User::create([
            'name' => 'Pengguna Publik Uji',
            'email' => 'publik.uji@example.com',
            'password' => bcrypt('password123'),
            'role' => 'publik',
            'is_active' => true,
        ]);
        $this->actingAs($outsider)->get(route('portal.reports.download.pdf', $report))->assertForbidden();
        $this->actingAs($outsider)->get(route('portal.reports.download.word', $report))->assertForbidden();
        auth()->logout();

        // Member (Anggota Keuangan) can download PDF
        $pdf = $this->actingAs($member)->get(route('portal.reports.download.pdf', $report));
        $pdf->assertOk();
        $this->assertStringContainsString('application/pdf', $pdf->headers->get('Content-Type'));
        $this->assertStringContainsString('Laporan-LKP-KB-2026-Q2.pdf', $pdf->headers->get('Content-Disposition'));
        $this->assertStringStartsWith('%PDF', $pdf->getContent());

        // Admin (Kepala Keuangan) can download Word
        $word = $this->actingAs($admin)->get(route('portal.reports.download.word', $report));
        $word->assertOk()->assertSee('LKP-KB-2026-Q2')->assertSee('RINCIAN TRANSAKSI');
        $this->assertStringContainsString('application/msword', $word->headers->get('Content-Type'));
        $this->assertStringContainsString('Laporan-LKP-KB-2026-Q2.doc', $word->headers->get('Content-Disposition'));

        // Super Admin (Ketua KADIN) can download both too
        $this->actingAs($superAdmin)->get(route('portal.reports.download.pdf', $report))->assertOk();
        $this->actingAs($superAdmin)->get(route('portal.reports.download.word', $report))->assertOk();

        // Every download is recorded in the audit trail
        $this->assertEquals(2, \App\Models\AuditLog::where('action', 'DOWNLOAD_REPORT_PDF')->where('model_id', $report->id)->count());
        $this->assertEquals(2, \App\Models\AuditLog::where('action', 'DOWNLOAD_REPORT_WORD')->where('model_id', $report->id)->count());
    }

    public function test_public_pages_offer_no_report_download()
    {
        // Dashboard publik & rincian laporan publik: data boleh dibaca,
        // tetapi tidak ada tombol/tautan unduh-cetak berkas sama sekali.
        $this->get('/')->assertOk()
            ->assertDontSee('unduh/pdf')
            ->assertDontSee('unduh/word')
            ->assertDontSee('Unduh PDF')
            ->assertDontSee('Cetak / Simpan PDF');

        $this->get('/laporan/LKP-KB-2026-Q2')->assertOk()->assertSee('LKP-KB-2026-Q2')
            ->assertDontSee('unduh/pdf')
            ->assertDontSee('unduh/word')
            ->assertDontSee('Unduh PDF')
            ->assertDontSee('Unduh Word')
            ->assertDontSee('Cetak / Simpan PDF')
            ->assertDontSee('window.print');
    }
}
