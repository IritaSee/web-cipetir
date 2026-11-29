@extends('layouts.app')

@section('title', 'Struktur Kelembagaan - Desa Cipetir Kabupaten Sukabumi')

@section('content')
@php
    // Dummy data disesuaikan dengan tabel 'structures' pada ERD
    $pemdesTop = [
        'name' => 'H. Endang Suryana, S.IP.',
        'title' => 'Kepala Desa Cipetir',
        'institution_name' => 'Pemerintah Desa Cipetir',
        'nip' => 'Periode 2024 - 2032',
    ];

    $pemdesSekdes = [
        'name' => 'Deden Kurniawan, S.Pd.',
        'title' => 'Sekretaris Desa (Sekdes)',
        'institution_name' => 'Sekretariat Desa',
    ];

    $pemdesStaff = [
        ['name' => 'Siti Aminah, A.Md.', 'title' => 'Kaur Keuangan', 'group' => 'Kepala Urusan'],
        ['name' => 'Rizki Ramadhan', 'title' => 'Kaur Tata Usaha & Umum', 'group' => 'Kepala Urusan'],
        ['name' => 'Asep Hidayatullah', 'title' => 'Kaur Perencanaan', 'group' => 'Kepala Urusan'],
        ['name' => 'Ujang Supriatna', 'title' => 'Kasi Pemerintahan', 'group' => 'Kepala Seksi'],
        ['name' => 'Cecep Firmansyah', 'title' => 'Kasi Kesejahteraan & Pembangunan', 'group' => 'Kepala Seksi'],
        ['name' => 'Neng Lilis Suryani', 'title' => 'Kasi Pelayanan', 'group' => 'Kepala Seksi'],
        ['name' => 'Usep Saepudin', 'title' => 'Kepala Dusun I (Cipetir Kulon)', 'group' => 'Kewilayahan'],
        ['name' => 'Maman Abdurrahman', 'title' => 'Kepala Dusun II (Cipetir Wetan)', 'group' => 'Kewilayahan'],
    ];

    $institutions = [
        [
            'institution_type' => 'BPD',
            'institution_name' => 'Badan Permusyawaratan Desa (BPD)',
            'desc' => 'Lembaga perwujudan demokrasi dalam penyelenggaraan pemerintahan desa dan penyalur aspirasi masyarakat.',
            'members' => [
                ['name' => 'Drs. H. Ahmad Fauzi', 'title' => 'Ketua BPD'],
                ['name' => 'Yayan Mulyana', 'title' => 'Wakil Ketua BPD'],
                ['name' => 'Rina Marlina, S.E.', 'title' => 'Sekretaris BPD'],
            ]
        ],
        [
            'institution_type' => 'LPM',
            'institution_name' => 'Lembaga Pemberdayaan Masyarakat (LPM)',
            'desc' => 'Mitra pemerintah desa dalam menampung dan mewujudkan aspirasi serta kebutuhan masyarakat di bidang pembangunan.',
            'members' => [
                ['name' => 'H. Tatang Suhendra', 'title' => 'Ketua LPM'],
                ['name' => 'Dodi Setiawan', 'title' => 'Sekretaris LPM'],
                ['name' => 'Hj. Ai Rohaeti', 'title' => 'Bendahara LPM'],
            ]
        ],
        [
            'institution_type' => 'Karang Taruna',
            'institution_name' => 'Karang Taruna Tunas Cipetir',
            'desc' => 'Organisasi kepemudaan desa yang bergerak di bidang sosial, olahraga, lingkungan, dan ekonomi kreatif.',
            'members' => [
                ['name' => 'Ilham Nugraha', 'title' => 'Ketua Karang Taruna'],
                ['name' => 'Fajar Sidik', 'title' => 'Wakil Ketua'],
                ['name' => 'Wulan Sari', 'title' => 'Sekretaris'],
            ]
        ],
    ];
@endphp

<div x-data="{ activeTab: 'pemdes' }">
    <!-- Header Banner -->
    <section class="bg-cipetir-dark text-white py-14 border-b-4 border-cipetir-gold">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <span class="text-xs font-bold uppercase tracking-wider text-cipetir-gold">Tata Kelola Pemerintahan</span>
            <h1 class="text-3xl sm:text-4xl font-extrabold mt-2 mb-3">Struktur Organisasi & Kelembagaan</h1>
            <p class="text-gray-300 max-w-2xl text-sm sm:text-base mb-8">
                Susunan perangkat Pemerintah Desa Cipetir beserta jajaran pengurus lembaga mitra desa (BPD, LPM, dan Karang Taruna).
            </p>

            <!-- Tab Switcher -->
            <div class="inline-flex bg-gray-900 p-1.5 rounded-xl border border-gray-800">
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

    <!-- TAB 1: STRUKTUR PEMERINTAH DESA (Hierarchical Tree) -->
    <section x-show="activeTab === 'pemdes'" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
        <!-- Level 1: Kepala Desa -->
        <div class="max-w-md mx-auto bg-cipetir-green text-white rounded-2xl p-6 text-center shadow-xl border-b-4 border-cipetir-gold">
            <div class="w-20 h-20 mx-auto rounded-full bg-cipetir-gold text-cipetir-dark font-extrabold text-2xl flex items-center justify-center mb-4 shadow-md">
                KADES
            </div>
            <span class="px-3 py-1 rounded-full bg-black/30 text-cipetir-goldLight text-xs font-bold">{{ $pemdesTop['title'] }}</span>
            <h2 class="text-xl font-extrabold mt-2">{{ $pemdesTop['name'] }}</h2>
            <p class="text-xs text-emerald-200 mt-1">{{ $pemdesTop['nip'] }}</p>
        </div>

        <!-- Garis Penghubung Vertikal -->
        <div class="w-1 h-8 bg-cipetir-gold mx-auto"></div>

        <!-- Level 2: Sekretaris Desa -->
        <div class="max-w-sm mx-auto bg-white rounded-2xl p-5 text-center border-2 border-cipetir-emerald shadow-md">
            <div class="w-14 h-14 mx-auto rounded-full bg-emerald-100 text-cipetir-green font-extrabold text-sm flex items-center justify-center mb-3">
                SEKDES
            </div>
            <span class="text-xs font-bold text-cipetir-emerald uppercase">{{ $pemdesSekdes['title'] }}</span>
            <h3 class="text-lg font-extrabold text-cipetir-dark mt-0.5">{{ $pemdesSekdes['name'] }}</h3>
        </div>

        <!-- Garis Penghubung Vertikal -->
        <div class="w-1 h-8 bg-gray-300 mx-auto"></div>

        <!-- Level 3: Kaur, Kasi & Kepala Dusun -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            @foreach($pemdesStaff as $staff)
            <div class="bg-white rounded-2xl p-5 border border-gray-200 shadow-sm hover:border-cipetir-gold transition text-center">
                <div class="w-12 h-12 mx-auto rounded-full bg-gray-100 text-cipetir-dark font-bold text-sm flex items-center justify-center mb-3">
                    {{ collect(explode(' ', $staff['name']))->map(fn($w) => substr($w, 0, 1))->take(2)->join('') }}
                </div>
                <span class="inline-block px-2.5 py-0.5 rounded bg-amber-50 text-amber-800 text-[11px] font-bold mb-1.5">
                    {{ $staff['group'] }}
                </span>
                <h4 class="text-sm font-extrabold text-cipetir-dark">{{ $staff['name'] }}</h4>
                <p class="text-xs text-gray-500 mt-1">{{ $staff['title'] }}</p>
            </div>
            @endforeach
        </div>
    </section>

    <!-- TAB 2: LEMBAGA KEMASYARAKATAN DESA -->
    <section x-show="activeTab === 'lembaga'" x-cloak class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 space-y-8">
        @foreach($institutions as $inst)
        <div class="bg-white rounded-2xl p-6 sm:p-8 border border-gray-200 shadow-sm">
            <div class="border-b border-gray-100 pb-4 mb-6">
                <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-cipetir-green">{{ $inst['institution_type'] }}</span>
                <h2 class="text-xl font-extrabold text-cipetir-dark mt-2">{{ $inst['institution_name'] }}</h2>
                <p class="text-sm text-gray-600 mt-1">{{ $inst['desc'] }}</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                @foreach($inst['members'] as $member)
                <div class="p-4 rounded-xl bg-gray-50 border border-gray-200/80 flex items-center gap-3.5">
                    <div class="w-11 h-11 rounded-xl bg-cipetir-dark text-cipetir-gold font-extrabold text-sm flex items-center justify-center shrink-0">
                        {{ collect(explode(' ', $member['name']))->map(fn($w) => substr($w, 0, 1))->take(2)->join('') }}
                    </div>
                    <div>
                        <h3 class="text-sm font-extrabold text-cipetir-dark">{{ $member['name'] }}</h3>
                        <p class="text-xs font-semibold text-cipetir-emerald">{{ $member['title'] }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endforeach
    </section>
</div>
@endsection