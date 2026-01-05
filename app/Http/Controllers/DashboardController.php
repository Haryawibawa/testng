<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\Presensi;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index() {
       
        $mahasiswa = Mahasiswa::where('nim', auth()->user()->nim)->first();
        $presensi = Presensi::first();
        return view('admin.dashboard', compact('mahasiswa','presensi'));
        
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
    
}


