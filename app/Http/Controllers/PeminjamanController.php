<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Exception;
use Illuminate\Support\Facades\Log;
use App\Mail\StatusPinjamanChangedMail; // File function kirim email
use Illuminate\Support\Facades\Mail;    // Kirim email dengan pesan yang sudah disesuaikan
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

use App\Models\Aset;
use App\Models\DetailElectronic;
use App\Models\DetailFurniture;
use App\Models\DetailHardware;
use App\Models\Peminjaman;
use App\Models\Pemeliharaan;
use App\Models\Karyawan;

class PeminjamanController extends Controller
{
    // Menampilkan data Aset Tersedia dan Kalender Peminjaman untuk Karyawan
    public function index(Request $request)
    {
        // Untuk cek apakah peminjaman terlambat atau tidak
        $today = \Carbon\Carbon::today('Asia/Jakarta')->toDateString();

        // Update status terlambat (jika ada) dari tampilan awal website 
        Peminjaman::where('status_peminjaman', 'Disetujui')
            ->whereNotNull('tgl_batas')
            ->where('tgl_batas', '<', $today)
            ->whereNull('tgl_kembali')
            // Jika terlambat mengembalikan, status peminjaman otomatis selesai dan ditandai sebagai terlambat
            ->update([
                'terlambat' => 'Ya',
                'status_peminjaman' => 'Selesai'
            ]);

        // Mengambil data aset yang terlambat dikembalikan
        $asetTerlambat = Peminjaman::where('terlambat', 'Ya')
            ->pluck('id_aset')
            ->toArray();

        foreach ($asetTerlambat as $idAset) {
            // Jika masih dalam peminjaman aktif, sistem tidak akan update status aset
            $masihDipinjam = Peminjaman::where('id_aset', $idAset)
                ->whereIn('status_peminjaman', ['Menunggu Konfirmasi', 'Disetujui'])
                ->exists();
            if ($masihDipinjam) {
                continue;
            }

            // Jika masih dalam pemeliharaan aktif, sistem akan update aset jadi "Pemeliharaan"
            $adaPemeliharaanAktif = Pemeliharaan::where('id_aset', $idAset)
                ->whereNull('status_pemeliharaan')
                ->exists();
            if ($adaPemeliharaanAktif) {
                Aset::where('id_aset', $idAset)
                    ->update(['status_aset' => 'Pemeliharaan']);
            } else {
                Aset::where('id_aset', $idAset)
                    ->update(['status_aset' => 'Tersedia']);
            }
        }

        $search = $request->input('search');
        $sort   = $request->input('sort');

        // Data peminjaman aset yang memiliki tanggal selesai (ada batas pinjam)
        $asetDipinjam = Peminjaman::whereIn('status_peminjaman', ['Menunggu Konfirmasi', 'Disetujui'])
            ->whereNotNull('tgl_batas')
            ->pluck('id_aset');

        // Data peminjaman aset yang tidak memiliki tanggal selesai (tanpa batas pinjam)
        $asetTanpaBatas = Peminjaman::whereIn('status_peminjaman', ['Menunggu Konfirmasi', 'Disetujui'])
            ->whereNull('tgl_batas')
            ->pluck('id_aset');

        // Data aset tersedia
        $asetTersedia = Aset::where('status_aset', 'Tersedia')->pluck('id_aset');

        // Mengambil seluruh aset tersedia dan digabungkan dengan aset terpinjam dengan batas waktu (tanpa duplikat)
        // Kemudian menghapus aset terpinjam tanpa batas waktu dari pengelompokkan
        $asetIds = $asetTersedia
            ->merge($asetDipinjam)  // Menggabungkan
            ->unique()              // Menghilangkan duplikat
            ->diff($asetTanpaBatas) // Menghapus
            ->values();

        // Search dan filter sesuai inputan
        $aset = Aset::with(['detaile', 'detailf', 'detailh'])
            ->whereIn('id_aset', $asetIds)
            ->when($search, function($query, $search) {
                $query->where(function($q) use ($search) {
                    $q->where('nama_aset', 'like', "%{$search}%")
                    ->orWhere('no_aset', 'like', "%{$search}%")
                    ->orWhere('jenis_aset', 'like', "%{$search}%")
                    ->orWhere('pemakaian_aset', 'like', "%{$search}%")
                    ->orWhere('merk', 'like', "%{$search}%");
                });
            })
            // Filter hanya berdasarkan beberapa atribut (nama, jenis, pemakaian)
            ->when($sort, function($query) use ($sort) {
                $allowedSorts = [
                    'nama_aset',
                    'jenis_aset',
                    'pemakaian_aset'
                ];

                if (in_array($sort, $allowedSorts)) {
                    return $query->orderBy($sort, 'asc');
                }

                if ($sort === 'nama_desc') {
                    return $query->orderBy('nama_aset', 'desc');
                }

                return $query;
            })
            ->orderBy('nama_aset');

        // Kalender peminjaman untuk Karyawan
        $peminjamans = Peminjaman::with('aset')
            ->whereIn('status_peminjaman', ['Menunggu Konfirmasi', 'Disetujui'])
            ->whereNotNull('tgl_batas')
            ->whereNotIn('id_aset', $asetTanpaBatas)
            ->get();
        $warnaJenis = [
            'Electronic' => '#255188',
            'Hardware'   => '#BE1E2D',
            'Furniture'  => '#000000',
            'Lainnya'    => '#F1F1F1',
        ];
        $events = $peminjamans->map(function ($p) use ($warnaJenis) {
            $jenis = $p->aset->jenis_aset ?? 'Lainnya';
            return [
                'title' => $p->aset->nama_aset,
                'start' => $p->tgl_pinjam,
                'end'   => $p->tgl_batas
                            ? \Carbon\Carbon::parse($p->tgl_batas)->addDay()->toDateString()
                            : null,
                'color' => $warnaJenis[$jenis] ?? '#cdcdcdcd',
            ];
        });

        // Tab daftar aset tersedia sesuai jenis
        $semua = (clone $aset)
            ->paginate(10, ['*'], 'semua_page')
            ->appends(['tab' => 'semua', 'search' => $search, 'sort' => $sort]);
        $electronic = (clone $aset)
            ->where('jenis_aset', 'Electronic')
            ->paginate(10, ['*'], 'electronic_page')
            ->appends(['tab' => 'electronic', 'search' => $search, 'sort' => $sort]);
        $hardware = (clone $aset)
            ->where('jenis_aset', 'Hardware')
            ->paginate(10, ['*'], 'hardware_page')
            ->appends(['tab' => 'hardware', 'search' => $search, 'sort' => $sort]);
        $furniture = (clone $aset)
            ->where('jenis_aset', 'Furniture')
            ->paginate(10, ['*'], 'furniture_page')
            ->appends(['tab' => 'hardware', 'search' => $search, 'sort' => $sort]);

        return view('daftar', compact('aset', 'search', 'sort', 'events', 'semua', 'electronic', 'hardware', 'furniture'));
    }

    // Menampilkan form kosong tanpa aset terpilih
    public function formKosong()
    {
        // Mengambil data karyawan dan jabatan
        $user = auth()->user();
        $karyawan = $user->karyawan;
        $detailPertama = collect($karyawan['detail'])
                        ->whereNull('tglSelesai_jabatan')
                        ->sortBy('created_at')
                        ->first();

        $asetDipinjam = Peminjaman::whereIn('status_peminjaman', ['Menunggu Konfirmasi', 'Disetujui'])
            ->whereNotNull('tgl_batas')
            ->pluck('id_aset');

        $asetTanpaBatas = Peminjaman::whereIn('status_peminjaman', ['Menunggu Konfirmasi', 'Disetujui'])
            ->whereNull('tgl_batas')
            ->pluck('id_aset');

        $asetTersedia = Aset::where('status_aset', 'Tersedia')->pluck('id_aset');

        $asetIds = $asetTersedia
            ->merge($asetDipinjam)
            ->unique()
            ->diff($asetTanpaBatas)
            ->values();

        $aset = Aset::with(['detaile', 'detailf', 'detailh'])
            ->whereIn('id_aset', $asetIds)
            ->orderBy('nama_aset')
            ->get();

        return view('pinjam', compact('karyawan', 'detailPertama', 'aset'));
    }

    // Menampilkan form beserta data aset terpilih
    public function form($id_aset)
    {
        $user = auth()->user();
        $karyawan = $user->karyawan;
        $detailPertama = collect($karyawan['detail'])
                        ->whereNull('tglSelesai_jabatan')
                        ->sortBy('created_at')
                        ->first();

        $aset = Aset::findOrFail($id_aset);

        return view('pinjam', compact('karyawan', 'detailPertama', 'aset'));
    }

    // Tambah data Peminjaman oleh Karyawan
    public function store(Request $request)
    {
        try {
            DB::beginTransaction();

            $validated = $request->validate([
                'tgl_pembuatan' => 'nullable|date',
                'tgl_pinjam' => 'required|date',
                'tgl_batas' => [
                    'nullable',
                    'date',
                    function ($attribute, $value, $fail) use ($request) {
                        if ($request->tgl_pinjam && $value < $request->tgl_pinjam) {
                            $fail('Tanggal selesai harus sama atau setelah tanggal mulai.');
                        }
                    },
                ],
                'tgl_kembali' => 'nullable|date',
                'alasan' => 'required|string|max:255',
                'status_peminjaman' => 'nullable|string|max:255',
                'id_aset' => 'required|exists:asets,id_aset',
                'id_karyawan' => 'required|exists:karyawans,id_karyawan',
            ]);

            // Jika tanggal selesai terisi, maka otomatis bertambah 1 Hari
            if (!empty($validated['tgl_batas'])) {
                $validated['tgl_batas'] = Carbon::parse($validated['tgl_batas'])->addDay()->toDateString();
            }

            // Generate nomor surat peminjaman
            // Mengambil data peminjaman dari tahun dan bulan yang sama
            $last = Peminjaman::whereYear('tgl_pembuatan', now()->year)
                ->whereMonth('tgl_pembuatan', now()->month)
                ->orderBy('id_peminjaman', 'desc') // Diurutkan dari id_peminjaman terbesar
                ->first();

            // Mengambil angka setelah "21." dari nomor surat terakhir
            if ($last) {
                preg_match('/21\.(\d+)\//', $last->nomor_surat, $matches);
                $lastNumber = isset($matches[1]) ? (int)$matches[1] : 0;
            } else {
                $lastNumber = 0; // Kalau tidak ada, mulai dari 0
            }

            // Tambah 1 dari nomor surat sebeluknya, kemudian dijadikan format 3 digit dengan 0 di depannya
            $nextNumber = str_pad($lastNumber + 1, 3, '0', STR_PAD_LEFT);

            // Mengubah angka menjadi romawi (function selanjutnya)
            $bulanRomawi = $this->bulanKeRomawi(now()->format('m'));

            // Membuat nomor surat baru
            $validated['nomor_surat'] = "21.$nextNumber/FT-SPp/$bulanRomawi/" . now()->year;

            $validated['tgl_pembuatan'] = now();
            $validated['status_peminjaman'] = "Menunggu Konfirmasi";

            // Cek bentrok berdasarkan tanggal dari peminjaman lain
            $cekBentrok = Peminjaman::where('id_aset', $validated['id_aset'])
            ->whereIn('status_peminjaman', ['Menunggu Konfirmasi', 'Disetujui'])
            ->where(function ($query) use ($validated) {
                $tglPinjamBaru = $validated['tgl_pinjam'];
                $tglBatasBaru  = $validated['tgl_batas'];

                // Query cek bentrok berdasarkan inputan
                if ($tglBatasBaru) {
                    $query->where(function ($q) use ($tglPinjamBaru, $tglBatasBaru) {
                        $q->whereBetween('tgl_pinjam', [$tglPinjamBaru, $tglBatasBaru])
                        ->orWhereBetween('tgl_batas', [$tglPinjamBaru, $tglBatasBaru])
                        ->orWhere(function ($sub) use ($tglPinjamBaru, $tglBatasBaru) {
                            $sub->where('tgl_pinjam', '<=', $tglPinjamBaru)
                                ->where('tgl_batas', '>=', $tglBatasBaru);
                        });
                    });
                } else {
                    $query->where(function ($q) use ($tglPinjamBaru) {
                        $q->where(function ($sub) use ($tglPinjamBaru) {
                            $sub->whereNotNull('tgl_batas')
                                ->where('tgl_pinjam', '<=', $tglPinjamBaru)
                                ->where('tgl_batas', '>=', $tglPinjamBaru);
                        })
                        ->orWhere(function ($sub) {
                            $sub->whereNull('tgl_batas');
                        });
                    });
                }
            })
            ->exists();

            // Jika terdapat kondisi yang sesuai (bentrok), maka muncul error handling
            if ($cekBentrok) {
                DB::rollBack();
                return redirect()->route('daftar')->with('error', 'Data gagal ditambahkan: Aset sudah dipinjam pada rentang tanggal tersebut');
            } else {
                $peminjaman = Peminjaman::create($validated);

                // Jika tanggal selesai tidak diisi, maka aset tidak bisa dipinjam lagi walaupun status masih "Menunggu Konfirmasi" dan tidak akan muncul di Kalender
                if (is_null($peminjaman->tgl_batas)) {
                    $aset = Aset::find($peminjaman->id_aset);
                    if ($aset) {
                        $aset->status_aset = 'Terpinjam';
                        $aset->save();
                    }
                }

                // Kirim email terdapat pinjaman baru ke seluruh Admin
                $admins = Karyawan::whereHas('detail.jabatan', function ($q) {
                            $q->where('nama_jabatan', 'Admin');
                        })->with('user')->get();
                $subject = 'Pinjaman Baru';
                $message = "Halo Admin! Terdapat pinjaman baru yang masuk, nih. Jangan lupa dikonfirmasi statusnya yaa~ 😊";
                foreach ($admins as $admin) {
                    if ($admin->user && $admin->user->email) {
                        try {
                            Mail::to($admin->user->email)->send(
                                new StatusPinjamanChangedMail($subject, $message)
                            );
                            Log::info('✅ Email notifikasi berhasil dikirim.', [
                                'to' => $admin->user->email,
                                'subject' => $subject,
                            ]);
                        } catch (\Exception $e) {
                            Log::error('❌ Gagal mengirim email notifikasi.', [
                                'to' => $admin->user->email ?? 'Tidak ada email',
                                'error' => $e->getMessage(),
                            ]);
                        }
                    } else {
                        Log::warning('⚠️ Karyawan tidak memiliki user/email.', [
                            'id_karyawan' => $admin->id_karyawan,
                            'nama_karyawan' => $admin->nama_karyawan,
                        ]);
                    }
                }

                DB::commit();
                return redirect()->route('histori')->with('success', 'Data berhasil ditambahkan');
            }
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('daftar')->with('error', 'Data gagal ditambahkan: ' . $e->getMessage());
        }
    }

    // Mengubah angka ke romawi
    private function bulanKeRomawi($bulan)
    {
        $romawi = [
            'I', 'II', 'III', 'IV', 'V', 'VI',
            'VII', 'VIII', 'IX', 'X', 'XI', 'XII'
        ];
        return $romawi[((int)$bulan) - 1];
    }

    // Menampilkan histori peminjaman Karyawan
    public function histori(Request $request)
    {
        $user = auth()->user(); 
        $karyawan = $user->karyawan;

        $search = $request->input('search');
        $sort   = $request->input('sort');

        // Search dan filter data peminjaman
        $peminjaman = Peminjaman::with([
            'aset.detaile',
            'aset.detailf',
            'aset.detailh',
            'karyawan'
        ])
            ->where('id_karyawan', $karyawan->id_karyawan)
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->whereHas('aset', function ($asetQuery) use ($search) {
                        $asetQuery->where(function ($sub) use ($search) {
                            $sub->where('nama_aset', 'like', "%{$search}%")
                                ->orWhere('jenis_aset', 'like', "%{$search}%")
                                ->orWhere('no_aset', 'like', "%{$search}%")
                                ->orWhere('merk', 'like', "%{$search}%")
                                ->orWhere('serial_number', 'like', "%{$search}%");
                        });
                    })
                    ->orWhere('alasan', 'like', "%{$search}%")
                    ->orWhere('status_peminjaman', 'like', "%{$search}%")
                    ->orWhere('nomor_surat', 'like', "%{$search}%");
                });
            })
            ->when($sort, function ($query) use ($sort) {
                $asetFields = ['nama_aset', 'jenis_aset', 'no_aset', 'merk', 'serial_number'];
                if (in_array($sort, $asetFields)) {
                    return $query
                        ->join('asets', 'peminjamen.id_aset', '=', 'asets.id_aset')
                        ->orderBy("asets.$sort", 'asc')
                        ->select('peminjamen.*');
                }
                return $query->orderBy("peminjamen.$sort", 'asc');
            })
            ->orderBy('peminjamen.updated_at', 'desc');

        // Tab histori peminjaman berdasarkan status
        $semua = (clone $peminjaman)
            ->paginate(10, ['*'], 'semua_page')
            ->appends(['tab' => 'semua', 'search' => $search, 'sort' => $sort]);
        $menunggu = (clone $peminjaman)
            ->where('status_peminjaman', 'Menunggu Konfirmasi')
            ->paginate(10, ['*'], 'menunggu_page')
            ->appends(['tab' => 'menunggu', 'search' => $search, 'sort' => $sort]);
        $disetujui = (clone $peminjaman)
            ->where('status_peminjaman', 'Disetujui')
            ->paginate(10, ['*'], 'disetujui_page')
            ->appends(['tab' => 'disetujui', 'search' => $search, 'sort' => $sort]);
        $selesai = (clone $peminjaman)
            ->where('status_peminjaman', 'Selesai')
            ->whereNull('terlambat')
            ->paginate(10, ['*'], 'selesai_page')
            ->appends(['tab' => 'selesai', 'search' => $search, 'sort' => $sort]);
        $ditolak = (clone $peminjaman)
            ->where('status_peminjaman', 'Ditolak')
            ->paginate(10, ['*'], 'ditolak_page')
            ->appends(['tab' => 'ditolak', 'search' => $search, 'sort' => $sort]);
        $dibatalkan = (clone $peminjaman)
            ->where('status_peminjaman', 'Dibatalkan')
            ->paginate(10, ['*'], 'dibatalkan_page')
            ->appends(['tab' => 'dibatalkan', 'search' => $search, 'sort' => $sort]);
        $terlambat = (clone $peminjaman)
            ->where('terlambat', 'Ya')
            ->paginate(10, ['*'], 'terlambat_page')
            ->appends(['tab' => 'terlambat', 'search' => $search, 'sort' => $sort]);

        // Badge notif pada tab berdasarkan status
        $notifMenunggu = Peminjaman::where('id_karyawan', $karyawan->id_karyawan)
            ->where('status_peminjaman', 'Menunggu Konfirmasi')
            ->count();
        $notifTerlambat = Peminjaman::where('id_karyawan', $karyawan->id_karyawan)
            ->where('status_peminjaman', 'Selesai')
            ->where('terlambat', 'Ya')
            ->whereNull('tgl_kembali')
            ->count();
        $notifBatas = Peminjaman::where('id_karyawan', $karyawan->id_karyawan)
            ->where('status_peminjaman', 'Disetujui')
            ->whereDate('tgl_batas', Carbon::today())
            ->whereNull('tgl_kembali')
            ->count();

        return view('histori', compact(
            'search',
            'sort',
            'semua',
            'menunggu',
            'disetujui',
            'selesai',
            'ditolak',
            'dibatalkan',
            'terlambat',
            'notifMenunggu',
            'notifTerlambat',
            'notifBatas'
        ));
    }

    // Ubah tanggal peminjaman oleh Karyawan
    public function editTanggal(Request $request, $id_peminjaman)
    {
        try {
            DB::beginTransaction();

            $validated = $request->validate([
                'tgl_pinjam' => 'required|date',
                'tgl_batas' => [
                    'nullable',
                    'date',
                    function ($attribute, $value, $fail) use ($request) {
                        if ($request->tgl_pinjam && $value < $request->tgl_pinjam) {
                            $fail('Tanggal selesai harus sama atau setelah tanggal mulai.');
                        }
                    },
                ],
            ]);

            if (!empty($validated['tgl_batas'])) {
                $validated['tgl_batas'] = Carbon::parse($validated['tgl_batas'])->addDay()->toDateString();
            }

            $peminjaman = Peminjaman::findOrFail($id_peminjaman);

            $cekBentrok = Peminjaman::where('id_aset', $peminjaman->id_aset)
                ->where('id_peminjaman', '!=', $id_peminjaman)
                ->where(function ($q) use ($validated) {
                    if (!empty($validated['tgl_batas'])) {
                        $q->where(function ($query) use ($validated) {
                            $query->whereBetween('tgl_pinjam', [$validated['tgl_pinjam'], $validated['tgl_batas']])
                                ->orWhereBetween('tgl_batas', [$validated['tgl_pinjam'], $validated['tgl_batas']])
                                ->orWhere(function ($sub) use ($validated) {
                                    $sub->where('tgl_pinjam', '<=', $validated['tgl_pinjam'])
                                        ->where('tgl_batas', '>=', $validated['tgl_batas']);
                                });
                        });
                    }

                    $q->orWhereNull('tgl_batas');
                })
                ->whereIn('status_peminjaman', ['Menunggu Konfirmasi', 'Disetujui'])
                ->exists();

            if ($cekBentrok) {
                DB::rollBack();
                return redirect()->route('histori')->with('error', 'Tanggal bentrok dengan peminjaman lain yang masih aktif!');
            }

            $dataUpdate = [
                'tgl_pinjam' => $validated['tgl_pinjam'],
                'tgl_batas' => $validated['tgl_batas'] ?? null,
            ];

            $peminjaman->update($dataUpdate);

            DB::commit();
            return redirect()->route('histori')->with('success', 'Data berhasil diperbarui!');
        } catch (Exception $e) {
            DB::rollBack();
            return redirect()->route('histori')->with('error', 'Data gagal diperbarui: '.$e->getMessage());
        }
    }

    // Membatalkan pinjaman oleh Karyawan
    public function cancel($id_peminjaman)
    {
        try{
            $peminjaman = Peminjaman::findOrFail($id_peminjaman);

            if ($peminjaman->status_peminjaman === 'Menunggu Konfirmasi') {
                $peminjaman->update([
                    'status_peminjaman' => 'Dibatalkan'
                ]);

                // Cek kondisi sebelum ubah status aset
                $masihDipinjam = Peminjaman::where('id_aset', $peminjaman->id_aset)
                    ->whereIn('status_peminjaman', ['Menunggu Konfirmasi', 'Disetujui'])
                    ->exists();
                $adaPemeliharaan = Pemeliharaan::where('id_aset', $peminjaman->id_aset)
                    ->whereNull('status_pemeliharaan')
                    ->exists();
                if (!$masihDipinjam) {
                    if ($adaPemeliharaan) {
                        $peminjaman->aset->update(['status_aset' => 'Pemeliharaan']);
                    } else {
                        $peminjaman->aset->update(['status_aset' => 'Tersedia']);
                    }
                }
                
                // Kirim email terdapat pinjaman dibatalkan ke seluruh Admin
                $admins = Karyawan::whereHas('detail.jabatan', function ($q) {
                            $q->where('nama_jabatan', 'Admin');
                        })->with('user')->get();
                $subject = 'Pinjaman Dibatalkan';
                $message = "Halo Admin! Terdapat pinjaman {$peminjaman->aset->nama_aset} yang dibatalkan oleh {$peminjaman->karyawan->nama_karyawan}. Jangan lupa dicek detailnya yaa~ 😊";
                foreach ($admins as $admin) {
                    if ($admin->user && $admin->user->email) {
                        try {
                            Mail::to($admin->user->email)->send(
                                new StatusPinjamanChangedMail($subject, $message)
                            );
                            Log::info('✅ Email notifikasi berhasil dikirim.', [
                                'to' => $admin->user->email,
                                'subject' => $subject,
                            ]);
                        } catch (\Exception $e) {
                            Log::error('❌ Gagal mengirim email notifikasi.', [
                                'to' => $admin->user->email ?? 'Tidak ada email',
                                'error' => $e->getMessage(),
                            ]);
                        }
                    } else {
                        Log::warning('⚠️ Karyawan tidak memiliki user/email.', [
                            'id_karyawan' => $admin->id_karyawan,
                            'nama_karyawan' => $admin->nama_karyawan,
                        ]);
                    }
                }

                return redirect()->route('histori')->with(['success' => 'Data berhasil dibatalkan!']);
            } else {
                return redirect()->route('histori')->with('error','Peminjaman tidak bisa dibatalkan karena sudah diproses.');
            }
        } catch (Exception $e) {
            return redirect()->route('histori')->with('error','Data gagal dibatalkan: '.$e->getMessage());
        }
    }

    // Hapus data Peminjaman dari database (tidak digunakan)
    public function destroy($id_peminjaman)
    {
        try{
            $peminjaman = Peminjaman::findOrFail($id_peminjaman);

            $peminjaman->delete();

            return redirect()->route('histori')->with(['success' => 'Data berhasil dihapus!']);
        } catch (Exception $e) {
            return redirect()->route('histori')->with('error','Data gagal dihapus: '.$e->getMessage());
        }
    }

    // Menampilkan seluruh data Peminjaman untuk Admin
    public function peminjaman(Request $request)
    {
        $search = $request->input('search');
        $sort   = $request->input('sort');
        $user   = auth()->user();
        $karyawan = $user->karyawan;

        // Search dan filter data peminjaman
        $peminjaman = Peminjaman::with([
                'aset.detaile',
                'aset.detailf',
                'aset.detailh',
                'karyawan'
            ])
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->whereHas('aset', function ($asetQuery) use ($search) {
                        $asetQuery->where(function ($sub) use ($search) {
                            $sub->where('nama_aset', 'like', "%{$search}%")
                                ->orWhere('jenis_aset', 'like', "%{$search}%")
                                ->orWhere('no_aset', 'like', "%{$search}%")
                                ->orWhere('merk', 'like', "%{$search}%")
                                ->orWhere('serial_number', 'like', "%{$search}%");
                        });
                    })
                    ->orWhereHas('karyawan', function ($karyawanQuery) use ($search) {
                        $karyawanQuery->where('nama_karyawan', 'like', "%{$search}%");
                    })
                    ->orWhere('alasan', 'like', "%{$search}%")
                    ->orWhere('status_peminjaman', 'like', "%{$search}%")
                    ->orWhere('nomor_surat', 'like', "%{$search}%");
                });
            })
            ->when($sort, function ($query) use ($sort) {
                $asetFields = ['nama_aset', 'jenis_aset', 'no_aset', 'merk', 'serial_number'];
                if (in_array($sort, $asetFields)) {
                    return $query
                        ->join('asets', 'peminjamen.id_aset', '=', 'asets.id_aset')
                        ->orderBy("asets.$sort", 'asc')
                        ->select('peminjamen.*');
                }
                return $query->orderBy("peminjamen.$sort", 'asc');
            })
            ->orderBy('peminjamen.updated_at', 'desc');

        // Tab berdasarkan status peminjaman
        $semua = (clone $peminjaman)
            ->paginate(10, ['*'], 'semua_page')
            ->appends(['tab' => 'semua', 'search' => $search, 'sort' => $sort]);
        $menunggu = (clone $peminjaman)
            ->where('status_peminjaman', 'Menunggu Konfirmasi')
            ->paginate(10, ['*'], 'menunggu_page')
            ->appends(['tab' => 'menunggu', 'search' => $search, 'sort' => $sort]);
        $disetujui = (clone $peminjaman)
            ->where('status_peminjaman', 'Disetujui')
            ->paginate(10, ['*'], 'disetujui_page')
            ->appends(['tab' => 'disetujui', 'search' => $search, 'sort' => $sort]);
        $selesai = (clone $peminjaman)
            ->where('status_peminjaman', 'Selesai')
            ->whereNull('terlambat')
            ->paginate(10, ['*'], 'selesai_page')
            ->appends(['tab' => 'selesai', 'search' => $search, 'sort' => $sort]);
        $ditolak = (clone $peminjaman)
            ->where('status_peminjaman', 'Ditolak')
            ->paginate(10, ['*'], 'ditolak_page')
            ->appends(['tab' => 'ditolak', 'search' => $search, 'sort' => $sort]);
        $dibatalkan = (clone $peminjaman)
            ->where('status_peminjaman', 'Dibatalkan')
            ->paginate(10, ['*'], 'dibatalkan_page')
            ->appends(['tab' => 'dibatalkan', 'search' => $search, 'sort' => $sort]);
        $terlambat = (clone $peminjaman)
            ->where('terlambat', 'Ya')
            ->paginate(10, ['*'], 'terlambat_page')
            ->appends(['tab' => 'terlambat', 'search' => $search, 'sort' => $sort]);

        // Badge notif pada tab berdasarkan status
        $notifMenunggu = Peminjaman::where('status_peminjaman', 'Menunggu Konfirmasi')->count();
        $notifTerlambat = Peminjaman::where('status_peminjaman', 'Selesai')
            ->where('terlambat', 'Ya')
            ->whereNull('tgl_kembali')
            ->count();
        $notifBatas = Peminjaman::where('status_peminjaman', 'Disetujui')
            ->whereDate('tgl_batas', Carbon::today())
            ->whereNull('tgl_kembali')
            ->count();

        return view('admin.peminjaman', compact(
            'search',
            'sort',
            'semua',
            'menunggu',
            'disetujui',
            'selesai',
            'ditolak',
            'dibatalkan',
            'terlambat',
            'notifMenunggu',
            'notifTerlambat',
            'notifBatas'
        ));
    }

    // Menyetujui peminjaman aset
    public function accept($id_peminjaman)
    {
        try{
            $peminjaman = Peminjaman::findOrFail($id_peminjaman);

            if($peminjaman->aset->status_aset !== "Pemeliharaan") {
                $peminjaman->update([
                    'status_peminjaman' => 'Disetujui'
                ]);

                $peminjaman->aset->update([
                    'status_aset' => 'Terpinjam'
                ]); 
                
                // Kirim email ke Karyawan bahwa pinjaman Disetujui
                $email = $peminjaman->karyawan->user->email;
                $subject = 'Pinjaman Disetujui';
                $message = "Halo {$peminjaman->karyawan->nama_karyawan}! Pinjaman {$peminjaman->aset->nama_aset} berhasil disetujui Admin!. Dijaga baik-baik asetnya yaa~ 😊";
                Mail::to($email)->send(
                    new StatusPinjamanChangedMail($subject, $message)
                );

                return redirect()->route('peminjaman')->with(['success' => 'Data berhasil disetujui!']);
            } else {
                return redirect()->route('peminjaman')->with('error','Data gagal disetujui: Aset sedang dalam Pemeliharaan');
            }
        } catch (Exception $e) {
            return redirect()->route('peminjaman')->with('error','Data gagal disetujui: '.$e->getMessage());
        }
    }

    // Menolak peminjaman aset
    public function decline($id_peminjaman)
    {
        try{
            $peminjaman = Peminjaman::findOrFail($id_peminjaman);

            $peminjaman->update([
                'status_peminjaman' => 'Ditolak'
            ]);

            // Cek kondisi sebelum ubah status aset
            $masihDipinjam = Peminjaman::where('id_aset', $peminjaman->id_aset)
                ->whereIn('status_peminjaman', ['Menunggu Konfirmasi', 'Disetujui'])
                ->exists();
            $adaPemeliharaan = Pemeliharaan::where('id_aset', $peminjaman->id_aset)
                ->whereNull('status_pemeliharaan')
                ->exists();
            if (!$masihDipinjam) {
                if ($adaPemeliharaan) {
                    $peminjaman->aset->update(['status_aset' => 'Pemeliharaan']);
                } else {
                    $peminjaman->aset->update(['status_aset' => 'Tersedia']);
                }
            }

            // Kirim email ke Karyawan bahwa pinjaman Ditolak
            $email = $peminjaman->karyawan->user->email;
            $subject = 'Pinjaman Ditolak';
            $message = "Halo {$peminjaman->karyawan->nama_karyawan}! Pinjaman {$peminjaman->aset->nama_aset} ditolak Admin, nih. Jangan sedih dan segera hubungi Admin yaa~ 😊";
            Mail::to($email)->send(
                new StatusPinjamanChangedMail($subject, $message)
            );

            return redirect()->route('peminjaman')->with(['success' => 'Data berhasil ditolak!']);
        } catch (Exception $e) {
            return redirect()->route('peminjaman')->with('error','Data gagal ditolak: '.$e->getMessage());
        }
    }

    // Ubah data peminjaman oleh Admin
    public function update(Request $request, $id_peminjaman)
    {
        try {
            DB::beginTransaction();

            $validated = $request->validate([
                'tgl_pinjam' => 'required|date',
                'tgl_batas' => [
                    'nullable',
                    'date',
                    function ($attribute, $value, $fail) use ($request) {
                        if ($request->tgl_pinjam && $value < $request->tgl_pinjam) {
                            $fail('Tanggal selesai harus sama atau setelah tanggal mulai.');
                        }
                    },
                ],
                'tgl_kembali' => [
                    'nullable',
                    'date',
                    function ($attribute, $value, $fail) use ($request) {
                        if ($request->tgl_pinjam && $value < $request->tgl_pinjam) {
                            $fail('Tanggal kembali harus sama atau setelah tanggal mulai.');
                        }
                    },
                ],
                'foto_bukti' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            ], [
                'foto_bukti.image' => 'File foto harus berupa gambar.',
                'foto_bukti.mimes' => 'Format foto harus jpeg, png, jpg, atau gif.',
                'foto_bukti.max' => 'Ukuran foto maksimal 2MB.',
            ]);

            // Tanggal selesai otomatis bertambah 1 Hari
            if (!empty($validated['tgl_batas'])) {
                $validated['tgl_batas'] = Carbon::parse($validated['tgl_batas'])
                    ->addDay()
                    ->toDateString();
            }

            $peminjaman = Peminjaman::findOrFail($id_peminjaman);

            if ($request->hasFile('foto_bukti')) {
                $validated['foto_bukti'] = $request->file('foto_bukti')
                    ->store('peminjaman', 'public');
            }

            // Cek bentrok tanggal peminjaman lain
            $cekBentrok = Peminjaman::where('id_aset', $peminjaman->id_aset)
                ->where('id_peminjaman', '!=', $id_peminjaman)
                ->where(function ($q) use ($validated) {
                    if (!empty($validated['tgl_batas'])) {
                        $q->where(function ($query) use ($validated) {
                            $query->whereBetween('tgl_pinjam', [$validated['tgl_pinjam'], $validated['tgl_batas']])
                                ->orWhereBetween('tgl_batas', [$validated['tgl_pinjam'], $validated['tgl_batas']])
                                ->orWhere(function ($sub) use ($validated) {
                                    $sub->where('tgl_pinjam', '<=', $validated['tgl_pinjam'])
                                        ->where('tgl_batas', '>=', $validated['tgl_batas']);
                                });
                        });
                    }
                    $q->orWhereNull('tgl_batas');
                })
                ->whereIn('status_peminjaman', ['Menunggu Konfirmasi', 'Disetujui'])
                ->exists();

            if ($cekBentrok) {
                DB::rollBack();
                return redirect()->route('peminjaman')
                    ->with('error', 'Tanggal bentrok dengan peminjaman lain yang masih aktif!');
            }

            $peminjaman->update([
                'tgl_pinjam' => $validated['tgl_pinjam'] ?? $peminjaman->tgl_pinjam,
                'tgl_batas' => $validated['tgl_batas'] ?? null,
                'tgl_kembali' => $validated['tgl_kembali'] ?? null,
                'foto_bukti' => $validated['foto_bukti'] ?? $peminjaman->foto_bukti,
            ]);

            if (!empty($validated['tgl_kembali'])) {
                $peminjaman->update(['status_peminjaman' => 'Selesai']);

                $masihDipinjam = Peminjaman::where('id_aset', $peminjaman->id_aset)
                    ->where('id_peminjaman', '!=', $peminjaman->id_peminjaman)
                    ->whereIn('status_peminjaman', ['Menunggu Konfirmasi', 'Disetujui'])
                    ->exists();

                if (!$masihDipinjam) {
                    $adaPemeliharaanAktif = Pemeliharaan::where('id_aset', $peminjaman->id_aset)
                        ->whereNull('status_pemeliharaan')
                        ->exists();
                    $peminjaman->aset->update([
                        'status_aset' => $adaPemeliharaanAktif ? 'Pemeliharaan' : 'Tersedia'
                    ]);
                }
            }

            DB::commit();
            return redirect()->route('peminjaman')
                ->with('success', 'Data berhasil diperbarui!');
        } catch (Exception $e) {
            DB::rollBack();
            return redirect()->route('peminjaman')
                ->with('error', 'Data gagal diperbarui: ' . $e->getMessage());
        }
    }

    // Cetak PDF pengembalian aset oleh Admin
    public function pengembalianpdf($id_peminjaman)
    {
        $peminjaman = Peminjaman::with(['aset', 'karyawan'])
                    ->where('id_peminjaman', $id_peminjaman)
                    ->findOrFail($id_peminjaman);

        $pdf = Pdf::loadView('pdf.surat_pengembalian', compact('peminjaman'))
                ->setPaper('A4', 'portrait');

        return $pdf->stream('Surat_Pengembalian_'.$peminjaman->id_peminjaman.'.pdf');
    }

    // Cetak PDF peminjaman aset oleh Karyawan
    public function peminjamanpdf($id_peminjaman)
    {
        $peminjaman = Peminjaman::with(['aset', 'karyawan'])
                    ->where('id_peminjaman', $id_peminjaman)
                    ->findOrFail($id_peminjaman);

        $pdf = Pdf::loadView('pdf.surat_peminjaman', compact('peminjaman'))
                ->setPaper('A4', 'portrait');

        return $pdf->stream('Surat_Peminjaman_'.$peminjaman->id_peminjaman.'.pdf');
    }

}
