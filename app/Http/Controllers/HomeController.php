<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use App\Models\Info;
use App\Models\Page;
use App\Models\Potential;
use App\Models\Stat;
use App\Models\Structure;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $aparaturList = Structure::query()
            ->orderBy('id')
            ->get()
            ->map(fn (Structure $item): array => [
                'name' => strtoupper($item->name),
                'role' => $item->title,
                'group' => $item->group,
                'nip' => $item->period ?? $item->group,
                'tugas' => $item->tugas ?? 'Melaksanakan tugas pemerintahan dan pelayanan masyarakat Desa Cipetir.',
            ])
            ->all();

        $produkLapak = Potential::query()
            ->orderByDesc('is_featured')
            ->orderBy('id')
            ->take(4)
            ->get()
            ->map(fn (Potential $item): array => [
                'name' => $item->title,
                'price' => $item->price_label ?? 'Hubungi Penjual',
                'img' => $item->thumbnail_url ?? 'https://images.unsplash.com/photo-1509440159596-0249088772ff?auto=format&fit=crop&w=400&q=80',
                'phone' => $item->contact_phone,
            ])
            ->all();

        $latestPages = Page::query()
            ->with('categoryModel')
            ->where('is_published', true)
            ->orderByDesc('event_date')
            ->orderByDesc('id')
            ->take(6)
            ->get();

        $latestStat = Stat::query()->orderByDesc('year')->first();
        $galleries = Gallery::query()->orderByDesc('id')->take(6)->get();
        $info = Info::query()->first();

        return view('home', compact('aparaturList', 'produkLapak', 'latestPages', 'latestStat', 'galleries', 'info'));
    }
}
