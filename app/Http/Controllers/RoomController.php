<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    
    public function index()
    {
        $rooms = Room::orderBy('name')->paginate(10);
        return view('rooms.index', compact('rooms'));
    }


    public function create()
    {
        return view('rooms.create');
    }

    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:rooms,name'],
            'capacity' => ['required', 'integer', 'min:1', 'max:1000'],
            'location' => ['nullable', 'string', 'max:255'],
            'facilities' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated[is_active] = $request->boolean(is_active);

        Room::create($validated);

        return redirect()
            ->route('rooms.index')
            ->with('status', 'Ruang Rapat berhasil ditambahkan');
    }

  
    public function show(Room $room)
    {
        return redirect()->route('rooms.edit', $room);
    }

    public function edit(Room $room)
    {
        return view('rooms.edit', compact('room'));
    }

    
    public function update(Request $request, Room $room)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:rooms,name,'.$room->id],
            'capacity' => ['required', 'integer', 'min:1', 'max:1000'],
            'location' => ['nullable', 'string', 'max:255'],
            'facilities' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated[is_active] = $request->boolean(is_active);

        $room->update($validated);

        return redirect()
            ->route('rooms.index')
            ->with('status', 'Data Ruang Rapat berhasil diperbarui');
    }

   
    public function destroy(Room $room)
    {
        if ($room->bookings()->whereIn('status', ['pending', 'approved'])->exists()) {
            return redirect()
                ->route('rooms.index')
                ->with('error', 'Ruang Rapat tidak dapat dihapus karena memiliki jadwal yang aktif.');
        }

        $room->delete();

        return redirect()
            ->route('rooms.index')
            ->with('status', 'Ruang Rapat berhasil dihapus');
    }
}
