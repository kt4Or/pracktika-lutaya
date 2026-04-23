<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\BusResource;
use App\Models\Bus;
use Illuminate\Http\Request;

class BusController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $buses = Bus::all();
        return BusResource::collection($buses);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'reg_number' => 'required|string|unique:buses',
            'model' => 'required|string',
            'seats_count' => 'required|integer'
        ]);

        $bus = Bus::create($validated);
        return response()->json(['message' => 'Автобус добавлен', 'data' => $bus], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $bus = Bus::find($id);

        if (!$bus){
            return response()->json(['message' => 'Bus not found'], 404);
        }

        return new BusResource($bus);
        }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $bus = Bus::find($id);
        if (!$bus) return response()->json(['message' => 'Не найден'], 404);

        $validated = $request->validate([
            'reg_number' => 'string|unique:buses,reg_number,' . $id,
            'model' => 'string',
            'seats_count' => 'integer'
        ]);

        $bus->update($validated);
        return response()->json(['message' => 'Данные обновлены', 'data' => $bus]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $bus = Bus::find($id);
        if ($bus) $bus->delete();
        return response()->json(null, 204);
    }
}
