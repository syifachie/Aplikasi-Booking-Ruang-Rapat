<?php

namespace App\Http\Controllers;

use App\Models\Division;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DivisionController extends Controller
{
    public function index(Request $request)
    {
        $query = Division::query()->withCount('bookings')->orderBy('name');

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $divisions = $query->paginate(12)->withQueryString();

        return view('divisions.index', compact('divisions'));
    }

    public function create()
    {
        return view('divisions.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:divisions,name'],
            'description' => ['nullable', 'string', 'max:255'],
            'is_active' => ['nullable'],
        ]);

        Division::create([
            'name' => trim($validated['name']),
            'description' => isset($validated['description']) ? trim($validated['description']) : null,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()
            ->route('divisions.index')
            ->with('status', 'Divisi berhasil ditambahkan.');
    }

    public function edit(Division $division)
    {
        return view('divisions.edit', compact('division'));
    }

    public function update(Request $request, Division $division)
    {
        if ($request->boolean('toggle_active')) {
            $nextActive = $request->boolean('is_active', false);
            $division->update(['is_active' => $nextActive]);

            $statusMessage = $nextActive
                ? "Divisi \"{$division->name}\" diaktifkan kembali."
                : "Divisi \"{$division->name}\" dinonaktifkan.";

            return redirect()
                ->route('divisions.index')
                ->with('status', $statusMessage);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('divisions', 'name')->ignore($division->id)],
            'description' => ['nullable', 'string', 'max:255'],
            'is_active' => ['nullable'],
        ]);

        $division->update([
            'name' => trim($validated['name']),
            'description' => isset($validated['description']) ? trim($validated['description']) : null,
            'is_active' => $request->boolean('is_active', false),
        ]);

        return redirect()
            ->route('divisions.index')
            ->with('status', 'Data divisi berhasil diperbarui.');
    }

    public function destroy(Division $division)
    {
        $name = $division->name;
        $division->delete();

        return redirect()
            ->route('divisions.index')
            ->with('status', "Divisi \"{$name}\" berhasil dihapus.");
    }
}
