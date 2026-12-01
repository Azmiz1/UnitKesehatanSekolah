@extends('layouts.app')
@section('title', 'Data Obat')
@push('styles')
    <link href="{{ asset('css/index.css') }}" rel="stylesheet">
@endpush

@section('content')
<div class="page-toolbar">
    <a href="{{ route('obat.create') }}" class="button button-primary">Tambah Obat</a>
    <form class="search-form">
        <input type="text" name="cari" value="{{ request('cari') }}" class="search-input" placeholder="Cari nama, kategori, atau satuan">
        <button class="button button-outline">Cari</button>
    </form>
</div>

<div class="table-wrap">
    <table class="data-table">
        <thead><tr><th>Nama Obat</th><th>Kategori</th><th>Jumlah Stok</th><th>Satuan</th><th>Tanggal Kadaluarsa</th><th>Aksi</th></tr></thead>
        <tbody>
            @forelse ($obat as $item)
                <tr>
                    <td>{{ $item->nama_obat }}</td>
                    <td>{{ $item->kategori }}</td>
                    <td>{{ $item->jumlah_stok }}</td>
                    <td>{{ $item->satuan }}</td>
                    <td>{{ $item->tanggal_kadaluarsa?->format('d-m-Y') ?? '-' }}</td>
                    <td class="text-nowrap">
                        <a href="{{ route('obat.edit', $item) }}" class="button button-warning button-small">Ubah</a>
                        <form action="{{ route('obat.destroy', $item) }}" method="POST" class="inline-form" onsubmit="return confirm('Hapus data ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="button button-danger button-small">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="empty-state">Belum ada data.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
