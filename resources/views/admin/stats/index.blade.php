@extends('layouts.admin')

@section('title', 'Statistik & Sensus - Admin Desa Cipetir')
@section('page_title', 'Kelola Data Sensus Penduduk')

@section('content')
<div class="bg-white rounded-2xl p-6 border border-gray-200 shadow-sm">
    <h2 class="text-sm font-extrabold mb-4">Tambah Data Sensus Bulanan</h2>
    <form action="{{ route('admin.stats.store') }}" method="POST" class="grid grid-cols-2 md:grid-cols-4 gap-3 text-xs">
        @csrf
        <input type="number" name="year" value="{{ date('Y') }}" placeholder="Tahun *" required class="px-3 py-2 rounded-lg border border-gray-300">
        <select name="month" required class="px-3 py-2 rounded-lg border border-gray-300">
            @foreach(['1' => 'Januari', '2' => 'Februari', '3' => 'Maret', '4' => 'April', '5' => 'Mei', '6' => 'Juni', '7' => 'Juli', '8' => 'Agustus', '9' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'] as $mNum => $mName)
                <option value="{{ $mNum }}" {{ (int) date('n') === (int) $mNum ? 'selected' : '' }}>{{ $mName }}</option>
            @endforeach
        </select>
        <input type="number" name="total_population" placeholder="Total Jiwa *" required class="px-3 py-2 rounded-lg border border-gray-300">
        <input type="number" name="total_kk" placeholder="Total KK *" required class="px-3 py-2 rounded-lg border border-gray-300">
        <input type="number" name="male_population" placeholder="Laki-laki *" required class="px-3 py-2 rounded-lg border border-gray-300">
        <input type="number" name="female_population" placeholder="Perempuan *" required class="px-3 py-2 rounded-lg border border-gray-300">
        <input type="number" name="total_dusun" value="4" placeholder="Dusun *" required class="px-3 py-2 rounded-lg border border-gray-300">
        <input type="number" name="total_rt" value="16" placeholder="RT *" required class="px-3 py-2 rounded-lg border border-gray-300">
        <input type="number" name="age_0_5" placeholder="0-5 Tahun *" required class="px-3 py-2 rounded-lg border border-gray-300">
        <input type="number" name="age_6_12" placeholder="6-12 Tahun *" required class="px-3 py-2 rounded-lg border border-gray-300">
        <input type="number" name="age_13_17" placeholder="13-17 Tahun *" required class="px-3 py-2 rounded-lg border border-gray-300">
        <input type="number" name="age_18_58" placeholder="18-58 Tahun *" required class="px-3 py-2 rounded-lg border border-gray-300">
        <input type="number" name="age_59_plus" placeholder=">59 Tahun *" required class="px-3 py-2 rounded-lg border border-gray-300">
        <div class="col-span-2 md:col-span-4 text-right">
            <button type="submit" class="px-5 py-2 rounded-xl bg-cipetir-green text-white font-bold">Simpan Data Sensus</button>
        </div>
    </form>
</div>

<div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
    <table class="w-full text-xs text-left">
        <thead class="bg-gray-50 border-b border-gray-200 uppercase font-bold text-gray-500">
            <tr>
                <th class="px-4 py-3">Periode</th>
                <th class="px-4 py-3">Total Jiwa</th>
                <th class="px-4 py-3">KK</th>
                <th class="px-4 py-3">L / P</th>
                <th class="px-4 py-3 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @foreach($stats as $stat)
            <tr>
                <td class="px-4 py-3 font-extrabold">{{ \Carbon\Carbon::create()->month($stat->month ?? 1)->translatedFormat('F') }} {{ $stat->year }}</td>
                <td class="px-4 py-3">{{ number_format($stat->total_population, 0, ',', '.') }}</td>
                <td class="px-4 py-3">{{ number_format($stat->total_kk, 0, ',', '.') }}</td>
                <td class="px-4 py-3">{{ number_format($stat->male_population, 0, ',', '.') }} / {{ number_format($stat->female_population, 0, ',', '.') }}</td>
                <td class="px-4 py-3 text-right">
                    <form action="{{ route('admin.stats.destroy', $stat) }}" method="POST" onsubmit="return confirm('Hapus data sensus {{ $stat->year }}?')">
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
