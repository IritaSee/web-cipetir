@extends('layouts.app')

@section('title', 'Potensi Unggulan Desa - Desa Cipetir Kabupaten Sukabumi')

@section('content')
@php
    // Dummy data disesuaikan dengan tabel 'potentials' pada ERD
    $potentials = [
        [
            'id' => 1,
            'sector' => 'Pertanian',
            'title' => 'Sentra Sayuran Dataran Tinggi & Hortikultura',
            'description' => 'Budidaya komoditas cabai merah keriting, tomat, buncis, dan sawi hijau segar yang dipanen langsung dari lahan pertanian subur kaki Gunung Gede.',
            'owner_or_manager' => 'Kelompok Tani Mukti Cipetir',
            'contact_phone' => '6281234567801',
            'location_address' => 'Kedusunan Cipetir Wetan, RW 03',
            'thumbnail_url' => 'https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=900&q=80',
            'is_featured' => true,
        ],
        [
            'id' => 2,
            'sector' => 'UMKM',
            'title' => 'Gula Aren Semut & Olahan Keripik Singkong Rempah',
            'description' => 'Produk olahan nira aren murni tanpa pengawet dalam bentuk cetak maupun gula semut kemasan, serta aneka keripik gurih produksi ibu-ibu PKK.',
            'owner_or_manager' => 'UMKM Barokah Cipetir',
            'contact_phone' => '6281234567802',
            'location_address' => 'Kampung Babakan, RT 02/RW 01',
            'thumbnail_url' => 'https://images.unsplash.com/photo-1509440159596-0249088772ff?auto=format&fit=crop&w=900&q=80',
            'is_featured' => true,
        ],
        [
            'id' => 3,
            'sector' => 'Wisata',
            'title' => 'Agrowisata Petik Sayur & Panorama Lereng Kadudampit',
            'description' => 'Destinasi wisata edukasi keluarga dengan pemandangan hamparan terasering hijau, udara pegunungan sejuk, dan area berkemah akhir pekan.',
            'owner_or_manager' => 'BUMDes Cipetir Mandiri',
            'contact_phone' => '6281234567803',
            'location_address' => 'Area Perbukitan Cipetir Kulon',
            'thumbnail_url' => 'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=900&q=80',
            'is_featured' => true,
        ],
        [
            'id' => 4,
            'sector' => 'Peternakan',
            'title' => 'Peternakan Domba Garut & Pengolahan Pupuk Organik',
            'description' => 'Pembibitan ternak domba terpadu yang terintegrasi dengan pengolahan limbah organik menjadi pupuk kompos untuk kebutuhan petani lokal.',
            'owner_or_manager' => 'Koperasi Ternak Harapan Jaya',
            'contact_phone' => '6281234567804',
            'location_address' => 'Kampung Pasirangin, RW 04',
            'thumbnail_url' => 'https://images.unsplash.com/photo-1484557985045-edf25e08da73?auto=format&fit=crop&w=900&q=80',
            'is_featured' => false,
        ],
    ];
@endphp

<div x-data="{
    selectedSector: 'Semua',
    potentials: @js($potentials),
    get sectors() {
        return ['Semua', ...new Set(this.potentials.map(p => p.sector))];
    },
    get filteredPotentials() {
        if (this.selectedSector === 'Semua') return this.potentials;
        return this.potentials.filter(p => p.sector === this.selectedSector);
    }
}">
    <!-- Header Banner -->
    <section class="bg-cipetir-green text-white py-14 border-b-4 border-cipetir-gold">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <span class="text-xs font-bold uppercase tracking-wider text-cipetir-goldLight">Ekonomi Kreatif & Sumber Daya Alam</span>
            <h1 class="text-3xl sm:text-4xl font-extrabold mt-2 mb-3">Potensi Unggulan Desa Cipetir</h1>
            <p class="text-emerald-100 max-w-2xl text-sm sm:text-base mb-8">
                Direktori produk UMKM lokal, hasil pertanian, peternakan, serta destinasi wisata alam yang dikelola masyarakat Desa Cipetir.
            </p>

            <!-- Filter Kategori Sektor -->
            <div class="flex flex-wrap gap-2">
                <template x-for="sector in sectors" :key="sector">
                    <button 
                        @click="selectedSector = sector"
                        :class="selectedSector === sector ? 'bg-cipetir-gold text-cipetir-dark font-extrabold shadow' : 'bg-cipetir-dark/50 text-gray-200 hover:bg-cipetir-dark font-semibold'"
                        class="px-4 py-2 rounded-xl text-xs sm:text-sm transition"
                        x-text="sector"
                    ></button>
                </template>
            </div>
        </div>
    </section>

    <!-- Katalog Potensi -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <template x-for="item in filteredPotentials" :key="item.id">
                <div class="bg-white rounded-2xl overflow-hidden border border-gray-200 shadow-sm hover:shadow-lg transition flex flex-col justify-between">
                    <div>
                        <div class="relative h-56 bg-gray-900">
                            <img :src="item.thumbnail_url" :alt="item.title" class="w-full h-full object-cover">
                            <div class="absolute top-3 left-3 flex gap-2">
                                <span class="px-3 py-1 rounded-lg bg-cipetir-gold text-cipetir-dark text-xs font-extrabold shadow" x-text="item.sector"></span>
                                <template x-if="item.is_featured">
                                    <span class="px-3 py-1 rounded-lg bg-cipetir-dark/90 text-cipetir-goldLight text-xs font-bold">Unggulan</span>
                                </template>
                            </div>
                        </div>

                        <div class="p-6">
                            <h2 class="text-xl font-extrabold text-cipetir-dark mb-2" x-text="item.title"></h2>
                            <p class="text-sm text-gray-600 leading-relaxed mb-5" x-text="item.description"></p>

                            <div class="space-y-1.5 text-xs text-gray-500 pt-4 border-t border-gray-100">
                                <p>Pengelola: <strong class="text-cipetir-dark" x-text="item.owner_or_manager"></strong></p>
                                <p>Lokasi: <strong class="text-cipetir-dark" x-text="item.location_address"></strong></p>
                            </div>
                        </div>
                    </div>

                    <div class="px-6 pb-6">
                        <a 
                            :href="'https://wa.me/' + item.contact_phone + '?text=' + encodeURIComponent('Halo, saya tertarik dengan informasi potensi desa: ' + item.title)" 
                            target="_blank"
                            class="inline-flex items-center justify-center gap-2 w-full bg-cipetir-green hover:bg-cipetir-emerald text-white font-bold text-xs py-3 px-4 rounded-xl transition"
                        >
                            <span>Hubungi Pengelola via WhatsApp</span>
                        </a>
                    </div>
                </div>
            </template>
        </div>
    </section>
</div>
@endsection