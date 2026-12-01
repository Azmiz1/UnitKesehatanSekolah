@extends('layouts.app')
@section('title', 'Ubah Obat')
@push('styles')
    <link href="{{ asset('css/edit.css') }}" rel="stylesheet">
@endpush

@section('content')
<form action="{{ route('obat.update', $obat) }}" method="POST" class="form-card">
    @csrf
    @method('PUT')

    <label class="field-label">Nama Obat</label>
    <input type="text" name="nama_obat" value="{{ old('nama_obat', $obat->nama_obat) }}" class="form-input" required>

    <label class="field-label">Kategori</label>
    <input type="text" name="kategori" value="{{ old('kategori', $obat->kategori) }}" class="form-input" required>

    <label class="field-label">Jumlah Stok</label>
    <input type="number" name="jumlah_stok" min="0" value="{{ old('jumlah_stok', $obat->jumlah_stok) }}" class="form-input" required>

    <label class="field-label">Satuan</label>
    <input type="text" name="satuan" value="{{ old('satuan', $obat->satuan) }}" class="form-input" required>

    <label class="field-label">Tanggal Kadaluarsa</label>
    <input type="date" name="tanggal_kadaluarsa" value="{{ old('tanggal_kadaluarsa', $obat->tanggal_kadaluarsa?->format('Y-m-d')) }}" class="form-input">

    <div class="form-actions">
        <button class="button button-primary">Update</button>
        <a href="{{ route('obat.index') }}" class="button button-secondary">Batal</a>
    </div>
</form>
@endsection
