@extends('layouts.app')

@section('title', 'Tentang Kami')

@section('content')
<div class="card border-0 shadow-sm p-4 p-md-5 text-center">
    <img src="{{ asset('images/logo.jpg') }}" alt="Logo Woodley Wash" class="mx-auto mb-3" style="width: 200px; height: auto;">

    <h1 class="fw-bold text-primary mb-3">Tentang Woodley Wash</h1>
    <p class="fs-5 text-muted mb-0">
        Woodley Wash adalah penyedia jasa laundry yang berfokus pada kualitas kebersihan, keamanan serat kain, dan kepuasan pelanggan. Kami menggunakan deterjen wangi serta mesin berstandar komersial untuk memastikan hasil terbaik.
    </p>
</div>
@endsection
