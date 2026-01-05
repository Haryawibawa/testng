<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\Prodi;
use App\Models\Supervisi;
use Exception;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class SpvMahasiswaBimbinganController extends Controller
{
    public function index() {
        $jurusan = Prodi::all();
        $pegawai = Supervisi::where('id_spv', auth()->user()->id_spv)->with('spv')->first();
        $mahasiswa = Mahasiswa::where('nim')->with('spv', 'jurusan', 'fakultas')->first();
        return view('spv.mhs-bimbingan', compact('jurusan', 'mahasiswa', 'pegawai'));
    }

    public function show(){

        $mahasiswa = Mahasiswa::where('id_spv', auth()->user()->id_spv)->with('jurusan')->orderBy('created_at', 'asc')->get();
        return DataTables::of($mahasiswa)
        ->addIndexColumn()
        ->editColumn('status', function ($row) {
            if ($row->status == 1) {
                return "<div'><div class='rounded-pill badge bg-success-subtle text-success'>" . "Active" . "</div></div>";
            } else {
                return "<div'><div class='badge rounded-pill bg-info-subtle text-info'>" . "Inactive" . "</div></div>";
            }
        })
        ->addColumn('action', function ($row) {
            $icon = ($row->status) ? "ti-circle-x" : "ti-circle-check";
            $color = ($row->status) ? "danger" : "success";
            $btn = "
            <a data-bs-toggle='modal' data-id='{$row->nim}' onclick=detail($(this)) class='btn-icon text-success waves-effect waves-light'><i class='tf-icons ti ti-file-invoice' ></i>
            <a data-status='{$row->status}' data-id='{$row->nim}' data-url='spv-mhs-bimbingan/status' class='btn-icon update-status text-{$color} waves-effect waves-light'><i class='tf-icons ti {$icon}'></i></a>";
            return $btn;
        })
        ->rawColumns(['action', 'status'])

        ->make(true);
    }

    public function view(String $id)
    {
        $mahasiswa = Mahasiswa::where('nim', $id)->with('spv', 'fakultas', 'jurusan')->first();
        return $mahasiswa;
    }

    public function status(String $id)
    {
        try {
            $mahasiswa = Mahasiswa::where('nim', $id)->first();
            $mahasiswa->status = ($mahasiswa->status) ? false : true;
            $mahasiswa->save();

            return response()->json([
                'error' => false,
                'message' => 'Status Mahasiswa successfully Updated!',
                'table' => '#table-master-mahasiswa-spv'
            ]);
        } catch (Exception $e) {
            return response()->json([
                'error' => true,
                'message' => $e->getMessage(),

            ]);
        }
    }


}
