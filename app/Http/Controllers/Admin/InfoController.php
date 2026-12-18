<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Info;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InfoController extends Controller
{
    public function index(): View
    {
        $info = Info::query()->first();

        return view('admin.infos.index', compact('info'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'address' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:50'],
            'whatsapp' => ['required', 'string', 'max:50'],
            'mail' => ['required', 'email', 'max:255'],
            'work_hours_weekday' => ['nullable', 'string', 'max:100'],
            'instagram' => ['nullable', 'string', 'max:255'],
            'facebook' => ['nullable', 'string', 'max:255'],
        ]);

        $info = Info::query()->first() ?? new Info();
        $info->fill([
            'address' => $validated['address'],
            'phone' => $validated['phone'],
            'whatsapp' => $validated['whatsapp'],
            'mail' => $validated['mail'],
            'work_hours' => ['weekday' => $validated['work_hours_weekday'] ?? 'Senin - Jumat: 08.00 - 16.00 WIB'],
            'socials' => array_filter([
                'instagram' => $validated['instagram'] ?? null,
                'facebook' => $validated['facebook'] ?? null,
            ]),
        ])->save();

        return back()->with('success', 'Identitas & kontak desa berhasil diperbarui.');
    }
}
