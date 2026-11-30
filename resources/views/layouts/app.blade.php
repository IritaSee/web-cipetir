<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Desa Cipetir - Website Resmi Pemerintah Desa | Kec. Kadudampit, Kab. Sukabumi')</title>
    
    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS & Alpine.js -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        cipetir: {
                            green: '#064E3B',      // Hijau Tua Sukabumi
                            emerald: '#15803D',    // Hijau Utama
                            gold: '#EAB308',       // Kuning Emas
                            goldLight: '#FACC15',  // Kuning Cerah
                            dark: '#111827',       // Hitam Karbon
                        }
                    }
                }
            }
        }
    </script>
    <style>
        [x-cloak] { display: none !important; }
        @keyframes marquee {
            0% { transform: translateX(100%); }
            100% { transform: translateX(-100%); }
        }
        .animate-marquee {
            display: inline-block;
            white-space: nowrap;
            animation: marquee 32s linear infinite;
        }
        .animate-marquee:hover {
            animation-play-state: paused;
        }
        .high-contrast {
            filter: contrast(130%);
        }
        .highlight-links a, .highlight-links button {
            outline: 2px dashed #EAB308 !important;
            background-color: rgba(234, 179, 8, 0.15) !important;
        }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>
<body 
    x-data="{
        fontSize: 100,
        highContrast: false,
        darkMode: false,
        highlightLinks: false,
        readingGuide: false,
        guideY: 200,
        a11yOpen: false,
        surveyOpen: false,
        surveyRating: '',
        surveyNote: '',
        surveySent: false,
        clockText: '',
        initApp() {
            const updateClock = () => {
                const now = new Date();
                const dateStr = now.toLocaleDateString('id-ID', { weekday: 'long', day: '2-digit', month: 'long', year: 'numeric' });
                const timeStr = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' }).replace(/\./g, ':');
                this.clockText = `${dateStr} | ${timeStr} WIB`;
            };
            updateClock();
            setInterval(updateClock, 1000);
            this.$watch('fontSize', val => document.documentElement.style.fontSize = val + '%');
            this.$watch('darkMode', val => document.documentElement.classList.toggle('dark', val));
        }
    }"
    x-init="initApp()"
    @mousemove.window="if(readingGuide) guideY = $event.clientY"
    :class="{ 'high-contrast': highContrast, 'highlight-links': highlightLinks }"
    class="bg-gray-50 dark:bg-gray-950 text-cipetir-dark dark:text-gray-100 antialiased flex flex-col min-h-screen transition-colors"
>

    <!-- GARIS PANDUAN BACA (Difabel Tools) -->
    <div 
        x-show="readingGuide" 
        x-cloak 
        :style="`top: ${guideY}px`" 
        class="fixed left-0 right-0 h-1.5 bg-cipetir-gold/80 border-y border-black z-[100] pointer-events-none shadow-md"
    ></div>

    <!-- TOP BAR: Jam Real-Time & Login Portal -->
    <div class="bg-cipetir-dark text-gray-200 text-xs py-2 border-b border-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-wrap justify-between items-center gap-2">
            <div class="flex items-center gap-3">
                <span class="font-semibold text-cipetir-goldLight" x-text="clockText">Memuat waktu...</span>
                <span class="hidden md:inline text-gray-600">|</span>
                <span class="hidden md:inline text-gray-300">Kec. Kadudampit, Kab. Sukabumi, Jawa Barat</span>
            </div>
            <div class="flex items-center gap-3">
                <button @click="surveyOpen = true" class="text-gray-300 hover:text-cipetir-gold transition hidden sm:inline">
                    Bagaimana pelayanan kami? <strong class="text-cipetir-gold underline">Survey Kepuasan</strong>
                </button>
                <a href="/admin" class="bg-cipetir-gold hover:bg-cipetir-goldLight text-cipetir-dark font-extrabold px-3 py-1 rounded text-[11px] tracking-wide transition">
                    LOGIN PORTAL
                </a>
            </div>
        </div>
    </div>

    <!-- MAIN NAVBAR -->
    <header x-data="{ mobileOpen: false }" class="bg-cipetir-green text-white sticky top-0 z-50 shadow-xl border-b-4 border-cipetir-gold">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <!-- Logo Desa -->
                <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                    <div class="w-12 h-12 rounded-2xl bg-cipetir-gold text-cipetir-dark font-black flex flex-col items-center justify-center shadow-lg border-2 border-white/30 group-hover:scale-105 transition">
                        <span class="text-base leading-none">DC</span>
                        <span class="text-[8px] font-extrabold tracking-widest mt-0.5">DESA</span>
                    </div>
                    <div>
                        <span class="block font-extrabold text-lg sm:text-xl tracking-tight leading-none text-white">DESA CIPETIR</span>
                        <span class="block text-[10px] sm:text-[11px] text-cipetir-goldLight font-semibold tracking-wider uppercase mt-1">
                            KEC. KADUDAMPIT, KAB. SUKABUMI • PROV. JAWA BARAT
                        </span>
                    </div>
                </a>

                <!-- Menu Navigasi Desktop -->
                <nav class="hidden xl:flex items-center gap-6 text-[13px] font-bold">
                    <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'text-cipetir-goldLight border-b-2 border-cipetir-gold pb-1' : 'hover:text-cipetir-goldLight transition' }}">
                        Beranda
                    </a>
                    
                    <!-- Dropdown Profil Desa -->
                    <div x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false" class="relative">
                        <button class="flex items-center gap-1 py-2 {{ request()->routeIs('pages.*') ? 'text-cipetir-goldLight' : 'hover:text-cipetir-goldLight transition' }}">
                            <span>Profil Desa</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <div x-show="open" x-cloak x-transition class="absolute left-0 mt-0 w-52 bg-white text-cipetir-dark rounded-xl shadow-2xl py-2 border border-gray-100">
                            <a href="{{ route('pages.profile') }}" class="block px-4 py-2 text-xs font-bold hover:bg-emerald-50 hover:text-cipetir-emerald">Sejarah Desa</a>
                            <a href="{{ route('pages.profile') }}" class="block px-4 py-2 text-xs font-bold hover:bg-emerald-50 hover:text-cipetir-emerald">Visi & Misi</a>
                            <a href="{{ route('pages.structures') }}" class="block px-4 py-2 text-xs font-bold hover:bg-emerald-50 hover:text-cipetir-emerald">Struktur Desa</a>
                            <a href="{{ route('pages.structures') }}" class="block px-4 py-2 text-xs font-bold hover:bg-emerald-50 hover:text-cipetir-emerald">Lembaga Desa</a>
                        </div>
                    </div>

                    <a href="{{ route('pages.profile') }}" class="hover:text-cipetir-goldLight transition">Berita</a>
                    <a href="{{ route('potentials.index') }}" class="{{ request()->routeIs('potentials.*') ? 'text-cipetir-goldLight border-b-2 border-cipetir-gold pb-1' : 'hover:text-cipetir-goldLight transition' }}">
                        Lapak
                    </a>
                    <a href="{{ route('services.index') }}" class="{{ request()->routeIs('services.*') ? 'text-cipetir-goldLight border-b-2 border-cipetir-gold pb-1' : 'hover:text-cipetir-goldLight transition' }}">
                        Layanan
                    </a>
                    <a href="{{ route('transparency.apbdes') }}" class="{{ request()->routeIs('transparency.apbdes') ? 'text-cipetir-goldLight border-b-2 border-cipetir-gold pb-1' : 'hover:text-cipetir-goldLight transition' }}">
                        APBDes
                    </a>
                    <a href="{{ route('transparency.stats') }}" class="{{ request()->routeIs('transparency.stats') ? 'text-cipetir-goldLight border-b-2 border-cipetir-gold pb-1' : 'hover:text-cipetir-goldLight transition' }}">
                        Sensus
                    </a>
                    <a href="{{ route('galleries.index') }}" class="{{ request()->routeIs('galleries.*') ? 'text-cipetir-goldLight border-b-2 border-cipetir-gold pb-1' : 'hover:text-cipetir-goldLight transition' }}">
                        Galeri
                    </a>
                </nav>

                <!-- Tombol Mobile -->
                <button @click="mobileOpen = !mobileOpen" class="xl:hidden p-2 rounded-xl bg-cipetir-dark/40 text-cipetir-gold">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path x-show="!mobileOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        <path x-show="mobileOpen" x-cloak stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div x-show="mobileOpen" x-cloak class="xl:hidden bg-cipetir-dark border-t border-gray-800 px-4 pt-3 pb-6 space-y-1.5 text-sm font-semibold">
            <a href="{{ route('home') }}" class="block py-2 px-3 rounded-lg text-cipetir-gold">Beranda</a>
            <a href="{{ route('pages.profile') }}" class="block py-2 px-3 rounded-lg text-gray-200 hover:bg-gray-900">Profil & Berita Desa</a>
            <a href="{{ route('pages.structures') }}" class="block py-2 px-3 rounded-lg text-gray-200 hover:bg-gray-900">Struktur & Lembaga Desa</a>
            <a href="{{ route('services.index') }}" class="block py-2 px-3 rounded-lg text-gray-200 hover:bg-gray-900">Layanan Administrasi</a>
            <a href="{{ route('potentials.index') }}" class="block py-2 px-3 rounded-lg text-gray-200 hover:bg-gray-900">Lapak & Potensi Desa</a>
            <a href="{{ route('transparency.apbdes') }}" class="block py-2 px-3 rounded-lg text-gray-200 hover:bg-gray-900">Transparansi APBDes</a>
            <a href="{{ route('transparency.stats') }}" class="block py-2 px-3 rounded-lg text-gray-200 hover:bg-gray-900">Sensus Penduduk</a>
            <a href="{{ route('galleries.index') }}" class="block py-2 px-3 rounded-lg text-gray-200 hover:bg-gray-900">Galeri</a>
            <a href="{{ route('complaints.index') }}" class="block mt-3 text-center bg-cipetir-gold text-cipetir-dark font-extrabold py-3 rounded-xl">Lapor Pengaduan Warga</a>
        </div>
    </header>

    <!-- MAIN CONTENT -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- FOOTER (Persis Referensi: 4 Kolom + Statistik Pengunjung + Bottom Bar) -->
    <footer class="bg-cipetir-dark text-gray-300 border-t-4 border-cipetir-gold">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <!-- Identitas -->
            <div>
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-11 h-11 rounded-xl bg-cipetir-gold text-cipetir-dark font-black flex items-center justify-center text-base">DC</div>
                    <div>
                        <span class="block font-extrabold text-white text-base leading-none">Desa Cipetir</span>
                        <span class="block text-[11px] text-cipetir-gold font-bold uppercase mt-1">CIPETIR • SUKABUMI</span>
                    </div>
                </div>
                <p class="text-xs text-gray-400 leading-relaxed">
                    Portal informasi dan layanan digital administrasi pemerintahan desa. Membangun wilayah mandiri, transparan, dan inovatif melalui pemanfaatan teknologi informasi untuk pelayanan masyarakat yang lebih baik.
                </p>
            </div>

            <!-- Hubungi Kami -->
            <div>
                <h4 class="text-white text-sm font-extrabold uppercase tracking-wider mb-4 border-l-4 border-cipetir-gold pl-3">Hubungi Kami</h4>
                <ul class="space-y-2 text-xs text-gray-400">
                    <li>Jl. Raya Cipetir, Kec. Kadudampit</li>
                    <li>Kab. Sukabumi, Prov. Jawa Barat 43153</li>
                    <li>Telp: <span class="text-white font-semibold">(0266) 123-456</span></li>
                    <li>WA: <a href="https://wa.me/6281234567890" target="_blank" class="text-cipetir-gold hover:underline font-semibold">+62 812-3456-7890 (Chat WA)</a></li>
                    <li>Email: <span class="text-white">pemdes@cipetir-sukabumi.desa.id</span></li>
                </ul>
            </div>

            <!-- Media Sosial & Tautan -->
            <div>
                <h4 class="text-white text-sm font-extrabold uppercase tracking-wider mb-4 border-l-4 border-cipetir-gold pl-3">Media Sosial</h4>
                <p class="text-xs text-gray-400 leading-relaxed mb-4">
                    Ikuti kami untuk mendapatkan update berita, transparansi anggaran, dan kegiatan terbaru Desa Cipetir.
                </p>
                <div class="flex flex-wrap gap-2">
                    <a href="#" class="px-3 py-1.5 rounded-lg bg-gray-800 hover:bg-cipetir-gold hover:text-cipetir-dark text-xs font-bold transition">Instagram</a>
                    <a href="#" class="px-3 py-1.5 rounded-lg bg-gray-800 hover:bg-cipetir-gold hover:text-cipetir-dark text-xs font-bold transition">Facebook</a>
                    <a href="#" class="px-3 py-1.5 rounded-lg bg-gray-800 hover:bg-cipetir-gold hover:text-cipetir-dark text-xs font-bold transition">YouTube</a>
                </div>
            </div>

            <!-- Statistik Pengunjung -->
            <div>
                <h4 class="text-white text-sm font-extrabold uppercase tracking-wider mb-4 border-l-4 border-cipetir-gold pl-3">Statistik Pengunjung</h4>
                <div class="bg-gray-900 border border-gray-800 rounded-xl p-4 space-y-2 text-xs">
                    <div class="flex justify-between">
                        <span class="text-gray-400 flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-emerald-400 animate-ping"></span> Sedang Online</span>
                        <span class="font-extrabold text-cipetir-gold">1</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-400">Hari Ini</span>
                        <span class="font-bold text-white">24</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-400">Minggu Ini</span>
                        <span class="font-bold text-white">148</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-400">Bulan Ini</span>
                        <span class="font-bold text-white">619</span>
                    </div>
                    <div class="flex justify-between pt-2 border-t border-gray-800">
                        <span class="text-gray-400">Tahun Ini</span>
                        <span class="font-extrabold text-emerald-400">4,914</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-black/60 py-4 border-t border-gray-800">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row justify-between items-center gap-3 text-xs text-gray-500">
                <div class="flex gap-3">
                    <a href="#" class="hover:text-cipetir-gold">Kebijakan Privasi</a>
                    <span>|</span>
                    <a href="#" class="hover:text-cipetir-gold">Ketentuan Hukum</a>
                    <span>|</span>
                    <a href="#" class="hover:text-cipetir-gold">Aturan Desa</a>
                </div>
                <p>&copy; {{ date('Y') }} <strong class="text-gray-300">DESA CIPETIR KAB. SUKABUMI</strong>. All Rights Reserved.</p>
                <div class="flex gap-4 font-semibold">
                    <a href="{{ route('home') }}" class="hover:text-cipetir-gold">Beranda</a>
                    <a href="{{ route('pages.structures') }}" class="hover:text-cipetir-gold">Aparatur</a>
                    <a href="{{ route('pages.profile') }}" class="hover:text-cipetir-gold">Berita</a>
                    <a href="{{ route('complaints.index') }}" class="hover:text-cipetir-gold">Lapor</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- FLOATING WIDGETS: Survey Kepuasan, Difabel Tools & WA/Email -->
    <div class="fixed bottom-4 left-4 z-50">
        <button 
            @click="surveyOpen = true"
            class="bg-cipetir-green hover:bg-cipetir-emerald text-white border-2 border-cipetir-gold px-3.5 py-2.5 rounded-2xl shadow-xl text-xs font-bold flex items-center gap-2 transition"
        >
            <span class="text-base">😊</span>
            <div class="text-left leading-tight">
                <span class="block text-[10px] text-emerald-200">Bagaimana pelayanan kami?</span>
                <span class="block text-cipetir-goldLight font-extrabold">Survey Kepuasan</span>
            </div>
        </button>
    </div>

    <div class="fixed bottom-4 right-4 z-50 flex flex-col items-end gap-2.5">
        <!-- Panel Difabel Tools (Sama Persis Referensi) -->
        <div x-show="a11yOpen" x-cloak x-transition class="bg-white dark:bg-gray-900 text-cipetir-dark dark:text-white rounded-2xl shadow-2xl border-2 border-cipetir-gold p-4 w-64 space-y-2 text-xs">
            <div class="flex justify-between items-center pb-2 border-b border-gray-200 dark:border-gray-700">
                <span class="font-extrabold text-cipetir-green dark:text-cipetir-gold uppercase">Difabel Tools</span>
                <span class="text-[11px] font-bold text-gray-500">Ukuran font: <strong x-text="fontSize + '%'"></strong></span>
            </div>
            <button @click="highContrast = !highContrast" :class="highContrast ? 'bg-cipetir-gold text-cipetir-dark' : 'bg-gray-100 dark:bg-gray-800'" class="w-full text-left px-3 py-2 rounded-lg font-bold flex justify-between">
                <span>Kontras</span><span x-text="highContrast ? 'ON' : 'OFF'"></span>
            </button>
            <button @click="darkMode = !darkMode" :class="darkMode ? 'bg-cipetir-gold text-cipetir-dark' : 'bg-gray-100 dark:bg-gray-800'" class="w-full text-left px-3 py-2 rounded-lg font-bold flex justify-between">
                <span>Mode Gelap</span><span x-text="darkMode ? 'ON' : 'OFF'"></span>
            </button>
            <div class="grid grid-cols-3 gap-1.5">
                <button @click="fontSize = Math.min(125, fontSize + 5)" class="px-2 py-2 rounded-lg bg-gray-100 dark:bg-gray-800 hover:bg-emerald-100 font-extrabold text-center">A+ Perbesar</button>
                <button @click="fontSize = 100" class="px-2 py-2 rounded-lg bg-gray-100 dark:bg-gray-800 hover:bg-emerald-100 font-extrabold text-center">Aa Standar</button>
                <button @click="fontSize = Math.max(85, fontSize - 5)" class="px-2 py-2 rounded-lg bg-gray-100 dark:bg-gray-800 hover:bg-emerald-100 font-extrabold text-center">A- Perkecil</button>
            </div>
            <button @click="highlightLinks = !highlightLinks" :class="highlightLinks ? 'bg-cipetir-gold text-cipetir-dark' : 'bg-gray-100 dark:bg-gray-800'" class="w-full text-left px-3 py-2 rounded-lg font-bold flex justify-between">
                <span>Stabilo Link</span><span x-text="highlightLinks ? 'ON' : 'OFF'"></span>
            </button>
            <button @click="readingGuide = !readingGuide" :class="readingGuide ? 'bg-cipetir-gold text-cipetir-dark' : 'bg-gray-100 dark:bg-gray-800'" class="w-full text-left px-3 py-2 rounded-lg font-bold flex justify-between">
                <span>Garis Panduan</span><span x-text="readingGuide ? 'ON' : 'OFF'"></span>
            </button>
            <button @click="fontSize = 100; highContrast = false; darkMode = false; highlightLinks = false; readingGuide = false" class="w-full text-center py-1.5 text-red-600 font-extrabold hover:underline">
                Reset Semua
            </button>
        </div>

        <div class="flex items-center gap-2">
            <button @click="a11yOpen = !a11yOpen" class="bg-cipetir-dark hover:bg-gray-800 text-cipetir-gold border-2 border-cipetir-gold px-3.5 py-2.5 rounded-full shadow-lg font-extrabold text-xs flex items-center gap-1.5 transition">
                <span>♿ Difabel Tools</span>
            </button>
            <a href="https://wa.me/6281234567890" target="_blank" title="Hubungi Kami via WA" class="bg-cipetir-emerald hover:bg-green-600 text-white px-3.5 py-2.5 rounded-full shadow-lg border-2 border-white text-xs font-extrabold transition">
                Chat WA
            </a>
        </div>
    </div>

    <!-- MODAL SURVEY KEPUASAN MASYARAKAT -->
    <div x-show="surveyOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/70 backdrop-blur-sm">
        <div @click.away="surveyOpen = false" class="bg-white dark:bg-gray-900 rounded-2xl max-w-md w-full p-6 shadow-2xl border-t-4 border-cipetir-gold">
            <div class="flex justify-between items-center pb-3 border-b border-gray-100 dark:border-gray-800">
                <h3 class="text-base font-extrabold text-cipetir-dark dark:text-white">Indeks Kepuasan Masyarakat</h3>
                <button @click="surveyOpen = false" class="text-gray-400 hover:text-cipetir-dark text-lg font-bold">&times;</button>
            </div>
            <template x-if="!surveySent">
                <div class="mt-4 space-y-4">
                    <p class="text-xs text-gray-600 dark:text-gray-300">Bagaimana penilaian Anda terhadap kualitas pelayanan informasi & administrasi Pemerintah Desa Cipetir?</p>
                    <div class="grid grid-cols-2 gap-2.5 text-xs font-bold">
                        <button @click="surveyRating = 'Sangat Puas'" :class="surveyRating === 'Sangat Puas' ? 'bg-cipetir-green text-white border-cipetir-gold' : 'bg-gray-50 dark:bg-gray-800'" class="p-3 rounded-xl border text-center transition">😍 Sangat Puas</button>
                        <button @click="surveyRating = 'Puas'" :class="surveyRating === 'Puas' ? 'bg-cipetir-green text-white border-cipetir-gold' : 'bg-gray-50 dark:bg-gray-800'" class="p-3 rounded-xl border text-center transition">🙂 Puas</button>
                        <button @click="surveyRating = 'Cukup'" :class="surveyRating === 'Cukup' ? 'bg-cipetir-green text-white border-cipetir-gold' : 'bg-gray-50 dark:bg-gray-800'" class="p-3 rounded-xl border text-center transition">😐 Cukup</button>
                        <button @click="surveyRating = 'Kurang'" :class="surveyRating === 'Kurang' ? 'bg-cipetir-green text-white border-cipetir-gold' : 'bg-gray-50 dark:bg-gray-800'" class="p-3 rounded-xl border text-center transition">🙁 Kurang</button>
                    </div>
                    <textarea x-model="surveyNote" rows="2" placeholder="Saran atau masukan singkat (opsional)..." class="w-full px-3 py-2 rounded-xl border border-gray-300 dark:border-gray-700 dark:bg-gray-800 text-xs outline-none"></textarea>
                    <button @click="if(surveyRating) surveySent = true" class="w-full bg-cipetir-gold hover:bg-cipetir-goldLight text-cipetir-dark font-extrabold text-xs py-3 rounded-xl transition">
                        Kirim Penilaian
                    </button>
                </div>
            </template>
            <template x-if="surveySent">
                <div class="py-6 text-center space-y-2">
                    <span class="text-3xl">✅</span>
                    <p class="text-sm font-extrabold text-cipetir-green dark:text-cipetir-gold">Terima Kasih Atas Penilaian Anda!</p>
                    <p class="text-xs text-gray-500">Masukan warga sangat berarti bagi peningkatan mutu layanan Desa Cipetir.</p>
                </div>
            </template>
        </div>
    </div>

</body>
</html>