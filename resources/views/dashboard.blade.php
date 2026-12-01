@extends('layouts.app')
@section('title', 'Dashboard')
@push('styles')
    <link href="{{ asset('css/dashboard.css') }}" rel="stylesheet">
@endpush

@section('content')
<div class="dashboard-grid">
    <div class="stat-card"><div class="stat-label">Data Siswa</div><div class="stat-value">{{ $jumlahSiswa }}</div></div>
    <div class="stat-card"><div class="stat-label">Data Obat</div><div class="stat-value">{{ $jumlahObat }}</div></div>
    <div class="stat-card"><div class="stat-label">Total Kunjungan</div><div class="stat-value">{{ $jumlahKunjungan }}</div></div>
    <div class="stat-card"><div class="stat-label">Kunjungan Hari Ini</div><div class="stat-value">{{ $kunjunganHariIni }}</div></div>
</div>

<section class="panel">
    <h2 class="panel-title">Kunjungan Terbaru</h2>
    <div class="table-wrap">
        <table class="data-table">
            <thead><tr><th>Tanggal</th><th>Siswa</th><th>Kelas</th><th>Keluhan</th><th>Obat</th></tr></thead>
            <tbody>
                @forelse($kunjunganTerbaru as $item)
                    <tr>
                        <td>{{ $item->tanggal_kunjungan->format('d-m-Y') }}</td>
                        <td>{{ $item->siswa->nama }}</td>
                        <td>{{ $item->siswa->kelas }}</td>
                        <td>{{ $item->keluhan }}</td>
                        <td>{{ $item->obat->nama_obat }} ({{ $item->jumlah_obat }} {{ $item->obat->satuan }})</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="empty-state">Belum ada kunjungan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
