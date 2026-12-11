<!DOCTYPE html>
<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:w="urn:schemas-microsoft-com:office:word" lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Keuangan {{ $report->report_code }}</title>
    <!--[if gte mso 9]>
    <xml><w:WordDocument><w:View>Print</w:View><w:Zoom>100</w:Zoom></w:WordDocument></xml>
    <![endif]-->
    <style>
        @page { size: A4; margin: 2cm; }
        body { font-family: Calibri, Arial, sans-serif; font-size: 11pt; color: #111; }
        .kop { text-align: center; }
        .kop .l1 { font-size: 16pt; font-weight: bold; letter-spacing: 1px; }
        .kop .l2 { font-size: 13pt; font-weight: bold; }
        .kop .l3 { font-size: 9pt; }
        .rule-double { border-top: 3pt double #111; margin: 6pt 0 12pt 0; }
        h1 { text-align: center; font-size: 16pt; margin: 0 0 2pt 0; }
        .subtitle { text-align: center; font-size: 12pt; font-weight: bold; margin: 0 0 10pt 0; }
        h2 { font-size: 12pt; margin: 16pt 0 6pt 0; border-bottom: 0.75pt solid #111; padding-bottom: 3pt; }
        table { border-collapse: collapse; width: 100%; margin-bottom: 10pt; }
        th, td { border: 0.5pt solid #666; padding: 4pt 6pt; font-size: 10pt; vertical-align: top; }
        th { background: #e8e8e8; text-align: left; }
        .num { text-align: right; white-space: nowrap; }
        .total td { font-weight: bold; background: #f2f2f2; }
        .meta td { border: none; padding: 1.5pt 6pt; }
        .meta td:first-child { font-weight: bold; width: 22%; }
        .sign { width: 100%; margin-top: 24pt; }
        .sign td { border: none; text-align: center; width: 33%; font-size: 10pt; }
        .sign .space { height: 54pt; }
    </style>
</head>
<body>
    <div class="kop">
        <div class="l1">KAMAR DAGANG DAN INDUSTRI INDONESIA</div>
        <div class="l2">KOTA BATU &mdash; PROVINSI JAWA TIMUR</div>
        <div class="l3">Sekretariat: Jl. Kartini No. 10, Kel. Sisir, Kec. Batu, Kota Batu 65311 &mdash; Telp. (0341) 593039</div>
    </div>
    <div class="rule-double"></div>

    <h1>LAPORAN KEUANGAN</h1>
    <p class="subtitle">{{ $report->title }}</p>

    <table class="meta">
        <tr><td>Kode Laporan</td><td>: {{ $report->report_code }}</td></tr>
        <tr><td>Periode</td><td>: {{ $report->period_label }} ({{ ucfirst($report->period_type) }} {{ $report->fiscal_year }})</td></tr>
        <tr><td>Tanggal Periode</td><td>: {{ optional($report->start_date)->format('d M Y') }} s.d. {{ optional($report->end_date)->format('d M Y') }}</td></tr>
        <tr><td>Status</td><td>: {{ $report->statusLabel() }}</td></tr>
        <tr><td>Penyusun</td><td>: {{ optional($report->creator)->name ?? '-' }}</td></tr>
        <tr><td>Diperiksa</td><td>: {{ optional($report->verifier)->name ?? '-' }}</td></tr>
        <tr><td>Disetujui</td><td>: {{ optional($report->approver)->name ?? '-' }}</td></tr>
    </table>

    <h2>RINGKASAN KEUANGAN</h2>
    <table>
        <tr><td>Saldo Awal</td><td class="num">Rp {{ number_format($report->opening_balance, 0, ',', '.') }}</td></tr>
        <tr><td>Total Pemasukan</td><td class="num">Rp {{ number_format($report->total_income, 0, ',', '.') }}</td></tr>
        <tr><td>Total Pengeluaran</td><td class="num">Rp {{ number_format($report->total_expense, 0, ',', '.') }}</td></tr>
        <tr class="total"><td>Saldo Akhir</td><td class="num">Rp {{ number_format($report->closing_balance, 0, ',', '.') }}</td></tr>
    </table>

    <h2>REKAP PER KATEGORI</h2>
    @foreach (['Pemasukan per Kategori' => $incomeByCategory, 'Pengeluaran per Kategori' => $expenseByCategory] as $label => $rows)
        <p style="font-weight:bold; margin: 8pt 0 4pt 0;">{{ $label }}</p>
        @if ($rows)
            <table>
                <tr><th>Kategori</th><th style="text-align:right;">Jumlah (Rp)</th></tr>
                @foreach ($rows as $name => $amount)
                    <tr><td>{{ $name }}</td><td class="num">{{ number_format($amount, 0, ',', '.') }}</td></tr>
                @endforeach
                <tr class="total"><td>Total</td><td class="num">{{ number_format(array_sum($rows), 0, ',', '.') }}</td></tr>
            </table>
        @else
            <p>Tidak ada data.</p>
        @endif
    @endforeach

    <h2>RINCIAN TRANSAKSI</h2>
    @if ($report->transactions->isNotEmpty())
        <table>
            <tr>
                <th>No</th><th>Tanggal</th><th>Kode</th><th>Kategori</th><th>Uraian</th><th>Sumber / Penerima</th><th style="text-align:right;">Jumlah (Rp)</th>
            </tr>
            @foreach ($report->transactions->sortBy([['transaction_date', 'asc'], ['id', 'asc']]) as $i => $tx)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ optional($tx->transaction_date)->format('d/m/Y') }}</td>
                    <td>{{ $tx->transaction_code }}</td>
                    <td>{{ optional($tx->category)->name ?? '-' }}</td>
                    <td>{{ $tx->description }}</td>
                    <td>{{ $tx->source_or_recipient }}</td>
                    <td class="num">{{ $tx->type === 'expense' ? '- ' : '' }}{{ number_format($tx->amount, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </table>
    @else
        <p>Tidak ada transaksi pada laporan ini.</p>
    @endif

    @if ($report->summary)
        <h2>CATATAN LAPORAN</h2>
        <p>{{ $report->summary }}</p>
    @endif

    <table class="sign">
        <tr>
            <td>Penyusun,<br>Anggota Keuangan<div class="space"></div>({{ optional($report->creator)->name ?: '....................' }})</td>
            <td>Diperiksa oleh,<br>Kepala Keuangan<div class="space"></div>({{ optional($report->verifier)->name ?: '....................' }})</td>
            <td>Disetujui oleh,<br>Ketua KADIN Kota Batu<div class="space"></div>({{ optional($report->approver)->name ?: '....................' }})</td>
        </tr>
    </table>
</body>
</html>
