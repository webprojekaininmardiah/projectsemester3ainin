@extends('admin.layout')
@section('title', 'Tambah Profil')

@section('content')
<h4 class="fw-normal mb-3">Tambah Profil Perusahaan</h4>
<form action="{{ route('admin.profil.store') }}" method="POST" class="col-md-7">
    @csrf
    <div class="mb-3">
        <label class="form-label">Nama Perusahaan</label>
        <input type="text" name="nama_perusahaan" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Deskripsi</label>
        <textarea name="deskripsi" class="form-control" rows="3" required></textarea>
    </div>
    <div class="mb-3">
        <label class="form-label">Alamat</label>
        <input type="text" name="alamat" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Telepon / WhatsApp</label>
        <input type="text" name="telepon" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Jam Buka</label>
        <input type="text" name="jam_buka" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-info text-dark fw-semibold">Simpan</button>
    <a href="{{ route('admin.profil.index') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection
