@extends('dashboard')

@section('content')

<style>
    .ts-control {
        border: 1px solid #ced4da !important;
        border-radius: 0.375rem !important;
        font-size: 1rem !important;
        line-height: 1.5 !important;
        color: #212529 !important;
        padding: 0.375rem 2.25rem 0.375rem 0.75rem !important;
        height: calc(2.25rem + 2px) !important;
        box-shadow: none !important;
    }

    .ts-control:focus {
        border-color: #86b7fe !important;
        box-shadow: 0 0 0 0.25rem rgba(13,110,253,.25) !important;
    }

    .ts-control::after {
        content: "";
        position: absolute;
        top: 50%;
        right: 1rem;
        width: 7px;
        height: 7px;
        border-bottom: 1.5px solid #212529;
        border-right: 1.5px solid #212529;
        transform: translateY(-50%) rotate(45deg);
        pointer-events: none;
    }

    .ts-control input {
        color: #000000 !important;
        font-size: 15px;
    }
</style>

<h2 class="fw-bold mb-4 text-dark">Pinjam Aset</h2>
<h4 class="fw-bold" style="margin-top: 30px;">Form Peminjaman</h4>
<p style="padding: 0; margin-bottom: 0; margin-top: 10px;">Silahkan isi data peminjaman di bawah ini sesuai dengan keperluan.</p>
<small><strong style="color: red;">* </strong>Wajib diisi</small>

<div class="card shadow-sm p-4 mt-3 mb-4 rounded-4">
    <form id="pinjamAsetForm" action="{{ route('store') }}" method="POST">
        @csrf
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label"><strong>Nama Lengkap<span style="color: red;">*</span></strong></label>
                <input type="text" class="form-control" 
                    value="{{ $karyawan->nama_karyawan ?? '-' }}" readonly>
                <input type="hidden" name="id_karyawan" value="{{ $karyawan->id_karyawan }}">
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label"><strong>Aset<span style="color: red;">*</span></strong></label>
                @if($aset instanceof \App\Models\Aset)
                    <input type="text" class="form-control" value="{{ $aset->nama_aset }}" readonly>
                    <input type="hidden" name="id_aset" value="{{ $aset->id_aset }}">
                @elseif($aset instanceof \Illuminate\Support\Collection)
                    <select name="id_aset" id="id_aset" placeholder="Pilih Aset" autocomplete="off" required>
                        <option value="">Pilih Aset...</option>
                        @foreach($aset as $a)
                            <option value="{{ $a->id_aset }}">{{ $a->nama_aset }}</option>
                        @endforeach
                    </select>
                @endif
            </div>

            <div class="col-md-6">
                <label class="form-label"><strong>Jabatan<span style="color: red;">*</span></strong></label>
                <input type="text" class="form-control" 
                    value="{{ $detailPertama->jabatan->nama_jabatan ?? '-' }}" readonly>
            </div>

            <div class="col-md-3">
                <label class="form-label"><strong>Tanggal Mulai<span style="color: red;">*</span></strong></label>
                <input type="date" name="tgl_pinjam" class="form-control" required>
            </div>
            <div class="col-md-3">
                <label class="form-label"><strong>Tanggal Selesai<span style="color: red;">*</span></strong></label>
                <input type="date" name="tgl_batas" class="form-control">
                <div style="font-size: 13px; color:grey;">Otomatis bertambah 1 hari saat disimpan</div>
            </div>

            <div class="col-md-12">
                <label class="form-label"><strong>Alasan<span style="color: red;">*</span></strong></label>
                <textarea name="alasan" class="form-control" placeholder="Masukkan alasanmu.." style="height: 120px;" required></textarea>
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2 mt-4">
            <a href="{{ route('daftar') }}" class="btn btn-sm btn-outline-secondary">Batal</a>
            <button type="submit" class="btn btn-sm" style="background-color: #255188; color: white;">Kirim</button>
        </div>
    </form>
</div>

<div class="text-center text-muted">
    Silahkan cek <strong>notifikasi email</strong> terkait status peminjaman.
</div>

<script>
    new TomSelect("#id_aset",{
        create: false,
        sortField: {
            field: "text",
            direction: "asc"
        }
    });
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const pinjamForm = document.getElementById('pinjamAsetForm');

    if (pinjamForm) {
        pinjamForm.addEventListener('submit', function (e) {
            e.preventDefault();

            Swal.fire({
                title: 'Konfirmasi',
                text: 'Apakah Anda yakin ingin mengirim data?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Yakin',
                cancelButtonText: 'Tidak',
                reverseButtons: true,
                confirmButtonColor: '#255188',
                cancelButtonColor: '#6c757d'
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: 'Menyimpan...',
                        text: 'Mohon tunggu sebentar',
                        didOpen: () => Swal.showLoading(),
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        showConfirmButton: false
                    });
                    setTimeout(() => pinjamForm.submit(), 300);
                }
            });
        });
    }
});
</script>

@endsection
