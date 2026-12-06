<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Layanan</title>
    <link rel="stylesheet" href="{{ public_path('css/pdf.css') }}">
</head>
<body>
    <h2>LAPORAN DATA LAYANAN</h2>
    <div class="subtitle">Londre Profesional &middot; Tanggal Cetak: {{ date('d-m-Y') }}</div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Gambar</th>
                <th>Nama Layanan</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Satuan</th>
                <th>Estimasi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($layanans as $l)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>
                        @if ($l->gambar && file_exists(public_path($l->gambar)))
                            <img src="{{ public_path($l->gambar) }}" alt="" width="70">
                        @else
                            -
                        @endif
                    </td>
                    <td>{{ $l->nama_layanan }}</td>
                    <td>{{ $l->kategori }}</td>
                    <td>Rp {{ number_format($l->harga, 0, ',', '.') }}</td>
                    <td>{{ $l->satuan }}</td>
                    <td>{{ $l->estimasi }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <p class="total">Total layanan: {{ $layanans->count() }}</p>
</body>
</html>
