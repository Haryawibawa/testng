<?php

namespace App\Http\Controllers;

use App\Http\Requests\MahasiswaRequest;
use App\Models\Fakultas;
use App\Models\Mahasiswa;
use App\Models\Prodi;
use App\Models\Universitas;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Yajra\DataTables\Facades\DataTables;

class MahasiswaController extends Controller
{
    public function index(){
        $univ = Universitas::all();
        $fakultas = Fakultas::all();
        $prodi = Prodi::all();
        return view('admin.mahasiswa', compact('univ', 'fakultas', 'prodi'));
    }

    public function show(){

        $mahasiswa = Mahasiswa::with('univ', 'jurusan', 'fakultas')->orderBy('created_at', 'asc')->get();
        return DataTables::of($mahasiswa)
        ->addIndexColumn()
        ->editColumn('status', function ($row) {
            if ($row->status == 1) {
                return "<div'><div class='rounded-pill badge bg-success-subtle text-success'>" . "Active" . "</div></div>";
            } else {
                return "<div'><badge rounded-pill bg-info-subtle text-info'>" . "Inactive" . "</div></div>";
            }
        })
        ->addColumn('action', function ($row) {
            $icon = ($row->status) ? "ti-circle-x" : "ti-circle-check";
            $color = ($row->status) ? "danger" : "success";

            $btn = "<a data-bs-toggle='modal' data-id='{$row->nim}' onclick=edit($(this)) class='btn-icon text-warning waves-effect waves-light'><i class='tf-icons ti ti-edit'></i>
            <a data-status='{$row->status}' data-id='{$row->nim}' data-url='mahasiswa/status' class='btn-icon update-status text-{$color} waves-effect waves-light'><i class='tf-icons ti {$icon}'></i></a>";
            return $btn;
        })
        ->rawColumns(['action', 'status'])

        ->make(true);
    }

    public function store(MahasiswaRequest $request){
        try{

            $mahasiswa = Mahasiswa::create([
                'nim' => $request->nim,
                'namamhs' => $request->namamhs,
                'emailmhs' => $request->emailmhs,
                'id_jurusan' => $request->jurusan,
                // 'id_univ' => $request->univ,
                'id_fakultas' => $request->fakultas,
                'status' => 1
            ]);
            
            $user = User::create([
                'nim' => $request->nim,
                'name' => $request->namamhs,
                'email' => $request->emailmhs,
                'password' => Hash::make($request->password),
            ]);
            $user->assignRole('mahasiswa');
            return response()->json([
                'error' => false,
                'message' => 'Mahasiswa successfully Created!',
                'table' => '#table-master-mahasiswa'
            ]);
        } catch (Exception $e) {
            return response()->json([
                'error' => true,
                'message' => $e->getMessage(),
            ]);
        }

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
                'table' => '#table-master-mahasiswa'
            ]);
        } catch (Exception $e) {
            return response()->json([
                'error' => true,
                'message' => $e->getMessage(),

            ]);
        }
    }
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(String $id)
    {
        $mahasiswa = Mahasiswa::where('nim', $id)->first();
        return $mahasiswa;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        try {

            $user = User::where('nim', $id)->first();
            if ($user) {
                $user->name = $request->namamhs;
                $user->email = $request->emailmhs;
                if ($request->filled('password')) {
                    $user->password = bcrypt($request->password);
                }
                $user->save();
            }
            $mahasiswa = Mahasiswa::where('nim', $id)->with('nim', 'jurusan', 'univ', 'fakultas')->first();
            $mahasiswa->namamhs = $request->namamhs;
            $mahasiswa->emailmhs = $request->emailmhs;
            $mahasiswa->id_fakultas = $request->fakultas;
            $mahasiswa->id_jurusan = $request->jurusan;
            $mahasiswa->save();

            return response()->json([
                'error' => false,
                'message' => 'Mahasiswa successfully Updated!',
                'modal' => '#modal-master-mahasiswa',
                'table' => '#table-master-mahasiswa'
            ]);
        } catch (Exception $e) {
            return response()->json([
                'error' => true,
                'message' => $e->getMessage(),
            ]);
        }
    }
}
