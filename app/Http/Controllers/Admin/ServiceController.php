<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(): View
    {
        $services = Service::query()->orderBy('id')->get();

        return view('admin.services.index', compact('services'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'requirements_text' => ['required', 'string'],
            'procedure_text' => ['required', 'string'],
            'processing_time' => ['required', 'string', 'max:100'],
            'fee' => ['required', 'string', 'max:100'],
            'form_file' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:4096'],
        ]);

        $formFileUrl = null;
        if ($request->hasFile('form_file')) {
            $formFileUrl = '/storage/'.$request->file('form_file')->store('forms', 'public');
        }

        Service::query()->create([
            'name' => $validated['name'],
            'slug' => Str::substr(Str::slug($validated['name']), 0, 250).'-'.Str::random(4),
            'description' => $validated['description'],
            'requirements' => $this->splitLines($validated['requirements_text']),
            'procedure' => $this->splitLines($validated['procedure_text']),
            'processing_time' => $validated['processing_time'],
            'fee' => $validated['fee'],
            'form_file_url' => $formFileUrl,
        ]);

        return back()->with('success', 'Layanan administrasi berhasil ditambahkan.');
    }

    public function update(Request $request, Service $service): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'requirements_text' => ['required', 'string'],
            'procedure_text' => ['required', 'string'],
            'processing_time' => ['required', 'string', 'max:100'],
            'fee' => ['required', 'string', 'max:100'],
            'form_file' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:4096'],
        ]);

        $formFileUrl = $service->form_file_url;
        if ($request->hasFile('form_file')) {
            $formFileUrl = '/storage/'.$request->file('form_file')->store('forms', 'public');
        }

        $service->update([
            'name' => $validated['name'],
            'description' => $validated['description'],
            'requirements' => $this->splitLines($validated['requirements_text']),
            'procedure' => $this->splitLines($validated['procedure_text']),
            'processing_time' => $validated['processing_time'],
            'fee' => $validated['fee'],
            'form_file_url' => $formFileUrl,
        ]);

        return back()->with('success', 'Layanan administrasi berhasil diperbarui.');
    }

    public function destroy(Service $service): RedirectResponse
    {
        $service->delete();

        return back()->with('success', 'Layanan administrasi berhasil dihapus.');
    }

    /**
     * @return list<string>
     */
    private function splitLines(string $text): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $text))));
    }
}
