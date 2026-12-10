@extends('admin.layout')
@section('title', 'Data Galeri')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-normal mb-0">Data Galeri</h4>
    <a href="{{ route('admin.galeri.create') }}" class="btn btn-info text-dark fw-semibold btn-sm">+ Tambah Foto</a>
</div>

@if(session('success'))
    <div class="alert alert-success py-2">{{ session('success') }}</div>
@endif

<table class="table table-bordered table-hover align-middle">
    <thead class="table-light">
        <tr>
            <th>No</th>
            <th>Foto</th>
            <th>Judul Foto</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($galeris as $no => $item)
        <tr>
            <td>{{ $no + 1 }}</td>
            <td><img src="{{ asset($item->gambar) }}" width="80" height="55" style="object-fit: cover;"></td>
            <td>{{ $item->judul }}</td>
            <td>
                <a href="{{ route('admin.galeri.edit', $item->id) }}" class="btn btn-warning btn-sm">Edit</a>
                <form action="{{ route('admin.galeri.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus foto ini?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
