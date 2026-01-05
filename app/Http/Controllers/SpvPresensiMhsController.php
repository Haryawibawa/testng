<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\Presensi;
use Carbon\Carbon;
use Illuminate\Http\Request;
use PhpParser\Node\Expr\Cast\String_;
use Yajra\DataTables\Facades\DataTables;

class SpvPresensiMhsController extends Controller
{
    public function index(){
        return view('spv.presensi-mhs');
    }

    public function  show() {
        $mahasiswa = Mahasiswa::where('id_spv', auth()->user()->id_spv)->with('jurusan', 'univ')->orderBy('created_at', 'asc')->get();

        return DataTables::of($mahasiswa)
        ->addIndexColumn()
        ->addColumn('detail', function ($row) {
            $btn =
            "<a href='spv-presensi-mhs/detail/$row->nim' data-id='{$row->nim}' class='btn-icon text-success waves-effect waves-light'><i class='tf-icons ti ti-file-invoice' ></i></a>";
            return $btn;
        })
        ->rawColumns(['detail'])

        ->make(true);
        
    }
    public function view(String $id){
        $mahasiswa = Mahasiswa::where('nim', $id)->first();
        return view('spv.presensi-mhs-detail',compact('mahasiswa'));
    }

    public function detail($id)  {
        // Filter data presensi berdasarkan nim
        $detailpresensi = Presensi::where('nim', $id)
            ->with('mahasiswa') // Ambil data relasi mahasiswa
            ->orderBy('tgl', 'desc')
            ->get();

        // Kembalikan data dalam format DataTables
        return DataTables::of($detailpresensi)
            ->addIndexColumn()
            ->editColumn('tgl', function ($row) {
                // Format tanggal sesuai kebutuhan
                return Carbon::parse($row->tgl)->format('d/m/y');
            })
            ->editColumn('status', function ($row) {
                // Tampilkan status Hadir/Tidak Hadir
                return $row->status == 1 ? 'Hadir' : 'Tidak Hadir';
            })
            ->make(true);
    }
}
