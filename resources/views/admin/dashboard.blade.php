@extends('layouts.admin')

@section('title', 'Dashboard Admin - Desa Cipetir')
@section('page_title', 'Ringkasan Portal Desa')

@section('content')
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
    <div class="bg-white rounded-2xl p-5 border border-gray-200 shadow-sm">
        <p class="text-xs font-bold text-gray-500 uppercase">Berita &amp; Halaman</p>
        <p class="text-3xl font-black text-cipetir-green mt-2">{{ $summary['pages'] }}</p>
    </div>
    <div class="bg-white rounded-2xl p-5 border border-gray-200 shadow-sm">
        <p class="text-xs font-bold text-gray-500 uppercase">Layanan Surat</p>
        <p class="text-3xl font-black text-cipetir-dark mt-2">{{ $summary['services'] }}</p>
    </div>
    <div class="bg-white rounded-2xl p-5 border border-gray-200 shadow-sm">
        <p class="text-xs font-bold text-gray-500 uppercase">Potensi &amp; Lapak</p>
        <p class="text-3xl font-black text-cipetir-emerald mt-2">{{ $summary['potentials'] }}</p>
    </div>
    <div class="bg-white rounded-2xl p-5 border border-gray-200 shadow-sm">
        <p class="text-xs font-bold text-gray-500 uppercase">Pengaduan Menunggu</p>
        <p class="text-3xl font-black text-amber-600 mt-2">{{ $summary['complaints_pending'] }} <span class="text-xs font-semibold text-gray-400">/ {{ $summary['complaints_total'] }}</span></p>
    </div>
</div>

<div class="bg-white rounded-2xl p-6 border border-gray-200 shadow-sm">
    <h2 class="text-sm font-extrabold text-cipetir-dark mb-2">Selamat Datang, {{ auth()->user()->username }}</h2>
    <p class="text-xs text-gray-600">
        Gunakan menu di sisi kiri untuk mengelola konten yang diizinkan untuk akun Anda.
        @if(auth()->user()->is_superadmin)
            Sebagai <strong>Superadmin</strong>, Anda dapat mengatur hak akses tiap admin pada menu <em>Manajemen Admin &amp; Izin</em>.
        @endif
    </p>
</div>
@endsection
