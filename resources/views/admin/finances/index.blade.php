@extends('layouts.admin')

@section('title', 'Transparansi APBDes - Admin Desa Cipetir')
@section('page_title', 'Kelola APBDes & Bukti Realisasi')

@section('content')
<div class="bg-white rounded-2xl p-6 border border-gray-200 shadow-sm">
    <h2 class="text-sm font-extrabold mb-4">Tambah Tahun Anggaran APBDes</h2>
    <form action="{{ route('admin.finances.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-5 gap-3 text-xs">
        @csrf
        <input type="number" name="year" placeholder="Tahun (2027)" required class="px-3 py-2 rounded-lg border border-gray-300">
        <input type="text" name="type" placeholder="Jenis (APBDes TA 2027)" required class="px-3 py-2 rounded-lg border border-gray-300">
        <input type="number" name="start_bal" placeholder="Saldo Awal" required class="px-3 py-2 rounded-lg border border-gray-300">
        <input type="number" name="income" placeholder="Pendapatan" required class="px-3 py-2 rounded-lg border border-gray-300">
        <input type="number" name="expense" placeholder="Belanja" required class="px-3 py-2 rounded-lg border border-gray-300">
        <div class="md:col-span-5 text-right">
            <button type="submit" class="px-5 py-2 rounded-xl bg-cipetir-green text-white font-bold">Tambah APBDes</button>
        </div>
    </form>
</div>

@foreach($finances as $finance)
<div class="bg-white rounded-2xl p-6 border border-gray-200 shadow-sm space-y-4">
    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-gray-100 pb-3">
        <div>
            <h3 class="text-base font-extrabold">Tahun {{ $finance->year }} — {{ $finance->type }}</h3>
            <p class="text-xs text-gray-500">Pendapatan: Rp {{ number_format($finance->income, 0, ',', '.') }} | Belanja: Rp {{ number_format($finance->expense, 0, ',', '.') }}</p>
        </div>
        <form action="{{ route('admin.finances.destroy', $finance) }}" method="POST" onsubmit="return confirm('Hapus APBDes tahun {{ $finance->year }}?')">
            @csrf @method('DELETE')
            <button class="text-xs text-red-600 font-bold hover:underline">Hapus Tahun</button>
        </form>
    </div>

    <form action="{{ route('admin.finances.justifications.store', $finance) }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-4 gap-3 text-xs bg-gray-50 p-4 rounded-xl">
        @csrf
        <input type="text" name="title" placeholder="Nama kegiatan realisasi *" required class="px-3 py-2 rounded-lg border border-gray-300 md:col-span-2">
        <input type="number" name="amount" placeholder="Anggaran (Rp) *" required class="px-3 py-2 rounded-lg border border-gray-300">
        <input type="number" name="progress_pct" placeholder="Progres (%)" min="0" max="100" value="100" required class="px-3 py-2 rounded-lg border border-gray-300">
        <input type="file" name="photo_file" accept="image/*" class="px-3 py-1.5 rounded-lg border border-gray-300">
        <input type="text" name="info" placeholder="Keterangan singkat" class="px-3 py-2 rounded-lg border border-gray-300 md:col-span-2">
        <button type="submit" class="px-4 py-2 rounded-lg bg-cipetir-dark text-white font-bold">Tambah Bukti Fisik</button>
    </form>

    <div class="space-y-2 text-xs">
        @foreach($finance->justifications as $item)
        <div class="flex items-center justify-between p-3 rounded-lg border border-gray-100">
            <div>
                <p class="font-bold">{{ $item->title }} ({{ $item->progress_pct }}%)</p>
                <p class="text-gray-500">Rp {{ number_format($item->amount, 0, ',', '.') }}</p>
            </div>
            <form action="{{ route('admin.justifications.destroy', $item) }}" method="POST">
                @csrf @method('DELETE')
                <button class="text-red-600 font-bold hover:underline">Hapus</button>
            </form>
        </div>
        @endforeach
    </div>
</div>
@endforeach
@endsection
