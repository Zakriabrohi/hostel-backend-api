<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    // 1. GET ALL ROOMS (Read)
    public function index()
    {
        return response()->json(Room::all(), 200);
    }

    // 2. CREATE A NEW ROOM (Create)
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'room_number' => 'required|unique:rooms,room_number',
            'room_type' => 'required|string',
            'capacity' => 'required|integer',
            'price' => 'required|numeric',
        ]);

        $room = Room::create($validatedData);

        return response()->json([
            'message' => 'Room created successfully!',
            'data' => $room
        ], 201);
    }

    // 3. GET A SINGLE ROOM BY ID (Read Single)
    public function show($id)
    {
        $room = Room::find($id);

        if (!$room) {
            return response()->json(['message' => 'Room not found'], 404);
        }

        return response()->json($room, 200);
    }

    // 4. UPDATE AN EXISTING ROOM (Update)
    public function update(Request $request, $id)
    {
        $room = Room::find($id);

        if (!$room) {
            return response()->json(['message' => 'Room not found'], 404);
        }

        $validatedData = $request->validate([
            'room_number' => 'required|unique:rooms,room_number,' . $id,
            'room_type' => 'required|string',
            'capacity' => 'required|integer',
            'price' => 'required|numeric',
        ]);

        $room->update($validatedData);

        return response()->json([
            'message' => 'Room updated successfully!',
            'data' => $room
        ], 200);
    }

    // 5. DELETE A ROOM (Delete)
    public function destroy($id)
    {
        $room = Room::find($id);

        if (!$room) {
            return response()->json(['message' => 'Room not found'], 404);
        }

        $room->delete();

        return response()->json(['message' => 'Room deleted successfully!'], 200);
    }
}
