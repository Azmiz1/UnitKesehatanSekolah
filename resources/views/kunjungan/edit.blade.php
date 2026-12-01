@extends('layouts.app')
@section('title', 'Ubah Kunjungan')
@push('styles')
    <link href="{{ asset('css/edit.css') }}" rel="stylesheet">
@endpush

@section('content')
<form action="{{ route('kunjungan.update', $kunjungan) }}" method="POST" class="form-card">
    @csrf
    @method('PUT')

    <label class="field-label">Siswa</label>
    <select name="siswa_id" class="form-input" required>
        <option value="">-- Pilih Siswa --</option>
        @foreach ($siswa as $s)
            <option value="{{ $s->id }}" @selected(old('siswa_id', $kunjungan->siswa_id) == $s->id)>{{ $s->nama }} ({{ $s->kelas }} {{ $s->jurusan }})</option>
        @endforeach
    </select>

    <label class="field-label">Tanggal Kunjungan</label>
    <input type="date" name="tanggal_kunjungan" value="{{ old('tanggal_kunjungan', $kunjungan->tanggal_kunjungan?->format('Y-m-d')) }}" class="form-input" required>

    <label class="field-label">Keluhan</label>
    <textarea name="keluhan" class="form-input" required>{{ old('keluhan', $kunjungan->keluhan) }}</textarea>

    <label class="field-label">Obat</label>
    <select name="obat_id" class="form-input" required>
        <option value="">-- Pilih Obat --</option>
        @foreach ($obat as $o)
            <option value="{{ $o->id }}" @selected(old('obat_id', $kunjungan->obat_id) == $o->id)>{{ $o->nama_obat }} (stok: {{ $o->jumlah_stok }} {{ $o->satuan }})</option>
        @endforeach
    </select>

    <label class="field-label">Jumlah Obat</label>
    <input type="number" name="jumlah_obat" min="1" value="{{ old('jumlah_obat', $kunjungan->jumlah_obat) }}" class="form-input" required>

    <div class="form-actions">
        <button class="button button-primary">Update</button>
        <a href="{{ route('kunjungan.index') }}" class="button button-secondary">Batal</a>
    </div>
</form>
@endsection
