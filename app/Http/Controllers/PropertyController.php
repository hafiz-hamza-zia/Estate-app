<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Services\PropertyService;
use Illuminate\Http\Request;

class PropertyController extends Controller
{
    public function __construct(
        protected PropertyService $service
    ) {}

    public function index()
    {
        $properties = $this->service->getProperties();
        return view('properties.index', compact('properties'));
    }

    public function create()
    {
        return view('properties.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'type'        => 'required|in:apartment,villa,house,office,building,townhouse,shop,garage',
            'status'      => 'required|in:for_sale,for_rent',
            'price'       => 'required|numeric',
            'city'        => 'required|string',
            'address'     => 'required|string',
            'area'        => 'nullable|string',
            'bedrooms'    => 'required|integer',
            'bathrooms'   => 'required|integer',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $this->service->create($data);

        return redirect()->route('properties.index')
                         ->with('success', 'Property created successfully!');
    }

    public function show(Property $property)
    {
        if (!auth()->user()->isAdmin() && $property->user_id !== auth()->id()) {
            abort(403, 'Access Denied');
        }

        $rooms = $property->rooms;

        return view('properties.show', compact('property', 'rooms'));
    }

    public function edit(Property $property)
    {
        if (!auth()->user()->isAdmin() && $property->user_id !== auth()->id()) {
            abort(403, 'Access Denied');
        }
        return view('properties.edit', compact('property'));
    }

    public function update(Request $request, Property $property)
    {
        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'type'        => 'required|in:apartment,villa,house,office,building,townhouse,shop,garage',
            'status'      => 'required|in:for_sale,for_rent',
            'price'       => 'required|numeric',
            'city'        => 'required|string',
            'address'     => 'required|string',
            'area'        => 'nullable|string',
            'bedrooms'    => 'required|integer',
            'bathrooms'   => 'required|integer',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $this->service->update($property, $data);

        return redirect()->route('properties.index')
                         ->with('success', 'Property updated successfully!');
    }

    public function destroy(Property $property)
    {
        $this->service->delete($property);

        return redirect()->route('properties.index')
                         ->with('success', 'Property deleted successfully!');
    }
}