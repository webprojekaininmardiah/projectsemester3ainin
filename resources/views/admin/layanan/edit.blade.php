@extends('admin.layout')
@section('title', 'Edit Layanan')

@section('content')
<h4 class="fw-normal mb-3">Edit Data Layanan</h4>

<form action="{{ route('admin.layanan.update', $layanan->id) }}" method="POST" enctype="multipart/form-data" class="col-md-7">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label class="form-label">Nama Layanan</label>
        <input type="text" name="nama_layanan" class="form-control" value="{{ $layanan->nama_layanan }}" required>
    </div>
    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Kategori</label>
            <input type="text" name="kategori" class="form-control" value="{{ $layanan->kategori }}" required>
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Estimasi Waktu</label>
            <input type="text" name="estimasi_waktu" class="form-control" value="{{ $layanan->estimasi_waktu }}" required>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Harga</label>
            <input type="number" name="harga" class="form-control" value="{{ $layanan->harga }}" required>
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Satuan</label>
            <input type="text" name="satuan" class="form-control" value="{{ $layanan->satuan }}" required>
        </div>
    </div>
    <div class="mb-3">
        <label class="form-label">Deskripsi</label>
        <textarea name="deskripsi" class="form-control" rows="3" required>{{ $layanan->deskripsi }}</textarea>
    </div>
    <div class="mb-3">
        <label class="form-label">Gambar Baru (Kosongkan jika tidak diganti)</label>
        <input type="file" name="gambar" class="form-control">
    </div>
    <button type="submit" class="btn btn-info text-dark fw-semibold">Update</button>
    <a href="{{ route('admin.layanan.index') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection
