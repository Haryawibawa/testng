<?php

namespace App\Http\Controllers;

use App\Models\Tugas;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use App\Models\Mahasiswa;

class TugasController extends Controller
{
    public function index()
    {
        $this->checkDeadlines(); // Ensure deadlines are checked before loading the view
        $mahasiswaBimbingan = Mahasiswa::where('id_spv', auth()->user()->id_spv)->get();
        $tugas = Tugas::all();
        return view('spv.tugas', compact('tugas', 'mahasiswaBimbingan'));
    }
     public function list()
  {
    $mahasiswa = Mahasiswa::where('nim', auth()->user()->nim)->first();
    $namaMahasiswa = $mahasiswa->namamhs;
            return Tugas::select('id', 'judul')
                ->where('status', 'Belum Dikerjakan')
                ->where('mahasiswa', $namaMahasiswa)
                ->get();
        }

public function getTugas($presensiId)
{
    $presensi = Presensi::with('tugas')->findOrFail($presensiId);
    return response()->json($presensi->tugas);
}

     public function tugasku()
    {
        $this->checkDeadlines();
        $tugas = Tugas::all(); 
        return view('mahasiswa.tugasku', compact('tugas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string',
            'deskripsi' => 'nullable|string',
            'mahasiswa' => 'required|string',
            'deadline' => 'required|date',
        ]);

        Tugas::create([
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'mahasiswa' => $request->mahasiswa,
            'deadline' => $request->deadline,
            'status' => 'Belum Dikerjakan',
        ]);

        return redirect()->back()->with('success', 'Tugas berhasil ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:Belum Dikerjakan,Sudah Dikerjakan',
        ]);

        $tugas = Tugas::findOrFail($id);
        $tugas->update(['status' => $request->status]);

        return redirect()->back()->with('success', 'Status tugas diperbarui');
    }

    public function destroy($id)
    {
        $tugas = Tugas::findOrFail($id);
        $tugas->delete();

        return redirect()->back()->with('success', 'Tugas berhasil dihapus');
    }

  public function data()
{
    $data = Tugas::latest();
    return DataTables::of($data)
        ->addIndexColumn()
        ->addColumn('aksi', function ($row) {
            $editForm = '
                <form action="/tugas/' . $row->id . '" method="POST" style="display:inline-block; margin-right:5px;">
                    ' . csrf_field() . method_field('PATCH') . '
                    <select name="status" onchange="this.form.submit()" class="form-select form-select-sm">
                        <option value="Belum Dikerjakan" ' . ($row->status == 'Belum Dikerjakan' ? 'selected' : '') . '>Belum Dikerjakan</option>
                        <option value="Sudah Dikerjakan" ' . ($row->status == 'Sudah Dikerjakan' ? 'selected' : '') . '>Sudah Dikerjakan</option>
                        <option value="Tidak Dikerjakan" ' . ($row->status == 'Tidak Dikerjakan' ? 'selected' : '') . '>Tidak Dikerjakan</option>
                    </select>
                </form>
            ';

            $deleteForm = '
                <form action="/tugas/' . $row->id . '" method="POST" onsubmit="return confirm(\'Yakin ingin menghapus?\')" style="display:inline-block;">
                    ' . csrf_field() . method_field('DELETE') . '
                    <button class="btn btn-danger btn-sm">Hapus</button>
                </form>
            ';

            return $editForm . $deleteForm;
        })
        ->rawColumns(['aksi'])
        ->make(true);
}
public function data1()
{
    $data = Tugas::latest();
    $this->checkDeadlines();
    return DataTables::of($data)
        ->addIndexColumn()
        ->addColumn('aksi', function ($row) {
            return '-'; 
        })
        ->addColumn('status', function ($row) {
            return $row->status;
        })
        ->rawColumns(['aksi', 'status'])
        ->make(true);
}
public function checkDeadlines()
{
    $currentDate = now();
    Tugas::where('deadline', '<', $currentDate)
        ->where('status', 'Belum Dikerjakan')
        ->update(['status' => 'Tidak Dikerjakan']);
}
}
