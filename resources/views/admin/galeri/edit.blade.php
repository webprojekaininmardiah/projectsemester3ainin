@extends('admin.layout')
@section('title', 'Edit Galeri')

@section('content')
<h4 class="fw-normal mb-3">Edit Foto Galeri</h4>
<form action="{{ route('admin.galeri.update', $galeri->id) }}" method="POST" enctype="multipart/form-data" class="col-md-6">
    @csrf @method('PUT')
    <div class="mb-3">
        <label class="form-label">Judul Foto</label>
        <input type="text" name="judul" class="form-control" value="{{ $galeri->judul }}" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Gambar Baru (Kosongkan jika tidak diganti)</label>
        <input type="file" name="gambar" class="form-control">
    </div>
    <button type="submit" class="btn btn-info text-dark fw-semibold">Update</button>
    <a href="{{ route('admin.galeri.index') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection
