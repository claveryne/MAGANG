<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Pemeliharaan</title>
    <style>
        body { font-family: sans-serif; font-size: 11px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #000; padding: 6px; }
        th { background: #f0f0f0; }
        h3 { text-align: center; margin-bottom: 0; }
        .text-center { text-align: center; }
    </style>
</head>
<body>

<h3>
    LAPORAN PEMELIHARAAN ASET<br>
    {{ \Carbon\Carbon::create()->month($bulan)->locale('id')->translatedFormat('F') }} {{ $tahun }}<br>
    Dicetak: {{ \Carbon\Carbon::now()->locale('id')->translatedFormat('d F Y H:i') }} WIB
</h3>

<table>
    <thead>
        <tr class="text-center">
            <th>No</th>
            <th>Nama Aset</th>
            <th>Tgl Mulai</th>
            <th>Tgl Selesai</th>
            <th>Jenis</th>
            <th>Keterangan</th>
            <th>Biaya (Rp)</th>
        </tr>
    </thead>
    <tbody>
        @foreach($pemeliharaan as $i => $p)
        <tr>
            <td class="text-center">{{ $i + 1 }}</td>
            <td>{{ $p->aset->nama_aset }}</td>
            <td class="text-center">{{ \Carbon\Carbon::parse($p->tanggal_mulai)->format('d-m-Y') }}</td>
            <td class="text-center">
                {{ $p->tanggal_selesai ? \Carbon\Carbon::parse($p->tanggal_selesai)->format('d-m-Y') : '-' }}
            </td>
            <td class="text-center">{{ $p->jenis_pemeliharaan }}</td>
            <td>{{ $p->keterangan ?? '-' }}</td>
            <td style="text-align:right;">
                {{ $p->biaya_pemeliharaan 
                    ? number_format($p->biaya_pemeliharaan, 0, ',', '.') 
                    : '-' }}
            </td>
        </tr>
        @endforeach

        <tr>
            <td colspan="5"></td>
            <td style="text-align:right; font-weight:bold;">
                TOTAL
            </td>
            <td style="text-align:right; font-weight:bold;">
                {{ number_format($totalBiaya, 0, ',', '.') }}
            </td>
        </tr>
    </tbody>
</table>

</body>
</html>