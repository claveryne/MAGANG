<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Exception;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;     // Untuk menampilkan log di storage\logs\laravel.log
use Illuminate\Validation\Rule;         // Untuk atribut unik

use App\Models\Karyawan;
use App\Models\Jabatan;
use App\Models\DetailJabatan;
use App\Models\Aset;
use App\Models\DetailElectronic;
use App\Models\DetailFurniture;
use App\Models\DetailHardware;
use App\Models\Peminjaman;
use App\Models\Pemeliharaan;

class KaryawanController extends Controller
{
    // Tampilan data di Dashboard Admin
    public function dashboard()
    {
        $totalAset = Aset::whereIn('status_aset', ['Tersedia', 'Terpinjam', 'Pemeliharaan'])->count();
        $tersedia = Aset::where('status_aset', 'Tersedia')->count();
        $terpinjam = Aset::where('status_aset', 'Terpinjam')->count();
        $pemeliharaan = Aset::where('status_aset', 'Pemeliharaan')->count();

        $totalKaryawan = Karyawan::whereIn('status_karyawan', ['Tetap', 'Kontrak', 'Magang'])->count();
        $tetap   = Karyawan::where('status_karyawan', 'Tetap')->count();
        $kontrak = Karyawan::where('status_karyawan', 'Kontrak')->count();
        $magang  = Karyawan::where('status_karyawan', 'Magang')->count();

        $allowedAsetStatus = ['Tersedia', 'Terpinjam', 'Pemeliharaan'];
        $electronic = Aset::whereIn('status_aset', $allowedAsetStatus)
                        ->where('jenis_aset', 'Electronic')
                        ->count();
        $hardware   = Aset::whereIn('status_aset', $allowedAsetStatus)
                        ->where('jenis_aset', 'Hardware')
                        ->count();
        $furniture  = Aset::whereIn('status_aset', $allowedAsetStatus)
                        ->where('jenis_aset', 'Furniture')
                        ->count();

        $allowedKaryawanStatus = ['Tetap', 'Kontrak', 'Magang'];
        $pria   = Karyawan::whereIn('status_karyawan', $allowedKaryawanStatus)
                        ->where('gender_karyawan', 'Pria')
                        ->count();
        $wanita = Karyawan::whereIn('status_karyawan', $allowedKaryawanStatus)
                        ->where('gender_karyawan', 'Wanita')
                        ->count();

        // Daftar aset tersedia (5 data)
        $asetTersedia = Aset::where('status_aset', 'Tersedia')->take(5)->get();

        // Daftar request peminjaman yang belum di acc (5 data)
        $reqPeminjaman = Peminjaman::with(['karyawan.detail.jabatan'])
                        ->where('status_peminjaman', 'Menunggu Konfirmasi')
                        ->take(5)->get();

        // Angka pada logo notifikasi di kanan atas
        $jumlahReq = Peminjaman::where('status_peminjaman', 'Menunggu Konfirmasi')
                    ->orWhere(function ($query) {
                        $query->where('status_peminjaman', 'Selesai')
                            ->where('terlambat', 'Ya')
                            ->whereNull('tgl_kembali');
                    })
                    ->orWhere(function ($query) {
                        $query->where('status_peminjaman', 'Disetujui')
                            ->whereDate('tgl_batas', Carbon::today())
                            ->whereNull('tgl_kembali');
                    })
                    ->count();

        // Daftar karyawan diurutkan berdasarkan tanggal ulang tahun paling dekat (5 data)
        $karyawan = Karyawan::with([
                'detail' => function ($query) {
                    $query->whereNull('tglSelesai_jabatan')
                        ->orderBy('tglMulai_jabatan', 'asc')
                        ->take(1);
                },
                'detail.jabatan'
            ])
            ->whereIn('status_karyawan', ['Tetap', 'Kontrak', 'Magang'])
            ->orderByRaw("
                CASE 
                    WHEN DATE_FORMAT(tglLahir_karyawan, '%m-%d') >= DATE_FORMAT(NOW(), '%m-%d') 
                    THEN DATE_FORMAT(tglLahir_karyawan, '%m-%d') 
                    ELSE CONCAT('9999-', DATE_FORMAT(tglLahir_karyawan, '%m-%d')) 
                END
            ")
            ->take(5)
            ->get();

        return view('admin.beranda', compact(
            'totalAset', 'tersedia', 'terpinjam', 'pemeliharaan',
            'electronic', 'hardware', 'furniture',
            'totalKaryawan', 'pria', 'wanita',
            'tetap', 'kontrak', 'magang',
            'asetTersedia', 'reqPeminjaman', 'karyawan', 'jumlahReq'
        ));
    }

    // Sidebar kalender (peminjaman dan pemeliharaan) untuk Admin
    public function kalender()
    {
        $today = \Carbon\Carbon::today('Asia/Jakarta')->toDateString();

        Peminjaman::where('status_peminjaman', 'Disetujui')
            ->whereNotNull('tgl_batas')
            ->where('tgl_batas', '<', $today)
            ->whereNull('tgl_kembali');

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

        $warnaPemeliharaan = [
            'Servis'               => '#BE1E2D',
            'Penggantian'          => '#255188',
            'Servis & Penggantian' => '#000000',
        ];

        $pemeliharaans = Pemeliharaan::with('aset')
            ->whereNull('status_pemeliharaan')
            ->get();

        $eventsPemeliharaan = $pemeliharaans->map(function ($p) use ($warnaPemeliharaan) {
            $jenis = $p->jenis_pemeliharaan ?? 'Penggantian';

            if (is_null($p->tanggal_selesai)) {
                return [
                    'title'   => $p->aset->nama_aset ?? 'Aset',
                    'start'   => $p->tanggal_mulai,
                    'end'     => now()->addMonths(6)->endOfMonth()->toDateString(),
                    'color'   => $warnaPemeliharaan[$jenis] ?? '#000000',
                ];
            }

            return [
                'title' => $p->aset->nama_aset ?? 'Aset',
                'start' => $p->tanggal_mulai,
                'end'   => $p->tanggal_selesai
                            ? \Carbon\Carbon::parse($p->tanggal_selesai)->addDay()->toDateString()
                            : null,
                'color' => $warnaPemeliharaan[$jenis] ?? '#000000',
            ];
        });

        return view('admin.kalender', compact('events', 'eventsPemeliharaan'));
    }

    // Menampilkan data karyawan untuk Admin
    public function index(Request $request)
    {
        $search = $request->input('search');
        $bulan  = $request->input('bulan');
        $tahun  = $request->input('tahun');

        // Search data karyawan
        $karyawan = Karyawan::with(['detail.jabatan'])
            ->when($search, function($query, $search) {
                $query->where(function($q) use ($search) {
                    $q->where('nik_karyawan','like',"%{$search}%")
                    ->orWhere('nama_karyawan','like',"%{$search}%")
                    ->orWhere('email_karyawan','like',"%{$search}%")
                    ->orWhere('alamatDOM_karyawan','like',"%{$search}%")
                    ->orWhere('alamatKTP_karyawan','like',"%{$search}%")
                    ->orWhere('tmptLahir_karyawan', 'like', "%{$search}%")
                    ->orWhere('gender_karyawan', 'like', "%{$search}%")
                    ->orWhere('agama_karyawan', 'like', "%{$search}%")
                    ->orWhere('status_karyawan', 'like', "%{$search}%")
                    ->orWhere('noTelp_karyawan','like',"%{$search}%");
                });
            })
            // Filter karyawan
            ->when($bulan && $tahun, function($query) use ($bulan, $tahun) {
                $startOfMonth = \Carbon\Carbon::create($tahun, $bulan, 1)->startOfMonth();
                $endOfMonth   = \Carbon\Carbon::create($tahun, $bulan, 1)->endOfMonth();

                $query->whereDate('tglMasuk_karyawan', '<=', $endOfMonth)
                    ->where(function ($q) use ($startOfMonth) {
                        $q->whereNull('tglKeluar_karyawan')
                            ->orWhere('tglKeluar_karyawan', '>=', $startOfMonth);
                    });
            })
            ->when(!$bulan && $tahun, function($query) use ($tahun) {
                $startOfYear = \Carbon\Carbon::create($tahun, 1, 1)->startOfYear();
                $endOfYear   = \Carbon\Carbon::create($tahun, 12, 31)->endOfYear();

                $query->whereDate('tglMasuk_karyawan', '<=', $endOfYear)
                    ->where(function ($q) use ($startOfYear) {
                        $q->whereNull('tglKeluar_karyawan')
                            ->orWhere('tglKeluar_karyawan', '>=', $startOfYear);
                    });
            })
            ->whereIn('status_karyawan', ['Tetap', 'Kontrak', 'Magang'])
            ->orderBy('updated_at', 'desc')
            ->paginate(10)
            ->withQueryString();

        $jabatan = Jabatan::all();

        return view('admin.karyawan', compact('karyawan','search','jabatan','bulan','tahun'));
    }

    // Tambah data Karyawan oleh Admin
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'nik_karyawan' => [
                    'required',
                    'string',
                    'max:16',
                    Rule::unique('karyawans', 'nik_karyawan')
                        ->whereNull('tglKeluar_karyawan'),
                ],
                'nama_karyawan' => 'required|string|max:255',
                'foto_karyawan' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
                'tmptLahir_karyawan' => 'required|string|max:255',
                'tglLahir_karyawan'  => 'required|date',
                'noTelp_karyawan' => 'required|string|max:15',
                'email_karyawan' => [
                    'required',
                    'email',
                    'max:255',
                    Rule::unique('karyawans', 'email_karyawan')
                        ->whereNull('tglKeluar_karyawan'),
                ],
                'alamatKTP_karyawan' => 'required|string|max:255',
                'alamatDOM_karyawan' => 'required|string|max:255',
                'gender_karyawan' => 'required|string',
                'agama_karyawan' => 'required|string',
                'status_karyawan' => 'required|string',
                'tglMasuk_karyawan' => 'required|date',
                'tglKeluar_karyawan' => 'nullable|date',
                
                'jabatan' => 'required|array',
                'jabatan.*.id_jabatan' => 'required|exists:jabatans,id_jabatan',
                'jabatan.*.tglMulai_jabatan' => 'required|date',
                'jabatan.*.tglSelesai_jabatan' => 'nullable|date|after_or_equal:jabatan.*.tglMulai_jabatan',
            ], [
                'nik_karyawan.unique' => 'NIK sudah digunakan oleh karyawan yang masih aktif.',
                'email_karyawan.unique' => 'Email sudah digunakan oleh karyawan yang masih aktif.',
                'foto_karyawan.image' => 'File foto harus berupa gambar.',
                'foto_karyawan.mimes' => 'Format foto harus jpeg, png, jpg, atau gif.',
                'foto_karyawan.max' => 'Ukuran foto maksimal 2MB.',
            ]);

            DB::beginTransaction();

            if ($request->hasFile('foto_karyawan')) {
                $validated['foto_karyawan'] = $request
                    ->file('foto_karyawan')
                    ->store('karyawan', 'public');
            }

            $karyawan = Karyawan::create($validated);

            // Add jabatan (lebih dari 1)
            foreach ($validated['jabatan'] as $j) {
                DetailJabatan::create([
                    'id_karyawan' => $karyawan->id_karyawan,
                    'id_jabatan' => $j['id_jabatan'],
                    'tglMulai_jabatan' => $j['tglMulai_jabatan'],
                    'tglSelesai_jabatan' => $j['tglSelesai_jabatan'] ?? null,
                ]);
                Log::info("📋 Detail jabatan ditambahkan untuk karyawan ID {$karyawan->id_karyawan} - Jabatan ID {$j['id_jabatan']}");
            }

            DB::commit();
            return redirect()->route('karyawan.index')->with('success', 'Data berhasil ditambahkan');
        } catch (\Illuminate\Validation\ValidationException $e) {
            $messages = collect($e->errors())
                ->flatten()
                ->implode("\n");
            return back()
                ->withErrors($e->errors())
                ->withInput()
                ->with('error', $messages);
        } catch (Exception $e) {
            DB::rollBack();
            return redirect()->route('karyawan.index')->with('error', 'Data gagal ditambahkan: ' . $e->getMessage());
        }
    }

    // Ubah data Karyawan oleh Admin
    public function update(Request $request, $id_karyawan)
    {
        try{
            $karyawan = karyawan::findOrFail($id_karyawan);

            $validated = $request->validate([
                'nik_karyawan' => [
                    'required',
                    'string',
                    'max:16',
                    Rule::unique('karyawans', 'nik_karyawan')
                        ->whereNull('tglKeluar_karyawan')
                        ->ignore($id_karyawan, 'id_karyawan'),
                ],
                'nama_karyawan' => 'required|string|max:255',
                'foto_karyawan' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
                'tmptLahir_karyawan' => 'required|string|max:255',
                'tglLahir_karyawan'  => 'required|date',
                'noTelp_karyawan' => 'required|string|max:15',
                'email_karyawan' => [
                    'required',
                    'string',
                    'max:255',
                    Rule::unique('karyawans', 'email_karyawan')
                        ->whereNull('tglKeluar_karyawan')
                        ->ignore($id_karyawan, 'id_karyawan'),
                ],
                'alamatKTP_karyawan' => 'required|string|max:255',
                'alamatDOM_karyawan' => 'required|string|max:255',
                'gender_karyawan' => 'required|string',
                'agama_karyawan' => 'required|string',
                'status_karyawan' => 'required|string',
                'tglMasuk_karyawan' => 'required|date',
                'tglKeluar_karyawan' => 'nullable|date',

                'jabatan' => 'required|array',
                'jabatan.*.id_jabatan' => 'required|exists:jabatans,id_jabatan',
                'jabatan.*.tglMulai_jabatan' => 'required|date',
                'jabatan.*.tglSelesai_jabatan' => 'nullable|date|after_or_equal:jabatan.*.tglMulai_jabatan',
            ], [
                'nik_karyawan.unique' => 'NIK sudah terdaftar, silakan gunakan NIK lain.',
                'email_karyawan.unique' => 'Email sudah terdaftar, silakan gunakan Email lain.',
                'foto_karyawan.image' => 'File foto harus berupa gambar.',
                'foto_karyawan.mimes' => 'Format foto harus jpeg, png, jpg, atau gif.',
                'foto_karyawan.max' => 'Ukuran foto maksimal 2MB.',
            ]);

            // Error handling jabatan aktif
            $jumlahJabatanAktif = collect($validated['jabatan'])
                ->filter(fn ($j) => empty($j['tglSelesai_jabatan']))
                ->count();
            if ($jumlahJabatanAktif < 1) {
                return back()
                    ->withInput()
                    ->with('error', 'Minimal harus ada 1 jabatan aktif.');
            }

            if ($request->hasFile('foto_karyawan')) {
                $validated['foto_karyawan'] = $request->file('foto_karyawan')->store('karyawan', 'public');
            }

            // Jika tanggal keluar terisi, maka status karyawan menjadi "Selesai"
            if (!empty($validated['tglKeluar_karyawan'])) {
                $tglKeluar = Carbon::parse($validated['tglKeluar_karyawan']);
                if ($tglKeluar->isToday() || $tglKeluar->lessThanOrEqualTo(Carbon::today())) {
                    $validated['status_karyawan'] = 'Selesai';
                }
            }

            DB::transaction(function () use ($validated, $karyawan) {
                $karyawan->update($validated);

                // Hapus detail jabatan lama, untuk simpan data jabatan baru (agar tidak tertumpuk di database)
                $karyawan->detail()->delete();
                foreach ($validated['jabatan'] as $j) {
                    $karyawan->detail()->create([
                        'id_jabatan'=> $j['id_jabatan'],
                        'tglMulai_jabatan'=> $j['tglMulai_jabatan'],
                        'tglSelesai_jabatan'=> $j['tglSelesai_jabatan'] ?? null,
                    ]);
                }
            });

            return redirect()->route('karyawan.index')->with(['success' => 'Data berhasil diubah!']);
        } catch (\Illuminate\Validation\ValidationException $e) {
            $messages = collect($e->errors())
                ->flatten()
                ->implode("\n");
            return back()
                ->withErrors($e->errors())
                ->withInput()
                ->with('error', $messages);
        } catch (Exception $e) {
            return redirect()->route('karyawan.index')->with('error','Data gagal diubah: '.$e->getMessage());
        }
    }

    // Hapus data Karyawan dari database (tidak digunakan)
    public function destroy($id_karyawan)
    {
        try{
            $karyawan = karyawan::findOrFail($id_karyawan);

            $karyawan->delete();
            
            return redirect()->route('karyawan.index')->with(['success' => 'Data berhasil dihapus!']);
        } catch (Exception $e) {
            return redirect()->route('karyawan.index')->with('error','Data gagal dihapus: '.$e->getMessage());
        }
    }
}
