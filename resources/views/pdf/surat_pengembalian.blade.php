<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Surat Pengembalian Aset</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; margin: 50px; }
        .kop-surat { text-align: center; border-bottom: 3px solid #000; padding-bottom: 10px; margin-bottom: 20px; }
        .kop-surat img { width: 80px; position: absolute; top: 50px; left: 60px; }
        .kop-surat h1, .kop-surat h2, .kop-surat p { margin: 0; line-height: 1.2; }
        .kop-surat h1 { font-size: 16pt; }
        .kop-surat h2 { font-size: 13pt; }
        .kop-surat p { font-size: 10pt; }
        .judul { font-size: 10pt; text-align: center; font-weight: bold; margin-top: 30px; text-decoration: underline; }
        .nomor { font-size: 10pt; text-align: center; margin-bottom: 20px; }
        table { font-size: 9pt; width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { font-size: 9pt; padding: 6px 8px; vertical-align: top; }
        .content { font-size: 9pt; margin-top: 20px; line-height: 1.6; }
        .signature { font-size: 9pt; margin-top: 60px; width: 100%; text-align: right; }
        .signature p { font-size: 9pt; margin: 3px 0; }
        .ttd { font-size: 9pt; margin-top: 80px; text-align: right; }
    </style>
</head>
<body>

    {{-- Kop Surat --}}
    <div class="kop-surat">
        <img src="{{ public_path('images/favicon.png') }}" alt="Logo">
        <h1>PT TIGA PILAR KEAMANAN</h1>
        <h2>FOURTREZZ</h2>
        <p>Grha Karya Jody - Lantai 3, Jl. Cemp. Baru No.09</p>
        <p>Karang Asem, Condongcatur, Depok, Sleman, D.I. Yogyakarta 55283</p>
    </div>

    {{-- Judul Surat --}}
    <p class="judul">SURAT PENGEMBALIAN ASET</p>
    <p class="nomor">Nomor: {{ $peminjaman->nomor_surat }}</p>

    {{-- Isi Surat --}}
    <div class="content">
        <p>Yang bertanda tangan di bawah ini, menerangkan bahwa:</p>

        <table>
            <tr>
                <td width="160">Nama Peminjam</td>
                <td>: {{ $peminjaman->karyawan->nama_karyawan }}</td>
            </tr>
            <tr>
                <td>Email</td>
                <td>: {{ $peminjaman->karyawan->user->email }}</td>
            </tr>
            <tr>
                <td>Nama Aset</td>
                <td>: {{ $peminjaman->aset->nama_aset }}</td>
            </tr>
            <tr>
                <td>Nomor Aset</td>
                <td>: {{ $peminjaman->aset->no_aset }}</td>
            </tr>
            <tr>
                <td>Jenis Aset</td>
                <td>: {{ $peminjaman->aset->jenis_aset }}</td>
            </tr>

            @if($peminjaman->aset->jenis_aset === 'Electronic')
            <tr>
                <td>Operating System</td>
                <td>: {{ $peminjaman->aset->detaile->operating_system }}</td>
            </tr>
            <tr>
                <td>System Model</td>
                <td>: {{ $peminjaman->aset->detaile->system_model }}</td>
            </tr>
            <tr>
                <td>Processor</td>
                <td>: {{ $peminjaman->aset->detaile->processor }}</td>
            </tr>
            <tr>
                <td>Memory</td>
                <td>: {{ $peminjaman->aset->detaile->memory }}</td>
            </tr>
            @elseif($peminjaman->aset->jenis_aset === 'Furniture')
            <tr>
                <td>Warna</td>
                <td>: {{ $peminjaman->aset->detailf->warna }}</td>
            </tr>
            <tr>
                <td>Tempat</td>
                <td>: {{ $peminjaman->aset->detailf->tempatF }}</td>
            </tr>
            @elseif($peminjaman->aset->jenis_aset === 'Hardware')
            <tr>
                <td>Tempat</td>
                <td>: {{ $peminjaman->aset->detailh->tempat }}</td>
            </tr>
            @endif

            <tr>
                <td>Tanggal Mulai</td>
                <td>: {{ \Carbon\Carbon::parse($peminjaman->tgl_pinjam)->translatedFormat('d F Y') }}</td>
            </tr>
            <tr>
                <td>Tanggal Selesai</td>
                <td>: {{ \Carbon\Carbon::parse($peminjaman->tgl_batas)->translatedFormat('d F Y') }}</td>
            </tr>
            <tr>
                <td>Tanggal Kembali</td>
                <td>: {{ \Carbon\Carbon::parse($peminjaman->tgl_kembali)->translatedFormat('d F Y') }}</td>
            </tr>
            <tr>
                <td>Alasan</td>
                <td>: {{ $peminjaman->alasan }}</td>
            </tr>
        </table>

        <p>Demikian surat pengembalian ini dibuat dengan sebenarnya untuk digunakan sebagaimana mestinya.</p>
    </div>

    {{-- Tanda Tangan --}}
    <div class="signature">
        <p>Yogyakarta, {{ now()->translatedFormat('d F Y') }}</p>
        <p>Kepala Bagian Aset</p>
        <div class="ttd">
            <!-- <img src="{{ public_path('images/ttd.png') }}" alt="Tanda Tangan" width="120"> -->
            <p><strong>(Nama Lengkap)</strong></p>
        </div>
    </div>

    <p>Dicetak: {{ \Carbon\Carbon::now()->locale('id')->translatedFormat('d F Y H:i') }} WIB</p>

</body>
</html>
