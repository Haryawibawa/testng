<?php


namespace App\Http\Controllers;

use App\Models\LogBook;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;

class LogbookController extends Controller
{
    public function index(){
        $logbook = new LogBook();
        $logbook = [
            'total' => $logbook->count(),
            'pending' => $logbook->where('status', 2)->count(),
            'diterima' => $logbook->where('status', 1)->count(),
            'ditolak' => $logbook->where('status', 0)->count(),
        ];  
        return view('admin.logbook', compact('logbook'));
    }
       
    public function show(Request $request)  {
        
        $loogbook = LogBook::with('nimmhs');
        if ($request->type == "pending") {
            $loogbook->where('status', 2);
        } elseif ($request->type == 'diterima') {
            $loogbook->where('status', 1);
        } elseif ($request->type == 'ditolak') {
            $loogbook->where('status', 0);
        }

        $loogbook->orderBy('created_at', 'asc')->get();

        return DataTables::of($loogbook)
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
                    return "<div class='rounded-pill badge
                              bg-success-subtle
                              text-success'>" . "Disetujui" . "</div>";
                } else {
                    return "<div class='badge rounded-pill bg-info-subtle
                              text-info'>" . "Belum Disetujui" . "</div>";
                }
            })
            ->rawColumns(['action', 'picture', 'status'])
            ->addColumn('action', function ($row) {
                $icon = ($row->status) ? "ti-circle-x" : "ti-circle-check";
                $color = ($row->status) ? "danger" : "success";
                
                $btn = "<a class='btn-icon btn-approve' data-status='{$row->status}' data-url='approve/$row->id_loogbook' data-id='{$row->id_loogbook}'>
                            <i class='ti ti-file-check text-success'></i>
                        </a>
                        <a class='btn-icon btn-reject' data-status='{$row->status}' data-url='tolak/$row->id_loogbook' data-id='{$row->id_loogbook}'>
                            <i class='ti ti-file-x text-danger'></i>
                        </a>";
                return $btn;
            })
            ->make(true);
    }

    public function approve(String $id) {
        try {
            $data = LogBook::where('id_loogbook', $id)->first();
            $data->status = 1; 
            $data->save();
            // dd($data);
    
            return response()->json([
                'error' => false,
                'message' => 'Approval Loogbook berhasil!',
                'table' => '#table-loogbook-admin',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => true,
                'message' => $e->getMessage(),
            ]);
        }
    }
    
    
    public function rejected($id, Request $request) {
        try {
            $data = LogBook::where('id_loogbook', $id)->first();
            $data->status = 0;
            $data->save();
    
            return response()->json([
                'error' => false,
                'message' => 'Penolakan Loogbook berhasil!',
                'table' => '#table-loogbook-admin',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => true,
                'message' => $e->getMessage(),
            ]);
        }
    }


}
