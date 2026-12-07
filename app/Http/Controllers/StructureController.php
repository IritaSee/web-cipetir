<?php

namespace App\Http\Controllers;

use App\Models\Institution;
use App\Models\Structure;
use Illuminate\View\View;

class StructureController extends Controller
{
    public function index(): View
    {
        $allStructures = Structure::query()->orderBy('id')->get();

        $top = $allStructures->firstWhere('above', null) ?? $allStructures->first();
        $sekdes = $allStructures->first(fn (Structure $s): bool => $s->id !== $top?->id && str_contains(strtolower($s->title), 'sekretaris'));

        $pemdesTop = [
            'name' => $top?->name ?? 'Kepala Desa Cipetir',
            'title' => $top?->title ?? 'Kepala Desa Cipetir',
            'period' => $top?->period ?? 'Periode 2024 - 2032',
            'tugas' => $top?->tugas ?? '',
        ];

        $pemdesSekdes = [
            'name' => $sekdes?->name ?? 'Sekretaris Desa',
            'title' => $sekdes?->title ?? 'Sekretaris Desa (Sekdes)',
            'tugas' => $sekdes?->tugas ?? '',
        ];

        $pemdesStaff = $allStructures
            ->reject(fn (Structure $s): bool => $s->id === $top?->id || $s->id === $sekdes?->id)
            ->map(fn (Structure $s): array => [
                'name' => $s->name,
                'title' => $s->title,
                'group' => $s->group,
                'tugas' => $s->tugas ?? '',
            ])
            ->values()
            ->all();

        $institutions = Institution::query()
            ->with('members')
            ->orderBy('id')
            ->get()
            ->map(fn (Institution $inst): array => [
                'institution_type' => $inst->institution_type,
                'institution_name' => $inst->institution_name,
                'desc' => $inst->description ?? '',
                'members' => $inst->members->map(fn ($member): array => [
                    'name' => $member->name,
                    'title' => $member->title,
                ])->all(),
            ])
            ->all();

        return view('pages.structures', compact('pemdesTop', 'pemdesSekdes', 'pemdesStaff', 'institutions'));
    }
}
