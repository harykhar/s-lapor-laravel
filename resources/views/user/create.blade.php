<!DOCTYPE html>
<html>
<head>
    <title>Buat Laporan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="{{ asset('css/custom.css') }}" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5" style="max-width: 600px;">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">Form Lapor Kerusakan</div>
            <div class="card-body">
                <form action="{{ route('lapor.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label class="fw-bold">Judul Laporan</label>
                        <input type="text" name="subject" class="form-control" required placeholder="Contoh: AC Bocor">
                    </div>
                    <div class="mb-3">
                        <label class="fw-bold">Lokasi</label>
                        <input type="text" name="location" class="form-control" required placeholder="Contoh: Gedung A Ruang 101">
                    </div>
                    <div class="mb-3">
                        <label class="fw-bold">Deskripsi Masalah</label>
                        <textarea name="description" class="form-control" rows="3" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="fw-bold">Foto Bukti (Opsional)</label>
                        <input type="file" name="image" class="form-control">
                        <small class="text-muted">Format: JPG, PNG. Max: 2MB</small>
                    </div>
                    <button class="btn btn-primary w-100">Kirim Laporan</button>
                    <a href="{{ route('home') }}" class="btn btn-link w-100 mt-2">Batal</a>
                </form>
            </div>
        </div>
    </div>
</body>
</html>