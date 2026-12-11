<?php

namespace App\Services;

use App\Models\FinancialReport;

/**
 * Generator PDF sederhana tanpa dependensi eksternal (font inti PDF:
 * Helvetica / Helvetica-Bold) untuk mencetak laporan keuangan.
 * Layout A4 dengan header, ringkasan, rekap per kategori, rincian
 * transaksi multi-halaman, tanda tangan, dan nomor halaman.
 */
class FinancialReportPdf
{
    private const PAGE_W = 595.28;
    private const PAGE_H = 841.89;
    private const MARGIN = 36;

    /** @var string[] Konten PDF per halaman */
    private array $pages = [];

    /** @var string[] Operator PDF halaman aktif */
    private array $ops = [];

    private float $y = 0; // jarak dari atas halaman (pt)

    public function generate(FinancialReport $report, array $incomeByCategory, array $expenseByCategory): string
    {
        $w = self::PAGE_W - (self::MARGIN * 2);

        $this->newPage();
        $this->centered('KAMAR DAGANG DAN INDUSTRI INDONESIA', 13, true, 16);
        $this->centered('KOTA BATU - PROVINSI JAWA TIMUR', 11, true, 14);
        $this->centered('Sekretariat: Jl. Kartini No. 10, Kel. Sisir, Kec. Batu, Kota Batu 65311 - Telp. (0341) 593039', 8, false, 10);
        $this->rule(1.6);
        $this->rule(0.6, 3);
        $this->spacer(6);
        $this->centered('LAPORAN KEUANGAN', 15, true, 18);
        $this->wrapCentered($report->title, 11, true, 14);
        $this->spacer(4);
        $this->rule(0.6);

        $meta = [
            ['Kode Laporan', $report->report_code],
            ['Periode', $report->period_label.' ('.ucfirst($report->period_type).' '.$report->fiscal_year.')'],
            ['Tanggal Periode', optional($report->start_date)->format('d M Y').' s.d. '.optional($report->end_date)->format('d M Y')],
            ['Status', $report->statusLabel()],
            ['Penyusun', optional($report->creator)->name ?? '-'],
            ['Diperiksa', optional($report->verifier)->name ?? '-'],
            ['Disetujui', optional($report->approver)->name ?? '-'],
        ];
        foreach ($meta as [$k, $v]) {
            $this->keyValue($k, (string) $v, 9);
        }
        $this->spacer(8);

        $this->sectionTitle('RINGKASAN KEUANGAN');
        $this->amountRow('Saldo Awal', (float) $report->opening_balance, false);
        $this->amountRow('Total Pemasukan', (float) $report->total_income, false);
        $this->amountRow('Total Pengeluaran', (float) $report->total_expense, false);
        $this->rule(0.6, 2);
        $this->amountRow('Saldo Akhir', (float) $report->closing_balance, true);
        $this->spacer(8);

        $this->sectionTitle('REKAP PER KATEGORI');
        $this->categoryTable('Pemasukan per Kategori', $incomeByCategory);
        $this->spacer(4);
        $this->categoryTable('Pengeluaran per Kategori', $expenseByCategory);
        $this->spacer(10);

        $this->sectionTitle('RINCIAN TRANSAKSI');
        $this->transactionTable($report);
        $this->spacer(8);

        if ($report->summary) {
            $this->sectionTitle('CATATAN LAPORAN');
            foreach ($this->wrap($report->summary, 9, false, $w) as $line) {
                $this->textLine($line, 9, false, 12);
            }
            $this->spacer(8);
        }

        $this->signatureBlock($report);

        return $this->assemble($report);
    }

    private function categoryTable(string $title, array $rows): void
    {
        $w = self::PAGE_W - (self::MARGIN * 2);
        $this->ensureSpace(30);
        $this->textLine($title, 10, true, 13);
        if (!$rows) {
            $this->textLine('Tidak ada data.', 9, false, 12);

            return;
        }
        $amountW = 150;
        $nameW = $w - $amountW;
        $this->tableHeaderRow([['Kategori', $nameW], ['Jumlah (Rp)', $amountW, 'right']]);
        $total = 0.0;
        foreach ($rows as $name => $amount) {
            $total += (float) $amount;
            $this->tableRow([
                ['text' => (string) $name, 'w' => $nameW],
                ['text' => $this->rp((float) $amount), 'w' => $amountW, 'align' => 'right'],
            ], 9);
        }
        $this->tableRow([
            ['text' => 'Total', 'w' => $nameW, 'bold' => true],
            ['text' => $this->rp($total), 'w' => $amountW, 'align' => 'right', 'bold' => true],
        ], 9, true);
    }

    private function transactionTable(FinancialReport $report): void
    {
        $cols = [
            ['No', 20],
            ['Tanggal', 52],
            ['Kode', 55],
            ['Kategori', 88],
            ['Uraian', 130],
            ['Sumber / Penerima', 85],
            ['Jumlah (Rp)', 93, 'right'],
        ];

        $transactions = $report->transactions->sortBy([['transaction_date', 'asc'], ['id', 'asc']])->values();
        if ($transactions->isEmpty()) {
            $this->textLine('Tidak ada transaksi pada laporan ini.', 9, false, 12);

            return;
        }

        $this->ensureSpace(40);
        $this->tableHeaderRow($cols);
        $no = 1;
        foreach ($transactions as $tx) {
            $cells = [
                ['text' => (string) $no, 'w' => $cols[0][1]],
                ['text' => optional($tx->transaction_date)->format('d/m/Y') ?? '-', 'w' => $cols[1][1]],
                ['text' => $tx->transaction_code, 'w' => $cols[2][1]],
                ['text' => optional($tx->category)->name ?? '-', 'w' => $cols[3][1]],
                ['text' => $tx->description, 'w' => $cols[4][1]],
                ['text' => $tx->source_or_recipient, 'w' => $cols[5][1]],
                ['text' => ($tx->type === 'expense' ? '- ' : '').ltrim($this->rp((float) $tx->amount), '- '), 'w' => $cols[6][1], 'align' => 'right'],
            ];
            // Estimasi tinggi baris dulu agar tidak terpotong antar-halaman
            $lines = 1;
            foreach ($cells as $c) {
                $lines = max($lines, count($this->wrap($c['text'], 8, false, $c['w'] - 6)));
            }
            $this->ensureSpace($lines * 10 + 6);
            if ($this->y > self::PAGE_H - self::MARGIN - 60) {
                $this->tableHeaderRow($cols);
            }
            $this->tableRow($cells, 8);
            $no++;
        }
    }

    private function signatureBlock(FinancialReport $report): void
    {
        $this->ensureSpace(86);
        $w = self::PAGE_W - (self::MARGIN * 2);
        $colW = $w / 3;
        $blocks = [
            ['Penyusun,', 'Anggota Keuangan', optional($report->creator)->name],
            ['Diperiksa oleh,', 'Kepala Keuangan', optional($report->verifier)->name],
            ['Disetujui oleh,', 'Ketua KADIN Kota Batu', optional($report->approver)->name],
        ];
        $x0 = self::MARGIN;
        foreach ($blocks as $i => [$line1, $line2, $name]) {
            $x = $x0 + ($i * $colW) + 6;
            $this->textAt($line1, $x, $this->y, 9, false);
            $this->textAt($line2, $x, $this->y + 12, 9, false);
            $this->textAt('('.($name ?: '....................').')', $x, $this->y + 54, 9, false);
        }
        $this->y += 66;
    }

    // ---- Primitif layout -------------------------------------------------

    private bool $pageStarted = false;

    private function newPage(): void
    {
        if ($this->pageStarted) {
            $this->pages[] = implode("\n", $this->ops);
        }
        $this->ops = [];
        $this->y = self::MARGIN;
        $this->pageStarted = true;
    }

    private function ensureSpace(float $h): void
    {
        if ($this->y + $h > self::PAGE_H - self::MARGIN) {
            $this->newPage();
        }
    }

    private function spacer(float $h): void
    {
        $this->y += $h;
    }

    private function textAt(string $text, float $x, float $yFromTop, float $size, bool $bold): void
    {
        $font = $bold ? '/F2' : '/F1';
        $yPdf = self::PAGE_H - $yFromTop - $size;
        $this->ops[] = sprintf('BT %s %.1f Tf 1 0 0 1 %.2f %.2f Tm (%s) Tj ET', $font, $size, $x, $yPdf, $this->escape($text));
    }

    private function textLine(string $text, float $size, bool $bold, float $lh): void
    {
        $this->ensureSpace($lh);
        $this->textAt($text, self::MARGIN, $this->y, $size, $bold);
        $this->y += $lh;
    }

    private function centered(string $text, float $size, bool $bold, float $lh): void
    {
        $this->ensureSpace($lh);
        $w = self::PAGE_W - (self::MARGIN * 2);
        $x = self::MARGIN + max(0, ($w - $this->textWidth($text, $size, $bold)) / 2);
        $this->textAt($text, $x, $this->y, $size, $bold);
        $this->y += $lh;
    }

    private function wrapCentered(string $text, float $size, bool $bold, float $lh): void
    {
        $w = self::PAGE_W - (self::MARGIN * 2);
        foreach ($this->wrap($text, $size, $bold, $w) as $line) {
            $this->centered($line, $size, $bold, $lh);
        }
    }

    private function rule(float $weight, float $gapAfter = 4): void
    {
        $this->ensureSpace($weight + $gapAfter);
        $x1 = self::MARGIN;
        $x2 = self::PAGE_W - self::MARGIN;
        $yPdf = self::PAGE_H - $this->y - $weight;
        $this->ops[] = sprintf('%.2f w 0 G %.2f %.2f m %.2f %.2f l S', $weight, $x1, $yPdf, $x2, $yPdf);
        $this->y += $weight + $gapAfter;
    }

    private function sectionTitle(string $text): void
    {
        $this->ensureSpace(24);
        $this->textLine($text, 11, true, 15);
        $this->rule(0.6, 5);
    }

    private function keyValue(string $key, string $value, float $size): void
    {
        $w = self::PAGE_W - (self::MARGIN * 2);
        $this->ensureSpace(12);
        $this->textAt($key, self::MARGIN, $this->y, $size, true);
        $valueLines = $this->wrap($value, $size, false, $w - 150);
        foreach ($valueLines as $i => $line) {
            $this->textAt($line, self::MARGIN + 145, $this->y + ($i * 12), $size, false);
        }
        $this->y += max(12, count($valueLines) * 12);
    }

    private function amountRow(string $label, float $amount, bool $bold): void
    {
        $this->ensureSpace(13);
        $this->textAt($label, self::MARGIN, $this->y, 9, $bold);
        $value = $this->rp($amount);
        $x = self::PAGE_W - self::MARGIN - $this->textWidth($value, 9, $bold);
        $this->textAt($value, $x, $this->y, 9, $bold);
        $this->y += 13;
    }

    /** @param array<int, array> $cols [['Judul', lebar, 'right'?], ...] */
    private function tableHeaderRow(array $cols): void
    {
        $fontSize = 8.5;
        $h = 16;
        $this->ensureSpace($h + 4);
        $fillY = self::PAGE_H - $this->y - $h;
        $w = self::PAGE_W - (self::MARGIN * 2);
        $this->ops[] = sprintf('0.88 g %.2f %.2f %.2f %.2f re f 0 g', self::MARGIN, $fillY, $w, $h);
        $x = self::MARGIN;
        foreach ($cols as $col) {
            [$title, $cw] = [$col[0], $col[1]];
            $align = $col[2] ?? 'left';
            $tx = $align === 'right' ? $x + $cw - 4 - $this->textWidth($title, $fontSize, true) : $x + 4;
            $this->textAt($title, $tx, $this->y + 3, $fontSize, true);
            $x += $cw;
        }
        $this->y += $h + 2;
    }

    private function tableRow(array $cells, float $size, bool $bold = false): void
    {
        $lh = $size + 2;
        $wrapped = [];
        $maxLines = 1;
        foreach ($cells as $c) {
            $wrapped[] = $this->wrap($c['text'], $size, $bold, $c['w'] - 8);
            $maxLines = max($maxLines, count($wrapped[count($wrapped) - 1]));
        }
        $rowH = ($maxLines * $lh) + 4;
        $this->ensureSpace($rowH);
        $x = self::MARGIN;
        foreach ($cells as $i => $c) {
            foreach ($wrapped[$i] as $li => $line) {
                $tx = (($c['align'] ?? 'left') === 'right')
                    ? $x + $c['w'] - 4 - $this->textWidth($line, $size, $bold)
                    : $x + 4;
                $this->textAt($line, $tx, $this->y + 2 + ($li * $lh), $size, $bold);
            }
            $x += $c['w'];
        }
        $lineY = self::PAGE_H - $this->y - $rowH + 2;
        $w = self::PAGE_W - (self::MARGIN * 2);
        $this->ops[] = sprintf('0.4 w 0.75 G %.2f %.2f m %.2f %.2f l S 0 G', self::MARGIN, $lineY, self::MARGIN + $w, $lineY);
        $this->y += $rowH;
    }

    // ---- Utilitas teks ---------------------------------------------------

    private function rp(float $v): string
    {
        return 'Rp'.number_format($v, 0, ',', '.');
    }

    private function textWidth(string $text, float $size, bool $bold): float
    {
        // Aproksimasi lebar Helvetica dari rata-rata karakter (digit = 556/1000 em tepat)
        $factor = $bold ? 0.55 : 0.52;

        return mb_strlen($text, 'UTF-8') * $factor * $size;
    }

    /** @return string[] */
    private function wrap(string $text, float $size, bool $bold, float $maxW): array
    {
        $text = trim(preg_replace('/\s+/', ' ', $text) ?? '');
        if ($text === '') {
            return [''];
        }
        $lines = [];
        $current = '';
        foreach (explode(' ', $text) as $word) {
            $candidate = $current === '' ? $word : $current.' '.$word;
            if ($this->textWidth($candidate, $size, $bold) <= $maxW || $current === '') {
                $current = $candidate;
            } else {
                $lines[] = $current;
                $current = $word;
            }
        }
        if ($current !== '') {
            $lines[] = $current;
        }

        return $lines;
    }

    private function escape(string $text): string
    {
        $text = str_replace(
            ["\u{2014}", "\u{2013}", "\u{2022}", "\u{00B7}", "\u{2018}", "\u{2019}", "\u{201C}", "\u{201D}"],
            ['-', '-', '-', '-', "'", "'", '"', '"'],
            $text
        );
        $converted = mb_convert_encoding($text, 'Windows-1252', 'UTF-8');

        return str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $converted);
    }

    // ---- Perakitan berkas PDF -------------------------------------------

    private function assemble(FinancialReport $report): string
    {
        $this->pages[] = implode("\n", $this->ops);
        $total = count($this->pages);
        $generatedAt = now()->format('d M Y H:i');

        foreach ($this->pages as $i => $content) {
            $footerLeft = 'KADIN Kota Batu - '.$report->report_code;
            $footerMid = 'Halaman '.($i + 1).' dari '.$total;
            $footerRight = $generatedAt.' WIB';
            $yPdf = self::MARGIN - 6;
            $food = '';
            $food .= sprintf("BT /F1 7.5 Tf 1 0 0 1 %.2f %.2f Tm (%s) Tj ET\n", self::MARGIN, $yPdf, $this->escape($footerLeft));
            $food .= sprintf("BT /F1 7.5 Tf 1 0 0 1 %.2f %.2f Tm (%s) Tj ET\n", (self::PAGE_W - $this->textWidth($footerMid, 7.5, false)) / 2, $yPdf, $this->escape($footerMid));
            $food .= sprintf("BT /F1 7.5 Tf 1 0 0 1 %.2f %.2f Tm (%s) Tj ET\n", self::PAGE_W - self::MARGIN - $this->textWidth($footerRight, 7.5, false), $yPdf, $this->escape($footerRight));
            $this->pages[$i] = $content."\n".$food;
        }

        $objects = [];
        $objects[1] = '<< /Type /Catalog /Pages 2 0 R >>';
        $kids = [];
        $pageObjNums = [];
        $next = 5;
        foreach ($this->pages as $i => $content) {
            $pageObjNums[$i] = $next;
            $kids[] = $next.' 0 R';
            $next += 2;
        }
        $objects[2] = '<< /Type /Pages /Kids ['.implode(' ', $kids).'] /Count '.$total.' >>';
        $objects[3] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding >>';
        $objects[4] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold /Encoding /WinAnsiEncoding >>';
        foreach ($this->pages as $i => $content) {
            $pageNum = $pageObjNums[$i];
            $contentNum = $pageNum + 1;
            $objects[$pageNum] = sprintf(
                '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 %.2f %.2f] /Resources << /Font << /F1 3 0 R /F2 4 0 R >> >> /Contents %d 0 R >>',
                self::PAGE_W, self::PAGE_H, $contentNum
            );
            $objects[$contentNum] = '<< /Length '.strlen($content).' >>'."\nstream\n".$content."\nendstream";
        }

        $pdf = "%PDF-1.4\n";
        $offsets = [];
        $maxObj = max(array_keys($objects));
        for ($n = 1; $n <= $maxObj; $n++) {
            $offsets[$n] = strlen($pdf);
            $pdf .= $n." 0 obj\n".$objects[$n]."\nendobj\n";
        }
        $xref = strlen($pdf);
        $pdf .= "xref\n0 ".($maxObj + 1)."\n";
        $pdf .= "0000000000 65535 f \n";
        for ($n = 1; $n <= $maxObj; $n++) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$n]);
        }
        $pdf .= "trailer\n<< /Size ".($maxObj + 1)." /Root 1 0 R >>\nstartxref\n{$xref}\n%%EOF";

        return $pdf;
    }
}
