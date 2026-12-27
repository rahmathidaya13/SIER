<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Style\Border;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Illuminate\Pagination\LengthAwarePaginator;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ProductsExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    protected int $rowNumber = 0;

    public function __construct(
        protected LengthAwarePaginator $products
    ) {
        $this->rowNumber = ($products->currentPage() - 1) * $products->perPage();
    }
    public function collection(): Collection
    {
        return $this->products->getCollection();
    }
    public function headings(): array
    {
        return [
            'No',
            'Kode Produk',
            'Nama Produk',
            'Kategori',
            'Kondisi',
            'Sumber',
            'Tipe Item',
            'Ketersediaan',
            'Qty',
            'Harga Dasar',
            'Diskon (%)',
            'Harga Diskon',
            'Tipe Harga',
            'Status',
            'Berlaku Mulai',
            'Berlaku Sampai',
            'Dibuat Oleh',
            'Role Pembuat',
            'Tanggal Dibuat',
        ];
    }
    public function map($row): array
    {
        $this->rowNumber++;

        $availabilityMap = [
            'in_stock' => 'Tersedia',
            'out_of_stock' => 'Habis',
            'pre_order' => 'Pre-Order',
        ];
        $roleMap = [
            'developer' => 'Tim Pengembang',
            'super_admin' => 'Head Office',
            'supervisor' => 'Supervisor',
            'admin' => 'Admin',
            'sales' => 'Sales',
            'teknisi' => 'Teknisi',
        ];
        return [
            $this->rowNumber,
            $row->code ?? '-',
            $row->product_name ?? '-',
            ucwords(str_replace('-', ' ', $row->category)) ?? '-',
            $row->condition ?? '-',
            $row->source ?? '-',
            $row->type_item ?? '-',
            $availabilityMap[$row->availability] ?? '-',
            $row->quantity ?? 0,
            number_format($row->base_price, 2, ',', '.'),
            $row->discount_percentage ?? 0,
            number_format($row->discount_price, 2, ',', '.'),
            $row->price_type ?? '-',
            $row->status ?? '-',
            $row->valid_from ?? '-',
            $row->valid_until ?? '-',
            ucwords($row->creator_name) ?? '-',
            ucwords($roleMap[$row->creator_role_name] ?? '-') ?? '-',
            $row->created_at ? \Carbon\Carbon::parse($row->created_at)->format('d/m/Y H:i') : '-',
        ];
    }
    public function styles(Worksheet $sheet)
    {
        $lastRow = $sheet->getHighestRow();

        // 1. Styling header tabel (baris 1)
        $sheet->getStyle('A1:S1')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['argb' => 'FFFFFFFF'], // Putih
                'size' => 11,
                'name' => 'Calibri',
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['argb' => 'FF1E3A5F'], // Biru Navy elegan
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['argb' => 'FF1E3A5F'],
                ],
            ],
        ]);

        // Tambah tinggi baris header agar teks lebih lega
        $sheet->getRowDimension(1)->setRowHeight(28);

        // 2. Styling isi tabel (jika ada data di baris 2 ke atas)
        if ($lastRow >= 2) {
            $sheet->getStyle("A2:S{$lastRow}")->applyFromArray([
                'font' => [
                    'size' => 11,
                    'name' => 'Calibri',
                    'color' => ['argb' => 'FF1F2937'], // Hitam keabu-abuan (lebih nyaman dibaca)
                ],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical' => Alignment::VERTICAL_CENTER,
                ],
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => ['argb' => 'FFD1D5DB'], // Border abu-abu halus
                    ],
                ],
            ]);

            // Khusus kolom C (baris 2 sampai akhir) rata kiri + sedikit jarak dari garis border
            $sheet->getStyle("C2:C{$lastRow}")->applyFromArray([
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_LEFT,
                    'vertical' => Alignment::VERTICAL_CENTER,
                    'indent' => 1,
                ],
            ]);

            // Zebra striping lembut untuk baris genap/ganjil
            for ($row = 2; $row <= $lastRow; $row++) {
                $sheet->getRowDimension($row)->setRowHeight(22);

                if ($row % 2 === 1) {
                    $sheet->getStyle("A{$row}:S{$row}")->applyFromArray([
                        'fill' => [
                            'fillType' => Fill::FILL_SOLID,
                            'startColor' => ['argb' => 'FFF4F7FA'], // Abu-abu kebiruan sangat muda
                        ],
                    ]);
                }
            }
        }

        // Auto resize semua kolom A sampai S
        foreach (range('A', 'S') as $columnID) {
            $sheet->getColumnDimension($columnID)->setAutoSize(true);
        }
    }
}
