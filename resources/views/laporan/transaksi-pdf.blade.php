<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Transaksi</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        h2 { text-align: center; color: #1a237e; }
        p { text-align: center; color: #666; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background-color: #1a237e; color: white; padding: 8px; text-align: left; }
        td { padding: 7px; border-bottom: 1px solid #ddd; }
        tr:nth-child(even) { background-color: #f5f5f5; }
        .masuk { color: #2e7d32; font-weight: bold; }
        .keluar { color: #c62828; font-weight: bold; }
        .footer { text-align: right; margin-top: 20px; font-size: 11px; color: #666; }
    </style>
</head>
<body>

    <h2>LAPORAN TRANSAKSI</h2>
    <p>Dicetak pada: {{ date('d F Y H:i') }}</p>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Tanggal</th>
                <th>Nama Barang</th>
                <th>Supplier</th>
                <th>Tipe</th>
                <th>Jumlah</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transaksis as $index => $t)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $t->tanggal }}</td>
                    <td>{{ $t->barang->nama ?? '-' }}</td>
                    <td>{{ $t->supplier->nama ?? '-' }}</td>
                    <td class="{{ $t->tipe }}">{{ ucfirst($t->tipe) }}</td>
                    <td>{{ $t->jumlah }}</td>
                    <td>{{ $t->keterangan ?? '-' }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr style="font-weight:bold; background:#e8eaf6">
                <td colspan="5">Total Transaksi</td>
                <td>{{ $transaksis->count() }}</td>
                <td>-</td>
            </tr>
        </tfoot>
    </table>

    <div class="footer">
        Sistem Inventaris &copy; {{ date('Y') }}
    </div>

</body>
</html>