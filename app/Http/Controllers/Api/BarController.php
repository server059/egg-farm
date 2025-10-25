<?php

namespace App\Http\Controllers\Api;

use App\Models\Barn;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class BarController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        $barns = Barn::all();
        return response()->json($barns);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'capacity' => 'required|integer|min:1',
            'location' => 'required|string|max:255',
        ]);

        $barn = Barn::create($validated);
        return response()->json($barn, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Barn $barn): JsonResponse
    {
        return response()->json($barn);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Barn $barn): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'capacity' => 'sometimes|integer|min:1',
            'location' => 'sometimes|string|max:255',
        ]);

        $barn->update($validated);
        return response()->json($barn);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Barn $barn): JsonResponse
    {
        $barn->delete();
        return response()->json(null, 204);
    }
}
