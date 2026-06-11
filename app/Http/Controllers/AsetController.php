<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Exception;                      // Error handling
use Carbon\Carbon;                  // Format tanggal
use Illuminate\Support\Facades\DB;  // Database (beginTransaction, commit, rollback, dll)
use Barryvdh\DomPDF\Facade\Pdf;     // PDF

use App\Models\Aset;
use App\Models\Jenis;
use App\Models\DetailElectronic;
use App\Models\DetailFurniture;
use App\Models\DetailHardware;
use App\Models\Peminjaman;
use App\Models\Pemeliharaan;

class AsetController extends Controller
{
    // Tampil daftar Aset untuk Admin
    public function index(Request $request)
    {
        $search = $request->input('search');
        $jenis_aset = $request->input('jenis_aset');
        $status_aset = $request->input('status_aset');

        $aset = Aset::with(['detaile', 'detailf', 'detailh'])
            ->when($search, function($query, $search) {
                // Query untuk search Aset
                $query->where(function($q) use ($search) {
                    $q->where('nama_aset', 'like', "%{$search}%")
                    ->orWhere('no_aset', 'like', "%{$search}%")
                    ->orWhere('asal_aset', 'like', "%{$search}%")
                    ->orWhere('keterangan', 'like', "%{$search}%")
                    ->orWhere('merk', 'like', "%{$search}%")
                    ->orWhere('serial_number', 'like', "%{$search}%")
                    ->orWhere('pemakaian_aset', 'like', "%{$search}%")
                    ->orWhere('status_aset', 'like', "%{$search}%");
                });
            })
            // Filter status dan jenis
            ->when($status_aset, function($query, $status_aset) {
                $query->where('status_aset', $status_aset);
            })
            ->when($jenis_aset, function($query, $jenis_aset) {
                $query->where('jenis_aset', $jenis_aset);
            })
            ->whereIn('status_aset', ["Tersedia", "Terpinjam", "Pemeliharaan", "Terlambat"])
            ->orderBy('updated_at', 'desc')
            ->paginate(10, ['*'], 'aset_page')
            ->withQueryString();

        // Daftar aset tersedia (bagian atas)
        $statusTersedia = Aset::where('status_aset', 'Tersedia')
                        ->orderBy('updated_at', 'desc')
                        ->paginate(5, ['*'], 'tersedia_page');

        return view('admin.aset', compact('aset', 'search', 'statusTersedia', 'status_aset', 'jenis_aset'));
    }

    // Tambah data Aset oleh Admin
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'nama_aset' => 'required|string|max:255|unique:asets,nama_aset',
                'foto_aset' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
                'jenis_aset' => 'required|string|max:255',
                'merk'  => 'required|string|max:255',
                'serial_number' => 'required|string|max:100',
                'pemakaian_aset' => 'required|string|max:255',
                'asal_aset' => 'required|string|max:255',
                'hargaBeli_aset' => 'nullable|numeric',
                'golongan_aset' => 'nullable|integer',
                'umur_manfaat' => 'nullable|integer',
                'depresiasi_aset' => 'nullable|numeric',
                'hargaJual_aset' => 'nullable|numeric',
                'tglBeli_aset' => 'required|date',
                'status_aset' => 'required|string|max:255',
                'keterangan' => 'nullable|string|max:255',

                'operating_system' => 'nullable|string|max:255',
                'system_model' => 'nullable|string|max:255',
                'processor' => 'nullable|string|max:255',
                'memory' => 'nullable|string|max:255',
                'warna' => 'nullable|string|max:255',
                'tempatF' => 'nullable|string|max:255', // Tempat Furniture
                'tempat' => 'nullable|string|max:255',  // Tempat Hardware
            ], [
                // Error handling
                'nama_aset.unique' => 'Nama sudah terdaftar, silakan gunakan Nama lain.',
                'foto_aset.image' => 'File foto harus berupa gambar.',
                'foto_aset.mimes' => 'Format foto harus jpeg, png, jpg, atau gif.',
                'foto_aset.max' => 'Ukuran foto maksimal 2MB.',
            ]);

            DB::beginTransaction();

            // Penamaan aset default sesuai jenis
            $jenisMap = [
                'Furniture' => 'FU',
                'Electronic' => 'EL',
                'Hardware' => 'HD',
            ];
            $jenisKode = $jenisMap[$request->jenis_aset] ?? 'XX';

            // Penamaan aset sesuai bulan dan tahun diinput
            $now = Carbon::now();
            $tahun = $now->format('Y');
            $bulan = $now->format('m');

            // Mencari aset terakhir disimpan
            $lastAset = DB::table('asets')
                ->where('jenis_aset', $request->jenis_aset)
                ->where('no_aset', 'like', "FT-OE.{$jenisKode}-{$tahun}-{$bulan}-%")
                ->selectRaw("CAST(SUBSTRING(no_aset, -4) AS UNSIGNED) as nomor")
                ->orderByDesc('nomor')
                ->first();

            // Mencari nomor aset terakhir disimpan
            $lastNumber = $lastAset->nomor ?? 0;

            // Generate nomor untuk aset baru
            $newNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
            $no_aset = "FT-OE.{$jenisKode}-{$tahun}-{$bulan}-{$newNumber}";
            $validated['no_aset'] = $no_aset;

            // Menyimpan path foto
            if ($request->hasFile('foto_aset')) {
                $path = $request->file('foto_aset')->store('aset','public');
                $validated['foto_aset'] = $path;
            }

            $aset = Aset::create($validated);

            // Menyimpan isi detail aset sesuai jenisnya
            if ($request->jenis_aset === 'Electronic') {
                DetailElectronic::create([
                    'id_aset' => $aset->id_aset,
                    'operating_system' => $request->operating_system,
                    'system_model' => $request->system_model,
                    'processor' => $request->processor,
                    'memory' => $request->memory,
                ]);
            } elseif ($request->jenis_aset === 'Furniture') {
                DetailFurniture::create([
                    'id_aset' => $aset->id_aset,
                    'warna' => $request->warna,
                    'tempatF' => $request->tempatF,
                ]);
            } elseif ($request->jenis_aset === 'Hardware') {
                DetailHardware::create([
                    'id_aset' => $aset->id_aset,
                    'tempat' => $request->tempat,
                ]);
            }

            // Menghitung depresiasi aset (6%) dan harga jual berdasarkan harga beli dan golongan
            if($request->hargaBeli_aset && $request->golongan_aset) {
                if ($request->golongan_aset > 0 && $request->golongan_aset < 5) {
                    $umurManfaat = match ($request->golongan_aset) {
                        '1' => 48,
                        '2' => 96,
                        '3' => 192,
                        '4' => 240,
                    };

                    $hargaBeli = $request->hargaBeli_aset;
                    $hargaJual = $hargaBeli * 0.06;
                    $depresiasi = ($hargaBeli - $hargaJual) / $umurManfaat;

                    $aset->update([
                        'golongan_aset' => $request->golongan_aset,
                        'umur_manfaat' => $umurManfaat,
                        'hargaBeli_aset' => $hargaBeli,
                        'hargaJual_aset' => $hargaJual,
                        'depresiasi_aset' => $depresiasi,
                    ]);
                } else {
                    DB::rollBack();
                    throw new Exception('Golongan hanya boleh 1 sampai 4.');
                }
            }

            DB::commit();
            return redirect()->route('aset.index')->with('success','Data berhasil ditambahkan');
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
            return redirect()->route('aset.index')->with('error','Data gagal ditambahkan: '.$e->getMessage());
        }
    }

    // Ubah data Aset oleh Admin
    public function update(Request $request, $id_aset)
    {
        try {
            $validated = $request->validate([
                'nama_aset' => 'required|string|max:255|unique:asets,nama_aset,' . $id_aset . ',id_aset',
                'foto_aset' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
                'jenis_aset' => 'required|string|max:255',
                'merk'  => 'required|string|max:255',
                'serial_number' => 'required|string|max:100',
                'pemakaian_aset' => 'required|string|max:255',
                'asal_aset' => 'required|string|max:255',
                'hargaBeli_aset' => 'nullable|numeric',
                'golongan_aset' => 'nullable|integer',
                'umur_manfaat' => 'nullable|integer',
                'depresiasi_aset' => 'nullable|numeric',
                'hargaJual_aset' => 'nullable|numeric',
                'tglBeli_aset' => 'required|date',
                'status_aset' => 'required|string|max:255',
                'keterangan' => 'nullable|string|max:255',

                'operating_system' => 'nullable|string|max:255',
                'system_model' => 'nullable|string|max:255',
                'processor' => 'nullable|string|max:255',
                'memory' => 'nullable|string|max:255',
                'warna' => 'nullable|string|max:255',
                'tempatF' => 'nullable|string|max:255',
                'tempat' => 'nullable|string|max:255',

                // Edit nomor aset 
                'no_aset' => 'nullable|string',
                'no_aset_tahun' => 'nullable|digits:4',
                'no_aset_bulan' => 'nullable|digits:2',
                'no_aset_nomor' => 'nullable|digits:4',
            ], [
                'nama_aset.unique' => 'Nama sudah terdaftar, silakan gunakan Nama lain.',
                'foto_aset.image' => 'File foto harus berupa gambar.',
                'foto_aset.mimes' => 'Format foto harus jpeg, png, jpg, atau gif.',
                'foto_aset.max' => 'Ukuran foto maksimal 2MB.',
            ]);

            DB::beginTransaction();

            $aset = Aset::findOrFail($id_aset);

            if ($request->hasFile('foto_aset')) {
                $validated['foto_aset'] = $request->file('foto_aset')->store('aset', 'public');
            }

            // Edit jenis dan generate nomor aset
            // Update nomor aset
            $newNoAset = $aset->no_aset;
            $inputTahun = $request->input('no_aset_tahun');
            $inputBulan = $request->input('no_aset_bulan');
            $inputNomor = $request->input('no_aset_nomor');

            // Update jenis aset
            $jenisLama = $aset->jenis_aset;
            $jenisBaru = $validated['jenis_aset'];
            $jenisMap = [
                'Furniture' => 'FU',
                'Electronic' => 'EL',
                'Hardware' => 'HD',
            ];
            $jenisKodeBaru = $jenisMap[$jenisBaru] ?? 'XX';
            $jenisKodeLama = $jenisMap[$jenisLama] ?? 'XX';
            if ($jenisLama !== $jenisBaru) {
                if ($jenisLama === 'Electronic') {
                    $aset->detaile()->delete();
                } elseif ($jenisLama === 'Furniture') {
                    $aset->detailf()->delete();
                } elseif ($jenisLama === 'Hardware') {
                    $aset->detailh()->delete();
                }

                // Ambil bulan & tahun lama dari no_aset
                $parts = explode('-', $aset->no_aset);
                $oldTahun = $parts[2] ?? Carbon::now()->format('Y');
                $oldBulan = $parts[3] ?? Carbon::now()->format('m');

                // Bulan & tahun final
                $tahun = $inputTahun ?: $oldTahun;
                $bulan = $inputBulan ?: $oldBulan;

                // Cari nomor terakhir sesuai jenis, bulan, dan tahun
                $lastAset = DB::table('asets')
                    ->where('jenis_aset', $jenisBaru)
                    ->where('no_aset', 'like', "FT-OE.{$jenisKodeBaru}-{$tahun}-{$bulan}-%")
                    ->selectRaw("CAST(SUBSTRING(no_aset, -4) AS UNSIGNED) as nomor")
                    ->orderByDesc('nomor')
                    ->first();
                $lastNumber = $lastAset->nomor ?? 0;
                $newNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);

                // Generate nomor aset yg baru sesuai jenis yg baru
                $newNoAset = "FT-OE.{$jenisKodeBaru}-{$tahun}-{$bulan}-{$newNumber}";
            } else {
                if ($inputTahun || $inputBulan || $inputNomor) {
                    // Memecah string menjadi array dengan pemisah "-"
                    $parts = explode('-', $aset->no_aset);
                    
                    // Identifikasi nomor lama
                    $oldTahun = $parts[2] ?? Carbon::now()->format('Y');
                    $oldBulan = $parts[3] ?? Carbon::now()->format('m');
                    $oldNomor = $parts[4] ?? '0000';

                    // Identifikasi nomor baru sesuai inputan
                    $tahun = $inputTahun ?: $oldTahun;
                    $bulan = $inputBulan ?: $oldBulan;
                    $nomor = $inputNomor ? str_pad($inputNomor, 4, '0', STR_PAD_LEFT) : $oldNomor;

                    // Generate nomor aset baru
                    $newNoAset = "FT-OE.{$jenisKodeLama}-{$tahun}-{$bulan}-{$nomor}";
                }
            }

            // Cek duplikat nomor aset
            if ($newNoAset !== $aset->no_aset) {
                $cekDuplikat = Aset::where('no_aset', $newNoAset)
                    ->where('id_aset', '!=', $id_aset)
                    ->exists();

                if ($cekDuplikat) {
                    DB::rollBack();
                    throw new Exception('Nomor aset sudah pernah digunakan.');
                }

                $aset->no_aset = $newNoAset;
            }

            // Mengecualikan agar tidak overwrite
            $skip = [
                'no_aset', 'no_aset_tahun', 'no_aset_bulan', 'no_aset_nomor',
                'operating_system', 'system_model', 'processor', 'memory', 'warna', 'tempatF', 'tempat'
            ];
            foreach ($validated as $key => $val) {
                if (in_array($key, $skip)) continue;
                $aset->$key = $val;
            }

            $aset->save();

            if ($aset->jenis_aset === 'Electronic') {
                $aset->detaile()->updateOrCreate([], [
                    'operating_system' => $request->operating_system,
                    'system_model' => $request->system_model,
                    'processor' => $request->processor,
                    'memory' => $request->memory,
                ]);
            } elseif ($aset->jenis_aset === 'Furniture') {
                $aset->detailf()->updateOrCreate([], [
                    'warna' => $request->warna,
                    'tempatF' => $request->tempatF,
                ]);
            } elseif ($aset->jenis_aset === 'Hardware') {
                $aset->detailh()->updateOrCreate([], [
                    'tempat' => $request->tempat,
                ]);
            }

            if ($request->hargaBeli_aset && $request->golongan_aset) {
                if ($request->golongan_aset > 0 && $request->golongan_aset < 5) {
                    $umurManfaat = match ($request->golongan_aset) {
                        '1' => 48,
                        '2' => 96,
                        '3' => 192,
                        '4' => 240,
                    };

                    $hargaBeli = $request->hargaBeli_aset;
                    $hargaJual = $hargaBeli * 0.06;
                    $depresiasi = ($hargaBeli - $hargaJual) / $umurManfaat;

                    $aset->update([
                        'golongan_aset' => $request->golongan_aset,
                        'umur_manfaat' => $umurManfaat,
                        'hargaBeli_aset' => $hargaBeli,
                        'hargaJual_aset' => $hargaJual,
                        'depresiasi_aset' => $depresiasi,
                    ]);
                } else {
                    DB::rollBack();
                    throw new Exception('Golongan hanya boleh 1 sampai 4.');
                }
            }

            DB::commit();
            return redirect()->route('aset.index')->with(['success' => 'Data berhasil diubah!']);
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
            return redirect()->route('aset.index')->with('error', 'Data gagal diubah: ' . $e->getMessage());
        }
    }

    // Delete Aset dari database (tidak digunakan)
    public function destroy($id_aset)
    {
        try{
            $aset = Aset::findOrFail($id_aset);
            $aset->delete();
            return redirect()->route('aset.index')->with(['success' => 'Data berhasil dihapus!']);
        } catch (Exception $e) {
            return redirect()->route('aset.index')->with('error','Data gagal dihapus: '.$e->getMessage());
        }
    }

    // Generate Laporan Peminjaman Aset
    public function laporan($id_aset)
    {
        try {
            $aset = Aset::findOrFail($id_aset);

            $riwayat = Peminjaman::with(['karyawan'])
                ->where('id_aset', $id_aset)
                ->orderBy('tgl_pinjam', 'desc')
                ->get();

            $pdf = Pdf::loadView('admin.laporanAset', [
                'aset' => $aset,
                'riwayat' => $riwayat
            ])->setPaper('a4', 'landscape');

            return $pdf->stream('Laporan_Aset_'.$aset->nama_aset.'.pdf');
        } catch (Exception $e) {
            return redirect()->route('aset.index')->with('error', 'Laporan gagal dimuat: ' . $e->getMessage());
        }
    }

}
