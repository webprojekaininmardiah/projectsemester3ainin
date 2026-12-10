<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Layanan - Woodley Wash</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        h2, p { text-align: center; margin: 0; }
        p { margin-bottom: 15px; color: #555; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #333; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <h2>LAPORAN DATA LAYANAN WOODLEY WASH</h2>
    <p>Jl. Raya Cipondoh No. 88, Tangerang | Telp: 0812-3456-7890</p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Layanan</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Estimasi</th>
                <th>Deskripsi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($layanans as $no => $item)
            <tr>
                <td>{{ $no + 1 }}</td>
                <td>{{ $item->nama_layanan }}</td>
                <td>{{ $item->kategori }}</td>
                <td>Rp {{ number_format($item->harga, 0, ',', '.') }} / {{ $item->satuan }}</td>
                <td>{{ $item->estimasi_waktu }}</td>
                <td>{{ $item->deskripsi }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
