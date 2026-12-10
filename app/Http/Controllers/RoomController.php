<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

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
            'photo'      => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'name'       => ['required', 'string', 'max:255', 'unique:rooms,name'],
            'location'   => ['required', 'string', 'max:255'],
            'capacity'   => ['required', 'integer', 'min:1', 'max:1000'],
            'facilities' => ['required', 'string', 'max:1000'],
            'is_active'  => ['nullable', 'boolean'],
        ], [
            'photo.required'      => 'Foto ruangan wajib diunggah.',
            'photo.image'         => 'File harus berupa gambar.',
            'photo.mimes'         => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'photo.max'           => 'Ukuran foto maksimal 2 MB.',
            'name.required'       => 'Nama ruangan wajib diisi.',
            'name.unique'         => 'Nama ruangan sudah digunakan.',
            'location.required'   => 'Lokasi ruangan wajib diisi.',
            'capacity.required'   => 'Kapasitas ruangan wajib diisi.',
            'capacity.integer'    => 'Kapasitas harus berupa angka bulat.',
            'capacity.min'        => 'Kapasitas minimal 1 orang.',
            'capacity.max'        => 'Kapasitas maksimal 1000 orang.',
            'facilities.required' => 'Fasilitas ruangan wajib diisi.',
        ]);

        $photoPath = $request->file('photo')->store('rooms', 'public');

        Room::create([
            'photo'      => $photoPath,
            'name'       => $validated['name'],
            'location'   => $validated['location'],
            'capacity'   => $validated['capacity'],
            'facilities' => $validated['facilities'],
            'is_active'  => $request->boolean('is_active'),
        ]);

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
        $photoRule = empty($room->photo)
            ? ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048']
            : ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'];

        $validated = $request->validate([
            'photo'      => $photoRule,
            'name'       => ['required', 'string', 'max:255', 'unique:rooms,name,' . $room->id],
            'location'   => ['required', 'string', 'max:255'],
            'capacity'   => ['required', 'integer', 'min:1', 'max:1000'],
            'facilities' => ['required', 'string', 'max:1000'],
            'is_active'  => ['nullable', 'boolean'],
        ], [
            'photo.required'      => 'Foto ruangan wajib diunggah.',
            'photo.image'         => 'File harus berupa gambar.',
            'photo.mimes'         => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'photo.max'           => 'Ukuran foto maksimal 2 MB.',
            'name.required'       => 'Nama ruangan wajib diisi.',
            'name.unique'         => 'Nama ruangan sudah digunakan.',
            'location.required'   => 'Lokasi ruangan wajib diisi.',
            'capacity.required'   => 'Kapasitas ruangan wajib diisi.',
            'capacity.integer'    => 'Kapasitas harus berupa angka bulat.',
            'capacity.min'        => 'Kapasitas minimal 1 orang.',
            'capacity.max'        => 'Kapasitas maksimal 1000 orang.',
            'facilities.required' => 'Fasilitas ruangan wajib diisi.',
        ]);

        $data = [
            'name'       => $validated['name'],
            'location'   => $validated['location'],
            'capacity'   => $validated['capacity'],
            'facilities' => $validated['facilities'],
            'is_active'  => $request->boolean('is_active'),
        ];

        if ($request->hasFile('photo')) {
            if (! empty($room->photo) && Storage::disk('public')->exists($room->photo)) {
                Storage::disk('public')->delete($room->photo);
            }

            $data['photo'] = $request->file('photo')->store('rooms', 'public');
        }

        $room->update($data);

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

        if (! empty($room->photo) && Storage::disk('public')->exists($room->photo)) {
            Storage::disk('public')->delete($room->photo);
        }

        $room->delete();

        return redirect()
            ->route('rooms.index')
            ->with('status', 'Ruang Rapat berhasil dihapus');
    }
}