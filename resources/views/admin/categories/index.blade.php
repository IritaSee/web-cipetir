@extends('layouts.admin')

@section('title', 'Kategori Konten - Superadmin')
@section('page_title', 'Kelola Kategori Konten')

@section('content')
<div class="bg-white rounded-2xl p-6 border border-gray-200 shadow-sm">
    <form action="{{ route('admin.categories.store') }}" method="POST" class="flex gap-3 text-xs">
        @csrf
        <input type="text" name="name" placeholder="Nama kategori baru *" required class="flex-1 px-3 py-2 rounded-lg border border-gray-300">
        <button type="submit" class="px-5 py-2 rounded-xl bg-cipetir-green text-white font-bold">Tambah Kategori</button>
    </form>
</div>

<div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
    <table class="w-full text-xs text-left">
        <thead class="bg-gray-50 border-b border-gray-200 uppercase font-bold text-gray-500">
            <tr>
                <th class="px-4 py-3">Nama</th>
                <th class="px-4 py-3">Jumlah Konten</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @foreach($categories as $category)
            <tr>
                <td class="px-4 py-3 font-bold">{{ $category->name }}</td>
                <td class="px-4 py-3">{{ $category->pages_count }}</td>
                <td class="px-4 py-3">{{ $category->is_mandatory ? 'Wajib' : 'Opsional' }}</td>
                <td class="px-4 py-3 text-right">
                    @if(!$category->is_mandatory)
                    <form action="{{ route('admin.categories.destroy', $category) }}" method="POST">
                        @csrf @method('DELETE')
                        <button class="text-red-600 font-bold hover:underline">Hapus</button>
                    </form>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
