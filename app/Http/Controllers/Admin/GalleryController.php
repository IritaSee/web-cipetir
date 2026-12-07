<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GalleryController extends Controller
{
    public function index(): View
    {
        $galleries = Gallery::query()->latest('id')->get();

        return view('admin.galleries.index', compact('galleries'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'caption' => ['nullable', 'string'],
            'album_category' => ['required', 'string', 'max:100'],
            'media_url' => ['nullable', 'string', 'max:500'],
            'media_file' => ['nullable', 'image', 'max:2048'],
        ]);

        $mediaUrl = $validated['media_url'] ?? null;
        if ($request->hasFile('media_file')) {
            $mediaUrl = '/storage/'.$request->file('media_file')->store('galleries', 'public');
        }

        if (! $mediaUrl) {
            return back()->withErrors(['media_file' => 'Harap unggah foto atau isi URL media.']);
        }

        Gallery::query()->create([
            'title' => $validated['title'],
            'caption' => $validated['caption'] ?? null,
            'album_category' => $validated['album_category'],
            'media_url' => $mediaUrl,
        ]);

        return back()->with('success', 'Foto galeri berhasil ditambahkan.');
    }

    public function destroy(Gallery $gallery): RedirectResponse
    {
        $gallery->delete();

        return back()->with('success', 'Foto galeri berhasil dihapus.');
    }
}
