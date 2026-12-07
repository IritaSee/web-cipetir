<?php

namespace App\Http\Controllers;

use App\Models\Page;
use Illuminate\View\View;

class PageController extends Controller
{
    public function index(): View
    {
        $pages = Page::query()
            ->with('categoryModel')
            ->where('is_published', true)
            ->orderByDesc('event_date')
            ->orderByDesc('id')
            ->get()
            ->map(fn (Page $page): array => [
                'id' => $page->id,
                'category' => $page->categoryModel?->name ?? 'Berita Desa',
                'title' => $page->title,
                'slug' => str($page->title)->slug()->toString(),
                'body' => $page->body,
                'header_img' => $page->header_image,
                'event_date' => $page->event_date?->translatedFormat('d M Y') ?? $page->created_at->translatedFormat('d M Y'),
                'location' => $page->location ?? 'Desa Cipetir',
                'is_published' => $page->is_published,
            ])
            ->values()
            ->all();

        return view('pages.profile', compact('pages'));
    }
}
