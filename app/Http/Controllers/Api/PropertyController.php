<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Property;
use Illuminate\Http\Request;

class PropertyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Property::with([
            'user',
            'category',
            'images'
        ])->get();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        return Property::create([
            'user_id' => auth()->id(),
            'category_id' => $request->category_id,
            'title' => $request->title,
            'price' => $request->price,
            'bedrooms' => $request->bedrooms,
            'garage' => $request->garage,
            'area' => $request->area,
            'description' => $request->description,
            'address' => $request->address
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Property $property)
    {
        return $property->load([
            'user',
            'category',
            'images'
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Property $property)
    {
        $property->update($request->all());
        return $property;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Property $property)
    {
        $property->delete();
        return response()->json();
    }
}
