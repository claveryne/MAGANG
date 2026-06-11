@extends('admin.dashboard')

@section('content')

<style>
    .custom-outline {
        color: #255188;     
        border: 1px solid #255188; 
        background-color: transparent; 
    }

    .custom-outline:hover {
        background-color: #255188; 
        color: white;            
    }

    .pagination .page-link {
        color: #255188 !important;  
    }

    .pagination .page-link:hover {
        background-color: #255188 !important;
        border-color: #255188 !important;
        color: white !important;
    }

    .pagination .page-item.active .page-link {
        background-color: #255188 !important; 
        border-color: #255188 !important;
        color: white !important;
    }

    /* custom field dropdown + search */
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

    select {
        appearance: none;
        -webkit-appearance: none;
        -moz-appearance: none;
    }
</style>

@if(session('success'))
    <div class="toast-container position-fixed top-0 end-0 p-3">
        <div class="toast align-items-center text-white bg-success border-0 show" role="alert">
            <div class="d-flex">
                <div class="toast-body">{{ session('success') }}</div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
    </div>
    @endif

    @if(session('error'))
    <div class="toast-container position-fixed top-0 end-0 p-3">
        <div class="toast align-items-center text-white bg-danger border-0 show" role="alert">
            <div class="d-flex">
                <div class="toast-body">{{ session('error') }}</div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
    </div>
@endif

<h2 class="fw-bold mb-4 text-dark">Data Karyawan Perusahaan</h2>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <button class="btn custom-outline px-4 py-2 rounded-3 shadow-sm"
            data-bs-toggle="modal" data-bs-target="#tambahKaryawanModal">
        <i class="fas fa-plus me-2"></i>Tambah Karyawan
    </button>

    <form action="{{ route('karyawan.index') }}" method="GET" class="d-flex align-items-center gap-2">
        <select name="bulan" class="form-select rounded-pill shadow-sm">
            <option value="">Bulan</option>
            @foreach(range(1,12) as $m)
                <option value="{{ $m }}" {{ $bulan == $m ? 'selected' : '' }}>
                    {{ \Carbon\Carbon::create()->month($m)->translatedFormat('F') }}
                </option>
            @endforeach
        </select>

        <select name="tahun" class="form-select rounded-pill shadow-sm">
            <option value="">Tahun</option>
            @foreach(range(now()->year, now()->year - 10) as $y)
                <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>
                    {{ $y }}
                </option>
            @endforeach
        </select>

        <input id="searchInput" type="text" name="search" value="{{ old('search', $search) }}" 
            class="form-control rounded-pill shadow-sm" placeholder="Cari...">

        <button type="submit" class="btn custom-outline rounded-pill">
            <i class="fa fa-search"></i>
        </button>
    </form>
</div>

<div class="card shadow-sm rounded-4">
    <div class="table-responsive p-2">
        <table id="karyawanTable" class="table table-hover align-middle mb-0">
            <thead style="background-color:#f5f5f5;" class="table table-light fw-semibold">
                <tr class="text-center">
                    <th>No</th>
                    <th>Nama Lengkap</th>
                    <th>Jabatan</th>
                    <th>Status</th>
                    <th>Telepon</th>
                    <th>Detail</th>
                    <th>Ubah</th>
                    <!-- <th>Hapus</th> -->
                </tr>
            </thead>

            <tbody id="karyawanTable">
                @forelse($karyawan as $i => $a)
                <tr class="text-center">
                    <td>{{ $i+1 }}</td>
                    <td>{{ $a->nama_karyawan }}</td>
                    <td>{{ optional($a->detail->whereNull('tglSelesai_jabatan')->first()->jabatan)->nama_jabatan ?? '-' }}</td>
                    <td>
                        <span class="badge 
                            @if($a->status_karyawan === 'Tetap') badge-tetap
                            @elseif($a->status_karyawan === 'Kontrak') badge-kontrak
                            @elseif($a->status_karyawan === 'Magang') badge-magang
                            @else bg-info @endif">
                            {{ $a->status_karyawan }}
                        </span>
                    </td>
                    <td>{{ $a->noTelp_karyawan }}</td>
                    <td>
                        <button 
                            class="btn btn-outline-secondary btn-sm px-3"
                            data-bs-toggle="modal" 
                            data-bs-target="#detailModal" 
                            data-id="{{ $a->id_karyawan }}"
                            data-nama="{{ $a->nama_karyawan }}"
                            data-nik="{{ $a->nik_karyawan }}"
                            data-tempat="{{ $a->tmptLahir_karyawan }}"
                            data-lahir="{{ $a->tglLahir_karyawan }}"
                            data-telpon="{{ $a->noTelp_karyawan }}"
                            data-email="{{ $a->email_karyawan }}"                         
                            data-foto="{{ asset('storage/'.$a->foto_karyawan) }}"
                            data-status="{{ $a->status_karyawan }}"
                            data-masuk="{{ $a->tglMasuk_karyawan }}"
                            data-alamat="{{ $a->alamatDOM_karyawan }}"
                            data-jabatan="{{ $a->detail && $a->detail->count() 
                                        ? $a->detail
                                            ->whereNull('tglSelesai_jabatan')
                                            ->map(fn($dj) => $dj->jabatan->nama_jabatan)
                                            ->implode(', ')
                                        : '-' }}"
                        >
                            Detail
                        </button>
                    </td>
                    <td>
                        <button 
                            class="btn custom-outline btn-sm btn-edit-karyawan"
                            data-id_karyawan="{{ $a->id_karyawan }}"
                            data-nama_karyawan="{{ $a->nama_karyawan }}"
                            data-nik_karyawan="{{ $a->nik_karyawan }}"
                            data-tmptlahir_karyawan="{{ $a->tmptLahir_karyawan }}"
                            data-tgllahir_karyawan="{{ $a->tglLahir_karyawan }}"
                            data-notelp_karyawan="{{ $a->noTelp_karyawan }}"
                            data-email_karyawan="{{ $a->email_karyawan }}"
                            data-alamatktp_karyawan="{{ $a->alamatKTP_karyawan }}"
                            data-alamatdom_karyawan="{{ $a->alamatDOM_karyawan }}"
                            data-gender_karyawan="{{ $a->gender_karyawan }}"
                            data-agama_karyawan="{{ $a->agama_karyawan }}"
                            data-status_karyawan="{{ $a->status_karyawan }}"
                            data-tglmasuk_karyawan="{{ $a->tglMasuk_karyawan }}"
                            data-tglkeluar_karyawan="{{ $a->tglKeluar_karyawan }}"
                            data-jabatan='@json(
                                            $a->detail->map(function($dj) {
                                                return [
                                                    "id_jabatan"        => $dj->id_jabatan,
                                                    "tglMulai_jabatan"  => $dj->tglMulai_jabatan,
                                                    "tglSelesai_jabatan"=> $dj->tglSelesai_jabatan
                                                ];
                                            })
                                        )'
                        >
                            <i class="bi bi-pencil-square fs-5"></i>
                        </button>
                    </td>
                    <!-- <td>
                        <button 
                            class="btn btn-sm btn-delete-karyawan"
                            style="color: #BE1E2D"
                            data-id_karyawan="{{ $a->id_karyawan }}" 
                            data-nama_karyawan="{{ $a->nama_karyawan }}">
                            <i class="bi bi-trash fs-5"></i>
                        </button>
                    </td> -->
                </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted">
                            Belum ada karyawan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="d-flex justify-content-end p-3">
        {{ $karyawan->appends(['search' => request('search')])->links() }}
    </div>
</div>

<div class="modal fade" id="tambahKaryawanModal" tabindex="-1" aria-labelledby="tambahKaryawanLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header" style="background-color:#255188; color:white;">
                <h5 class="modal-title fw-bold">Tambah Karyawan</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="tambahKaryawanForm" action="{{ route('karyawan.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">NIK<span style="color: red;">**</span></label>
                            <input type="text" name="nik_karyawan" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Gender<span style="color: red;">*</span></label>
                            <select name="gender_karyawan" class="form-select" required>
                                <option value="" disabled selected>Pilih Gender</option>
                                <option value="Pria">Pria</option>
                                <option value="Wanita">Wanita</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Foto KTP<span style="color: red;">*</span></label>
                            <input type="file" name="foto_karyawan" class="form-control" required>
                        </div>
                        
                        <div class="col-md-4">
                            <label class="form-label">Nama Lengkap<span style="color: red;">*</span></label>
                            <input type="text" name="nama_karyawan" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Agama<span style="color: red;">*</span></label>
                            <select name="agama_karyawan" class="form-select" required>
                                <option value="" disabled selected>Pilih Agama</option>
                                <option value="Islam">Islam</option>
                                <option value="Kristen">Kristen</option>
                                <option value="Katolik">Katolik</option>
                                <option value="Buddha">Buddha</option>
                                <option value="Hindu">Hindu</option>
                                <option value="Konghucu">Konghucu</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Status Karyawan<span style="color: red;">*</span></label>
                            <select name="status_karyawan" class="form-select" required>
                                <option value="" disabled selected>Pilih Status</option>
                                <option value="Tetap">Tetap</option>
                                <option value="Kontrak">Kontrak</option>
                                <option value="Magang">Magang</option>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Tempat Lahir<span style="color: red;">*</span></label>
                            <input type="text" name="tmptLahir_karyawan" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Nomor Telepon<span style="color: red;">*</span></label>
                            <input type="text" name="noTelp_karyawan" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Tanggal Masuk<span style="color: red;">*</span></label>
                            <input type="date" name="tglMasuk_karyawan" class="form-control" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Tanggal Lahir<span style="color: red;">*</span></label>
                            <input type="date" name="tglLahir_karyawan" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Email Pribadi<span style="color: red;">**</span></label>
                            <input type="email" name="email_karyawan" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Tanggal Keluar</label>
                            <input type="date" name="tglKeluar_karyawan" class="form-control" disabled>
                            <div style="font-size: 13px; color:grey;">Jika terisi, data karyawan tidak akan tampil</div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Alamat KTP<span style="color: red;">*</span></label>
                            <textarea name="alamatKTP_karyawan" class="form-control" required></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Alamat Domisili<span style="color: red;">*</span></label>
                            <textarea name="alamatDOM_karyawan" class="form-control" required></textarea>
                        </div>

                        <div id="jabatan-wrapper">
                            <div class="row mb-3 jabatan-item">
                                <div class="col-md-4">
                                    <label class="form-label">Jabatan<span style="color: red;">*</span></label>
                                    <select class="tomselect-jabatan" name="jabatan[0][id_jabatan]" placeholder="Pilih Jabatan" autocomplete="off" required>
                                        <option value="">Pilih Jabatan</option>
                                        @foreach($jabatan as $j)
                                            <option value="{{ $j->id_jabatan }}">{{ $j->nama_jabatan }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Tanggal Mulai<span style="color: red;">*</span></label>
                                    <input type="date" name="jabatan[0][tglMulai_jabatan]" class="form-control" required>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Tanggal Selesai</label>
                                    <input type="date" name="jabatan[0][tglSelesai_jabatan]" class="form-control" disabled>
                                </div>
                                <div class="col-md-2 d-flex align-items-end">
                                    <button type="button" class="btn btn-outline-danger btn-sm remove-jabatan">Hapus</button>
                                </div>
                            </div>
                        </div>

                        <button type="button" class="btn custom-outline btn-sm" id="add-jabatan">+ Tambah Jabatan</button>
                    </div>
                </div>
                <div class="modal-footer justify-content-between">
                    <div class="row">
                        <small><strong style="color: red;">*  </strong>Wajib diisi</small>
                        <small><strong style="color: red;">** </strong>Wajib diisi dan unik</small>
                        <small>Format tanggal <strong>mm/dd/yyyy</strong></small>
                    </div>
                    <button type="submit" class="btn" style="background-color: #255188; color: white;">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="editKaryawanModal" tabindex="-1" aria-labelledby="editKaryawanLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header" style="background-color:#255188; color:white;">
                <h5 class="modal-title fw-bold">Edit Karyawan</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editKaryawanForm" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="row g-3">
                        <input type="hidden" id="id_karyawan" name="id_karyawan">
                        <div class="col-md-4">
                            <label class="form-label">NIK<span style="color: red;">**</span></label>
                            <input type="text" name="nik_karyawan" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Gender<span style="color: red;">*</span></label>
                            <select name="gender_karyawan" class="form-select" required>
                                <option value="" disabled>Pilih Gender</option>
                                <option value="Pria">Pria</option>
                                <option value="Wanita">Wanita</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Foto KTP<span style="color: red;">*</span></label>
                            <input type="file" name="foto_karyawan" class="form-control">
                        </div>
                        
                        <div class="col-md-4">
                            <label class="form-label">Nama Lengkap<span style="color: red;">*</span></label>
                            <input type="text" name="nama_karyawan" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Agama<span style="color: red;">*</span></label>
                            <select name="agama_karyawan" class="form-select" required>
                                <option value="" disabled>Pilih Agama</option>
                                <option value="Islam">Islam</option>
                                <option value="Kristen">Kristen</option>
                                <option value="Katolik">Katolik</option>
                                <option value="Buddha">Buddha</option>
                                <option value="Hindu">Hindu</option>
                                <option value="Konghucu">Konghucu</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Status Karyawan<span style="color: red;">*</span></label>
                            <select name="status_karyawan" class="form-select" required>
                                <option value="" disabled>Pilih Status</option>
                                <option value="Tetap">Tetap</option>
                                <option value="Kontrak">Kontrak</option>
                                <option value="Magang">Magang</option>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Tempat Lahir<span style="color: red;">*</span></label>
                            <input type="text" name="tmptLahir_karyawan" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Nomor Telepon<span style="color: red;">*</span></label>
                            <input type="text" name="noTelp_karyawan" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Tanggal Masuk<span style="color: red;">*</span></label>
                            <input type="date" name="tglMasuk_karyawan" class="form-control" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Tanggal Lahir<span style="color: red;">*</span></label>
                            <input type="date" name="tglLahir_karyawan" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Email Pribadi<span style="color: red;">**</span></label>
                            <input type="email" name="email_karyawan" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Tanggal Keluar</label>
                            <input type="date" name="tglKeluar_karyawan" class="form-control">
                            <div style="font-size: 13px; color:grey;">Jika terisi, data karyawan tidak akan tampil</div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Alamat KTP<span style="color: red;">*</span></label>
                            <textarea name="alamatKTP_karyawan" class="form-control" required></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Alamat Domisili<span style="color: red;">*</span></label>
                            <textarea name="alamatDOM_karyawan" class="form-control" required></textarea>
                        </div>

                        <div id="jabatan-wrapper-edit"></div>

                        <button type="button" class="btn custom-outline btn-sm" id="add-jabatan-edit">
                            + Tambah Jabatan
                        </button>
                    </div>
                </div>
                <div class="modal-footer justify-content-between">
                    <div class="row">
                        <small><strong style="color: red;">* </strong>Wajib diisi</small>
                        <small><strong style="color: red;">** </strong>Wajib diisi dan unik</small>
                        <small>Format tanggal <strong>mm/dd/yyyy</strong></small>
                    </div>
                    <button type="submit" class="btn" style="background-color: #255188; color: white;">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="deleteKaryawanModal" tabindex="-1" aria-labelledby="deleteKaryawanLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
        <div class="modal-header text-white" style="background-color:#255188">
            <h5 class="modal-title" id="deleteKaryawanLabel">Konfirmasi Hapus</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            Apakah Anda yakin ingin menghapus karyawan <strong id="deleteKaryawanName"></strong>?
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
            <form id="deleteKaryawanForm" method="POST">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">Hapus</button>
            </form>
        </div>
        </div>
    </div>
</div>

<div class="modal fade" id="detailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content shadow-lg border-0 rounded-4">
        <div class="modal-header text-white rounded-top-4" style="background-color: #255188;">
            <h5 class="modal-title fw-bold">Detail Karyawan</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body p-4">
            <div class="row g-4">
            <div class="col-md-5 text-center">
                <img id="karyawanFoto" src="" alt="Foto Karyawan" class="img-fluid rounded shadow-sm border" style="max-height:250px; object-fit:cover;">
            </div>
            <div class="col-md-7">
                <ul class="list-group list-group-flush">
                <li class="list-group-item"><strong>NIK:</strong> <span id="karyawanNIK"></span></li>
                <li class="list-group-item"><strong>Nama Lengkap:</strong> <span id="karyawanNama"></span></li>
                <li class="list-group-item"><strong>Status Karyawan:</strong> <span id="karyawanStatus"></span></li>
                <li class="list-group-item"><strong>Jabatan:</strong> <span id="karyawanJabatan"></span></li>
                <li class="list-group-item"><strong>Tanggal Masuk:</strong> <span id="karyawanMasuk"></span></li>                
                <li class="list-group-item"><strong>Tempat Lahir:</strong> <span id="karyawanTempat"></span></li>
                <li class="list-group-item"><strong>Tanggal Lahir:</strong> <span id="karyawanLahir"></span></li>
                <li class="list-group-item"><strong>Nomor Telepon:</strong> <span id="karyawanTelp"></span></li>
                <li class="list-group-item"><strong>Email Pribadi:</strong> <span id="karyawanEmail"></span></li>
                <li class="list-group-item"><strong>Alamat Domisili:</strong> <span id="karyawanAlamat"></span></li>
                </ul>
            </div>
            </div>
        </div>
        </div>
    </div>
<!-- </div> -->

<script>
document.addEventListener('DOMContentLoaded', function () {
    const editForm = document.getElementById('editKaryawanForm');

    if (editForm) {
        editForm.addEventListener('submit', function (e) {
            e.preventDefault();

            Swal.fire({
                title: 'Konfirmasi',
                text: 'Apakah Anda yakin ingin mengubah data?',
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
                    setTimeout(() => editForm.submit(), 300);
                }
            });
        });
    }
});
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const tambahForm = document.getElementById('tambahKaryawanForm');

    if (tambahForm) {
        tambahForm.addEventListener('submit', function (e) {
            e.preventDefault();

            Swal.fire({
                title: 'Konfirmasi',
                text: 'Apakah Anda yakin ingin menambah data?',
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
                    setTimeout(() => tambahForm.submit(), 300);
                }
            });
        });
    }
});
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const wrapper = document.getElementById('jabatan-wrapper');
    const addButton = document.getElementById('add-jabatan');
    let jabatanIndex = 1;

    function updateRemoveButtonState() {
        const items = wrapper.querySelectorAll('.jabatan-item');
        items.forEach((item) => {
            const removeBtn = item.querySelector('.remove-jabatan');
            const selesaiInput = item.querySelector('[name*="[tglSelesai_jabatan]"]');
            item.querySelectorAll('.error-msg').forEach(e => e.remove());

            if (items.length === 1) {
                removeBtn.hidden = true;
                selesaiInput.disabled = true;
                const error = document.createElement('small');
                error.classList.add('text-danger', 'error-msg');
                error.textContent = 'Minimal harus ada 1 jabatan aktif.';
                selesaiInput.insertAdjacentElement('afterend', error);
            } else {
                removeBtn.hidden = false;
                selesaiInput.disabled = false;
            }
        });
    }

    addButton.addEventListener('click', function () {
        const newItem = document.createElement('div');
        newItem.classList.add('row', 'mb-3', 'jabatan-item');

        newItem.innerHTML = `
            <div class="col-md-4">
                <label class="form-label">Jabatan<span style="color:red">*</span></label>
                <select class="tomselect-jabatan" name="jabatan[${jabatanIndex}][id_jabatan]" required>
                    <option value="">Pilih Jabatan</option>
                    @foreach($jabatan as $j)
                        <option value="{{ $j->id_jabatan }}">{{ $j->nama_jabatan }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Tanggal Mulai<span style="color:red">*</span></label>
                <input type="date" name="jabatan[${jabatanIndex}][tglMulai_jabatan]" class="form-control" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Tanggal Selesai</label>
                <input type="date" name="jabatan[${jabatanIndex}][tglSelesai_jabatan]" class="form-control">
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button type="button" class="btn btn-outline-danger btn-sm remove-jabatan">Hapus</button>
            </div>
        `;

        wrapper.appendChild(newItem);

        initTomSelect(newItem);
        jabatanIndex++;

        wrapper.addEventListener('click', function (e) {
            if (e.target.classList.contains('remove-jabatan')) {
                const row = e.target.closest('.jabatan-item');
                const items = wrapper.querySelectorAll('.jabatan-item');
                
                if (items.length === 1) return; // Tidak boleh hapus kalau hanya 1 jabatan

                Swal.fire({
                    title: 'Yakin ingin menghapus?',
                    text: 'Data jabatan ini akan dihapus dari form.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, Hapus',
                    cancelButtonText: 'Batal',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        row.remove();
                        updateRemoveButtonState();
                        Swal.fire({
                            title: 'Terhapus!',
                            text: 'Jabatan berhasil dihapus.',
                            icon: 'success',
                            timer: 1200,
                            showConfirmButton: false
                        });
                    }
                });
            }
        });

        updateRemoveButtonState();
    });

    initTomSelect();
    updateRemoveButtonState();
});
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const wrapper    = document.getElementById('jabatan-wrapper-edit');
    const addButton  = document.getElementById('add-jabatan-edit');
    const jabatanOptions = @json($jabatan);

    // Validasi 1 jabatan aktif
    function updateTanggalSelesaiAvailability() {
        const items = wrapper.querySelectorAll('.jabatan-item');

        items.forEach(item => item.querySelectorAll('.error-msg').forEach(e => e.remove()));

        if (items.length === 1) {
            const item = items[0];
            const selesai = item.querySelector('[name*="[tglSelesai_jabatan]"]');
            const remove  = item.querySelector('.remove-jabatan');

            if (selesai) selesai.disabled = true;
            if (remove)  remove.disabled = true;

            if (selesai) {
                const error = document.createElement('small');
                error.className = 'text-danger error-msg';
                error.textContent = 'Minimal harus ada 1 jabatan aktif.';
                selesai.after(error);
            }
        } else {
            items.forEach(item => {
                const selesai = item.querySelector('[name*="[tglSelesai_jabatan]"]');
                const remove  = item.querySelector('.remove-jabatan');
                if (selesai) selesai.disabled = false;
                if (remove)  remove.disabled = false;
            });
        }
    }

    function attachRemoveButtonEvents() {
        wrapper.querySelectorAll('.remove-jabatan').forEach(btn => {
            btn.onclick = function () {
                const row = this.closest('.jabatan-item');

                Swal.fire({
                    title: 'Yakin hapus jabatan ini?',
                    text: 'Data baru ini akan dihapus dari form.',
                    icon: 'warning',
                    showCancelButton: true,
                    reverseButtons: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, hapus',
                    cancelButtonText: 'Batal'
                }).then(res => {
                    if (res.isConfirmed) {
                        row.style.opacity = '0';
                        setTimeout(() => {
                            row.remove();
                            updateTanggalSelesaiAvailability();
                        }, 300);
                    }
                });
            };
        });
    }

    document.querySelectorAll('.btn-edit-karyawan').forEach(btn => {
        btn.addEventListener('click', function () {

            const form = document.getElementById('editKaryawanForm');
            form.reset();
            wrapper.innerHTML = '';

            form.querySelector('[name="id_karyawan"]').value = this.dataset.id_karyawan;
            form.querySelector('[name="nama_karyawan"]').value = this.dataset.nama_karyawan;
            form.querySelector('[name="nik_karyawan"]').value = this.dataset.nik_karyawan;
            form.querySelector('[name="tmptLahir_karyawan"]').value = this.dataset.tmptlahir_karyawan;
            form.querySelector('[name="tglLahir_karyawan"]').value = this.dataset.tgllahir_karyawan;
            form.querySelector('[name="noTelp_karyawan"]').value = this.dataset.notelp_karyawan;
            form.querySelector('[name="email_karyawan"]').value = this.dataset.email_karyawan;
            form.querySelector('[name="alamatKTP_karyawan"]').value = this.dataset.alamatktp_karyawan;
            form.querySelector('[name="alamatDOM_karyawan"]').value = this.dataset.alamatdom_karyawan;
            form.querySelector('[name="gender_karyawan"]').value = this.dataset.gender_karyawan;
            form.querySelector('[name="agama_karyawan"]').value = this.dataset.agama_karyawan;
            form.querySelector('[name="status_karyawan"]').value = this.dataset.status_karyawan;
            form.querySelector('[name="tglMasuk_karyawan"]').value = this.dataset.tglmasuk_karyawan;
            form.querySelector('[name="tglKeluar_karyawan"]').value = this.dataset.tglkeluar_karyawan;
            form.action = `/admin/karyawan/${this.dataset.id_karyawan}`;

            // Jabatan dari Database
            const jabatanData = JSON.parse(this.dataset.jabatan || '[]');

            jabatanData.forEach((j, i) => {
                const options = jabatanOptions.map(o =>
                    `<option value="${o.id_jabatan}" ${o.id_jabatan == j.id_jabatan ? 'selected' : ''}>${o.nama_jabatan}</option>`
                ).join('');

                const selesai = j.tglSelesai_jabatan;

                wrapper.insertAdjacentHTML('beforeend', `
                    <div class="row mb-3 jabatan-item">
                        <div class="col-md-4">
                            <label class="form-label">Jabatan<span class="text-danger">*</span></label>
                            <select class="tomselect-jabatan" name="jabatan[${i}][id_jabatan]" ${selesai ? 'disabled' : ''} required>
                                <option value="">Pilih Jabatan</option>
                                ${options}
                            </select>
                            ${selesai ? `<input type="hidden" name="jabatan[${i}][id_jabatan]" value="${j.id_jabatan}">` : ''}
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Tanggal Mulai<span style="color: red;">*</span></label>
                            <input type="date" class="form-control" name="jabatan[${i}][tglMulai_jabatan]" value="${j.tglMulai_jabatan}" ${selesai ? 'readonly' : ''}>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Tanggal Selesai</label>
                            <input type="date" class="form-control" name="jabatan[${i}][tglSelesai_jabatan]" value="${j.tglSelesai_jabatan || ''}" ${selesai ? 'readonly' : ''}>
                        </div>
                    </div>
                `);
            });

            initTomSelect(wrapper);
            updateTanggalSelesaiAvailability();

            new bootstrap.Modal(document.getElementById('editKaryawanModal')).show();
        });
    });

    // Tambah jabatan baru
    addButton.addEventListener('click', function () {

        const index = wrapper.querySelectorAll('.jabatan-item').length;

        const options = jabatanOptions.map(o =>
            `<option value="${o.id_jabatan}">${o.nama_jabatan}</option>`
        ).join('');

        wrapper.insertAdjacentHTML('beforeend', `
            <div class="row mb-3 jabatan-item">
                <div class="col-md-4">
                    <label class="form-label">Jabatan<span class="text-danger">*</span></label>
                    <select class="tomselect-jabatan" name="jabatan[${index}][id_jabatan]" required>
                        <option value="">Pilih Jabatan</option>
                        ${options}
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Tanggal Mulai<span style="color: red;">*</span></label>
                    <input type="date" class="form-control" name="jabatan[${index}][tglMulai_jabatan]">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Tanggal Selesai</label>
                    <input type="date" class="form-control" name="jabatan[${index}][tglSelesai_jabatan]">
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="button" class="btn btn-outline-danger btn-sm remove-jabatan">Hapus</button>
                </div>
            </div>
        `);

        initTomSelect(wrapper);
        attachRemoveButtonEvents();
        updateTanggalSelesaiAvailability();
    });

    // Tanggal selesai
    wrapper.addEventListener('change', function (e) {
        if (e.target.name && e.target.name.includes('[tglSelesai_jabatan]')) {
            updateTanggalSelesaiAvailability();
        }
    });

});
</script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
    const deleteButtons = document.querySelectorAll('.btn-delete-karyawan');
    const deleteForm    = document.getElementById('deleteKaryawanForm');
    const deleteName    = document.getElementById('deleteKaryawanName');

    deleteButtons.forEach(button => {
        button.addEventListener('click', function () {
        const id   = this.dataset.id_karyawan;
        const name = this.dataset.nama_karyawan;

        deleteName.textContent = name;

        deleteForm.action = `/admin/karyawan/${id}`;

        const modal = new bootstrap.Modal(document.getElementById('deleteKaryawanModal'));
        modal.show();
        });
    });
    });
</script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
    const detailModal = document.getElementById('detailModal');
    detailModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;

        const nama = button.getAttribute('data-nama');
        const nik = button.getAttribute('data-nik');
        const masuk = button.getAttribute('data-masuk');
        const tempat = button.getAttribute('data-tempat');
        const lahir = button.getAttribute('data-lahir');
        const telpon = button.getAttribute('data-telpon');
        const email = button.getAttribute('data-email');
        const foto = button.getAttribute('data-foto');
        const status = button.getAttribute('data-status');
        const jabatan = button.getAttribute('data-jabatan') || '-';
        const alamat = button.getAttribute('data-alamat');

        function formatTanggal(tanggal) {
            const options = { day: 'numeric', month: 'long', year: 'numeric' };
            return new Date(tanggal).toLocaleDateString('id-ID', options);
        }

        document.getElementById('karyawanNama').textContent = nama;
        document.getElementById('karyawanNIK').textContent = nik;
        document.getElementById('karyawanMasuk').textContent = formatTanggal(masuk);
        document.getElementById('karyawanStatus').textContent = status;
        document.getElementById('karyawanJabatan').textContent = jabatan;
        document.getElementById('karyawanTempat').textContent = tempat;
        document.getElementById('karyawanLahir').textContent = formatTanggal(lahir);
        document.getElementById('karyawanTelp').textContent = telpon;
        document.getElementById('karyawanEmail').textContent = email;
        document.getElementById('karyawanAlamat').textContent = alamat;
        document.getElementById('karyawanFoto').setAttribute('src', foto);
    });
    });
</script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (document.querySelector('.toast')) {
            var toastElement = document.querySelector('.toast');
            var toast = new bootstrap.Toast(toastElement);
            toast.show();
        }
    });
</script>

<script>
window.initTomSelect = function (container = document) {
    container.querySelectorAll('select.tomselect-jabatan').forEach(select => {

        if (select.tomselect) return;

        new TomSelect(select, {
            create: false,
            sortField: {
                field: "text",
                direction: "asc"
            }
        });
    });
};
</script>

@endsection
