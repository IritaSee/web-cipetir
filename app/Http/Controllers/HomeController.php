<?php

namespace App\Http\Controllers;

use App\Models\Finance;
use App\Models\Gallery;
use App\Models\Info;
use App\Models\Page;
use App\Models\Potential;
use App\Models\Service;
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

        $kabarLaporan = $latestPages->map(fn (Page $page): array => [
            'id' => $page->id,
            'category' => $page->categoryModel?->name ?? 'Berita Desa',
            'date' => $page->event_date?->translatedFormat('d M Y') ?? $page->created_at->translatedFormat('d M Y'),
            'location' => $page->location ?? 'Desa Cipetir',
            'title' => $page->title,
            'excerpt' => $page->body,
            'header_img' => $page->header_image,
        ])->values()->all();

        $latestStat = Stat::query()->orderByDesc('year')->orderByDesc('month')->first();
        $latestFinance = Finance::query()->orderByDesc('year')->first();
        $galleries = Gallery::query()->orderByDesc('id')->take(6)->get();
        $info = Info::query()->first();

        $totalServices = Service::query()->count();
        $downloadableServices = Service::query()->whereNotNull('form_file_url')->where('form_file_url', '!=', '')->count();
        $freeServices = Service::query()->where(function ($query): void {
            $query->whereNull('fee')->orWhere('fee', 'like', '%gratis%')->orWhere('fee', '0');
        })->count();

        $serviceStats = [
            'total' => $totalServices,
            'downloadable' => $downloadableServices,
            'free' => $freeServices,
        ];

        $totalArticles = Page::query()->count();
        $publishedArticles = Page::query()->where('is_published', true)->count();
        $publishedPct = $totalArticles > 0 ? round(($publishedArticles / $totalArticles) * 100) : 0;

        $mostActivePage = Page::query()
            ->where('is_published', true)
            ->get(['event_date', 'created_at'])
            ->groupBy(fn (Page $page): string => ($page->event_date ?? $page->created_at)->translatedFormat('F Y'))
            ->sortByDesc(fn ($group): int => $group->count())
            ->keys()
            ->first();

        $articleStats = [
            'published' => $publishedArticles,
            'published_pct' => $publishedPct,
            'most_active_month' => $mostActivePage ?? now()->translatedFormat('F Y'),
        ];

        return view('home', compact(
            'aparaturList',
            'produkLapak',
            'kabarLaporan',
            'latestStat',
            'latestFinance',
            'galleries',
            'info',
            'serviceStats',
            'articleStats'
        ));
    }
}
