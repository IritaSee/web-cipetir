<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ComplaintController extends Controller
{
    public function index(): View
    {
        $complaints = Complaint::query()->with('handler')->latest('id')->get();

        return view('admin.complaints.index', compact('complaints'));
    }

    public function update(Request $request, Complaint $complaint): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:Menunggu Verifikasi,Diproses,Selesai,Ditolak'],
            'admin_response' => ['nullable', 'string'],
        ]);

        $complaint->update([
            'status' => $validated['status'],
            'admin_response' => $validated['admin_response'] ?? null,
            'handled_by' => $request->user()->id,
        ]);

        return back()->with('success', "Tanggapan untuk tiket {$complaint->ticket_code} berhasil disimpan.");
    }
}
