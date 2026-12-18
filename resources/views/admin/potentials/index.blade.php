@extends('layouts.admin')

@section('title', 'Lapak & Potensi - Admin Desa Cipetir')
@section('page_title', 'Kelola Lapak & Potensi Desa')

@section('content')
<div class="bg-white rounded-2xl p-6 border border-gray-200 shadow-sm">
    <h2 class="text-sm font-extrabold mb-4">Tambah Potensi / Produk Lapak</h2>
    <form action="{{ route('admin.potentials.store') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
        @csrf
        <input type="text" name="title" placeholder="Judul Produk / Potensi *" required class="px-3 py-2 rounded-lg border border-gray-300">
        <select name="sector" required class="px-3 py-2 rounded-lg border border-gray-300">
            <option value="UMKM">UMKM</option>
            <option value="Pertanian">Pertanian</option>
            <option value="Wisata">Wisata</option>
            <option value="Peternakan">Peternakan</option>
        </select>
        <input type="text" name="price_label" placeholder="Harga (Rp 25.000 / Kemasan)" class="px-3 py-2 rounded-lg border border-gray-300">
        <input type="text" name="owner_or_manager" placeholder="Pengelola / UMKM *" required class="px-3 py-2 rounded-lg border border-gray-300">
        <input type="text" name="contact_phone" placeholder="No. WhatsApp (62812...) *" required class="px-3 py-2 rounded-lg border border-gray-300">
        <input type="text" name="location_address" placeholder="Alamat / Lokasi *" required class="px-3 py-2 rounded-lg border border-gray-300">
        <input type="file" name="thumbnail_file" accept="image/*" class="px-3 py-1.5 rounded-lg border border-gray-300">
        <input type="text" name="thumbnail_url" placeholder="Atau URL Foto" class="px-3 py-2 rounded-lg border border-gray-300">
        <textarea name="description" rows="2" placeholder="Deskripsi *" required class="px-3 py-2 rounded-lg border border-gray-300 md:col-span-2"></textarea>
        <div class="md:col-span-2 flex items-center justify-between">
            <label class="inline-flex items-center gap-2 font-bold">
                <input type="checkbox" name="is_featured" value="1"> Tampilkan di Unggulan Beranda
            </label>
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-cipetir-green text-white font-bold">Simpan Produk</button>
        </div>
    </form>
</div>

<div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
    <table class="w-full text-xs text-left">
        <thead class="bg-gray-50 border-b border-gray-200 uppercase font-bold text-gray-500">
            <tr>
                <th class="px-4 py-3">Judul</th>
                <th class="px-4 py-3">Sektor</th>
                <th class="px-4 py-3">Pengelola</th>
                <th class="px-4 py-3 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @foreach($potentials as $item)
            <tr>
                <td class="px-4 py-3 font-bold">{{ $item->title }}</td>
                <td class="px-4 py-3">{{ $item->sector }}</td>
                <td class="px-4 py-3">{{ $item->owner_or_manager }}</td>
                <td class="px-4 py-3 text-right">
                    <form action="{{ route('admin.potentials.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus item ini?')">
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
