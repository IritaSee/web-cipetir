@extends('layouts.app')

@section('title', 'Desa Cipetir - Website Resmi Pemerintah Desa | Kec. Kadudampit, Kab. Sukabumi')

@section('content')
<div x-data="{
    nowTime: '00:00:00',
    nowDate: 'Memuat tanggal...',
    nextPrayerName: 'Subuh',
    nextPrayerTime: '04:12',
    countdownText: 'Menghitung...',
    countdownShort: '--:--:--',
    upcomingList: [],
    shalat: {
        Imsak: '04:02', Terbit: '05:25', Subuh: '04:12', Dhuha: '05:49',
        Dzuhur: '11:46', Ashar: '15:11', Maghrib: '17:58', Isya: '19:12'
    },
    selectedAparatur: null,
    insightTab: 'ringkasan',
    trendRange: '2 Bln',
    pad(n) {
        return String(n).padStart(2, '0');
    },
    cleanTime(t) {
        return String(t).replace(/[^0-9:]/g, '').slice(0, 5);
    },
    updateClockAndPrayer() {
        const now = new Date();
        this.nowTime = `${this.pad(now.getHours())}:${this.pad(now.getMinutes())}:${this.pad(now.getSeconds())}`;
        this.nowDate = now.toLocaleDateString('id-ID', {
            weekday: 'long',
            day: '2-digit',
            month: 'long',
            year: 'numeric'
        });

        const nowSec = now.getHours() * 3600 + now.getMinutes() * 60 + now.getSeconds();
        const prayers = [
            { name: 'Subuh', time: this.shalat.Subuh },
            { name: 'Dzuhur', time: this.shalat.Dzuhur },
            { name: 'Ashar', time: this.shalat.Ashar },
            { name: 'Maghrib', time: this.shalat.Maghrib },
            { name: 'Isya', time: this.shalat.Isya }
        ];

        let next = null;
        let diffSec = 0;

        for (const p of prayers) {
            const [h, m] = p.time.split(':').map(Number);
            const pSec = h * 3600 + m * 60;
            if (pSec > nowSec) {
                next = p;
                diffSec = pSec - nowSec;
                break;
            }
        }

        if (!next) {
            next = { name: 'Subuh (Besok)', time: this.shalat.Subuh };
            const [sh, sm] = this.shalat.Subuh.split(':').map(Number);
            diffSec = (86400 - nowSec) + (sh * 3600 + sm * 60);
        }

        this.nextPrayerName = next.name;
        this.nextPrayerTime = next.time;

        const hrs = Math.floor(diffSec / 3600);
        const mins = Math.floor((diffSec % 3600) / 60);
        const secs = diffSec % 60;

        this.countdownShort = `${this.pad(hrs)}:${this.pad(mins)}:${this.pad(secs)}`;
        this.countdownText = hrs > 0
            ? `${hrs} jam ${mins} menit ${this.pad(secs)} detik lagi`
            : `${mins} menit ${this.pad(secs)} detik lagi`;

        this.upcomingList = prayers.map(p => {
            const [h, m] = p.time.split(':').map(Number);
            const pSec = h * 3600 + m * 60;
            const rem = pSec > nowSec ? pSec - nowSec : null;
            const rH = rem !== null ? Math.floor(rem / 3600) : 0;
            const rM = rem !== null ? Math.floor((rem % 3600) / 60) : 0;
            return {
                name: p.name,
                time: p.time,
                isNext: next.name.startsWith(p.name),
                passed: rem === null,
                remLabel: rem !== null ? (rH > 0 ? `${rH}j ${rM}m lagi` : `${rM}m lagi`) : 'Selesai'
            };
        });
    },
    async initWidgets() {
        this.updateClockAndPrayer();
        setInterval(() => this.updateClockAndPrayer(), 1000);

        try {
            const sRes = await fetch('https://api.aladhan.com/v1/timingsByCity?city=Sukabumi&country=Indonesia&method=20');
            if (sRes.ok) {
                const sData = await sRes.json();
                const t = sData.data.timings;
                this.shalat = {
                    Imsak: this.cleanTime(t.Imsak),
                    Terbit: this.cleanTime(t.Sunrise),
                    Subuh: this.cleanTime(t.Fajr),
                    Dhuha: this.cleanTime(t.Sunrise),
                    Dzuhur: this.cleanTime(t.Dhuhr),
                    Ashar: this.cleanTime(t.Asr),
                    Maghrib: this.cleanTime(t.Maghrib),
                    Isya: this.cleanTime(t.Isha)
                };
                this.updateClockAndPrayer();
            }
        } catch (e) {}
    }
}" x-init="initWidgets()">

    <!-- 1. WIDGET BAR JAM REAL-TIME & HITUNG MUNDUR JADWAL SHALAT -->
    <section class="bg-gray-100 dark:bg-gray-900 border-b border-gray-200 dark:border-gray-800 py-4">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-4">
            
            <!-- Kartu Kiri: Jam Akurat (dengan Detik) & Tanggal (5 Kolom) -->
            <div class="lg:col-span-5 bg-white dark:bg-gray-800 rounded-2xl p-4 border border-gray-200 dark:border-gray-700 shadow-sm flex items-center justify-between gap-4">
                <div class="flex items-center gap-3.5">
                    <div class="w-16 h-16 rounded-2xl bg-cipetir-green text-cipetir-gold flex flex-col items-center justify-center font-black shrink-0 shadow-inner">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-ping mb-1"></span>
                        <span class="text-sm leading-none tracking-wider">WIB</span>
                        <span class="text-[8px] text-emerald-200 uppercase mt-1">LIVE</span>
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="text-[11px] font-extrabold text-cipetir-green dark:text-cipetir-gold uppercase tracking-wider">Waktu Saat Ini</span>
                            <span class="text-[10px] px-2 py-0.5 rounded bg-emerald-50 dark:bg-gray-700 text-cipetir-emerald dark:text-emerald-300 font-bold">Desa Cipetir</span>
                        </div>
                        <p class="text-2xl sm:text-[26px] font-black text-cipetir-dark dark:text-white tracking-tight tabular-nums leading-tight mt-0.5">
                            <span x-text="nowTime"></span> <span class="text-xs font-extrabold text-cipetir-emerald dark:text-cipetir-gold">WIB</span>
                        </p>
                        <p class="text-xs font-bold text-gray-600 dark:text-gray-300 mt-0.5" x-text="nowDate"></p>
                    </div>
                </div>
            </div>

            <!-- Kartu Kanan: Jadwal Shalat & Hitung Mundur Menuju Waktu Shalat (7 Kolom) -->
            <div class="lg:col-span-7 bg-white dark:bg-gray-800 rounded-2xl p-4 border border-gray-200 dark:border-gray-700 shadow-sm flex flex-col justify-between gap-3">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-xl bg-cipetir-dark text-cipetir-gold border-2 border-cipetir-gold flex flex-col items-center justify-center font-black shrink-0">
                            <span class="text-[8px] text-gray-300 uppercase leading-none">MENUJU</span>
                            <span class="text-xs leading-tight mt-0.5" x-text="nextPrayerName.split(' ')[0].toUpperCase()"></span>
                        </div>
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="text-[11px] font-extrabold text-cipetir-green dark:text-cipetir-gold uppercase">Jadwal Shalat • Kab. Sukabumi</span>
                                <span class="text-[11px] px-2.5 py-0.5 rounded-full bg-cipetir-gold text-cipetir-dark font-extrabold tabular-nums" x-text="'-' + countdownShort"></span>
                            </div>
                            <p class="text-xs sm:text-sm font-extrabold text-cipetir-dark dark:text-white mt-0.5">
                                Menuju <span class="text-cipetir-emerald dark:text-cipetir-gold" x-text="nextPrayerName"></span> (<span x-text="nextPrayerTime"></span> WIB): 
                                <span class="font-bold text-amber-700 dark:text-cipetir-goldLight tabular-nums" x-text="countdownText"></span>
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Strip 5 Waktu Shalat & Sisa Jam/Menit Masing-Masing -->
                <div class="grid grid-cols-5 gap-1.5 text-center">
                    <template x-for="item in upcomingList" :key="item.name">
                        <div 
                            :class="item.isNext 
                                ? 'bg-cipetir-green text-white border-cipetir-gold ring-1 ring-cipetir-gold' 
                                : (item.passed ? 'bg-gray-50 dark:bg-gray-900/60 text-gray-400 border-gray-100 dark:border-gray-800' : 'bg-emerald-50/60 dark:bg-gray-900 text-cipetir-dark dark:text-gray-200 border-emerald-100 dark:border-gray-700')"
                            class="px-1.5 py-1.5 rounded-xl border transition"
                        >
                            <span class="block text-[10px] font-extrabold uppercase" :class="item.isNext ? 'text-cipetir-goldLight' : ''" x-text="item.name"></span>
                            <span class="block text-xs font-black tabular-nums" x-text="item.time"></span>
                            <span class="block text-[9px] font-bold mt-0.5 truncate" :class="item.isNext ? 'text-emerald-200' : 'text-gray-400'" x-text="item.remLabel"></span>
                        </div>
                    </template>
                </div>
            </div>

        </div>
    </section>

    <!-- 2. RUNNING TICKER PENGUMUMAN / BERITA DUKA (Persis Referensi) -->
    <div class="bg-cipetir-dark text-white border-b-2 border-cipetir-gold overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center h-10">
            <span class="bg-cipetir-gold text-cipetir-dark text-[11px] font-extrabold px-3 py-1 rounded-lg uppercase tracking-wider shrink-0 mr-3">
                Info & Pengumuman
            </span>
            <div class="overflow-hidden flex-1 text-xs text-gray-200">
                <div class="animate-marquee">
                    <span class="mx-4">Pelayanan Administrasi Kependudukan (KTP, KK, SKU, SKTM) Kantor Desa Cipetir buka Senin - Jumat pukul 08.00 - 16.00 WIB — Gratis tanpa biaya.</span>
                    <span class="text-cipetir-gold font-bold">✦</span>
                    <span class="mx-4">Jadwal Posyandu Balita & Lansia Kedusunan Cipetir Wetan & Kulon dilaksanakan pekan pertama setiap bulan di masing-masing Posyandu Melati.</span>
                    <span class="text-cipetir-gold font-bold">✦</span>
                    <span class="mx-4">Sampaikan aspirasi maupun laporan kendala infrastruktur desa melalui menu Lapor Warga dan pantau progresnya secara transparan dengan Kode Tiket.</span>
                </div>
            </div>
        </div>
    </div>

    <!-- 3. HERO BANNER SPLIT (Website Resmi + Kartu Sambutan Visual) -->
    <section class="bg-gradient-to-br from-cipetir-green via-cipetir-green to-cipetir-dark text-white py-12 lg:py-16 border-b-4 border-cipetir-gold">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
            <!-- Kiri -->
            <div class="lg:col-span-6 space-y-5">
                <div class="flex items-center gap-2">
                    <span class="px-3 py-1 rounded-full bg-cipetir-gold text-cipetir-dark text-xs font-extrabold uppercase">Go Digital</span>
                    <span class="px-3 py-1 rounded-full bg-white/15 text-cipetir-goldLight text-xs font-bold">INFO PORTAL</span>
                </div>
                <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight leading-tight">
                    Website Resmi Pemerintah <span class="text-cipetir-gold">Desa Cipetir</span>
                </h1>
                <p class="text-sm sm:text-base text-emerald-100 leading-relaxed">
                    Desa Digital adalah solusi inovatif untuk pelayanan desa yang lebih cepat, transparan, dan modern. Dengan sistem berbasis online, warga kini bisa mengurus kebutuhan administrasi maupun memantau APBDes tanpa ribet—cukup dari rumah.
                </p>
                <div class="flex flex-wrap gap-3 pt-1">
                    <a href="{{ route('services.index') }}" class="bg-cipetir-gold hover:bg-cipetir-goldLight text-cipetir-dark font-extrabold text-xs sm:text-sm px-6 py-3.5 rounded-xl shadow-lg transition">
                        Layanan Surat Online
                    </a>
                    <a href="{{ route('transparency.apbdes') }}" class="bg-white/10 hover:bg-white/20 border border-white/30 text-white font-bold text-xs sm:text-sm px-6 py-3.5 rounded-xl transition">
                        Transparansi APBDes
                    </a>
                </div>
            </div>

            <!-- Kanan: Banner Visual Desa -->
            <div class="lg:col-span-6">
                <div class="relative rounded-2xl overflow-hidden border-4 border-cipetir-gold/80 shadow-2xl aspect-[16/9] bg-cipetir-dark">
                    <img 
                        src="https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=1000&q=80" 
                        alt="Panorama Alam Desa Cipetir Kadudampit Sukabumi" 
                        class="w-full h-full object-cover opacity-80"
                    >
                    <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/30 to-transparent flex flex-col justify-end p-6">
                        <span class="self-start px-3 py-1 rounded-lg bg-cipetir-gold text-cipetir-dark text-[11px] font-extrabold uppercase mb-2">
                            Kec. Kadudampit • Kab. Sukabumi
                        </span>
                        <h2 class="text-lg sm:text-2xl font-extrabold text-white tracking-wide">
                            SELAMAT DATANG DI WEBSITE RESMI DESA CIPETIR 2026
                        </h2>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. SAMBUTAN KEPALA DESA CIPETIR -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-8 relative z-10">
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl border border-gray-200 dark:border-gray-700 p-6 sm:p-8 flex flex-col md:flex-row items-center gap-6">
            <div class="shrink-0 text-center">
                <div class="w-24 h-28 rounded-2xl bg-gradient-to-b from-cipetir-green to-cipetir-dark border-2 border-cipetir-gold flex flex-col items-center justify-center text-cipetir-gold font-black shadow-md mx-auto">
                    <span class="text-xl">KADES</span>
                    <span class="text-[9px] text-white tracking-widest mt-1">CIPETIR</span>
                </div>
                <span class="inline-block mt-2 px-3 py-0.5 rounded-full bg-cipetir-gold text-cipetir-dark text-[11px] font-extrabold">
                    Kepala Desa
                </span>
            </div>
            <div class="flex-1 text-center md:text-left">
                <span class="text-xs font-extrabold uppercase tracking-wider text-cipetir-emerald dark:text-cipetir-gold">
                    Sambutan Kepala Desa Cipetir
                </span>
                <h2 class="text-xl sm:text-2xl font-extrabold text-cipetir-dark dark:text-white mt-0.5 mb-2">
                    H. ENDANG SURYANA, S.IP.
                </h2>
                <p class="text-sm text-gray-600 dark:text-gray-300 italic leading-relaxed mb-4">
                    "Assalamu'alaikum Wr. Wb. Selamat datang di portal resmi Desa Cipetir. Melalui website ini, kami hadirkan keterbukaan informasi dan kemudahan layanan administratif sebagai bentuk komitmen kami melayani warga Kecamatan Kadudampit dengan tulus, transparan, dan inovatif."
                </p>
                <a href="{{ route('pages.profile') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-cipetir-green hover:bg-cipetir-emerald text-white text-xs font-bold transition">
                    Baca Selengkapnya &rarr;
                </a>
            </div>
        </div>
    </section>

    <!-- 5. APARATUR DESA CIPETIR ("Geser & ketuk foto untuk detail" + Modal Detail) -->
    @php
        $aparaturList = [
            ['name' => 'H. ENDANG SURYANA, S.IP.', 'role' => 'Kepala Desa', 'group' => 'Pemerintahan', 'nip' => 'Periode 2024 - 2032', 'tugas' => 'Memimpin penyelenggaraan Pemerintahan Desa, pelaksanaan pembangunan, pembinaan kemasyarakatan, dan pemberdayaan masyarakat.'],
            ['name' => 'DEDEN KURNIAWAN, S.Pd.', 'role' => 'Sekretaris Desa', 'group' => 'Pemerintahan', 'nip' => 'Sekretariat Desa', 'tugas' => 'Membantu Kepala Desa dalam bidang administrasi pemerintahan, perencanaan program, dan koordinasi perangkat desa.'],
            ['name' => 'SITI AMINAH, A.Md.', 'role' => 'Kaur Keuangan', 'group' => 'Pemerintahan', 'nip' => 'Urusan Keuangan', 'tugas' => 'Melaksanakan fungsi kebendaharaan, pengelolaan APBDes, verifikasi administrasi keuangan, dan pelaporan realisasi anggaran.'],
            ['name' => 'NENG LILIS SURYANI', 'role' => 'Kasi Pelayanan', 'group' => 'Pemerintahan', 'nip' => 'Seksi Pelayanan', 'tugas' => 'Melaksanakan penyuluhan dan motivasi terhadap pelaksanaan hak dan kewajiban masyarakat serta pelayanan surat administrasi.'],
            ['name' => 'UJANG SUPRIATNA', 'role' => 'Kasi Pemerintahan', 'group' => 'Pemerintahan', 'nip' => 'Seksi Pemerintahan', 'tugas' => 'Menyusun rancangan regulasi desa, pembinaan masalah pertanahan, kependudukan, dan ketertiban wilayah.'],
            ['name' => 'ASEP HIDAYATULLAH', 'role' => 'Kaur Perencanaan', 'group' => 'Pemerintahan', 'nip' => 'Urusan Perencanaan', 'tugas' => 'Mengkoordinasikan urusan perencanaan pembangunan desa (RPJMDes, RKPDes) dan inventarisasi data pembangunan.'],
            ['name' => 'CECEP FIRMANSYAH', 'role' => 'Kasi Kesejahteraan', 'group' => 'Pemerintahan', 'nip' => 'Seksi Kesejahteraan', 'tugas' => 'Melaksanakan pembangunan sarana prasarana perdesaan, bidang pendidikan, kesehatan, dan pemberdayaan ekonomi.'],
            ['name' => 'USEP SAEPUDIN', 'role' => 'Kepala Dusun I', 'group' => 'Pemerintahan', 'nip' => 'Wilayah Cipetir Kulon', 'tugas' => 'Membantu Kepala Desa dalam pelaksanaan tugas kewilayahan di Kedusunan Cipetir Kulon.'],
        ];
    @endphp

    <section x-data="{
        slideLeft() { this.$refs.aparaturRow.scrollBy({ left: -260, behavior: 'smooth' }); },
        slideRight() { this.$refs.aparaturRow.scrollBy({ left: 260, behavior: 'smooth' }); }
    }" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-14 pb-6">
        <div class="flex flex-wrap items-end justify-between gap-4 mb-6">
            <div>
                <h2 class="text-2xl font-extrabold text-cipetir-dark dark:text-white">Aparatur Desa Cipetir</h2>
                <p class="text-xs text-gray-500 mt-0.5">Geser & ketuk foto/kartu untuk melihat detail tugas jabatan</p>
            </div>
            <div class="flex items-center gap-2">
                <button @click="slideLeft()" class="px-3.5 py-2 rounded-xl bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 hover:border-cipetir-green text-xs font-bold shadow-sm transition">
                    Sebelumnya
                </button>
                <a href="{{ route('pages.structures') }}" class="px-4 py-2 rounded-xl bg-cipetir-green hover:bg-cipetir-emerald text-white text-xs font-bold shadow-sm transition">
                    Struktur organisasi
                </a>
                <button @click="slideRight()" class="px-3.5 py-2 rounded-xl bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 hover:border-cipetir-green text-xs font-bold shadow-sm transition">
                    Berikutnya
                </button>
            </div>
        </div>

        <div x-ref="aparaturRow" class="flex gap-4 overflow-x-auto pb-4 snap-x no-scrollbar">
            @foreach($aparaturList as $ap)
            <div 
                @click='selectedAparatur = @json($ap)'
                class="min-w-[215px] snap-start bg-white dark:bg-gray-800 rounded-2xl overflow-hidden border border-gray-200 dark:border-gray-700 shadow-sm hover:border-cipetir-gold hover:shadow-md cursor-pointer transition shrink-0 group"
            >
                <div class="h-40 bg-gradient-to-b from-cipetir-green to-cipetir-dark flex flex-col items-center justify-center relative p-4">
                    <div class="w-16 h-16 rounded-full bg-cipetir-gold text-cipetir-dark font-black text-xl flex items-center justify-center shadow-lg group-hover:scale-110 transition">
                        {{ collect(explode(' ', $ap['name']))->map(fn($w) => substr($w, 0, 1))->take(2)->join('') }}
                    </div>
                    <span class="absolute top-3 left-3 px-2.5 py-0.5 rounded bg-black/40 text-cipetir-goldLight text-[10px] font-bold">
                        {{ $ap['group'] }}
                    </span>
                </div>
                <div class="p-4 text-center">
                    <h3 class="text-xs font-extrabold text-cipetir-dark dark:text-white line-clamp-1">{{ $ap['name'] }}</h3>
                    <p class="text-xs font-bold text-cipetir-emerald dark:text-cipetir-gold mt-1">{{ $ap['role'] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </section>

    <!-- 6. 12 MENU GRID PINTASAN PORTAL (Sama Persis Referensi) -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-3.5">
            @php
                $gridMenus = [
                    ['title' => 'Data Wilayah', 'sub' => 'Populasi Per Wilayah', 'url' => route('transparency.stats'), 'icon' => 'M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7'],
                    ['title' => 'Lapak Desa', 'sub' => 'Hasil Olahan Warga', 'url' => route('potentials.index'), 'icon' => 'M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z'],
                    ['title' => 'Data Statistik', 'sub' => 'Kelompok Umur & KK', 'url' => route('transparency.stats'), 'icon' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z'],
                    ['title' => 'Layanan Surat', 'sub' => 'Administrasi Online', 'url' => route('services.index'), 'icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'],
                    ['title' => 'Pembangunan', 'sub' => 'Realisasi APBDes', 'url' => route('transparency.apbdes'), 'icon' => 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4'],
                    ['title' => 'Kelembagaan', 'sub' => 'BPD, LPM & Karang Taruna', 'url' => route('pages.structures'), 'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z'],
                    ['title' => 'Profil Desa', 'sub' => 'Sejarah & Visi Misi', 'url' => route('pages.profile'), 'icon' => 'M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
                    ['title' => 'Lapor', 'sub' => 'Pengaduan Warga', 'url' => route('complaints.index'), 'icon' => 'M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z'],
                    ['title' => 'Galeri', 'sub' => 'Album Foto Kegiatan', 'url' => route('galleries.index'), 'icon' => 'M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z'],
                    ['title' => 'Laporan Kegiatan', 'sub' => 'Kegiatan Kadus, RW & RT', 'url' => '#laporan-kegiatan', 'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2'],
                    ['title' => 'Peta Wilayah Desa', 'sub' => 'Batas & Lokasi Kantor', 'url' => '#peta-desa', 'icon' => 'M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z'],
                    ['title' => 'Bantuan Sosial', 'sub' => 'Penerima Manfaat & SKTM', 'url' => route('services.index'), 'icon' => 'M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z'],
                ];
            @endphp

            @foreach($gridMenus as $gm)
            <a href="{{ $gm['url'] }}" class="group bg-white dark:bg-gray-800 hover:bg-cipetir-green dark:hover:bg-cipetir-green rounded-2xl p-4 border border-gray-200 dark:border-gray-700 hover:border-cipetir-gold shadow-sm transition flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-emerald-50 dark:bg-gray-700 group-hover:bg-cipetir-gold text-cipetir-green dark:text-cipetir-gold group-hover:text-cipetir-dark flex items-center justify-center shrink-0 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $gm['icon'] }}"/></svg>
                </div>
                <div class="min-w-0">
                    <span class="block text-xs font-extrabold text-cipetir-dark dark:text-white group-hover:text-white truncate">{{ $gm['title'] }}</span>
                    <span class="block text-[10px] text-gray-400 group-hover:text-cipetir-goldLight truncate">{{ $gm['sub'] }}</span>
                </div>
            </a>
            @endforeach
        </div>
    </section>

    <!-- 7. BERITA & LAPORAN KEGIATAN DESA (Terpadu: Card Bergambar & Tanpa Gambar) -->
    @php
        $kabarLaporan = [
            [
                'id' => 1,
                'category' => 'Berita Desa',
                'date' => '25 Nov 2026',
                'location' => 'Aula Kantor Desa Cipetir',
                'title' => 'Musrenbangdes Desa Cipetir Tetapkan Prioritas Infrastruktur Pertanian TA 2027',
                'excerpt' => 'Pemerintah Desa bersama BPD, ketua RT/RW, dan tokoh masyarakat menyepakati peningkatan jalan usaha tani serta rehabilitasi saluran irigasi untuk mendukung produktivitas pertanian warga.',
                'header_img' => 'https://images.unsplash.com/photo-1517048676732-d65bc937f952?auto=format&fit=crop&w=800&q=80',
            ],
            [
                'id' => 2,
                'category' => 'Laporan Kegiatan',
                'date' => '28 Nov 2026',
                'location' => 'RT 002 / RW 01 Kp. Babakan',
                'title' => 'Kerja Bakti Perbaikan Gorong-Gorong & Saluran Drainase Lingkungan',
                'excerpt' => 'Kegiatan gotong royong warga bersama Ketua RT 002/RW 01 dan perangkat kewilayahan dalam membersihkan sendimentasi lumpur serta memperbaiki dinding gorong-gorong agar aliran air hujan lancar dan tidak meluap ke jalan lingkungan kampung.',
                'header_img' => null,
            ],
            [
                'id' => 3,
                'category' => 'Berita Desa',
                'date' => '20 Nov 2026',
                'location' => 'Kantor Desa Cipetir',
                'title' => 'Digitalisasi Pelayanan Surat & Keterbukaan APBDes Melalui Portal Resmi Desa',
                'excerpt' => 'Pemanfaatan portal digital resmi Desa Cipetir mempermudah warga mengecek persyaratan administrasi kependudukan, memantau realisasi anggaran, dan melacak tiket pengaduan.',
                'header_img' => 'https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=800&q=80',
            ],
            [
                'id' => 4,
                'category' => 'Laporan Kegiatan',
                'date' => '21 Nov 2026',
                'location' => 'Dusun II Cipetir Wetan',
                'title' => 'Ronda Malam & Siskamling Terpadu Bersama Karang Taruna Tunas Cipetir',
                'excerpt' => 'Pelaksanaan patroli keamanan lingkungan rutin malam hari oleh jajaran Kepala Dusun II, pengurus RW, dan anggota Karang Taruna untuk menjaga kondusivitas wilayah serta mendata tamu wajib lapor 1x24 jam di permukiman warga.',
                'header_img' => null,
            ],
            [
                'id' => 5,
                'category' => 'Berita Desa',
                'date' => '15 Nov 2026',
                'location' => 'Kedusunan Cipetir Wetan',
                'title' => 'Panen Raya Sayuran Hortikultura Kelompok Tani Mukti di Lereng Kadudampit',
                'excerpt' => 'Hasil panen cabai merah, tomat, dan buncis warga Desa Cipetir mengalami peningkatan kualitas setelah selesainya perbaikan saluran irigasi pertanian.',
                'header_img' => 'https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=800&q=80',
            ],
            [
                'id' => 6,
                'category' => 'Pengumuman',
                'date' => '14 Nov 2026',
                'location' => 'Posyandu Melati 1 - 6',
                'title' => 'Jadwal Pelayanan Posyandu Balita & Pemeriksaan Kesehatan Lansia Rutin',
                'excerpt' => 'Diberitahukan kepada seluruh warga Desa Cipetir agar membawa buku KIA pada pelaksanaan Posyandu bulanan yang disertai pemberian makanan tambahan (PMT) bergizi, pengukuran tumbuh kembang balita, serta cek tekanan darah gratis bagi lansia.',
                'header_img' => null,
            ],
        ];
    @endphp

    <section id="kabar-laporan" x-data="{
        activePostTab: 'Semua',
        posts: @js($kabarLaporan),
        get filteredPosts() {
            if (this.activePostTab === 'Semua') return this.posts;
            return this.posts.filter(item => item.category === this.activePostTab);
        }
    }" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <!-- Header & Filter Tabs -->
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8">
            <div>
                <span class="text-xs font-extrabold uppercase tracking-wider text-cipetir-emerald">Publikasi & Dokumentasi</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-cipetir-dark dark:text-white mt-0.5">Berita & Laporan Kegiatan</h2>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <template x-for="tab in ['Semua', 'Berita Desa', 'Laporan Kegiatan', 'Pengumuman']" :key="tab">
                    <button 
                        @click="activePostTab = tab"
                        :class="activePostTab === tab 
                            ? 'bg-cipetir-green text-white font-extrabold shadow-sm' 
                            : 'bg-white dark:bg-gray-800 text-gray-600 dark:text-gray-300 border border-gray-200 dark:border-gray-700 hover:border-cipetir-gold font-semibold'"
                        class="px-3.5 py-2 rounded-xl text-xs transition"
                        x-text="tab"
                    ></button>
                </template>
                <a href="{{ route('pages.profile') }}" class="px-4 py-2 rounded-xl bg-cipetir-dark hover:bg-cipetir-green text-cipetir-gold hover:text-white text-xs font-extrabold transition">
                    Semua &rarr;
                </a>
            </div>
        </div>

        <!-- Unified Grid (Otomatis memilih bentuk Card Bergambar vs Tanpa Gambar) -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 items-stretch">
            <template x-for="item in filteredPosts" :key="item.id">
                <article class="bg-white dark:bg-gray-800 rounded-2xl overflow-hidden border border-gray-200 dark:border-gray-700 shadow-sm hover:border-cipetir-gold hover:shadow-md transition flex flex-col justify-between h-full">
                    
                    <!-- VARIASI A: CARD DENGAN GAMBAR -->
                    <template x-if="item.header_img">
                        <div class="flex-1 flex flex-col">
                            <div class="relative h-44 bg-gray-900 shrink-0 overflow-hidden">
                                <img :src="item.header_img" :alt="item.title" class="w-full h-full object-cover hover:scale-105 transition duration-500">
                                <span 
                                    :class="item.category === 'Laporan Kegiatan' ? 'bg-cipetir-green text-white' : 'bg-cipetir-gold text-cipetir-dark'"
                                    class="absolute top-3 left-3 px-3 py-1 rounded-lg text-[11px] font-extrabold shadow"
                                    x-text="item.category"
                                ></span>
                            </div>
                            <div class="p-5 flex-1 flex flex-col">
                                <div class="flex items-center gap-2 text-[11px] font-bold text-gray-400 mb-1.5">
                                    <span class="text-cipetir-emerald dark:text-cipetir-gold" x-text="item.date"></span>
                                    <span>•</span>
                                    <span class="truncate" x-text="item.location"></span>
                                </div>
                                <h3 class="text-sm sm:text-base font-extrabold text-cipetir-dark dark:text-white line-clamp-2 leading-snug" x-text="item.title"></h3>
                                <p class="text-xs text-gray-500 dark:text-gray-400 line-clamp-2 leading-relaxed mt-2" x-text="item.excerpt"></p>
                            </div>
                        </div>
                    </template>

                    <!-- VARIASI B: CARD TANPA GAMBAR (Proporsi tinggi sejajar) -->
                    <template x-if="!item.header_img">
                        <div class="flex-1 flex flex-col">
                            <div class="h-1.5 w-full bg-gradient-to-r from-cipetir-green via-cipetir-emerald to-cipetir-gold shrink-0"></div>
                            <div class="p-5 flex-1 flex flex-col">
                                <div class="flex items-center justify-between gap-2 mb-3">
                                    <span 
                                        :class="item.category === 'Laporan Kegiatan' 
                                            ? 'bg-emerald-100 text-cipetir-green dark:bg-emerald-950 dark:text-emerald-300' 
                                            : 'bg-amber-100 text-amber-800 dark:bg-amber-950 dark:text-cipetir-gold'"
                                        class="px-3 py-1 rounded-lg text-[11px] font-extrabold"
                                        x-text="item.category"
                                    ></span>
                                    <div class="w-8 h-8 rounded-lg bg-gray-100 dark:bg-gray-700 text-cipetir-green dark:text-cipetir-gold flex items-center justify-center shrink-0">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                    </div>
                                </div>

                                <div class="flex items-center gap-2 text-[11px] font-bold text-gray-400 mb-1.5">
                                    <span class="text-cipetir-emerald dark:text-cipetir-gold" x-text="item.date"></span>
                                    <span>•</span>
                                    <span class="truncate" x-text="item.location"></span>
                                </div>

                                <h3 class="text-base font-extrabold text-cipetir-dark dark:text-white line-clamp-2 leading-snug" x-text="item.title"></h3>
                                <p class="text-xs sm:text-[13px] text-gray-600 dark:text-gray-300 line-clamp-5 leading-relaxed mt-2.5" x-text="item.excerpt"></p>
                            </div>
                        </div>
                    </template>

                    <!-- FOOTER CARD (Seragam untuk kedua variasi) -->
                    <div class="px-5 py-3.5 border-t border-gray-100 dark:border-gray-700/80 flex items-center justify-between bg-gray-50/50 dark:bg-gray-800/60 shrink-0">
                        <span class="text-[11px] font-semibold text-gray-400" x-text="item.header_img ? 'Dokumentasi Foto' : 'Laporan Tertulis'"></span>
                        <button 
                            @click="selectedPost = item" 
                            class="text-xs font-extrabold text-cipetir-green dark:text-cipetir-gold hover:underline inline-flex items-center gap-1"
                        >
                            <span x-text="item.category === 'Laporan Kegiatan' ? 'Detail Kegiatan' : 'Baca Selengkapnya'"></span>
                            <span>&rarr;</span>
                        </button>
                    </div>
                </article>
            </template>
        </div>
    </section>

    <!-- MODAL BACA BERITA / DETAIL LAPORAN -->
    <div x-show="selectedPost" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/75 backdrop-blur-sm">
        <div @click.away="selectedPost = null" class="bg-white dark:bg-gray-900 rounded-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto shadow-2xl border-t-4 border-cipetir-gold">
            <template x-if="selectedPost">
                <div>
                    <template x-if="selectedPost.header_img">
                        <div class="relative h-60 bg-gray-900">
                            <img :src="selectedPost.header_img" :alt="selectedPost.title" class="w-full h-full object-cover">
                            <button @click="selectedPost = null" class="absolute top-4 right-4 bg-black/75 text-white px-3 py-1.5 rounded-full text-xs font-bold hover:bg-cipetir-gold hover:text-cipetir-dark">
                                Tutup &times;
                            </button>
                        </div>
                    </template>
                    <div class="p-6 sm:p-8">
                        <div class="flex items-center justify-between gap-2 mb-3">
                            <span class="px-3 py-1 rounded-full text-xs font-extrabold bg-emerald-100 text-cipetir-green" x-text="selectedPost.category"></span>
                            <template x-if="!selectedPost.header_img">
                                <button @click="selectedPost = null" class="text-xs font-bold text-gray-400 hover:text-cipetir-dark dark:hover:text-white">
                                    Tutup &times;
                                </button>
                            </template>
                        </div>
                        <h3 class="text-xl sm:text-2xl font-extrabold text-cipetir-dark dark:text-white mb-2" x-text="selectedPost.title"></h3>
                        <p class="text-xs text-gray-500 mb-5">
                            Tanggal: <strong x-text="selectedPost.date"></strong> • Lokasi: <strong x-text="selectedPost.location"></strong>
                        </p>
                        <p class="text-xs sm:text-sm text-gray-700 dark:text-gray-300 leading-relaxed" x-text="selectedPost.excerpt"></p>
                    </div>
                </div>
            </template>
        </div>
    </div>

    <!-- 8. LAYANAN MANDIRI 24/7 + LAPAK DESA + JADWAL SHALAT (Persis Urutan Referensi) -->
    <section class="bg-gray-100/90 dark:bg-gray-900 py-12 border-y border-gray-200 dark:border-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
            
            <!-- Banner Layanan Mandiri -->
            <div class="bg-cipetir-green text-white rounded-2xl p-6 sm:p-8 border-l-8 border-cipetir-gold shadow-lg flex flex-col lg:flex-row items-center justify-between gap-6">
                <div class="flex items-center gap-4">
                    <div class="w-14 h-14 rounded-2xl bg-cipetir-gold text-cipetir-dark font-black flex items-center justify-center text-lg shrink-0">
                        24/7
                    </div>
                    <div>
                        <span class="text-xs font-extrabold uppercase tracking-wider text-cipetir-goldLight">LAYANAN MANDIRI • DARING 24/7</span>
                        <h2 class="text-xl sm:text-2xl font-extrabold mt-0.5">Akses Mandiri Surat & Pengaduan Warga</h2>
                        <p class="text-xs text-emerald-100 mt-1">Cek persyaratan surat administrasi atau hubungi Pemerintah Desa Cipetir untuk layanan pengaduan warga.</p>
                    </div>
                </div>
                <div class="flex flex-wrap gap-3 shrink-0">
                    <a href="{{ route('services.index') }}" class="bg-cipetir-gold hover:bg-cipetir-goldLight text-cipetir-dark font-extrabold text-xs px-5 py-3 rounded-xl shadow transition">
                        Layanan Administrasi Surat
                    </a>
                    <a href="{{ route('complaints.index') }}" class="bg-cipetir-dark hover:bg-black text-white font-bold text-xs px-5 py-3 rounded-xl transition">
                        Lapor Pengaduan Warga
                    </a>
                </div>
            </div>

            <!-- Lapak Desa Cipetir + Jadwal Shalat Kabupaten Sukabumi -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                <!-- Lapak Desa (8 Kolom) -->
                <div class="lg:col-span-8">
                    <div class="flex items-center justify-between mb-5">
                        <h2 class="text-xl sm:text-2xl font-extrabold text-cipetir-dark dark:text-white">Lapak Desa Cipetir</h2>
                        <a href="{{ route('potentials.index') }}" class="px-4 py-2 rounded-xl bg-cipetir-dark hover:bg-cipetir-green text-white text-xs font-bold transition">
                            Buka Pasar
                        </a>
                    </div>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                        @php
                            $produkLapak = [
                                ['name' => 'Gula Aren Semut 500g', 'price' => 'Rp 25.000', 'img' => 'https://images.unsplash.com/photo-1509440159596-0249088772ff?auto=format&fit=crop&w=400&q=80'],
                                ['name' => 'Sayuran Segar Paket', 'price' => 'Rp 15.000', 'img' => 'https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=400&q=80'],
                                ['name' => 'Keripik Singkong Pedas', 'price' => 'Rp 12.000', 'img' => 'https://images.unsplash.com/photo-1566478989037-eec170784d0b?auto=format&fit=crop&w=400&q=80'],
                                ['name' => 'Tiket Agrowisata Desa', 'price' => 'Rp 20.000', 'img' => 'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=400&q=80'],
                            ];
                        @endphp
                        @foreach($produkLapak as $pr)
                        <div class="bg-white dark:bg-gray-800 rounded-2xl overflow-hidden border border-gray-200 dark:border-gray-700 shadow-sm flex flex-col justify-between">
                            <div>
                                <img src="{{ $pr['img'] }}" alt="{{ $pr['name'] }}" class="w-full h-32 object-cover">
                                <div class="p-3.5">
                                    <h3 class="text-xs font-extrabold text-cipetir-dark dark:text-white line-clamp-1">{{ $pr['name'] }}</h3>
                                    <p class="text-sm font-black text-cipetir-emerald dark:text-cipetir-gold mt-1">{{ $pr['price'] }}</p>
                                </div>
                            </div>
                            <div class="px-3.5 pb-3.5">
                                <a href="https://wa.me/6281234567890?text={{ urlencode('Halo Lapak Desa Cipetir, saya ingin memesan: ' . $pr['name']) }}" target="_blank" class="block w-full text-center py-2 rounded-xl bg-cipetir-gold hover:bg-cipetir-goldLight text-cipetir-dark font-extrabold text-xs transition">
                                    Pesan
                                </a>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Jadwal Shalat Kabupaten Sukabumi (4 Kolom) -->
                <div class="lg:col-span-4 bg-white dark:bg-gray-800 rounded-2xl p-6 border-t-4 border-cipetir-green shadow-sm">
                    <div class="flex justify-between items-center mb-4">
                        <div>
                            <span class="text-xs font-extrabold text-cipetir-green dark:text-cipetir-gold uppercase">Jadwal Shalat</span>
                            <h3 class="text-sm font-black text-cipetir-dark dark:text-white">KAB. SUKABUMI</h3>
                        </div>
                        <span class="px-2.5 py-1 rounded-lg bg-amber-100 text-amber-800 text-[11px] font-bold">Hari Ini</span>
                    </div>
                    <div class="divide-y divide-gray-100 dark:divide-gray-700 text-xs">
                        <template x-for="(time, name) in shalat" :key="name">
                            <div class="py-2 flex justify-between items-center">
                                <span class="font-bold text-gray-600 dark:text-gray-300" x-text="name"></span>
                                <span class="font-extrabold text-cipetir-dark dark:text-cipetir-goldLight" x-text="time + ' WIB'"></span>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 9. STATISTIK PENDUDUK & SMART INSIGHT DASHBOARD (Sama Persis Referensi!) -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 space-y-8">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-cipetir-emerald">DESA CIPETIR, KEC. KADUDAMPIT</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-cipetir-dark dark:text-white mt-0.5">Statistik Penduduk</h2>
            </div>
            <a href="{{ route('transparency.stats') }}" class="px-4 py-2.5 rounded-xl bg-cipetir-green hover:bg-cipetir-emerald text-white text-xs font-bold transition">
                Lihat Detail &rarr;
            </a>
        </div>

        <!-- Baris 6 Angka Utama -->
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
            <div class="bg-white dark:bg-gray-800 p-4 rounded-2xl border border-gray-200 dark:border-gray-700 text-center shadow-sm">
                <p class="text-2xl font-black text-cipetir-green dark:text-cipetir-gold">3.250</p>
                <span class="text-xs font-bold text-gray-500">Laki-laki</span>
            </div>
            <div class="bg-white dark:bg-gray-800 p-4 rounded-2xl border border-gray-200 dark:border-gray-700 text-center shadow-sm">
                <p class="text-2xl font-black text-amber-600">3.170</p>
                <span class="text-xs font-bold text-gray-500">Perempuan</span>
            </div>
            <div class="bg-cipetir-dark text-white p-4 rounded-2xl border-2 border-cipetir-gold text-center shadow-sm">
                <p class="text-2xl font-black text-cipetir-gold">6.420</p>
                <span class="text-xs font-bold text-gray-300">Total Jiwa</span>
            </div>
            <div class="bg-white dark:bg-gray-800 p-4 rounded-2xl border border-gray-200 dark:border-gray-700 text-center shadow-sm">
                <p class="text-2xl font-black text-cipetir-dark dark:text-white">1.985</p>
                <span class="text-xs font-bold text-gray-500">Kepala Keluarga</span>
            </div>
            <div class="bg-white dark:bg-gray-800 p-4 rounded-2xl border border-gray-200 dark:border-gray-700 text-center shadow-sm">
                <p class="text-2xl font-black text-cipetir-dark dark:text-white">4</p>
                <span class="text-xs font-bold text-gray-500">Dusun</span>
            </div>
            <div class="bg-white dark:bg-gray-800 p-4 rounded-2xl border border-gray-200 dark:border-gray-700 text-center shadow-sm">
                <p class="text-2xl font-black text-cipetir-emerald">+18</p>
                <span class="text-xs font-bold text-gray-500">Pertumbuhan</span>
            </div>
        </div>

        <!-- SMART INSIGHT PANEL (Tabs: Ringkasan | Grafik | Surat | Artikel) -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 sm:p-8 border border-gray-200 dark:border-gray-700 shadow-md">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 pb-5 mb-6 border-b border-gray-100 dark:border-gray-700">
                <div>
                    <span class="inline-flex items-center gap-1.5 bg-[#ECFDF5] text-[#064E3B] text-[10px] font-extrabold tracking-wider uppercase px-2.5 py-1 rounded-md">
                        <svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3v3m0 12v3M3 12h3m12 0h3m-2.6-6.4-2.1 2.1m-6.6 6.6-2.1 2.1m0-10.8 2.1 2.1m6.6 6.6 2.1 2.1"/></svg>
                        SMART INSIGHT
                    </span>
                    <h3 class="text-lg font-extrabold text-cipetir-dark dark:text-white mt-1.5">Analisis Data Kependudukan &amp; Layanan Desa</h3>
                </div>
                <div class="inline-flex flex-wrap items-center gap-1.5 bg-gray-100 dark:bg-gray-900 p-1 rounded-xl self-start">
                    <button @click="insightTab = 'ringkasan'" :class="insightTab === 'ringkasan' ? 'bg-cipetir-green text-white font-extrabold shadow-sm' : 'text-gray-600 dark:text-gray-300 font-semibold hover:text-gray-900'" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg text-xs transition">
                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>
                        Ringkasan
                    </button>
                    <button @click="insightTab = 'grafik'" :class="insightTab === 'grafik' ? 'bg-cipetir-green text-white font-extrabold shadow-sm' : 'text-gray-600 dark:text-gray-300 font-semibold hover:text-gray-900'" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg text-xs transition">
                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="4"/><path d="M12 3v5"/></svg>
                        Grafik Usia
                    </button>
                    <button @click="insightTab = 'surat'" :class="insightTab === 'surat' ? 'bg-cipetir-green text-white font-extrabold shadow-sm' : 'text-gray-600 dark:text-gray-300 font-semibold hover:text-gray-900'" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg text-xs transition">
                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/><path d="M8 13h8"/><path d="M8 17h5"/></svg>
                        Layanan Surat
                    </button>
                    <button @click="insightTab = 'artikel'" :class="insightTab === 'artikel' ? 'bg-cipetir-green text-white font-extrabold shadow-sm' : 'text-gray-600 dark:text-gray-300 font-semibold hover:text-gray-900'" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg text-xs transition">
                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/></svg>
                        Statistik Artikel
                    </button>
                </div>
            </div>

            <!-- TAB 1: RINGKASAN & TABEL PERKEMBANGAN 2 BULAN TERAKHIR -->
            <div x-show="insightTab === 'ringkasan'" class="space-y-5">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-stretch">
                    <div class="bg-[#F8FAFC] dark:bg-gray-900 border border-slate-200/70 dark:border-gray-700 rounded-xl p-4 flex items-start justify-between gap-3">
                        <div>
                            <span class="text-[11px] font-bold tracking-wider uppercase text-[#064E3B] dark:text-cipetir-gold">Usia Produktif</span>
                            <p class="mt-1.5 flex items-baseline gap-1.5">
                                <span class="text-2xl font-extrabold text-cipetir-dark dark:text-white tabular-nums">58,6%</span>
                                <span class="text-xs font-semibold text-gray-500 tabular-nums">(3.760 Jiwa)</span>
                            </p>
                            <p class="text-[11px] text-gray-500 mt-1">Potensi tenaga kerja lokal &amp; UMKM desa</p>
                        </div>
                        <div class="w-10 h-10 rounded-xl bg-[#ECFDF5] text-[#064E3B] flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="7" r="3.5"/><path d="M5 20.5v-2a5 5 0 0 1 5-5h4a5 5 0 0 1 5 5v2"/><path d="M12 13.5v4.5"/><path d="M10 13.5l2 2.5 2-2.5"/></svg>
                        </div>
                    </div>

                    <div class="bg-[#EEF2FF]/60 dark:bg-gray-900 border border-indigo-200/70 dark:border-gray-700 rounded-xl p-4 flex items-start justify-between gap-3">
                        <div>
                            <span class="text-[11px] font-bold tracking-wider uppercase text-[#4338CA] dark:text-cipetir-gold">Kelompok Lansia</span>
                            <p class="mt-1.5 flex items-baseline gap-1.5">
                                <span class="text-2xl font-extrabold text-cipetir-dark dark:text-white tabular-nums">10,1%</span>
                                <span class="text-xs font-semibold text-gray-500 tabular-nums">(650 Jiwa)</span>
                            </p>
                            <p class="text-[11px] text-gray-500 mt-1">Prioritas program Posbindu &amp; jaminan sosial</p>
                        </div>
                        <div class="w-10 h-10 rounded-xl bg-[#E0E7FF] text-[#6366F1] flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><circle cx="10" cy="6.5" r="3"/><path d="M7.5 6.5h5"/><path d="M4.5 20.5v-2.5a4.5 4.5 0 0 1 4.5-4.5h2a4.5 4.5 0 0 1 4.5 4.5v2.5"/><path d="M19 20.5v-7a2 2 0 0 0-4 0"/></svg>
                        </div>
                    </div>

                    <div class="bg-[#ECFDF5]/60 dark:bg-gray-900 border border-emerald-200/70 dark:border-gray-700 rounded-xl p-4 flex items-start justify-between gap-3">
                        <div>
                            <span class="text-[11px] font-bold tracking-wider uppercase text-[#047857] dark:text-cipetir-gold">Pertumbuhan (Bulan Ini)</span>
                            <p class="mt-1.5 text-2xl font-extrabold text-[#047857] tabular-nums">+12 Jiwa</p>
                            <p class="text-[11px] text-gray-500 mt-1">Data mutasi penduduk terverifikasi</p>
                        </div>
                        <div class="w-10 h-10 rounded-xl bg-[#D1FAE5] text-[#047857] flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="m22 7-8.5 8.5-5-5L2 17"/><path d="M16 7h6v6"/></svg>
                        </div>
                    </div>
                </div>

                <!-- Tabel Perkembangan Penduduk (2 Bulan Terakhir) -->
                <div class="overflow-x-auto rounded-xl border border-gray-200 dark:border-gray-700">
                    <table class="w-full text-xs text-left border-collapse">
                        <thead class="bg-cipetir-dark text-white text-[11px] font-bold tracking-wider uppercase">
                            <tr>
                                <th class="px-4 py-3">Kategori Mutasi</th>
                                <th class="px-4 py-3 text-center">Bulan Ini (Nov 2026)</th>
                                <th class="px-4 py-3 text-center">Bulan Lalu (Okt 2026)</th>
                                <th class="px-4 py-3 text-right">Perubahan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-700 font-semibold">
                            <tr class="bg-white dark:bg-gray-800 hover:bg-gray-50/70 dark:hover:bg-gray-700/50">
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-2.5">
                                        <span class="w-7 h-7 rounded-lg flex items-center justify-center shrink-0" style="background: rgba(6, 182, 212, 0.12); color: #06B6D4;">
                                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 12h.01"/><path d="M15 12h.01"/><path d="M10 16c.6.6 1.3.9 2 .9s1.4-.3 2-.9"/><path d="M19 6.3a9 9 0 0 1 1.8 3.9 2 2 0 0 1 0 3.6 9 9 0 0 1-17.6 0 2 2 0 0 1 0-3.6A9 9 0 0 1 12 3c2 0 3.5 1.1 3.5 2.5s-.9 2.5-2 2.5c-.8 0-1.5-.4-1.5-1"/></svg>
                                        </span>
                                        Kelahiran
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-center tabular-nums">14</td>
                                <td class="px-4 py-3 text-center text-gray-500 tabular-nums">11</td>
                                <td class="px-4 py-3 text-right font-bold text-[#047857] tabular-nums">+3</td>
                            </tr>
                            <tr class="bg-white dark:bg-gray-800 hover:bg-gray-50/70 dark:hover:bg-gray-700/50">
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-2.5">
                                        <span class="w-7 h-7 rounded-lg bg-slate-100 text-slate-600 flex items-center justify-center shrink-0">
                                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg>
                                        </span>
                                        Kematian
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-center tabular-nums">4</td>
                                <td class="px-4 py-3 text-center text-gray-500 tabular-nums">5</td>
                                <td class="px-4 py-3 text-right font-bold text-gray-600 tabular-nums">-1</td>
                            </tr>
                            <tr class="bg-white dark:bg-gray-800 hover:bg-gray-50/70 dark:hover:bg-gray-700/50">
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-2.5">
                                        <span class="w-7 h-7 rounded-lg flex items-center justify-center shrink-0" style="background: rgba(16, 185, 129, 0.12); color: #10B981;">
                                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="3.5"/><path d="M19 8v6"/><path d="M16 11h6"/></svg>
                                        </span>
                                        Penduduk Masuk
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-center tabular-nums">6</td>
                                <td class="px-4 py-3 text-center text-gray-500 tabular-nums">4</td>
                                <td class="px-4 py-3 text-right font-bold text-[#047857] tabular-nums">+2</td>
                            </tr>
                            <tr class="bg-white dark:bg-gray-800 hover:bg-gray-50/70 dark:hover:bg-gray-700/50">
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-2.5">
                                        <span class="w-7 h-7 rounded-lg flex items-center justify-center shrink-0" style="background: rgba(245, 158, 11, 0.12); color: #F59E0B;">
                                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="3.5"/><path d="M16 11h6"/></svg>
                                        </span>
                                        Penduduk Pindah
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-center tabular-nums">4</td>
                                <td class="px-4 py-3 text-center text-gray-500 tabular-nums">3</td>
                                <td class="px-4 py-3 text-right font-bold text-[#B45309] tabular-nums">+1</td>
                            </tr>
                            <tr class="bg-[#ECFDF5]/60 dark:bg-gray-900 font-bold">
                                <td class="px-4 py-3 text-[#064E3B] dark:text-cipetir-gold">
                                    <div class="flex items-center gap-2.5">
                                        <span class="w-7 h-7 rounded-lg bg-[#064E3B] text-white flex items-center justify-center shrink-0">
                                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="3.5"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a3.5 3.5 0 0 1 0 6.74"/></svg>
                                        </span>
                                        Total Pertumbuhan Bersih
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-center text-[#064E3B] dark:text-cipetir-gold tabular-nums">+12 Jiwa</td>
                                <td class="px-4 py-3 text-center text-gray-600 dark:text-gray-300 tabular-nums">+7 Jiwa</td>
                                <td class="px-4 py-3 text-right">
                                    <span class="inline-block bg-[#D1FAE5] text-[#064E3B] px-2.5 py-0.5 rounded-md tabular-nums">+5 Jiwa</span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Insight Cepat -->
                <div class="bg-[#F8FAFC] dark:bg-gray-900 border border-slate-200/70 dark:border-gray-700 rounded-xl p-4 flex items-start gap-3">
                    <span class="w-8 h-8 rounded-lg bg-[#FEF3C7] text-[#B45309] flex items-center justify-center shrink-0 mt-0.5">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 14c.2-1 .7-1.7 1.5-2.5 1-.9 1.5-2.2 1.5-3.5A6 6 0 0 0 6 8c0 1 .2 2.2 1.5 3.5.7.7 1.3 1.5 1.5 2.5"/><path d="M9 18h6"/><path d="M10 22h4"/></svg>
                    </span>
                    <div class="text-xs text-gray-600 dark:text-gray-300 space-y-1">
                        <p class="font-bold text-cipetir-dark dark:text-cipetir-gold uppercase tracking-wider text-[11px]">INSIGHT CEPAT:</p>
                        <p>&bull; Pertumbuhan penduduk bulan ini tercatat pertambahan sebesar <strong class="text-cipetir-dark dark:text-white">12 jiwa</strong>, naik 5 jiwa dari bulan lalu.</p>
                        <p>&bull; Dominasi usia dewasa produktif (18&ndash;58 tahun) sebesar <strong class="text-cipetir-dark dark:text-white">58,6%</strong> menjadi motor penggerak UMKM dan agrowisata Desa Cipetir.</p>
                        <p>&bull; Populasi lansia mencapai <strong class="text-cipetir-dark dark:text-white">10,1% (650 jiwa)</strong>, didukung layanan pemeriksaan rutin di 6 Posyandu/Posbindu desa.</p>
                    </div>
                </div>
            </div>

            <!-- TAB 2: DISTRIBUSI USIA PENDUDUK (DONUT CHART) -->
            <div x-show="insightTab === 'grafik'" x-cloak class="space-y-5">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h4 class="text-base font-bold text-cipetir-dark dark:text-white">Distribusi Usia Penduduk Desa Cipetir</h4>
                        <p class="text-xs text-gray-500 mt-0.5">Klasifikasi demografi 5 kelompok usia sesuai data Sensus Desa Cipetir.</p>
                    </div>
                    <span class="inline-flex items-center gap-1.5 bg-[#ECFDF5] text-[#064E3B] text-xs font-bold px-3 py-1.5 rounded-full tabular-nums">
                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="3.5"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a3.5 3.5 0 0 1 0 6.74"/></svg>
                        Total: 6.420 Jiwa
                    </span>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center pt-2">
                    <div class="lg:col-span-5 flex justify-center">
                        <div class="relative w-56 h-56">
                            <svg viewBox="0 0 220 220" class="w-full h-full" role="img" aria-label="Donut Chart Distribusi Usia Penduduk">
                                <path d="M110,110 L110,10 A100,100 0 0,1 160.41,23.62 Z" fill="#06B6D4" stroke="#FFFFFF" stroke-width="2.5" stroke-linejoin="round" />
                                <path d="M110,110 L160.41,23.62 A100,100 0 0,1 206.13,82.45 Z" fill="#10B981" stroke="#FFFFFF" stroke-width="2.5" stroke-linejoin="round" />
                                <path d="M110,110 L206.13,82.45 A100,100 0 0,1 202.25,148.61 Z" fill="#F59E0B" stroke="#FFFFFF" stroke-width="2.5" stroke-linejoin="round" />
                                <path d="M110,110 L202.25,148.61 A100,100 0 1,1 50.59,29.56 Z" fill="#064E3B" stroke="#FFFFFF" stroke-width="2.5" stroke-linejoin="round" />
                                <path d="M110,110 L50.59,29.56 A100,100 0 0,1 110,10 Z" fill="#6366F1" stroke="#FFFFFF" stroke-width="2.5" stroke-linejoin="round" />
                                <circle cx="110" cy="110" r="56" fill="#FFFFFF" />
                            </svg>
                            <div class="absolute inset-0 flex flex-col items-center justify-center text-center pointer-events-none">
                                <span class="text-2xl font-extrabold text-[#0F172A] tabular-nums leading-none">6.420</span>
                                <span class="text-[11px] font-semibold text-slate-500 mt-1">Total Jiwa</span>
                            </div>
                        </div>
                    </div>

                    <div class="lg:col-span-7 space-y-2.5">
                        <div class="flex items-center justify-between gap-3 bg-[#F8FAFC] dark:bg-gray-900 border border-slate-100 dark:border-gray-700 rounded-xl px-4 py-3">
                            <div class="flex items-center gap-3 min-w-0">
                                <span class="w-3 h-3 rounded-full bg-[#06B6D4] shrink-0"></span>
                                <span class="text-xs font-semibold text-slate-700 dark:text-gray-200 truncate">0 &ndash; 5 Tahun (Bayi dan Balita)</span>
                            </div>
                            <div class="text-xs font-bold text-slate-800 dark:text-white tabular-nums shrink-0">540 Jiwa <span class="font-medium text-slate-500">(8,4%)</span></div>
                        </div>

                        <div class="flex items-center justify-between gap-3 bg-[#F8FAFC] dark:bg-gray-900 border border-slate-100 dark:border-gray-700 rounded-xl px-4 py-3">
                            <div class="flex items-center gap-3 min-w-0">
                                <span class="w-3 h-3 rounded-full bg-[#10B981] shrink-0"></span>
                                <span class="text-xs font-semibold text-slate-700 dark:text-gray-200 truncate">6 &ndash; 12 Tahun (Anak-Anak)</span>
                            </div>
                            <div class="text-xs font-bold text-slate-800 dark:text-white tabular-nums shrink-0">780 Jiwa <span class="font-medium text-slate-500">(12,1%)</span></div>
                        </div>

                        <div class="flex items-center justify-between gap-3 bg-[#F8FAFC] dark:bg-gray-900 border border-slate-100 dark:border-gray-700 rounded-xl px-4 py-3">
                            <div class="flex items-center gap-3 min-w-0">
                                <span class="w-3 h-3 rounded-full bg-[#F59E0B] shrink-0"></span>
                                <span class="text-xs font-semibold text-slate-700 dark:text-gray-200 truncate">13 &ndash; 17 Tahun (Remaja)</span>
                            </div>
                            <div class="text-xs font-bold text-slate-800 dark:text-white tabular-nums shrink-0">690 Jiwa <span class="font-medium text-slate-500">(10,7%)</span></div>
                        </div>

                        <div class="flex items-center justify-between gap-3 bg-[#F8FAFC] dark:bg-gray-900 border border-slate-100 dark:border-gray-700 rounded-xl px-4 py-3">
                            <div class="flex items-center gap-3 min-w-0">
                                <span class="w-3 h-3 rounded-full bg-[#064E3B] shrink-0"></span>
                                <span class="text-xs font-semibold text-slate-700 dark:text-gray-200 truncate">18 &ndash; 58 Tahun (Dewasa)</span>
                            </div>
                            <div class="text-xs font-bold text-[#064E3B] dark:text-cipetir-gold tabular-nums shrink-0">3.760 Jiwa <span class="font-medium text-slate-500">(58,6%)</span></div>
                        </div>

                        <div class="flex items-center justify-between gap-3 bg-[#F8FAFC] dark:bg-gray-900 border border-slate-100 dark:border-gray-700 rounded-xl px-4 py-3">
                            <div class="flex items-center gap-3 min-w-0">
                                <span class="w-3 h-3 rounded-full bg-[#6366F1] shrink-0"></span>
                                <span class="text-xs font-semibold text-slate-700 dark:text-gray-200 truncate">&gt; 59 Tahun (Lansia)</span>
                            </div>
                            <div class="text-xs font-bold text-slate-800 dark:text-white tabular-nums shrink-0">650 Jiwa <span class="font-medium text-slate-500">(10,1%)</span></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TAB 3: PERKEMBANGAN LAYANAN SURAT -->
            <div x-show="insightTab === 'surat'" x-cloak class="space-y-4">
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                    <div class="p-4 rounded-xl bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 text-center">
                        <span class="text-xs text-gray-500 block">Hari Ini</span>
                        <strong class="text-2xl font-black text-cipetir-green dark:text-cipetir-gold">4 Surat</strong>
                    </div>
                    <div class="p-4 rounded-xl bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 text-center">
                        <span class="text-xs text-gray-500 block">Minggu Ini</span>
                        <strong class="text-2xl font-black">19 Surat</strong>
                    </div>
                    <div class="p-4 rounded-xl bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 text-center">
                        <span class="text-xs text-gray-500 block">Bulan Ini</span>
                        <strong class="text-2xl font-black">84 Surat</strong>
                    </div>
                    <div class="p-4 rounded-xl bg-cipetir-dark text-white text-center">
                        <span class="text-xs text-cipetir-gold block">Total Tahun Ini</span>
                        <strong class="text-2xl font-black">942 Surat</strong>
                    </div>
                </div>
            </div>

            <!-- TAB 4: STATISTIK ARTIKEL -->
            <div x-show="insightTab === 'artikel'" x-cloak class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-xs">
                <div class="p-4 rounded-xl bg-emerald-50 dark:bg-gray-900 border border-emerald-200 dark:border-gray-700">
                    <span class="text-gray-500 block">Total Artikel Terbit</span>
                    <strong class="text-2xl font-black text-cipetir-green dark:text-cipetir-gold">24 Artikel</strong>
                </div>
                <div class="p-4 rounded-xl bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700">
                    <span class="text-gray-500 block">Status Aktif Publikasi</span>
                    <strong class="text-2xl font-black">100% Aktif</strong>
                </div>
                <div class="p-4 rounded-xl bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700">
                    <span class="text-gray-500 block">Bulan Teraktif Publikasi</span>
                    <strong class="text-lg font-black text-amber-600">November 2026</strong>
                </div>
            </div>
        </div>
    </section>

    <!-- 10. TRANSPARANSI APBDES 3 KOLOM + SILPA (Persis Struktur Referensi!) -->
    <section class="bg-gray-100/90 dark:bg-gray-900 py-14 border-y border-gray-200 dark:border-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-wrap items-center justify-between gap-4 mb-8">
                <div>
                    <span class="text-xs font-extrabold uppercase tracking-wider text-cipetir-emerald">Akuntabilitas Keuangan Desa</span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-cipetir-dark dark:text-white mt-0.5">Transparansi APBDes TA 2026</h2>
                </div>
                <a href="{{ route('transparency.apbdes') }}" class="px-4 py-2.5 rounded-xl bg-cipetir-green hover:bg-cipetir-emerald text-white text-xs font-bold transition">
                    Lihat Detail & Bukti Realisasi
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <!-- Pendapatan -->
                <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 border border-gray-200 dark:border-gray-700 shadow-sm space-y-3">
                    <div class="flex justify-between items-center">
                        <h3 class="text-base font-extrabold text-cipetir-green dark:text-cipetir-gold">Pendapatan</h3>
                        <span class="px-2.5 py-0.5 rounded-full bg-emerald-100 text-cipetir-green text-xs font-extrabold">100%</span>
                    </div>
                    <div class="text-xs space-y-1.5">
                        <div class="flex justify-between"><span class="text-gray-500">Anggaran:</span><strong class="text-sm">Rp 1.850.000.000</strong></div>
                        <div class="flex justify-between"><span class="text-gray-500">Realisasi:</span><strong class="text-sm text-cipetir-emerald">Rp 1.850.000.000</strong></div>
                        <div class="flex justify-between"><span class="text-gray-500">Sisa Dana (setelah Belanja):</span><strong class="text-sm">Rp 430.000.000</strong></div>
                    </div>
                    <div class="w-full bg-gray-100 dark:bg-gray-700 h-2.5 rounded-full">
                        <div class="bg-cipetir-emerald h-2.5 rounded-full" style="width: 100%"></div>
                    </div>
                </div>

                <!-- Belanja -->
                <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 border border-gray-200 dark:border-gray-700 shadow-sm space-y-3">
                    <div class="flex justify-between items-center">
                        <h3 class="text-base font-extrabold text-amber-600 dark:text-cipetir-gold">Belanja</h3>
                        <span class="px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-800 text-xs font-extrabold">76.7%</span>
                    </div>
                    <div class="text-xs space-y-1.5">
                        <div class="flex justify-between"><span class="text-gray-500">Anggaran:</span><strong class="text-sm">Rp 1.850.000.000</strong></div>
                        <div class="flex justify-between"><span class="text-gray-500">Realisasi:</span><strong class="text-sm text-amber-600">Rp 1.420.000.000</strong></div>
                        <div class="flex justify-between"><span class="text-gray-500">Belum Terserap:</span><strong class="text-sm">Rp 430.000.000</strong></div>
                    </div>
                    <div class="w-full bg-gray-100 dark:bg-gray-700 h-2.5 rounded-full">
                        <div class="bg-cipetir-gold h-2.5 rounded-full" style="width: 76.7%"></div>
                    </div>
                </div>

                <!-- Pembiayaan -->
                <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 border border-gray-200 dark:border-gray-700 shadow-sm space-y-3">
                    <div class="flex justify-between items-center">
                        <h3 class="text-base font-extrabold text-cipetir-dark dark:text-white">Pembiayaan</h3>
                        <span class="px-2.5 py-0.5 rounded-full bg-gray-100 text-gray-700 text-xs font-extrabold">100%</span>
                    </div>
                    <div class="text-xs space-y-1.5">
                        <div class="flex justify-between"><span class="text-gray-500">Saldo Awal (SiLPA Lalu):</span><strong class="text-sm">Rp 125.000.000</strong></div>
                        <div class="flex justify-between"><span class="text-gray-500">Pengeluaran Pembiayaan:</span><strong class="text-sm">Rp 0</strong></div>
                        <div class="flex justify-between"><span class="text-gray-500">Pembiayaan Netto:</span><strong class="text-sm text-cipetir-emerald">Rp 125.000.000</strong></div>
                    </div>
                    <div class="w-full bg-gray-100 dark:bg-gray-700 h-2.5 rounded-full">
                        <div class="bg-cipetir-dark dark:bg-cipetir-goldLight h-2.5 rounded-full" style="width: 100%"></div>
                    </div>
                </div>
            </div>

            <!-- Banner SiLPA -->
            <div class="bg-cipetir-dark text-white rounded-2xl p-5 border-2 border-cipetir-gold flex flex-wrap items-center justify-between gap-4">
                <span class="text-xs sm:text-sm font-extrabold uppercase tracking-wide text-cipetir-goldLight">
                    SiLPA (Sisa Lebih Perhitungan Anggaran) Berjalan TA 2026
                </span>
                <span class="text-xl sm:text-2xl font-black text-white">Rp 555.000.000</span>
            </div>
        </div>
    </section>

    <!-- 11. SINERGI PROGRAM (Persis Strip Badge Program Nasional & Daerah di Referensi) -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="text-center mb-6">
            <span class="text-xs font-extrabold uppercase tracking-wider text-cipetir-emerald">Integrasi & Kolaborasi</span>
            <h2 class="text-xl font-extrabold text-cipetir-dark dark:text-white mt-0.5">Sinergi Program Pemerintah</h2>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-8 gap-3">
            @foreach(['MBG', 'Kemendes PDTT', 'Simkopdes', 'BUMDesa', 'SP4N Lapor', 'Desa Digital', 'Komdigi', 'Pemkab Sukabumi'] as $prog)
            <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 hover:border-cipetir-gold rounded-xl py-3.5 px-3 text-center shadow-sm transition">
                <span class="text-xs font-extrabold text-cipetir-dark dark:text-cipetir-goldLight">{{ $prog }}</span>
            </div>
            @endforeach
        </div>
    </section>

    <!-- 12. JADWAL BUKA JAM KERJA + LOKASI KANTOR + PETA WILAYAH DESA (3 Kolom Persis Referensi!) -->
    <section id="peta-desa" class="bg-gray-100/90 dark:bg-gray-900 py-14 border-t border-gray-200 dark:border-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-6">
            <!-- Jadwal Buka Jam Kerja Pelayanan (4 Kolom) -->
            <div class="lg:col-span-4 bg-white dark:bg-gray-800 rounded-2xl p-6 border border-gray-200 dark:border-gray-700 shadow-sm">
                <h3 class="text-base font-extrabold text-cipetir-dark dark:text-white mb-4">Jadwal Buka Jam Kerja Pelayanan</h3>
                <div class="overflow-hidden rounded-xl border border-gray-200 dark:border-gray-700">
                    <table class="w-full text-xs text-left">
                        <thead class="bg-cipetir-green text-white font-bold">
                            <tr>
                                <th class="px-3.5 py-2.5">Hari</th>
                                <th class="px-3.5 py-2.5">Masuk</th>
                                <th class="px-3.5 py-2.5">Keluar</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-700 font-semibold">
                            <tr><td class="px-3.5 py-2">Senin</td><td class="px-3.5 py-2">08:00</td><td class="px-3.5 py-2">16:00</td></tr>
                            <tr><td class="px-3.5 py-2">Selasa</td><td class="px-3.5 py-2">08:00</td><td class="px-3.5 py-2">16:00</td></tr>
                            <tr><td class="px-3.5 py-2">Rabu</td><td class="px-3.5 py-2">08:00</td><td class="px-3.5 py-2">16:00</td></tr>
                            <tr><td class="px-3.5 py-2">Kamis</td><td class="px-3.5 py-2">08:00</td><td class="px-3.5 py-2">16:00</td></tr>
                            <tr><td class="px-3.5 py-2">Jumat</td><td class="px-3.5 py-2">08:00</td><td class="px-3.5 py-2">16:30</td></tr>
                            <tr class="bg-red-50/70 dark:bg-red-950/30"><td class="px-3.5 py-2 text-red-600">Sabtu</td><td class="px-3.5 py-2 font-extrabold text-red-600">LIBUR</td><td class="px-3.5 py-2 font-extrabold text-red-600">LIBUR</td></tr>
                            <tr class="bg-red-50/70 dark:bg-red-950/30"><td class="px-3.5 py-2 text-red-600">Minggu</td><td class="px-3.5 py-2 font-extrabold text-red-600">LIBUR</td><td class="px-3.5 py-2 font-extrabold text-red-600">LIBUR</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Peta 1: Lokasi Kantor Desa Cipetir (4 Kolom) -->
            <div class="lg:col-span-4 bg-white dark:bg-gray-800 rounded-2xl p-6 border border-gray-200 dark:border-gray-700 shadow-sm flex flex-col justify-between">
                <div class="mb-3">
                    <span class="text-[11px] font-bold text-cipetir-emerald uppercase">Titik Pelayanan</span>
                    <h3 class="text-base font-extrabold text-cipetir-dark dark:text-white">Lokasi Kantor DESA CIPETIR</h3>
                </div>
                <div class="w-full h-64 rounded-xl overflow-hidden border border-gray-200 dark:border-gray-700">
                    <iframe 
                        src="https://www.openstreetmap.org/export/embed.html?bbox=106.9050%2C-6.8620%2C106.9250%2C-6.8480&layer=mapnik&marker=-6.8550%2C106.9150" 
                        class="w-full h-full border-0" loading="lazy" title="Lokasi Kantor Desa Cipetir"
                    ></iframe>
                </div>
            </div>

            <!-- Peta 2: Peta Wilayah Desa Cipetir (4 Kolom) -->
            <div class="lg:col-span-4 bg-white dark:bg-gray-800 rounded-2xl p-6 border border-gray-200 dark:border-gray-700 shadow-sm flex flex-col justify-between">
                <div class="mb-3">
                    <span class="text-[11px] font-bold text-cipetir-emerald uppercase">Batas Administratif</span>
                    <h3 class="text-base font-extrabold text-cipetir-dark dark:text-white">Peta Wilayah DESA CIPETIR</h3>
                </div>
                <div class="w-full h-64 rounded-xl overflow-hidden border border-gray-200 dark:border-gray-700">
                    <iframe 
                        src="https://www.openstreetmap.org/export/embed.html?bbox=106.8750%2C-6.8850%2C106.9550%2C-6.8250&layer=mapnik&marker=-6.8550%2C106.9150" 
                        class="w-full h-full border-0" loading="lazy" title="Peta Wilayah Desa Cipetir"
                    ></iframe>
                </div>
            </div>
        </div>
    </section>

    <!-- MODAL DETAIL APARATUR (Saat kartu aparatur diketuk) -->
    <div x-show="selectedAparatur" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/70 backdrop-blur-sm">
        <div @click.away="selectedAparatur = null" class="bg-white dark:bg-gray-900 rounded-2xl max-w-md w-full p-6 shadow-2xl border-t-4 border-cipetir-gold">
            <template x-if="selectedAparatur">
                <div class="text-center space-y-3">
                    <div class="w-20 h-20 mx-auto rounded-2xl bg-cipetir-green text-cipetir-gold font-black text-2xl flex items-center justify-center shadow-lg">
                        DC
                    </div>
                    <span class="px-3 py-1 rounded-full bg-amber-100 text-amber-800 text-xs font-extrabold" x-text="selectedAparatur.nip"></span>
                    <h3 class="text-lg font-extrabold text-cipetir-dark dark:text-white" x-text="selectedAparatur.name"></h3>
                    <p class="text-sm font-bold text-cipetir-emerald dark:text-cipetir-gold" x-text="selectedAparatur.role"></p>
                    <p class="text-xs text-gray-600 dark:text-gray-300 leading-relaxed pt-2 border-t border-gray-100 dark:border-gray-800" x-text="selectedAparatur.tugas"></p>
                    <button @click="selectedAparatur = null" class="mt-4 w-full py-2.5 rounded-xl bg-cipetir-dark text-white text-xs font-bold">
                        Tutup Detail
                    </button>
                </div>
            </template>
        </div>
    </div>

</div>
@endsection