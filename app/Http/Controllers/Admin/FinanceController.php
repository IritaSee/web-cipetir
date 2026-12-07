<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Finance;
use App\Models\Justification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FinanceController extends Controller
{
    public function index(): View
    {
        $finances = Finance::query()->with('justifications')->orderByDesc('year')->get();

        return view('admin.finances.index', compact('finances'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'year' => ['required', 'integer', 'min:2000', 'max:2100', 'unique:finances,year'],
            'type' => ['required', 'string', 'max:255'],
            'start_bal' => ['required', 'integer', 'min:0'],
            'income' => ['required', 'integer', 'min:0'],
            'expense' => ['required', 'integer', 'min:0'],
        ]);

        Finance::query()->create($validated);

        return back()->with('success', 'Data APBDes berhasil ditambahkan.');
    }

    public function update(Request $request, Finance $finance): RedirectResponse
    {
        $validated = $request->validate([
            'year' => ['required', 'integer', 'min:2000', 'max:2100', 'unique:finances,year,'.$finance->id],
            'type' => ['required', 'string', 'max:255'],
            'start_bal' => ['required', 'integer', 'min:0'],
            'income' => ['required', 'integer', 'min:0'],
            'expense' => ['required', 'integer', 'min:0'],
        ]);

        $finance->update($validated);

        return back()->with('success', 'Data APBDes berhasil diperbarui.');
    }

    public function destroy(Finance $finance): RedirectResponse
    {
        $finance->delete();

        return back()->with('success', 'Data APBDes berhasil dihapus.');
    }

    public function storeJustification(Request $request, Finance $finance): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'integer', 'min:0'],
            'progress_pct' => ['required', 'integer', 'min:0', 'max:100'],
            'photo_url' => ['nullable', 'string', 'max:500'],
            'photo_file' => ['nullable', 'image', 'max:2048'],
            'info' => ['nullable', 'string'],
        ]);

        $photoUrl = $validated['photo_url'] ?? null;
        if ($request->hasFile('photo_file')) {
            $photoUrl = '/storage/'.$request->file('photo_file')->store('justifications', 'public');
        }

        $finance->justifications()->create([
            'title' => $validated['title'],
            'amount' => $validated['amount'],
            'progress_pct' => $validated['progress_pct'],
            'photo_url' => $photoUrl,
            'info' => $validated['info'] ?? null,
        ]);

        return back()->with('success', 'Bukti realisasi APBDes berhasil ditambahkan.');
    }

    public function destroyJustification(Justification $justification): RedirectResponse
    {
        $justification->delete();

        return back()->with('success', 'Bukti realisasi APBDes berhasil dihapus.');
    }
}
