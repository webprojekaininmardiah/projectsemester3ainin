@extends('admin.layout')
@section('title', 'Data Artikel')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-normal mb-0">Data Artikel / Berita</h4>
    <a href="{{ route('admin.artikel.create') }}" class="btn btn-info text-dark fw-semibold btn-sm">+ Tambah Artikel</a>
</div>

@if(session('success'))
    <div class="alert alert-success py-2">{{ session('success') }}</div>
@endif

<table class="table table-bordered table-hover align-middle">
    <thead class="table-light">
        <tr>
            <th>No</th>
            <th>Gambar</th>
            <th>Judul</th>
            <th>Isi Singkat</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($artikels as $no => $item)
        <tr>
            <td>{{ $no + 1 }}</td>
            <td>
                @if($item->gambar)
                    <img src="{{ asset($item->gambar) }}" width="60" height="45" style="object-fit: cover;">
                @else
                    <span class="text-muted small">-</span>
                @endif
            </td>
            <td>{{ $item->judul }}</td>
            <td>{{ Str::limit($item->isi, 60) }}</td>
            <td>
                <a href="{{ route('admin.artikel.edit', $item->id) }}" class="btn btn-warning btn-sm">Edit</a>
                <form action="{{ route('admin.artikel.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus artikel ini?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
