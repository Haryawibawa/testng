<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\Presensi;
use App\Models\Tugas;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Yajra\DataTables\Facades\DataTables;


class PresensiController extends Controller
{
    public function index() 
    {
        $mahasiswa = Mahasiswa::where('nim', auth()->user()->nim)->first();
        $isDisabled = is_null($mahasiswa->id_spv);

        $today = Carbon::now('Asia/Jakarta')->toDateString();
        $presensi = Presensi::where('nim', $mahasiswa->nim)
            ->whereDate('tgl', $today)
            ->whereNull('jamkeluar')
            ->first();

        return view('mahasiswa.presensi', compact('mahasiswa', 'presensi', 'isDisabled'));
    }

    public function show() 
    {
        $presensi = Presensi::with('mahasiswa')
            ->where('nim', Auth::user()->nim)
            ->orderBy('tgl', 'desc')
            ->get();
            
        return DataTables::of($presensi)
            ->addIndexColumn()
            ->editColumn('tgl', function ($row) {
                return Carbon::parse($row->tgl)->format('d/m/Y');
            })
            ->editColumn('jammasuk', function ($row) {
                return $row->jammasuk ? Carbon::parse($row->jammasuk)->format('H:i:s') : '-';
            })
            ->editColumn('jamkeluar', function ($row) {
                return $row->jamkeluar ? Carbon::parse($row->jamkeluar)->format('H:i:s') : '-';
            })
            ->editColumn('status', function ($row) {
                return $row->status == 1 ? 'Hadir' : 'Tidak Hadir';
            })
            ->make(true);
    }

    public function store(Request $request)
    {
        try {
            $mahasiswa = Mahasiswa::where('nim', auth()->user()->nim)->first();
            
            if (!$mahasiswa) {
                return response()->json([
                    'error' => true,
                    'message' => 'Data mahasiswa tidak ditemukan.',
                ], 404);
            }

            $today = Carbon::now('Asia/Jakarta')->toDateString();

            // Cek apakah sudah check-in dan check-out hari ini
            $presensiHariIni = Presensi::where('nim', $mahasiswa->nim)
                ->whereDate('tgl', $today)
                ->whereNotNull('jamkeluar')
                ->first();

            if ($presensiHariIni) {
                return response()->json([
                    'error' => true,
                    'message' => 'Anda telah melakukan check-in dan check-out hari ini.',
                ], 400);
            }

            // Cek apakah ada presensi yang belum check-out
            $presensi = Presensi::where('nim', $mahasiswa->nim)
                ->whereDate('tgl', $today)
                ->whereNull('jamkeluar')
                ->first();

            $now = Carbon::now('Asia/Jakarta');
            
            // Jika belum check-in dan sudah lewat jam 24:00
            if (!$presensi && $now->hour >= 24) {
                $presensi = Presensi::create([
                    'nim' => $mahasiswa->nim,
                    'jammasuk' => Carbon::now('Asia/Jakarta'),
                    'status' => 0,
                    'tgl' => $today
                ]);
                $message = 'Anda tidak hadir karena tidak check-in sebelum jam 24:00.';
            } 
            // Jika sudah check-in tapi belum check-out
            else if ($presensi) {
                return response()->json([
                    'error' => true,
                    'message' => 'Anda sudah check-in. Silakan lakukan check-out.',
                ], 400);
            } 
            // CHECK-IN BARU
            else {
                $presensi = Presensi::create([
                    'nim' => $mahasiswa->nim,
                    'jammasuk' => Carbon::now('Asia/Jakarta'),
                    'status' => 1,
                    'tgl' => $today
                ]);

                Log::info('Presensi created:', ['id_presensi' => $presensi->id_presensi]);

                // Simpan tugas yang dipilih
                if ($request->has('tugas') && is_array($request->tugas)) {
                    Log::info('Tugas yang dipilih:', $request->tugas);
                    
                    try {
                        $presensi->tugas()->attach($request->tugas);
                        Log::info('Tugas berhasil di-attach');
                    } catch (\Exception $ex) {
                        Log::error('Gagal attach tugas: ' . $ex->getMessage());
                    }
                }

                $message = 'Check-In berhasil!';
            }

            return response()->json([
                'error' => false,
                'message' => $message,
                'table' => '#table-presensi-mahasiswa',
            ]);
            
        } catch (Exception $e) {
            Log::error('Error store presensi: ' . $e->getMessage());
            return response()->json([
                'error' => true,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function getTugas($presensiId)
    {
        try {
            Log::info('Get Tugas untuk Presensi ID: ' . $presensiId);
            
            $presensi = Presensi::where('id_presensi', $presensiId)
                ->with(['tugas' => function($query) {
                    $query->withPivot('catatan');
                }])
                ->firstOrFail();
            
            Log::info('Tugas ditemukan:', ['count' => $presensi->tugas->count()]);
            
            return response()->json($presensi->tugas);
            
        } catch (\Exception $e) {
            Log::error('Error getTugas: ' . $e->getMessage());
            return response()->json([
                'error' => true,
                'message' => 'Presensi tidak ditemukan: ' . $e->getMessage()
            ], 404);
        }
    }
public function checkout(Request $request)
{
    try {
        Log::info('Checkout Request:', $request->all());

        // Ambil presensi terbaru mahasiswa yang belum check-out
        $presensi = Presensi::where('nim', auth()->user()->nim)
            ->whereNull('jamkeluar')
            ->orderBy('tgl', 'desc')
            ->orderBy('jammasuk', 'desc')
            ->firstOrFail();

        if ($request->has('tugas') && is_array($request->tugas)) {
            foreach ($request->tugas as $t) {
                $tugas = Tugas::find($t['tugas_id']);
                if ($tugas) {
                    // Update status tugas jika selesai
                    if (isset($t['done']) && $t['done'] == 1) {
                        $tugas->update(['status' => 'Sudah Dikerjakan']);
                    }
                    // Update catatan di pivot table
                    $presensi->tugas()->updateExistingPivot(
                        $t['tugas_id'], 
                        ['catatan' => $t['catatan'] ?? '']
                    );
                }
            }
        }

        // Update jam keluar
        $presensi->update(['jamkeluar' => Carbon::now('Asia/Jakarta')]);

        Log::info('Checkout berhasil untuk Presensi ID: ' . $presensi->id_presensi);

        return response()->json([
            'error' => false,
            'message' => 'Check-Out berhasil!',
        ]);

    } catch (\Exception $e) {
        Log::error('Error checkout: ' . $e->getMessage());
        return response()->json([
            'error' => true,
            'message' => 'Gagal melakukan check-out: ' . $e->getMessage(),
        ], 500);
    }
}



public function getTugasLatest()
{
    try {
        // Ambil tugas terbaru mahasiswa yang belum check-out hari ini
        $nim = auth()->user()->nim;
        $today = \Carbon\Carbon::now('Asia/Jakarta')->toDateString();

        $presensi = \App\Models\Presensi::where('nim', $nim)
            ->whereDate('tgl', $today)
            ->whereNull('jamkeluar')
            ->with('tugas')
            ->first();

        if (!$presensi) {
            return response()->json([]);
        }

        return response()->json($presensi->tugas);

    } catch (\Exception $e) {
        \Log::error('Error getTugasLatest: ' . $e->getMessage());
        return response()->json(['error' => true, 'message' => $e->getMessage()], 500);
    }
}

}