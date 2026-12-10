@extends('layouts.app')

@section('title', 'Daftar Layanan')

@section('content')
<div class="text-center mb-5">
    <h1 class="fw-bold text-primary">Daftar Layanan Woodley Wash</h1>
    <p class="fs-5 text-muted">Solusi perawatan pakaian dan perlengkapan rumah tangga terbaik untuk Anda</p>
</div>

<div class="row g-4">
    @foreach ($layanans as $item)
    <div class="col-md-4 col-sm-6">
        <div class="card h-100 shadow-sm border-0">
            <img src="{{ asset($item->gambar) }}" class="card-img-top" alt="{{ $item->nama_layanan }}" style="height: 200px; object-fit: cover;">
            <div class="card-body d-flex flex-column">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="badge bg-info text-dark fs-6">{{ $item->kategori }}</span>
                    <small class="text-muted">Estimasi: {{ $item->estimasi_waktu }}</small>
                </div>
                <h4 class="card-title fw-bold">{{ $item->nama_layanan }}</h4>
                <p class="card-text text-muted flex-grow-1">{{ $item->deskripsi }}</p>
                <hr>
                <div class="d-flex justify-content-between align-items-center">
                    <span class="fs-4 fw-bold text-primary">Rp {{ number_format($item->harga, 0, ',', '.') }}</span>
                    <span class="text-muted">/ {{ $item->satuan }}</span>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endsection
