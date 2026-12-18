@extends('layouts.admin')

@section('title', 'Layanan Surat - Admin Desa Cipetir')
@section('page_title', 'Kelola Layanan Administrasi Surat')

@section('content')
<div class="bg-white rounded-2xl p-6 border border-gray-200 shadow-sm">
    <h2 class="text-sm font-extrabold mb-4">Tambah Layanan Surat Baru</h2>
    <form action="{{ route('admin.services.store') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
        @csrf
        <input type="text" name="name" placeholder="Nama Layanan *" required class="px-3 py-2 rounded-lg border border-gray-300">
        <div class="grid grid-cols-2 gap-2">
            <input type="text" name="processing_time" placeholder="Estimasi (1 Hari Kerja)" required class="px-3 py-2 rounded-lg border border-gray-300">
            <input type="text" name="fee" placeholder="Biaya (Gratis)" required class="px-3 py-2 rounded-lg border border-gray-300">
        </div>
        <textarea name="description" rows="2" placeholder="Deskripsi singkat *" required class="px-3 py-2 rounded-lg border border-gray-300 md:col-span-2"></textarea>
        <textarea name="requirements_text" rows="3" placeholder="Persyaratan (1 baris per syarat) *" required class="px-3 py-2 rounded-lg border border-gray-300"></textarea>
        <textarea name="procedure_text" rows="3" placeholder="Prosedur (1 baris per langkah) *" required class="px-3 py-2 rounded-lg border border-gray-300"></textarea>
        <input type="file" name="form_file" accept=".pdf,.doc,.docx" class="px-3 py-1.5 rounded-lg border border-gray-300">
        <div class="text-right">
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-cipetir-green text-white font-bold">Tambah Layanan</button>
        </div>
    </form>
</div>

<div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
    <table class="w-full text-xs text-left">
        <thead class="bg-gray-50 border-b border-gray-200 uppercase font-bold text-gray-500">
            <tr>
                <th class="px-4 py-3">Nama Layanan</th>
                <th class="px-4 py-3">Estimasi</th>
                <th class="px-4 py-3">Biaya</th>
                <th class="px-4 py-3 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @foreach($services as $service)
            <tr>
                <td class="px-4 py-3 font-bold">{{ $service->name }}</td>
                <td class="px-4 py-3">{{ $service->processing_time }}</td>
                <td class="px-4 py-3">{{ $service->fee }}</td>
                <td class="px-4 py-3 text-right">
                    <form action="{{ route('admin.services.destroy', $service) }}" method="POST" onsubmit="return confirm('Hapus layanan ini?')">
                        @csrf @method('DELETE')
                        <button class="text-red-600 font-bold hover:underline">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
