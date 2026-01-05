<?php

namespace App\Http\Controllers;

use App\Models\Nilai;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class NilaiMahasiswaController extends Controller
{
    public function index($id) {
        $nilai = Nilai::where('nim', $id)->with('komponen')->first();
        return view('mahasiswa.nilai', compact('nilai'));
    }

    public function show(){
        $nilai = Nilai::orderBy('created_at', 'desc')->with('komponen')->get();
        return DataTables::of($nilai)
        ->addIndexColumn()
        
        ->addColumn('action', function ($row) {
            $icon = ($row->status) ? "ti-circle-x" : "ti-circle-check";
            $color = ($row->status) ? "danger" : "success";

            $btn = "<a data-bs-toggle='modal' data-id='{$row->id}' onclick=edit($(this)) class='btn-icon text-warning waves-effect waves-light'><i class='tf-icons ti ti-edit'></i>";
            return $btn;
        })
        ->rawColumns(['action'])

        ->make(true);
    }
}
