<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Potential;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PotentialController extends Controller
{
    public function index(): View
    {
        $potentials = Potential::query()->latest('id')->get();

        return view('admin.potentials.index', compact('potentials'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'sector' => ['required', 'string', 'max:100'],
            'title' => ['required', 'string', 'max:255'],
            'price_label' => ['nullable', 'string', 'max:100'],
            'description' => ['required', 'string'],
            'owner_or_manager' => ['required', 'string', 'max:255'],
            'contact_phone' => ['required', 'string', 'max:50'],
            'location_address' => ['required', 'string', 'max:255'],
            'thumbnail_url' => ['nullable', 'string', 'max:500'],
            'thumbnail_file' => ['nullable', 'image', 'max:2048'],
            'is_featured' => ['nullable', 'boolean'],
        ]);

        $thumb = $validated['thumbnail_url'] ?? null;
        if ($request->hasFile('thumbnail_file')) {
            $thumb = '/storage/'.$request->file('thumbnail_file')->store('potentials', 'public');
        }

        Potential::query()->create([
            'sector' => $validated['sector'],
            'title' => $validated['title'],
            'price_label' => $validated['price_label'] ?? null,
            'description' => $validated['description'],
            'owner_or_manager' => $validated['owner_or_manager'],
            'contact_phone' => $validated['contact_phone'],
            'location_address' => $validated['location_address'],
            'thumbnail_url' => $thumb,
            'is_featured' => $request->boolean('is_featured'),
        ]);

        return back()->with('success', 'Potensi / produk lapak berhasil ditambahkan.');
    }

    public function update(Request $request, Potential $potential): RedirectResponse
    {
        $validated = $request->validate([
            'sector' => ['required', 'string', 'max:100'],
            'title' => ['required', 'string', 'max:255'],
            'price_label' => ['nullable', 'string', 'max:100'],
            'description' => ['required', 'string'],
            'owner_or_manager' => ['required', 'string', 'max:255'],
            'contact_phone' => ['required', 'string', 'max:50'],
            'location_address' => ['required', 'string', 'max:255'],
            'thumbnail_url' => ['nullable', 'string', 'max:500'],
            'thumbnail_file' => ['nullable', 'image', 'max:2048'],
            'is_featured' => ['nullable', 'boolean'],
        ]);

        $thumb = $validated['thumbnail_url'] ?? $potential->thumbnail_url;
        if ($request->hasFile('thumbnail_file')) {
            $thumb = '/storage/'.$request->file('thumbnail_file')->store('potentials', 'public');
        }

        $potential->update([
            'sector' => $validated['sector'],
            'title' => $validated['title'],
            'price_label' => $validated['price_label'] ?? null,
            'description' => $validated['description'],
            'owner_or_manager' => $validated['owner_or_manager'],
            'contact_phone' => $validated['contact_phone'],
            'location_address' => $validated['location_address'],
            'thumbnail_url' => $thumb,
            'is_featured' => $request->boolean('is_featured'),
        ]);

        return back()->with('success', 'Potensi / produk lapak berhasil diperbarui.');
    }

    public function destroy(Potential $potential): RedirectResponse
    {
        $potential->delete();

        return back()->with('success', 'Potensi / produk lapak berhasil dihapus.');
    }
}
