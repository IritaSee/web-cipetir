@extends('layouts.app')

@section('title', 'Lapak & Potensi Desa - Desa Cipetir Kab. Sukabumi')

@section('content')

<div x-data="{
    selectedSector: 'Semua',
    searchQuery: '',
    potentials: @js($potentials),
    get sectors() {
        return ['Semua', ...new Set(this.potentials.map(p => p.sector))];
    },
    get filteredPotentials() {
        return this.potentials.filter(p => {
            const matchSector = this.selectedSector === 'Semua' || p.sector === this.selectedSector;
            const matchQuery = this.searchQuery.trim() === '' || 
                p.title.toLowerCase().includes(this.searchQuery.toLowerCase()) ||
                p.owner_or_manager.toLowerCase().includes(this.searchQuery.toLowerCase());
            return matchSector && matchQuery;
        });
    }
}">
    <!-- Header Banner -->
    <section class="bg-gradient-to-br from-cipetir-green via-cipetir-green to-cipetir-dark text-white py-12 border-b-4 border-cipetir-gold">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center gap-2 text-xs text-emerald-200 mb-3">
                <a href="{{ route('home') }}" class="hover:text-cipetir-gold">Beranda</a>
                <span>/</span>
                <span class="text-cipetir-goldLight font-bold">Lapak & Potensi Desa</span>
            </div>
            <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight">Lapak & Potensi Unggulan Desa</h1>
            <p class="text-sm sm:text-base text-emerald-100 max-w-2xl mt-2 mb-6">
                Pasar digital produk olahan UMKM warga, hasil pertanian segar, serta destinasi agrowisata Desa Cipetir. Pesan langsung ke pengelola melalui WhatsApp.
            </p>

            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <!-- Filter Sektor -->
                <div class="flex flex-wrap gap-2">
                    <template x-for="sector in sectors" :key="sector">
                        <button 
                            @click="selectedSector = sector"
                            :class="selectedSector === sector ? 'bg-cipetir-gold text-cipetir-dark font-extrabold shadow' : 'bg-cipetir-dark/60 text-gray-200 hover:bg-cipetir-dark font-semibold'"
                            class="px-4 py-2 rounded-xl text-xs sm:text-sm transition"
                            x-text="sector"
                        ></button>
                    </template>
                </div>

                <!-- Cari Produk / Potensi -->
                <div class="w-full md:w-72">
                    <input 
                        type="text" 
                        x-model="searchQuery" 
                        placeholder="Cari produk atau pengelola..." 
                        class="w-full px-4 py-2.5 rounded-xl bg-white text-cipetir-dark text-xs font-semibold outline-none focus:ring-2 focus:ring-cipetir-gold"
                    >
                </div>
            </div>
        </div>
    </section>

    <!-- Katalog Lapak & Potensi -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <template x-for="item in filteredPotentials" :key="item.id">
                <div class="bg-white dark:bg-gray-800 rounded-2xl overflow-hidden border border-gray-200 dark:border-gray-700 shadow-sm hover:border-cipetir-gold hover:shadow-lg transition flex flex-col justify-between">
                    <div>
                        <div class="relative h-52 bg-gray-900">
                            <img :src="item.thumbnail_url" :alt="item.title" class="w-full h-full object-cover">
                            <div class="absolute top-3 left-3 flex gap-2">
                                <span class="px-3 py-1 rounded-lg bg-cipetir-gold text-cipetir-dark text-[11px] font-extrabold shadow" x-text="item.sector"></span>
                                <template x-if="item.is_featured">
                                    <span class="px-3 py-1 rounded-lg bg-cipetir-dark/90 text-cipetir-goldLight text-[11px] font-bold">Unggulan</span>
                                </template>
                            </div>
                        </div>

                        <div class="p-6">
                            <span class="text-xs font-black text-cipetir-emerald dark:text-cipetir-gold" x-text="item.price_label"></span>
                            <h2 class="text-base sm:text-lg font-extrabold text-cipetir-dark dark:text-white mt-1 mb-2" x-text="item.title"></h2>
                            <p class="text-xs sm:text-sm text-gray-600 dark:text-gray-300 leading-relaxed mb-4" x-text="item.description"></p>

                            <div class="space-y-1 text-xs text-gray-500 pt-3 border-t border-gray-100 dark:border-gray-700">
                                <p>Pengelola: <strong class="text-cipetir-dark dark:text-white" x-text="item.owner_or_manager"></strong></p>
                                <p>Lokasi: <strong class="text-cipetir-dark dark:text-white" x-text="item.location_address"></strong></p>
                            </div>
                        </div>
                    </div>

                    <div class="px-6 pb-6">
                        <a 
                            :href="'https://wa.me/' + item.contact_phone + '?text=' + encodeURIComponent('Halo ' + item.owner_or_manager + ', saya tertarik memesan/menanyakan: ' + item.title)" 
                            target="_blank"
                            class="inline-flex items-center justify-center gap-2 w-full bg-cipetir-green hover:bg-cipetir-emerald text-white font-extrabold text-xs py-3 px-4 rounded-xl shadow transition"
                        >
                            <span>Pesan / Hubungi via WhatsApp</span>
                        </a>
                    </div>
                </div>
            </template>
        </div>
    </section>
</div>
@endsection