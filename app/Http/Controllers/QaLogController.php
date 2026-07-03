<?php

namespace App\Http\Controllers;

use App\Models\QaLog;
use App\Models\Modality;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class QaLogController extends Controller
{
    public function index()
    {
        $logs = QaLog::with('modality')->orderBy('created_at', 'desc')->get();
        return response()->json([
            'success' => true,
            'message' => 'QA logs retrieved successfully',
            'data' => $logs
        ], 200);
    }

    public function store(Request $request)
    {
        $request->validate([
            'modality_id' => 'required|exists:modalities,id',
            'status' => 'required|string',
            'notes' => 'nullable|string'
        ]);

        $user = Auth::user();
        $personName = $user ? $user->name : 'System';

        $log = QaLog::create([
            'modality_id' => $request->modality_id,
            'status' => $request->status,
            'notes' => $request->notes,
            'person' => $personName
        ]);

        return response()->json([
            'success' => true,
            'message' => 'QA log created successfully',
            'data' => $log
        ], 201);
    }
}
