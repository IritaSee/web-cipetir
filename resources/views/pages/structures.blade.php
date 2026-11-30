@extends('layouts.app')

@section('title', 'Struktur & Lembaga Desa - Desa Cipetir Kab. Sukabumi')

@section('content')
@php
    $pemdesTop = [
        'name' => 'H. ENDANG SURYANA, S.IP.',
        'title' => 'Kepala Desa Cipetir',
        'period' => 'Periode 2024 - 2032',
        'tugas' => 'Memimpin penyelenggaraan Pemerintahan Desa, pelaksanaan pembangunan, pembinaan kemasyarakatan, dan pemberdayaan masyarakat Desa Cipetir.',
    ];

    $pemdesSekdes = [
        'name' => 'DEDEN KURNIAWAN, S.Pd.',
        'title' => 'Sekretaris Desa (Sekdes)',
        'period' => 'Sekretariat Desa',
        'tugas' => 'Membantu Kepala Desa dalam bidang administrasi pemerintahan, perencanaan program, dan koordinasi pelaksanaan tugas perangkat desa.',
    ];

    $pemdesStaff = [
        ['name' => 'SITI AMINAH, A.Md.', 'title' => 'Kaur Keuangan', 'group' => 'Kepala Urusan', 'tugas' => 'Melaksanakan fungsi kebendaharaan, pengelolaan APBDes, verifikasi administrasi keuangan, dan pelaporan realisasi anggaran.'],
        ['name' => 'RIZKI RAMADHAN', 'title' => 'Kaur Tata Usaha & Umum', 'group' => 'Kepala Urusan', 'tugas' => 'Mengelola ketatausahaan, tata naskah dinas, administrasi surat-menyurat, arsip, serta inventaris aset desa.'],
        ['name' => 'ASEP HIDAYATULLAH', 'title' => 'Kaur Perencanaan', 'group' => 'Kepala Urusan', 'tugas' => 'Mengkoordinasikan penyusunan rencana pembangunan desa (RPJMDes, RKPDes) dan monitoring evaluasi kegiatan.'],
        ['name' => 'UJANG SUPRIATNA', 'title' => 'Kasi Pemerintahan', 'group' => 'Kepala Seksi', 'tugas' => 'Menyusun rancangan produk hukum desa, pembinaan administrasi kependudukan, pertanahan, dan ketertiban wilayah.'],
        ['name' => 'CECEP FIRMANSYAH', 'title' => 'Kasi Kesejahteraan', 'group' => 'Kepala Seksi', 'tugas' => 'Melaksanakan pembangunan sarana prasarana perdesaan, bidang pendidikan, kesehatan, dan pemberdayaan ekonomi.'],
        ['name' => 'NENG LILIS SURYANI', 'title' => 'Kasi Pelayanan', 'group' => 'Kepala Seksi', 'tugas' => 'Melaksanakan pelayanan administrasi surat warga, penyuluhan hak dan kewajiban masyarakat, serta kesejahteraan sosial.'],
        ['name' => 'USEP SAEPUDIN', 'title' => 'Kepala Dusun I (Cipetir Kulon)', 'group' => 'Kewilayahan', 'tugas' => 'Membantu Kepala Desa dalam pelaksanaan tugas pemerintahan dan pembangunan di wilayah Kedusunan Cipetir Kulon.'],
        ['name' => 'MAMAN ABDURRAHMAN', 'title' => 'Kepala Dusun II (Cipetir Wetan)', 'group' => 'Kewilayahan', 'tugas' => 'Membantu Kepala Desa dalam pelaksanaan tugas pemerintahan dan pembangunan di wilayah Kedusunan Cipetir Wetan.'],
    ];

    $institutions = [
        [
            'institution_type' => 'BPD',
            'institution_name' => 'Badan Permusyawaratan Desa (BPD)',
            'desc' => 'Lembaga perwujudan demokrasi dalam penyelenggaraan pemerintahan desa, membahas dan menyepakati Rancangan Peraturan Desa bersama Kepala Desa, serta menyalurkan aspirasi masyarakat.',
            'members' => [
                ['name' => 'Drs. H. Ahmad Fauzi', 'title' => 'Ketua BPD'],
                ['name' => 'Yayan Mulyana', 'title' => 'Wakil Ketua BPD'],
                ['name' => 'Rina Marlina, S.E.', 'title' => 'Sekretaris BPD'],
            ]
        ],
        [
            'institution_type' => 'LPM',
            'institution_name' => 'Lembaga Pemberdayaan Masyarakat (LPM)',
            'desc' => 'Mitra strategis Pemerintah Desa dalam menampung dan mewujudkan aspirasi serta kebutuhan masyarakat di bidang pembangunan partisipatif.',
            'members' => [
                ['name' => 'H. Tatang Suhendra', 'title' => 'Ketua LPM'],
                ['name' => 'Dodi Setiawan', 'title' => 'Sekretaris LPM'],
                ['name' => 'Hj. Ai Rohaeti', 'title' => 'Bendahara LPM'],
            ]
        ],
        [
            'institution_type' => 'Karang Taruna',
            'institution_name' => 'Karang Taruna Tunas Cipetir',
            'desc' => 'Wadah pengembangan generasi muda desa yang bergerak di bidang kesejahteraan sosial, olahraga, pelestarian lingkungan, dan kewirausahaan pemuda.',
            'members' => [
                ['name' => 'Ilham Nugraha', 'title' => 'Ketua Karang Taruna'],
                ['name' => 'Fajar Sidik', 'title' => 'Wakil Ketua'],
                ['name' => 'Wulan Sari', 'title' => 'Sekretaris'],
            ]
        ],
    ];
@endphp

<div x-data="{ activeTab: 'pemdes', selectedPerson: null }">
    <!-- Header Banner -->
    <section class="bg-gradient-to-br from-cipetir-dark via-cipetir-green to-cipetir-dark text-white py-12 border-b-4 border-cipetir-gold">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center gap-2 text-xs text-emerald-200 mb-3">
                <a href="{{ route('home') }}" class="hover:text-cipetir-gold">Beranda</a>
                <span>/</span>
                <span class="text-cipetir-goldLight font-bold">Struktur & Kelembagaan</span>
            </div>
            <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight">Aparatur & Kelembagaan Desa</h1>
            <p class="text-sm sm:text-base text-emerald-100 max-w-2xl mt-2 mb-6">
                Susunan organisasi Pemerintah Desa Cipetir beserta jajaran pengurus lembaga kemasyarakatan desa. Ketuk kartu perangkat desa untuk melihat tugas pokok jabatan.
            </p>

            <!-- Tab Switcher -->
            <div class="inline-flex bg-cipetir-dark/70 p-1.5 rounded-xl border border-gray-700">
                <button 
                    @click="activeTab = 'pemdes'"
                    :class="activeTab === 'pemdes' ? 'bg-cipetir-gold text-cipetir-dark font-extrabold' : 'text-gray-300 hover:text-white font-semibold'"
                    class="px-5 py-2.5 rounded-lg text-xs sm:text-sm transition"
                >
                    Perangkat Pemerintah Desa
                </button>
                <button 
                    @click="activeTab = 'lembaga'"
                    :class="activeTab === 'lembaga' ? 'bg-cipetir-gold text-cipetir-dark font-extrabold' : 'text-gray-300 hover:text-white font-semibold'"
                    class="px-5 py-2.5 rounded-lg text-xs sm:text-sm transition"
                >
                    Lembaga Desa (BPD / LPM / Pemuda)
                </button>
            </div>
        </div>
    </section>

    <!-- TAB 1: STRUKTUR PEMERINTAH DESA -->
    <section x-show="activeTab === 'pemdes'" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <!-- Level 1: Kepala Desa -->
        <div 
            @click='selectedPerson = @json($pemdesTop)'
            class="max-w-md mx-auto bg-cipetir-green text-white rounded-2xl p-6 text-center shadow-xl border-b-4 border-cipetir-gold cursor-pointer hover:scale-[1.02] transition"
        >
            <div class="w-20 h-20 mx-auto rounded-full bg-cipetir-gold text-cipetir-dark font-black text-2xl flex items-center justify-center mb-3 shadow-md">
                KADES
            </div>
            <span class="px-3 py-1 rounded-full bg-black/30 text-cipetir-goldLight text-xs font-extrabold">{{ $pemdesTop['title'] }}</span>
            <h2 class="text-lg sm:text-xl font-extrabold mt-2">{{ $pemdesTop['name'] }}</h2>
            <p class="text-xs text-emerald-200 mt-1">{{ $pemdesTop['period'] }}</p>
        </div>

        <div class="w-1 h-8 bg-cipetir-gold mx-auto"></div>

        <!-- Level 2: Sekretaris Desa -->
        <div 
            @click='selectedPerson = @json($pemdesSekdes)'
            class="max-w-sm mx-auto bg-white dark:bg-gray-800 rounded-2xl p-5 text-center border-2 border-cipetir-emerald shadow-md cursor-pointer hover:border-cipetir-gold transition"
        >
            <div class="w-14 h-14 mx-auto rounded-full bg-emerald-100 text-cipetir-green font-black text-sm flex items-center justify-center mb-2.5">
                SEKDES
            </div>
            <span class="text-xs font-extrabold text-cipetir-emerald dark:text-cipetir-gold uppercase">{{ $pemdesSekdes['title'] }}</span>
            <h3 class="text-base sm:text-lg font-extrabold text-cipetir-dark dark:text-white mt-0.5">{{ $pemdesSekdes['name'] }}</h3>
        </div>

        <div class="w-1 h-8 bg-gray-300 dark:bg-gray-700 mx-auto"></div>

        <!-- Level 3: Kaur, Kasi & Kepala Dusun -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            @foreach($pemdesStaff as $staff)
            <div 
                @click='selectedPerson = @json($staff)'
                class="bg-white dark:bg-gray-800 rounded-2xl p-5 border border-gray-200 dark:border-gray-700 shadow-sm hover:border-cipetir-gold hover:shadow-md cursor-pointer transition text-center group"
            >
                <div class="w-14 h-14 mx-auto rounded-2xl bg-gradient-to-br from-cipetir-green to-cipetir-emerald text-cipetir-gold font-extrabold text-base flex items-center justify-center mb-3 shadow group-hover:scale-105 transition">
                    {{ collect(explode(' ', $staff['name']))->map(fn($w) => substr($w, 0, 1))->take(2)->join('') }}
                </div>
                <span class="inline-block px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-800 text-[10px] font-extrabold uppercase mb-1.5">
                    {{ $staff['group'] }}
                </span>
                <h4 class="text-sm font-extrabold text-cipetir-dark dark:text-white">{{ $staff['name'] }}</h4>
                <p class="text-xs font-bold text-cipetir-emerald dark:text-cipetir-gold mt-1">{{ $staff['title'] }}</p>
            </div>
            @endforeach
        </div>
    </section>

    <!-- TAB 2: LEMBAGA KEMASYARAKATAN DESA -->
    <section x-show="activeTab === 'lembaga'" x-cloak class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-6">
        @foreach($institutions as $inst)
        <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 sm:p-8 border border-gray-200 dark:border-gray-700 shadow-sm">
            <div class="border-b border-gray-100 dark:border-gray-700 pb-4 mb-6">
                <span class="px-3 py-1 rounded-full text-xs font-extrabold bg-cipetir-gold text-cipetir-dark">{{ $inst['institution_type'] }}</span>
                <h2 class="text-xl font-extrabold text-cipetir-dark dark:text-white mt-2">{{ $inst['institution_name'] }}</h2>
                <p class="text-xs sm:text-sm text-gray-600 dark:text-gray-300 mt-1">{{ $inst['desc'] }}</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                @foreach($inst['members'] as $member)
                <div class="p-4 rounded-xl bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 flex items-center gap-3.5">
                    <div class="w-11 h-11 rounded-xl bg-cipetir-green text-cipetir-gold font-extrabold text-sm flex items-center justify-center shrink-0">
                        {{ collect(explode(' ', $member['name']))->map(fn($w) => substr($w, 0, 1))->take(2)->join('') }}
                    </div>
                    <div>
                        <h3 class="text-sm font-extrabold text-cipetir-dark dark:text-white">{{ $member['name'] }}</h3>
                        <p class="text-xs font-bold text-cipetir-emerald dark:text-cipetir-gold">{{ $member['title'] }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endforeach
    </section>

    <!-- Modal Detail Tugas Jabatan -->
    <div x-show="selectedPerson" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/70 backdrop-blur-sm">
        <div @click.away="selectedPerson = null" class="bg-white dark:bg-gray-900 rounded-2xl max-w-md w-full p-6 shadow-2xl border-t-4 border-cipetir-gold">
            <template x-if="selectedPerson">
                <div class="text-center space-y-3">
                    <div class="w-16 h-16 mx-auto rounded-2xl bg-cipetir-green text-cipetir-gold font-black text-xl flex items-center justify-center shadow">
                        DC
                    </div>
                    <h3 class="text-lg font-extrabold text-cipetir-dark dark:text-white" x-text="selectedPerson.name"></h3>
                    <p class="text-sm font-bold text-cipetir-emerald dark:text-cipetir-gold" x-text="selectedPerson.title"></p>
                    <p class="text-xs text-gray-600 dark:text-gray-300 leading-relaxed pt-3 border-t border-gray-100 dark:border-gray-800" x-text="selectedPerson.tugas"></p>
                    <button @click="selectedPerson = null" class="mt-4 w-full py-2.5 rounded-xl bg-cipetir-dark text-white text-xs font-bold">
                        Tutup Detail
                    </button>
                </div>
            </template>
        </div>
    </div>
</div>
@endsection