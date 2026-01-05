<?php

namespace App\Http\Controllers;

use App\Models\Komponen;
use App\Models\Mahasiswa;
use App\Models\Nilai;
use Exception;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class SpvPenilaianMhsController extends Controller
{
    public function index() {
        return view("spv.spv-nilai");
    }

    public function show(){

        $mahasiswa = Mahasiswa::where('id_spv', auth()->user()->id_spv)->with('nim', 'spv')->orderBy('created_at', 'asc')->get();
        return DataTables::of($mahasiswa)
        ->addIndexColumn()
        ->editColumn('status', function ($row) {
            if ($row->status == 1) {
                return "<div'><div class='badge rounded-pill bg-label-success'>" . "Sudah" . "</div></div>";
            } else {
                return "<div'><div class='badge rounded-pill bg-label-warning'>" . "Belum" . "</div></div>";
            }
        })
        ->addColumn('action', function ($row) {
            $icon = ($row->status) ? "ti-circle-x" : "ti-circle-check";
            $color = ($row->status) ? "danger" : "success";
            $btn = 
            "<a href='spv-nilai/show-detail/$row->nim' data-id='{$row->nim}' class='btn-icon text-success waves-effect waves-light'><i class='tf-icons ti ti-file-invoice' ></i></a>
            ";
            return $btn;
        })
        ->rawColumns(['action', 'status'])

        ->make(true);
    }

    public function view(String $id){
        $komponen = Komponen::all();
        $mahasiswa = Mahasiswa::where('nim', $id)->first();
        return view('spv.detail-penilaian-mhs',compact('mahasiswa', 'komponen'));
    }

    public function detail($id)
    {
        // Ambil semua nilai mahasiswa berdasarkan NIM dan sertakan relasi mahasiswa + komponen
        $detailnilai = Nilai::where('nim', $id)
            ->with(['nim', 'komponen']) // <-- pastikan komponen dimuat
            ->orderBy('created_at', 'desc')
            ->get();

        return DataTables::of($detailnilai)
            ->addIndexColumn()

            // Kolom Mahasiswa
            ->addColumn('mahasiswa', function ($row) {
                return $row->nim->namamhs ?? '-';
            })

            // Kolom Komponen
            ->addColumn('komponen', function ($row) {
                return $row->komponen->komponen ?? '-';
            })

            // Kolom Nilai
            ->addColumn('nilai', function ($row) {
                return $row->nilai ?? '-';
            })

            // Kolom Aksi
            ->addColumn('action', function ($row) {
                 $btn = "
                <a data-id='{$row->id}' data-url='destroy' class='btn-icon delete-data waves-effect waves-light'><i class='ti ti-trash fa-lg' style='color:red'></i></a>";
                return $btn;
            })

            ->rawColumns(['action'])

            ->make(true);
    }
    public function store(Request $request) {
        try {

            $mahasiswa = Mahasiswa::where('nim', $request->nim)->first();

            $nilai = Nilai::create([
                'id_komponen' => $request->komponen,
                'nilai' => $request->nilai,
                'nim' => $mahasiswa->nim,
                'id_spv' => $mahasiswa->id_spv
            ]);

            return response()->json([
                'error' => false,
                'message' => 'Nilai berhasil disimpan!',
                'table' => '#table-nilai'
            ]);

        } catch (Exception $e) {
            return response()->json([
                'error' => true,
                'message' => $e->getMessage(),
            ]);
        }
    }

    public function destroy($id) {
        try {
            $nilai = Nilai::Where('id', $id)->first();
            if ($nilai) {
                $nilai->delete();
                return response()->json([
                    'error' => false,
                    'message' => 'Nilai successfully deleted!',
                    'table' => '#table-detail-penilaian'
                ]);
            } else {
                return response()->json([
                    'error' => true,
                    'message' => 'Nilai not found!',
                ]);
            }
        } catch (Exception $e) {
            return response()->json([
                'error' => true,
                'message' => $e->getMessage(),
            ]);
        }
    }

}
