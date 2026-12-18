<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Stat;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StatController extends Controller
{
    public function index(): View
    {
        $stats = Stat::query()
            ->orderByDesc('year')
            ->orderByDesc('month')
            ->get();

        return view('admin.stats.index', compact('stats'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'year' => ['required', 'integer', 'min:2000', 'max:2100'],
            'month' => [
                'required',
                'integer',
                'min:1',
                'max:12',
                Rule::unique('stats')->where(fn ($query) => $query->where('year', $request->integer('year'))),
            ],
            'total_population' => ['required', 'integer', 'min:0'],
            'total_kk' => ['required', 'integer', 'min:0'],
            'male_population' => ['required', 'integer', 'min:0'],
            'female_population' => ['required', 'integer', 'min:0'],
            'total_dusun' => ['required', 'integer', 'min:1'],
            'total_rt' => ['required', 'integer', 'min:1'],
            'age_0_5' => ['required', 'integer', 'min:0'],
            'age_6_12' => ['required', 'integer', 'min:0'],
            'age_13_17' => ['required', 'integer', 'min:0'],
            'age_18_58' => ['required', 'integer', 'min:0'],
            'age_59_plus' => ['required', 'integer', 'min:0'],
        ]);

        Stat::query()->create($validated);

        return back()->with('success', 'Data sensus penduduk berhasil ditambahkan.');
    }

    public function update(Request $request, Stat $stat): RedirectResponse
    {
        $validated = $request->validate([
            'year' => ['required', 'integer', 'min:2000', 'max:2100'],
            'month' => [
                'required',
                'integer',
                'min:1',
                'max:12',
                Rule::unique('stats')
                    ->ignore($stat->id)
                    ->where(fn ($query) => $query->where('year', $request->integer('year'))),
            ],
            'total_population' => ['required', 'integer', 'min:0'],
            'total_kk' => ['required', 'integer', 'min:0'],
            'male_population' => ['required', 'integer', 'min:0'],
            'female_population' => ['required', 'integer', 'min:0'],
            'total_dusun' => ['required', 'integer', 'min:1'],
            'total_rt' => ['required', 'integer', 'min:1'],
            'age_0_5' => ['required', 'integer', 'min:0'],
            'age_6_12' => ['required', 'integer', 'min:0'],
            'age_13_17' => ['required', 'integer', 'min:0'],
            'age_18_58' => ['required', 'integer', 'min:0'],
            'age_59_plus' => ['required', 'integer', 'min:0'],
        ]);

        $stat->update($validated);

        return back()->with('success', 'Data sensus penduduk berhasil diperbarui.');
    }

    public function destroy(Stat $stat): RedirectResponse
    {
        $stat->delete();

        return back()->with('success', 'Data sensus penduduk berhasil dihapus.');
    }
}
