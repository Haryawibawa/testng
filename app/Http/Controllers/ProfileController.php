<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfilepilihRequest;
use App\Http\Requests\ProfileRequest;
use App\Models\Fakultas;
use App\Models\Mahasiswa;
use App\Models\Prodi;
use App\Models\Supervisi;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function index($id) {
        $fakultas = Fakultas::all();
        $prodi = Prodi::all();
        $pegawai = Supervisi::all();
        $mahasiswa = Mahasiswa::where('nim', $id)->with('spv', 'fakultas', 'jurusan')->first();
        return view('mahasiswa.spv', compact('mahasiswa', 'pegawai', 'prodi', 'fakultas'));
    }

    public function edit($id){
        $mahasiswa = Mahasiswa::where('nim', $id)->with('spv', 'fakultas', 'jurusan')->first();
        return $mahasiswa;
    }

    public function update(ProfileRequest $request, $id) {
        try {
            $mahasiswa = Mahasiswa::where('nim', $id)->with('spv', 'fakultas', 'jurusan')->first();
            $mahasiswa->namamhs = $request->namamhs;
            $mahasiswa->nohpmhs = $request->nohpmhs;
            $mahasiswa->posisi = $request->posisi;
            $mahasiswa->id_fakultas = $request->id_fakultas;
            $mahasiswa->id_jurusan = $request->id_jurusan;
            $mahasiswa->save();

        return response()->json([
                'error' => false,
                'message' => 'Profile Successfully Updated!',
                'url' => url('profile', $mahasiswa->nim)
            ]);
        } catch (Exception $e) {
            return response()->json([
                'error' => true,
                'message' => $e->getMessage(),
            ]);
        }
    }
    public function pilihspv(ProfilepilihRequest $request, $id) {
        try {
            $mahasiswa = Mahasiswa::where('nim', $id)->with('spv')->first();
            $mahasiswa->id_spv = $request->id_spv;
            $mahasiswa->save();

        return response()->json([
                'error' => false,
                'message' => 'Pembimbing Successfully Updated!',
                'url' => url('profile', $mahasiswa->nim)
            ]);
        } catch (Exception $e) {
            return response()->json([
                'error' => true,
                'message' => $e->getMessage(),
            ]);
        }
    }

}
