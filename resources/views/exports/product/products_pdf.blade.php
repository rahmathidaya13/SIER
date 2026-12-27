<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Data Produk</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #222;
        }

        h2 {
            margin-bottom: 4px;
        }

        .meta {
            font-size: 9px;
            color: #555;
            margin-bottom: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #ccc;
            padding: 5px 6px;
            vertical-align: top;
        }

        th {
            background-color: #f0f2f5;
            font-weight: bold;
            text-align: left;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }
    </style>
</head>

<body>
    <h2>Laporan Daftar Produk</h2>
    <div class="meta">
        Dicetak pada: {{ now()->format('d/m/Y H:i') }} |
        Halaman: {{ $products->currentPage() }} |
        Menampilkan {{ $products->firstItem() ?? 0 }} - {{ $products->lastItem() ?? 0 }} dari {{ $products->total() }}
        data
    </div>
    <table>
        <thead>
            <tr>
                <th class="text-center" style="width: 4%;">No</th>
                <th style="width: 10%;">Kode</th>
                <th style="width: 24%;">Nama Produk</th>
                <th style="width: 12%;">Kategori</th>
                <th class="text-center" style="width: 8%;">Kondisi</th>
                <th class="text-right" style="width: 12%;">Harga Dasar</th>
                <th class="text-right" style="width: 12%;">Harga Diskon</th>
                <th class="text-center" style="width: 8%;">Status</th>
                <th style="width: 10%;">Dibuat Oleh</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($products as $index => $item)
                <tr>
                    <td class="text-center">{{ ($products->firstItem() ?? 1) + $index }}</td>
                    <td>{{ $item->code ?? '-' }}</td>
                    <td>{{ $item->product_name ?? '-' }}</td>
                    <td>{{ $item->category ?? '-' }}</td>
                    <td class="text-center">{{ $item->condition ?? '-' }}</td>
                    <td class="text-right">
                        {{ $item->base_price ? 'Rp ' . number_format($item->base_price, 0, ',', '.') : '-' }}
                    </td>
                    <td class="text-right">
                        {{ $item->discount_price > 0 ? 'Rp ' . number_format($item->discount_price, 0, ',', '.') : '-' }}
                    </td>
                    <td class="text-center">{{ $item->status ?? 'Draft' }}</td>
                    <td>{{ $item->creator_name ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-center">Tidak ada data produk.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>

</html>
