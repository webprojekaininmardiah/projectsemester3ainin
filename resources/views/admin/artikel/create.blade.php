@extends('admin.layout')
@section('title', 'Tambah Artikel')

@section('content')
<h4 class="fw-normal mb-3">Tambah Artikel / Berita</h4>
<form action="{{ route('admin.artikel.store') }}" method="POST" enctype="multipart/form-data" class="col-md-7">
    @csrf
    <div class="mb-3">
        <label class="form-label">Judul Artikel</label>
        <input type="text" name="judul" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Isi Artikel</label>
        <textarea name="isi" class="form-control" rows="4" required></textarea>
    </div>
    <div class="mb-3">
        <label class="form-label">Gambar (Opsional)</label>
        <input type="file" name="gambar" class="form-control">
    </div>
    <button type="submit" class="btn btn-info text-dark fw-semibold">Simpan</button>
    <a href="{{ route('admin.artikel.index') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection
