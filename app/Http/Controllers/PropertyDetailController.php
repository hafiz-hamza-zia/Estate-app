<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\Http\Request;

class PropertyDetailController extends Controller
{
    public function show($id)
    {
        $property = Property::with(['rooms', 'user'])->findOrFail($id);

        return view('property-detail', compact('property'));
    }
}