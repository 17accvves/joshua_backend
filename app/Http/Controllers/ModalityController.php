<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Modality;

class ModalityController extends Controller
{
    public function index(Request $request)
    {
        $query = Modality::query();
        
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%$search%")
                  ->orWhere('brand', 'like', "%$search%")
                  ->orWhere('serial_number', 'like', "%$search%")
                  ->orWhere('room_location', 'like', "%$search%");
            });
        }
        
        if ($request->has('status') && $request->status != '' && $request->status != 'Semua Peralatan') {
            $query->where('status', $request->status);
        }
        
        $modalities = $query->orderBy('created_at', 'desc')->get();
        
        return response()->json([
            'success' => true,
            'message' => 'Modalities retrieved successfully',
            'data' => $modalities
        ], 200);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'brand' => 'required|string|max:255',
            'room_location' => 'required|string|max:255',
            'serial_number' => 'required|string|max:255',
        ]);

        $modality = Modality::create($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Modality created successfully',
            'data' => $modality
        ], 201);
    }

    public function show($id)
    {
        $modality = Modality::find($id);

        if (!$modality) {
            return response()->json([
                'success' => false,
                'message' => 'Modality not found',
                'data' => null
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Modality retrieved successfully',
            'data' => $modality
        ], 200);
    }

    public function update(Request $request, $id)
    {
        $modality = Modality::find($id);

        if (!$modality) {
            return response()->json([
                'success' => false,
                'message' => 'Modality not found',
                'data' => null
            ], 404);
        }

        $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'brand' => 'sometimes|required|string|max:255',
            'room_location' => 'sometimes|required|string|max:255',
            'serial_number' => 'sometimes|required|string|max:255',
        ]);

        $modality->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Modality updated successfully',
            'data' => $modality
        ], 200);
    }

    public function destroy($id)
    {
        $modality = Modality::find($id);

        if (!$modality) {
            return response()->json([
                'success' => false,
                'message' => 'Modality not found',
                'data' => null
            ], 404);
        }

        $modality->delete();

        return response()->json([
            'success' => true,
            'message' => 'Modality deleted successfully',
            'data' => null
        ], 200);
    }
}
