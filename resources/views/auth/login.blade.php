<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login S-LAPOR</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link href="{{ asset('css/custom.css') }}" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center justify-content-center vh-100">
    <div class="card shadow p-4" style="width: 400px;">
        <h3 class="text-center mb-4 fw-bold text-primary">LOGIN S-LAPOR</h3>
        
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0 ps-3">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if(session('success'))
            <div class="alert alert-success text-center">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="fw-bold">Email</label>
                <input type="email" name="email" class="form-control" placeholder="Masukan email" required>
            </div>
            <div class="mb-3">
                <label class="fw-bold">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Masukan password" required>
            </div>
            <button class="btn btn-primary w-100 fw-bold">Masuk</button>
        </form>

        <div class="text-center mt-3">
            <small>Belum punya akun? <a href="{{ route('register') }}" class="text-decoration-none">Daftar disini</a></small>
        </div>
    </div>
</body>
</html>