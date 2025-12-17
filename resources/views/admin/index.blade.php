<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>
<body class="bg-light">

    <nav class="navbar navbar-dark bg-dark mb-4 shadow-sm">
        <div class="container">
            <span class="navbar-brand fw-bold">ADMIN S-LAPOR</span>
            <div class="d-flex align-items-center gap-2">
                
                <a href="{{ route('admin.index') }}" class="btn btn-sm btn-light fw-bold">Laporan</a>
                <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-outline-light">Kelola User</a>

                <div class="vr bg-white mx-2"></div> <span class="text-white small me-2">Halo, {{ auth()->user()->name }}</span>
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf 
                    <button class="btn btn-sm btn-danger fw-bold">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container mb-5">
        
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="row mb-4 text-center g-3">
            <div class="col-md-3 col-6">
                <div class="card bg-danger text-white h-100 shadow-sm">
                    <div class="card-body">
                        <h2 class="fw-bold">{{ $pending }}</h2>
                        <small>Pending</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="card bg-warning text-dark h-100 shadow-sm">
                    <div class="card-body">
                        <h2 class="fw-bold">{{ $process }}</h2>
                        <small>Proses</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="card bg-success text-white h-100 shadow-sm">
                    <div class="card-body">
                        <h2 class="fw-bold">{{ $completed }}</h2>
                        <small>Selesai</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="card bg-secondary text-white h-100 shadow-sm">
                    <div class="card-body">
                        <h2 class="fw-bold">{{ $reports->count() }}</h2>
                        <small>Total Laporan</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                <h5 class="mb-0 fw-bold">Daftar Laporan Masuk</h5>
                
                <form action="{{ route('admin.index') }}" method="GET" class="d-flex gap-2">
                    <select name="status" class="form-select form-select-sm" style="width: 150px;">
                        <option value="">Semua Status</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="process" {{ request('status') == 'process' ? 'selected' : '' }}>Proses</option>
                        <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Selesai</option>
                        <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Ditolak</option>
                    </select>
                    <button class="btn btn-sm btn-primary">Filter</button>
                    <a href="{{ route('admin.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
                </form>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Pelapor</th>
                                <th>Detail Laporan</th>
                                <th>Status</th>
                                <th class="text-end pe-4">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($reports as $rpt)
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-bold">{{ $rpt->user->name }}</div>
                                    <small class="text-muted">{{ $rpt->created_at->format('d M Y') }}</small>
                                </td>
                                <td>
                                    <strong>{{ $rpt->subject }}</strong>
                                    <br>
                                    <small class="text-muted"><i class="bi bi-geo-alt-fill"></i> {{ $rpt->location }}</small>
                                </td>
                                <td>
                                    @if($rpt->status == 'pending') 
                                        <span class="badge bg-danger">Pending</span>
                                    @elseif($rpt->status == 'process') 
                                        <span class="badge bg-warning text-dark">Diproses</span>
                                    @elseif($rpt->status == 'completed') 
                                        <span class="badge bg-success">Selesai</span>
                                    @elseif($rpt->status == 'rejected') 
                                        <span class="badge bg-secondary">Ditolak</span>
                                    @endif
                                </td>
                                <td class="text-end pe-4">
                                    <div class="d-flex justify-content-end gap-2">
                                        <a href="{{ route('admin.show', $rpt->id) }}" class="btn btn-sm btn-primary">Proses</a>
                                        
                                        <form action="{{ route('lapor.destroy', $rpt->id) }}" method="POST" onsubmit="return confirm('PERINGATAN ADMIN: Hapus laporan ini secara permanen? Data tidak bisa kembali.');">
                                            @csrf
                                            @method('DELETE') <button class="btn btn-sm btn-danger">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center py-5 text-muted">
                                    <p class="mb-0">Tidak ada laporan yang ditemukan.</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>