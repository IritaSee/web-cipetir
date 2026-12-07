<?php

namespace App\Http\Controllers;

use App\Models\Potential;
use Illuminate\View\View;

class PotentialController extends Controller
{
    public function index(): View
    {
        $potentials = Potential::query()
            ->orderByDesc('is_featured')
            ->orderBy('id')
            ->get()
            ->map(fn (Potential $item): array => [
                'id' => $item->id,
                'sector' => $item->sector,
                'title' => $item->title,
                'price_label' => $item->price_label,
                'description' => $item->description,
                'owner_or_manager' => $item->owner_or_manager,
                'contact_phone' => $item->contact_phone,
                'location_address' => $item->location_address,
                'thumbnail_url' => $item->thumbnail_url,
                'is_featured' => $item->is_featured,
            ])
            ->all();

        return view('potentials.index', compact('potentials'));
    }
}
