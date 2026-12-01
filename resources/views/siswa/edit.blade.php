@extends('layouts.app')
@section('title', 'Ubah Siswa')
@push('styles')
    <link href="{{ asset('css/edit.css') }}" rel="stylesheet">
@endpush

@section('content')
<form action="{{ route('siswa.update', $siswa) }}" method="POST" class="form-card">
    @csrf
    @method('PUT')

    <label class="field-label">Nama</label>
    <input type="text" name="nama" value="{{ old('nama', $siswa->nama) }}" class="form-input" required>

    <label class="field-label">Kelas</label>
    <input type="text" name="kelas" value="{{ old('kelas', $siswa->kelas) }}" class="form-input" required>

    <label class="field-label">Jurusan</label>
    <input type="text" name="jurusan" value="{{ old('jurusan', $siswa->jurusan) }}" class="form-input" required>

    <label class="field-label">Jenis Kelamin</label>
    <select name="jenis_kelamin" class="form-input" required>
        <option value="">-- Pilih --</option>
        <option value="Laki-laki" @selected(old('jenis_kelamin', $siswa->jenis_kelamin) === 'Laki-laki')>Laki-laki</option>
        <option value="Perempuan" @selected(old('jenis_kelamin', $siswa->jenis_kelamin) === 'Perempuan')>Perempuan</option>
    </select>

    <label class="field-label">Nomor HP</label>
    <input type="text" name="no_hp" value="{{ old('no_hp', $siswa->no_hp) }}" class="form-input">

    <div class="form-actions">
        <button class="button button-primary">Update</button>
        <a href="{{ route('siswa.index') }}" class="button button-secondary">Batal</a>
    </div>
</form>
@endsection
