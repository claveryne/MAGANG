@extends('admin.dashboard')

@section('content')

<style>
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

    .custom-outline {
        color: #255188;     
        border: 1px solid #255188; 
        background-color: transparent; 
    }

    .custom-outline:hover {
        background-color: #255188; 
        color: white;            
    }
</style>

@if(session('success'))
<div class="toast-container position-fixed top-0 end-0 p-3">
    <div class="toast align-items-center text-white bg-success border-0 show" role="alert">
        <div class="d-flex">
            <div class="toast-body">{{ session('success') }}</div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
</div>
@endif

@if(session('error'))
<div class="toast-container position-fixed top-0 end-0 p-3">
    <div class="toast align-items-center text-white bg-danger border-0 show" role="alert">
        <div class="d-flex">
            <div class="toast-body">{{ session('error') }}</div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
</div>
@endif

<h2 class="fw-bold mb-4 text-dark">Data Peminjaman Aset</h2>

<div class="d-flex justify-content-between align-items-center flex-wrap mb-3">
    
    {{-- Tabs --}}
    <ul class="nav nav-tabs" id="statusTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button style="color: #255188;" class="nav-link active" id="semua-tab" data-bs-toggle="tab" data-bs-target="#semua" type="button" role="tab">
                Semua
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button style="color: #255188; position: relative;"
                class="nav-link"
                id="menunggu-tab"
                data-bs-toggle="tab"
                data-bs-target="#menunggu"
                type="button"
                role="tab">

                Menunggu Konfirmasi

                @if($notifMenunggu > 0)
                    <span class="badge bg-danger position-absolute top-0 start-100 translate-middle rounded-pill">
                        {{ $notifMenunggu }}
                    </span>
                @endif
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button style="color: #255188; position: relative;"
                class="nav-link"
                id="disetujui-tab"
                data-bs-toggle="tab"
                data-bs-target="#disetujui"
                type="button"
                role="tab">

                Disetujui

                @if($notifBatas > 0)
                    <span class="badge bg-danger position-absolute top-0 start-100 translate-middle rounded-pill">
                        {{ $notifBatas }}
                    </span>
                @endif
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button style="color: #255188;" class="nav-link" id="selesai-tab" data-bs-toggle="tab" data-bs-target="#selesai" type="button" role="tab">
                Selesai
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button style="color: #255188; position: relative;"
                class="nav-link"
                id="terlambat-tab"
                data-bs-toggle="tab"
                data-bs-target="#terlambat"
                type="button"
                role="tab">

                Terlambat

                @if($notifTerlambat > 0)
                    <span class="badge bg-danger position-absolute top-0 start-100 translate-middle rounded-pill">
                        {{ $notifTerlambat }}
                    </span>
                @endif
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button style="color: #255188;" class="nav-link" id="ditolak-tab" data-bs-toggle="tab" data-bs-target="#ditolak" type="button" role="tab">
                Ditolak
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button style="color: #255188;" class="nav-link" id="dibatalkan-tab" data-bs-toggle="tab" data-bs-target="#dibatalkan" type="button" role="tab">
                Dibatalkan
            </button>
        </li>
    </ul>

    <form action="{{ route('peminjaman') }}" method="GET" class="d-flex">
        <select name="sort" class="form-select rounded-pill shadow-sm m-2" style="max-width: 130px;">
            <option value="">Urutkan</option>
            <option value="nama_aset" {{ request('sort') == 'nama_aset' ? 'selected' : '' }}>Nama Aset</option>
            <option value="jenis_aset" {{ request('sort') == 'jenis_aset' ? 'selected' : '' }}>Jenis Aset</option>
            <option value="created_at" {{ request('sort') == 'created_at' ? 'selected' : '' }}>Terlama</option>
        </select>
    
        <div class="input-group" style="max-width: 230px;">
            <input type="text" name="search" value="{{ old('search', $search) }}"
                class="form-control rounded-pill shadow-sm m-2" placeholder="Cari...">
            <button type="submit" class="btn fa fa-search custom-outline rounded-pill m-2"></button>
        </div>
    </form>
</div>

<div class="tab-content mt-3" id="statusTabsContent">

    {{-- Tab Semua --}}
    <div class="tab-pane fade show active" id="semua" role="tabpanel">
        @forelse($semua as $p)
            <div class="card mt-3 mb-3 shadow-sm rounded-4">
                <div class="card-body d-flex align-items-center justify-content-between me-3">
                    {{-- Foto aset --}}
                    <div class="bg-light rounded-3 d-flex align-items-center justify-content-center me-3" style="width:200px; height:128px;">
                        <img src="{{ asset('storage/'.$p->aset->foto_aset) }}" alt="Aset" style="width:200px; height:128px; object-fit:cover; border-radius: 10px;">
                    </div>

                    {{-- Info kiri --}}
                    <div class="me-3" style="width: 240px;">
                        <h5 class="fw-bold mb-2">{{ $p->aset->nama_aset }}</h5>
                        <p class="mb-2 small"><strong>Nomor Surat:</strong> {{ $p->nomor_surat }}</p>
                        <p class="mb-2 small"><strong>Nomor Aset:</strong> {{ $p->aset->no_aset }}</p>
                        <p class="mb-2 small"><strong>Peminjam:</strong> {{ $p->karyawan->nama_karyawan }}</p>
                    </div>

                    {{-- Info kanan --}}
                    <div class="me-3" style="width: 250px;">
                        <p class="mb-2 small"><strong>Masa Pakai</strong></p>
                        <p class="mb-2 small"><strong>Tanggal Mulai:</strong> 
                            {{ $p->tgl_pinjam ? \Carbon\Carbon::parse($p->tgl_pinjam)->translatedFormat('d F Y') : '-' }}
                        </p>
                        <p class="mb-2 small"><strong>Tanggal Selesai:</strong> 
                            {{ $p->tgl_batas ? \Carbon\Carbon::parse($p->tgl_batas)->translatedFormat('d F Y') : '-' }}
                        </p>
                        @if($p->h_plus && $p->terlambat)
                            <p class="mb-2 small"><strong>Status:</strong> {{ $p->status_peminjaman }} - <strong style="color: #BE1D2D;">H+{{ $p->h_plus }}</strong></p>
                        @elseif(\Carbon\Carbon::parse($p->tgl_batas)->equalTo(\Carbon\Carbon::today()))
                            <p class="mb-2 small"><strong>Status:</strong> {{ $p->status_peminjaman }} - <strong style="color: #BE1D2D;">Batas Kembali</strong></p>
                        @else
                            <p class="mb-2 small"><strong>Status:</strong> {{ $p->status_peminjaman }}</p>
                        @endif
                    </div>
                    
                    @php
                        $aset = $p->aset;
                        $detailE = $aset->jenis_aset === 'Electronic' ? $aset->detaile : null;
                        $detailF = $aset->jenis_aset === 'Furniture' ? $aset->detailf : null;
                        $detailH = $aset->jenis_aset === 'Hardware' ? $aset->detailh : null;
                    @endphp

                    <div class="text-end" style="margin-right: 50px; width: 100px;">
                        <button class="btn btn-sm mb-3 w-100"
                                style="background-color: #255188; color: white;"
                                data-bs-toggle="modal" 
                                data-bs-target="#detailModal" 
                                data-terlambat="{{ $p->terlambat ?? '-' }}"
                                data-nama="{{ $p->aset->nama_aset }}"
                                data-nomoraset="{{ $p->aset->no_aset }}"
                                data-jenis="{{ $p->aset->jenis_aset }}"
                                data-merk="{{ $p->aset->merk }}"
                                data-serial="{{ $p->aset->serial_number }}"

                                @if($detailE)
                                    data-operating="{{ $detailE->operating_system }}"
                                    data-system="{{ $detailE->system_model }}"
                                    data-processor="{{ $detailE->processor }}"
                                    data-memory="{{ $detailE->memory }}"
                                @endif

                                @if($detailF)
                                    data-warna="{{ $detailF->warna }}"
                                    data-tempatf="{{ $detailF->tempatF }}"
                                @endif

                                @if($detailH)
                                    data-tempat="{{ $detailH->tempat }}"
                                @endif
                                
                                data-foto="{{ asset('storage/'.$p->aset->foto_aset) }}"
                                data-nomor="{{ $p->nomor_surat }}"
                                data-tglbuat="{{ \Carbon\Carbon::parse($p->tgl_pembuatan)->translatedFormat('d F Y') }}"
                                data-tglpinjam="{{ \Carbon\Carbon::parse($p->tgl_pinjam)->translatedFormat('d F Y') }}"
                                data-tglbatas="{{ $p->tgl_batas ? \Carbon\Carbon::parse($p->tgl_batas)->translatedFormat('d F Y') : '-' }}"
                                data-tglkembali="{{ $p->tgl_kembali ? \Carbon\Carbon::parse($p->tgl_kembali)->translatedFormat('d F Y') : '-' }}"
                                data-alasan="{{ $p->alasan }}"

                                data-status="{{ $p->status_peminjaman }}"
                                data-id_peminjaman="{{ $p->id_peminjaman }}"
                                data-nama_peminjaman="{{ $p->aset->nama_aset }}"
                                data-editpinjam="{{ \Carbon\Carbon::parse($p->tgl_pinjam)->format('Y-m-d') }}"
                                data-editbatas="{{ $p->tgl_batas ? \Carbon\Carbon::parse($p->tgl_batas)->format('Y-m-d') : '' }}"
                                data-editkembali="{{ $p->tgl_kembali ? \Carbon\Carbon::parse($p->tgl_kembali)->format('Y-m-d') : '' }}"
                            >
                            Detail
                        </button>

                        @if($p->status_peminjaman === 'Menunggu Konfirmasi')
                        <button 
                            class="btn btn-outline-secondary btn-sm w-100 btn-konfirmasi-pinjaman"
                            data-id_peminjaman="{{ $p->id_peminjaman }}" 
                            data-nama_peminjaman="{{ $p->aset->nama_aset }}">
                            Konfirmasi
                        </button>
                        @elseif($p->status_peminjaman === 'Disetujui')
                        <button 
                            class="btn btn-outline-secondary btn-sm w-100 btn-edit-pinjaman"
                            data-status="{{ $p->status_peminjaman }}"
                            data-id_peminjaman="{{ $p->id_peminjaman }}"
                            data-nama_peminjaman="{{ $p->aset->nama_aset }}"
                            data-editpinjam="{{ \Carbon\Carbon::parse($p->tgl_pinjam)->format('Y-m-d') }}"
                            data-editbatas="{{ $p->tgl_batas ? \Carbon\Carbon::parse($p->tgl_batas)->format('Y-m-d') : '' }}"
                            data-editkembali="{{ $p->tgl_kembali ? \Carbon\Carbon::parse($p->tgl_kembali)->format('Y-m-d') : '' }}">
                            Ubah
                        </button>
                        @elseif($p->terlambat === 'Ya' && $p->tgl_kembali === NULL)
                        <button 
                            class="btn btn-outline-danger btn-sm w-100 btn-edit-pinjaman"
                            data-status="{{ $p->status_peminjaman }}"
                            data-id_peminjaman="{{ $p->id_peminjaman }}"
                            data-nama_peminjaman="{{ $p->aset->nama_aset }}"
                            data-editpinjam="{{ \Carbon\Carbon::parse($p->tgl_pinjam)->format('Y-m-d') }}"
                            data-editbatas="{{ $p->tgl_batas ? \Carbon\Carbon::parse($p->tgl_batas)->format('Y-m-d') : '' }}"
                            data-editkembali="{{ $p->tgl_kembali ? \Carbon\Carbon::parse($p->tgl_kembali)->format('Y-m-d') : '' }}">
                            Terlambat
                        </button>
                        @elseif($p->status_peminjaman === 'Selesai')
                        <button 
                            class="btn btn-outline-secondary btn-sm w-100 btn-cetak-pinjaman"
                            data-id_peminjaman="{{ $p->id_peminjaman }}">
                            Cetak Surat
                        </button>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <p class="text-muted">Belum ada peminjaman.</p>
        @endforelse

        {{-- Pagination --}}
        <div class="justify-content-center mt-3">
            {{ $semua->links('pagination::bootstrap-5') }}
        </div>
    </div>

    {{-- Tab Menunggu --}}
    <div class="tab-pane fade" id="menunggu" role="tabpanel">
        @forelse($menunggu as $p)
            <div class="card mt-3 mb-3 shadow-sm rounded-4">
                <div class="card-body d-flex align-items-center justify-content-between me-3">
                    {{-- Foto aset --}}
                    <div class="bg-light rounded-3 d-flex align-items-center justify-content-center me-3" style="width:200px; height:128px;">
                        <img src="{{ asset('storage/'.$p->aset->foto_aset) }}" alt="Aset" style="width:200px; height:128px; object-fit:cover; border-radius: 10px;">
                    </div>

                    {{-- Info kiri --}}
                    <div class="me-3" style="width: 240px;">
                        <h5 class="fw-bold mb-2">{{ $p->aset->nama_aset }}</h5>
                        <p class="mb-2 small"><strong>Nomor Surat:</strong> {{ $p->nomor_surat }}</p>
                        <p class="mb-2 small"><strong>Nomor Aset:</strong> {{ $p->aset->no_aset }}</p>
                        <p class="mb-2 small"><strong>Peminjam:</strong> {{ $p->karyawan->nama_karyawan }}</p>
                    </div>

                    {{-- Info kanan --}}
                    <div class="me-3" style="width: 250px;">
                        <p class="mb-2 small"><strong>Masa Pakai</strong></p>
                        <p class="mb-2 small"><strong>Tanggal Mulai:</strong> 
                            {{ $p->tgl_pinjam ? \Carbon\Carbon::parse($p->tgl_pinjam)->translatedFormat('d F Y') : '-' }}
                        </p>
                        <p class="mb-2 small"><strong>Tanggal Selesai:</strong> 
                            {{ $p->tgl_batas ? \Carbon\Carbon::parse($p->tgl_batas)->translatedFormat('d F Y') : '-' }}
                        </p>
                        @if($p->h_plus && $p->terlambat)
                            <p class="mb-2 small"><strong>Status:</strong> {{ $p->status_peminjaman }} - <strong style="color: #BE1D2D;">H+{{ $p->h_plus }}</strong></p>
                        @elseif(\Carbon\Carbon::parse($p->tgl_batas)->equalTo(\Carbon\Carbon::today()))
                            <p class="mb-2 small"><strong>Status:</strong> {{ $p->status_peminjaman }} - <strong style="color: #BE1D2D;">Batas Kembali</strong></p>
                        @else
                            <p class="mb-2 small"><strong>Status:</strong> {{ $p->status_peminjaman }}</p>
                        @endif
                    </div>
                    
                    @php
                        $aset = $p->aset;
                        $detailE = $aset->jenis_aset === 'Electronic' ? $aset->detaile : null;
                        $detailF = $aset->jenis_aset === 'Furniture' ? $aset->detailf : null;
                        $detailH = $aset->jenis_aset === 'Hardware' ? $aset->detailh : null;
                    @endphp

                    <div class="text-end" style="margin-right: 50px; width: 100px;">
                        <button class="btn btn-sm mb-3 w-100"
                                style="background-color: #255188; color: white;"
                                data-bs-toggle="modal" 
                                data-bs-target="#detailModal" 
                                data-terlambat="{{ $p->terlambat ?? '-' }}"
                                data-nama="{{ $p->aset->nama_aset }}"
                                data-nomoraset="{{ $p->aset->no_aset }}"
                                data-jenis="{{ $p->aset->jenis_aset }}"
                                data-merk="{{ $p->aset->merk }}"
                                data-serial="{{ $p->aset->serial_number }}"

                                @if($detailE)
                                    data-operating="{{ $detailE->operating_system }}"
                                    data-system="{{ $detailE->system_model }}"
                                    data-processor="{{ $detailE->processor }}"
                                    data-memory="{{ $detailE->memory }}"
                                @endif

                                @if($detailF)
                                    data-warna="{{ $detailF->warna }}"
                                    data-tempatf="{{ $detailF->tempatF }}"
                                @endif

                                @if($detailH)
                                    data-tempat="{{ $detailH->tempat }}"
                                @endif
                                
                                data-foto="{{ asset('storage/'.$p->aset->foto_aset) }}"
                                data-nomor="{{ $p->nomor_surat }}"
                                data-tglbuat="{{ \Carbon\Carbon::parse($p->tgl_pembuatan)->translatedFormat('d F Y') }}"
                                data-tglpinjam="{{ \Carbon\Carbon::parse($p->tgl_pinjam)->translatedFormat('d F Y') }}"
                                data-tglbatas="{{ $p->tgl_batas ? \Carbon\Carbon::parse($p->tgl_batas)->translatedFormat('d F Y') : '-' }}"
                                data-tglkembali="{{ $p->tgl_kembali ? \Carbon\Carbon::parse($p->tgl_kembali)->translatedFormat('d F Y') : '-' }}"
                                data-alasan="{{ $p->alasan }}"

                                data-status="{{ $p->status_peminjaman }}"
                                data-id_peminjaman="{{ $p->id_peminjaman }}"
                                data-nama_peminjaman="{{ $p->aset->nama_aset }}"
                                data-editpinjam="{{ \Carbon\Carbon::parse($p->tgl_pinjam)->format('Y-m-d') }}"
                                data-editbatas="{{ $p->tgl_batas ? \Carbon\Carbon::parse($p->tgl_batas)->format('Y-m-d') : '' }}"
                                data-editkembali="{{ $p->tgl_kembali ? \Carbon\Carbon::parse($p->tgl_kembali)->format('Y-m-d') : '' }}"
                            >
                            Detail
                        </button>

                        @if($p->status_peminjaman === 'Menunggu Konfirmasi')
                        <button 
                            class="btn btn-outline-secondary btn-sm w-100 btn-konfirmasi-pinjaman"
                            data-id_peminjaman="{{ $p->id_peminjaman }}" 
                            data-nama_peminjaman="{{ $p->aset->nama_aset }}">
                            Konfirmasi
                        </button>
                        @elseif($p->status_peminjaman === 'Disetujui')
                        <button 
                            class="btn btn-outline-secondary btn-sm w-100 btn-edit-pinjaman"
                            data-status="{{ $p->status_peminjaman }}"
                            data-id_peminjaman="{{ $p->id_peminjaman }}"
                            data-nama_peminjaman="{{ $p->aset->nama_aset }}"
                            data-editpinjam="{{ \Carbon\Carbon::parse($p->tgl_pinjam)->format('Y-m-d') }}"
                            data-editbatas="{{ $p->tgl_batas ? \Carbon\Carbon::parse($p->tgl_batas)->format('Y-m-d') : '' }}"
                            data-editkembali="{{ $p->tgl_kembali ? \Carbon\Carbon::parse($p->tgl_kembali)->format('Y-m-d') : '' }}">
                            Ubah
                        </button>
                        @elseif($p->terlambat === 'Ya' && $p->tgl_kembali === NULL)
                        <button 
                            class="btn btn-outline-danger btn-sm w-100 btn-edit-pinjaman"
                            data-status="{{ $p->status_peminjaman }}"
                            data-id_peminjaman="{{ $p->id_peminjaman }}"
                            data-nama_peminjaman="{{ $p->aset->nama_aset }}"
                            data-editpinjam="{{ \Carbon\Carbon::parse($p->tgl_pinjam)->format('Y-m-d') }}"
                            data-editbatas="{{ $p->tgl_batas ? \Carbon\Carbon::parse($p->tgl_batas)->format('Y-m-d') : '' }}"
                            data-editkembali="{{ $p->tgl_kembali ? \Carbon\Carbon::parse($p->tgl_kembali)->format('Y-m-d') : '' }}">
                            Terlambat
                        </button>
                        @elseif($p->status_peminjaman === 'Selesai')
                        <button 
                            class="btn btn-outline-secondary btn-sm w-100 btn-cetak-pinjaman"
                            data-id_peminjaman="{{ $p->id_peminjaman }}">
                            Cetak Surat
                        </button>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <p class="text-muted">Belum ada peminjaman yang menunggu konfirmasi.</p>
        @endforelse

        {{-- Pagination --}}
        <div class="justify-content-center mt-3">
            {{ $menunggu->links('pagination::bootstrap-5') }}
        </div>
    </div>

    {{-- Tab Disetujui --}}
    <div class="tab-pane fade" id="disetujui" role="tabpanel">
        @forelse($disetujui as $p)
            <div class="card mt-3 mb-3 shadow-sm rounded-4">
                <div class="card-body d-flex align-items-center justify-content-between me-3">
                    {{-- Foto aset --}}
                    <div class="bg-light rounded-3 d-flex align-items-center justify-content-center me-3" style="width:200px; height:128px;">
                        <img src="{{ asset('storage/'.$p->aset->foto_aset) }}" alt="Aset" style="width:200px; height:128px; object-fit:cover; border-radius: 10px;">
                    </div>

                    {{-- Info kiri --}}
                    <div class="me-3" style="width: 240px;">
                        <h5 class="fw-bold mb-2">{{ $p->aset->nama_aset }}</h5>
                        <p class="mb-2 small"><strong>Nomor Surat:</strong> {{ $p->nomor_surat }}</p>
                        <p class="mb-2 small"><strong>Nomor Aset:</strong> {{ $p->aset->no_aset }}</p>
                        <p class="mb-2 small"><strong>Peminjam:</strong> {{ $p->karyawan->nama_karyawan }}</p>
                    </div>

                    {{-- Info kanan --}}
                    <div class="me-3" style="width: 250px;">
                        <p class="mb-2 small"><strong>Masa Pakai</strong></p>
                        <p class="mb-2 small"><strong>Tanggal Mulai:</strong> 
                            {{ $p->tgl_pinjam ? \Carbon\Carbon::parse($p->tgl_pinjam)->translatedFormat('d F Y') : '-' }}
                        </p>
                        <p class="mb-2 small"><strong>Tanggal Selesai:</strong> 
                            {{ $p->tgl_batas ? \Carbon\Carbon::parse($p->tgl_batas)->translatedFormat('d F Y') : '-' }}
                        </p>
                        @if($p->h_plus && $p->terlambat)
                            <p class="mb-2 small"><strong>Status:</strong> {{ $p->status_peminjaman }} - <strong style="color: #BE1D2D;">H+{{ $p->h_plus }}</strong></p>
                        @elseif(\Carbon\Carbon::parse($p->tgl_batas)->equalTo(\Carbon\Carbon::today()))
                            <p class="mb-2 small"><strong>Status:</strong> {{ $p->status_peminjaman }} - <strong style="color: #BE1D2D;">Batas Kembali</strong></p>
                        @else
                            <p class="mb-2 small"><strong>Status:</strong> {{ $p->status_peminjaman }}</p>
                        @endif
                    </div>
                    
                    @php
                        $aset = $p->aset;
                        $detailE = $aset->jenis_aset === 'Electronic' ? $aset->detaile : null;
                        $detailF = $aset->jenis_aset === 'Furniture' ? $aset->detailf : null;
                        $detailH = $aset->jenis_aset === 'Hardware' ? $aset->detailh : null;
                    @endphp

                    <div class="text-end" style="margin-right: 50px; width: 100px;">
                        <button class="btn btn-sm mb-3 w-100"
                                style="background-color: #255188; color: white;"
                                data-bs-toggle="modal" 
                                data-bs-target="#detailModal" 
                                data-terlambat="{{ $p->terlambat ?? '-' }}"
                                data-nama="{{ $p->aset->nama_aset }}"
                                data-nomoraset="{{ $p->aset->no_aset }}"
                                data-jenis="{{ $p->aset->jenis_aset }}"
                                data-merk="{{ $p->aset->merk }}"
                                data-serial="{{ $p->aset->serial_number }}"

                                @if($detailE)
                                    data-operating="{{ $detailE->operating_system }}"
                                    data-system="{{ $detailE->system_model }}"
                                    data-processor="{{ $detailE->processor }}"
                                    data-memory="{{ $detailE->memory }}"
                                @endif

                                @if($detailF)
                                    data-warna="{{ $detailF->warna }}"
                                    data-tempatf="{{ $detailF->tempatF }}"
                                @endif

                                @if($detailH)
                                    data-tempat="{{ $detailH->tempat }}"
                                @endif
                                
                                data-foto="{{ asset('storage/'.$p->aset->foto_aset) }}"
                                data-nomor="{{ $p->nomor_surat }}"
                                data-tglbuat="{{ \Carbon\Carbon::parse($p->tgl_pembuatan)->translatedFormat('d F Y') }}"
                                data-tglpinjam="{{ \Carbon\Carbon::parse($p->tgl_pinjam)->translatedFormat('d F Y') }}"
                                data-tglbatas="{{ $p->tgl_batas ? \Carbon\Carbon::parse($p->tgl_batas)->translatedFormat('d F Y') : '-' }}"
                                data-tglkembali="{{ $p->tgl_kembali ? \Carbon\Carbon::parse($p->tgl_kembali)->translatedFormat('d F Y') : '-' }}"
                                data-alasan="{{ $p->alasan }}"

                                data-status="{{ $p->status_peminjaman }}"
                                data-id_peminjaman="{{ $p->id_peminjaman }}"
                                data-nama_peminjaman="{{ $p->aset->nama_aset }}"
                                data-editpinjam="{{ \Carbon\Carbon::parse($p->tgl_pinjam)->format('Y-m-d') }}"
                                data-editbatas="{{ $p->tgl_batas ? \Carbon\Carbon::parse($p->tgl_batas)->format('Y-m-d') : '' }}"
                                data-editkembali="{{ $p->tgl_kembali ? \Carbon\Carbon::parse($p->tgl_kembali)->format('Y-m-d') : '' }}"
                            >
                            Detail
                        </button>

                        @if($p->status_peminjaman === 'Menunggu Konfirmasi')
                        <button 
                            class="btn btn-outline-secondary btn-sm w-100 btn-konfirmasi-pinjaman"
                            data-id_peminjaman="{{ $p->id_peminjaman }}" 
                            data-nama_peminjaman="{{ $p->aset->nama_aset }}">
                            Konfirmasi
                        </button>
                        @elseif($p->status_peminjaman === 'Disetujui')
                        <button 
                            class="btn btn-outline-secondary btn-sm w-100 btn-edit-pinjaman"
                            data-status="{{ $p->status_peminjaman }}"
                            data-id_peminjaman="{{ $p->id_peminjaman }}"
                            data-nama_peminjaman="{{ $p->aset->nama_aset }}"
                            data-editpinjam="{{ \Carbon\Carbon::parse($p->tgl_pinjam)->format('Y-m-d') }}"
                            data-editbatas="{{ $p->tgl_batas ? \Carbon\Carbon::parse($p->tgl_batas)->format('Y-m-d') : '' }}"
                            data-editkembali="{{ $p->tgl_kembali ? \Carbon\Carbon::parse($p->tgl_kembali)->format('Y-m-d') : '' }}">
                            Ubah
                        </button>
                        @elseif($p->terlambat === 'Ya' && $p->tgl_kembali === NULL)
                        <button 
                            class="btn btn-outline-danger btn-sm w-100 btn-edit-pinjaman"
                            data-status="{{ $p->status_peminjaman }}"
                            data-id_peminjaman="{{ $p->id_peminjaman }}"
                            data-nama_peminjaman="{{ $p->aset->nama_aset }}"
                            data-editpinjam="{{ \Carbon\Carbon::parse($p->tgl_pinjam)->format('Y-m-d') }}"
                            data-editbatas="{{ $p->tgl_batas ? \Carbon\Carbon::parse($p->tgl_batas)->format('Y-m-d') : '' }}"
                            data-editkembali="{{ $p->tgl_kembali ? \Carbon\Carbon::parse($p->tgl_kembali)->format('Y-m-d') : '' }}">
                            Terlambat
                        </button>
                        @elseif($p->status_peminjaman === 'Selesai')
                        <button 
                            class="btn btn-outline-secondary btn-sm w-100 btn-cetak-pinjaman"
                            data-id_peminjaman="{{ $p->id_peminjaman }}">
                            Cetak Surat
                        </button>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <p class="text-muted">Belum ada peminjaman yang disetujui.</p>
        @endforelse

        {{-- Pagination --}}
        <div class="justify-content-center mt-3">
            {{ $disetujui->links('pagination::bootstrap-5') }}
        </div>
    </div>

    {{-- Tab Terlambat --}}
    <div class="tab-pane fade" id="terlambat" role="tabpanel">
        @forelse($terlambat as $p)
            <div class="card mt-3 mb-3 shadow-sm rounded-4">
                <div class="card-body d-flex align-items-center justify-content-between me-3">
                    {{-- Foto aset --}}
                    <div class="bg-light rounded-3 d-flex align-items-center justify-content-center me-3" style="width:200px; height:128px;">
                        <img src="{{ asset('storage/'.$p->aset->foto_aset) }}" alt="Aset" style="width:200px; height:128px; object-fit:cover; border-radius: 10px;">
                    </div>

                    {{-- Info kiri --}}
                    <div class="me-3" style="width: 240px;">
                        <h5 class="fw-bold mb-2">{{ $p->aset->nama_aset }}</h5>
                        <p class="mb-2 small"><strong>Nomor Surat:</strong> {{ $p->nomor_surat }}</p>
                        <p class="mb-2 small"><strong>Nomor Aset:</strong> {{ $p->aset->no_aset }}</p>
                        <p class="mb-2 small"><strong>Peminjam:</strong> {{ $p->karyawan->nama_karyawan }}</p>
                    </div>

                    {{-- Info kanan --}}
                    <div class="me-3" style="width: 250px;">
                        <p class="mb-2 small"><strong>Masa Pakai</strong></p>
                        <p class="mb-2 small"><strong>Tanggal Mulai:</strong> 
                            {{ $p->tgl_pinjam ? \Carbon\Carbon::parse($p->tgl_pinjam)->translatedFormat('d F Y') : '-' }}
                        </p>
                        <p class="mb-2 small"><strong>Tanggal Selesai:</strong> 
                            {{ $p->tgl_batas ? \Carbon\Carbon::parse($p->tgl_batas)->translatedFormat('d F Y') : '-' }}
                        </p>
                        @if($p->h_plus && $p->terlambat)
                            <p class="mb-2 small"><strong>Status:</strong> {{ $p->status_peminjaman }} - <strong style="color: #BE1D2D;">H+{{ $p->h_plus }}</strong></p>
                        @elseif(\Carbon\Carbon::parse($p->tgl_batas)->equalTo(\Carbon\Carbon::today()))
                            <p class="mb-2 small"><strong>Status:</strong> {{ $p->status_peminjaman }} - <strong style="color: #BE1D2D;">Batas Kembali</strong></p>
                        @else
                            <p class="mb-2 small"><strong>Status:</strong> {{ $p->status_peminjaman }}</p>
                        @endif
                    </div>
                    
                    @php
                        $aset = $p->aset;
                        $detailE = $aset->jenis_aset === 'Electronic' ? $aset->detaile : null;
                        $detailF = $aset->jenis_aset === 'Furniture' ? $aset->detailf : null;
                        $detailH = $aset->jenis_aset === 'Hardware' ? $aset->detailh : null;
                    @endphp

                    <div class="text-end" style="margin-right: 50px; width: 100px;">
                        <button class="btn btn-sm mb-3 w-100"
                                style="background-color: #255188; color: white;"
                                data-bs-toggle="modal" 
                                data-bs-target="#detailModal" 
                                data-terlambat="{{ $p->terlambat ?? '-' }}"
                                data-nama="{{ $p->aset->nama_aset }}"
                                data-nomoraset="{{ $p->aset->no_aset }}"
                                data-jenis="{{ $p->aset->jenis_aset }}"
                                data-merk="{{ $p->aset->merk }}"
                                data-serial="{{ $p->aset->serial_number }}"

                                @if($detailE)
                                    data-operating="{{ $detailE->operating_system }}"
                                    data-system="{{ $detailE->system_model }}"
                                    data-processor="{{ $detailE->processor }}"
                                    data-memory="{{ $detailE->memory }}"
                                @endif

                                @if($detailF)
                                    data-warna="{{ $detailF->warna }}"
                                    data-tempatf="{{ $detailF->tempatF }}"
                                @endif

                                @if($detailH)
                                    data-tempat="{{ $detailH->tempat }}"
                                @endif
                                
                                data-foto="{{ asset('storage/'.$p->aset->foto_aset) }}"
                                data-nomor="{{ $p->nomor_surat }}"
                                data-tglbuat="{{ \Carbon\Carbon::parse($p->tgl_pembuatan)->translatedFormat('d F Y') }}"
                                data-tglpinjam="{{ \Carbon\Carbon::parse($p->tgl_pinjam)->translatedFormat('d F Y') }}"
                                data-tglbatas="{{ $p->tgl_batas ? \Carbon\Carbon::parse($p->tgl_batas)->translatedFormat('d F Y') : '-' }}"
                                data-tglkembali="{{ $p->tgl_kembali ? \Carbon\Carbon::parse($p->tgl_kembali)->translatedFormat('d F Y') : '-' }}"
                                data-alasan="{{ $p->alasan }}"

                                data-status="{{ $p->status_peminjaman }}"
                                data-id_peminjaman="{{ $p->id_peminjaman }}"
                                data-nama_peminjaman="{{ $p->aset->nama_aset }}"
                                data-editpinjam="{{ \Carbon\Carbon::parse($p->tgl_pinjam)->format('Y-m-d') }}"
                                data-editbatas="{{ $p->tgl_batas ? \Carbon\Carbon::parse($p->tgl_batas)->format('Y-m-d') : '' }}"
                                data-editkembali="{{ $p->tgl_kembali ? \Carbon\Carbon::parse($p->tgl_kembali)->format('Y-m-d') : '' }}"
                            >
                            Detail
                        </button>

                        @if($p->status_peminjaman === 'Menunggu Konfirmasi')
                        <button 
                            class="btn btn-outline-secondary btn-sm w-100 btn-konfirmasi-pinjaman"
                            data-id_peminjaman="{{ $p->id_peminjaman }}" 
                            data-nama_peminjaman="{{ $p->aset->nama_aset }}">
                            Konfirmasi
                        </button>
                        @elseif($p->status_peminjaman === 'Disetujui')
                        <button 
                            class="btn btn-outline-secondary btn-sm w-100 btn-edit-pinjaman"
                            data-status="{{ $p->status_peminjaman }}"
                            data-id_peminjaman="{{ $p->id_peminjaman }}"
                            data-nama_peminjaman="{{ $p->aset->nama_aset }}"
                            data-editpinjam="{{ \Carbon\Carbon::parse($p->tgl_pinjam)->format('Y-m-d') }}"
                            data-editbatas="{{ $p->tgl_batas ? \Carbon\Carbon::parse($p->tgl_batas)->format('Y-m-d') : '' }}"
                            data-editkembali="{{ $p->tgl_kembali ? \Carbon\Carbon::parse($p->tgl_kembali)->format('Y-m-d') : '' }}">
                            Ubah
                        </button>
                        @elseif($p->terlambat === 'Ya' && $p->tgl_kembali === NULL)
                        <button 
                            class="btn btn-outline-danger btn-sm w-100 btn-edit-pinjaman"
                            data-status="{{ $p->status_peminjaman }}"
                            data-id_peminjaman="{{ $p->id_peminjaman }}"
                            data-nama_peminjaman="{{ $p->aset->nama_aset }}"
                            data-editpinjam="{{ \Carbon\Carbon::parse($p->tgl_pinjam)->format('Y-m-d') }}"
                            data-editbatas="{{ $p->tgl_batas ? \Carbon\Carbon::parse($p->tgl_batas)->format('Y-m-d') : '' }}"
                            data-editkembali="{{ $p->tgl_kembali ? \Carbon\Carbon::parse($p->tgl_kembali)->format('Y-m-d') : '' }}">
                            Terlambat
                        </button>
                        @elseif($p->status_peminjaman === 'Selesai')
                        <button 
                            class="btn btn-outline-secondary btn-sm w-100 btn-cetak-pinjaman"
                            data-id_peminjaman="{{ $p->id_peminjaman }}">
                            Cetak Surat
                        </button>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <p class="text-muted">Belum ada peminjaman yang terlambat.</p>
        @endforelse

        {{-- Pagination --}}
        <div class="justify-content-center mt-3">
            {{ $terlambat->links('pagination::bootstrap-5') }}
        </div>
    </div>

    {{-- Tab Ditolak --}}
    <div class="tab-pane fade" id="ditolak" role="tabpanel">
        @forelse($ditolak as $p)
            <div class="card mt-3 mb-3 shadow-sm rounded-4">
                <div class="card-body d-flex align-items-center justify-content-between me-3">
                    {{-- Foto aset --}}
                    <div class="bg-light rounded-3 d-flex align-items-center justify-content-center me-3" style="width:200px; height:128px;">
                        <img src="{{ asset('storage/'.$p->aset->foto_aset) }}" alt="Aset" style="width:200px; height:128px; object-fit:cover; border-radius: 10px;">
                    </div>

                    {{-- Info kiri --}}
                    <div class="me-3" style="width: 240px;">
                        <h5 class="fw-bold mb-2">{{ $p->aset->nama_aset }}</h5>
                        <p class="mb-2 small"><strong>Nomor Surat:</strong> {{ $p->nomor_surat }}</p>
                        <p class="mb-2 small"><strong>Nomor Aset:</strong> {{ $p->aset->no_aset }}</p>
                        <p class="mb-2 small"><strong>Peminjam:</strong> {{ $p->karyawan->nama_karyawan }}</p>
                    </div>

                    {{-- Info kanan --}}
                    <div class="me-3" style="width: 250px;">
                        <p class="mb-2 small"><strong>Masa Pakai</strong></p>
                        <p class="mb-2 small"><strong>Tanggal Mulai:</strong> 
                            {{ $p->tgl_pinjam ? \Carbon\Carbon::parse($p->tgl_pinjam)->translatedFormat('d F Y') : '-' }}
                        </p>
                        <p class="mb-2 small"><strong>Tanggal Selesai:</strong> 
                            {{ $p->tgl_batas ? \Carbon\Carbon::parse($p->tgl_batas)->translatedFormat('d F Y') : '-' }}
                        </p>
                        @if($p->h_plus && $p->terlambat)
                            <p class="mb-2 small"><strong>Status:</strong> {{ $p->status_peminjaman }} - <strong style="color: #BE1D2D;">H+{{ $p->h_plus }}</strong></p>
                        @elseif(\Carbon\Carbon::parse($p->tgl_batas)->equalTo(\Carbon\Carbon::today()))
                            <p class="mb-2 small"><strong>Status:</strong> {{ $p->status_peminjaman }} - <strong style="color: #BE1D2D;">Batas Kembali</strong></p>
                        @else
                            <p class="mb-2 small"><strong>Status:</strong> {{ $p->status_peminjaman }}</p>
                        @endif
                    </div>
                    
                    @php
                        $aset = $p->aset;
                        $detailE = $aset->jenis_aset === 'Electronic' ? $aset->detaile : null;
                        $detailF = $aset->jenis_aset === 'Furniture' ? $aset->detailf : null;
                        $detailH = $aset->jenis_aset === 'Hardware' ? $aset->detailh : null;
                    @endphp

                    <div class="text-end" style="margin-right: 50px; width: 100px;">
                        <button class="btn btn-sm mb-3 w-100"
                                style="background-color: #255188; color: white;"
                                data-bs-toggle="modal" 
                                data-bs-target="#detailModal" 
                                data-terlambat="{{ $p->terlambat ?? '-' }}"
                                data-nama="{{ $p->aset->nama_aset }}"
                                data-nomoraset="{{ $p->aset->no_aset }}"
                                data-jenis="{{ $p->aset->jenis_aset }}"
                                data-merk="{{ $p->aset->merk }}"
                                data-serial="{{ $p->aset->serial_number }}"

                                @if($detailE)
                                    data-operating="{{ $detailE->operating_system }}"
                                    data-system="{{ $detailE->system_model }}"
                                    data-processor="{{ $detailE->processor }}"
                                    data-memory="{{ $detailE->memory }}"
                                @endif

                                @if($detailF)
                                    data-warna="{{ $detailF->warna }}"
                                    data-tempatf="{{ $detailF->tempatF }}"
                                @endif

                                @if($detailH)
                                    data-tempat="{{ $detailH->tempat }}"
                                @endif
                                
                                data-foto="{{ asset('storage/'.$p->aset->foto_aset) }}"
                                data-nomor="{{ $p->nomor_surat }}"
                                data-tglbuat="{{ \Carbon\Carbon::parse($p->tgl_pembuatan)->translatedFormat('d F Y') }}"
                                data-tglpinjam="{{ \Carbon\Carbon::parse($p->tgl_pinjam)->translatedFormat('d F Y') }}"
                                data-tglbatas="{{ $p->tgl_batas ? \Carbon\Carbon::parse($p->tgl_batas)->translatedFormat('d F Y') : '-' }}"
                                data-tglkembali="{{ $p->tgl_kembali ? \Carbon\Carbon::parse($p->tgl_kembali)->translatedFormat('d F Y') : '-' }}"
                                data-alasan="{{ $p->alasan }}"

                                data-status="{{ $p->status_peminjaman }}"
                                data-id_peminjaman="{{ $p->id_peminjaman }}"
                                data-nama_peminjaman="{{ $p->aset->nama_aset }}"
                                data-editpinjam="{{ \Carbon\Carbon::parse($p->tgl_pinjam)->format('Y-m-d') }}"
                                data-editbatas="{{ $p->tgl_batas ? \Carbon\Carbon::parse($p->tgl_batas)->format('Y-m-d') : '' }}"
                                data-editkembali="{{ $p->tgl_kembali ? \Carbon\Carbon::parse($p->tgl_kembali)->format('Y-m-d') : '' }}"
                            >
                            Detail
                        </button>

                        @if($p->status_peminjaman === 'Menunggu Konfirmasi')
                        <button 
                            class="btn btn-outline-secondary btn-sm w-100 btn-konfirmasi-pinjaman"
                            data-id_peminjaman="{{ $p->id_peminjaman }}" 
                            data-nama_peminjaman="{{ $p->aset->nama_aset }}">
                            Konfirmasi
                        </button>
                        @elseif($p->status_peminjaman === 'Disetujui')
                        <button 
                            class="btn btn-outline-secondary btn-sm w-100 btn-edit-pinjaman"
                            data-status="{{ $p->status_peminjaman }}"
                            data-id_peminjaman="{{ $p->id_peminjaman }}"
                            data-nama_peminjaman="{{ $p->aset->nama_aset }}"
                            data-editpinjam="{{ \Carbon\Carbon::parse($p->tgl_pinjam)->format('Y-m-d') }}"
                            data-editbatas="{{ $p->tgl_batas ? \Carbon\Carbon::parse($p->tgl_batas)->format('Y-m-d') : '' }}"
                            data-editkembali="{{ $p->tgl_kembali ? \Carbon\Carbon::parse($p->tgl_kembali)->format('Y-m-d') : '' }}">
                            Ubah
                        </button>
                        @elseif($p->terlambat === 'Ya' && $p->tgl_kembali === NULL)
                        <button 
                            class="btn btn-outline-danger btn-sm w-100 btn-edit-pinjaman"
                            data-status="{{ $p->status_peminjaman }}"
                            data-id_peminjaman="{{ $p->id_peminjaman }}"
                            data-nama_peminjaman="{{ $p->aset->nama_aset }}"
                            data-editpinjam="{{ \Carbon\Carbon::parse($p->tgl_pinjam)->format('Y-m-d') }}"
                            data-editbatas="{{ $p->tgl_batas ? \Carbon\Carbon::parse($p->tgl_batas)->format('Y-m-d') : '' }}"
                            data-editkembali="{{ $p->tgl_kembali ? \Carbon\Carbon::parse($p->tgl_kembali)->format('Y-m-d') : '' }}">
                            Terlambat
                        </button>
                        @elseif($p->status_peminjaman === 'Selesai')
                        <button 
                            class="btn btn-outline-secondary btn-sm w-100 btn-cetak-pinjaman"
                            data-id_peminjaman="{{ $p->id_peminjaman }}">
                            Cetak Surat
                        </button>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <p class="text-muted">Belum ada peminjaman yang ditolak.</p>
        @endforelse

        {{-- Pagination --}}
        <div class="justify-content-center mt-3">
            {{ $ditolak->links('pagination::bootstrap-5') }}
        </div>
    </div>

    {{-- Tab Selesai --}}
    <div class="tab-pane fade" id="selesai" role="tabpanel">
        @forelse($selesai as $p)
            <div class="card mt-3 mb-3 shadow-sm rounded-4">
                <div class="card-body d-flex align-items-center justify-content-between me-3">
                    {{-- Foto aset --}}
                    <div class="bg-light rounded-3 d-flex align-items-center justify-content-center me-3" style="width:200px; height:128px;">
                        <img src="{{ asset('storage/'.$p->aset->foto_aset) }}" alt="Aset" style="width:200px; height:128px; object-fit:cover; border-radius: 10px;">
                    </div>

                    {{-- Info kiri --}}
                    <div class="me-3" style="width: 240px;">
                        <h5 class="fw-bold mb-2">{{ $p->aset->nama_aset }}</h5>
                        <p class="mb-2 small"><strong>Nomor Surat:</strong> {{ $p->nomor_surat }}</p>
                        <p class="mb-2 small"><strong>Nomor Aset:</strong> {{ $p->aset->no_aset }}</p>
                        <p class="mb-2 small"><strong>Peminjam:</strong> {{ $p->karyawan->nama_karyawan }}</p>
                    </div>

                    {{-- Info kanan --}}
                    <div class="me-3" style="width: 250px;">
                        <p class="mb-2 small"><strong>Masa Pakai</strong></p>
                        <p class="mb-2 small"><strong>Tanggal Mulai:</strong> 
                            {{ $p->tgl_pinjam ? \Carbon\Carbon::parse($p->tgl_pinjam)->translatedFormat('d F Y') : '-' }}
                        </p>
                        <p class="mb-2 small"><strong>Tanggal Selesai:</strong> 
                            {{ $p->tgl_batas ? \Carbon\Carbon::parse($p->tgl_batas)->translatedFormat('d F Y') : '-' }}
                        </p>
                        @if($p->h_plus && $p->terlambat)
                            <p class="mb-2 small"><strong>Status:</strong> {{ $p->status_peminjaman }} - <strong style="color: #BE1D2D;">H+{{ $p->h_plus }}</strong></p>
                        @elseif(\Carbon\Carbon::parse($p->tgl_batas)->equalTo(\Carbon\Carbon::today()))
                            <p class="mb-2 small"><strong>Status:</strong> {{ $p->status_peminjaman }} - <strong style="color: #BE1D2D;">Batas Kembali</strong></p>
                        @else
                            <p class="mb-2 small"><strong>Status:</strong> {{ $p->status_peminjaman }}</p>
                        @endif
                    </div>
                    
                    @php
                        $aset = $p->aset;
                        $detailE = $aset->jenis_aset === 'Electronic' ? $aset->detaile : null;
                        $detailF = $aset->jenis_aset === 'Furniture' ? $aset->detailf : null;
                        $detailH = $aset->jenis_aset === 'Hardware' ? $aset->detailh : null;
                    @endphp

                    <div class="text-end" style="margin-right: 50px; width: 100px;">
                        <button class="btn btn-sm mb-3 w-100"
                                style="background-color: #255188; color: white;"
                                data-bs-toggle="modal" 
                                data-bs-target="#detailModal" 
                                data-terlambat="{{ $p->terlambat ?? '-' }}"
                                data-nama="{{ $p->aset->nama_aset }}"
                                data-nomoraset="{{ $p->aset->no_aset }}"
                                data-jenis="{{ $p->aset->jenis_aset }}"
                                data-merk="{{ $p->aset->merk }}"
                                data-serial="{{ $p->aset->serial_number }}"

                                @if($detailE)
                                    data-operating="{{ $detailE->operating_system }}"
                                    data-system="{{ $detailE->system_model }}"
                                    data-processor="{{ $detailE->processor }}"
                                    data-memory="{{ $detailE->memory }}"
                                @endif

                                @if($detailF)
                                    data-warna="{{ $detailF->warna }}"
                                    data-tempatf="{{ $detailF->tempatF }}"
                                @endif

                                @if($detailH)
                                    data-tempat="{{ $detailH->tempat }}"
                                @endif
                                
                                data-foto="{{ asset('storage/'.$p->aset->foto_aset) }}"
                                data-nomor="{{ $p->nomor_surat }}"
                                data-tglbuat="{{ \Carbon\Carbon::parse($p->tgl_pembuatan)->translatedFormat('d F Y') }}"
                                data-tglpinjam="{{ \Carbon\Carbon::parse($p->tgl_pinjam)->translatedFormat('d F Y') }}"
                                data-tglbatas="{{ $p->tgl_batas ? \Carbon\Carbon::parse($p->tgl_batas)->translatedFormat('d F Y') : '-' }}"
                                data-tglkembali="{{ $p->tgl_kembali ? \Carbon\Carbon::parse($p->tgl_kembali)->translatedFormat('d F Y') : '-' }}"
                                data-alasan="{{ $p->alasan }}"

                                data-status="{{ $p->status_peminjaman }}"
                                data-id_peminjaman="{{ $p->id_peminjaman }}"
                                data-nama_peminjaman="{{ $p->aset->nama_aset }}"
                                data-editpinjam="{{ \Carbon\Carbon::parse($p->tgl_pinjam)->format('Y-m-d') }}"
                                data-editbatas="{{ $p->tgl_batas ? \Carbon\Carbon::parse($p->tgl_batas)->format('Y-m-d') : '' }}"
                                data-editkembali="{{ $p->tgl_kembali ? \Carbon\Carbon::parse($p->tgl_kembali)->format('Y-m-d') : '' }}"
                            >
                            Detail
                        </button>

                        @if($p->status_peminjaman === 'Menunggu Konfirmasi')
                        <button 
                            class="btn btn-outline-secondary btn-sm w-100 btn-konfirmasi-pinjaman"
                            data-id_peminjaman="{{ $p->id_peminjaman }}" 
                            data-nama_peminjaman="{{ $p->aset->nama_aset }}">
                            Konfirmasi
                        </button>
                        @elseif($p->status_peminjaman === 'Disetujui')
                        <button 
                            class="btn btn-outline-secondary btn-sm w-100 btn-edit-pinjaman"
                            data-status="{{ $p->status_peminjaman }}"
                            data-id_peminjaman="{{ $p->id_peminjaman }}"
                            data-nama_peminjaman="{{ $p->aset->nama_aset }}"
                            data-editpinjam="{{ \Carbon\Carbon::parse($p->tgl_pinjam)->format('Y-m-d') }}"
                            data-editbatas="{{ $p->tgl_batas ? \Carbon\Carbon::parse($p->tgl_batas)->format('Y-m-d') : '' }}"
                            data-editkembali="{{ $p->tgl_kembali ? \Carbon\Carbon::parse($p->tgl_kembali)->format('Y-m-d') : '' }}">
                            Ubah
                        </button>
                        @elseif($p->terlambat === 'Ya' && $p->tgl_kembali === NULL)
                        <button 
                            class="btn btn-outline-danger btn-sm w-100 btn-edit-pinjaman"
                            data-status="{{ $p->status_peminjaman }}"
                            data-id_peminjaman="{{ $p->id_peminjaman }}"
                            data-nama_peminjaman="{{ $p->aset->nama_aset }}"
                            data-editpinjam="{{ \Carbon\Carbon::parse($p->tgl_pinjam)->format('Y-m-d') }}"
                            data-editbatas="{{ $p->tgl_batas ? \Carbon\Carbon::parse($p->tgl_batas)->format('Y-m-d') : '' }}"
                            data-editkembali="{{ $p->tgl_kembali ? \Carbon\Carbon::parse($p->tgl_kembali)->format('Y-m-d') : '' }}">
                            Terlambat
                        </button>
                        @elseif($p->status_peminjaman === 'Selesai')
                        <button 
                            class="btn btn-outline-secondary btn-sm w-100 btn-cetak-pinjaman"
                            data-id_peminjaman="{{ $p->id_peminjaman }}">
                            Cetak Surat
                        </button>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <p class="text-muted">Belum ada peminjaman yang selesai.</p>
        @endforelse

        {{-- Pagination --}}
        <div class="justify-content-center mt-3">
            {{ $selesai->links('pagination::bootstrap-5') }}
        </div>
    </div>

    {{-- Tab Dibatalkan --}}
    <div class="tab-pane fade" id="dibatalkan" role="tabpanel">
        @forelse($dibatalkan as $p)
            <div class="card mt-3 mb-3 shadow-sm rounded-4">
                <div class="card-body d-flex align-items-center justify-content-between me-3">
                    {{-- Foto aset --}}
                    <div class="bg-light rounded-3 d-flex align-items-center justify-content-center me-3" style="width:200px; height:128px;">
                        <img src="{{ asset('storage/'.$p->aset->foto_aset) }}" alt="Aset" style="width:200px; height:128px; object-fit:cover; border-radius: 10px;">
                    </div>

                    {{-- Info kiri --}}
                    <div class="me-3" style="width: 240px;">
                        <h5 class="fw-bold mb-2">{{ $p->aset->nama_aset }}</h5>
                        <p class="mb-2 small"><strong>Nomor Surat:</strong> {{ $p->nomor_surat }}</p>
                        <p class="mb-2 small"><strong>Nomor Aset:</strong> {{ $p->aset->no_aset }}</p>
                        <p class="mb-2 small"><strong>Peminjam:</strong> {{ $p->karyawan->nama_karyawan }}</p>
                    </div>

                    {{-- Info kanan --}}
                    <div class="me-3" style="width: 250px;">
                        <p class="mb-2 small"><strong>Masa Pakai</strong></p>
                        <p class="mb-2 small"><strong>Tanggal Mulai:</strong> 
                            {{ $p->tgl_pinjam ? \Carbon\Carbon::parse($p->tgl_pinjam)->translatedFormat('d F Y') : '-' }}
                        </p>
                        <p class="mb-2 small"><strong>Tanggal Selesai:</strong> 
                            {{ $p->tgl_batas ? \Carbon\Carbon::parse($p->tgl_batas)->translatedFormat('d F Y') : '-' }}
                        </p>
                        @if($p->h_plus && $p->terlambat)
                            <p class="mb-2 small"><strong>Status:</strong> {{ $p->status_peminjaman }} - <strong style="color: #BE1D2D;">H+{{ $p->h_plus }}</strong></p>
                        @elseif(\Carbon\Carbon::parse($p->tgl_batas)->equalTo(\Carbon\Carbon::today()))
                            <p class="mb-2 small"><strong>Status:</strong> {{ $p->status_peminjaman }} - <strong style="color: #BE1D2D;">Batas Kembali</strong></p>
                        @else
                            <p class="mb-2 small"><strong>Status:</strong> {{ $p->status_peminjaman }}</p>
                        @endif
                    </div>
                    
                    @php
                        $aset = $p->aset;
                        $detailE = $aset->jenis_aset === 'Electronic' ? $aset->detaile : null;
                        $detailF = $aset->jenis_aset === 'Furniture' ? $aset->detailf : null;
                        $detailH = $aset->jenis_aset === 'Hardware' ? $aset->detailh : null;
                    @endphp

                    <div class="text-end" style="margin-right: 50px; width: 100px;">
                        <button class="btn btn-sm mb-3 w-100"
                                style="background-color: #255188; color: white;"
                                data-bs-toggle="modal" 
                                data-bs-target="#detailModal" 
                                data-terlambat="{{ $p->terlambat ?? '-' }}"
                                data-nama="{{ $p->aset->nama_aset }}"
                                data-nomoraset="{{ $p->aset->no_aset }}"
                                data-jenis="{{ $p->aset->jenis_aset }}"
                                data-merk="{{ $p->aset->merk }}"
                                data-serial="{{ $p->aset->serial_number }}"

                                @if($detailE)
                                    data-operating="{{ $detailE->operating_system }}"
                                    data-system="{{ $detailE->system_model }}"
                                    data-processor="{{ $detailE->processor }}"
                                    data-memory="{{ $detailE->memory }}"
                                @endif

                                @if($detailF)
                                    data-warna="{{ $detailF->warna }}"
                                    data-tempatf="{{ $detailF->tempatF }}"
                                @endif

                                @if($detailH)
                                    data-tempat="{{ $detailH->tempat }}"
                                @endif
                                
                                data-foto="{{ asset('storage/'.$p->aset->foto_aset) }}"
                                data-nomor="{{ $p->nomor_surat }}"
                                data-tglbuat="{{ \Carbon\Carbon::parse($p->tgl_pembuatan)->translatedFormat('d F Y') }}"
                                data-tglpinjam="{{ \Carbon\Carbon::parse($p->tgl_pinjam)->translatedFormat('d F Y') }}"
                                data-tglbatas="{{ $p->tgl_batas ? \Carbon\Carbon::parse($p->tgl_batas)->translatedFormat('d F Y') : '-' }}"
                                data-tglkembali="{{ $p->tgl_kembali ? \Carbon\Carbon::parse($p->tgl_kembali)->translatedFormat('d F Y') : '-' }}"
                                data-alasan="{{ $p->alasan }}"

                                data-status="{{ $p->status_peminjaman }}"
                                data-id_peminjaman="{{ $p->id_peminjaman }}"
                                data-nama_peminjaman="{{ $p->aset->nama_aset }}"
                                data-editpinjam="{{ \Carbon\Carbon::parse($p->tgl_pinjam)->format('Y-m-d') }}"
                                data-editbatas="{{ $p->tgl_batas ? \Carbon\Carbon::parse($p->tgl_batas)->format('Y-m-d') : '' }}"
                                data-editkembali="{{ $p->tgl_kembali ? \Carbon\Carbon::parse($p->tgl_kembali)->format('Y-m-d') : '' }}"
                            >
                            Detail
                        </button>

                        @if($p->status_peminjaman === 'Menunggu Konfirmasi')
                        <button 
                            class="btn btn-outline-secondary btn-sm w-100 btn-konfirmasi-pinjaman"
                            data-id_peminjaman="{{ $p->id_peminjaman }}" 
                            data-nama_peminjaman="{{ $p->aset->nama_aset }}">
                            Konfirmasi
                        </button>
                        @elseif($p->status_peminjaman === 'Disetujui')
                        <button 
                            class="btn btn-outline-secondary btn-sm w-100 btn-edit-pinjaman"
                            data-status="{{ $p->status_peminjaman }}"
                            data-id_peminjaman="{{ $p->id_peminjaman }}"
                            data-nama_peminjaman="{{ $p->aset->nama_aset }}"
                            data-editpinjam="{{ \Carbon\Carbon::parse($p->tgl_pinjam)->format('Y-m-d') }}"
                            data-editbatas="{{ $p->tgl_batas ? \Carbon\Carbon::parse($p->tgl_batas)->format('Y-m-d') : '' }}"
                            data-editkembali="{{ $p->tgl_kembali ? \Carbon\Carbon::parse($p->tgl_kembali)->format('Y-m-d') : '' }}">
                            Ubah
                        </button>
                        @elseif($p->terlambat === 'Ya' && $p->tgl_kembali === NULL)
                        <button 
                            class="btn btn-outline-danger btn-sm w-100 btn-edit-pinjaman"
                            data-status="{{ $p->status_peminjaman }}"
                            data-id_peminjaman="{{ $p->id_peminjaman }}"
                            data-nama_peminjaman="{{ $p->aset->nama_aset }}"
                            data-editpinjam="{{ \Carbon\Carbon::parse($p->tgl_pinjam)->format('Y-m-d') }}"
                            data-editbatas="{{ $p->tgl_batas ? \Carbon\Carbon::parse($p->tgl_batas)->format('Y-m-d') : '' }}"
                            data-editkembali="{{ $p->tgl_kembali ? \Carbon\Carbon::parse($p->tgl_kembali)->format('Y-m-d') : '' }}">
                            Terlambat
                        </button>
                        @elseif($p->status_peminjaman === 'Selesai')
                        <button 
                            class="btn btn-outline-secondary btn-sm w-100 btn-cetak-pinjaman"
                            data-id_peminjaman="{{ $p->id_peminjaman }}">
                            Cetak Surat
                        </button>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <p class="text-muted">Belum ada peminjaman yang dibatalkan.</p>
        @endforelse

        {{-- Pagination --}}
        <div class="justify-content-center mt-3">
            {{ $dibatalkan->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>

<div class="modal fade" id="konfirmasiPinjamanModal" tabindex="-1" aria-labelledby="konfirmasiPinjamanLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
        <div class="modal-header text-white" style="background-color:#255188">
            <h5 class="modal-title fw-bold" id="konfirmasiPinjamanLabel">Konfirmasi Setuju</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            Apakah Anda yakin ingin menyetujui pinjaman aset <strong id="konfirmasiPinjamanName"></strong>?
        </div>
        <div class="modal-footer">
            <form id="declinePinjamanForm" method="POST">
                @csrf
                @method('PUT')
                <button type="submit" class="btn btn-outline-danger">Tolak</button>
            </form>
            <form id="acceptPinjamanForm" method="POST">
                @csrf
                @method('PUT')
                <button type="submit" class="btn" style="background-color: #255188; color: white;">Setujui</button>
            </form>
        </div>
        </div>
    </div>
</div>

<div class="modal fade" id="editPinjamanModal" tabindex="-1" aria-labelledby="editPinjamanLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
        <div class="modal-header text-white" style="background-color:#255188; color: white;">
            <h5 class="modal-title fw-bold" id="editPinjamanLabel">Ubah Detail Peminjaman</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form id="editPinjamanForm" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="modal-body">
                <div class="mb-3">
                    <label for="editpinjam" class="form-label">Tanggal Mulai<span style="color: red;">*</span></label>
                    <input type="date" name="tgl_pinjam" id="editpinjam" class="form-control">
                </div>
                <div class="mb-3">
                    <label for="editbatas" class="form-label">Tanggal Selesai</label>
                    <input type="date" name="tgl_batas" id="editbatas" class="form-control">
                    <div style="font-size: 13px; color:grey;">Otomatis bertambah 1 hari saat disimpan</div>
                </div>
                <div class="mb-3">
                    <label for="editkembali" class="form-label">Tanggal Kembali</label>
                    <input type="date" name="tgl_kembali" id="editkembali" class="form-control">
                    <div style="font-size: 13px; color:grey;">Jika terisi, status peminjaman "Selesai" dan status aset "Tersedia"</div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Bukti Pengembalian</label>
                    <input type="file" name="foto_bukti" class="form-control">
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

<div class="modal fade" id="detailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content shadow-lg border-0 rounded-4">
            <div class="modal-header text-white rounded-top-4" style="background-color: #255188;">
                <h5 class="modal-title fw-bold">Detail Peminjaman</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-4">
                    <div class="col-md-6 border-end">
                        <div class="text-center mb-3">
                            <img id="asetFoto" src="" alt="Foto Aset" class="img-fluid rounded shadow-sm border" style="max-height:150px; object-fit:cover;">
                        </div>
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item"><strong>Nomor Surat:</strong> <span id="pinjamNomor"></span></li>
                            <li class="list-group-item"><strong>Tanggal Pengajuan:</strong> <span id="pinjamBuat"></span></li>
                            <li class="list-group-item"><strong>Tanggal Mulai:</strong> <span id="pinjamTgl"></span></li>
                            <li class="list-group-item"><strong>Tanggal Selesai:</strong> <span id="pinjamBatas"></span></li>
                            <li class="list-group-item"><strong>Tanggal Kembali:</strong> <span id="pinjamKembali"></span></li>
                            <li class="list-group-item"><strong>Terlambat:</strong> <span id="pinjamTerlambat"></span></li>
                            <li class="list-group-item"><strong>Alasan:</strong> <span id="pinjamAlasan"></span></li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <ul class="list-group list-group-flush">
                            <li><strong>Detail Aset</strong> <span id="detailAset"></span></li>
                            <li class="list-group-item"><strong>Nama:</strong> <span id="asetNama"></span></li>
                            <li class="list-group-item"><strong>Nomor:</strong> <span id="asetNomor"></span></li>
                            <li class="list-group-item"><strong>Jenis:</strong> <span id="asetJenis"></span></li>
                            <li class="list-group-item"><strong>Merk:</strong> <span id="asetMerk"></span></li>
                            <li class="list-group-item"><strong>Serial Number:</strong> <span id="asetSerial"></span></li>
                            <li class="list-group-item electronic d-none"><strong>Operating System:</strong> <span id="asetOperating"></span></li>
                            <li class="list-group-item electronic d-none"><strong>System Model:</strong> <span id="asetSystem"></span></li>
                            <li class="list-group-item electronic d-none"><strong>Processor:</strong> <span id="asetProcessor"></span></li>
                            <li class="list-group-item electronic d-none"><strong>Memory:</strong> <span id="asetMemory"></span></li>
                            <li class="list-group-item furniture d-none"><strong>Warna:</strong> <span id="asetWarna"></span></li>
                            <li class="list-group-item furniture d-none"><strong>Tempat:</strong> <span id="asetTempatF"></span></li>
                            <li class="list-group-item hardware d-none"><strong>Tempat:</strong> <span id="asetTempat"></span></li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button id="btnKonfirmasiDalamModal" 
                    class="btn d-none btn-konfirmasi-pinjaman" style="background-color: #255188; color: white;">
                    Konfirmasi Peminjaman
                </button>
                <button id="btnUbahDalamModal" 
                    class="btn d-none btn-edit-pinjaman" style="background-color: #255188; color: white;">
                    Ubah Tanggal
                </button>
                <button id="btnCetakDalamModal" 
                    class="btn d-none btn-cetak-pinjaman" style="background-color: #255188; color: white;">
                    Cetak Surat Pengembalian
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const detailModal = document.getElementById('detailModal');
        detailModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;

            const terlambat = button.getAttribute('data-terlambat');
            const status = button.getAttribute('data-status');
            const id     = button.getAttribute('data-id_peminjaman');
            const pinjam = button.getAttribute('data-editpinjam');
            const batas  = button.getAttribute('data-editbatas');
            const kembali  = button.getAttribute('data-editkembali');

            const btnKonfirmasi = document.getElementById('btnKonfirmasiDalamModal');
            const btnUbah = document.getElementById('btnUbahDalamModal');
            const btnCetak = document.getElementById('btnCetakDalamModal');

            btnKonfirmasi.classList.add('d-none');
            btnUbah.classList.add('d-none');
            btnCetak.classList.add('d-none');

            if (status === 'Menunggu Konfirmasi') {
                btnKonfirmasi.classList.remove('d-none');
                btnKonfirmasi.setAttribute('data-id_peminjaman', id);

            } else if (status === 'Disetujui') {
                btnUbah.classList.remove('d-none');
                btnUbah.setAttribute('data-id_peminjaman', id);
                btnUbah.setAttribute('data-editpinjam', pinjam);
                btnUbah.setAttribute('data-editbatas', batas);
                btnUbah.setAttribute('data-editkembali', kembali);
            } else if (kembali === "" && terlambat === 'Ya') {
                btnUbah.classList.remove('d-none');
                btnUbah.setAttribute('data-id_peminjaman', id);
                btnUbah.setAttribute('data-editpinjam', pinjam);
                btnUbah.setAttribute('data-editbatas', batas);
                btnUbah.setAttribute('data-editkembali', kembali);
            } else if (status === 'Selesai') {
                btnCetak.classList.remove('d-none');
                btnCetak.setAttribute('data-id_peminjaman', id);
            }

            document.getElementById('asetFoto').setAttribute('src', button.getAttribute('data-foto'));
            document.getElementById('pinjamNomor').textContent   = button.getAttribute('data-nomor');
            document.getElementById('pinjamBuat').textContent     = button.getAttribute('data-tglbuat');
            document.getElementById('pinjamTgl').textContent     = button.getAttribute('data-tglpinjam');
            document.getElementById('pinjamBatas').textContent   = button.getAttribute('data-tglbatas');
            document.getElementById('pinjamKembali').textContent = button.getAttribute('data-tglkembali');
            document.getElementById('pinjamTerlambat').textContent = button.getAttribute('data-terlambat');
            document.getElementById('pinjamAlasan').textContent  = button.getAttribute('data-alasan');

            document.getElementById('asetNama').textContent = button.getAttribute('data-nama');
            document.getElementById('asetNomor').textContent = button.getAttribute('data-nomoraset');
            document.getElementById('asetJenis').textContent = button.getAttribute('data-jenis');
            document.getElementById('asetMerk').textContent = button.getAttribute('data-merk');
            document.getElementById('asetSerial').textContent = button.getAttribute('data-serial');

            const jenis = button.getAttribute('data-jenis');
            document.querySelectorAll('#detailModal .electronic, #detailModal .furniture, #detailModal .hardware')
            .forEach(el => el.classList.add('d-none'));
            if (jenis === 'Electronic') {
                document.querySelectorAll('#detailModal .electronic').forEach(el => el.classList.remove('d-none'));
                document.getElementById('asetOperating').textContent = button.getAttribute('data-operating');
                document.getElementById('asetSystem').textContent = button.getAttribute('data-system');
                document.getElementById('asetProcessor').textContent = button.getAttribute('data-processor');
                document.getElementById('asetMemory').textContent = button.getAttribute('data-memory');
            } else if (jenis === 'Furniture') {
                document.querySelectorAll('#detailModal .furniture').forEach(el => el.classList.remove('d-none'));
                document.getElementById('asetWarna').textContent = button.getAttribute('data-warna');
                document.getElementById('asetTempatF').textContent = button.getAttribute('data-tempatf');
            } else if (jenis === 'Hardware') {
                document.querySelectorAll('#detailModal .hardware').forEach(el => el.classList.remove('d-none'));
                document.getElementById('asetTempat').textContent = button.getAttribute('data-tempat');
            }
        });
    });
</script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const konfirmasiButtons = document.querySelectorAll('.btn-konfirmasi-pinjaman');
        const acceptForm = document.getElementById('acceptPinjamanForm');
        const declineForm = document.getElementById('declinePinjamanForm');
        const konfirmasiName = document.getElementById('konfirmasiPinjamanName');

        konfirmasiButtons.forEach(button => {
            button.addEventListener('click', function () {
                const id = this.dataset.id_peminjaman;
                const name = this.dataset.nama_peminjaman;

                konfirmasiName.textContent = name;

                acceptForm.action = `/admin/peminjaman/${id}/accept`;
                declineForm.action = `/admin/peminjaman/${id}/decline`;

                const detailModalEl = document.getElementById('detailModal');
                const detailModal = bootstrap.Modal.getInstance(detailModalEl);
                if (detailModal) {
                    detailModal.hide(); 
                }

                setTimeout(() => {
                    const modalKonfirmasi = new bootstrap.Modal(document.getElementById('konfirmasiPinjamanModal'));
                    modalKonfirmasi.show();
                }, 250);
            });
        });
    });
</script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const editButtons = document.querySelectorAll('.btn-edit-pinjaman');
        const editForm = document.getElementById('editPinjamanForm');
        const tglPinjam  = document.getElementById('editpinjam');
        const tglBatas  = document.getElementById('editbatas');
        const tglKembali = document.getElementById('editkembali');

        editButtons.forEach(button => {
            button.addEventListener('click', function () {
                const id   = this.dataset.id_peminjaman;
                const pinjam = this.dataset.editpinjam;
                const batas = this.dataset.editbatas;
                const kembali = this.dataset.editkembali;

                editForm.action = `/admin/peminjaman/${id}`;

                if (pinjam) tglPinjam.value = pinjam;
                if (batas) tglBatas.value = batas;
                if (kembali) tglKembali.value = kembali;

                const detailModalEl = document.getElementById('detailModal');
                const detailModal = bootstrap.Modal.getInstance(detailModalEl);
                if (detailModal) {
                    detailModal.hide(); 
                }
                setTimeout(() => {
                    const modalEdit = new bootstrap.Modal(document.getElementById('editPinjamanModal'));
                    modalEdit.show();
                }, 250);
            });
        });
    });
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const editForm = document.getElementById('editPinjamanForm');
    const declineForm = document.getElementById('declinePinjamanForm');
    const acceptForm = document.getElementById('acceptPinjamanForm');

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
    
    if (declineForm) {
        declineForm.addEventListener('submit', function (e) {
            e.preventDefault();

            Swal.fire({
                title: 'Konfirmasi',
                text: 'Apakah Anda yakin ingin menolak pinjaman?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Yakin',
                cancelButtonText: 'Tidak',
                reverseButtons: true,
                confirmButtonColor: '#c72828ff',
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
                    setTimeout(() => declineForm.submit(), 300);
                }
            });
        });
    } 
    
    if (acceptForm) {
        acceptForm.addEventListener('submit', function (e) {
            e.preventDefault();

            Swal.fire({
                title: 'Konfirmasi',
                text: 'Apakah Anda yakin ingin mennyetujui pinjaman?',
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
                    setTimeout(() => acceptForm.submit(), 300);
                }
            });
        });
    }
});
</script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (document.querySelector('.toast')) {
            var toast = new bootstrap.Toast(document.querySelector('.toast'));
            toast.show();
        }
    });
</script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const buttons = document.querySelectorAll('.btn-cetak-pinjaman');

        buttons.forEach(button => {
            button.addEventListener('click', function () {
                const id_peminjaman = this.dataset.id_peminjaman;
                window.open(`/admin/peminjaman/${id_peminjaman}/pengembalianpdf`, '_blank');
            });
        });
    });
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const params = new URLSearchParams(window.location.search);
    const tabKeys = ['menunggu_page', 'disetujui_page', 'selesai_page', 'ditolak_page', 'dibatalkan_page', 'terlambat_page'];

    for (const key of tabKeys) {
        if (params.has(key)) {
            const tabTrigger = document.querySelector(`[data-bs-target="#${key.replace('_page', '')}"]`);
            const tab = new bootstrap.Tab(tabTrigger);
            tab.show();
        }
    }
});
</script>

@endsection
