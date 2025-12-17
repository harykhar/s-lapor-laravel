<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proses Laporan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-dark bg-dark mb-4 shadow-sm">
        <div class="container">
            <span class="navbar-brand fw-bold">ADMIN S-LAPOR</span>
            <div class="d-flex align-items-center gap-3">
                <span class="text-white small">Halo, {{ auth()->user()->name }}</span>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf 
                    <button class="btn btn-sm btn-danger fw-bold">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container mb-5">
        <div class="row">
            
            <div class="col-md-7">
                <div class="card shadow-sm mb-3">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0 fw-bold">Detail Laporan</h5>
                    </div>
                    <div class="card-body">
                        <h4 class="fw-bold text-primary">{{ $report->subject }}</h4>
                        
                        <div class="text-muted mb-3 small">
                            <span class="me-3">👤 Oleh: {{ $report->user->name }}</span>
                            <span class="me-3">📍 Lokasi: {{ $report->location }}</span>
                            <span>📅 Tgl: {{ $report->created_at->format('d M Y, H:i') }}</span>
                        </div>
                        
                        <hr>
                        
                        <p class="lead" style="font-size: 1rem;">{{ $report->description }}</p>
                        
                        @if($report->image)
                            <div class="mt-4">
                                <h6 class="fw-bold">Bukti Foto:</h6>
                                <img src="{{ asset('storage/' . $report->image) }}" class="img-fluid rounded border" style="max-height: 400px; width: 100%; object-fit: cover;">
                            </div>
                        @else
                            <div class="alert alert-secondary mt-3">Tidak ada bukti foto.</div>
                        @endif
                    </div>
                </div>
                
                <a href="{{ route('admin.index') }}" class="btn btn-secondary">← Kembali ke Dashboard</a>
            </div>

            <div class="col-md-5">
                <div class="card shadow-sm border-0 sticky-top" style="top: 20px;">
                    <div class="card-header bg-primary text-white py-3">
                        <h5 class="mb-0 fw-bold">Tindak Lanjut & Feedback</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('admin.update', $report->id) }}" method="POST">
                            @csrf 
                            @method('PUT')

                            <div class="mb-4">
                                <label class="fw-bold form-label">Update Status Laporan</label>
                                <select name="status" class="form-select form-select-lg">
                                    <option value="pending" {{ $report->status=='pending'?'selected':'' }}>⏳ Pending (Menunggu)</option>
                                    <option value="process" {{ $report->status=='process'?'selected':'' }}>🔧 Proses (Sedang Dikerjakan)</option>
                                    <option value="completed" {{ $report->status=='completed'?'selected':'' }}>✅ Selesai (Completed)</option>
                                    <option value="rejected" {{ $report->status=='rejected'?'selected':'' }}>❌ Ditolak (Rejected)</option>
                                </select>
                            </div>

                            <div class="mb-4">
                                <label class="fw-bold form-label">Feedback / Balasan Admin</label>
                                <textarea name="admin_feedback" class="form-control" rows="5" placeholder="Tuliskan pesan untuk pelapor. Contoh: 'Teknisi sudah memperbaiki AC di ruang tersebut'." required>{{ $report->admin_feedback }}</textarea>
                                <div class="form-text">Pesan ini akan muncul di dashboard mahasiswa.</div>
                            </div>

                            <button class="btn btn-primary w-100 py-2 fw-bold">💾 Simpan Perubahan Status</button>
                        </form>
                    </div>
                </div>
                
                </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>