@extends('admin.dashboard')

@section('content')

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

<div class="d-flex justify-content-between">
    <h2 class="fw-bold mb-4 text-dark">Dashboard</h2>
    @if($jumlahReq > 0)
    <div class="text-end">
        <a href="{{ route('peminjaman') }}" class="position-relative" style="text-decoration: none; color: inherit;">
            <i class="bi bi-bell" style="font-size: 25px; color: #255188;"></i>
            <span 
                class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
                style="font-size: 12px; padding: 4px 7px;">
                {{ $jumlahReq }}
            </span>
        </a>
    </div>
    @endif
</div>

{{-- === Bagian Statistik Aset === --}}
<div class="row g-4 mb-4 justify-content-center align-items-center">
    {{-- Total Aset --}}
    <div class="col-md-4">
        <div class="card p-3 d-flex flex-column justify-content-between">
            <div>
                <div class="card-title">Total Aset</div>
                <div class="big-number fs-1">{{ $totalAset }} Aset</div>
            </div>
            <a href="{{ route('aset.index') }}" class="icon-circle align-self-end mt-2 text-decoration-none">
                <i class="bi bi-arrow-up-right"></i>
            </a>
        </div>
    </div>

    {{-- Jenis Aset --}}
    <div class="col-md-4">
        <div class="card p-4 d-flex flex-row justify-content-between align-items-center">
            <div class="chart-legend">
                <div class="card-title">Jenis Aset</div>
                <div><strong class="fs-6" style="color: #255188">• {{ $electronic }}</strong> <span>Electronic</span></div>
                <div><strong class="fs-6" style="color: #BE1E2D">• {{ $hardware }}</strong> <span>Hardware</span></div>
                <div><strong class="fs-6" style="color: #000000">• {{ $furniture }}</strong> <span>Furniture</span></div>
            </div>
            <div class="chart-container">
                <canvas id="jenisChart"></canvas>
                <div class="chart-center-text fs-3">{{ $totalAset }}</div>
            </div>
        </div>
    </div>

    {{-- Status Aset --}}
    <div class="col-md-4">
        <div class="card p-4 d-flex flex-row justify-content-between align-items-center">
            <div class="chart-legend">
                <div class="card-title">Status Aset</div>
                <div><strong class="fs-6" style="color: #255188">• {{ $tersedia }}</strong> <span>Tersedia</span></div>
                <div><strong class="fs-6" style="color: #BE1E2D">• {{ $terpinjam }}</strong> <span>Terpinjam</span></div>
                <div><strong class="fs-6" style="color: #000000">• {{ $pemeliharaan }}</strong> <span>Pemeliharaan</span></div>
            </div>
            <div class="chart-container">
                <canvas id="statusChart"></canvas>
                <div class="chart-center-text fs-3">{{ $totalAset }}</div>
            </div>
        </div>
    </div>
</div>

{{-- === Bagian Statistik Karyawan === --}}
<div class="row g-4 mb-4 justify-content-center align-items-center">
    {{-- Total Karyawan --}}
    <div class="col-md-4">
        <div class="card p-3 d-flex flex-column justify-content-between">
            <div>
                <div class="card-title">Total Karyawan</div>
                <div class="big-number fs-1">{{ $totalKaryawan }} Karyawan</div>
            </div>
            <a href="{{ route('karyawan.index') }}" class="icon-circle align-self-end mt-2 text-decoration-none">
                <i class="bi bi-arrow-up-right"></i>
            </a>
        </div>
    </div>

    {{-- Gender Karyawan --}}
    <div class="col-md-4">
        <div class="card p-4 d-flex flex-row justify-content-between align-items-center">
            <div class="chart-legend">
                <div class="card-title">Gender Karyawan</div>
                <div><strong class="fs-5" style="color: #255188">• {{ $pria }}</strong> <span>Pria</span></div>
                <div><strong class="fs-5" style="color: #BE1E2D">• {{ $wanita }}</strong> <span>Wanita</span></div>
            </div>
            <div class="chart-container">
                <canvas id="genderChart"></canvas>
                <div class="chart-center-text fs-3">{{ $totalKaryawan }}</div>
            </div>
        </div>
    </div>

    {{-- Status Karyawan --}}
    <div class="col-md-4">
        <div class="card p-4 d-flex flex-row justify-content-between align-items-center">
            <div class="chart-legend">
                <div class="card-title">Status Karyawan</div>
                <div><strong class="fs-6" style="color: #255188">• {{ $tetap }}</strong> <span>Tetap</span></div>
                <div><strong class="fs-6" style="color: #BE1E2D">• {{ $kontrak }}</strong> <span>Kontrak</span></div>
                <div><strong class="fs-6" style="color: #000000">• {{ $magang }}</strong> <span>Magang</span></div>
            </div>
            <div class="chart-container">
                <canvas id="karyawanChart"></canvas>
                <div class="chart-center-text fs-3">{{ $totalKaryawan }}</div>
            </div>
        </div>
    </div>
</div>

{{-- === Data Aset Tersedia === --}}
<div class="card shadow-sm p-3 mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="fw-bold mb-0">Data Aset Tersedia</h6>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Nama Aset</th>
                    <th>Jenis</th>
                    <th>Nomor</th>
                </tr>
            </thead>
            <tbody>
                @forelse($asetTersedia as $i => $aset)
                <tr>
                    <td>{{ $i+1 }}</td>
                    <td class="fw-semibold">{{ $aset->nama_aset }}</td>
                    <td>
                        @php
                            $badgeClass = match($aset->jenis_aset) {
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
                            {{ $aset->jenis_aset }}
                        </span>
                    </td>
                    <td>{{ $aset->no_aset }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center text-muted py-4">
                        <i class="bi bi-box-seam fs-3 d-block mb-2"></i>
                        Belum ada aset tersedia.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- === Request Peminjaman === --}}
<div class="card shadow-sm p-3 mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="fw-bold mb-0">Request Peminjaman</h6>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Nama Karyawan</th>
                    <th>Jabatan</th>
                    <th>Tanggal Pengajuan</th>
                    <th>Nama Aset</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reqPeminjaman as $i => $p)
                <tr>
                    <td>{{ $i+1 }}</td>
                    <td class="fw-semibold">{{ $p->karyawan->nama_karyawan }}</td>
                    <td>{{ $p->karyawan->detail->first()->jabatan->nama_jabatan ?? '-' }}</td>
                    <td>{{ \Carbon\Carbon::parse($p->tgl_pembuatan)->translatedFormat('d M Y') }}</td>
                    <td>{{ $p->aset->nama_aset }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted py-4">
                        <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                        Belum ada request peminjaman.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- === Data Karyawan === --}}
<div class="card shadow-sm p-3">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="fw-bold mb-0">Data Karyawan</h6>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Nama Karyawan</th>
                    <th>Jabatan</th>
                    <th>Status</th>
                    <th>Tanggal Lahir</th>
                </tr>
            </thead>
            <tbody>
                @forelse($karyawan as $i => $p)
                <tr>
                    <td>{{ $i+1 }}</td>
                    <td class="fw-semibold">{{ $p->nama_karyawan }}</td>
                    <td>
                        {{ $p->detail->first()->jabatan->nama_jabatan ?? '-' }}
                    </td>
                    <td>
                        <span class="badge 
                            @if($p->status_karyawan === 'Tetap') badge-tetap
                            @elseif($p->status_karyawan === 'Kontrak') badge-kontrak
                            @elseif($p->status_karyawan === 'Magang') badge-magang
                            @else bg-info @endif">
                            {{ $p->status_karyawan }}
                        </span>
                    </td>
                    <td>{{ $p->tglLahir_karyawan ? \Carbon\Carbon::parse($p->tglLahir_karyawan)->translatedFormat('d F Y') : '-' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted py-4">
                        <i class="bi bi-people fs-3 d-block mb-2"></i>
                        Belum ada data karyawan.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection

@push('styles')
<style>
  .card {
    border-radius: 16px;
    box-shadow: 0px 4px 8px rgba(0,0,0,0.05);
  }

  .card-title {
    font-size: 16px;
    font-weight: 700;
    color: #000;
    margin-bottom: 8px;
  }

  .big-number {
    font-size: 48px;
    font-weight: 700;
    color: #000;
  }

  .icon-circle {
    background: #255188;
    color: #fff;
    width: 36px;
    height: 36px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
  }

  .chart-container {
    position: relative;
    width: 120px;
    height: 120px;
    margin-left: 10px;
  }

  .chart-center-text {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    font-weight: bold;
    font-size: 18px;
  }

  .chart-legend {
    font-size: 14px;
  }

  .chart-legend strong {
    font-weight: 700;
    color: #000;
  }

  .chart-legend span {
    color: #6c757d;
    font-weight: 400;
  }

  .alert-custom {
    border: 1px solid #255188;
    color: #255188;
    background: #ffffff;
    display: inline-block;
    padding: 8px 16px;
    border-radius: 12px;
    font-weight: 500;
    margin-bottom: 20px;
  }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  function createDoughnutChart(id, data, colors) {
    new Chart(document.getElementById(id), {
      type: 'doughnut',
      data: {
        datasets: [{
          data: data,
          backgroundColor: colors,
          borderWidth: 0
        }]
      },
      options: {
        cutout: '70%',
        plugins: { legend: { display: false } }
      }
    });
  }

  createDoughnutChart('statusChart', [{{ $tersedia }}, {{ $terpinjam }}, {{ $pemeliharaan }}], ['#255188', '#BE1E2D', '#000000']);
  createDoughnutChart('jenisChart', [{{ $electronic }}, {{ $hardware }}, {{ $furniture }}], ['#255188', '#BE1E2D', '#000000']);
  createDoughnutChart('genderChart', [{{ $pria }}, {{ $wanita }}], ['#255188', '#BE1E2D']);
  createDoughnutChart('karyawanChart', [{{ $tetap }}, {{ $kontrak }}, {{ $magang }}], ['#255188', '#BE1E2D', '#000000']);
</script>
@endpush
