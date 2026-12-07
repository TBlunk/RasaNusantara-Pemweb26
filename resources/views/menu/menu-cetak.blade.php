<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Menu Kuliner</title>
    <style>
        body {
            font-family: sans-serif;
        }
        .table-data {
            border-collapse: collapse;
            width: 100%;
        }
        .table-data tr th,
        .table-data tr td {
            border: 1px solid black;
            font-size: 11pt;
            padding: 8px 12px;
            text-align: center;
        }
        .table-data tr th {
            background-color: #b71c1c;
            color: white;
        }
        .table-data tr:nth-child(even) {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>
    <h3>Data Menu Kuliner - Rasa Nusantara</h3>
    <table class="table-data">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Hidangan</th>
                <th>Mitra</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($menu as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->nama_hidangan }}</td>
                    <td>{{ $item->mitra->nama_usaha }}</td>
                    <td>{{ $item->kategori->nama_kategori }}</td>
                    <td>Rp. {{ number_format($item->harga, 0, ',', '.') }}</td>
                    <td>{{ ucfirst($item->status) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" align="center">
                        Tidak ada data
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
