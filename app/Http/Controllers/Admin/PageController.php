<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Page;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PageController extends Controller
{
    public function index(): View
    {
        $pages = Page::query()->with(['categoryModel', 'authorUser'])->latest('id')->get();
        $categories = Category::query()->orderBy('name')->get();

        return view('admin.pages.index', compact('pages', 'categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category' => ['required', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string'],
            'event_date' => ['nullable', 'date'],
            'location' => ['nullable', 'string', 'max:255'],
            'header_image' => ['nullable', 'string', 'max:500'],
            'header_image_file' => ['nullable', 'image', 'max:2048'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        $imagePath = $validated['header_image'] ?? null;
        if ($request->hasFile('header_image_file')) {
            $imagePath = '/storage/'.$request->file('header_image_file')->store('pages', 'public');
        }

        Page::query()->create([
            'author' => $request->user()->id,
            'category' => $validated['category'],
            'title' => $validated['title'],
            'body' => $validated['body'],
            'header_image' => $imagePath,
            'event_date' => $validated['event_date'] ?? null,
            'location' => $validated['location'] ?? null,
            'is_published' => $request->boolean('is_published', true),
        ]);

        return back()->with('success', 'Konten berita/halaman berhasil ditambahkan.');
    }

    public function update(Request $request, Page $page): RedirectResponse
    {
        $validated = $request->validate([
            'category' => ['required', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string'],
            'event_date' => ['nullable', 'date'],
            'location' => ['nullable', 'string', 'max:255'],
            'header_image' => ['nullable', 'string', 'max:500'],
            'header_image_file' => ['nullable', 'image', 'max:2048'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        $imagePath = $validated['header_image'] ?? $page->header_image;
        if ($request->hasFile('header_image_file')) {
            $imagePath = '/storage/'.$request->file('header_image_file')->store('pages', 'public');
        }

        $page->update([
            'category' => $validated['category'],
            'title' => $validated['title'],
            'body' => $validated['body'],
            'header_image' => $imagePath,
            'event_date' => $validated['event_date'] ?? null,
            'location' => $validated['location'] ?? null,
            'is_published' => $request->boolean('is_published'),
        ]);

        return back()->with('success', 'Konten berita/halaman berhasil diperbarui.');
    }

    public function destroy(Page $page): RedirectResponse
    {
        $page->delete();

        return back()->with('success', 'Konten berita/halaman berhasil dihapus.');
    }
}
