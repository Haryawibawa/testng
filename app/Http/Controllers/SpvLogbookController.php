<?php

namespace App\Http\Controllers;

use App\Models\LogBook;
use App\Models\Supervisi;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;

class SpvLogbookController extends Controller
{
    public function index() {
        $pegawai = Supervisi::where('id_spv', auth()->user()->id_spv)->first();
        $loogbookQuery = LogBook::where('id_spv', $pegawai->id_spv);
        $loogbook = new LogBook;
        $loogbook = [
            'total' => $loogbookQuery->count(),
            'pending' => $loogbookQuery->where('status', 2)->count(),
            'diterima' => $loogbookQuery->where('status', 1)->count(),
            'ditolak' => $loogbookQuery->where('status', 0)->count(),
        ]; 
        return view('spv.logbook', compact('loogbook'));
    }
    public function show(Request $request)  {
        $loogbookQuery = LogBook::with('nimmhs')->where('id_spv', Auth::user()->id_spv);
        if ($request->type == "pending") {
            $loogbookQuery->where('status', 2);
        } elseif ($request->type == 'diterima') {
            $loogbookQuery->where('status', 1);
        } elseif ($request->type == 'ditolak') {
            $loogbookQuery->where('status', 0);
        }
        $loogbook = $loogbookQuery->orderBy('created_at', 'desc')->get();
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
                    return "<div class='badge rounded-pill bg-danger-subtle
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

                if ($row->status !== 0) {
                $btn = "<a class='btn-icon btn-approve' data-status='{$row->status}' data-url='loogbook/approve/$row->id_loogbook' data-id='{$row->id_loogbook}'>
                            <i class='ti ti-file-check text-success'></i>
                        </a>
                        <a class='btn-icon btn-reject' data-status='{$row->status}' data-url='loogbook/tolak/$row->id_loogbook' data-id='{$row->id_loogbook}'>
                            <i class='ti ti-file-x text-danger'></i>
                        </a>";
                return $btn;
                }
            })
            ->make(true);
    }

    public function approve($id) {
        try {
            $logbook = LogBook::where('id_loogbook', $id)->first();
            if ($logbook) {
                $logbook->status = 1; // Set status to approved
            }
            $logbook->save();
            return response()->json([
                'error' => false,
                'message' => 'Logbook successfully Updated!',
                'table' => '#total, #pending, #diterima, #ditolak'
            ]);

        } catch (Exception $e) {
            return response()->json([
                'error' => true,
                'message' => $e->getMessage(),
            ]);
        }

    }
    public function rejected($id) {
        try {
            $logbook = LogBook::where('id_loogbook', $id)->first();
            if ($logbook) {
                $logbook->status = 0; // Set status to approved
            }
            $logbook->save();
            return response()->json([
                'error' => false,
                'message' => 'Logbook successfully Updated!',
                'table' => '#total, #pending, #diterima, #ditolak'
            ]);

        } catch (Exception $e) {
            return response()->json([
                'error' => true,
                'message' => $e->getMessage(),
            ]);
        }

    }
}
