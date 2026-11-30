@extends('layouts.app')

@section('title', 'Transparansi APBDes - Desa Cipetir Kab. Sukabumi')

@section('content')
@php
    $finances = [
        '2026' => [
            'year' => 2026,
            'type' => 'APBDes Perubahan TA 2026',
            'start_bal' => 125000000,
            'income' => 1850000000,
            'expense' => 1420000000,
            'justifications' => [
                [
                    'id' => 1,
                    'title' => 'Pembangunan & Rabat Beton Jalan Lingkungan Kp. Babakan RW 02',
                    'amount' => 420000000,
                    'progress_pct' => 100,
                    'photo_url' => 'https://images.unsplash.com/photo-1515162816999-a0c47dc192f7?auto=format&fit=crop&w=900&q=80',
                    'info' => 'Pengecoran jalan desa sepanjang 450 meter dengan lebar 3 meter untuk memperlancar akses distribusi hasil pertanian warga.'
                ],
                [
                    'id' => 2,
                    'title' => 'Rehabilitasi Saluran Irigasi & Drainase Pertanian Cipetir Wetan',
                    'amount' => 315000000,
                    'progress_pct' => 85,
                    'photo_url' => 'https://images.unsplash.com/photo-1589939705384-5185137a7f0f?auto=format&fit=crop&w=900&q=80',
                    'info' => 'Perbaikan dinding penahan tanah dan saluran air irigasi seluas 35 hektare lahan sawah produktif.'
                ],
                [
                    'id' => 3,
                    'title' => 'Penyaluran Bantuan Langsung Tunai (BLT) Dana Desa & Ketahanan Pangan',
                    'amount' => 360000000,
                    'progress_pct' => 75,
                    'photo_url' => 'https://images.unsplash.com/photo-1593113598332-cd288d649433?auto=format&fit=crop&w=900&q=80',
                    'info' => 'Penyaluran bantuan kepada 100 Keluarga Penerima Manfaat (KPM) serta pengadaan bibit hortikultura.'
                ],
                [
                    'id' => 4,
                    'title' => 'Peningkatan Sarana Posyandu & Pencegahan Stunting Balita',
                    'amount' => 145000000,
                    'progress_pct' => 60,
                    'photo_url' => 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?auto=format&fit=crop&w=900&q=80',
                    'info' => 'Pengadaan alat ukur antropometri digital, pemberian makanan tambahan (PMT), dan insentif kader kesehatan di 6 Posyandu.'
                ],
                [
                    'id' => 5,
                    'title' => 'Digitalisasi Pelayanan Desa & Pengembangan Portal Informasi Publik',
                    'amount' => 180000000,
                    'progress_pct' => 90,
                    'photo_url' => 'https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=900&q=80',
                    'info' => 'Pengadaan perangkat pelayanan terpadu, jaringan internet kantor desa, dan sistem informasi pelayanan publik.'
                ],
            ]
        ],
        '2025' => [
            'year' => 2025,
            'type' => 'Realisasi Akhir APBDes TA 2025',
            'start_bal' => 98000000,
            'income' => 1720000000,
            'expense' => 1693000000,
            'justifications' => [
                [
                    'id' => 6,
                    'title' => 'Pembangunan Tembok Penahan Tanah (TPT) Area Rawan Longsor RW 04',
                    'amount' => 510000000,
                    'progress_pct' => 100,
                    'photo_url' => 'https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=900&q=80',
                    'info' => 'Pembangunan TPT sepanjang 120 meter di titik rawan pergeseran tanah wilayah RW 04.'
                ],
                [
                    'id' => 7,
                    'title' => 'Penyertaan Modal BUMDes Cipetir Mandiri Unit Agrowisata',
                    'amount' => 450000000,
                    'progress_pct' => 100,
                    'photo_url' => 'https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=900&q=80',
                    'info' => 'Pengembangan kios produk UMKM lokal dan penataan area wisata edukasi pertanian.'
                ],
                [
                    'id' => 8,
                    'title' => 'Pemasangan 45 Titik Penerangan Jalan Umum (PJU) Tenaga Surya',
                    'amount' => 733000000,
                    'progress_pct' => 100,
                    'photo_url' => 'https://images.unsplash.com/photo-1509391366360-2e959784a276?auto=format&fit=crop&w=900&q=80',
                    'info' => 'Pemasangan lampu jalan hemat energi di seluruh jalur utama penghubung antar-kedusunan.'
                ],
            ]
        ]
    ];
@endphp

<div x-data="{
    selectedYear: '2026',
    finances: @js($finances),
    activeProof: null,
    get current() {
        return this.finances[this.selectedYear];
    },
    get silpa() {
        return (this.current.start_bal + this.current.income) - this.current.expense;
    },
    get absorptionPct() {
        return ((this.current.expense / this.current.income) * 100).toFixed(1);
    },
    formatRupiah(angka) {
        return 'Rp ' + new Intl.NumberFormat('id-ID').format(angka);
    }
}">
    <!-- Header Banner -->
    <section class="bg-gradient-to-br from-cipetir-green via-cipetir-green to-cipetir-dark text-white py-12 border-b-4 border-cipetir-gold">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row md:items-end justify-between gap-6">
            <div>
                <div class="flex items-center gap-2 text-xs text-emerald-200 mb-3">
                    <a href="{{ route('home') }}" class="hover:text-cipetir-gold">Beranda</a>
                    <span>/</span>
                    <span class="text-cipetir-goldLight font-bold">Transparansi APBDes</span>
                </div>
                <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight">Transparansi Keuangan & APBDes</h1>
                <p class="text-sm sm:text-base text-emerald-100 max-w-2xl mt-2">
                    Keterbukaan pengelolaan Anggaran Pendapatan dan Belanja Desa beserta rincian justifikasi dan dokumentasi fisik kegiatan pembangunan Desa Cipetir.
                </p>
            </div>

            <!-- Filter Tahun Anggaran -->
            <div class="flex items-center gap-1.5 bg-cipetir-dark/70 p-1.5 rounded-xl border border-emerald-700/60 self-start">
                <template x-for="year in Object.keys(finances).reverse()" :key="year">
                    <button 
                        @click="selectedYear = year"
                        :class="selectedYear === year ? 'bg-cipetir-gold text-cipetir-dark font-extrabold shadow' : 'text-gray-200 hover:text-white font-semibold'"
                        class="px-4 py-2 rounded-lg text-xs sm:text-sm transition"
                        x-text="'TA ' + year"
                    ></button>
                </template>
            </div>
        </div>
    </section>

    <!-- 3 Kolom Utama APBDes + Banner SiLPA (Selaras dengan Beranda) -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-6 relative z-10 space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Pendapatan -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 border border-gray-200 dark:border-gray-700 shadow-md space-y-3">
                <div class="flex justify-between items-center">
                    <h2 class="text-base font-extrabold text-cipetir-green dark:text-cipetir-gold">Pendapatan</h2>
                    <span class="px-2.5 py-0.5 rounded-full bg-emerald-100 text-cipetir-green text-xs font-extrabold">100%</span>
                </div>
                <div class="text-xs space-y-1.5">
                    <div class="flex justify-between"><span class="text-gray-500">Anggaran:</span><strong class="text-sm" x-text="formatRupiah(current.income)"></strong></div>
                    <div class="flex justify-between"><span class="text-gray-500">Realisasi:</span><strong class="text-sm text-cipetir-emerald" x-text="formatRupiah(current.income)"></strong></div>
                </div>
                <div class="w-full bg-gray-100 dark:bg-gray-700 h-2.5 rounded-full">
                    <div class="bg-cipetir-emerald h-2.5 rounded-full" style="width: 100%"></div>
                </div>
            </div>

            <!-- Belanja -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 border border-gray-200 dark:border-gray-700 shadow-md space-y-3">
                <div class="flex justify-between items-center">
                    <h2 class="text-base font-extrabold text-amber-600 dark:text-cipetir-gold">Belanja</h2>
                    <span class="px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-800 text-xs font-extrabold" x-text="absorptionPct + '%'"></span>
                </div>
                <div class="text-xs space-y-1.5">
                    <div class="flex justify-between"><span class="text-gray-500">Anggaran:</span><strong class="text-sm" x-text="formatRupiah(current.income)"></strong></div>
                    <div class="flex justify-between"><span class="text-gray-500">Realisasi:</span><strong class="text-sm text-amber-600" x-text="formatRupiah(current.expense)"></strong></div>
                </div>
                <div class="w-full bg-gray-100 dark:bg-gray-700 h-2.5 rounded-full">
                    <div class="bg-cipetir-gold h-2.5 rounded-full" :style="'width: ' + absorptionPct + '%'"></div>
                </div>
            </div>

            <!-- Pembiayaan / Saldo Awal -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 border border-gray-200 dark:border-gray-700 shadow-md space-y-3">
                <div class="flex justify-between items-center">
                    <h2 class="text-base font-extrabold text-cipetir-dark dark:text-white">Pembiayaan</h2>
                    <span class="px-2.5 py-0.5 rounded-full bg-gray-100 text-gray-700 text-xs font-extrabold">SiLPA Awal</span>
                </div>
                <div class="text-xs space-y-1.5">
                    <div class="flex justify-between"><span class="text-gray-500">Saldo Awal Tahun:</span><strong class="text-sm" x-text="formatRupiah(current.start_bal)"></strong></div>
                    <div class="flex justify-between"><span class="text-gray-500">Status Dokumen:</span><strong class="text-sm text-cipetir-emerald" x-text="current.type"></strong></div>
                </div>
                <div class="w-full bg-gray-100 dark:bg-gray-700 h-2.5 rounded-full">
                    <div class="bg-cipetir-dark dark:bg-cipetir-goldLight h-2.5 rounded-full" style="width: 100%"></div>
                </div>
            </div>
        </div>

        <!-- Banner SiLPA -->
        <div class="bg-cipetir-dark text-white rounded-2xl p-5 border-2 border-cipetir-gold flex flex-wrap items-center justify-between gap-4 shadow-md">
            <span class="text-xs sm:text-sm font-extrabold uppercase tracking-wide text-cipetir-goldLight" x-text="'SiLPA (Sisa Lebih Perhitungan Anggaran) TA ' + current.year"></span>
            <span class="text-xl sm:text-2xl font-black text-white" x-text="formatRupiah(silpa)"></span>
        </div>
    </section>

    <!-- Daftar Justifikasi & Bukti Fisik -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="mb-6">
            <span class="text-xs font-extrabold uppercase tracking-wider text-cipetir-emerald">Pertanggungjawaban Kegiatan</span>
            <h2 class="text-2xl font-extrabold text-cipetir-dark dark:text-white mt-0.5">Rincian Realisasi & Bukti Fisik</h2>
        </div>

        <div class="space-y-4">
            <template x-for="item in current.justifications" :key="item.id">
                <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 border border-gray-200 dark:border-gray-700 shadow-sm hover:border-cipetir-gold transition">
                    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                        <div class="flex-1">
                            <div class="flex flex-wrap items-center gap-2.5 mb-2">
                                <span 
                                    :class="item.progress_pct === 100 ? 'bg-emerald-100 text-cipetir-green' : 'bg-amber-100 text-amber-800'"
                                    class="px-2.5 py-1 rounded-md text-xs font-extrabold"
                                    x-text="item.progress_pct === 100 ? 'Selesai 100%' : 'Progres ' + item.progress_pct + '%'"
                                ></span>
                                <span class="text-sm font-black text-cipetir-dark dark:text-cipetir-gold" x-text="formatRupiah(item.amount)"></span>
                            </div>
                            <h3 class="text-base sm:text-lg font-extrabold text-cipetir-dark dark:text-white mb-1" x-text="item.title"></h3>
                            <p class="text-xs sm:text-sm text-gray-600 dark:text-gray-300 leading-relaxed" x-text="item.info"></p>

                            <div class="mt-4 max-w-md">
                                <div class="w-full bg-gray-100 dark:bg-gray-700 rounded-full h-2.5">
                                    <div 
                                        :class="item.progress_pct === 100 ? 'bg-cipetir-emerald' : 'bg-cipetir-gold'"
                                        class="h-2.5 rounded-full" 
                                        :style="'width: ' + item.progress_pct + '%'"
                                    ></div>
                                </div>
                            </div>
                        </div>

                        <div class="shrink-0">
                            <button 
                                @click="activeProof = item"
                                class="w-full lg:w-auto inline-flex items-center justify-center gap-2 bg-cipetir-green hover:bg-cipetir-emerald text-white text-xs font-extrabold px-5 py-3 rounded-xl transition"
                            >
                                <span>Lihat Bukti Foto</span>
                            </button>
                        </div>
                    </div>
                </div>
            </template>
        </div>
    </section>

    <!-- Modal Preview Foto Bukti -->
    <div x-show="activeProof" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/75 backdrop-blur-sm">
        <div @click.away="activeProof = null" class="bg-white dark:bg-gray-900 rounded-2xl max-w-2xl w-full overflow-hidden shadow-2xl border-t-4 border-cipetir-gold">
            <template x-if="activeProof">
                <div>
                    <div class="relative h-64 sm:h-80 bg-gray-900">
                        <img :src="activeProof.photo_url" :alt="activeProof.title" class="w-full h-full object-cover">
                        <button @click="activeProof = null" class="absolute top-4 right-4 bg-black/70 text-white px-3 py-1.5 rounded-full text-xs font-bold hover:bg-cipetir-gold hover:text-cipetir-dark">
                            Tutup &times;
                        </button>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center justify-between gap-2 mb-2">
                            <span class="px-3 py-1 rounded-full text-xs font-extrabold bg-emerald-100 text-cipetir-green" x-text="'Progres: ' + activeProof.progress_pct + '%'"></span>
                            <span class="text-sm font-black text-cipetir-dark dark:text-cipetir-gold" x-text="formatRupiah(activeProof.amount)"></span>
                        </div>
                        <h3 class="text-lg font-extrabold text-cipetir-dark dark:text-white mb-2" x-text="activeProof.title"></h3>
                        <p class="text-xs sm:text-sm text-gray-600 dark:text-gray-300 leading-relaxed" x-text="activeProof.info"></p>
                    </div>
                </div>
            </template>
        </div>
    </div>
</div>
@endsection