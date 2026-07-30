<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Stok Barang</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        h2 { text-align: center; color: #1a237e; }
        p { text-align: center; color: #666; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background-color: #1a237e; color: white; padding: 8px; text-align: left; }
        td { padding: 7px; border-bottom: 1px solid #ddd; }
        tr:nth-child(even) { background-color: #f5f5f5; }
        .total { font-weight: bold; background-color: #e8eaf6; }
        .footer { text-align: right; margin-top: 20px; font-size: 11px; color: #666; }
    </style>
</head>
<body>

    <h2>LAPORAN STOK BARANG</h2>
    <p>Dicetak pada: {{ date('d F Y H:i') }}</p>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Kode</th>
                <th>Nama Barang</th>
                <th>Kategori</th>
                <th>Stok</th>
                <th>Harga Satuan</th>
                <th>Total Nilai</th>
            </tr>
        </thead>
        <tbody>
            @foreach($barangs as $index => $b)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $b->kode_barang }}</td>
                    <td>{{ $b->nama }}</td>
                    <td>{{ $b->kategori->nama ?? '-' }}</td>
                    <td>{{ $b->stok }}</td>
                    <td>Rp {{ number_format($b->harga, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($b->stok * $b->harga, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr class="total">
                <td colspan="4">Total</td>
                <td>{{ $barangs->sum('stok') }}</td>
                <td>-</td>
                <td>Rp {{ number_format($barangs->sum(fn($b) => $b->stok * $b->harga), 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>

    <div class="footer">
        Sistem Inventaris &copy; {{ date('Y') }}
    </div>

</body>
</html>