@extends('layouts.app')
@section('title', 'Tambah Kunjungan')
@push('styles')
    <link href="{{ asset('css/create.css') }}" rel="stylesheet">
@endpush

@section('content')
<form action="{{ route('kunjungan.store') }}" method="POST" class="form-card">
    @csrf

    <label class="field-label">Siswa</label>
    <select name="siswa_id" class="form-input" required>
        <option value="">-- Pilih Siswa --</option>
        @foreach ($siswa as $s)
            <option value="{{ $s->id }}" @selected(old('siswa_id') == $s->id)>{{ $s->nama }} ({{ $s->kelas }} {{ $s->jurusan }})</option>
        @endforeach
    </select>

    <label class="field-label">Tanggal Kunjungan</label>
    <input type="date" name="tanggal_kunjungan" value="{{ old('tanggal_kunjungan', date('Y-m-d')) }}" class="form-input" required>

    <label class="field-label">Keluhan</label>
    <textarea name="keluhan" class="form-input" required>{{ old('keluhan') }}</textarea>

    <label class="field-label">Obat</label>
    <select name="obat_id" class="form-input" required>
        <option value="">-- Pilih Obat --</option>
        @foreach ($obat as $o)
            <option value="{{ $o->id }}" @selected(old('obat_id') == $o->id)>{{ $o->nama_obat }} (stok: {{ $o->jumlah_stok }} {{ $o->satuan }})</option>
        @endforeach
    </select>

    <label class="field-label">Jumlah Obat</label>
    <input type="number" name="jumlah_obat" min="1" value="{{ old('jumlah_obat') }}" class="form-input" required>

    <div class="form-actions">
        <button class="button button-primary">Simpan</button>
        <a href="{{ route('kunjungan.index') }}" class="button button-secondary">Batal</a>
    </div>
</form>
@endsection
