<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title>Dashboard</title>

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-KK94CHFLLe+nY2dmCWGMq91rCGa5gtU4mk92HdvYe+M/SXH301p5ILy+dN9+nJOZ" crossorigin="anonymous">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

        <link href='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css' rel='stylesheet' />
        <script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js'></script>

        <link href="https://cdn.jsdelivr.net/npm/tom-select/dist/css/tom-select.css" rel="stylesheet">
        <script src="https://cdn.jsdelivr.net/npm/tom-select/dist/js/tom-select.complete.min.js"></script>

        <style>
            @import url('https://fonts.googleapis.com/css2?family=Titillium+Web:ital,wght@0,200;0,300;0,400;0,600;0,700;0,900;1,200;1,300;1,400;1,600;1,700&display=swap');

            :root {
                --primary-clr: #255188;
                --bg-clr: #f2f4f5;
                --white-bg: #fff;
                --dark-text-clr: #000000;
                --light-text-clr: #ffffff;
                --hover-clr: #f1f1f1;
            }

            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
                font-family: "Titillium Web", sans-serif;
            }

            body {
                min-height: 100vh;
                display: flex;
                /* align-items: center;
                justify-content: center; */
                background: var(--bg-clr);
                margin: 0;
            }

            .logo {
                display: flex;
                align-items: center;
                gap: 10px;
                height: 60px;
                
            }

            .logo-a {
                width: 40px;
            }

            .logo-b {
                width: 150px;
                opacity: 0;
                transform: translateX(-10px);
                transition: all 0.3s ease;
                pointer-events: none;
            }

            .container.active .logo-b {
                opacity: 1;
                transform: translateX(0);
            }

            .container {
                top: 0;
                left: 0;
                min-height: 100vh;
                width: 85px;
                padding: 20px;
                background-color: var(--white-bg);
                overflow: hidden;
                transition: all 0.3s ease;
                border-top-right-radius: 10px;
                border-bottom-right-radius: 10px;
                box-shadow: 2px 0 10px rgba(0, 0, 0, 0.05);
            }

            .container.active {
                width: 250px;
            }

            .container .logo {
                width: 100%;
                margin-bottom: 30px;
            }

            .container ul {
                list-style: none;
                display: flex;
                flex-direction: column;
                gap: 10px;
                padding: 0;
            }

            .link-item a {
                display: flex;
                align-items: center;
                width: 100%;
                padding: 10px;
                border-radius: 10px;
                text-decoration: none;
                font-size: 16px;
                white-space: nowrap;
                text-transform: capitalize;
                color: var(--dark-text-clr);
            }

            .link-item a span {
                transition: transform 0.5s;
                transform: translateX(100px);
            }

            .link-item form {
                display: flex;
                align-items: center;
                width: 100%;
                padding: 10px;
                border-radius: 10px;
                text-decoration: none;
                font-size: 16px;
                white-space: nowrap;
                color: var(--dark-text-clr);
            }

            .link-item form span {
                transition: transform 0.5s;
                transform: translateX(100px);
            }

            .container.active .link-item a span {
                transition-delay: calc(0.02s * var(--i));
                transform: translateX(0px);
            }

            .link-item a:hover {
                background-color: var(--hover-clr);
            }

            .link-item.active a {
                color: var(--light-text-clr);
                background-color: var(--primary-clr);
            }

            .container.active .link-item form span {
                transition-delay: calc(0.02s * var(--i));
                transform: translateX(0px);
            }

            .link-item form:hover {
                background-color: var(--hover-clr);
            }

            .link-item.active form {
                color: var(--light-text-clr);
                background-color: var(--primary-clr);
            }

            .link-item ion-icon {
                min-width: 20px;
                min-height: 20px;
                margin-right: 20px;
                position: relative;
            }

            .link-item img {
                width: 25px;
                height: 25px;
                margin-right: 20px;
                border-radius: 50%;
                align-items: center;
                justify-content: center;
            }

            .link-item ion-icon.noti-icon::before {
                content: "";
                display: block;
                position: absolute;
                top: 3px;
                right: 2px;
                width: 6px;
                height: 6px;
                border-radius: 50%;
                background-color: var(--primary-clr);
                border: 1px solid var(--white-bg);
            }

            .link-item a .num-noti {
                margin-left: 40px;
                font-size: 12px;
                color: var(--light-text-clr);
                background-color: var(--primary-clr);
                min-width: 15px;
                height: 15px;
                display: flex;
                align-items: center;
                justify-content: center;
                border-radius: 50%;
            }

            .link-item.active a .num-noti {
                color: var(--primary-clr);
                background-color: var(--white-bg);
            }

            .badge-tetap {
                background-color: #BE1E2D !important;
                color: #fff;
            }

            .badge-kontrak {
                background-color: #255188 !important;
                color: #fff;
            }

            .badge-magang {
                background-color: #000000 !important;
                color: #fff;
            }

            .badge-default {
                background-color: #F1F1F1 !important;
                color: #fff;
            }

            .content-wrapper {
                flex: 1;
                padding: 30px;
                transition: margin-left 0.3s ease;
                background: #ffffff;
            }

            .btn-logout {
                background: none;
                border: none;
                color: inherit;
                font: inherit;
                width: 100%;
                text-align: left;
                display: flex;
                align-items: center;
                border-radius: 10px;
                cursor: pointer;
            }

            .btn-logout:hover {
                background-color: var(--hover-clr);
            }

            .link-item.active .btn-logout {
                background-color: var(--primary-clr);
                color: var(--light-text-clr);
            }
        </style>
    </head>

    <body>
        @php
            $karyawan = Auth::user();
            $details = collect($karyawan['karyawan']['detail']);
            $hasAdmin = $details->contains(function($detail) {
                return isset($detail['jabatan']['nama_jabatan']) 
                    && $detail['jabatan']['nama_jabatan'] === 'Admin'
                    && empty($detail['tglSelesai_jabatan']);
            });
        @endphp

        @if($hasAdmin)
            <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>

            <script>
            document.addEventListener('DOMContentLoaded', () => {
                const skipAdminPrompt = sessionStorage.getItem('skipAdminPrompt');
                if (!skipAdminPrompt) {
                    Swal.fire({
                        title: 'Halo, Admin!',
                        text: 'Mau pindah ke tampilan Admin?',
                        imageUrl: '{{ asset('images/favicon.png') }}',
                        imageWidth: 100,
                        imageHeight: 100,
                        imageAlt: 'Logo Perusahaan',
                        showCancelButton: true,
                        reverseButtons: true,
                        confirmButtonText: 'Ya, Pindah',
                        confirmButtonColor: '#255188',
                        cancelButtonText: 'Tidak',
                        cancelButtonColor: '#6c757d',
                        background: '#f9f9f9',
                        color: '#333',
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = "{{ url('/admin/beranda') }}";
                        } else {
                            sessionStorage.setItem('skipAdminPrompt', 'true');
                        }
                    });
                }
            });
            </script>
        @endif
        <div class="container">
            <div class="logo">
                <img src="{{ asset('images/favicon.png') }}" class="logo-a" alt="Logo" width="50">
                <img src="{{ asset('images/fontbiru.png') }}" class="logo-b" alt="Fourtrezz" width="50">
            </div>
            <ul>
                <li class="link-item">
                    <a href="#" class="link"
                    data-bs-toggle="modal"
                    data-bs-target="#detailKaryawanModal"
                    data-nama="{{ $karyawan->karyawan->nama_karyawan ?? 'Nama' }}"
                    data-jabatan="{{ optional($karyawan->karyawan->detail->whereNull('tglSelesai_jabatan')->first()->jabatan)->nama_jabatan ?? 'Jabatan' }}"
                    data-email="{{ $karyawan->email ?? '-' }}"
                    data-telp="{{ $karyawan->karyawan->noTelp_karyawan ?? '-' }}"
                    data-tglmasuk="{{ $karyawan->karyawan->tglMasuk_karyawan ?? '-' }}"
                    >
                        <img src="https://img.icons8.com/?size=100&id=g4yImWPgSUpf&format=png&color=000000" alt="Profile">
                        <span style="--i: 1">
                            <h5>{{ $karyawan->karyawan->nama_karyawan ?? 'Nama' }}</h5>
                            <p style="margin-bottom: 0;">
                                {{ optional($karyawan->karyawan->detail->whereNull('tglSelesai_jabatan')->first()->jabatan)->nama_jabatan ?? 'Jabatan' }}
                            </p>
                        </span>
                    </a>
                </li>
                <li class="link-item {{ request()->is('daftar') ? 'active' : '' }}">
                    <a href="{{ url('/daftar') }}" class="link">
                        <ion-icon name="cube-outline"></ion-icon>
                        <span style="--i: 2">Daftar Aset</span>
                    </a>
                </li>
                <li class="link-item {{ request()->is('pinjam') ? 'active' : '' }}">
                    <a href="{{ url('/pinjam') }}" class="link">
                        <ion-icon name="document-text-outline"></ion-icon>
                        <span style="--i: 3">Pinjam Aset</span>
                    </a>
                </li>
                <li class="link-item {{ request()->is('histori') ? 'active' : '' }}">
                    <a href="{{ url('/histori') }}" class="link">
                        @php
                            use App\Models\Peminjaman;
                            use Carbon\Carbon;
                            $jumlah = Peminjaman::where('id_karyawan', $karyawan->id_karyawan)
                                ->where(function ($query) {
                                    $query->where('status_peminjaman', 'Menunggu Konfirmasi')
                                        ->orWhere(function ($q) {
                                            $q->where('status_peminjaman', 'Selesai')
                                            ->where('terlambat', 'Ya')
                                            ->whereNull('tgl_kembali');
                                        })
                                        ->orWhere(function ($q) {
                                            $q->where('status_peminjaman', 'Disetujui')
                                            ->whereDate('tgl_batas', Carbon::today())
                                            ->whereNull('tgl_kembali');
                                        });
                                })
                                ->count();
                        @endphp
                        @if($jumlah !== 0)
                        <ion-icon class="noti-icon" name="time-outline"></ion-icon>
                        <span style="--i: 4">Histori</span>
                        <span class="num-noti" style="margin-left: 70px;">{{ $jumlah ?? 0 }}</span>
                        @else
                        <ion-icon name="time-outline"></ion-icon>
                        <span style="--i: 4">Histori</span>
                        @endif
                    </a>
                </li>

                @if($hasAdmin)
                <li class="link-item {{ request()->is('admin/beranda') ? 'active' : '' }}">
                    <a href="{{ url('/admin/beranda') }}" class="link">
                        <ion-icon name="swap-horizontal-outline"></ion-icon
                        ><span style="--i: 7">Pindah Tampilan</span>
                    </a>
                </li>
                @endif
                <li class="link-item">
                    <form action="{{ route('logout') }}" method="POST" class="link" 
                        onsubmit="sessionStorage.removeItem('skipAdminPrompt');">
                        @csrf
                        <button type="submit" class="btn-logout">
                            <ion-icon name="log-out-outline" style="color: red;"></ion-icon>
                            <span style="--i: 8; color: red;">Logout</span>
                        </button>
                    </form>
                </li>
            </ul>
        </div>

        <div class="content-wrapper">
            @yield('content')
        </div>

        <div class="modal fade" id="detailKaryawanModal" tabindex="-1" aria-labelledby="detailKaryawanLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content rounded-4 shadow">
                    <div class="modal-header text-white rounded-top-4" style="background-color: #255188">
                        <h5 class="modal-title fw-bold" id="detailKaryawanLabel">Detail Profile</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body">
                        <div class="mb-3">
                            <strong>Nama:</strong>
                            <p id="modalNama" class="mb-0"></p>
                        </div>
                        <div class="mb-3">
                            <strong>Jabatan:</strong>
                            <p id="modalJabatan" class="mb-0"></p>
                        </div>
                        <div class="mb-3">
                            <strong>Email:</strong>
                            <p id="modalEmail" class="mb-0"></p>
                        </div>
                        <div class="mb-3">
                            <strong>Telepon:</strong>
                            <p id="modalTelp" class="mb-0"></p>
                        </div>
                        <div class="mb-3">
                            <strong>Tanggal Masuk:</strong>
                            <p id="modalTglMasuk" class="mb-0"></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" 
                integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" 
                crossorigin="anonymous">
        </script>
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        @stack('scripts')

        <script
            type="module"
            src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js">
        </script>
        <script
            nomodule
            src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js">
        </script>
        <script>
            const container = document.querySelector(".container");
            const linkItems = document.querySelectorAll(".link-item");

            container.addEventListener("mouseenter", () => {
                container.classList.add("active");
            });

            container.addEventListener("mouseleave", () => {
                container.classList.remove("active");
            });

            for (let i = 0; i < linkItems.length; i++) {
                linkItems[i].addEventListener("click", (e) => {
                    const link = linkItems[i].querySelector("a");

                    if (link && link.hasAttribute("data-bs-toggle")) {
                        return;
                    }

                    linkItems.forEach((linkItem) => {
                        linkItem.classList.remove("active");
                    });
                    linkItems[i].classList.add("active");
                });
            }
        </script>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const detailModal = document.getElementById('detailKaryawanModal');
                detailModal.addEventListener('show.bs.modal', function (event) {
                    const button = event.relatedTarget;

                    const nama = button.getAttribute('data-nama');
                    const jabatan = button.getAttribute('data-jabatan');
                    const email = button.getAttribute('data-email');
                    const telp = button.getAttribute('data-telp');
                    const tglmasuk = button.getAttribute('data-tglmasuk');

                    function formatTanggal(tanggal) {
                        const options = { day: 'numeric', month: 'long', year: 'numeric' };
                        return new Date(tanggal).toLocaleDateString('id-ID', options);
                    }

                    detailModal.querySelector('#modalNama').textContent = nama;
                    detailModal.querySelector('#modalJabatan').textContent = jabatan;
                    detailModal.querySelector('#modalEmail').textContent = email;
                    detailModal.querySelector('#modalTelp').textContent = telp;
                    detailModal.querySelector('#modalTglMasuk').textContent = formatTanggal(tglmasuk);
                });
            });
        </script>
    </body>
</html>