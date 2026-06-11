<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Riwayat Aset</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        h2, h4 { text-align: center; margin: 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 6px; text-align: center; }
        th { background-color: #eee; }
        .header { margin-bottom: 20px; text-align: center; }
        .footer { margin-top: 30px; font-size: 11px; text-align: right; }
    </style>
</head>
<body>
    <div class="header">
        <h2>Laporan Riwayat Peminjaman Aset</h2>
        <h3>{{ $aset->nama_aset }}</h3>
        <p>Nomor Aset: {{ $aset->no_aset }}</p>
        <p>Dicetak: {{ \Carbon\Carbon::now()->locale('id')->translatedFormat('d F Y H:i') }} WIB</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nomor Surat</th>
                <th>Nama Peminjam</th>
                <th>Alasan</th>
                <th>Tanggal Pengajuan</th>
                <th>Tanggal Mulai</th>
                <th>Tanggal Selesai</th>
                <th>Tanggal Kembali</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @php
                use Carbon\Carbon;
            @endphp
            
            @forelse($riwayat as $i => $p)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $p->nomor_surat ?? '-' }}</td>
                    <td>{{ $p->karyawan->nama_karyawan ?? '-' }}</td>
                    <td>{{ $p->alasan ?? '-' }}</td>
                    <td>{{ $p->tgl_pembuatan ? Carbon::parse($p->tgl_pembuatan)->translatedFormat('l, d F Y') : '-' }}</td>
                    <td>{{ $p->tgl_pinjam ? Carbon::parse($p->tgl_pinjam)->translatedFormat('l, d F Y') : '-' }}</td>
                    <td>{{ $p->tgl_batas ? Carbon::parse($p->tgl_batas)->translatedFormat('l, d F Y') : '-' }}</td>
                    <td>{{ $p->tgl_kembali ? Carbon::parse($p->tgl_kembali)->translatedFormat('l, d F Y') : '-' }}</td>
                    <td>{{ $p->status_peminjaman ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9">Belum ada riwayat peminjaman</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
