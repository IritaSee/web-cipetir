@extends('layouts.app')

@section('title', 'Statistik & Sensus Penduduk - Desa Cipetir Kab. Sukabumi')

@section('content')
@php
    $statsData = [
        '2026' => [
            'year' => 2026,
            'total_population' => 6420,
            'total_kk' => 1985,
            'male_population' => 3250,
            'female_population' => 3170,
            'ages' => [
                ['label' => 'Usia 0 - 5 Tahun (Balita)', 'count' => 540],
                ['label' => 'Usia 6 - 12 Tahun (Anak / SD)', 'count' => 780],
                ['label' => 'Usia 13 - 17 Tahun (Remaja)', 'count' => 690],
                ['label' => 'Usia 18 - 25 Tahun (Pemuda)', 'count' => 920],
                ['label' => 'Usia 26 - 40 Tahun (Produktif Awal)', 'count' => 1540],
                ['label' => 'Usia 41 - 54 Tahun (Produktif Akhir)', 'count' => 1130],
                ['label' => 'Usia 55+ Tahun (Lansia)', 'count' => 820],
            ]
        ],
        '2025' => [
            'year' => 2025,
            'total_population' => 6295,
            'total_kk' => 1940,
            'male_population' => 3185,
            'female_population' => 3110,
            'ages' => [
                ['label' => 'Usia 0 - 5 Tahun (Balita)', 'count' => 525],
                ['label' => 'Usia 6 - 12 Tahun (Anak / SD)', 'count' => 770],
                ['label' => 'Usia 13 - 17 Tahun (Remaja)', 'count' => 680],
                ['label' => 'Usia 18 - 25 Tahun (Pemuda)', 'count' => 905],
                ['label' => 'Usia 26 - 40 Tahun (Produktif Awal)', 'count' => 1510],
                ['label' => 'Usia 41 - 54 Tahun (Produktif Akhir)', 'count' => 1105],
                ['label' => 'Usia 55+ Tahun (Lansia)', 'count' => 800],
            ]
        ]
    ];
@endphp

<div x-data="{
    selectedYear: '2026',
    statsData: @js($statsData),
    get current() {
        return this.statsData[this.selectedYear];
    },
    get malePct() {
        return ((this.current.male_population / this.current.total_population) * 100).toFixed(1);
    },
    get femalePct() {
        return ((this.current.female_population / this.current.total_population) * 100).toFixed(1);
    },
    get maxAgeCount() {
        return Math.max(...this.current.ages.map(a => a.count));
    },
    formatNumber(num) {
        return new Intl.NumberFormat('id-ID').format(num);
    }
}">
    <!-- Header Banner -->
    <section class="bg-gradient-to-br from-cipetir-dark via-cipetir-green to-cipetir-dark text-white py-12 border-b-4 border-cipetir-gold">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row md:items-end justify-between gap-6">
            <div>
                <div class="flex items-center gap-2 text-xs text-emerald-200 mb-3">
                    <a href="{{ route('home') }}" class="hover:text-cipetir-gold">Beranda</a>
                    <span>/</span>
                    <span class="text-cipetir-goldLight font-bold">Sensus & Statistik</span>
                </div>
                <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight">Statistik & Sensus Penduduk</h1>
                <p class="text-sm sm:text-base text-emerald-100 max-w-2xl mt-2">
                    Rekapitulasi data jumlah penduduk, kepala keluarga, rasio jenis kelamin, dan struktur kelompok usia masyarakat Desa Cipetir.
                </p>
            </div>

            <!-- Pilihan Tahun -->
            <div class="flex items-center gap-1.5 bg-cipetir-dark/70 p-1.5 rounded-xl border border-gray-700 self-start">
                <template x-for="year in Object.keys(statsData).reverse()" :key="year">
                    <button 
                        @click="selectedYear = year"
                        :class="selectedYear === year ? 'bg-cipetir-gold text-cipetir-dark font-extrabold' : 'text-gray-300 hover:text-white font-semibold'"
                        class="px-4 py-2 rounded-lg text-xs sm:text-sm transition"
                        x-text="'Tahun ' + year"
                    ></button>
                </template>
            </div>
        </div>
    </section>

    <!-- 6 Kartu Ringkasan Populasi (Selaras dengan Beranda) -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-6 relative z-10">
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
            <div class="bg-white dark:bg-gray-800 p-4 rounded-2xl border border-gray-200 dark:border-gray-700 text-center shadow-md">
                <p class="text-2xl font-black text-cipetir-green dark:text-cipetir-gold" x-text="formatNumber(current.male_population)"></p>
                <span class="text-xs font-bold text-gray-500">Laki-laki</span>
            </div>
            <div class="bg-white dark:bg-gray-800 p-4 rounded-2xl border border-gray-200 dark:border-gray-700 text-center shadow-md">
                <p class="text-2xl font-black text-amber-600" x-text="formatNumber(current.female_population)"></p>
                <span class="text-xs font-bold text-gray-500">Perempuan</span>
            </div>
            <div class="bg-cipetir-dark text-white p-4 rounded-2xl border-2 border-cipetir-gold text-center shadow-md">
                <p class="text-2xl font-black text-cipetir-gold" x-text="formatNumber(current.total_population)"></p>
                <span class="text-xs font-bold text-gray-300">Total Jiwa</span>
            </div>
            <div class="bg-white dark:bg-gray-800 p-4 rounded-2xl border border-gray-200 dark:border-gray-700 text-center shadow-md">
                <p class="text-2xl font-black text-cipetir-dark dark:text-white" x-text="formatNumber(current.total_kk)"></p>
                <span class="text-xs font-bold text-gray-500">Kepala Keluarga</span>
            </div>
            <div class="bg-white dark:bg-gray-800 p-4 rounded-2xl border border-gray-200 dark:border-gray-700 text-center shadow-md">
                <p class="text-2xl font-black text-cipetir-dark dark:text-white">4</p>
                <span class="text-xs font-bold text-gray-500">Kedusunan</span>
            </div>
            <div class="bg-white dark:bg-gray-800 p-4 rounded-2xl border border-gray-200 dark:border-gray-700 text-center shadow-md">
                <p class="text-2xl font-black text-cipetir-emerald">16</p>
                <span class="text-xs font-bold text-gray-500">Rukun Tetangga</span>
            </div>
        </div>
    </section>

    <!-- Rasio Gender & Distribusi Kelompok Usia -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-8">
        <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 sm:p-8 border border-gray-200 dark:border-gray-700 shadow-sm">
            <h2 class="text-lg font-extrabold text-cipetir-dark dark:text-white mb-1">Komposisi Berdasarkan Jenis Kelamin</h2>
            <p class="text-xs text-gray-500 mb-5">Perbandingan populasi laki-laki dan perempuan Desa Cipetir.</p>

            <div class="w-full h-9 rounded-xl overflow-hidden flex font-extrabold text-xs shadow-inner">
                <div 
                    class="bg-cipetir-green text-white flex items-center justify-center transition-all duration-500"
                    :style="'width: ' + malePct + '%'"
                    x-text="'Laki-laki (' + malePct + '%)'"
                ></div>
                <div 
                    class="bg-cipetir-gold text-cipetir-dark flex items-center justify-center transition-all duration-500"
                    :style="'width: ' + femalePct + '%'"
                    x-text="'Perempuan (' + femalePct + '%)'"
                ></div>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 sm:p-8 border border-gray-200 dark:border-gray-700 shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-6 pb-4 border-b border-gray-100 dark:border-gray-700">
                <div>
                    <h2 class="text-lg font-extrabold text-cipetir-dark dark:text-white">Distribusi Kelompok Usia</h2>
                    <p class="text-xs text-gray-500">Pemetaan demografi balita, pelajar, usia produktif, dan lansia.</p>
                </div>
                <span class="text-xs font-extrabold text-cipetir-emerald dark:text-cipetir-gold" x-text="'Total: ' + formatNumber(current.total_population) + ' Jiwa'"></span>
            </div>

            <div class="space-y-5">
                <template x-for="(age, index) in current.ages" :key="index">
                    <div>
                        <div class="flex justify-between text-xs sm:text-sm font-bold mb-1.5">
                            <span class="text-cipetir-dark dark:text-gray-200" x-text="age.label"></span>
                            <span>
                                <strong class="text-cipetir-green dark:text-cipetir-gold" x-text="formatNumber(age.count) + ' Jiwa'"></strong>
                                <span class="text-xs text-gray-400" x-text="' (' + ((age.count / current.total_population) * 100).toFixed(1) + '%)'"></span>
                            </span>
                        </div>
                        <div class="w-full bg-gray-100 dark:bg-gray-700 rounded-full h-3.5 overflow-hidden">
                            <div 
                                class="bg-gradient-to-r from-cipetir-green to-cipetir-gold h-3.5 rounded-full transition-all duration-500"
                                :style="'width: ' + ((age.count / maxAgeCount) * 100) + '%'"
                            ></div>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </section>
</div>
@endsection