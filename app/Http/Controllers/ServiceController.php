<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ServiceController extends Controller
{
    public function index(): View
    {
        $services = Service::query()
            ->orderBy('id')
            ->get()
            ->map(fn (Service $service): array => [
                'id' => $service->id,
                'name' => $service->name,
                'slug' => $service->slug,
                'description' => $service->description,
                'requirements' => $service->requirements ?? [],
                'procedure' => $service->procedure ?? [],
                'processing_time' => $service->processing_time,
                'fee' => $service->fee,
                'form_file_url' => $service->form_file_url ? route('services.download', $service) : null,
            ])
            ->all();

        return view('services.index', compact('services'));
    }

    public function download(Service $service): StreamedResponse|RedirectResponse
    {
        if (! $service->form_file_url) {
            return back()->with('error', 'Formulir untuk layanan ini belum tersedia.');
        }

        if (str_starts_with($service->form_file_url, 'http')) {
            return redirect()->away($service->form_file_url);
        }

        $path = ltrim(str_replace('/storage/', '', $service->form_file_url), '/');
        if (! Storage::disk('public')->exists($path)) {
            abort(404, 'File formulir tidak ditemukan.');
        }

        return Storage::disk('public')->download($path);
    }
}
