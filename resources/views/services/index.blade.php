@extends('layouts.app')

@section('title', 'Layanan Administrasi Surat - Desa Cipetir Kab. Sukabumi')

@section('content')
@php
    $services = [
        [
            'id' => 1,
            'name' => 'Surat Pengantar KTP & Kartu Keluarga (KK)',
            'slug' => 'surat-pengantar-ktp-kk',
            'description' => 'Layanan penerbitan surat pengantar tingkat desa untuk perekaman e-KTP baru, pembaruan data, atau penerbitan Kartu Keluarga baru.',
            'requirements' => [
                'Fotokopi Kartu Keluarga (KK) lama / Akta Kelahiran',
                'Surat Pengantar dari Ketua RT dan RW setempat',
                'Surat Keterangan Kehilangan dari Kepolisian (jika hilang)',
            ],
            'procedure' => [
                'Pemohon meminta surat pengantar dari RT/RW setempat.',
                'Datang ke loket pelayanan Kantor Desa Cipetir dengan membawa berkas.',
                'Petugas memverifikasi kelengkapan berkas dan mencetak surat pengantar.',
                'Penandatanganan oleh Kepala Desa / Sekretaris Desa.',
            ],
            'processing_time' => '1 Hari Kerja',
            'fee' => 'Gratis (Rp 0)',
            'form_file_url' => '#unduh-formulir-f101',
        ],
        [
            'id' => 2,
            'name' => 'Surat Keterangan Usaha (SKU)',
            'slug' => 'surat-keterangan-usaha',
            'description' => 'Surat resmi yang menerangkan domisili dan jenis usaha mikro/kecil milik warga Desa Cipetir untuk pengajuan KUR atau NIB.',
            'requirements' => [
                'Fotokopi KTP dan Kartu Keluarga pemohon',
                'Surat Pengantar RT/RW yang menerangkan keberadaan usaha',
                'Foto tempat/lokasi usaha yang sedang berjalan',
            ],
            'procedure' => [
                'Menyerahkan berkas persyaratan ke meja pelayanan desa.',
                'Verifikasi lapangan singkat oleh perangkat desa jika diperlukan.',
                'Penerbitan dan pengesahan Surat Keterangan Usaha.',
            ],
            'processing_time' => '1 Hari Kerja',
            'fee' => 'Gratis (Rp 0)',
            'form_file_url' => '#unduh-formulir-sku',
        ],
        [
            'id' => 3,
            'name' => 'Surat Keterangan Tidak Mampu (SKTM)',
            'slug' => 'surat-keterangan-tidak-mampu',
            'description' => 'Surat rekomendasi resmi desa untuk keperluan keringanan biaya pendidikan (beasiswa/KIP), kesehatan, maupun bantuan sosial.',
            'requirements' => [
                'Fotokopi KTP dan Kartu Keluarga pemohon',
                'Surat Pengantar dari RT dan RW setempat',
                'Surat pernyataan kondisi ekonomi keluarga',
            ],
            'procedure' => [
                'Mengajukan surat pengantar melalui RT/RW.',
                'Pengecekan data DTKS oleh operator desa.',
                'Penerbitan SKTM untuk diteruskan ke tingkat Kecamatan jika diperlukan.',
            ],
            'processing_time' => '30 Menit',
            'fee' => 'Gratis (Rp 0)',
            'form_file_url' => null,
        ],
        [
            'id' => 4,
            'name' => 'Surat Keterangan Domisili Warga / Lembaga',
            'slug' => 'surat-keterangan-domisili',
            'description' => 'Keterangan tempat tinggal sementara bagi warga pendatang maupun keterangan domisili sekretariat organisasi/yayasan di Desa Cipetir.',
            'requirements' => [
                'Fotokopi KTP pemohon / pengurus lembaga',
                'Surat Pengantar RT/RW lokasi domisili',
                'Akta pendirian (khusus untuk lembaga/yayasan)',
            ],
            'procedure' => [
                'Melapor ke Ketua RT/RW setempat maksimal 2x24 jam.',
                'Membawa surat pengantar ke Kantor Desa Cipetir.',
                'Pencatatan buku register penduduk dan penerbitan surat.',
            ],
            'processing_time' => '1 Hari Kerja',
            'fee' => 'Gratis (Rp 0)',
            'form_file_url' => '#unduh-formulir-domisili',
        ],
        [
            'id' => 5,
            'name' => 'Surat Pengantar Nikah (N1 - N4)',
            'slug' => 'surat-pengantar-nikah',
            'description' => 'Pengurusan berkas administrasi pernikahan tingkat desa untuk pendaftaran ke Kantor Urusan Agama (KUA) Kecamatan Kadudampit.',
            'requirements' => [
                'Fotokopi KTP, KK, Akta Kelahiran, dan Ijazah terakhir calon pengantin',
                'Fotokopi KTP kedua orang tua & pas foto latar biru 2x3 dan 4x6',
                'Surat Pengantar RT/RW setempat',
            ],
            'procedure' => [
                'Meminta surat pengantar dari Ketua RT/RW.',
                'Mengisi formulir permohonan kehendak nikah di Kantor Desa Cipetir.',
                'Penerbitan model N1-N4 untuk dibawa ke KUA Kadudampit.',
            ],
            'processing_time' => '1 Hari Kerja',
            'fee' => 'Gratis (Rp 0)',
            'form_file_url' => '#unduh-formulir-nikah',
        ],
        [
            'id' => 6,
            'name' => 'Surat Keterangan Kelahiran & Kematian',
            'slug' => 'surat-keterangan-kelahiran-kematian',
            'description' => 'Pencatatan peristiwa kependudukan tingkat desa sebagai dasar penerbitan Akta Kelahiran maupun Akta Kematian di Disdukcapil.',
            'requirements' => [
                'Surat Keterangan Lahir dari Bidan/Puskesmas/RS atau Surat Kematian',
                'Fotokopi KTP & KK pelapor serta 2 orang saksi',
                'Surat Pengantar RT/RW setempat',
            ],
            'procedure' => [
                'Melaporkan peristiwa kependudukan ke RT/RW dan Kantor Desa.',
                'Verifikasi berkas dan pembaruan buku induk penduduk desa.',
                'Penerbitan surat keterangan pengantar Disdukcapil.',
            ],
            'processing_time' => '30 Menit',
            'fee' => 'Gratis (Rp 0)',
            'form_file_url' => null,
        ],
    ];
@endphp

<div x-data="{
    search: '',
    selectedService: null,
    services: @js($services),
    get filteredServices() {
        if (this.search.trim() === '') return this.services;
        return this.services.filter(item => 
            item.name.toLowerCase().includes(this.search.toLowerCase()) ||
            item.description.toLowerCase().includes(this.search.toLowerCase())
        );
    }
}">
    <!-- Header Banner -->
    <section class="bg-gradient-to-br from-cipetir-green via-cipetir-green to-cipetir-dark text-white py-12 border-b-4 border-cipetir-gold">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center gap-2 text-xs text-emerald-200 mb-3">
                <a href="{{ route('home') }}" class="hover:text-cipetir-gold">Beranda</a>
                <span>/</span>
                <span class="text-cipetir-goldLight font-bold">Layanan Administrasi</span>
            </div>
            <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight">Layanan Administrasi & Surat Desa</h1>
            <p class="text-sm sm:text-base text-emerald-100 max-w-2xl mt-2">
                Cek kelengkapan berkas, alur pelayanan, estimasi waktu, dan unduh formulir sebelum datang ke Kantor Desa Cipetir. Seluruh layanan administrasi desa <strong>GRATIS (Rp 0)</strong>.
            </p>

            <!-- Search Bar -->
            <div class="mt-6 max-w-xl relative">
                <input 
                    type="text" 
                    x-model="search" 
                    placeholder="Cari jenis surat (contoh: SKU, KTP, SKTM, Nikah)..." 
                    class="w-full pl-5 pr-12 py-3.5 rounded-xl bg-white text-cipetir-dark placeholder-gray-400 text-xs sm:text-sm font-semibold shadow-lg focus:outline-none focus:ring-2 focus:ring-cipetir-gold"
                >
                <svg class="w-5 h-5 text-gray-400 absolute right-4 top-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            </div>
        </div>
    </section>

    <!-- Grid Kartu Layanan -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <template x-for="service in filteredServices" :key="service.id">
                <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 border border-gray-200 dark:border-gray-700 shadow-sm hover:border-cipetir-gold hover:shadow-md transition flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-4">
                            <span class="px-3 py-1 rounded-full text-[11px] font-extrabold bg-emerald-100 text-cipetir-green" x-text="service.fee"></span>
                            <span class="text-xs font-bold text-gray-500 dark:text-gray-400" x-text="'⏱ ' + service.processing_time"></span>
                        </div>
                        <h2 class="text-base sm:text-lg font-extrabold text-cipetir-dark dark:text-white mb-2" x-text="service.name"></h2>
                        <p class="text-xs sm:text-sm text-gray-600 dark:text-gray-300 leading-relaxed mb-6" x-text="service.description"></p>
                    </div>

                    <div class="pt-4 border-t border-gray-100 dark:border-gray-700 flex items-center justify-between gap-2">
                        <button 
                            @click="selectedService = service" 
                            class="bg-cipetir-green hover:bg-cipetir-emerald text-white text-xs font-bold px-4 py-2.5 rounded-xl transition"
                        >
                            Syarat & Prosedur
                        </button>
                        <template x-if="service.form_file_url">
                            <a :href="service.form_file_url" class="text-xs font-extrabold text-cipetir-emerald dark:text-cipetir-gold hover:underline">
                                Unduh Form &darr;
                            </a>
                        </template>
                    </div>
                </div>
            </template>
        </div>

        <div x-show="filteredServices.length === 0" x-cloak class="text-center py-12 bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700">
            <p class="text-sm font-bold text-gray-500">Layanan "<span x-text="search" class="text-cipetir-dark dark:text-white"></span>" tidak ditemukan.</p>
        </div>
    </section>

    <!-- Modal Detail Syarat & Prosedur -->
    <div x-show="selectedService" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/70 backdrop-blur-sm">
        <div @click.away="selectedService = null" class="bg-white dark:bg-gray-900 rounded-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto shadow-2xl border-t-4 border-cipetir-gold">
            <template x-if="selectedService">
                <div class="p-6 sm:p-8">
                    <div class="flex justify-between items-start gap-4 pb-4 border-b border-gray-100 dark:border-gray-800">
                        <div>
                            <span class="px-2.5 py-1 rounded bg-cipetir-gold text-cipetir-dark text-xs font-extrabold" x-text="'Estimasi: ' + selectedService.processing_time"></span>
                            <h3 class="text-xl font-extrabold text-cipetir-dark dark:text-white mt-2" x-text="selectedService.name"></h3>
                        </div>
                        <button @click="selectedService = null" class="p-2 rounded-lg text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800">&times;</button>
                    </div>

                    <div class="mt-6 space-y-6">
                        <div>
                            <h4 class="text-xs font-extrabold uppercase tracking-wider text-cipetir-green dark:text-cipetir-gold mb-3">Dokumen Persyaratan</h4>
                            <ul class="space-y-2">
                                <template x-for="(req, idx) in selectedService.requirements" :key="idx">
                                    <li class="flex items-start gap-2.5 text-xs sm:text-sm text-gray-700 dark:text-gray-300">
                                        <span class="w-5 h-5 rounded-full bg-emerald-100 text-cipetir-green font-bold text-xs flex items-center justify-center shrink-0 mt-0.5">&#10003;</span>
                                        <span x-text="req"></span>
                                    </li>
                                </template>
                            </ul>
                        </div>

                        <div>
                            <h4 class="text-xs font-extrabold uppercase tracking-wider text-cipetir-green dark:text-cipetir-gold mb-3">Alur Pelayanan Desa</h4>
                            <ol class="space-y-2.5">
                                <template x-for="(step, idx) in selectedService.procedure" :key="idx">
                                    <li class="flex items-start gap-3 text-xs sm:text-sm text-gray-700 dark:text-gray-300">
                                        <span class="w-6 h-6 rounded-lg bg-cipetir-dark text-cipetir-gold font-extrabold text-xs flex items-center justify-center shrink-0" x-text="idx + 1"></span>
                                        <span x-text="step" class="pt-0.5"></span>
                                    </li>
                                </template>
                            </ol>
                        </div>
                    </div>

                    <div class="mt-8 pt-5 border-t border-gray-100 dark:border-gray-800 flex flex-wrap justify-between items-center gap-3">
                        <span class="text-xs text-gray-500">Biaya: <strong class="text-cipetir-emerald" x-text="selectedService.fee"></strong></span>
                        <div class="flex gap-2.5">
                            <template x-if="selectedService.form_file_url">
                                <a :href="selectedService.form_file_url" class="bg-cipetir-gold hover:bg-cipetir-goldLight text-cipetir-dark font-extrabold text-xs px-4 py-2.5 rounded-xl transition">
                                    Unduh Formulir
                                </a>
                            </template>
                            <button @click="selectedService = null" class="bg-gray-200 dark:bg-gray-800 text-cipetir-dark dark:text-white font-bold text-xs px-4 py-2.5 rounded-xl">
                                Tutup
                            </button>
                        </div>
                    </div>
                </div>
            </template>
        </div>
    </div>
</div>
@endsection