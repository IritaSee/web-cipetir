@extends('layouts.app')

@section('title', 'Profil, Berita & Laporan Desa - Desa Cipetir Kab. Sukabumi')

@section('content')
@php
    $pages = [
        [
            'id' => 1,
            'category' => 'Berita Desa',
            'title' => 'Musyawarah Perencanaan Pembangunan Desa (Musrenbangdes) TA 2027',
            'body' => 'Pemerintah Desa Cipetir bersama BPD, tokoh masyarakat, dan perwakilan ketua RT/RW menggelar Musrenbangdes untuk menyepakati skala prioritas pembangunan infrastruktur jalan lingkungan, rehabilitasi saluran irigasi pertanian, serta penguatan permodalan BUMDes dan UMKM lokal.',
            'header_img' => 'https://images.unsplash.com/photo-1517048676732-d65bc937f952?auto=format&fit=crop&w=900&q=80',
            'event_date' => '25 Nov 2026',
            'location' => 'Aula Kantor Desa Cipetir',
        ],
        [
            'id' => 2,
            'category' => 'Laporan Kegiatan',
            'title' => 'Kerja Bakti Perbaikan Gorong-Gorong & Saluran Drainase Lingkungan',
            'body' => 'Kegiatan gotong royong warga bersama Ketua RT 002/RW 01 dan perangkat kewilayahan dalam membersihkan sendimentasi lumpur serta memperbaiki dinding gorong-gorong agar aliran air hujan lancar dan tidak meluap ke jalan lingkungan kampung.',
            'header_img' => null,
            'event_date' => '28 Nov 2026',
            'location' => 'RT 002 / RW 01 Kp. Babakan',
        ],
        [
            'id' => 3,
            'category' => 'Berita Desa',
            'title' => 'Digitalisasi Pelayanan Surat & Keterbukaan APBDes Melalui Portal Resmi Desa',
            'body' => 'Pemerintah Desa Cipetir resmi meluncurkan portal informasi dan layanan daring untuk mempermudah masyarakat mengecek persyaratan surat administrasi, memantau realisasi APBDes secara transparan, dan menyampaikan aduan melalui sistem kode tiket.',
            'header_img' => 'https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=900&q=80',
            'event_date' => '20 Nov 2026',
            'location' => 'Kantor Desa Cipetir',
        ],
        [
            'id' => 4,
            'category' => 'Laporan Kegiatan',
            'title' => 'Ronda Malam & Siskamling Terpadu Bersama Karang Taruna Tunas Cipetir',
            'body' => 'Pelaksanaan patroli keamanan lingkungan rutin malam hari oleh jajaran Kepala Dusun II, pengurus RW, dan anggota Karang Taruna untuk menjaga kondusivitas wilayah serta mendata tamu wajib lapor 1x24 jam di permukiman warga.',
            'header_img' => null,
            'event_date' => '21 Nov 2026',
            'location' => 'Dusun II Cipetir Wetan',
        ],
        [
            'id' => 5,
            'category' => 'Berita Desa',
            'title' => 'Panen Raya Sayuran Hortikultura Kelompok Tani Mukti di Lereng Kadudampit',
            'body' => 'Hasil panen cabai merah keriting, tomat, dan buncis warga Desa Cipetir mengalami peningkatan kualitas setelah selesainya perbaikan saluran irigasi pertanian sepanjang 35 hektare lahan sawah dan ladang.',
            'header_img' => 'https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=900&q=80',
            'event_date' => '15 Nov 2026',
            'location' => 'Kedusunan Cipetir Wetan',
        ],
        [
            'id' => 6,
            'category' => 'Pengumuman',
            'title' => 'Jadwal Pelayanan Posyandu Balita & Pemeriksaan Kesehatan Lansia Rutin',
            'body' => 'Diberitahukan kepada seluruh warga Desa Cipetir agar membawa buku KIA pada pelaksanaan Posyandu bulanan yang disertai pemberian makanan tambahan (PMT) bergizi, pengukuran tumbuh kembang balita, serta cek tekanan darah gratis bagi lansia.',
            'header_img' => null,
            'event_date' => '14 Nov 2026',
            'location' => 'Posyandu Melati 1 - 6 Desa Cipetir',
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
                <span class="text-cipetir-goldLight font-bold">Profil, Berita & Laporan</span>
            </div>
            <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight">Profil, Berita & Laporan Kegiatan Desa</h1>
            <p class="text-sm sm:text-base text-emerald-100 max-w-2xl mt-2">
                Gambaran umum wilayah, visi misi pembangunan, publikasi berita resmi, serta laporan kegiatan kewilayahan Desa Cipetir.
            </p>
        </div>
    </section>

    <!-- Sejarah, Geografis & Visi Misi -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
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

    <!-- Berita & Laporan Kegiatan (Dual Card Layout: Dengan Gambar vs Tanpa Gambar) -->
    <section class="bg-gray-100/80 dark:bg-gray-900 py-12 border-t border-gray-200 dark:border-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-wrap items-end justify-between gap-4 mb-8">
                <div>
                    <span class="text-xs font-extrabold uppercase tracking-wider text-cipetir-emerald">Publikasi & Dokumentasi</span>
                    <h2 class="text-2xl font-extrabold text-cipetir-dark dark:text-white mt-0.5">Berita & Laporan Kegiatan Desa</h2>
                </div>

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

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 items-stretch">
                <template x-for="page in filteredPages" :key="page.id">
                    <article class="bg-white dark:bg-gray-800 rounded-2xl overflow-hidden border border-gray-200 dark:border-gray-700 shadow-sm hover:border-cipetir-gold hover:shadow-md transition flex flex-col justify-between h-full">
                        
                        <!-- VARIASI A: CARD DENGAN GAMBAR -->
                        <template x-if="page.header_img">
                            <div class="flex-1 flex flex-col">
                                <div class="relative h-44 bg-gray-900 shrink-0 overflow-hidden">
                                    <img :src="page.header_img" :alt="page.title" class="w-full h-full object-cover hover:scale-105 transition duration-500">
                                    <span 
                                        :class="page.category === 'Laporan Kegiatan' ? 'bg-cipetir-green text-white' : 'bg-cipetir-gold text-cipetir-dark'"
                                        class="absolute top-3 left-3 px-3 py-1 rounded-lg text-[11px] font-extrabold shadow"
                                        x-text="page.category"
                                    ></span>
                                </div>
                                <div class="p-5 flex-1 flex flex-col">
                                    <div class="flex items-center gap-2 text-[11px] font-bold text-gray-400 mb-1.5">
                                        <span class="text-cipetir-emerald dark:text-cipetir-gold" x-text="page.event_date"></span>
                                        <span>•</span>
                                        <span class="truncate" x-text="page.location"></span>
                                    </div>
                                    <h3 class="text-sm sm:text-base font-extrabold text-cipetir-dark dark:text-white line-clamp-2 leading-snug" x-text="page.title"></h3>
                                    <p class="text-xs text-gray-500 dark:text-gray-400 line-clamp-2 leading-relaxed mt-2" x-text="page.body"></p>
                                </div>
                            </div>
                        </template>

                        <!-- VARIASI B: CARD TANPA GAMBAR -->
                        <template x-if="!page.header_img">
                            <div class="flex-1 flex flex-col">
                                <div class="h-1.5 w-full bg-gradient-to-r from-cipetir-green via-cipetir-emerald to-cipetir-gold shrink-0"></div>
                                <div class="p-5 flex-1 flex flex-col">
                                    <div class="flex items-center justify-between gap-2 mb-3">
                                        <span 
                                            :class="page.category === 'Laporan Kegiatan' 
                                                ? 'bg-emerald-100 text-cipetir-green dark:bg-emerald-950 dark:text-emerald-300' 
                                                : 'bg-amber-100 text-amber-800 dark:bg-amber-950 dark:text-cipetir-gold'"
                                            class="px-3 py-1 rounded-lg text-[11px] font-extrabold"
                                            x-text="page.category"
                                        ></span>
                                        <div class="w-8 h-8 rounded-lg bg-gray-100 dark:bg-gray-700 text-cipetir-green dark:text-cipetir-gold flex items-center justify-center shrink-0">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                        </div>
                                    </div>

                                    <div class="flex items-center gap-2 text-[11px] font-bold text-gray-400 mb-1.5">
                                        <span class="text-cipetir-emerald dark:text-cipetir-gold" x-text="page.event_date"></span>
                                        <span>•</span>
                                        <span class="truncate" x-text="page.location"></span>
                                    </div>

                                    <h3 class="text-base font-extrabold text-cipetir-dark dark:text-white line-clamp-2 leading-snug" x-text="page.title"></h3>
                                    <p class="text-xs sm:text-[13px] text-gray-600 dark:text-gray-300 line-clamp-5 leading-relaxed mt-2.5" x-text="page.body"></p>
                                </div>
                            </div>
                        </template>

                        <!-- Footer Seragam -->
                        <div class="px-5 py-3.5 border-t border-gray-100 dark:border-gray-700/80 flex items-center justify-between bg-gray-50/50 dark:bg-gray-800/60 shrink-0">
                            <span class="text-[11px] font-semibold text-gray-400" x-text="page.header_img ? 'Dokumentasi Foto' : 'Laporan Tertulis'"></span>
                            <button 
                                @click="selectedArticle = page"
                                class="text-xs font-extrabold text-cipetir-green dark:text-cipetir-gold hover:underline inline-flex items-center gap-1"
                            >
                                <span x-text="page.category === 'Laporan Kegiatan' ? 'Detail Kegiatan' : 'Baca Selengkapnya'"></span>
                                <span>&rarr;</span>
                            </button>
                        </div>
                    </article>
                </template>
            </div>
        </div>
    </section>

    <!-- Modal Baca Artikel / Detail Laporan -->
    <div x-show="selectedArticle" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/75 backdrop-blur-sm">
        <div @click.away="selectedArticle = null" class="bg-white dark:bg-gray-900 rounded-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto shadow-2xl border-t-4 border-cipetir-gold">
            <template x-if="selectedArticle">
                <div>
                    <template x-if="selectedArticle.header_img">
                        <div class="relative h-64 bg-gray-900">
                            <img :src="selectedArticle.header_img" :alt="selectedArticle.title" class="w-full h-full object-cover">
                            <button @click="selectedArticle = null" class="absolute top-4 right-4 bg-black/70 text-white px-3 py-1.5 rounded-full text-xs font-bold hover:bg-cipetir-gold hover:text-cipetir-dark">
                                Tutup &times;
                            </button>
                        </div>
                    </template>
                    <div class="p-6 sm:p-8">
                        <div class="flex items-center justify-between gap-2 mb-3">
                            <span class="px-3 py-1 rounded-full text-xs font-extrabold bg-emerald-100 text-cipetir-green" x-text="selectedArticle.category"></span>
                            <template x-if="!selectedArticle.header_img">
                                <button @click="selectedArticle = null" class="text-xs font-bold text-gray-400 hover:text-cipetir-dark dark:hover:text-white">
                                    Tutup &times;
                                </button>
                            </template>
                        </div>
                        <h3 class="text-xl sm:text-2xl font-extrabold text-cipetir-dark dark:text-white mb-2" x-text="selectedArticle.title"></h3>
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