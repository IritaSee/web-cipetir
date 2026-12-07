<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use Illuminate\View\View;

class GalleryController extends Controller
{
    public function index(): View
    {
        $galleries = Gallery::query()
            ->orderByDesc('id')
            ->get()
            ->map(fn (Gallery $item): array => [
                'id' => $item->id,
                'title' => $item->title,
                'caption' => $item->caption,
                'media_url' => $item->media_url,
                'album_category' => $item->album_category,
            ])
            ->all();

        return view('galleries.index', compact('galleries'));
    }
}
