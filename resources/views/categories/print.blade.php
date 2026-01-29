<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Kategori - {{ $category->nama }}</title>
    <style>
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 11px;
            color: #333;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #444;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .info-table {
            width: 100%;
            margin-bottom: 20px;
        }
        .info-table td {
            border: none;
            padding: 2px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th {
            background-color: #f2f2f2;
            text-align: center;
            font-weight: bold;
        }
        table, th, td {
            border: 1px solid #999;
        }
        th, td {
            padding: 8px 5px;
        }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .fw-bold { font-weight: bold; }
        
        footer {
            position: fixed;
            bottom: -30px;
            left: 0;
            right: 0;
            font-size: 9px;
            text-align: right;
            border-top: 1px solid #ccc;
            padding-top: 5px;
        }
    </style>
</head>
<body>

    <div class="header">
        <h2 style="margin-bottom: 5px;">LAPORAN DATA ITEM PER KATEGORI</h2>
        <span style="text-transform: uppercase;">Sistem Manajemen Inventori</span>
    </div>

    <table class="info-table">
        <tr>
            <td width="15%"><strong>Kode Kategori</strong></td>
            <td width="2%">:</td>
            <td width="33%">{{ $category->kode }}</td>
            <td width="15%"><strong>Jumlah Item</strong></td>
            <td width="2%">:</td>
            <td width="33%">{{ $items->count() }} Produk</td>
        </tr>
        <tr>
            <td><strong>Nama Kategori</strong></td>
            <td>:</td>
            <td>{{ $category->nama }}</td>
            <td><strong>Dicetak Oleh</strong></td>
            <td>:</td>
            <td>Sistem Admin</td>
        </tr>
    </table>

    <table>
        <thead>
            <tr>
                <th width="30px">No</th>
                <th width="80px">Kode Item</th>
                <th>Nama Item</th>
                <th>Supplier</th>
                <th width="80px">Harga Beli</th>
                <th width="40px">Laba</th>
                <th width="90px">Harga Jual</th>
            </tr>
        </thead>
        <tbody>
            @php 
                $grandTotalBeli = 0; 
                $grandTotalJual = 0;
            @endphp
            @forelse ($items as $index => $item)
                @php 
                    $hargaJual = $item->harga_beli + ($item->harga_beli * $item->laba / 100);
                    $grandTotalBeli += $item->harga_beli;
                    $grandTotalJual += $hargaJual;
                @endphp
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="text-center">{{ $item->kode }}</td>
                    <td>{{ $item->nama }}</td>
                    <td>{{ $item->supplier }}</td>
                    <td class="text-right">Rp {{ number_format($item->harga_beli, 0, ',', '.') }}</td>
                    <td class="text-center">{{ $item->laba }}%</td>
                    <td class="text-right fw-bold">Rp {{ number_format($hargaJual, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center py-4">Tidak ada item pada kategori ini</td>
                </tr>
            @endforelse
        </tbody>
        @if($items->count() > 0)
        <tfoot>
            <tr style="background-color: #eee;">
                <td colspan="4" class="text-right fw-bold">TOTAL NILAI ASET</td>
                <td class="text-right fw-bold">Rp {{ number_format($grandTotalBeli, 0, ',', '.') }}</td>
                <td></td>
                <td class="text-right fw-bold">Rp {{ number_format($grandTotalJual, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
        @endif
    </table>

    <footer>
        Dicetak pada: {{ $printedAt }} | Halaman 1
    </footer>

</body>
</html>