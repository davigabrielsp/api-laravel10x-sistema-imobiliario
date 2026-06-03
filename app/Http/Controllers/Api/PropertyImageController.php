<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Models\PropertyImage;
use Illuminate\Http\Request;

class PropertyImageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $request->validate([
            'property_id' => 'required',
            'images' => 'required'
        ]);

        $property = Property::findOrFail(
            $request->property_id
        );

        foreach ($request->file('images') as $image) {
            $path = $image->store(
                'properties/'.$property->id,
                'public'
            );
            
            PropertyImage::create([
                'property_id'=> $property->id,
                'image' => 'path'
            ]);
        }

        return response()->json([
            'message' => 'uploads realizado'
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
