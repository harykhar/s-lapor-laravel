<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="{{ asset('css/custom.css') }}" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-primary mb-4">
        <div class="container">
            <span class="navbar-brand">S-LAPOR MAHASISWA</span>
            <div class="d-flex align-items-center gap-3">
                <span class="text-white">{{ auth()->user()->name }}</span>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf <button class="btn btn-sm btn-light text-primary fw-bold">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container">
        <h3>Riwayat Laporan Saya</h3>
        <a href="{{ route('lapor.create') }}" class="btn btn-success mb-3">+ Buat Laporan Baru</a>

        @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
        @if(session('error')) <div class="alert alert-danger">{{ session('error') }}</div> @endif

        <div class="card shadow-sm">
            <div class="card-body">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Judul & Lokasi</th>
                            <th>Status</th>
                            <th>Respon Admin</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($reports as $rpt)
                        <tr>
                            <td>{{ $rpt->created_at->format('d M Y') }}</td>
                            <td>
                                <strong>{{ $rpt->subject }}</strong><br>
                                <small class="text-muted">{{ $rpt->location }}</small>
                            </td>
                            <td>
                                @if($rpt->status == 'pending') <span class="badge bg-danger">Pending</span>
                                @elseif($rpt->status == 'process') <span class="badge bg-warning text-dark">Diproses</span>
                                @elseif($rpt->status == 'completed') <span class="badge bg-success">Selesai</span>
                                @else <span class="badge bg-secondary">Ditolak</span> @endif
                            </td>
                            <td>{{ $rpt->admin_feedback ?? '-' }}</td>
                            <td>
                                @if($rpt->status == 'pending')
                                    <form action="{{ route('lapor.destroy', $rpt->id) }}" method="POST" onsubmit="return confirm('Batalkan laporan ini?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger">Batalkan</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="text-center py-3">Belum ada laporan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>