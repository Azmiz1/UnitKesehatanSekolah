@extends('layouts.app')
@section('title', 'Data Siswa')
@push('styles')
    <link href="{{ asset('css/index.css') }}" rel="stylesheet">
@endpush

@section('content')
<div class="page-toolbar">
    <a href="{{ route('siswa.create') }}" class="button button-primary">Tambah Siswa</a>
    <form class="search-form">
        <input type="text" name="cari" value="{{ request('cari') }}" class="search-input" placeholder="Cari nama, kelas, atau jurusan">
        <button class="button button-outline">Cari</button>
    </form>
</div>

<div class="table-wrap">
    <table class="data-table">
        <thead><tr><th>Nama</th><th>Kelas</th><th>Jurusan</th><th>Jenis Kelamin</th><th>No. HP</th><th>Aksi</th></tr></thead>
        <tbody>
            @forelse ($siswa as $item)
                <tr>
                    <td>{{ $item->nama }}</td>
                    <td>{{ $item->kelas }}</td>
                    <td>{{ $item->jurusan }}</td>
                    <td>{{ $item->jenis_kelamin }}</td>
                    <td>{{ $item->no_hp ?? '-' }}</td>
                    <td class="text-nowrap">
                        <a href="{{ route('siswa.edit', $item) }}" class="button button-warning button-small">Ubah</a>
                        <form action="{{ route('siswa.destroy', $item) }}" method="POST" class="inline-form" onsubmit="return confirm('Hapus data ini?')">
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
