<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class RoomController extends Controller
{
    public function index(Request $request)
    {
        $query = Room::query()->orderBy('name', 'asc');

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%")
                  ->orWhere('facilities', 'like', "%{$search}%");
            });
        }

        $rooms = $query->paginate(10)->withQueryString();

        return view('rooms.index', compact('rooms'));
    }

    public function create()
    {
        return view('rooms.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'location' => ['required', 'string', 'max:255'],
            'capacity' => ['required', 'integer', 'min:1', 'max:1000'],
            'facilities' => ['required', 'string', 'max:1000'],
            'is_active' => ['nullable'],
            'photos' => ['required', 'array', 'min:1'],
            'photos.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $savedPhotos = [];
        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $file) {
                if ($file && $file->isValid()) {
                    $savedPhotos[] = $file->store('rooms', 'public');
                }
            }
        }

        Room::create([
            'name' => $validated['name'],
            'location' => $validated['location'],
            'capacity' => $validated['capacity'],
            'facilities' => $validated['facilities'],
            'is_active' => $request->boolean('is_active', true),
            'photo' => $savedPhotos[0] ?? null,
            'photos' => $savedPhotos,
        ]);

        return redirect()
            ->route('rooms.index')
            ->with('status', 'Ruangan dan foto berhasil ditambahkan.');
    }

    public function edit(Room $room)
    {
        return view('rooms.edit', compact('room'));
    }

    public function update(Request $request, Room $room)
    {
        if ($request->boolean('toggle_active')) {
            $nextActive = $request->boolean('is_active', false);

            $room->update([
                'is_active' => $nextActive,
            ]);

            $statusMessage = $nextActive
                ? "Ruangan \"{$room->name}\" berhasil diaktifkan kembali."
                : "Ruangan \"{$room->name}\" ditandai maintenance / nonaktif sementara.";

            return redirect()
                ->route('rooms.index')
                ->with('status', $statusMessage);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'location' => ['required', 'string', 'max:255'],
            'capacity' => ['required', 'integer', 'min:1', 'max:1000'],
            'facilities' => ['required', 'string', 'max:1000'],
            'is_active' => ['nullable'],
            'photos' => ['nullable', 'array'],
            'photos.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'remove_photos' => ['nullable', 'array'],
            'remove_photos.*' => ['string'],
        ]);

        $currentPhotos = [];
        if (is_array($room->photos)) {
            $currentPhotos = $room->photos;
        } elseif (is_string($room->photos) && $room->photos !== '') {
            $decoded = json_decode($room->photos, true);
            if (is_array($decoded)) {
                $currentPhotos = $decoded;
            }
        }

        if (! empty($room->photo) && ! in_array($room->photo, $currentPhotos, true)) {
            array_unshift($currentPhotos, $room->photo);
        }

        $toRemove = $validated['remove_photos'] ?? [];
        if (! empty($toRemove)) {
            $currentPhotos = array_values(array_filter($currentPhotos, function ($path) use ($toRemove) {
                if (in_array($path, $toRemove, true)) {
                    if (! str_starts_with($path, 'http://') && ! str_starts_with($path, 'https://')) {
                        $clean = ltrim(preg_replace('#^(storage/|public/)#', '', ltrim($path, '/')), '/');
                        if (! str_starts_with($clean, 'images/') && Storage::disk('public')->exists($clean)) {
                            Storage::disk('public')->delete($clean);
                        }
                    }
                    return false;
                }
                return true;
            }));
        }

        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $file) {
                if ($file && $file->isValid()) {
                    $path = $file->store('rooms', 'public');
                    if (! in_array($path, $currentPhotos, true)) {
                        $currentPhotos[] = $path;
                    }
                }
            }
        }

        $currentPhotos = array_values(array_unique(array_filter($currentPhotos)));

        $room->update([
            'name' => $validated['name'],
            'location' => $validated['location'],
            'capacity' => $validated['capacity'],
            'facilities' => $validated['facilities'],
            'is_active' => $request->boolean('is_active', false),
            'photo' => $currentPhotos[0] ?? null,
            'photos' => $currentPhotos,
        ]);

        return redirect()
            ->route('rooms.index')
            ->with('status', 'Data ruangan dan foto slide berhasil diperbarui.');
    }

    public function destroy(Room $room)
    {
        $allPhotos = [];
        if (is_array($room->photos)) {
            $allPhotos = array_merge($allPhotos, $room->photos);
        } elseif (is_string($room->photos) && $room->photos !== '') {
            $decoded = json_decode($room->photos, true);
            if (is_array($decoded)) {
                $allPhotos = array_merge($allPhotos, $decoded);
            }
        }
        if (! empty($room->photo)) {
            $allPhotos[] = $room->photo;
        }

        foreach (array_unique(array_filter($allPhotos)) as $path) {
            if (! str_starts_with($path, 'http://') && ! str_starts_with($path, 'https://')) {
                $clean = ltrim(preg_replace('#^(storage/|public/)#', '', ltrim($path, '/')), '/');
                if (! str_starts_with($clean, 'images/') && Storage::disk('public')->exists($clean)) {
                    Storage::disk('public')->delete($clean);
                }
            }
        }

        $room->delete();

        return redirect()
            ->route('rooms.index')
            ->with('status', 'Ruangan berhasil dihapus.');
    }
}