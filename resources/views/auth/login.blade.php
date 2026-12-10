<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Woodley Wash</title>
    <link href="{{ asset('bootstrap-5.3.8-dist/css/bootstrap.min.css') }}" rel="stylesheet">
        <style>
        body {
            background: linear-gradient(rgba(0, 0, 0, 0.45), rgba(0, 0, 0, 0.45)), 
                        url("{{ asset('images/latar belakang.jpg') }}") no-repeat center 70% fixed;
            background-size: cover;
        }
    </style>

</head>
<body class="d-flex align-items-center justify-content-center min-vh-100">

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-4 col-sm-8">
                <div class="card border-0 shadow-lg rounded-3 overflow-hidden">
                    <!-- Header Biru Muda -->
                    <div class="card-header bg-info text-center py-3 border-0">
                        <h4 class="fw-bold text-dark mb-0">Admin Login</h4>
                    </div>

                    <!-- Form Login -->
                    <div class="card-body p-4 bg-white">
                        @if(session('error'))
                            <div class="alert alert-danger py-2 small">{{ session('error') }}</div>
                        @endif

                        <form action="{{ route('login.post') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label small text-muted">Email address</label>
                                <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                                @error('email') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>

                            <div class="mb-4">
                                <label class="form-label small text-muted">Password</label>
                                <input type="password" name="password" class="form-control" required>
                                @error('password') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>

                            <button type="submit" class="btn btn-info w-100 fw-semibold text-dark py-2">
                                Login
                            </button>
                        </form>

                        <div class="text-center mt-3">
                            <small class="text-muted" style="font-size: 0.78rem;">
                                Demo Login : admin@woodley.com / admin123
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
