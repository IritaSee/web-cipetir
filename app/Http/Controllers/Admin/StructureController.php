<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Institution;
use App\Models\InstitutionMember;
use App\Models\Structure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StructureController extends Controller
{
    public function index(): View
    {
        $structures = Structure::query()->orderBy('id')->get();
        $institutions = Institution::query()->with('members')->orderBy('id')->get();

        return view('admin.structures.index', compact('structures', 'institutions'));
    }

    public function storeStructure(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'title' => ['required', 'string', 'max:255'],
            'group' => ['required', 'string', 'max:100'],
            'period' => ['nullable', 'string', 'max:100'],
            'tugas' => ['nullable', 'string'],
        ]);

        Structure::query()->create($validated);

        return back()->with('success', 'Aparatur desa berhasil ditambahkan.');
    }

    public function destroyStructure(Structure $structure): RedirectResponse
    {
        $structure->delete();

        return back()->with('success', 'Data aparatur desa berhasil dihapus.');
    }

    public function storeMember(Request $request, Institution $institution): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'title' => ['required', 'string', 'max:255'],
        ]);

        $institution->members()->create($validated);

        return back()->with('success', 'Pengurus lembaga berhasil ditambahkan.');
    }

    public function destroyMember(InstitutionMember $member): RedirectResponse
    {
        $member->delete();

        return back()->with('success', 'Pengurus lembaga berhasil dihapus.');
    }
}
