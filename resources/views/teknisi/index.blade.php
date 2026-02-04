<!DOCTYPE html>
<html lang="id">
<head>
    <title>Dashboard Teknisi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="{{ asset('css/custom.css') }}" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container">
            <span class="navbar-brand fw-bold">PANEL TEKNISI</span>
            <div class="d-flex align-items-center gap-3">
                <span class="text-white">{{ auth()->user()->name }}</span>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf <button class="btn btn-sm btn-danger">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container">
        <h4 class="fw-bold mb-3 text-primary">🔧 Tugas Sedang Berjalan</h4>
        
        <div class="row">
            @forelse($reports as $job)
            <div class="col-md-6">
                <div class="card shadow border-primary mb-3">
                    <div class="card-header bg-primary text-white fw-bold">
                        {{ $job->subject }}
                    </div>
                    <div class="card-body">
                        <p class="mb-1"><strong>Lokasi:</strong> {{ $job->location }}</p>
                        <p class="mb-3"><strong>Masalah:</strong> {{ $job->description }}</p>
                        
                        <div class="alert alert-warning py-2 mb-3">
                            Status: <strong>SEDANG DIKERJAKAN</strong>
                        </div>

                        <form action="{{ route('teknisi.complete', $job->id) }}" method="POST" onsubmit="return confirm('Yakin pekerjaan sudah selesai?')">
                            @csrf @method('PUT')
                            <button class="btn btn-success w-100 fw-bold">✅ Tandai Selesai</button>
                        </form>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12">
                <div class="alert alert-secondary">Tidak ada tugas aktif saat ini. Anda Sedang Santai! ☕</div>
            </div>
            @endforelse
        </div>

        <hr class="my-5">

        <h4 class="fw-bold mb-3 text-secondary">✅ Riwayat Pekerjaan Selesai</h4>
        <div class="card">
            <div class="card-body p-0">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Judul</th>
                            <th>Lokasi</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($history as $h)
                        <tr>
                            <td>{{ $h->updated_at->format('d M Y') }}</td>
                            <td>{{ $h->subject }}</td>
                            <td>{{ $h->location }}</td>
                            <td><span class="badge bg-success">Selesai</span></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</body>
</html>