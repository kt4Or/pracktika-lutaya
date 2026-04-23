<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\RouteResource;
use App\Models\Route;
use Illuminate\Http\Request;

class RouteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $routes = Route::with('flights')->get();
        return RouteResource::collection($routes);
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
        'route_number' => 'required|string|unique:routes',
        'start_point' => 'required|string',
        'end_point' => 'required|string',
        'price' => 'required|numeric'
        ]);

        $route = Route::create($validated);
        return new RouteResource($route);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $route = Route::with('flights')->find($id);

    if (!$route){
        return response()->json(['message' => 'Route not found'], 404);
    }

    return new RouteResource($route);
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
    public function update(Request $request, Route $route)
    {
        $validated = $request->validate([
        'route_number' => 'string|unique:routes,route_number,' . $route->id,
        'start_point' => 'string',
        'end_point' => 'string',
        'price' => 'numeric'
        ]);

        $route->update($validated);
        return new RouteResource($route);

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Route $route)
    {
        $route->delete();
        return response()->json(['message' => 'Маршрут удален'], 204);
    }
}
