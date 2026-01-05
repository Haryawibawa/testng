<?php

namespace App\Http\Controllers;

use App\Http\Requests\LogbookMahasiswaRequest;
use App\Models\LogBook;
use App\Models\Mahasiswa;
use App\Models\Tugas;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;

class LogbookMahasiswaController extends Controller
{
    public function index()  {
        $mahasiswa = Mahasiswa::where('nim', auth()->user()->nim)->first();
        $isDisabled = is_null($mahasiswa->id_spv);
        $logbookQuery = LogBook::where('nim', $mahasiswa->nim);
        $logbook = new LogBook;
        $logbook = [
            'total' => $logbookQuery->count(),
            'pending' => $logbookQuery->where('status', 2)->count(),
            'diterima' => $logbookQuery->where('status', 1)->count(),
            'ditolak' => $logbookQuery->where('status', 0)->count(),
        ]; 
        $namaMahasiswa = $mahasiswa->namamhs; // atau sesuaikan field nama di user 
        $tugasBelumDikerjakan = Tugas::where('mahasiswa',$namaMahasiswa )
            ->where('status', 'Belum Dikerjakan')
            ->get();
        return view('mahasiswa.logbook', compact('isDisabled' ,'mahasiswa','logbook', 'tugasBelumDikerjakan'));
    }

    public function show(Request $request) {
        $logbookQuery = LogBook::with('nimmhs')->where('nim', Auth::user()->nim);

        if ($request->type == "pending") {
            $logbookQuery->where('status', 2);
        } elseif ($request->type == 'diterima') {
            $logbookQuery->where('status', 1);
        } elseif ($request->type == 'ditolak') {
            $logbookQuery->where('status', 0);
        }

        $logbook = $logbookQuery->orderBy('created_at', 'desc')->get();
        return DataTables::of($logbook)
            ->addIndexColumn()
            ->editColumn('created_at', function ($row) {
                return Carbon::parse($row->created_at)->format('d/m/y');
            })
            ->editColumn('updated_at', function ($row) {
                return Carbon::parse($row->updated_at)->format('d/m/y');
            })
            ->editColumn('picture', function ($row) {
                $pictures = json_decode($row->picture, true);
                if (!$pictures) return '-';
                if (!is_array($pictures)) $pictures = [$row->picture];
                $output = '';
                foreach ($pictures as $pic) {
                    $url = Storage::url($pic);
                    $filename = basename($pic);
                    $output .= "<a href='$url' download class='btn btn-sm btn-primary' style='margin-right:5px;'>Download</a>";
                }
                return $output;
            })

            ->editColumn('status', function ($row){
                if ($row->status == 0){
                    return "<div class='badge rounded-pill                               bg-danger-subtle
                              text-danger'>" . "Ditolak" . "</div>";
                } elseif ($row->status == 1 ){
                    return "<div class='rounded-pill badge bg-success-subtle text-success'>" . "Disetujui" . "</div>";
                } else {
                    return "<div class='badge rounded-pill bg-info-subtle text-info'>" . "Belum Disetujui" . "</div>";
                }
            })
            ->addColumn('action', function ($row) {
                $icon = ($row->status) ? "ti-circle-x" : "ti-circle-check";
                $color = ($row->status) ? "danger" : "success";

                if ($row->status !== 1) {
                    $btn = "<a data-bs-toggle='modal' data-id='{$row->id_loogbook}' onclick=edit($(this)) class='btn-icon text-warning waves-effect waves-light'><i class='tf-icons ti ti-edit'></i></a>
                    <a data-id='{$row->id_loogbook}' data-url='logbook/destroy' class='btn-icon delete-data waves-effect waves-light'><i class='ti ti-trash fa-lg' style='color:red'></i></a>";
                    return $btn;
                }
            })
            ->rawColumns(['action', 'picture', 'status'])
            ->make(true);
    }

    public function store(LogbookMahasiswaRequest $request) {
        try {

            $mahasiswa = Mahasiswa::where('nim', auth()->user()->nim)->first();
            
            $files = [];
            if ($request->hasFile('picture')) {
                foreach ($request->file('picture') as $file) {
                    $path = Storage::put('public/logbook', $file);
                    $files[] = $path;
                }
            }

            $logbook = LogBook::create([
                'nim' => $mahasiswa->nim,
                'nama' => $request->nama,
                'deskripsi' => $request->deskripsi,
                'picture' => json_encode($files),
                'id_spv' =>$mahasiswa->id_spv,
                'status' => 2
            ]);
            return response()->json([
                'error' => false,
                'message' => 'Logbook successfully Created!',
                'table' => '#total, #pending, #diterima, #ditolak',
            ]);
        } catch (Exception $e) {
            return response()->json([
                'error' => true,
                'message' => $e->getMessage(),
            ]);
        }
    }

    public function edit(String $id) {
        $logbook = LogBook::where('id_loogbook', $id)->first();
        return $logbook;
    }
    
    public function update(LogbookMahasiswaRequest $request, $id)  {
        try {
            $files = [];
            if ($request->hasFile('picture')) {
                foreach ($request->file('picture') as $file) {
                    $path = Storage::put('public/logbook', $file);
                    $files[] = $path;
                }
            }
            $logbook = LogBook::Where('id_loogbook', $id)->first();
            $logbook->nama = $request->nama;
            $logbook->deskripsi = $request->deskripsi;
            $logbook->picture = json_encode($files);
            $logbook->status = 2;
            $logbook->save();
            return response()->json([
                'error' => false,
                'message' => 'Logbook successfully Updated!',
                'modal' => '#modal-logbook',
                'table' => '#total, #pending, #diterima, #ditolak'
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
            $logbook = LogBook::Where('id_loogbook', $id)->first();
            if ($logbook) {
                $logbook->delete();
                return response()->json([
                    'error' => false,
                    'message' => 'Logbook successfully deleted!',
                    'table' => '#total, #pending, #diterima, #ditolak'
                ]);
            } else {
                return response()->json([
                    'error' => true,
                    'message' => 'Logbook not found!',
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
