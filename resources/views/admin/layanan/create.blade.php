@extends('admin.layout')
@section('title', 'Tambah Layanan')

@section('content')
<h4 class="fw-normal mb-3">Tambah Data Layanan</h4>

<form action="{{ route('admin.layanan.store') }}" method="POST" enctype="multipart/form-data" class="col-md-7">
    @csrf
    <div class="mb-3">
        <label class="form-label">Nama Layanan</label>
        <input type="text" name="nama_layanan" class="form-control" value="{{ old('nama_layanan') }}" required>
        @error('nama_layanan') <small class="text-danger">{{ $message }}</small> @enderror
    </div>
    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Kategori</label>
            <input type="text" name="kategori" class="form-control" placeholder="Kiloan / Satuan / Meteran" value="{{ old('kategori') }}" required>
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Estimasi Waktu</label>
            <input type="text" name="estimasi_waktu" class="form-control" placeholder="Contoh: 2 Hari" value="{{ old('estimasi_waktu') }}" required>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Harga</label>
            <input type="number" name="harga" class="form-control" value="{{ old('harga') }}" required>
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Satuan</label>
            <input type="text" name="satuan" class="form-control" placeholder="Kg / Pcs / Pasang / Meter" value="{{ old('satuan') }}" required>
        </div>
    </div>
    <div class="mb-3">
        <label class="form-label">Deskripsi</label>
        <textarea name="deskripsi" class="form-control" rows="3" required>{{ old('deskripsi') }}</textarea>
    </div>
    <div class="mb-3">
        <label class="form-label">Gambar Layanan</label>
        <input type="file" name="gambar" class="form-control" required>
        @error('gambar') <small class="text-danger">{{ $message }}</small> @enderror
    </div>
    <button type="submit" class="btn btn-info text-dark fw-semibold">Simpan</button>
    <a href="{{ route('admin.layanan.index') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection
