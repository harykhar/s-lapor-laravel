<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <link href="{{ asset('css/custom.css') }}" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-dark bg-dark mb-4 shadow-sm">
        <div class="container">
            <span class="navbar-brand fw-bold">ADMIN S-LAPOR</span>
            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('admin.index') }}" class="btn btn-sm btn-light fw-bold">Laporan</a>
                <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-outline-light">Kelola User</a>
                <div class="vr bg-white mx-2"></div>
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf <button class="btn btn-sm btn-danger fw-bold">Logout</button>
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

        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-primary text-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold"><i class="bi bi-people-fill"></i> Daftar Mahasiswa</h5>
                <span class="badge bg-light text-primary">{{ $mahasiswa->count() }} Orang</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">No</th>
                                <th>Nama Lengkap</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th class="text-end pe-4">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($mahasiswa as $mhs)
                            <tr>
                                <td class="ps-4">{{ $loop->iteration }}</td>
                                <td class="fw-bold">{{ $mhs->name }}</td>
                                <td>{{ $mhs->email }}</td>
                                <td><span class="badge bg-primary">Mahasiswa</span></td>
                                <td class="text-end pe-4">
                                    <form action="{{ route('admin.users.destroy', $mhs->id) }}" method="POST" onsubmit="return confirm('Hapus mahasiswa ini beserta laporannya?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="5" class="text-center py-4">Belum ada mahasiswa mendaftar.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="card shadow-sm border-0 mb-5">
            <div class="card-header bg-dark text-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold"><i class="bi bi-tools"></i> Daftar Teknisi</h5>
                <span class="badge bg-light text-dark">{{ $teknisi->count() }} Personil</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">No</th>
                                <th>Nama Teknisi</th>
                                <th>Email</th>
                                <th>No. WhatsApp</th>
                                <th>Role</th>
                                <th class="text-end pe-4">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($teknisi as $tek)
                            <tr>
                                <td class="ps-4">{{ $loop->iteration }}</td>
                                <td class="fw-bold">{{ $tek->name }}</td>
                                <td>{{ $tek->email }}</td>
                                <td>
                                    @if($tek->phone)
                                        <a href="https://wa.me/{{ $tek->phone }}" target="_blank" class="text-decoration-none text-success fw-bold">
                                            <i class="bi bi-whatsapp"></i> {{ $tek->phone }}
                                        </a>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td><span class="badge bg-dark">Teknisi</span></td>
                                <td class="text-end pe-4">
                                    <form action="{{ route('admin.users.destroy', $tek->id) }}" method="POST" onsubmit="return confirm('Hapus teknisi ini?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="6" class="text-center py-4">Belum ada data teknisi.</td></tr>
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