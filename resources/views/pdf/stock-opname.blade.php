<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Stock Opname - Batch {{ $batchId }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            margin: 10px 20px;
        }
        h2 {
            text-align: center;
            margin-bottom: 5px;
        }
        p {
            margin: 2px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 12px;
        }
        th, td {
            border: 1px solid #444;
            padding: 5px 8px;
            text-align: center;
        }
        th {
            background-color: #f0f0f0;
        }
        td.text-left {
            text-align: left;
        }
        .footer {
            position: fixed;
            bottom: 0px;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 10px;
            color: #777;
        }
    </style>
</head>
<body>

    <h2>LAPORAN STOCK OPNAME</h2>
    <p><strong>Batch ID:</strong> OP_{{ $batchId }}</p>
    <p><strong>Tanggal Cetak:</strong> {{ now()->setTimezone('Asia/Jakarta')->format('d M Y H:i') }}</p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Barang</th>
                <th>Stock Sistem</th>
                <th>Stock Fisik</th>
                <th>Selisih</th>
                <th>Satuan</th>
                <th>Kategori</th>
                <th>Lokasi</th>
                <th>Keterangan</th>
                <th>Petugas</th>
                <th>Waktu</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($opnames as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td class="text-left">{{ $item->item->name ?? '-' }}</td>
                    <td>{{ $item->stock_sistem }}</td>
                    <td>{{ $item->stock_fisik }}</td>
                    <td>{{ $item->selisih }}</td>
                    <td>{{ $item->unit }}</td>
                    <td>{{ $item->kategori }}</td>
                    <td>{{ $item->lokasi }}</td>
                    <td>{{ $item->keterangan ?? '-' }}</td>
                    <td>{{ $item->user->name ?? '-' }}</td>
                    <td>{{ $item->created_at->setTimezone('Asia/Jakarta')->format('d M Y H:i') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Dicetak Pada  | {{ now()->setTimezone('Asia/Makassar')->format('d-m-Y H:i') }}
    </div>

</body>
</html>
