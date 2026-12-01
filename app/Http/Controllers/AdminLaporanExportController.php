<?php

namespace App\Http\Controllers;

use App\Exports\LaporanPenjualanExport;
use App\Models\Pesanan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Maatwebsite\Excel\Facades\Excel;

class AdminLaporanExportController extends Controller
{
    // Export laporan penjualan ke PDF. Filter sama dengan halaman laporan: ?dari=2026-11-01&sampai=2026-11-08
    public function pdf(Request $request)
    {
        $laporan = $this->siapkanLaporan($request);

        $pdf = Pdf::loadView('admin.laporan.export-pdf', $laporan)
            ->setPaper('a4', 'landscape');

        return $pdf->download($this->namaFile($laporan, 'pdf'));
    }

    // Export laporan penjualan ke Excel (.xlsx) dengan filter yang sama
    public function excel(Request $request)
    {
        $laporan = $this->siapkanLaporan($request);

        return Excel::download(
            new LaporanPenjualanExport($laporan['rows'], $laporan['ringkasan']),
            $this->namaFile($laporan, 'xlsx')
        );
    }

    // Satu sumber data untuk PDF dan Excel. Aturannya disamakan dengan AdminLaporanController@index
    private function siapkanLaporan(Request $request): array
    {
        $request->validate([
            'dari'   => 'nullable|date',
            'sampai' => 'nullable|date|after_or_equal:dari',
        ], [
            'sampai.after_or_equal' => 'Tanggal akhir tidak boleh sebelum tanggal awal.',
        ]);

        // Bawaan sama dengan halaman laporan: hari ini
        $dari   = $request->query('dari', today()->toDateString());
        $sampai = $request->query('sampai', $dari);

        // Pesanan yang dibatalkan tidak dihitung
        $pesanans = Pesanan::with(['user', 'pembayaran'])
            ->whereBetween('tanggal_pesanan', [Carbon::parse($dari)->startOfDay(), Carbon::parse($sampai)->endOfDay()])
            ->where('status_pesanan', '!=', Pesanan::STATUS_BATAL)
            ->orderBy('tanggal_pesanan')
            ->get();

        $rows = $pesanans->values()->map(function ($p, $i) {
            return [
                'no'            => $i + 1,
                'id'            => $p->id_pesanan,
                'tanggal'       => Carbon::parse($p->tanggal_pesanan)->format('d/m/Y H:i'),
                'pelanggan'     => $p->user->nama ?? '-',
                'pengambilan'   => ucfirst((string) $p->metode_pengambilan),
                'pembayaran'    => ucfirst((string) ($p->pembayaran->status_pembayaran ?? '-')),
                'status'        => ucfirst((string) $p->status_pesanan),
                'subtotal'      => (float) $p->subtotal_menu,
                'biaya_layanan' => (float) $p->biaya_layanan,
                'ongkir'        => (float) $p->ongkir,
                'total'         => (float) $p->total_harga,
            ];
        })->all();

        $jumlah   = count($rows);
        $subtotal = array_sum(array_column($rows, 'subtotal'));

        $ringkasan = [
            'jumlah'        => $jumlah,
            'selesai'       => $pesanans->where('status_pesanan', Pesanan::STATUS_SELESAI)->count(),
            'subtotal'      => $subtotal,
            'rata_rata'     => $jumlah > 0 ? $subtotal / $jumlah : 0,
            'biaya_layanan' => array_sum(array_column($rows, 'biaya_layanan')),
            'ongkir'        => array_sum(array_column($rows, 'ongkir')),
            'total'         => array_sum(array_column($rows, 'total')),
        ];

        return compact('dari', 'sampai', 'rows', 'ringkasan');
    }

    private function namaFile(array $laporan, string $ekstensi): string
    {
        return 'laporan-penjualan-' . $laporan['dari'] . '-sampai-' . $laporan['sampai'] . '.' . $ekstensi;
    }
}
