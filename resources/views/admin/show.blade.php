<!DOCTYPE html>
<html lang="id">
<head>
    <title>Proses Laporan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <link href="{{ asset('css/custom.css') }}" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container">
            <span class="navbar-brand fw-bold">ADMIN S-LAPOR</span>
            <div class="d-flex align-items-center gap-3">
                <span class="text-white small">Halo, {{ auth()->user()->name }}</span>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf <button class="btn btn-sm btn-danger fw-bold">Logout</button>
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
                            <span class="me-3">👤 {{ $report->user->name }}</span>
                            <span class="me-3">📍 {{ $report->location }}</span>
                            <span>📅 {{ $report->created_at->format('d M Y, H:i') }}</span>
                        </div>
                        
                        <div class="mb-3">
                            Status Saat Ini: 
                            @if($report->status == 'pending') <span class="badge bg-danger">Pending</span>
                            @elseif($report->status == 'process') <span class="badge bg-warning text-dark">Sedang Dikerjakan</span>
                            @elseif($report->status == 'completed') <span class="badge bg-success">Selesai</span>
                            @else <span class="badge bg-secondary">Ditolak</span> @endif

                            @if($report->technician)
                                <br><small class="text-primary fw-bold mt-2 d-block">Ditangani oleh: {{ $report->technician->name }}</small>
                            @endif
                        </div>

                        <hr>
                        <p class="lead" style="font-size: 1rem;">{{ $report->description }}</p>
                        
                        @if($report->image)
                            <img src="{{ asset('storage/' . $report->image) }}" class="img-fluid rounded border w-100" style="max-height: 400px; object-fit: cover;">
                        @endif
                    </div>
                </div>
                <a href="{{ route('admin.index') }}" class="btn btn-secondary">← Kembali</a>
            </div>

            <div class="col-md-5">
                <div class="card shadow-sm border-0 mb-3">
                    <div class="card-header bg-primary text-white py-3">
                        <h5 class="mb-0 fw-bold">Tugaskan Teknisi</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('admin.update', $report->id) }}" method="POST">
                            @csrf @method('PUT')

                            <div class="mb-3">
                                <label class="fw-bold form-label">Pilih Teknisi</label>
                                <select name="technician_id" id="selectTeknisi" class="form-select" onchange="updateWANumber()">
                                    <option value="" data-phone="">-- Pilih Teknisi --</option>
                                    @foreach($technicians as $tech)
                                        <option value="{{ $tech->id }}" 
                                                data-phone="{{ $tech->phone }}"
                                                {{ $tech->is_busy ? 'disabled' : '' }} 
                                                {{ $report->technician_id == $tech->id ? 'selected' : '' }}>
                                            {{ $tech->name }} 
                                            {{ $tech->is_busy ? '(SEDANG SIBUK)' : '(Tersedia)' }}
                                        </option>
                                    @endforeach
                                </select>
                                <div class="form-text text-danger" id="busyAlert" style="display:none;">Teknisi ini sedang mengerjakan laporan lain.</div>
                            </div>

                            <div class="mb-3">
                                <label class="fw-bold form-label">Update Status</label>
                                <select name="status" class="form-select">
                                    <option value="pending" {{ $report->status=='pending'?'selected':'' }}>Pending</option>
                                    <option value="process" {{ $report->status=='process'?'selected':'' }}>Sedang Dikerjakan</option>
                                    <option value="completed" {{ $report->status=='completed'?'selected':'' }}>Selesai</option>
                                    <option value="rejected" {{ $report->status=='rejected'?'selected':'' }}>Ditolak</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="fw-bold form-label">Catatan Admin</label>
                                <textarea name="admin_feedback" class="form-control" rows="2">{{ $report->admin_feedback }}</textarea>
                            </div>

                            <button class="btn btn-primary w-100 fw-bold mb-3">💾 Simpan Penugasan</button>
                        </form>

                        <button onclick="kirimWhatsApp()" id="btnWA" class="btn btn-success w-100 fw-bold" disabled>
                            <i class="bi bi-whatsapp"></i> Kirim Order ke WA Teknisi
                        </button>
                        <small class="text-muted d-block text-center mt-2">*Pilih teknisi dulu untuk kirim WA</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function updateWANumber() {
            var select = document.getElementById('selectTeknisi');
            var selectedOption = select.options[select.selectedIndex];
            var btnWA = document.getElementById('btnWA');

            // Aktifkan tombol WA jika ada teknisi terpilih
            if (selectedOption.value !== "") {
                btnWA.disabled = false;
            } else {
                btnWA.disabled = true;
            }
        }

        function kirimWhatsApp() {
            var select = document.getElementById('selectTeknisi');
            var selectedOption = select.options[select.selectedIndex];
            var nomor = selectedOption.getAttribute('data-phone');
            var namaTeknisi = selectedOption.text;

            if (!nomor) {
                alert("Teknisi ini belum punya nomor WA!");
                return;
            }

            var judul = "{{ $report->subject }}";
            var lokasi = "{{ $report->location }}";
            var deskripsi = "{{ $report->description }}";
            
            var pesan = "*HALLO " + namaTeknisi.toUpperCase() + "!* \n" +
                        "Ada tugas perbaikan baru untukmu:\n\n" +
                        " *Kerusakan:* " + judul + "\n" +
                        " *Lokasi:* " + lokasi + "\n" +
                        " *Detail:* " + deskripsi + "\n\n" +
                        "Silakan cek dashboard untuk update status. Semangat!";

            var pesanEncoded = encodeURIComponent(pesan);
            window.open("https://wa.me/" + nomor + "?text=" + pesanEncoded, '_blank');
        }
    </script>
</body>
</html>