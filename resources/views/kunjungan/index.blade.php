@extends('layouts.app')
@section('title', 'Data Kunjungan')
@push('styles')
    <link href="{{ asset('css/index.css') }}" rel="stylesheet">
@endpush

@section('content')
<div class="page-toolbar">
    <div class="search-form">
    <a href="{{ route('kunjungan.create') }}" class="button button-primary">Tambah Kunjungan</a>
        <a href="{{ route('kunjungan.export-pdf', ['cari' => request('cari'), 'tanggal' => request('tanggal')]) }}" class="button button-danger">Export PDF</a>
        <a href="{{ route('kunjungan.export-excel', ['cari' => request('cari'), 'tanggal' => request('tanggal')]) }}" class="button button-secondary">Export Excel</a>
    </div>

    <form class="search-form">
        <input type="text" name="cari" value="{{ request('cari') }}" class="search-input" placeholder="Nama siswa">
        <input type="date" name="tanggal" value="{{ request('tanggal') }}" class="search-input">
        <button class="button button-outline">Cari</button>
        <a href="{{ route('kunjungan.index') }}" class="button button-outline-secondary">Reset</a>
    </form>
</div>

<div class="table-wrap">
    <table class="data-table">
        <thead><tr><th>Tanggal</th><th>Siswa</th><th>Kelas</th><th>Keluhan</th><th>Obat</th><th>Jumlah Obat</th><th>Aksi</th></tr></thead>
        <tbody>
            @forelse ($kunjungan as $item)
                <tr>
                    <td class="text-nowrap">{{ $item->tanggal_kunjungan->format('d-m-Y') }}</td>
                    <td>{{ $item->siswa->nama }}</td>
                    <td>{{ $item->siswa->kelas }}</td>
                    <td>{{ $item->keluhan }}</td>
                    <td>{{ $item->obat->nama_obat }}</td>
                    <td>{{ $item->jumlah_obat }} {{ $item->obat->satuan }}</td>
                    <td class="text-nowrap">
                        <a href="{{ route('kunjungan.edit', $item) }}" class="button button-warning button-small">Ubah</a>
                        <form action="{{ route('kunjungan.destroy', $item) }}" method="POST" class="inline-form" onsubmit="return confirm('Hapus data ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="button button-danger button-small">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="empty-state">Belum ada data.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
