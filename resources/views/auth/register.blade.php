<!DOCTYPE html>
<html>
<head>
    <title>Daftar Akun S-LAPOR</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="{{ asset('css/custom.css') }}" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center justify-content-center min-vh-100">
    <div class="card shadow p-4" style="width: 400px;">
        <h3 class="text-center mb-4 fw-bold">DAFTAR AKUN</h3>
        
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('register') }}" method="POST">
            @csrf
            
            <div class="mb-3">
                <label class="fw-bold">Nama Lengkap</label>
                <input type="text" name="name" class="form-control" value="{{ old('name') }}" required placeholder="Contoh: Budi Santoso">
            </div>

            <div class="mb-3">
                <label class="fw-bold">Email Kampus</label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}" required placeholder="nama@mahasiswa.com">
            </div>

            <div class="mb-3">
                <label class="fw-bold">Password</label>
                <input type="password" name="password" class="form-control" required placeholder="Minimal 6 karakter">
            </div>

            <div class="mb-3">
                <label class="fw-bold">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" class="form-control" required placeholder="Ulangi password">
            </div>

            <button class="btn btn-success w-100 fw-bold">Daftar Sekarang</button>
        </form>

        <div class="text-center mt-3">
            <small>Sudah punya akun? <a href="{{ route('login') }}">Login disini</a></small>
        </div>
    </div>
</body>
</html>