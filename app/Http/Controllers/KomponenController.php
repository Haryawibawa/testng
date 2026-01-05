<?php

namespace App\Http\Controllers;

use App\Models\Komponen;
use Exception;
use Illuminate\Http\Request;
use Laravel\Ui\Presets\React;
use Yajra\DataTables\Facades\DataTables;

class KomponenController extends Controller
{
    public function index(){
        return view('admin.komponen');
    }

    public function show(){
        $komponen = Komponen::orderBy('created_at', 'desc')->get();
        return DataTables::of($komponen)
        ->addIndexColumn()
        
        ->addColumn('action', function ($row) {
            $icon = ($row->status) ? "ti-circle-x" : "ti-circle-check";
            $color = ($row->status) ? "danger" : "success";

            // $btn = "<a data-bs-toggle='modal' data-id='{$row->id}' onclick=edit($(this)) class='btn-icon text-warning waves-effect waves-light'><i class='tf-icons ti ti-edit'></i></a>";
            $btn = " <a data-id='{$row->id}' data-url='destroy' class='btn-icon delete-data waves-effect waves-light'><i class='ti ti-trash fa-lg' style='color:red'></i></a>";
            return $btn;
        })
        ->rawColumns(['action'])

        ->make(true);
    }

    public function store(Request $request) {
        try {
            $komponen = Komponen::create([
            'komponen' => $request->komponen
            ]);
        return response()->json([
                'error' => false,
                'message' => 'Data successfully Created!',
                'table' => '#table-komponen'
            ]);
        } catch (Exception $e) {
            return response()->json([
                'error' => true,
                'message' => $e->getMessage(),
            ]);
        }
    }

    public function edit($id) {
        $komponen = Komponen::where('id', $id)->first();
        return $komponen;
    }

    public function update(Request $request, $id)    {

        try {
            $komponen = Komponen::where('id', $id)->first();
            $komponen->komponen = $request->komponen;
            $komponen->save();
            return response()->json([
                'error' => false,
                'message' => 'Data successfully Updated!',
                'table' => '#table-komponen'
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
            $komponen = Komponen::where('id', $id)->first();
            $komponen->delete();
            return response()->json([
                'error' => false,
                'message' => 'Data successfully Deleted!',
                'table' => '#table-komponen'
            ]);
        } catch (Exception $e) {
            return response()->json([
                'error' => true,
                'message' => $e->getMessage(),
            ]);
        }
    }
}
