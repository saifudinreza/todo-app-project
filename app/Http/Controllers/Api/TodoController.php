<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Todo;

class TodoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = $request->user()->todos();

        if($request->has('status')) {
            if($request->status === 'pending') {
                $query->pending();
            }
        }

        $query->orderBy('due_date', 'asc')->orderBy('created_at', 'desc');
        $todos = $query->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar todo',
            'data' => $todos
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'nullable|date|after_or_equal:today',
        ]);

        $todo = $request->user()->todos()->create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Todo berhasil ditambahkan',
            'data' => $todo
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, $id)
    {
        $todo = $request->user()->todos()->find($id);

        if (!$todo) {
            return response()->json([
                'success' => false,
                'message' => 'Todo tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail todo',
            'data' => $todo
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $todo = $request->user()->todos()->find($id);

        if (!$todo) {
            return response()->json([
                'success' => false,
                'message' => 'Todo tidak ditemukan'
            ], 404);
        }

        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'is_completed' => 'sometimes|boolean',
            'due_date' => 'nullable|date'
        ]);

        $todo->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Todo berhasil diperbarui',
            'data' => $todo
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, $id)
    {

    $todo = request()->user()->todos()->find($id);

        if (!$todo) {
            return response()->json([
                'success' => false,
                'message' => 'Todo tidak ditemukan'
            ], 404);
        }

        $todo->delete();

        return response()->json([
            'success' => true,
            'message' => 'Todo berhasil dihapus'
        ]);
    }

    public function toggle(Request $request, $id)
    {

    $todo = request()->user()->todos()->find($id);

        if (!$todo) {
            return response()->json([
                'success' => false,
                'message' => 'Todo tidak ditemukan'
            ], 404);
        }

        $todo->update(['is_completetd' => !$todo->is_completed]);
        $status = $todo->is_completed ? 'selesai' : 'pending';

        return response()->json([
            'success' => true,
            'message' => 'Todo ditandai sebagai ' . $status,
            'data' => $todo
        ]);
}
}
