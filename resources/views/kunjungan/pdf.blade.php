<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Data Kunjungan</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #1f2937; }
        h1 { margin: 0 0 4px; font-size: 18px; text-align: center; }
        .subtitle { margin-bottom: 16px; text-align: center; color: #4b5563; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #9ca3af; padding: 6px; text-align: left; }
        th { background: #ede9fe; color: #5b21b6; }
        .empty { text-align: center; padding: 18px; }
    </style>
</head>
<body>
    <h1>Laporan Data Kunjungan</h1>
    <div class="subtitle">Unit Kesehatan Sekolah - Dicetak {{ now()->format('d-m-Y H:i') }}</div>
    <table>
        <thead>
            <tr>
                <th>Tanggal</th><th>Siswa</th><th>Kelas</th><th>Keluhan</th><th>Obat</th><th>Jumlah Obat</th><th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($kunjungan as $index => $item)
                <tr>
                    <td>{{ $item->tanggal_kunjungan->format('d-m-Y') }}</td>
                    <td>{{ $item->siswa->nama }}</td>
                    <td>{{ $item->siswa->kelas }}</td>
                    <td>{{ $item->keluhan }}</td>
                    <td>{{ $item->obat->nama_obat }}</td>
                    <td>{{ $item->jumlah }} {{ $item->obat->satuan }}</td>
                    <td>{{ $item->keluhan ?? '-' }}</td>
                </tr>
            @empty
                <tr><td colspan="8" class="empty">Tidak ada data kunjungan.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
