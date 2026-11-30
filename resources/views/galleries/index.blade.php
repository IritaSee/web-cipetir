@extends('layouts.app')

@section('title', 'Galeri Kegiatan - Desa Cipetir Kab. Sukabumi')

@section('content')
@php
    $galleries = [
        [
            'id' => 1,
            'title' => 'Panen Raya Sayuran Kelompok Tani Mukti',
            'caption' => 'Kegiatan panen bersama hasil pertanian hortikultura warga Desa Cipetir di kawasan kaki Gunung Gede Pangrango.',
            'media_url' => 'https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=1000&q=80',
            'album_category' => 'Pertanian & UMKM',
        ],
        [
            'id' => 2,
            'title' => 'Pengecoran Jalan Lingkungan RW 02',
            'caption' => 'Gotong royong warga dan tim pelaksana kegiatan desa dalam pembangunan rabat beton jalan penghubung Kp. Babakan.',
            'media_url' => 'https://images.unsplash.com/photo-1515162816999-a0c47dc192f7?auto=format&fit=crop&w=1000&q=80',
            'album_category' => 'Pembangunan',
        ],
        [
            'id' => 3,
            'title' => 'Musyawarah Perencanaan Pembangunan Desa',
            'caption' => 'Rapat koordinasi perangkat desa bersama BPD, LPM, dan tokoh masyarakat di Aula Kantor Desa Cipetir.',
            'media_url' => 'https://images.unsplash.com/photo-1517048676732-d65bc937f952?auto=format&fit=crop&w=1000&q=80',
            'album_category' => 'Pemerintahan',
        ],
        [
            'id' => 4,
            'title' => 'Pelayanan Posyandu & Pemeriksaan Balita',
            'caption' => 'Kader Posyandu Melati Desa Cipetir melakukan penimbangan berat badan dan pengukuran tinggi balita secara berkala.',
            'media_url' => 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?auto=format&fit=crop&w=1000&q=80',
            'album_category' => 'Sosial & Kesehatan',
        ],
        [
            'id' => 5,
            'title' => 'Panorama Pagi Wilayah Kadudampit',
            'caption' => 'Suasana asri perbukitan hijau Desa Cipetir di pagi hari yang menjadi daya tarik agrowisata alam.',
            'media_url' => 'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=1000&q=80',
            'album_category' => 'Wisata Alam',
        ],
        [
            'id' => 6,
            'title' => 'Bazar Produk Olahan Lokal UMKM',
            'caption' => 'Pameran aneka olahan pangan lokal dan gula aren semut khas Desa Cipetir.',
            'media_url' => 'https://images.unsplash.com/photo-1509440159596-0249088772ff?auto=format&fit=crop&w=1000&q=80',
            'album_category' => 'Pertanian & UMKM',
        ],
    ];
@endphp

<div x-data="{
    selectedAlbum: 'Semua',
    lightboxItem: null,
    galleries: @js($galleries),
    get albums() {
        return ['Semua', ...new Set(this.galleries.map(g => g.album_category))];
    },
    get filteredGalleries() {
        if (this.selectedAlbum === 'Semua') return this.galleries;
        return this.galleries.filter(g => g.album_category === this.selectedAlbum);
    }
}">
    <!-- Header Banner -->
    <section class="bg-gradient-to-br from-cipetir-dark via-cipetir-green to-cipetir-dark text-white py-12 border-b-4 border-cipetir-gold">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center gap-2 text-xs text-emerald-200 mb-3">
                <a href="{{ route('home') }}" class="hover:text-cipetir-gold">Beranda</a>
                <span>/</span>
                <span class="text-cipetir-goldLight font-bold">Galeri Foto</span>
            </div>
            <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight">Galeri & Dokumentasi Kegiatan</h1>
            <p class="text-sm sm:text-base text-emerald-100 max-w-2xl mt-2 mb-6">
                Arsip foto kegiatan pemerintahan, realisasi pembangunan fisik, kegiatan kemasyarakatan, serta pesona alam Desa Cipetir.
            </p>

            <!-- Filter Album -->
            <div class="flex flex-wrap gap-2">
                <template x-for="album in albums" :key="album">
                    <button 
                        @click="selectedAlbum = album"
                        :class="selectedAlbum === album ? 'bg-cipetir-gold text-cipetir-dark font-extrabold' : 'bg-cipetir-dark/60 text-gray-200 hover:bg-cipetir-dark font-semibold'"
                        class="px-4 py-2 rounded-xl text-xs sm:text-sm transition"
                        x-text="album"
                    ></button>
                </template>
            </div>
        </div>
    </section>

    <!-- Grid Galeri -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <template x-for="item in filteredGalleries" :key="item.id">
                <div 
                    @click="lightboxItem = item"
                    class="group relative bg-gray-900 rounded-2xl overflow-hidden shadow-sm hover:shadow-xl cursor-pointer border-2 border-transparent hover:border-cipetir-gold aspect-[4/3] transition"
                >
                    <img :src="item.media_url" :alt="item.title" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/30 to-transparent flex flex-col justify-end p-5">
                        <span class="self-start px-2.5 py-1 rounded-md bg-cipetir-gold text-cipetir-dark text-[11px] font-extrabold mb-2" x-text="item.album_category"></span>
                        <h2 class="text-base font-extrabold text-white group-hover:text-cipetir-goldLight transition" x-text="item.title"></h2>
                        <p class="text-xs text-gray-300 line-clamp-1 mt-1" x-text="item.caption"></p>
                    </div>
                </div>
            </template>
        </div>
    </section>

    <!-- Lightbox Modal -->
    <div x-show="lightboxItem" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/85 backdrop-blur-sm">
        <div @click.away="lightboxItem = null" class="bg-cipetir-dark text-white rounded-2xl max-w-3xl w-full overflow-hidden shadow-2xl border-2 border-cipetir-gold">
            <template x-if="lightboxItem">
                <div>
                    <div class="relative bg-black max-h-[70vh] flex items-center justify-center">
                        <img :src="lightboxItem.media_url" :alt="lightboxItem.title" class="max-h-[70vh] w-auto object-contain">
                        <button @click="lightboxItem = null" class="absolute top-4 right-4 bg-black/80 text-white px-3 py-1.5 rounded-full text-xs font-bold hover:bg-cipetir-gold hover:text-cipetir-dark transition">
                            Tutup &times;
                        </button>
                    </div>
                    <div class="p-6">
                        <span class="text-xs font-extrabold text-cipetir-gold uppercase" x-text="lightboxItem.album_category"></span>
                        <h3 class="text-lg font-extrabold text-white mt-1" x-text="lightboxItem.title"></h3>
                        <p class="text-xs sm:text-sm text-gray-300 mt-2 leading-relaxed" x-text="lightboxItem.caption"></p>
                    </div>
                </div>
            </template>
        </div>
    </div>
</div>
@endsection