@extends('admin.layout')
@section('title', 'Data Layanan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-normal mb-0">Data Layanan</h4>
    <div>
        <a href="{{ route('admin.layanan.pdf') }}" target="_blank" class="btn btn-danger btn-sm me-1">Cetak PDF</a>
        <a href="{{ route('admin.layanan.create') }}" class="btn btn-info text-dark fw-semibold btn-sm">+ Tambah Layanan</a>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success py-2">{{ session('success') }}</div>
@endif

<div class="table-responsive">
    <table class="table table-bordered table-hover align-middle">
        <thead class="table-light">
            <tr>
                <th>No</th>
                <th>Gambar</th>
                <th>Nama Layanan</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Estimasi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($layanans as $no => $item)
            <tr>
                <td>{{ $no + 1 }}</td>
                <td><img src="{{ asset($item->gambar) }}" width="60" height="45" style="object-fit: cover;"></td>
                <td>{{ $item->nama_layanan }}</td>
                <td>{{ $item->kategori }}</td>
                <td>Rp {{ number_format($item->harga, 0, ',', '.') }} / {{ $item->satuan }}</td>
                <td>{{ $item->estimasi_waktu }}</td>
                <td>
                    <a href="{{ route('admin.layanan.edit', $item->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('admin.layanan.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
