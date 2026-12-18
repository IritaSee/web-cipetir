<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use App\Models\Finance;
use App\Models\Gallery;
use App\Models\Page;
use App\Models\Potential;
use App\Models\Service;
use App\Models\Stat;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $summary = [
            'pages' => Page::query()->count(),
            'services' => Service::query()->count(),
            'potentials' => Potential::query()->count(),
            'galleries' => Gallery::query()->count(),
            'complaints_pending' => Complaint::query()->where('status', 'Menunggu Verifikasi')->count(),
            'complaints_total' => Complaint::query()->count(),
            'finances' => Finance::query()->count(),
            'stats' => Stat::query()->count(),
        ];

        return view('admin.dashboard', compact('summary'));
    }
}
