@extends('layouts.app')
@section('title', 'Tambah Obat')
@push('styles')
    <link href="{{ asset('css/create.css') }}" rel="stylesheet">
@endpush

@section('content')
<form action="{{ route('obat.store') }}" method="POST" class="form-card">
    @csrf

    <label class="field-label">Nama Obat</label>
    <input type="text" name="nama_obat" value="{{ old('nama_obat') }}" class="form-input" required>

    <label class="field-label">Kategori</label>
    <input type="text" name="kategori" value="{{ old('kategori') }}" class="form-input" required>

    <label class="field-label">Jumlah Stok</label>
    <input type="number" name="jumlah_stok" min="0" value="{{ old('jumlah_stok') }}" class="form-input" required>

    <label class="field-label">Satuan</label>
    <input type="text" name="satuan" value="{{ old('satuan') }}" class="form-input" required>

    <label class="field-label">Tanggal Kadaluarsa</label>
    <input type="date" name="tanggal_kadaluarsa" value="{{ old('tanggal_kadaluarsa') }}" class="form-input">

    <div class="form-actions">
        <button class="button button-primary">Simpan</button>
        <a href="{{ route('obat.index') }}" class="button button-secondary">Batal</a>
    </div>
</form>
@endsection
