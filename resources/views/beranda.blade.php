@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
<div class="p-5 mb-4 bg-white rounded-3 shadow-sm text-center">
    <img src="{{ asset('images/logo.jpg') }}" alt="Logo Woodley Wash" class="mb-3" style="width: 220px; height: auto;">

    <h1 class="display-5 fw-bold text-primary">Selamat Datang di Woodley Wash</h1>
    <p class="fs-5 text-muted">Layanan laundry dengan parfum premium, dan pengerjaan tepat waktu.</p>
    <a href="{{ route('layanan') }}" class="btn btn-primary btn-lg mt-3">Lihat Daftar Layanan</a>
</div>
@endsection
