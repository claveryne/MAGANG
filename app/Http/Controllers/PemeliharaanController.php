<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

use App\Models\Aset;
use App\Models\Pemeliharaan;
use App\Models\DetailElectronic;
use App\Models\DetailFurniture;
use App\Models\DetailHardware;

class PemeliharaanController extends Controller
{
    // Menampilkan data Pemeliharaan aset untuk Admin
    public function index(Request $request)
    {
        $search = $request->input('search');
        $jenis_pemeliharaan = $request->input('jenis_pemeliharaan');

        // Search data pemeliharaan
        $pemeliharaan = Pemeliharaan::with(['aset'])
        ->when($search, function($query, $search) {
            $query->where(function($q) use ($search) {
                $q->where('keterangan','like',"%{$search}%")
                ->orWhereHas('aset', function($q2) use ($search) {
                    $q2->where('nama_aset', 'like', "%{$search}%");
                });
            });
        })
        // Filter data pemeliharaan
        ->when($jenis_pemeliharaan, function($query, $jenis_pemeliharaan) {
            $query->where('jenis_pemeliharaan', $jenis_pemeliharaan);
        })
        ->orderBy('updated_at','desc')
        ->paginate(10)
        ->withQueryString();

        // Menampilkan data aset tersedia
        $asetTersedia = Aset::where('status_aset', 'Tersedia')
            ->orderBy('nama_aset')
            ->get();

        // Menampilkan data aset terpinjam
        $asetTerpinjam = Aset::with('peminjamanAktif.karyawan')
            ->where('status_aset', 'Terpinjam')
            ->orderBy('nama_aset')
            ->get();

        return view('admin.pemeliharaan', compact('pemeliharaan','search', 'asetTersedia', 'asetTerpinjam', 'jenis_pemeliharaan'));
    }

    // Tambah data Pemeliharaan oleh Admin
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'tanggal_mulai' => 'required|date',
                'tanggal_selesai' => 'nullable|date',
                'biaya_pemeliharaan' => 'nullable|numeric',
                'jenis_pemeliharaan' => 'required|string|max:255',
                'foto_bukti' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
                'keterangan' => 'nullable|string|max:255',
                'id_aset' => 'required|exists:asets,id_aset',
            ]);

            if (empty($validated['keterangan'])) {
                $validated['keterangan'] = '-';
            }

            DB::beginTransaction();

            if ($request->hasFile('foto_bukti')) {
                $path = $request->file('foto_bukti')->store('pemeliharaan', 'public');
                $validated['foto_bukti'] = $path;
            }

            $pemeliharaan = Pemeliharaan::create($validated);

            // Jika status aset terpinjam, maka tidak akan berubah menjadi "Pemeliharaan"
            if($pemeliharaan->aset->status_aset !== "Terpinjam") {
                $pemeliharaan->aset->update([
                    'status_aset' => 'Pemeliharaan',
                ]);
            }

            DB::commit();
            return redirect()->route('pemeliharaan.index')->with('success', 'Data berhasil ditambahkan');
        } catch (Exception $e) {
            DB::rollBack();
            return redirect()->route('pemeliharaan.index')->with('error', 'Data gagal ditambahkan: ' . $e->getMessage());
        }
    }

    // Ubah data Pemeliharaan oleh Admin
    public function update(Request $request, $id_pemeliharaan)
    {
        try{
            $pemeliharaan = pemeliharaan::findOrFail($id_pemeliharaan);

            $validated = $request->validate([
                'tanggal_mulai' => 'required|date',
                'tanggal_selesai' => 'nullable|date',
                'biaya_pemeliharaan' => 'nullable|numeric',
                'jenis_pemeliharaan' => 'required|string|max:255',
                'foto_bukti' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
                'keterangan' => 'nullable|string|max:255',
            ], [
                'foto_bukti.image' => 'File foto harus berupa gambar.',
                'foto_bukti.mimes' => 'Format foto harus jpeg, png, jpg, atau gif.',
                'foto_bukti.max' => 'Ukuran foto maksimal 2MB.',
            ]);

            if (empty($validated['keterangan_service'])) {
                $validated['keterangan_service'] = '-';
            }

            DB::beginTransaction();

            if ($request->hasFile('foto_bukti')) {
                $path = $request->file('foto_bukti')->store('pemeliharaan','public');
                $validated['foto_bukti'] = $path;
            }

            $pemeliharaan->update($validated);

            // Jika tanggal selesai terisi, maka ganti status aset
            if($request->tanggal_selesai) {
                if($pemeliharaan->aset->status_aset === "Pemeliharaan") {
                    $pemeliharaan->aset->update([
                        'status_aset' => 'Tersedia',
                    ]);
                } else if($pemeliharaan->aset->status_aset === "Berakhir") {
                    $pemeliharaan->aset->update([
                        'status_aset' => 'Berakhir',
                    ]);
                }
            }

            $pemeliharaan->status_pemeliharaan = "Selesai";
            $pemeliharaan->save();

            DB::commit();
            return redirect()->route('pemeliharaan.index')->with(['success' => 'Data berhasil diubah!']);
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
            return redirect()->route('pemeliharaan.index')->with('error','Data gagal diubah: '.$e->getMessage());
        }
    }

    // Hapus data Pemeliharaan dari database (tidak digunakan)
    public function destroy($id_pemeliharaan)
    {
        try{
            $pemeliharaan = pemeliharaan::findOrFail($id_pemeliharaan);

            $pemeliharaan->delete();

            return redirect()->route('pemeliharaan.index')->with(['success' => 'Data berhasil dihapus!']);
        } catch (Exception $e) {
            return redirect()->route('pemeliharaan.index')->with('error','Data gagal dihapus: '.$e->getMessage());
        }
    }

    // Cetak laporan Pemeliharaan berdasarkan bulan dan tahun
    public function laporan(Request $request)
    {
        try {
            $request->validate([
                'bulan' => 'required',
                'tahun' => 'required',
            ]);

            $bulan = (int) $request->bulan;
            $tahun = (int) $request->tahun;

            $pemeliharaan = Pemeliharaan::with('aset')
                ->whereMonth('tanggal_mulai', $bulan)
                ->whereYear('tanggal_mulai', $tahun)
                ->orderBy('tanggal_mulai', 'asc')
                ->get();

            $totalBiaya = $pemeliharaan->sum('biaya_pemeliharaan');

            $pdf = Pdf::loadView('admin.laporanPemeliharaan', [
                'pemeliharaan' => $pemeliharaan,
                'bulan' => $bulan,
                'tahun' => $tahun,
                'totalBiaya' => $totalBiaya
            ])->setPaper('a4', 'landscape');

            return $pdf->stream(
                'Laporan_Pemeliharaan_' . $bulan . '_' . $tahun . '.pdf'
            );
        } catch (\Exception $e) {
            return redirect()
                ->route('pemeliharaan.index')
                ->with('error', 'Laporan gagal dimuat: ' . $e->getMessage());
        }
    }
}
