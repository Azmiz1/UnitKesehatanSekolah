@extends('layouts.app')
@section('title', 'Tambah Siswa')
@push('styles')
    <link href="{{ asset('css/create.css') }}" rel="stylesheet">
@endpush

@section('content')
<form action="{{ route('siswa.store') }}" method="POST" class="form-card">
    @csrf

    <label class="field-label">Nama</label>
    <input type="text" name="nama" value="{{ old('nama') }}" class="form-input" required>

    <label class="field-label">Kelas</label>
    <input type="text" name="kelas" value="{{ old('kelas') }}" class="form-input" required>

    <label class="field-label">Jurusan</label>
    <input type="text" name="jurusan" value="{{ old('jurusan') }}" class="form-input" required>

    <label class="field-label">Jenis Kelamin</label>
    <select name="jenis_kelamin" class="form-input" required>
        <option value="">-- Pilih --</option>
        <option value="Laki-laki" @selected(old('jenis_kelamin') === 'Laki-laki')>Laki-laki</option>
        <option value="Perempuan" @selected(old('jenis_kelamin') === 'Perempuan')>Perempuan</option>
    </select>

    <label class="field-label">Nomor HP</label>
    <input type="text" name="no_hp" value="{{ old('no_hp') }}" class="form-input">

    <div class="form-actions">
        <button class="button button-primary">Simpan</button>
        <a href="{{ route('siswa.index') }}" class="button button-secondary">Batal</a>
    </div>
</form>
@endsection
