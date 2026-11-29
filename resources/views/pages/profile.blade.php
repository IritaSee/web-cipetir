@extends('layouts.app')

@section('title', 'Profil & Kabar Desa - Desa Cipetir Kabupaten Sukabumi')

@section('content')
@php
    // Dummy data disesuaikan dengan tabel 'categories' dan 'pages' pada ERD
    $pages = [
        [
            'id' => 1,
            'category' => 'Berita Desa',
            'title' => 'Musyawarah Perencanaan Pembangunan Desa (Musrenbangdes) TA 2027',
            'slug' => 'musrenbangdes-ta-2027',
            'body' => 'Pemerintah Desa Cipetir bersama BPD, tokoh masyarakat, dan perwakilan ketua RT/RW menggelar Musrenbangdes untuk menyepakati skala prioritas pembangunan infrastruktur jalan lingkungan, irigasi pertanian, dan pemberdayaan UMKM lokal.',
            'header_img' => 'https://images.unsplash.com/photo-1517048676732-d65bc937f952?auto=format&fit=crop&w=900&q=80',
            'event_date' => '18 Nov 2026',
            'location' => 'Aula Kantor Desa Cipetir',
            'is_published' => true,
        ],
        [
            'id' => 2,
            'category' => 'Agenda Kegiatan',
            'title' => 'Gerakan Jumat Bersih & Normalisasi Saluran Air Kedusunan Cipetir Wetan',
            'slug' => 'gerakan-jumat-bersih-cipetir-wetan',
            'body' => 'Mengantisipasi puncak musim penghujan di wilayah lereng Kadudampit, perangkat desa bersama karang taruna dan warga melaksanakan kerja bakti pembersihan drainase serta penanaman pohon penahan erosi.',
            'header_img' => 'https://images.unsplash.com/photo-1593113598332-cd288d649433?auto=format&fit=crop&w=900&q=80',
            'event_date' => '27 Nov 2026',
            'location' => 'RW 03 & RW 04 Cipetir Wetan',
            'is_published' => true,
        ],
        [
            'id' => 3,
            'category' => 'Pengumuman',
            'title' => 'Jadwal Pelayanan Posyandu Balita & Pemeriksaan Kesehatan Lansia',
            'slug' => 'jadwal-posyandu-balita-lansia',
            'body' => 'Diberitahukan kepada seluruh warga Desa Cipetir agar membawa buku KIA pada pelaksanaan Posyandu rutin bulanan yang disertai pemberian makanan tambahan (PMT) bergizi dan cek tekanan darah gratis.',
            'header_img' => 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?auto=format&fit=crop&w=900&q=80',
            'event_date' => '02 Des 2026',
            'location' => 'Posyandu Melati 1 - 6 Desa Cipetir',
            'is_published' => true,
        ],
    ];
@endphp

<div x-data="{ selectedArticle: null }">
    <!-- Header Banner -->
    <section class="bg-cipetir-green text-white py-14 border-b-4 border-cipetir-gold">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <span class="text-xs font-bold uppercase tracking-wider text-cipetir-goldLight">Mengenal Lebih Dekat</span>
            <h1 class="text-3xl sm:text-4xl font-extrabold mt-2 mb-3">Profil & Kabar Desa Cipetir</h1>
            <p class="text-emerald-100 max-w-2xl text-sm sm:text-base">
                Sejarah, visi misi pembangunan, kondisi geografis Kecamatan Kadudampit, serta informasi kegiatan terkini Pemerintah Desa Cipetir.
            </p>
        </div>
    </section>

    <!-- Sejarah & Gambaran Wilayah -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <div class="lg:col-span-7 bg-white rounded-2xl p-6 sm:p-8 border border-gray-200 shadow-sm space-y-4">
                <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-cipetir-green">Sejarah & Geografis</span>
                <h2 class="text-2xl font-extrabold text-cipetir-dark">Desa Agraris di Kaki Gunung Gede Pangrango</h2>
                <p class="text-sm text-gray-600 leading-relaxed">
                    Desa Cipetir merupakan salah satu desa di wilayah Kecamatan Kadudampit, Kabupaten Sukabumi, Provinsi Jawa Barat. Terletak di kawasan dataran tinggi dengan kontur tanah yang subur dan berhawa sejuk, mayoritas masyarakat Desa Cipetir menggantungkan mata pencaharian pada sektor pertanian hortikultura, perkebunan, serta usaha mikro pengolahan hasil bumi.
                </p>
                <p class="text-sm text-gray-600 leading-relaxed">
                    Seiring perkembangan era digital, Pemerintah Desa Cipetir berkomitmen menghadirkan tata kelola pemerintahan yang bersih, pelayanan administrasi berbasis sistem informasi terpadu, serta pengembangan potensi agrowisata berbasis pemberdayaan masyarakat.
                </p>

                <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 pt-4 border-t border-gray-100">
                    <div>
                        <span class="text-xs text-gray-400 block">Kecamatan</span>
                        <strong class="text-sm text-cipetir-dark">Kadudampit</strong>
                    </div>
                    <div>
                        <span class="text-xs text-gray-400 block">Kabupaten / Provinsi</span>
                        <strong class="text-sm text-cipetir-dark">Sukabumi, Jawa Barat</strong>
                    </div>
                    <div>
                        <span class="text-xs text-gray-400 block">Kode Pos</span>
                        <strong class="text-sm text-cipetir-dark">43153</strong>
                    </div>
                </div>
            </div>

            <!-- Visi & Misi -->
            <div class="lg:col-span-5 bg-cipetir-dark text-white rounded-2xl p-6 sm:p-8 border-t-4 border-cipetir-gold shadow-lg space-y-6">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-cipetir-gold">Visi Desa Cipetir</span>
                    <blockquote class="mt-2 text-base sm:text-lg font-bold italic text-gray-100 leading-relaxed border-l-4 border-cipetir-emerald pl-4">
                        "Terwujudnya Desa Cipetir yang Religius, Mandiri, Transparan, dan Sejahtera Berbasis Pertanian serta Ekonomi Kreatif."
                    </blockquote>
                </div>

                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-cipetir-gold block mb-3">Misi Utama Pembangunan</span>
                    <ul class="space-y-2.5 text-xs sm:text-sm text-gray-300">
                        <li class="flex items-start gap-2.5">
                            <span class="w-5 h-5 rounded-full bg-cipetir-gold text-cipetir-dark font-extrabold text-xs flex items-center justify-center shrink-0 mt-0.5">1</span>
                            <span>Meningkatkan kualitas pelayanan publik yang cepat, mudah, dan transparan.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="w-5 h-5 rounded-full bg-cipetir-gold text-cipetir-dark font-extrabold text-xs flex items-center justify-center shrink-0 mt-0.5">2</span>
                            <span>Memperkuat infrastruktur pertanian, jalan desa, dan sanitasi lingkungan.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="w-5 h-5 rounded-full bg-cipetir-gold text-cipetir-dark font-extrabold text-xs flex items-center justify-center shrink-0 mt-0.5">3</span>
                            <span>Mendorong kemandirian UMKM dan BUMDes melalui inovasi produk lokal.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="w-5 h-5 rounded-full bg-cipetir-gold text-cipetir-dark font-extrabold text-xs flex items-center justify-center shrink-0 mt-0.5">4</span>
                            <span>Meningkatkan derajat kesehatan masyarakat dan kualitas pendidikan pemuda desa.</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Kabar, Berita & Agenda Desa (Mapping tabel: pages & categories) -->
    <section class="bg-gray-100/80 py-14 border-t border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-8">
                <span class="text-xs font-bold uppercase tracking-wider text-cipetir-emerald">Informasi Publik</span>
                <h2 class="text-2xl font-extrabold text-cipetir-dark mt-1">Berita & Agenda Kegiatan Desa</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($pages as $page)
                <article class="bg-white rounded-2xl overflow-hidden border border-gray-200 shadow-sm hover:shadow-md transition flex flex-col justify-between">
                    <div>
                        <div class="relative h-48 bg-cipetir-green">
                            <img src="{{ $page['header_img'] }}" alt="{{ $page['title'] }}" class="w-full h-full object-cover">
                            <span class="absolute top-3 left-3 px-3 py-1 rounded-lg bg-cipetir-gold text-cipetir-dark text-xs font-extrabold shadow">
                                {{ $page['category'] }}
                            </span>
                        </div>
                        <div class="p-6">
                            <div class="flex items-center gap-3 text-xs text-gray-500 mb-2">
                                <span>{{ $page['event_date'] }}</span>
                                <span>•</span>
                                <span class="truncate">{{ $page['location'] }}</span>
                            </div>
                            <h3 class="text-lg font-extrabold text-cipetir-dark mb-2 line-clamp-2">{{ $page['title'] }}</h3>
                            <p class="text-sm text-gray-600 line-clamp-3 leading-relaxed">{{ $page['body'] }}</p>
                        </div>
                    </div>
                    <div class="px-6 pb-6">
                        <button 
                            @click='selectedArticle = @json($page)'
                            class="text-xs font-bold text-cipetir-green hover:text-cipetir-emerald hover:underline"
                        >
                            Baca Selengkapnya &rarr;
                        </button>
                    </div>
                </article>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Modal Baca Artikel -->
    <div x-show="selectedArticle" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/70 backdrop-blur-sm">
        <div @click.away="selectedArticle = null" class="bg-white rounded-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto shadow-2xl border-t-4 border-cipetir-gold">
            <template x-if="selectedArticle">
                <div>
                    <div class="relative h-60 bg-gray-900">
                        <img :src="selectedArticle.header_img" :alt="selectedArticle.title" class="w-full h-full object-cover">
                        <button @click="selectedArticle = null" class="absolute top-4 right-4 bg-black/70 text-white p-2 rounded-full hover:bg-black">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                    <div class="p-6 sm:p-8">
                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-cipetir-green" x-text="selectedArticle.category"></span>
                        <h3 class="text-xl sm:text-2xl font-extrabold text-cipetir-dark mt-3 mb-2" x-text="selectedArticle.title"></h3>
                        <p class="text-xs text-gray-500 mb-5">
                            Tanggal: <strong x-text="selectedArticle.event_date"></strong> • Lokasi: <strong x-text="selectedArticle.location"></strong>
                        </p>
                        <p class="text-sm text-gray-700 leading-relaxed" x-text="selectedArticle.body"></p>
                    </div>
                </div>
            </template>
        </div>
    </div>
</div>
@endsection