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
        .align-middle {
            vertical-align: middle;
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
                <th class="text-center" style="width: 10%;">Tipe Item</th>
                <th class="text-center" style="width: 8%;">Ketersediaan</th>
                <th class="text-center" style="width: 4%;">Qty</th>
                <th class="text-center" style="width: 20%;">Harga Dasar</th>
                <th class="text-center" style="width: 4%;">Diskon</th>
                <th class="text-center" style="width: 12%;">Harga Diskon</th>
                <th class="text-center" style="width: 8%;">Berlaku Mulai</th>
                <th class="text-center" style="width: 8%;">Berlaku Sampai</th>
                <th class="text-center" style="width: 10%;">Dibuat Oleh</th>
                <th class="text-center" style="width: 10%;">Role Pembuat</th>
                <th class="text-center" style="width: 10%;">Tanggal Dibuat</th>
            </tr>
        </thead>
        <tbody>
                @php
                    $roleName = [
                        'developer' => 'Tim Pengembang',
                        'super_admin' => 'Head Office',
                        'supervisor' => 'Supervisor',
                        'admin' => 'Admin',
                        'sales' => 'Sales',
                        'teknisi' => 'Teknisi',
                    ];
                    $availability = [
                        'in_stock' => 'Ada',
                        'out_of_stock' => 'Habis',
                        'pre_order' => 'Pre Order',
                    ];
                    $condition = [
                        'new' => 'Baru',
                        'used' => 'Bekas',
                        'refurbished' => 'Refurbished',
                        'damaged' => 'Rusak',
                        'discontinued' => 'Tidak Diproduksi Lagi',
                    ];
                @endphp
            @forelse ($products as $index => $item)
                <tr>
                    <td class="text-center align-middle">{{ ($products->firstItem() ?? 1) + $index }}</td>
                    <td class="align-middle">{{ $item->code ?? '-' }}</td>
                    <td class="align-middle">{{ $item->product_name ?? '-' }}</td>
                    <td class="align-middle">{{ ucwords(str_replace('-', ' ', $item->category)) ?? '-' }}</td>
                    <td class="text-center align-middle">{{ $condition[$item->condition] ?? '-' }}</td>
                    <td class="text-center align-middle">{{ $item->item_type ?? '-' }}</td>
                    <td class="text-center align-middle">{{ $availability[$item->availability] ?? '-' }}</td>
                    <td class="text-center align-middle">{{ $item->quantity ?? '-' }}</td>
                    <td class="text-right align-middle">
                        {{ $item->base_price ? 'Rp ' . number_format($item->base_price, 0, ',', '.') : '-' }}
                    </td>
                    <td class="text-right align-middle">
                        {{ $item->discount_percentage > 0 ? $item->discount_percentage . '%' : '-' }}
                    </td>
                    <td class="text-right align-middle">
                        {{ $item->discount_price > 0 ? 'Rp ' . number_format($item->discount_price, 0, ',', '.') : '-' }}
                    </td>
                    <td class="text-center align-middle">
                        {{ $item->valid_from ?? '-' }}
                    </td>
                    <td class="text-center align-middle">
                        {{ $item->valid_until ?? '-' }}
                    </td>

                    <td class="text-center align-middle">{{ ucwords($item->creator_name) ?? '-' }}</td>
                    <td class="text-center align-middle">{{ $roleName[$item->creator_role_name] ?? '-' }}</td>
                    <td class="text-center align-middle">
                        {{ $item->created_at ? \Carbon\Carbon::parse($item->created_at)->format('d/m/Y H:i') : '-' }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="16" class="text-center">Tidak ada data produk.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>

</html>
