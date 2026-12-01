<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

// Isi file Excel: judul kolom, satu baris per pesanan, lalu baris TOTAL
class LaporanPenjualanExport implements FromArray, WithHeadings, ShouldAutoSize, WithStyles, WithColumnFormatting, WithTitle
{
    // Constructor: data dikirim dari controller
    public function __construct(
        private array $rows,
        private array $ringkasan,
    ) {
    }

    public function title(): string
    {
        return 'Laporan Penjualan';
    }

    public function headings(): array
    {
        return [
            'No', 'No. Pesanan', 'Tanggal', 'Pelanggan', 'Pengambilan', 'Pembayaran',
            'Status', 'Subtotal Menu', 'Biaya Layanan', 'Ongkir', 'Total',
        ];
    }

    public function array(): array
    {
        $data = array_map(fn ($baris) => array_values($baris), $this->rows);

        // Baris terakhir: jumlah seluruh kolom angka
        $data[] = [
            '', '', '', '', '', '', 'TOTAL',
            $this->ringkasan['subtotal'],
            $this->ringkasan['biaya_layanan'],
            $this->ringkasan['ongkir'],
            $this->ringkasan['total'],
        ];

        return $data;
    }

    // Judul kolom dan baris TOTAL dicetak tebal
    public function styles(Worksheet $sheet): array
    {
        $barisTotal = count($this->rows) + 2;

        return [
            1           => ['font' => ['bold' => true]],
            $barisTotal => ['font' => ['bold' => true]],
        ];
    }

    // Kolom angka diberi pemisah ribuan, tetap berupa angka sehingga bisa dijumlah di Excel
    public function columnFormats(): array
    {
        return [
            'H' => '#,##0',
            'I' => '#,##0',
            'J' => '#,##0',
            'K' => '#,##0',
        ];
    }
}
