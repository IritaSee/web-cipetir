@extends('layouts.app')

@section('title', 'Profil & Berita Desa - Desa Cipetir Kab. Sukabumi')

@section('content')
@php
    $pages = [
        [
            'id' => 1,
            'category' => 'Berita Desa',
            'title' => 'Musyawarah Perencanaan Pembangunan Desa (Musrenbangdes) TA 2027',
            'slug' => 'musrenbangdes-ta-2027',
            'body' => 'Pemerintah Desa Cipetir bersama BPD, tokoh masyarakat, dan perwakilan ketua RT/RW menggelar Musrenbangdes untuk menyepakati skala prioritas pembangunan infrastruktur jalan lingkungan, rehabilitasi saluran irigasi pertanian, serta penguatan permodalan BUMDes dan UMKM lokal.',
            'header_img' => 'https://images.unsplash.com/photo-1517048676732-d65bc937f952?auto=format&fit=crop&w=900&q=80',
            'event_date' => '25 Nov 2026',
            'location' => 'Aula Kantor Desa Cipetir',
        ],
        [
            'id' => 2,
            'category' => 'Agenda Kegiatan',
            'title' => 'Gerakan Jumat Bersih & Normalisasi Saluran Air Kedusunan Cipetir Wetan',
            'slug' => 'gerakan-jumat-bersih-cipetir-wetan',
            'body' => 'Mengantisipasi puncak musim penghujan di wilayah lereng Kadudampit, perangkat desa bersama Karang Taruna Tunas Cipetir dan warga melaksanakan kerja bakti pembersihan drainase serta penanaman pohon penahan erosi di sepanjang tebing jalan desa.',
            'header_img' => 'https://images.unsplash.com/photo-1593113598332-cd288d649433?auto=format&fit=crop&w=900&q=80',
            'event_date' => '20 Nov 2026',
            'location' => 'RW 03 & RW 04 Cipetir Wetan',
        ],
        [
            'id' => 3,
            'category' => 'Pengumuman',
            'title' => 'Jadwal Pelayanan Posyandu Balita & Pemeriksaan Kesehatan Lansia',
            'slug' => 'jadwal-posyandu-balita-lansia',
            'body' => 'Diberitahukan kepada seluruh warga Desa Cipetir agar membawa buku KIA pada pelaksanaan Posyandu rutin bulanan yang disertai pemberian makanan tambahan (PMT) bergizi, pengukuran antropometri digital, serta pemeriksaan tekanan darah gratis bagi lansia.',
            'header_img' => 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?auto=format&fit=crop&w=900&q=80',
            'event_date' => '15 Nov 2026',
            'location' => 'Posyandu Melati 1 - 6 Desa Cipetir',
        ],
        [
            'id' => 4,
            'category' => 'Berita Desa',
            'title' => 'Digitalisasi Pelayanan Surat & Keterbukaan APBDes Melalui Portal Resmi Desa',
            'slug' => 'digitalisasi-pelayanan-surat-apbdes',
            'body' => 'Pemerintah Desa Cipetir resmi meluncurkan portal informasi dan layanan daring untuk mempermudah masyarakat mengecek persyaratan surat administrasi, memantau realisasi APBDes secara transparan, dan menyampaikan aduan melalui sistem kode tiket.',
            'header_img' => 'https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=900&q=80',
            'event_date' => '10 Nov 2026',
            'location' => 'Kantor Desa Cipetir',
        ],
    ];
@endphp

<div x-data="{
    selectedCategory: 'Semua',
    selectedArticle: null,
    pages: @js($pages),
    get categories() {
        return ['Semua', ...new Set(this.pages.map(p => p.category))];
    },
    get filteredPages() {
        if (this.selectedCategory === 'Semua') return this.pages;
        return this.pages.filter(p => p.category === this.selectedCategory);
    }
}">
    <!-- Header Banner -->
    <section class="bg-gradient-to-br from-cipetir-green via-cipetir-green to-cipetir-dark text-white py-12 border-b-4 border-cipetir-gold">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center gap-2 text-xs text-emerald-200 mb-3">
                <a href="{{ route('home') }}" class="hover:text-cipetir-gold">Beranda</a>
                <span>/</span>
                <span class="text-cipetir-goldLight font-bold">Profil & Berita Desa</span>
            </div>
            <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight">Profil, Visi Misi & Kabar Desa</h1>
            <p class="text-sm sm:text-base text-emerald-100 max-w-2xl mt-2">
                Gambaran umum wilayah, sejarah singkat, arah kebijakan pembangunan, serta publikasi kegiatan resmi Pemerintah Desa Cipetir, Kecamatan Kadudampit.
            </p>
        </div>
    </section>

    <!-- Sejarah, Geografis & Visi Misi -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <!-- Kiri: Sejarah & Geografis -->
            <div class="lg:col-span-7 bg-white dark:bg-gray-800 rounded-2xl p-6 sm:p-8 border border-gray-200 dark:border-gray-700 shadow-sm space-y-4">
                <span class="px-3 py-1 rounded-full text-xs font-extrabold bg-emerald-100 text-cipetir-green">Sejarah & Wilayah</span>
                <h2 class="text-2xl font-extrabold text-cipetir-dark dark:text-white">Desa Agraris di Kaki Gunung Gede Pangrango</h2>
                <p class="text-xs sm:text-sm text-gray-600 dark:text-gray-300 leading-relaxed">
                    Desa Cipetir merupakan salah satu desa di wilayah Kecamatan Kadudampit, Kabupaten Sukabumi, Provinsi Jawa Barat. Berada di kawasan dataran tinggi yang subur dan berhawa sejuk, mayoritas masyarakat Desa Cipetir menggantungkan mata pencaharian pada sektor pertanian hortikultura, perkebunan, peternakan, serta usaha mikro pengolahan hasil bumi.
                </p>
                <p class="text-xs sm:text-sm text-gray-600 dark:text-gray-300 leading-relaxed">
                    Dengan dukungan empat kedusunan dan enam belas Rukun Tetangga, Pemerintah Desa Cipetir terus mendorong transformasi tata kelola pemerintahan yang bersih, akuntabel, serta pelayanan administrasi publik berbasis digital.
                </p>

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 pt-4 border-t border-gray-100 dark:border-gray-700">
                    <div>
                        <span class="text-[11px] text-gray-400 block">Kecamatan</span>
                        <strong class="text-xs sm:text-sm text-cipetir-dark dark:text-white">Kadudampit</strong>
                    </div>
                    <div>
                        <span class="text-[11px] text-gray-400 block">Kabupaten</span>
                        <strong class="text-xs sm:text-sm text-cipetir-dark dark:text-white">Sukabumi</strong>
                    </div>
                    <div>
                        <span class="text-[11px] text-gray-400 block">Provinsi</span>
                        <strong class="text-xs sm:text-sm text-cipetir-dark dark:text-white">Jawa Barat</strong>
                    </div>
                    <div>
                        <span class="text-[11px] text-gray-400 block">Kode Pos</span>
                        <strong class="text-xs sm:text-sm text-cipetir-dark dark:text-white">43153</strong>
                    </div>
                </div>
            </div>

            <!-- Kanan: Visi & Misi -->
            <div class="lg:col-span-5 bg-cipetir-dark text-white rounded-2xl p-6 sm:p-8 border-t-4 border-cipetir-gold shadow-lg space-y-6">
                <div>
                    <span class="text-xs font-extrabold uppercase tracking-wider text-cipetir-gold">Visi Desa Cipetir</span>
                    <blockquote class="mt-2 text-sm sm:text-base font-bold italic text-gray-100 leading-relaxed border-l-4 border-cipetir-emerald pl-4">
                        "Terwujudnya Desa Cipetir yang Religius, Mandiri, Transparan, dan Sejahtera Berbasis Pertanian serta Ekonomi Kreatif."
                    </blockquote>
                </div>

                <div>
                    <span class="text-xs font-extrabold uppercase tracking-wider text-cipetir-gold block mb-3">Misi Pembangunan</span>
                    <ul class="space-y-2.5 text-xs text-gray-300">
                        <li class="flex items-start gap-2.5">
                            <span class="w-5 h-5 rounded-full bg-cipetir-gold text-cipetir-dark font-extrabold text-[11px] flex items-center justify-center shrink-0 mt-0.5">1</span>
                            <span>Menyelenggarakan pelayanan publik yang cepat, mudah, ramah, dan bebas pungutan.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="w-5 h-5 rounded-full bg-cipetir-gold text-cipetir-dark font-extrabold text-[11px] flex items-center justify-center shrink-0 mt-0.5">2</span>
                            <span>Memperkuat infrastruktur jalan desa, jaringan irigasi pertanian, dan sanitasi lingkungan.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="w-5 h-5 rounded-full bg-cipetir-gold text-cipetir-dark font-extrabold text-[11px] flex items-center justify-center shrink-0 mt-0.5">3</span>
                            <span>Mengembangkan kemandirian UMKM dan unit usaha BUMDes berbasis potensi lokal.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="w-5 h-5 rounded-full bg-cipetir-gold text-cipetir-dark font-extrabold text-[11px] flex items-center justify-center shrink-0 mt-0.5">4</span>
                            <span>Meningkatkan kualitas kesehatan keluarga, Posyandu, dan pemberdayaan pemuda desa.</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Berita, Agenda & Pengumuman Desa -->
    <section class="bg-gray-100/80 dark:bg-gray-900 py-12 border-t border-gray-200 dark:border-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-wrap items-end justify-between gap-4 mb-8">
                <div>
                    <span class="text-xs font-extrabold uppercase tracking-wider text-cipetir-emerald">Publikasi Resmi</span>
                    <h2 class="text-2xl font-extrabold text-cipetir-dark dark:text-white mt-0.5">Berita & Agenda Kegiatan Desa</h2>
                </div>

                <!-- Filter Kategori -->
                <div class="flex flex-wrap gap-1.5">
                    <template x-for="cat in categories" :key="cat">
                        <button 
                            @click="selectedCategory = cat"
                            :class="selectedCategory === cat ? 'bg-cipetir-green text-white font-extrabold' : 'bg-white dark:bg-gray-800 text-gray-600 dark:text-gray-300 border border-gray-200 dark:border-gray-700 font-semibold'"
                            class="px-3.5 py-2 rounded-xl text-xs transition"
                            x-text="cat"
                        ></button>
                    </template>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <template x-for="page in filteredPages" :key="page.id">
                    <article class="bg-white dark:bg-gray-800 rounded-2xl overflow-hidden border border-gray-200 dark:border-gray-700 shadow-sm hover:border-cipetir-gold hover:shadow-md transition flex flex-col justify-between">
                        <div>
                            <div class="relative h-48 bg-gray-900">
                                <img :src="page.header_img" :alt="page.title" class="w-full h-full object-cover">
                                <span class="absolute top-3 left-3 px-3 py-1 rounded-lg bg-cipetir-gold text-cipetir-dark text-[11px] font-extrabold shadow" x-text="page.category"></span>
                            </div>
                            <div class="p-6">
                                <div class="flex items-center gap-2 text-[11px] font-bold text-gray-400 mb-2">
                                    <span class="text-cipetir-emerald dark:text-cipetir-gold" x-text="page.event_date"></span>
                                    <span>•</span>
                                    <span class="truncate" x-text="page.location"></span>
                                </div>
                                <h3 class="text-base font-extrabold text-cipetir-dark dark:text-white mb-2 line-clamp-2" x-text="page.title"></h3>
                                <p class="text-xs sm:text-sm text-gray-600 dark:text-gray-300 line-clamp-3 leading-relaxed" x-text="page.body"></p>
                            </div>
                        </div>
                        <div class="px-6 pb-6">
                            <button 
                                @click="selectedArticle = page"
                                class="text-xs font-extrabold text-cipetir-green dark:text-cipetir-gold hover:underline"
                            >
                                Baca Selengkapnya &rarr;
                            </button>
                        </div>
                    </article>
                </template>
            </div>
        </div>
    </section>

    <!-- Modal Baca Artikel Lengkap -->
    <div x-show="selectedArticle" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/75 backdrop-blur-sm">
        <div @click.away="selectedArticle = null" class="bg-white dark:bg-gray-900 rounded-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto shadow-2xl border-t-4 border-cipetir-gold">
            <template x-if="selectedArticle">
                <div>
                    <div class="relative h-64 bg-gray-900">
                        <img :src="selectedArticle.header_img" :alt="selectedArticle.title" class="w-full h-full object-cover">
                        <button @click="selectedArticle = null" class="absolute top-4 right-4 bg-black/70 text-white px-3 py-1.5 rounded-full text-xs font-bold hover:bg-cipetir-gold hover:text-cipetir-dark">
                            Tutup &times;
                        </button>
                    </div>
                    <div class="p-6 sm:p-8">
                        <span class="px-3 py-1 rounded-full text-xs font-extrabold bg-emerald-100 text-cipetir-green" x-text="selectedArticle.category"></span>
                        <h3 class="text-xl sm:text-2xl font-extrabold text-cipetir-dark dark:text-white mt-3 mb-2" x-text="selectedArticle.title"></h3>
                        <p class="text-xs text-gray-500 mb-5">
                            Tanggal: <strong x-text="selectedArticle.event_date"></strong> • Lokasi: <strong x-text="selectedArticle.location"></strong>
                        </p>
                        <p class="text-xs sm:text-sm text-gray-700 dark:text-gray-300 leading-relaxed" x-text="selectedArticle.body"></p>
                    </div>
                </div>
            </template>
        </div>
    </div>
</div>
@endsection