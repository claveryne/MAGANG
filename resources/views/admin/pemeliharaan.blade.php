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

    .custom-outline-danger {
        color: white;
        border: 1px solid #BE1E2D;
        background-color: #BE1E2D;
    }

    .custom-outline-danger:hover {
        background-color: #9c0514;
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

<h2 class="fw-bold mb-4 text-dark">Data Pemeliharaan Aset</h2>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <button class="btn custom-outline px-4 py-2 rounded-3 shadow-sm"
            data-bs-toggle="modal" data-bs-target="#tambahPemeliharaanModal">
            <i class="fas fa-plus me-2"></i>Tambah Pemeliharaan
    </button>

    <div class="d-flex justify-content-end gap-2">
        <form action="{{ route('pemeliharaan.index') }}" method="GET" class="d-flex align-items-center gap-2">
            <select name="jenis_pemeliharaan" class="form-select rounded-pill shadow-sm">
                <option value="">Jenis</option>
                <option value="Servis" {{ request('jenis_pemeliharaan') == 'Servis' ? 'selected' : '' }}>Servis</option>
                <option value="Penggantian" {{ request('jenis_pemeliharaan') == 'Penggantian' ? 'selected' : '' }}>Penggantian</option>
                <option value="Servis & Penggantian" {{ request('jenis_pemeliharaan') == 'Servis & Penggantian' ? 'selected' : '' }}>Servis & Penggantian</option>
            </select>

            <input id="searchInput" type="text" name="search" value="{{ old('search', $search) }}" 
                class="form-control rounded-pill shadow-sm" placeholder="Cari...">

            <button type="submit" class="btn custom-outline rounded-pill">
                <i class="fa fa-search"></i>
            </button>
        </form>
        <button class="btn custom-outline-danger rounded-pill"
            data-bs-toggle="modal" data-bs-target="#laporanPemeliharaanModal">
            <i class="bi bi-file-earmark-pdf"></i>
        </button>
    </div>
</div>

<div class="card shadow-sm rounded-4">
    <div class="table-responsive p-2">
        <table class="table table-hover align-middle mb-0">
            <thead style="background-color:#f5f5f5;" class="table table-light fw-semibold">
                <tr class="text-center">
                    <th>No</th>
                    <th>Nama Aset</th>
                    <th>Tanggal Mulai</th>
                    <th>Tanggal Selesai</th>
                    <th>Biaya Pemeliharaan</th>
                    <th>Jenis Pemeliharaan</th>
                    <th>Ubah</th>
                    <!-- <th>Hapus</th> -->
                </tr>
            </thead>

            <tbody id="pemeliharaanTable">
                @forelse($pemeliharaan as $i => $a)
                <tr class="text-center">
                    <td>{{ $i+1 }}</td>
                    <td>{{ $a->aset->nama_aset }}</td>
                    <td>{{ $a->tanggal_mulai ? \Carbon\Carbon::parse($a->tanggal_mulai)->translatedFormat('d F Y') : '-' }}</td>
                    <td>{{ $a->tanggal_selesai ? \Carbon\Carbon::parse($a->tanggal_selesai)->translatedFormat('d F Y') : '-' }}</td>
                    <td>{{ $a->biaya_pemeliharaan ? 'Rp ' . number_format($a->biaya_pemeliharaan, 0, ',', '.') . ',-' : '-' }}</td>
                    <td>    
                        @php
                            $badgeClass = match($a->jenis_pemeliharaan) {
                                'Servis' => '#BE1E2D',
                                'Penggantian' => '#255188',
                                'Servis & Penggantian' => '#000000',
                                default => '#F1F1F1'
                            };
                        @endphp
                        <span 
                            class="badge"
                            style="
                                background-color: transparent;
                                color: {{ $badgeClass }};
                                border: 1px solid {{ $badgeClass }};
                                padding: 5px;
                                font-size: 13px;
                                font-weight: 550;
                                border-radius: 8px;
                                width: 140px;
                            "
                        >
                            {{ $a->jenis_pemeliharaan }}
                        </span>
                    <td>
                        <button 
                            class="btn custom-outline btn-sm btn-edit-pemeliharaan"
                            data-id_pemeliharaan="{{ $a->id_pemeliharaan }}"
                            data-id_aset="{{ $a->aset->id_aset }}"
                            data-nama_aset="{{ $a->aset->nama_aset }}"
                            data-tanggal_mulai="{{ $a->tanggal_mulai }}"
                            data-tanggal_selesai="{{ $a->tanggal_selesai }}"
                            data-biaya_pemeliharaan="{{ $a->biaya_pemeliharaan }}"
                            data-jenis_pemeliharaan="{{ $a->jenis_pemeliharaan }}"
                            data-keterangan="{{ $a->keterangan }}"
                        >
                            <i class="bi bi-pencil-square fs-5"></i>
                        </button>
                    </td>
                    <!-- <td>
                        <button 
                            class="btn btn-sm btn-delete-pemeliharaan"
                            style="color: #BE1E2D"
                            data-id_pemeliharaan="{{ $a->id_pemeliharaan }}" 
                            data-nama_aset="{{ $a->aset->nama_aset }}">
                            <i class="bi bi-trash fs-5"></i>
                        </button>
                    </td> -->
                </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted">
                            Belum ada pemeliharaan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="justify-content-center p-3">
    {{ $pemeliharaan->appends(['search' => request('search')])->links() }}
    </div>
</div>

<div class="modal fade" id="tambahPemeliharaanModal" tabindex="-1" aria-labelledby="tambahPemeliharaanLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header" style="background-color:#255188; color:white;">
                <h5 class="modal-title fw-bold">Tambah Pemeliharaan</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="tambahPemeliharaanForm" action="{{ route('pemeliharaan.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <label class="form-label">Status Aset<span style="color: red;">*</span></label>
                            <select name="status_aset" id="status_aset" class="form-select">
                                <option value="" disabled selected>Pilih Status</option>
                                <option value="Tersedia">Tersedia</option>
                                <option value="Terpinjam">Terpinjam</option>
                            </select>
                        </div>

                        <div class="col-md-6" id="aset-tersedia" style="display:none;">
                            <label class="form-label">Nama Aset<span style="color: red;">*</span></label>
                            <select name="id_aset" id="id_aset_tersedia" placeholder="Pilih Aset" autocomplete="off">
                                <option value="" disabled selected>Pilih Aset</option>
                                @foreach($asetTersedia as $a)
                                    <option value="{{ $a->id_aset }}">{{ $a->nama_aset }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6" id="aset-terpinjam" style="display:none;">
                            <label class="form-label">Nama Aset<span style="color: red;">*</span></label>
                            <select name="id_aset" id="id_aset_terpinjam" placeholder="Pilih Aset" autocomplete="off">
                                <option value="" disabled selected>Pilih Aset</option>
                                @foreach($asetTerpinjam as $a)
                                    <option value="{{ $a->id_aset }}">{{ $a->nama_aset }} - {{ optional($a->peminjamanAktif?->karyawan)->nama_karyawan ?? '-' }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-md-6">
                            <label class="form-label">Jenis Pemeliharaan<span style="color: red;">*</span></label>
                            <select name="jenis_pemeliharaan" class="form-select" required>
                                <option value="" disabled selected>Pilih Jenis</option>
                                <option value="Servis">Servis</option>
                                <option value="Penggantian">Penggantian</option>
                                <option value="Servis & Penggantian">Servis & Penggantian</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Biaya Pemeliharaan <small style="color: grey;">(contoh: 150000)</small></label>
                            <input type="number" name="biaya_pemeliharaan" class="form-control">
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-md-6">
                            <label class="form-label">Tanggal Mulai<span style="color: red;">*</span></label>
                            <input type="date" name="tanggal_mulai" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Tanggal Selesai</label>
                            <input type="date" name="tanggal_selesai" class="form-control" disabled>
                            <div style="font-size: 13px; color:grey;">Jika terisi, status pemeliharaan "Selesai"</div>
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-12">
                            <label class="form-label">Bukti Pemeliharaan</label>
                            <input type="file" name="foto_bukti" class="form-control" disabled>
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-12">
                            <label class="form-label">Keterangan</label>
                            <textarea name="keterangan" class="form-control" rows="3"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer justify-content-between">
                    <div class="row">
                        <small><strong style="color: red;">* </strong>Wajib diisi</small>
                        <small>Format tanggal <strong>mm/dd/yyyy</strong></small>
                    </div>
                    <button type="submit" class="btn" style="background-color: #255188; color: white;">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="editPemeliharaanModal" tabindex="-1" aria-labelledby="editPemeliharaanLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header" style="background-color:#255188; color:white;">
                <h5 class="modal-title fw-bold">Edit Pemeliharaan</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editPemeliharaanForm" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="row">
                        <div class="row">
                            <div class="col-12">
                                <label class="form-label">Nama Aset<span style="color: red;">*</span></label>
                                <input type="text" id="edit_nama_aset" class="form-control" readonly>
                                <input type="hidden" id="edit_id_aset" name="edit_id_aset">
                            </div>                            
                        </div>

                        <div class="row mt-3">
                            <div class="col-md-6">
                                <label class="form-label">Jenis Pemeliharaan<span style="color: red;">*</span></label>
                                <select name="jenis_pemeliharaan" class="form-select" required>
                                    <option value="" disabled>Pilih Jenis</option>
                                    <option value="Servis">Servis</option>
                                    <option value="Penggantian">Penggantian</option>
                                    <option value="Servis & Penggantian">Servis & Penggantian</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Biaya Pemeliharaan <small style="color: grey;">(contoh: 150000)</small></label>
                                <input type="number" name="biaya_pemeliharaan" class="form-control">
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-md-6">
                                <label class="form-label">Tanggal Mulai<span style="color: red;">*</span></label>
                                <input type="date" name="tanggal_mulai" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Tanggal Selesai</label>
                                <input type="date" name="tanggal_selesai" class="form-control">
                                <div style="font-size: 13px; color:grey;">Jika terisi, status pemeliharaan "Selesai"</div>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-12">
                                <label class="form-label">Bukti Pemeliharaan</label>
                                <input type="file" name="foto_bukti" class="form-control">
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-12">
                                <label class="form-label">Keterangan</label>
                                <textarea name="keterangan" class="form-control" rows="3"></textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer justify-content-between">
                    <div class="row">
                        <small><strong style="color: red;">* </strong>Wajib diisi</small>
                        <small>Format tanggal <strong>mm/dd/yyyy</strong></small>
                    </div>
                    <button type="submit" class="btn" style="background-color: #255188; color: white;">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="laporanPemeliharaanModal" tabindex="-1" aria-labelledby="laporanPemeliharaanLabel" aria-hidden="true">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-header" style="background-color:#255188; color:white;">
                <h5 class="modal-title fw-bold">Laporan Pemeliharaan</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="laporanPemeliharaanForm" action="{{ route('pemeliharaan.laporan') }}" method="GET" target="_blank" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="col-12">
                            <label class="form-label">Bulan<span style="color: red;">*</span></label>
                            <select name="bulan" class="form-select" required>
                                <option value="" disabled selected>Bulan</option>
                                @for ($i = 1; $i <= 12; $i++)
                                    <option value="{{ $i }}">
                                        {{ \Carbon\Carbon::create()->month($i)->translatedFormat('F') }}
                                    </option>
                                @endfor
                            </select>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-12">
                            <label class="form-label">Tahun<span style="color: red;">*</span></label>
                            <select name="tahun" class="form-select" required>
                                <option value="" disabled selected>Tahun</option>
                                @for ($y = now()->year; $y >= now()->year - 5; $y--)
                                    <option value="{{ $y }}">{{ $y }}</option>
                                @endfor
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer justify-content-between">
                    <small><strong style="color: red;">* </strong>Wajib diisi</small>
                    <button type="submit" class="btn" style="background-color: #BE1E2D; color: white;">Cetak PDF</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="deletePemeliharaanModal" tabindex="-1" aria-labelledby="deletePemeliharaanLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
        <div class="modal-header text-white" style="background-color:#255188">
            <h5 class="modal-title" id="deletePemeliharaanLabel">Konfirmasi Hapus</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            Apakah Anda yakin ingin menghapus pemeliharaan aset <strong id="deletePemeliharaanName"></strong>?
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
            <form id="deletePemeliharaanForm" method="POST">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">Hapus</button>
            </form>
        </div>
        </div>
    </div>
<!-- </div> -->

<script>
document.addEventListener('DOMContentLoaded', function () {
    const editForm = document.getElementById('editPemeliharaanForm');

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
    const tambahForm = document.getElementById('tambahPemeliharaanForm');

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
    const deleteButtons = document.querySelectorAll('.btn-delete-pemeliharaan');
    const deleteForm = document.getElementById('deletePemeliharaanForm');
    const deleteName = document.getElementById('deletePemeliharaanName');

    deleteButtons.forEach(button => {
        button.addEventListener('click', function () {
        const id   = this.dataset.id_pemeliharaan;
        const name = this.dataset.nama_aset;

        deleteName.textContent = name;

        deleteForm.action = `/admin/pemeliharaan/${id}`;

        const modal = new bootstrap.Modal(document.getElementById('deletePemeliharaanModal'));
        modal.show();
        });
    });
    });
</script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const editButtons = document.querySelectorAll('.btn-edit-pemeliharaan');
        const editForm = document.getElementById('editPemeliharaanForm');
        const editNamaAset = document.getElementById('edit_nama_aset');
        const editIdAset = document.getElementById('edit_id_aset');
        const tanggalMulai = editForm.querySelector('[name="tanggal_mulai"]');
        const tanggalSelesai = editForm.querySelector('[name="tanggal_selesai"]');
        const biayaPemeliharaan = editForm.querySelector('[name="biaya_pemeliharaan"]');
        const jenisPemeliharaan = editForm.querySelector('[name="jenis_pemeliharaan"]');
        const keterangan = editForm.querySelector('[name="keterangan"]');

        editButtons.forEach(button => {
            button.addEventListener('click', function () {
                editForm.reset();
                editIdAset.value = '';
                editNamaAset.value = '';
                tanggalMulai.value = '';
                tanggalSelesai.value = '';
                biayaPemeliharaan.value = '';
                jenisPemeliharaan.value = '';
                keterangan.value = '';

                const id = this.dataset.id_pemeliharaan;
                const idAset = this.dataset.id_aset;
                const namaAset = this.dataset.nama_aset;
                const tanggalM = this.dataset.tanggal_mulai;
                const tanggalS = this.dataset.tanggal_selesai;
                const biaya = this.dataset.biaya_pemeliharaan;
                const jenis = this.dataset.jenis_pemeliharaan;
                const ket = this.dataset.keterangan;

                if (idAset) {
                    editNamaAset.value = namaAset;
                    editIdAset.value   = idAset;
                }

                editForm.action = `/admin/pemeliharaan/${id}`;

                if (tanggalM) tanggalMulai.value = tanggalM;
                if (tanggalS) tanggalSelesai.value = tanggalS;
                if (biaya) biayaPemeliharaan.value = biaya;
                if (jenis) jenisPemeliharaan.value = jenis;
                if (ket) keterangan.value = ket;

                const modal = new bootstrap.Modal(document.getElementById('editPemeliharaanModal'));
                modal.show();
            });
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
    new TomSelect("#id_aset_tersedia",{
        create: false,
        sortField: {
            field: "text",
            direction: "asc"
        }
    });
</script>

<script>
    new TomSelect("#id_aset_terpinjam",{
        create: false,
        sortField: {
            field: "text",
            direction: "asc"
        }
    });
</script>

<script>
    document.getElementById('status_aset').addEventListener('change', function () {
        const tersedia  = document.getElementById('aset-tersedia');
        const terpinjam = document.getElementById('aset-terpinjam');

        tersedia.style.display  = 'none';
        terpinjam.style.display = 'none';

        if (this.value === 'Tersedia') {
            tersedia.style.display = 'block';
        }

        if (this.value === 'Terpinjam') {
            terpinjam.style.display = 'block';
        }
    });
</script>

@endsection
