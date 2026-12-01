<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Penjualan</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 9px; color: #222; }
        h1 { font-size: 16px; margin: 0 0 2px; }
        .sub { color: #666; margin-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #bbb; padding: 4px 5px; }
        th { background: #f2e4d8; text-align: left; }
        .kanan { text-align: right; }
        .ringkasan { width: auto; margin-bottom: 12px; }
        .ringkasan td { border: none; padding: 2px 14px 2px 0; }
        tfoot td { font-weight: bold; background: #faf3ec; }
        .foot { margin-top: 10px; color: #777; }
    </style>
</head>
<body>
    @php
        $rp = fn ($angka) => 'Rp ' . number_format($angka, 0, ',', '.');
    @endphp

    <h1>Laporan Penjualan Seblak Nashwa</h1>
    <div class="sub">
        Periode {{ \Carbon\Carbon::parse($dari)->format('d/m/Y') }}
        sampai {{ \Carbon\Carbon::parse($sampai)->format('d/m/Y') }}
        (pesanan yang dibatalkan tidak dihitung)
    </div>

    <table class="ringkasan">
        <tr><td>Pesanan masuk</td><td><strong>{{ $ringkasan['jumlah'] }}</strong> ({{ $ringkasan['selesai'] }} selesai)</td></tr>
        <tr><td>Penjualan menu + topping</td><td><strong>{{ $rp($ringkasan['subtotal']) }}</strong></td></tr>
        <tr><td>Rata-rata nilai menu per pesanan</td><td><strong>{{ $rp($ringkasan['rata_rata']) }}</strong></td></tr>
        <tr><td>Biaya layanan</td><td><strong>{{ $rp($ringkasan['biaya_layanan']) }}</strong></td></tr>
        <tr><td>Ongkir</td><td><strong>{{ $rp($ringkasan['ongkir']) }}</strong></td></tr>
        <tr><td>Total keseluruhan</td><td><strong>{{ $rp($ringkasan['total']) }}</strong></td></tr>
    </table>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>No. Pesanan</th>
                <th>Tanggal</th>
                <th>Pelanggan</th>
                <th>Pengambilan</th>
                <th>Pembayaran</th>
                <th>Status</th>
                <th class="kanan">Subtotal Menu</th>
                <th class="kanan">Biaya Layanan</th>
                <th class="kanan">Ongkir</th>
                <th class="kanan">Total</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($rows as $r)
                <tr>
                    <td>{{ $r['no'] }}</td>
                    <td>{{ $r['id'] }}</td>
                    <td>{{ $r['tanggal'] }}</td>
                    <td>{{ $r['pelanggan'] }}</td>
                    <td>{{ $r['pengambilan'] }}</td>
                    <td>{{ $r['pembayaran'] }}</td>
                    <td>{{ $r['status'] }}</td>
                    <td class="kanan">{{ $rp($r['subtotal']) }}</td>
                    <td class="kanan">{{ $rp($r['biaya_layanan']) }}</td>
                    <td class="kanan">{{ $rp($r['ongkir']) }}</td>
                    <td class="kanan">{{ $rp($r['total']) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="11" style="text-align:center">Tidak ada pesanan pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr>
                <td colspan="7" class="kanan">TOTAL</td>
                <td class="kanan">{{ $rp($ringkasan['subtotal']) }}</td>
                <td class="kanan">{{ $rp($ringkasan['biaya_layanan']) }}</td>
                <td class="kanan">{{ $rp($ringkasan['ongkir']) }}</td>
                <td class="kanan">{{ $rp($ringkasan['total']) }}</td>
            </tr>
        </tfoot>
    </table>

    <div class="foot">Dicetak pada {{ now()->format('d/m/Y H:i') }}</div>
</body>
</html>
