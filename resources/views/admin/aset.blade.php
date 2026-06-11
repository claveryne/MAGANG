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
</style>

<!-- Alert dari action sukses atau gagal -->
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

<h2 class="fw-bold mb-4 text-dark">Data Aset Perusahaan</h2>

<div class="card shadow-sm rounded-4 mb-4">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h6 class="fw-bold mb-0">Aset Tersedia</h6>
        </div>
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
            <thead class="table table-light text-muted small">
                <tr>
                <th>No</th>
                <th>Nama Aset</th>
                <th>Nomor Aset</th>
                <th>Jenis Aset</th>
                <th>Pemakaian</th>
                </tr>
            </thead>
            <tbody>
                @forelse($statusTersedia as $i => $item)
                <tr>
                <td>{{ $i+1 }}</td>
                <td>{{ $item->nama_aset }}</td>
                <td>{{ $item->no_aset }}</td>
                <td>
                    @php
                        $badgeClass = match($item->jenis_aset) {
                            'Electronic' => '#255188',
                            'Hardware' => '#BE1E2D',
                            'Furniture' => '#000000',
                            default => '#F1F1F1'
                        };
                    @endphp
                    <span 
                        class="badge {{ $badgeClass }}"
                        style="
                            background-color: transparent;
                            color: {{ $badgeClass }};
                            border: 1px solid {{ $badgeClass }};
                            padding: 5px;
                            font-size: 13px;
                            font-weight: 550;
                            border-radius: 8px;
                            width: 80px;
                        "
                    >
                        {{ $item->jenis_aset }}
                    </span>
                </td>
                <td>{{ $item->pemakaian_aset }}</td>
                </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted">
                            Belum ada aset tersedia.
                        </td>
                    </tr>
                @endforelse
            </tbody>
            </table>
        </div>
        <div class="justify-content-end p-3">
            {{ $statusTersedia->appends(request()->query())->links() }}
        </div>
    </div>
</div>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <button class="btn custom-outline px-4 py-2 rounded-3 shadow-sm"
            data-bs-toggle="modal" data-bs-target="#tambahAsetModal">
            <i class="fas fa-plus me-2"></i>Tambah Aset
    </button>
    <form action="{{ route('aset.index') }}" method="GET" class="d-flex align-items-center gap-2 mb-3">
        <select name="jenis_aset" class="form-select rounded-pill shadow-sm">
            <option value="">Jenis</option>
            <option value="Electronic" {{ request('jenis_aset') == 'Electronic' ? 'selected' : '' }}>Electronic</option>
            <option value="Hardware" {{ request('jenis_aset') == 'Hardware' ? 'selected' : '' }}>Hardware</option>
            <option value="Furniture" {{ request('jenis_aset') == 'Furniture' ? 'selected' : '' }}>Furniture</option>
        </select>

        <select name="status_aset" class="form-select rounded-pill shadow-sm">
            <option value="">Status</option>
            <option value="Tersedia" {{ request('status_aset') == 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
            <option value="Terpinjam" {{ request('status_aset') == 'Terpinjam' ? 'selected' : '' }}>Terpinjam</option>
            <option value="Pemeliharaan" {{ request('status_aset') == 'Pemeliharaan' ? 'selected' : '' }}>Pemeliharaan</option>
        </select>

        <input id="searchInput" type="text" name="search" value="{{ old('search', $search) }}" 
            class="form-control rounded-pill shadow-sm" placeholder="Cari...">

        <button type="submit" class="btn custom-outline rounded-pill">
            <i class="fa fa-search"></i>
        </button>
    </form>
</div>

<div class="card shadow-sm rounded-4 p-2">
    <div class="table-responsive">
        <table id="asetTable" class="table table-hover align-middle mb-0">
            <thead style="background-color:#f5f5f5;" class="table table-light fw-semibold">
                <tr class="text-center">
                    <th>No</th>
                    <th>Nomor Aset</th>
                    <th>Nama Aset</th>
                    <th>Jenis Aset</th>
                    <th>Status Aset</th>
                    <th>Detail</th>
                    <th>Ubah</th>
                    <th>Laporan</th>
                    <!-- <th>Hapus</th> -->
                </tr>
            </thead>

            <tbody id="asetTable">
                @forelse($aset as $i => $a)
                <tr class="text-center">
                    <td>{{ $i+1 }}</td>
                    <td>{{ $a->no_aset }}</td>
                    <td>{{ $a->nama_aset }}</td>
                    <td>
                        @php
                            $badgeClass = match($a->jenis_aset) {
                                'Electronic' => '#255188',
                                'Hardware' => '#BE1E2D',
                                'Furniture' => '#000000',
                                default => '#F1F1F1'
                            };
                        @endphp
                        <span 
                        class="badge {{ $badgeClass }}"
                        style="
                            background-color: transparent;
                            color: {{ $badgeClass }};
                            border: 1px solid {{ $badgeClass }};
                            padding: 5px;
                            font-size: 13px;
                            font-weight: 550;
                            border-radius: 8px;
                            width: 80px;
                        "
                    >
                        {{ $a->jenis_aset }}
                    </span>
                    </td>
                    <td>{{ $a->status_aset }}</td>
                    <td>
                        <button 
                            class="btn btn-outline-secondary btn-sm px-3"
                            data-bs-toggle="modal" 
                            data-bs-target="#detailModal" 
                            data-id="{{ $a->id_aset }}"
                            data-nama="{{ $a->nama_aset }}"
                            data-nomor="{{ $a->no_aset }}"
                            data-jenis="{{ $a->jenis_aset }}"
                            data-pemakaian="{{ $a->pemakaian_aset }}"
                            data-merk="{{ $a->merk }}"
                            data-serial="{{ $a->serial_number }}"                         
                            data-foto="{{ asset('storage/'.$a->foto_aset) }}"
                            data-operating="{{ optional($a->detaile)->operating_system }}"
                            data-system="{{ optional($a->detaile)->system_model }}"
                            data-processor="{{ optional($a->detaile)->processor }}"
                            data-memory="{{ optional($a->detaile)->memory }}"
                            data-warna="{{ optional($a->detailf)->warna }}"
                            data-tempatf="{{ optional($a->detailf)->tempatF }}"
                            data-tempat="{{ optional($a->detailh)->tempat }}"
                            data-keterangan="{{ $a->keterangan }}"
                        >
                            Detail
                        </button>
                    </td>
                    <td>
                        <button 
                            class="btn custom-outline btn-sm btn-edit-aset"
                            data-id_aset="{{ $a->id_aset }}"
                            data-nama_aset="{{ $a->nama_aset }}"
                            data-status_aset="{{ $a->status_aset }}"
                            data-hargabeli_aset="{{ $a->hargaBeli_aset }}"
                            data-no_aset="{{ $a->no_aset }}"
                            data-pemakaian_aset="{{ $a->pemakaian_aset }}"
                            data-golongan_aset="{{ $a->golongan_aset }}"
                            data-tglbeli_aset="{{ $a->tglBeli_aset }}"
                            data-umur_manfaat="{{ $a->umur_manfaat }}"
                            data-asal_aset="{{ $a->asal_aset }}"
                            data-serial_number="{{ $a->serial_number }}"
                            data-depresiasi_aset="{{ $a->depresiasi_aset }}"
                            data-jenis_aset="{{ $a->jenis_aset }}"
                            data-merk="{{ $a->merk }}"
                            data-hargajual_aset="{{ $a->hargaJual_aset }}"
                            data-operating_system="{{ optional($a->detaile)->operating_system }}"
                            data-system_model="{{ optional($a->detaile)->system_model }}"
                            data-processor="{{ optional($a->detaile)->processor }}"
                            data-memory="{{ optional($a->detaile)->memory }}"
                            data-tempat="{{ optional($a->detailh)->tempat }}"
                            data-warna="{{ optional($a->detailf)->warna }}"
                            data-tempatf="{{ optional($a->detailf)->tempatF }}"
                            data-keterangan="{{ $a->keterangan }}"
                        >
                            <i class="bi bi-pencil-square fs-5"></i>
                        </button>
                    </td>
                    <td>
                        <button 
                            class="btn btn-outline-danger btn-sm btn-laporan-aset"
                            data-id_aset="{{ $a->id_aset }}">
                            <i class="bi bi-filetype-pdf fs-5"></i>
                        </button>
                    </td>
                    <!-- <td>
                        <button 
                            class="btn btn-sm btn-delete-aset"
                            style="color:#BE1E2D;"
                            data-id_aset="{{ $a->id_aset }}" 
                            data-nama_aset="{{ $a->nama_aset }}">
                            <i class="bi bi-trash fs-5"></i>
                        </button>
                    </td> -->
                </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted">
                            Belum ada aset.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="justify-content-end p-3">
    {{ $aset->appends(request()->query())->links() }}
    </div>
</div>

<div class="modal fade" id="tambahAsetModal" tabindex="-1" aria-labelledby="tambahAsetLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header" style="background-color:#255188; color:white;">
                <h5 class="modal-title fw-bold">Tambah Aset</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="tambahAsetForm" action="{{ route('aset.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Nama Aset<span style="color: red;">**</span></label>
                            <input type="text" name="nama_aset" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Status Aset<span style="color: red;">*</span></label>
                            <select name="status_aset" class="form-select" required>
                                <option value="" disabled selected>Pilih Status</option>
                                <option value="Tersedia">Tersedia</option>
                                <option value="Terpinjam">Terpinjam</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Golongan Aset (1-4)</label>
                            <input type="text" name="golongan_aset" class="form-control">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Tanggal Beli Aset<span style="color: red;">*</span></label>
                            <input type="date" name="tglBeli_aset" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Pemakaian Aset<span style="color: red;">*</span></label>
                            <select name="pemakaian_aset" class="form-select" required>
                                <option value="" disabled selected>Pilih Pemakaian</option>
                                <option value="Dalam Kantor">Dalam Kantor</option>
                                <option value="Luar Kantor">Luar Kantor</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Umur Manfaat Aset (Bulan)</label>
                            <input type="number" name="umur_manfaat" class="form-control" placeholder="(Otomatis)" readonly>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Tempat Beli Aset<span style="color: red;">*</span></label>
                            <input type="text" name="asal_aset" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Serial Number Aset<span style="color: red;">*</span></label>
                            <input type="text" name="serial_number" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Depresiasi Aset (6%)</label>
                            <input type="number" name="depresiasi_aset" class="form-control" placeholder="(Otomatis)" readonly>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Harga Beli Aset <small style="color: grey;">(contoh: 150000)</small></label>
                            <input type="number" name="hargaBeli_aset" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Merk Aset<span style="color: red;">*</span></label>
                            <input type="text" name="merk" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Harga Jual Aset</label>
                            <input type="number" name="hargaJual_aset" class="form-control" placeholder="(Otomatis)" readonly>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Foto Aset<span style="color: red;">*</span></label>
                            <input type="file" name="foto_aset" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Jenis Aset<span style="color: red;">*</span></label>
                            <select id="jenisAset" name="jenis_aset" class="form-select" required>
                                <option value="" disabled selected>Pilih Jenis</option>
                                <option value="Electronic">Electronic</option>
                                <option value="Hardware">Hardware</option>
                                <option value="Furniture">Furniture</option>
                            </select>
                        </div>
                        
                        <div id="electronicFields" class="col-12 row g-3 d-none">
                            <div class="col-md-3">
                                <label class="form-label">Operating System<span style="color: red;">*</span></label>
                                <input type="text" name="operating_system" class="form-control">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">System Model<span style="color: red;">*</span></label>
                                <input type="text" name="system_model" class="form-control">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Processor<span style="color: red;">*</span></label>
                                <input type="text" name="processor" class="form-control">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Memory<span style="color: red;">*</span></label>
                                <input type="text" name="memory" class="form-control">
                            </div>
                        </div>

                        <div id="hardwareFields" class="col-md-4 d-none">
                            <label class="form-label">Tempat<span style="color: red;">*</span></label>
                            <input type="text" name="tempat" class="form-control">
                        </div>

                        <div id="furnitureFields" class="col-12 row g-3 d-none">
                            <div class="col-md-6">
                                <label class="form-label">Warna<span style="color: red;">*</span></label>
                                <input type="text" name="warna" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Tempat<span style="color: red;">*</span></label>
                                <input type="text" name="tempatF" class="form-control">
                            </div>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label">Keterangan</label>
                            <textarea name="keterangan" class="form-control"></textarea>
                        </div>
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

<div class="modal fade" id="editAsetModal" tabindex="-1" aria-labelledby="editAsetLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header" style="background-color:#255188; color:white;">
                <h5 class="modal-title fw-bold">Edit Aset</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editAsetForm" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="row g-3">
                        <input type="hidden" id="id_aset" name="id_aset">
                        <div class="col-md-4">
                            <label class="form-label">Nama Aset<span style="color: red;">**</span></label>
                            <input type="text" name="nama_aset" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Status Aset<span style="color: red;">*</span></label>
                            <select name="status_aset" class="form-select" required>
                                <option value="" disabled>Pilih Status</option>
                                <option value="Tersedia">Tersedia</option>
                                <option value="Terpinjam">Terpinjam</option>
                                <option value="Berakhir">Berakhir</option>
                                <option value="Pemeliharaan" disabled>Pemeliharaan</option>
                            </select>
                            <div style="font-size: 13px; color:grey;">Jika status "Berakhir", data aset tidak akan tampil</div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Golongan Aset (1-4)</label>
                            <input type="text" name="golongan_aset" class="form-control">
                        </div>
                        
                        <div class="col-md-4">
                            <label class="form-label">Tanggal Beli Aset<span style="color: red;">*</span></label>
                            <input type="date" name="tglBeli_aset" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Pemakaian Aset<span style="color: red;">*</span></label>
                            <select name="pemakaian_aset" class="form-select" required>
                                <option value="" disabled>Pilih Pemakaian</option>
                                <option value="Dalam Kantor">Dalam Kantor</option>
                                <option value="Luar Kantor">Luar Kantor</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Umur Manfaat Aset (Bulan)</label>
                            <input type="number" name="umur_manfaat" class="form-control" placeholder="(Otomatis)" readonly>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Tempat Beli Aset<span style="color: red;">*</span></label>
                            <input type="text" name="asal_aset" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Serial Number<span style="color: red;">*</span></label>
                            <input type="text" name="serial_number" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Depresiasi Aset (6%)</label>
                            <input type="number" name="depresiasi_aset" class="form-control" placeholder="(Otomatis)" readonly>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Harga Beli Aset <small style="color: grey;">(contoh: 150000)</small></label>
                            <input type="number" name="hargaBeli_aset" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Merk Aset<span style="color: red;">*</span></label>
                            <input type="text" name="merk" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Harga Jual Aset</label>
                            <input type="number" name="hargaJual_aset" class="form-control" placeholder="(Otomatis)" readonly>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Foto Aset<span style="color: red;">*</span></label>
                            <input type="file" name="foto_aset" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Jenis Aset<span style="color: red;">*</span></label>
                            <select id="jenisAsetEdit" name="jenis_aset" class="form-select" required>
                                <option value="" disabled>Pilih Jenis</option>
                                <option value="Electronic">Electronic</option>
                                <option value="Hardware">Hardware</option>
                                <option value="Furniture">Furniture</option>
                            </select>
                        </div>

                        <div id="electronicFieldsEdit" class="col-12 row g-3 d-none">
                            <div class="col-md-3">
                                <label class="form-label">Operating System<span style="color: red;">*</span></label>
                                <input type="text" name="operating_system" class="form-control">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">System Model<span style="color: red;">*</span></label>
                                <input type="text" name="system_model" class="form-control">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Processor<span style="color: red;">*</span></label>
                                <input type="text" name="processor" class="form-control">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Memory<span style="color: red;">*</span></label>
                                <input type="text" name="memory" class="form-control">
                            </div>
                        </div>

                        <div id="hardwareFieldsEdit" class="col-md-4 d-none">
                            <label class="form-label">Tempat<span style="color: red;">*</span></label>
                            <input type="text" name="tempat" class="form-control">
                        </div>

                        <div id="furnitureFieldsEdit" class="col-12 row g-3 d-none">
                            <div class="col-md-6">
                                <label class="form-label">Warna<span style="color: red;">*</span></label>
                                <input type="text" name="warna" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Tempat<span style="color: red;">*</span></label>
                                <input type="text" name="tempatF" class="form-control">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Keterangan</label>
                            <textarea name="keterangan" class="form-control"></textarea>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Nomor Aset (Jenis, Tahun, Bulan, Nomor)<span style="color: red;">**</span></label>
                            <div class="input-group" style="height: 62px;">
                                <span class="input-group-text">FT-OE.</span>
                                <input type="text" class="form-control" id="prefixJenis" name="prefixJenis" readonly style="background-color: #f8f9fa;">
                                <input type="text" class="form-control" id="no_aset_tahun" name="no_aset_tahun" maxlength="4">
                                <input type="text" class="form-control" id="no_aset_bulan" name="no_aset_bulan" maxlength="2">
                                <input type="text" class="form-control" id="no_aset_nomor" name="no_aset_nomor" maxlength="4">
                            </div>
                        </div>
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

<div class="modal fade" id="deleteAsetModal" tabindex="-1" aria-labelledby="deleteAsetLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
        <div class="modal-header text-white" style="background-color:#255188">
            <h5 class="modal-title" id="deleteAsetLabel">Konfirmasi Hapus</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            Apakah Anda yakin ingin menghapus aset <strong id="deleteAsetName"></strong>?
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
            <form id="deleteAsetForm" method="POST">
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
            <h5 class="modal-title fw-bold">Detail Aset</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body p-4">
            <div class="row g-4">
            <div class="col-md-5 text-center">
                <img id="asetFoto" src="" alt="Foto Aset" class="img-fluid rounded shadow-sm border" style="max-height:250px; object-fit:cover;">
            </div>
            <div class="col-md-7">
                <ul class="list-group list-group-flush">
                <li class="list-group-item"><strong>Nama Aset:</strong> <span id="asetNama"></span></li>
                <li class="list-group-item"><strong>Jenis:</strong> <span id="asetJenis"></span></li>
                <li class="list-group-item"><strong>Nomor:</strong> <span id="asetNomor"></span></li>                
                <li class="list-group-item"><strong>Pemakaian:</strong> <span id="asetPemakaian"></span></li>
                <li class="list-group-item"><strong>Merk:</strong> <span id="asetMerk"></span></li>
                <li class="list-group-item"><strong>Serial Number:</strong> <span id="asetSerial"></span></li>
                <li class="list-group-item electronic d-none"><strong>Operating System:</strong> <span id="asetOperating"></span></li>
                <li class="list-group-item electronic d-none"><strong>System Model:</strong> <span id="asetSystem"></span></li>
                <li class="list-group-item electronic d-none"><strong>Processor:</strong> <span id="asetProcessor"></span></li>
                <li class="list-group-item electronic d-none"><strong>Memory:</strong> <span id="asetMemory"></span></li>
                <li class="list-group-item furniture d-none"><strong>Warna:</strong> <span id="asetWarna"></span></li>
                <li class="list-group-item furniture d-none"><strong>Tempat:</strong> <span id="asetTempatF"></span></li>
                <li class="list-group-item hardware d-none"><strong>Tempat:</strong> <span id="asetTempat"></span></li>
                <li class="list-group-item"><strong>Keterangan:</strong> <span id="asetKeterangan"></span></li>
                </ul>
            </div>
            </div>
        </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const editForm = document.getElementById('editAsetForm');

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
    const tambahForm = document.getElementById('tambahAsetForm');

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
    document.getElementById('jenisAset').addEventListener('change', function() {
        const electronic = document.getElementById('electronicFields');
        const hardware = document.getElementById('hardwareFields');
        const furniture = document.getElementById('furnitureFields');

        [electronic, hardware, furniture].forEach(el => el.classList.add('d-none'));

        if (this.value === 'Electronic') electronic.classList.remove('d-none');
        if (this.value === 'Hardware') hardware.classList.remove('d-none');
        if (this.value === 'Furniture') furniture.classList.remove('d-none');
    });
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    function toggleDetailFields(selected) {
        const electronic = document.getElementById('electronicFieldsEdit');
        const hardware   = document.getElementById('hardwareFieldsEdit');
        const furniture  = document.getElementById('furnitureFieldsEdit');

        [electronic, hardware, furniture].forEach(el => el.classList.add('d-none'));

        if (selected === 'Electronic') electronic.classList.remove('d-none');
        if (selected === 'Hardware')   hardware.classList.remove('d-none');
        if (selected === 'Furniture')  furniture.classList.remove('d-none');
    }

    function hitungOtomatis(form) {
        const golongan = form.querySelector('[name="golongan_aset"]').value;
        const hargaBeli = parseFloat(form.querySelector('[name="hargaBeli_aset"]').value) || 0;

        let umurManfaat = null;
        switch (golongan) {
            case "1": umurManfaat = 48; break;
            case "2": umurManfaat = 96; break;
            case "3": umurManfaat = 192; break;
            case "4": umurManfaat = 240; break;
        }

        if (umurManfaat && hargaBeli > 0) {
            let hargaJual = hargaBeli * 0.06; // 6% otomatis
            let depresiasi = (hargaBeli - hargaJual) / umurManfaat;

            form.querySelector('[name="umur_manfaat"]').value = umurManfaat;
            form.querySelector('[name="hargaJual_aset"]').value = Math.round(hargaJual);
            form.querySelector('[name="depresiasi_aset"]').value = Math.round(depresiasi);
        } else {
            form.querySelector('[name="umur_manfaat"]').value = "";
            form.querySelector('[name="hargaJual_aset"]').value = "";
            form.querySelector('[name="depresiasi_aset"]').value = "";
        }
    }

    const jenisSelect = document.getElementById('jenisAsetEdit');
    if (jenisSelect) {
        jenisSelect.addEventListener('change', function () {
            toggleDetailFields(this.value);
        });
    }

    const hargaInput = document.querySelector('[name="hargaBeli_aset"]');
    const golonganSelect = document.querySelector('[name="golongan_aset"]');
    if (hargaInput && golonganSelect) {
        hargaInput.addEventListener('input', function () {
            const form = document.getElementById('editAsetForm');
            if (form) hitungOtomatis(form);
        });
        golonganSelect.addEventListener('change', function () {
            const form = document.getElementById('editAsetForm');
            if (form) hitungOtomatis(form);
        });
    }

    document.querySelectorAll('.btn-edit-aset').forEach(button => {
        button.addEventListener('click', function () {
            const form = document.getElementById('editAsetForm');

            const jenis = this.dataset.jenis_aset;
            form.querySelector('[name="jenis_aset"]').value = jenis;

            toggleDetailFields(jenis);

            form.querySelector('[name="id_aset"]').value = this.dataset.id_aset;
            form.querySelector('[name="nama_aset"]').value = this.dataset.nama_aset;
            form.querySelector('[name="jenis_aset"]').value = this.dataset.jenis_aset;
            form.querySelector('[name="status_aset"]').value  = this.dataset.status_aset;
            form.querySelector('[name="hargaBeli_aset"]').value = this.dataset.hargabeli_aset;
            form.querySelector('[name="pemakaian_aset"]').value = this.dataset.pemakaian_aset;
            form.querySelector('[name="golongan_aset"]').value = this.dataset.golongan_aset;
            form.querySelector('[name="tglBeli_aset"]').value = this.dataset.tglbeli_aset;
            form.querySelector('[name="umur_manfaat"]').value = this.dataset.umur_manfaat;
            form.querySelector('[name="asal_aset"]').value = this.dataset.asal_aset;
            form.querySelector('[name="serial_number"]').value = this.dataset.serial_number;
            form.querySelector('[name="depresiasi_aset"]').value = this.dataset.depresiasi_aset;
            form.querySelector('[name="merk"]').value = this.dataset.merk;
            form.querySelector('[name="hargaJual_aset"]').value = this.dataset.hargajual_aset;
            form.querySelector('[name="operating_system"]').value = this.dataset.operating_system;
            form.querySelector('[name="system_model"]').value = this.dataset.system_model;
            form.querySelector('[name="processor"]').value = this.dataset.processor;
            form.querySelector('[name="memory"]').value = this.dataset.memory;
            form.querySelector('[name="tempat"]').value = this.dataset.tempat;
            form.querySelector('[name="warna"]').value = this.dataset.warna;
            form.querySelector('[name="tempatF"]').value = this.dataset.tempatf;
            form.querySelector('[name="keterangan"]').value = this.dataset.keterangan;

            const statusSelect = form.querySelector('[name="status_aset"]');
            const status = this.dataset.status_aset;

            statusSelect.innerHTML = `
                <option value="" disabled>Pilih Status</option>
                <option value="Tersedia">Tersedia</option>
                <option value="Terpinjam">Terpinjam</option>
                <option value="Berakhir">Berakhir</option>
            `;

            statusSelect.value = status;

            if (status === "Pemeliharaan") {
                const opt = document.createElement('option');
                opt.value = "Pemeliharaan";
                opt.text = "Pemeliharaan";
                statusSelect.appendChild(opt);
                statusSelect.value = "Pemeliharaan";

                Array.from(statusSelect.options).forEach(opt => opt.disabled = true);

                let hiddenStatus = form.querySelector('input[name="status_aset_hidden"]');
                if (!hiddenStatus) {
                    hiddenStatus = document.createElement('input');
                    hiddenStatus.type = 'hidden';
                    hiddenStatus.name = 'status_aset';
                    hiddenStatus.value = "Pemeliharaan";
                    form.appendChild(hiddenStatus);
                }
            }

            let jenisKode = "XX";
            if (jenis === "Electronic") jenisKode = "EL";
            else if (jenis === "Furniture") jenisKode = "FU";
            else if (jenis === "Hardware") jenisKode = "HD";

            const prefixInput = document.getElementById('prefixJenis');
            if (prefixInput) prefixInput.value = jenisKode;

            const noAset = this.dataset.no_aset || "";
            if (noAset) {
                const match = noAset.match(/FT-OE[.-]([A-Z]+)-(\d{4})-(\d{2})-(\d{4})/);
                if (match) {
                    form.querySelector('[name="no_aset_tahun"]').value = match[2] || '';
                    form.querySelector('[name="no_aset_bulan"]').value = match[3] || '';
                    form.querySelector('[name="no_aset_nomor"]').value = match[4] || '';
                }
            }

            form.action = `/admin/aset/${this.dataset.id_aset}`;

            hitungOtomatis(form);

            const modal = new bootstrap.Modal(document.getElementById('editAsetModal'));
            modal.show();
        });
    });
});
</script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
    const deleteButtons = document.querySelectorAll('.btn-delete-aset');
    const deleteForm    = document.getElementById('deleteAsetForm');
    const deleteName    = document.getElementById('deleteAsetName');

    deleteButtons.forEach(button => {
        button.addEventListener('click', function () {
        const id   = this.dataset.id_aset;
        const name = this.dataset.nama_aset;

        deleteName.textContent = name;

        deleteForm.action = `/admin/aset/${id}`;

        const modal = new bootstrap.Modal(document.getElementById('deleteAsetModal'));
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
        const jenis = button.getAttribute('data-jenis');
        const nomor = button.getAttribute('data-nomor');
        const pemakaian = button.getAttribute('data-pemakaian');
        const merk = button.getAttribute('data-merk');
        const serial = button.getAttribute('data-serial');
        const foto = button.getAttribute('data-foto');
        const operating = button.getAttribute('data-operating');
        const system = button.getAttribute('data-system');
        const processor = button.getAttribute('data-processor');
        const memory = button.getAttribute('data-memory');
        const warna = button.getAttribute('data-warna');
        const tempatf = button.getAttribute('data-tempatf');
        const tempat = button.getAttribute('data-tempat');
        const keterangan = button.getAttribute('data-keterangan');

        document.getElementById('asetNama').textContent = nama;
        document.getElementById('asetJenis').textContent = jenis;
        document.getElementById('asetNomor').textContent = nomor;
        document.getElementById('asetPemakaian').textContent = pemakaian;
        document.getElementById('asetMerk').textContent = merk;
        document.getElementById('asetSerial').textContent = serial;
        document.getElementById('asetFoto').setAttribute('src', foto);
        document.getElementById('asetKeterangan').textContent = keterangan;
        
        document.querySelectorAll('#detailModal .electronic, #detailModal .furniture, #detailModal .hardware')
        .forEach(el => el.classList.add('d-none'));
        if (jenis === 'Electronic') {
            document.querySelectorAll('#detailModal .electronic').forEach(el => el.classList.remove('d-none'));
            document.getElementById('asetOperating').textContent = operating;
            document.getElementById('asetSystem').textContent = system;
            document.getElementById('asetProcessor').textContent = processor;
            document.getElementById('asetMemory').textContent = memory;
        } else if (jenis === 'Furniture') {
            document.querySelectorAll('#detailModal .furniture').forEach(el => el.classList.remove('d-none'));
            document.getElementById('asetWarna').textContent = warna;
            document.getElementById('asetTempatF').textContent = tempatf;
        } else if (jenis === 'Hardware') {
            document.querySelectorAll('#detailModal .hardware').forEach(el => el.classList.remove('d-none'));
            document.getElementById('asetTempat').textContent = tempat;
        }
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
    document.addEventListener('DOMContentLoaded', function () {
        const buttons = document.querySelectorAll('.btn-laporan-aset');

        buttons.forEach(button => {
            button.addEventListener('click', function () {
                const id_aset = this.dataset.id_aset;
                window.open(`/admin/aset/${id_aset}/pdf`, '_blank');
            });
        });
    });
</script>

@endsection
