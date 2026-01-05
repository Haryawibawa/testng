<?php

namespace App\Http\Controllers;
use App\Models\Mahasiswa;
use App\Models\Presensi;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MhsDashboardController extends Controller
{
    public function index() {
       
        $mahasiswa = Mahasiswa::where('nim', auth()->user()->nim)->first();
        $isDisabled = is_null($mahasiswa->id_spv);
        $presensi = Presensi::first();
        return view('mahasiswa.dashboard', compact('mahasiswa','presensi', 'isDisabled'));
        
    }

    public function pie() {
        $status = Mahasiswa::select('status', DB::raw('count(*) as total'))
        ->groupBy('status')
        ->get();
        return $status;
    }

    public function chart() {
        $enambulan = Carbon::now()->subMonths(6)->startOfMonth();

        $chart = Mahasiswa::select(
                DB::raw("DATE_FORMAT(created_at, '%Y-%m') as bulan"),
                'status',
                DB::raw('COUNT(*) as total')
            )
            ->where('created_at', '>=', $enambulan)
            ->groupBy('bulan', 'status')
            ->orderBy('bulan')
            ->get();

        return $chart;
    }

    public function store(){
        try {
            $mahasiswa = Mahasiswa::where('nim', auth()->user()->nim)->first();
    
            // Cek apakah sudah check-in dan check-out hari ini
            $today = Carbon::now('Asia/Jakarta')->toDateString();
            $presensiHariIni = Presensi::where('nim', $mahasiswa->nim)
                ->whereDate('tgl', $today)
                ->whereNotNull('jamkeluar')
                ->first();
    
            if ($presensiHariIni) {
                // Jika sudah check-out hari ini, beri respons error atau keterangan
                return response()->json([
                    'error' => true,
                    'message' => 'Anda sudah melakukan check-in dan check-out hari ini.',
                ]);
            }
    
            // Cek apakah mahasiswa sudah check-in tapi belum check-out
            $presensi = Presensi::where('nim', $mahasiswa->nim)
                ->whereDate('tgl', $today)
                ->whereNull('jamkeluar')
                ->first();
    
            // Cek jika belum check-in dan waktu sudah lewat jam 17.00
            $now = Carbon::now('Asia/Jakarta');
            if (!$presensi && $now->hour >= 24) {
                // Jika belum check-in dan sudah lewat jam 17:00, set status menjadi 0 (tidak hadir)
                $presensi = Presensi::create([
                    'nim' => $mahasiswa->nim,
                    'jammasuk' => Carbon::now('Asia/Jakarta'), // Tidak ada jam masuk, karena statusnya tidak hadir
                    'status' => 0,      // Status tidak hadir
                    'tgl' => $today
                ]);
    
                $message = 'Anda tidak hadir karena tidak check-in sebelum jam 17:00.';
            } else if ($presensi) {
                // Jika sudah check-in, lakukan check-out
                $presensi->update([
                    'jamkeluar' => Carbon::now('Asia/Jakarta'),
                ]);
    
                $message = 'Check-Out berhasil!';
            } else {
                // Jika belum check-in, lakukan check-in
                $presensi = Presensi::create([
                    'nim' => $mahasiswa->nim,
                    'jammasuk' => Carbon::now('Asia/Jakarta'),
                    'status' => 1, // Status hadir
                    'tgl' => $today
                ]);
    
                $message = 'Check-In berhasil!';
            }
    
            // Hitung durasi jam kerja jika sudah check-in dan check-out
            if ($presensi->jammasuk && $presensi->jamkeluar) {
                $start = Carbon::parse($presensi->jammasuk);
                $end = Carbon::parse($presensi->jamkeluar);
                $durasi = $end->diffInHours($start) . ' jam ' . $end->diffInMinutes($start) % 60 . ' menit';
            } else {
                $durasi = 'N/A';
            }
    
            return response()->json([
                'error' => false,
                'message' => $message,
                'table' => '#table-presensi-mahasiswa',
                'durasi' => $durasi,  // Tambahkan durasi
            ]);
        } catch (Exception $e) {
            return response()->json([
                'error' => true,
                'message' => $e->getMessage(),
            ]);
        }
    }
}
