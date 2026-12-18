<?php

namespace App\Http\Controllers;

use App\Models\Finance;
use App\Models\Stat;
use Illuminate\View\View;

class TransparencyController extends Controller
{
    public function apbdes(): View
    {
        $finances = Finance::query()
            ->with('justifications')
            ->orderByDesc('year')
            ->get()
            ->mapWithKeys(fn (Finance $finance): array => [
                (string) $finance->year => [
                    'year' => $finance->year,
                    'type' => $finance->type,
                    'start_bal' => $finance->start_bal,
                    'income' => $finance->income,
                    'expense' => $finance->expense,
                    'justifications' => $finance->justifications->map(fn ($j): array => [
                        'id' => $j->id,
                        'title' => $j->title,
                        'amount' => $j->amount,
                        'progress_pct' => $j->progress_pct,
                        'photo_url' => $j->photo_url,
                        'info' => $j->info,
                    ])->all(),
                ],
            ])
            ->all();

        return view('transparency.apbdes', compact('finances'));
    }

    public function stats(): View
    {
        $statsData = Stat::query()
            ->orderByDesc('year')
            ->orderByDesc('month')
            ->get()
            ->mapWithKeys(function (Stat $stat): array {
                $month = $stat->month ?: 1;
                $periodKey = sprintf('%d-%02d', $stat->year, $month);
                $periodLabel = \Carbon\Carbon::create()->month($month)->translatedFormat('F').' '.$stat->year;

                return [
                    $periodKey => [
                        'year' => $stat->year,
                        'month' => $month,
                        'period_label' => $periodLabel,
                        'total_population' => $stat->total_population,
                        'total_kk' => $stat->total_kk,
                        'male_population' => $stat->male_population,
                        'female_population' => $stat->female_population,
                        'total_dusun' => $stat->total_dusun,
                        'total_rt' => $stat->total_rt,
                        'ages' => [
                            ['label' => '0 - 5 Tahun (Bayi dan Balita)', 'short' => 'Bayi & Balita (0-5)', 'count' => $stat->age_0_5, 'color' => '#06B6D4', 'icon' => asset('images/stats/bayi-balita.png')],
                            ['label' => '6 - 12 Tahun (Anak-Anak)', 'short' => 'Anak-Anak (6-12)', 'count' => $stat->age_6_12, 'color' => '#10B981', 'icon' => asset('images/stats/anak-anak.png')],
                            ['label' => '13 - 17 Tahun (Remaja)', 'short' => 'Remaja (13-17)', 'count' => $stat->age_13_17, 'color' => '#F59E0B', 'icon' => asset('images/stats/remaja.png')],
                            ['label' => '18 - 58 Tahun (Dewasa)', 'short' => 'Dewasa (18-58)', 'count' => $stat->age_18_58, 'color' => '#064E3B', 'icon' => asset('images/stats/dewasa.png')],
                            ['label' => '> 59 Tahun (Lansia)', 'short' => 'Lansia (>59)', 'count' => $stat->age_59_plus, 'color' => '#6366F1', 'icon' => asset('images/stats/lansia.png')],
                        ],
                    ],
                ];
            })
            ->all();

        $defaultPeriod = array_key_first($statsData) ?? '';

        return view('transparency.stats', compact('statsData', 'defaultPeriod'));
    }
}
