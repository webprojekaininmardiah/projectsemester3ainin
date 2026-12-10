@extends('admin.layout')
@section('title', 'Profil Perusahaan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-normal mb-0">Data Profil Perusahaan</h4>
    <a href="{{ route('admin.profil.create') }}" class="btn btn-info text-dark fw-semibold btn-sm">+ Tambah Profil</a>
</div>

@if(session('success'))
    <div class="alert alert-success py-2">{{ session('success') }}</div>
@endif

<table class="table table-bordered table-hover align-middle">
    <thead class="table-light">
        <tr>
            <th>No</th>
            <th>Nama Perusahaan</th>
            <th>Alamat</th>
            <th>Telepon</th>
            <th>Jam Buka</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($profils as $no => $item)
        <tr>
            <td>{{ $no + 1 }}</td>
            <td>{{ $item->nama_perusahaan }}</td>
            <td>{{ $item->alamat }}</td>
            <td>{{ $item->telepon }}</td>
            <td>{{ $item->jam_buka }}</td>
            <td>
                <a href="{{ route('admin.profil.edit', $item->id) }}" class="btn btn-warning btn-sm">Edit</a>
                <form action="{{ route('admin.profil.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data ini?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
