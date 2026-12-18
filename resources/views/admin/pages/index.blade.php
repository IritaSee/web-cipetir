@extends('layouts.admin')

@section('title', 'Berita & Halaman - Admin Desa Cipetir')
@section('page_title', 'Kelola Berita, Agenda & Laporan Desa')

@section('content')
<div class="bg-white rounded-2xl p-6 border border-gray-200 shadow-sm">
    <h2 class="text-sm font-extrabold mb-4">Tambah Berita / Laporan Baru</h2>
    <form action="{{ route('admin.pages.store') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
        @csrf
        <div>
            <label class="block font-bold mb-1">Judul *</label>
            <input type="text" name="title" required class="w-full px-3 py-2 rounded-lg border border-gray-300">
        </div>
        <div>
            <label class="block font-bold mb-1">Kategori *</label>
            <select name="category" required class="w-full px-3 py-2 rounded-lg border border-gray-300">
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block font-bold mb-1">Tanggal Kegiatan</label>
            <input type="date" name="event_date" class="w-full px-3 py-2 rounded-lg border border-gray-300">
        </div>
        <div>
            <label class="block font-bold mb-1">Lokasi</label>
            <input type="text" name="location" class="w-full px-3 py-2 rounded-lg border border-gray-300">
        </div>
        <div>
            <label class="block font-bold mb-1">Upload Gambar Header</label>
            <input type="file" name="header_image_file" accept="image/*" class="w-full px-3 py-1.5 rounded-lg border border-gray-300">
        </div>
        <div>
            <label class="block font-bold mb-1">Atau URL Gambar</label>
            <input type="text" name="header_image" class="w-full px-3 py-2 rounded-lg border border-gray-300" placeholder="https://...">
        </div>
        <div class="md:col-span-2">
            <label class="block font-bold mb-1">Isi Konten *</label>
            <textarea name="body" rows="3" required class="w-full px-3 py-2 rounded-lg border border-gray-300"></textarea>
        </div>
        <div class="md:col-span-2 flex items-center justify-between">
            <label class="inline-flex items-center gap-2 font-bold">
                <input type="checkbox" name="is_published" value="1" checked> Publikasikan langsung
            </label>
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-cipetir-green text-white font-bold">Simpan Konten</button>
        </div>
    </form>
</div>

<div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
    <table class="w-full text-xs text-left">
        <thead class="bg-gray-50 border-b border-gray-200 uppercase font-bold text-gray-500">
            <tr>
                <th class="px-4 py-3">Judul</th>
                <th class="px-4 py-3">Kategori</th>
                <th class="px-4 py-3">Tanggal</th>
                <th class="px-4 py-3 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @foreach($pages as $page)
            <tr>
                <td class="px-4 py-3 font-bold">{{ $page->title }}</td>
                <td class="px-4 py-3">{{ $page->categoryModel?->name }}</td>
                <td class="px-4 py-3">{{ $page->event_date?->format('d/m/Y') ?? '-' }}</td>
                <td class="px-4 py-3 text-right">
                    <form action="{{ route('admin.pages.destroy', $page) }}" method="POST" onsubmit="return confirm('Hapus konten ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 font-bold hover:underline">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
