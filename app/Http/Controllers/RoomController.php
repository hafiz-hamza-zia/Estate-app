<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\Property;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    public function index()
    {
        if (auth()->user()->isAdmin()) {
            // Admin — sab rooms
            $rooms = Room::with('property')->latest()->paginate(10);
        } elseif (auth()->user()->isAgent()) {
            // Agent — sirf apni properties ke rooms
            $rooms = Room::with('property')
                ->whereHas('property', function ($query) {
                    $query->where('user_id', auth()->id());
                })
                ->latest()
                ->paginate(10);
        } else {
            // User — sab rooms dekhe (read only)
            $rooms = Room::with('property')->latest()->paginate(10);
        }

        return view('rooms.index', compact('rooms'));
    }

    public function create()
    {
        if (auth()->user()->isAdmin()) {
            $properties = Property::all();
        } else {
            $properties = Property::where('user_id', auth()->id())->get();
        }

        return view('rooms.create', compact('properties'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'property_id'  => 'required|exists:properties,id',
            'room_type'    => 'required|in:bedroom,bathroom,kitchen,lounge,other',
            'room_size'    => 'nullable|string',
            'floor_number' => 'nullable|integer',
            'description'  => 'nullable|string',
        ]);

        // Agent sirf apni property mein room add kar sake
        if (!auth()->user()->isAdmin()) {
            $property = Property::where('id', $request->property_id)
                ->where('user_id', auth()->id())
                ->first();
            if (!$property) {
                abort(403, 'Access Denied');
            }
        }

        Room::create($request->all());

        return redirect()->route('rooms.index')->with('success', 'Room created successfully!');
    }

    public function edit(Room $room)
    {
        // Ownership check
        if (!auth()->user()->isAdmin() && $room->property->user_id !== auth()->id()) {
            abort(403, 'Access Denied');
        }

        if (auth()->user()->isAdmin()) {
            $properties = Property::all();
        } else {
            $properties = Property::where('user_id', auth()->id())->get();
        }

        return view('rooms.edit', compact('room', 'properties'));
    }

    public function update(Request $request, Room $room)
    {
        // Ownership check
        if (!auth()->user()->isAdmin() && $room->property->user_id !== auth()->id()) {
            abort(403, 'Access Denied');
        }

        $request->validate([
            'property_id'  => 'required|exists:properties,id',
            'room_type'    => 'required|in:bedroom,bathroom,kitchen,lounge,other',
            'room_size'    => 'nullable|string',
            'floor_number' => 'nullable|integer',
            'description'  => 'nullable|string',
        ]);

        $room->update($request->all());

        return redirect()->route('rooms.index')->with('success', 'Room updated successfully!');
    }

    public function destroy(Room $room)
    {
        // Ownership check
        if (!auth()->user()->isAdmin() && $room->property->user_id !== auth()->id()) {
            abort(403, 'Access Denied');
        }

        $room->delete();
        return redirect()->route('rooms.index')->with('success', 'Room deleted successfully!');
    }
}