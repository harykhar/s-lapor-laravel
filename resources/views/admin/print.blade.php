<!DOCTYPE html>
<html>
<head>
    <title>Laporan S-LAPOR</title>
    <style>
        body { font-family: sans-serif; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid black; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .header { text-align: center; margin-bottom: 20px; }
        .tgl { font-size: 12px; float: right; }
    </style>
</head>
<body onload="window.print()">

    <div class="header">
        <h2>REKAP LAPORAN KERUSAKAN (S-LAPOR)</h2>
        <p>Dicetak pada: {{ date('d F Y') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Pelapor</th>
                <th>Masalah</th>
                <th>Lokasi</th>
                <th>Teknisi</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($reports as $rpt)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $rpt->created_at->format('d/m/Y') }}</td>
                <td>{{ $rpt->user->name }}</td>
                <td>{{ $rpt->subject }}</td>
                <td>{{ $rpt->location }}</td>
                <td>{{ $rpt->technician ? $rpt->technician->name : '-' }}</td>
                <td>
                    @if($rpt->status == 'pending') Pending
                    @elseif($rpt->status == 'process') Proses
                    @elseif($rpt->status == 'completed') Selesai
                    @else Ditolak @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>