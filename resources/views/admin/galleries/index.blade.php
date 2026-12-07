@extends('layouts.admin')

@section('title', 'Galeri Kegiatan - Admin Desa Cipetir')
@section('page_title', 'Kelola Galeri & Dokumentasi')

@section('content')
<div class="bg-white rounded-2xl p-6 border border-gray-200 shadow-sm">
    <h2 class="text-sm font-extrabold mb-4">Tambah Foto Galeri</h2>
    <form action="{{ route('admin.galleries.store') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
        @csrf
        <input type="text" name="title" placeholder="Judul Foto *" required class="px-3 py-2 rounded-lg border border-gray-300">
        <input type="text" name="album_category" placeholder="Kategori Album (mis. Pembangunan) *" required class="px-3 py-2 rounded-lg border border-gray-300">
        <input type="file" name="media_file" accept="image/*" class="px-3 py-1.5 rounded-lg border border-gray-300">
        <input type="text" name="media_url" placeholder="Atau URL Foto" class="px-3 py-2 rounded-lg border border-gray-300">
        <textarea name="caption" rows="2" placeholder="Keterangan singkat" class="px-3 py-2 rounded-lg border border-gray-300 md:col-span-2"></textarea>
        <div class="md:col-span-2 text-right">
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-cipetir-green text-white font-bold">Simpan Galeri</button>
        </div>
    </form>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
    @foreach($galleries as $item)
    <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden shadow-sm">
        <img src="{{ $item->media_url }}" alt="{{ $item->title }}" class="w-full h-40 object-cover">
        <div class="p-4 text-xs space-y-1">
            <span class="font-bold text-cipetir-emerald">{{ $item->album_category }}</span>
            <p class="font-extrabold text-sm">{{ $item->title }}</p>
            <form action="{{ route('admin.galleries.destroy', $item) }}" method="POST" class="pt-2" onsubmit="return confirm('Hapus foto ini?')">
                @csrf @method('DELETE')
                <button class="text-red-600 font-bold hover:underline">Hapus</button>
            </form>
        </div>
    </div>
    @endforeach
</div>
@endsection
