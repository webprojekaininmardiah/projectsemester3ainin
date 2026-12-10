@extends('admin.layout')
@section('title', 'Edit Artikel')

@section('content')
<h4 class="fw-normal mb-3">Edit Artikel / Berita</h4>
<form action="{{ route('admin.artikel.update', $artikel->id) }}" method="POST" enctype="multipart/form-data" class="col-md-7">
    @csrf @method('PUT')
    <div class="mb-3">
        <label class="form-label">Judul Artikel</label>
        <input type="text" name="judul" class="form-control" value="{{ $artikel->judul }}" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Isi Artikel</label>
        <textarea name="isi" class="form-control" rows="4" required>{{ $artikel->isi }}</textarea>
    </div>
    <div class="mb-3">
        <label class="form-label">Gambar Baru (Kosongkan jika tidak diganti)</label>
        <input type="file" name="gambar" class="form-control">
    </div>
    <button type="submit" class="btn btn-info text-dark fw-semibold">Update</button>
    <a href="{{ route('admin.artikel.index') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection
