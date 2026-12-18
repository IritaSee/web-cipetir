@extends('layouts.admin')

@section('title', 'Struktur & Lembaga - Superadmin')
@section('page_title', 'Kelola Struktur Aparatur & Lembaga Desa')

@section('content')
<div class="bg-white rounded-2xl p-6 border border-gray-200 shadow-sm">
    <h2 class="text-sm font-extrabold mb-4">Tambah Aparatur Pemerintah Desa</h2>
    <form action="{{ route('admin.structures.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-3 text-xs">
        @csrf
        <input type="text" name="name" placeholder="Nama Lengkap *" required class="px-3 py-2 rounded-lg border border-gray-300">
        <input type="text" name="title" placeholder="Jabatan *" required class="px-3 py-2 rounded-lg border border-gray-300">
        <input type="text" name="group" placeholder="Kelompok (Kepala Urusan / Seksi / Kewilayahan) *" required class="px-3 py-2 rounded-lg border border-gray-300">
        <input type="text" name="period" placeholder="Periode (opsional)" class="px-3 py-2 rounded-lg border border-gray-300">
        <textarea name="tugas" rows="2" placeholder="Tugas Pokok" class="px-3 py-2 rounded-lg border border-gray-300 md:col-span-2"></textarea>
        <div class="md:col-span-2 text-right">
            <button type="submit" class="px-5 py-2 rounded-xl bg-cipetir-green text-white font-bold">Tambah Aparatur</button>
        </div>
    </form>
</div>

<div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
    <table class="w-full text-xs text-left">
        <thead class="bg-gray-50 border-b border-gray-200 uppercase font-bold text-gray-500">
            <tr>
                <th class="px-4 py-3">Nama</th>
                <th class="px-4 py-3">Jabatan</th>
                <th class="px-4 py-3">Kelompok</th>
                <th class="px-4 py-3 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @foreach($structures as $structure)
            <tr>
                <td class="px-4 py-3 font-bold">{{ $structure->name }}</td>
                <td class="px-4 py-3">{{ $structure->title }}</td>
                <td class="px-4 py-3">{{ $structure->group }}</td>
                <td class="px-4 py-3 text-right">
                    <form action="{{ route('admin.structures.destroy', $structure) }}" method="POST">
                        @csrf @method('DELETE')
                        <button class="text-red-600 font-bold hover:underline">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

@foreach($institutions as $inst)
<div class="bg-white rounded-2xl p-6 border border-gray-200 shadow-sm text-xs space-y-3">
    <h3 class="text-sm font-extrabold">{{ $inst->institution_name }} ({{ $inst->institution_type }})</h3>
    <form action="{{ route('admin.institutions.members.store', $inst) }}" method="POST" class="flex flex-wrap gap-2">
        @csrf
        <input type="text" name="name" placeholder="Nama Pengurus *" required class="flex-1 px-3 py-2 rounded-lg border border-gray-300">
        <input type="text" name="title" placeholder="Jabatan *" required class="flex-1 px-3 py-2 rounded-lg border border-gray-300">
        <button type="submit" class="px-4 py-2 rounded-lg bg-cipetir-dark text-white font-bold">Tambah Pengurus</button>
    </form>
    <div class="divide-y divide-gray-100">
        @foreach($inst->members as $member)
        <div class="py-2 flex items-center justify-between">
            <span><strong>{{ $member->name }}</strong> — {{ $member->title }}</span>
            <form action="{{ route('admin.institutions.members.destroy', $member) }}" method="POST">
                @csrf @method('DELETE')
                <button class="text-red-600 font-bold hover:underline">Hapus</button>
            </form>
        </div>
        @endforeach
    </div>
</div>
@endforeach
@endsection
