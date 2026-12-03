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
                ['label' => '0 - 5 Tahun (Bayi dan Balita)', 'short' => 'Bayi & Balita (0-5)', 'count' => 540, 'color' => '#06B6D4', 'icon' => asset('images/stats/bayi-balita.png')],
                ['label' => '6 - 12 Tahun (Anak-Anak)', 'short' => 'Anak-Anak (6-12)', 'count' => 780, 'color' => '#10B981', 'icon' => asset('images/stats/anak-anak.png')],
                ['label' => '13 - 17 Tahun (Remaja)', 'short' => 'Remaja (13-17)', 'count' => 690, 'color' => '#F59E0B', 'icon' => asset('images/stats/remaja.png')],
                ['label' => '18 - 58 Tahun (Dewasa)', 'short' => 'Dewasa (18-58)', 'count' => 3760, 'color' => '#064E3B', 'icon' => asset('images/stats/dewasa.png')],
                ['label' => '> 59 Tahun (Lansia)', 'short' => 'Lansia (>59)', 'count' => 650, 'color' => '#6366F1', 'icon' => asset('images/stats/lansia.png')],
            ]
        ],
        '2025' => [
            'year' => 2025,
            'total_population' => 6295,
            'total_kk' => 1940,
            'male_population' => 3185,
            'female_population' => 3110,
            'ages' => [
                ['label' => '0 - 5 Tahun (Bayi dan Balita)', 'short' => 'Bayi & Balita (0-5)', 'count' => 525, 'color' => '#06B6D4', 'icon' => asset('images/stats/bayi-balita.png')],
                ['label' => '6 - 12 Tahun (Anak-Anak)', 'short' => 'Anak-Anak (6-12)', 'count' => 770, 'color' => '#10B981', 'icon' => asset('images/stats/anak-anak.png')],
                ['label' => '13 - 17 Tahun (Remaja)', 'short' => 'Remaja (13-17)', 'count' => 680, 'color' => '#F59E0B', 'icon' => asset('images/stats/remaja.png')],
                ['label' => '18 - 58 Tahun (Dewasa)', 'short' => 'Dewasa (18-58)', 'count' => 3685, 'color' => '#064E3B', 'icon' => asset('images/stats/dewasa.png')],
                ['label' => '> 59 Tahun (Lansia)', 'short' => 'Lansia (>59)', 'count' => 635, 'color' => '#6366F1', 'icon' => asset('images/stats/lansia.png')],
            ]
        ]
    ];
@endphp

<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>

<script>
    window.cipetirCharts = {
        gender: null,
        age: null,
        render(current) {
            if (typeof Chart === 'undefined') return;

            const fmt = (n) => new Intl.NumberFormat('id-ID').format(n);

            // 1. Pie Chart Jenis Kelamin
            const genderCtx = document.getElementById('genderPieChart');
            if (genderCtx) {
                const genderValues = [current.male_population, current.female_population];
                if (this.gender) {
                    this.gender.data.datasets[0].data = genderValues;
                    this.gender.update();
                } else {
                    this.gender = new Chart(genderCtx, {
                        type: 'pie',
                        data: {
                            labels: ['Laki-laki', 'Perempuan'],
                            datasets: [{
                                data: genderValues,
                                backgroundColor: ['#064E3B', '#EAB308'],
                                borderColor: '#ffffff',
                                borderWidth: 3,
                                hoverOffset: 8
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: { display: false },
                                tooltip: {
                                    callbacks: {
                                        label: (ctx) => {
                                            const total = ctx.dataset.data.reduce((a, b) => a + b, 0);
                                            const pct = ((ctx.parsed / total) * 100).toFixed(1);
                                            return ` ${ctx.label}: ${fmt(ctx.parsed)} Jiwa (${pct}%)`;
                                        }
                                    }
                                }
                            }
                        }
                    });
                }
            }

            // 2. Pie Chart Kelompok Usia
            const ageCtx = document.getElementById('agePieChart');
            if (ageCtx) {
                const labels = current.ages.map(a => a.label);
                const values = current.ages.map(a => a.count);
                const colors = current.ages.map(a => a.color);

                if (this.age) {
                    this.age.data.labels = labels;
                    this.age.data.datasets[0].data = values;
                    this.age.data.datasets[0].backgroundColor = colors;
                    this.age.update();
                } else {
                    this.age = new Chart(ageCtx, {
                        type: 'pie',
                        data: {
                            labels: labels,
                            datasets: [{
                                data: values,
                                backgroundColor: colors,
                                borderColor: '#ffffff',
                                borderWidth: 3,
                                hoverOffset: 10
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: { display: false },
                                tooltip: {
                                    callbacks: {
                                        label: (ctx) => {
                                            const total = ctx.dataset.data.reduce((a, b) => a + b, 0);
                                            const pct = ((ctx.parsed / total) * 100).toFixed(1);
                                            return ` ${ctx.label}: ${fmt(ctx.parsed)} Jiwa (${pct}%)`;
                                        }
                                    }
                                }
                            }
                        }
                    });
                }
            }
        }
    };
</script>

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
    formatNumber(num) {
        return new Intl.NumberFormat('id-ID').format(num);
    },
    initCharts() {
        this.$nextTick(() => window.cipetirCharts.render(this.current));
        this.$watch('selectedYear', () => {
            this.$nextTick(() => window.cipetirCharts.render(this.current));
        });
    }
}" x-init="initCharts()">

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
                    Rekapitulasi data jumlah penduduk, kepala keluarga, rasio jenis kelamin, dan diagram kelompok usia masyarakat Desa Cipetir.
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

    <!-- 6 Kartu Ringkasan Populasi -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-6 relative z-10">
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
            <div class="bg-white dark:bg-gray-800 p-4 rounded-2xl border border-gray-200 dark:border-gray-700 shadow-md flex items-center justify-center gap-3 text-left">
                <img src="{{ asset('images/stats/laki-laki.png') }}" alt="Laki-laki" class="w-10 h-10 rounded-xl object-contain shrink-0">
                <div>
                    <p class="text-2xl font-black text-cipetir-green dark:text-cipetir-gold" x-text="formatNumber(current.male_population)"></p>
                    <span class="text-xs font-bold text-gray-500">Laki-laki</span>
                </div>
            </div>
            <div class="bg-white dark:bg-gray-800 p-4 rounded-2xl border border-gray-200 dark:border-gray-700 shadow-md flex items-center justify-center gap-3 text-left">
                <img src="{{ asset('images/stats/perempuan.png') }}" alt="Perempuan" class="w-10 h-10 rounded-xl object-contain shrink-0">
                <div>
                    <p class="text-2xl font-black text-amber-600" x-text="formatNumber(current.female_population)"></p>
                    <span class="text-xs font-bold text-gray-500">Perempuan</span>
                </div>
            </div>
            <div class="bg-cipetir-dark text-white p-4 rounded-2xl border-2 border-cipetir-gold shadow-md flex items-center justify-center gap-3 text-left">
                <img src="{{ asset('images/stats/total-jiwa-gelap.png') }}" alt="Total Jiwa" class="w-10 h-10 rounded-xl object-contain shrink-0">
                <div>
                    <p class="text-2xl font-black text-cipetir-gold" x-text="formatNumber(current.total_population)"></p>
                    <span class="text-xs font-bold text-gray-300">Total Jiwa</span>
                </div>
            </div>
            <div class="bg-white dark:bg-gray-800 p-4 rounded-2xl border border-gray-200 dark:border-gray-700 shadow-md flex items-center justify-center gap-3 text-left">
                <img src="{{ asset('images/stats/kepala-keluarga.png') }}" alt="Kepala Keluarga" class="w-10 h-10 rounded-xl object-contain shrink-0">
                <div>
                    <p class="text-2xl font-black text-cipetir-dark dark:text-white" x-text="formatNumber(current.total_kk)"></p>
                    <span class="text-xs font-bold text-gray-500">Kepala Keluarga</span>
                </div>
            </div>
            <div class="bg-white dark:bg-gray-800 p-4 rounded-2xl border border-gray-200 dark:border-gray-700 shadow-md flex items-center justify-center gap-3 text-left">
                <img src="{{ asset('images/stats/kedusunan.png') }}" alt="Kedusunan" class="w-10 h-10 rounded-xl object-contain shrink-0">
                <div>
                    <p class="text-2xl font-black text-cipetir-dark dark:text-white">4</p>
                    <span class="text-xs font-bold text-gray-500">Kedusunan</span>
                </div>
            </div>
            <div class="bg-white dark:bg-gray-800 p-4 rounded-2xl border border-gray-200 dark:border-gray-700 shadow-md flex items-center justify-center gap-3 text-left">
                <img src="{{ asset('images/stats/rukun-tetangga.png') }}" alt="Rukun Tetangga" class="w-10 h-10 rounded-xl object-contain shrink-0">
                <div>
                    <p class="text-2xl font-black text-cipetir-emerald">16</p>
                    <span class="text-xs font-bold text-gray-500">Rukun Tetangga</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Visualisasi Pie Chart: Jenis Kelamin & Kelompok Usia -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
            
            <!-- Pie Chart 1: Komposisi Jenis Kelamin (5 Kolom) -->
            <div class="lg:col-span-5 bg-white dark:bg-gray-800 rounded-2xl p-6 sm:p-8 border border-gray-200 dark:border-gray-700 shadow-sm flex flex-col justify-between">
                <div>
                    <h2 class="text-lg font-extrabold text-cipetir-dark dark:text-white">Komposisi Jenis Kelamin</h2>
                    <p class="text-xs text-gray-500 mt-0.5">Perbandingan populasi laki-laki dan perempuan.</p>
                </div>

                <!-- Canvas Pie Chart Gender -->
                <div class="relative h-60 w-full my-6 flex items-center justify-center">
                    <canvas id="genderPieChart"></canvas>
                </div>

                <!-- Legenda Detail Gender -->
                <div class="space-y-2.5 pt-4 border-t border-gray-100 dark:border-gray-700 text-xs">
                    <div class="flex items-center justify-between p-2.5 rounded-xl bg-gray-50 dark:bg-gray-900">
                        <div class="flex items-center gap-2.5">
                            <img src="{{ asset('images/stats/laki-laki.png') }}" alt="Laki-laki" class="w-7 h-7 rounded-lg object-contain shrink-0">
                            <span class="font-bold text-cipetir-dark dark:text-gray-200">Laki-laki</span>
                        </div>
                        <div class="font-extrabold">
                            <span class="text-cipetir-green dark:text-cipetir-gold" x-text="formatNumber(current.male_population) + ' Jiwa'"></span>
                            <span class="text-gray-400 ml-1" x-text="'(' + malePct + '%)'"></span>
                        </div>
                    </div>

                    <div class="flex items-center justify-between p-2.5 rounded-xl bg-gray-50 dark:bg-gray-900">
                        <div class="flex items-center gap-2.5">
                            <img src="{{ asset('images/stats/perempuan.png') }}" alt="Perempuan" class="w-7 h-7 rounded-lg object-contain shrink-0">
                            <span class="font-bold text-cipetir-dark dark:text-gray-200">Perempuan</span>
                        </div>
                        <div class="font-extrabold">
                            <span class="text-amber-600 dark:text-cipetir-gold" x-text="formatNumber(current.female_population) + ' Jiwa'"></span>
                            <span class="text-gray-400 ml-1" x-text="'(' + femalePct + '%)'"></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pie Chart 2: Distribusi Kelompok Usia (7 Kolom) -->
            <div class="lg:col-span-7 bg-white dark:bg-gray-800 rounded-2xl p-6 sm:p-8 border border-gray-200 dark:border-gray-700 shadow-sm flex flex-col justify-between">
                <div class="flex flex-wrap items-center justify-between gap-2 pb-4 border-b border-gray-100 dark:border-gray-700">
                    <div>
                        <h2 class="text-lg font-extrabold text-cipetir-dark dark:text-white">Distribusi Kelompok Usia</h2>
                        <p class="text-xs text-gray-500 mt-0.5">Klasifikasi demografi berdasarkan rentang usia penduduk.</p>
                    </div>
                    <span class="px-3 py-1 rounded-full bg-emerald-100 text-cipetir-green text-xs font-extrabold" x-text="'Total: ' + formatNumber(current.total_population) + ' Jiwa'"></span>
                </div>

                <!-- Grid Pie Chart + Legenda 5 Kategori -->
                <div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-center my-auto pt-6">
                    <!-- Canvas Pie Chart Usia -->
                    <div class="md:col-span-5 relative h-64 w-full flex items-center justify-center">
                        <canvas id="agePieChart"></canvas>
                    </div>

                    <!-- Rincian 5 Kategori Usia -->
                    <div class="md:col-span-7 space-y-2.5">
                        <template x-for="(age, index) in current.ages" :key="index">
                            <div class="flex items-center justify-between p-3 rounded-xl bg-gray-50 dark:bg-gray-900 border border-gray-100 dark:border-gray-800 text-xs">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <img :src="age.icon" :alt="age.label" class="w-7 h-7 rounded-lg object-contain shrink-0">
                                    <span class="font-bold text-cipetir-dark dark:text-gray-200 truncate" x-text="age.label"></span>
                                </div>
                                <div class="shrink-0 text-right ml-2">
                                    <strong class="text-cipetir-dark dark:text-white" x-text="formatNumber(age.count) + ' Jiwa'"></strong>
                                    <span class="text-[11px] font-bold text-gray-400 block sm:inline sm:ml-1" x-text="'(' + ((age.count / current.total_population) * 100).toFixed(1) + '%)'"></span>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </div>

        </div>
    </section>
</div>
@endsection