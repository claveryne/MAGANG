@extends('dashboard')

@section('content')

<style>
    .fc .fc-daygrid-day-number,
    .fc .fc-col-header-cell-cushion {
        text-decoration: none !important;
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

<div class="d-flex justify-content-between flex-wrap mb-3">
    <ul class="nav nav-tabs mt-3" id="jenisTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button style="color: #255188;" class="nav-link active" id="semua-tab" data-bs-toggle="tab" data-bs-target="#semua" type="button" role="tab">
                Semua
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button style="color: #255188;" class="nav-link" id="electronic-tab" data-bs-toggle="tab" data-bs-target="#electronic" type="button" role="tab">
                Electronic
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button style="color: #255188;" class="nav-link" id="hardware-tab" data-bs-toggle="tab" data-bs-target="#hardware" type="button" role="tab">
                Hardware
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button style="color: #255188;" class="nav-link" id="furniture-tab" data-bs-toggle="tab" data-bs-target="#furniture" type="button" role="tab">
                Furniture
            </button>
        </li>
    </ul>

    <form action="{{ route('daftar') }}" method="GET" class="d-flex">
        <select name="sort" class="form-select rounded-pill shadow-sm m-2" style="width: 180px;">
            <option value="">Urutkan</option>
            <option value="nama_aset" {{ $sort == 'nama_aset' ? 'selected' : '' }}>Nama A → Z</option>
            <option value="nama_desc" {{ $sort == 'nama_desc' ? 'selected' : '' }}>Nama Z → A</option>
            <!-- <option value="jenis_aset" {{ $sort == 'jenis_aset' ? 'selected' : '' }}>Jenis</option> -->
            <option value="pemakaian_aset" {{ $sort == 'pemakaian_aset' ? 'selected' : '' }}>Pemakaian</option>
        </select>
    
        <div class="input-group">
            <input type="text" name="search" value="{{ old('search', $search) }}" 
                class="form-control rounded-pill shadow-sm m-2" placeholder="Cari...">
            <button type="submit" class="btn fa fa-search custom-outline rounded-pill m-2"></button>
        </div>
    </form>
</div>

<div class="container-fluid mt-4">
    <div class="d-flex" style="gap: 20px;">
        <div class="flex-grow-1" style="flex-basis: 65%; max-width: 65%; overflow-y: auto; max-height: 81vh;">
            <div class="tab-content" id="jenisTabsContent">
                {{-- Tab Semua --}}
                <div class="tab-pane fade show active" id="semua" role="tabpanel">
                    @forelse($semua as $a)
                        <div class="card mb-3 shadow-sm rounded-4">
                            <div class="card-body d-flex flex-wrap align-items-center justify-content-between">
                                <div class="d-flex align-items-center flex-wrap">
                                    <div class="bg-light rounded-3 d-flex align-items-center justify-content-center me-3 mb-2" style="width:180px; height:115px;">
                                        <img src="{{ asset('storage/'.$a->foto_aset) }}" alt="Aset"
                                            style="width:180px; height:115px; object-fit:cover; border-radius:10px;">
                                    </div>
                                    
                                    <div class="me-4" style="min-width:125px;">
                                        <h6 class="fw-bold mb-2">{{ $a->nama_aset }}</h6>
                                        <p class="mb-1 small"><strong>Jenis:</strong> {{ $a->jenis_aset }}</p>
                                        <p class="mb-1 small"><strong>Merk:</strong> {{ $a->merk }}</p>
                                    </div>

                                    <div class="me-4 mt-4" style="max-width:155px;">
                                        <p class="mb-1 small"><strong>Nomor:</strong> {{ substr($a->no_aset, -4) }}</p>
                                        <p class="mb-1 small"><strong>Pemakaian:</strong> {{ $a->pemakaian_aset }}</p>
                                    </div>
                                </div>

                                <div class="text-end" style="width:65px; margin-right: 15px;">
                                    <button class="btn btn-sm btn-outline-secondary w-100"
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
                                        data-tempatf="{{ optional($a->detailf)->tempatf }}"
                                        data-tempat="{{ optional($a->detailh)->tempat }}"
                                        data-keterangan="{{ $a->keterangan ?? '-' }}"
                                        data-urlpinjam="{{ route('form', $a->id_aset) }}">
                                        Detail
                                    </button>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted mt-3 text-center">Belum ada aset tersedia.</p>
                    @endforelse

                    <div class="justify-content-center mt-3">
                        {{ $semua->links('pagination::bootstrap-5') }}
                    </div>
                </div>

                {{-- Tab Electronic --}}
                <div class="tab-pane fade show" id="electronic" role="tabpanel">
                    @forelse($electronic as $a)
                        <div class="card mb-3 shadow-sm rounded-4">
                            <div class="card-body d-flex flex-wrap align-items-center justify-content-between">
                                <div class="d-flex align-items-center flex-wrap">
                                    <div class="bg-light rounded-3 d-flex align-items-center justify-content-center me-3 mb-2" style="width:180px; height:115px;">
                                        <img src="{{ asset('storage/'.$a->foto_aset) }}" alt="Aset"
                                            style="width:180px; height:115px; object-fit:cover; border-radius:10px;">
                                    </div>
                                    
                                    <div class="me-4" style="min-width:125px;">
                                        <h6 class="fw-bold mb-2">{{ $a->nama_aset }}</h6>
                                        <p class="mb-1 small"><strong>Jenis:</strong> {{ $a->jenis_aset }}</p>
                                        <p class="mb-1 small"><strong>Merk:</strong> {{ $a->merk }}</p>
                                    </div>

                                    <div class="me-4 mt-4" style="max-width:155px;">
                                        <p class="mb-1 small"><strong>Nomor:</strong> {{ substr($a->no_aset, -4) }}</p>
                                        <p class="mb-1 small"><strong>Pemakaian:</strong> {{ $a->pemakaian_aset }}</p>
                                    </div>
                                </div>

                                <div class="text-end" style="width:65px; margin-right: 15px;">
                                    <button class="btn btn-sm btn-outline-secondary w-100"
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
                                        data-tempatf="{{ optional($a->detailf)->tempatf }}"
                                        data-tempat="{{ optional($a->detailh)->tempat }}"
                                        data-keterangan="{{ $a->keterangan ?? '-' }}"
                                        data-urlpinjam="{{ route('form', $a->id_aset) }}">
                                        Detail
                                    </button>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted mt-3 text-center">Belum ada aset Electronic tersedia.</p>
                    @endforelse

                    <div class="justify-content-center mt-3">
                        {{ $electronic->links('pagination::bootstrap-5') }}
                    </div>
                </div>

                {{-- Tab Hardware --}}
                <div class="tab-pane fade show" id="hardware" role="tabpanel">
                    @forelse($hardware as $a)
                        <div class="card mb-3 shadow-sm rounded-4">
                            <div class="card-body d-flex flex-wrap align-items-center justify-content-between">
                                <div class="d-flex align-items-center flex-wrap">
                                    <div class="bg-light rounded-3 d-flex align-items-center justify-content-center me-3 mb-2" style="width:180px; height:115px;">
                                        <img src="{{ asset('storage/'.$a->foto_aset) }}" alt="Aset"
                                            style="width:180px; height:115px; object-fit:cover; border-radius:10px;">
                                    </div>
                                    
                                    <div class="me-4" style="min-width:125px;">
                                        <h6 class="fw-bold mb-2">{{ $a->nama_aset }}</h6>
                                        <p class="mb-1 small"><strong>Jenis:</strong> {{ $a->jenis_aset }}</p>
                                        <p class="mb-1 small"><strong>Merk:</strong> {{ $a->merk }}</p>
                                    </div>

                                    <div class="me-4 mt-4" style="max-width:155px;">
                                        <p class="mb-1 small"><strong>Nomor:</strong> {{ substr($a->no_aset, -4) }}</p>
                                        <p class="mb-1 small"><strong>Pemakaian:</strong> {{ $a->pemakaian_aset }}</p>
                                    </div>
                                </div>

                                <div class="text-end" style="width:65px; margin-right: 15px;">
                                    <button class="btn btn-sm btn-outline-secondary w-100"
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
                                        data-tempatf="{{ optional($a->detailf)->tempatf }}"
                                        data-tempat="{{ optional($a->detailh)->tempat }}"
                                        data-keterangan="{{ $a->keterangan ?? '-' }}"
                                        data-urlpinjam="{{ route('form', $a->id_aset) }}">
                                        Detail
                                    </button>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted mt-3 text-center">Belum ada aset Hardware tersedia.</p>
                    @endforelse

                    <div class="justify-content-center mt-3">
                        {{ $hardware->links('pagination::bootstrap-5') }}
                    </div>
                </div>

                {{-- Tab Furniture --}}
                <div class="tab-pane fade show" id="furniture" role="tabpanel">
                    @forelse($furniture as $a)
                        <div class="card mb-3 shadow-sm rounded-4">
                            <div class="card-body d-flex flex-wrap align-items-center justify-content-between">
                                <div class="d-flex align-items-center flex-wrap">
                                    <div class="bg-light rounded-3 d-flex align-items-center justify-content-center me-3 mb-2" style="width:180px; height:115px;">
                                        <img src="{{ asset('storage/'.$a->foto_aset) }}" alt="Aset"
                                            style="width:180px; height:115px; object-fit:cover; border-radius:10px;">
                                    </div>
                                    
                                    <div class="me-4" style="min-width:125px;">
                                        <h6 class="fw-bold mb-2">{{ $a->nama_aset }}</h6>
                                        <p class="mb-1 small"><strong>Jenis:</strong> {{ $a->jenis_aset }}</p>
                                        <p class="mb-1 small"><strong>Merk:</strong> {{ $a->merk }}</p>
                                    </div>

                                    <div class="me-4 mt-4" style="max-width:155px;">
                                        <p class="mb-1 small"><strong>Nomor:</strong> {{ substr($a->no_aset, -4) }}</p>
                                        <p class="mb-1 small"><strong>Pemakaian:</strong> {{ $a->pemakaian_aset }}</p>
                                    </div>
                                </div>

                                <div class="text-end" style="width:65px; margin-right: 15px;">
                                    <button class="btn btn-sm btn-outline-secondary w-100"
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
                                        data-tempatf="{{ optional($a->detailf)->tempatf }}"
                                        data-tempat="{{ optional($a->detailh)->tempat }}"
                                        data-keterangan="{{ $a->keterangan ?? '-' }}"
                                        data-urlpinjam="{{ route('form', $a->id_aset) }}">
                                        Detail
                                    </button>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted mt-3 text-center">Belum ada aset Furniture tersedia.</p>
                    @endforelse

                    <div class="justify-content-center mt-3">
                        {{ $furniture->links('pagination::bootstrap-5') }}
                    </div>
                </div>
                
            </div>
        </div>

        <div style="flex-basis: 40%; min-width: 35%; position: sticky; top: 80px; max-height: 70vh;">
            <div class="card shadow-sm p-3 rounded-4">
                <div id="calendar"></div>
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
                        <!-- <a id="modalPinjamBtn" href="#" class="btn btn-success" style="margin-top: 30px;">Pinjam Aset</a> -->
                    </div>
                    <div class="col-md-7">
                        <ul class="list-group list-group-flush">
                        <li class="list-group-item"><strong>Nama Aset:</strong> <span id="asetNama"></span></li>
                        <li class="list-group-item"><strong>Nomor:</strong> <span id="asetNomor"></span></li>
                        <li class="list-group-item"><strong>Jenis:</strong> <span id="asetJenis"></span></li>                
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
            <div class="modal-footer">
                <a id="modalPinjamBtn" href="#" class="btn" style="background-color: #255188; color: white;">Pinjam Aset</a>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
    const detailModal = document.getElementById('detailModal');
    detailModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;

        const nama = button.getAttribute('data-nama');
        const nomor = button.getAttribute('data-nomor');
        const jenis = button.getAttribute('data-jenis');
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

        const pinjamUrl = button.getAttribute('data-urlpinjam');
        document.getElementById('modalPinjamBtn').setAttribute('href', pinjamUrl);

        document.getElementById('asetNama').textContent = nama;
        document.getElementById('asetNomor').textContent = nomor;
        document.getElementById('asetJenis').textContent = jenis;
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
    const searchInput = document.getElementById('searchInput');
    const tableRows   = document.querySelectorAll('#asetTable tbody tr');

    searchInput.addEventListener('keyup', function () {
        const value = this.value.toLowerCase();

        tableRows.forEach(row => {
        const rowText = row.textContent.toLowerCase();
        row.style.display = rowText.includes(value) ? '' : 'none';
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
    document.addEventListener('DOMContentLoaded', function() {

        var calendarEl = document.getElementById('calendar');
        var calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            height:600,
            locale: 'id',
            events: @json($events),
            eventClick: function(info) {
                alert('Aset: ' + info.event.title + '\nTanggal: ' + info.event.start.toLocaleDateString());
            }
        });
        calendar.render();
    });
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const params = new URLSearchParams(window.location.search);
    const tabKeys = ['semua_page', 'electronic_page', 'hardware_page', 'furniture_page'];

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
