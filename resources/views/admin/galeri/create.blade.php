@extends('admin.layout')
@section('title', 'Tambah Galeri')

@section('content')
<h4 class="fw-normal mb-3">Tambah Foto Galeri</h4>
<form action="{{ route('admin.galeri.store') }}" method="POST" enctype="multipart/form-data" class="col-md-6">
    @csrf
    <div class="mb-3">
        <label class="form-label">Judul Foto</label>
        <input type="text" name="judul" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Pilih Gambar</label>
        <input type="file" name="gambar" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-info text-dark fw-semibold">Simpan</button>
    <a href="{{ route('admin.galeri.index') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection
