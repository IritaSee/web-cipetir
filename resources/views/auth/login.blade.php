@extends('layouts.app')

@section('title', 'Login Portal Perangkat Desa - Desa Cipetir Kab. Sukabumi')

@section('content')
<section class="min-h-[75vh] flex items-center justify-center px-4 py-14 bg-gray-100/80 dark:bg-gray-900">
    <div class="max-w-md w-full bg-white dark:bg-gray-800 rounded-2xl shadow-xl border-t-4 border-cipetir-gold overflow-hidden">
        <div class="bg-cipetir-green text-white p-6 text-center">
            <div class="w-14 h-14 mx-auto rounded-2xl bg-cipetir-gold text-cipetir-dark font-black text-xl flex flex-col items-center justify-center shadow-md mb-3">
                <span>DC</span>
            </div>
            <h1 class="text-xl font-extrabold tracking-tight">LOGIN PORTAL ADMIN</h1>
            <p class="text-xs text-emerald-100 mt-1">Sistem Informasi Manajemen Pemerintah Desa Cipetir</p>
        </div>

        <form action="{{ route('login.attempt') }}" method="POST" class="p-6 sm:p-8 space-y-5">
            @csrf
            @if ($errors->any())
                <div class="p-3 rounded-xl bg-red-50 border border-red-200 text-xs text-red-700 font-semibold">
                    {{ $errors->first() }}
                </div>
            @endif
            <div>
                <label class="block text-xs font-extrabold uppercase text-gray-600 dark:text-gray-300 mb-1.5">Username / Email Perangkat</label>
                <input 
                    type="text" 
                    name="email" 
                    value="{{ old('email') }}"
                    required 
                    placeholder="admin@cipetir-sukabumi.desa.id" 
                    class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-gray-700 dark:bg-gray-900 text-sm outline-none focus:border-cipetir-green"
                >
            </div>

            <div>
                <label class="block text-xs font-extrabold uppercase text-gray-600 dark:text-gray-300 mb-1.5">Kata Sandi</label>
                <input 
                    type="password" 
                    name="password" 
                    required 
                    placeholder="••••••••" 
                    class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-gray-700 dark:bg-gray-900 text-sm outline-none focus:border-cipetir-green"
                >
            </div>

            <div class="flex items-center justify-between text-xs">
                <label class="inline-flex items-center gap-2 text-gray-600 dark:text-gray-400 font-semibold cursor-pointer">
                    <input type="checkbox" name="remember" class="rounded text-cipetir-green focus:ring-cipetir-green">
                    <span>Ingat sesi masuk</span>
                </label>
                <a href="{{ route('home') }}" class="font-bold text-cipetir-emerald dark:text-cipetir-gold hover:underline">
                    &larr; Kembali ke Beranda
                </a>
            </div>

            <button type="submit" class="w-full bg-cipetir-dark hover:bg-cipetir-green text-cipetir-gold hover:text-white font-extrabold text-sm py-3.5 rounded-xl shadow-md transition">
                Masuk ke Dashboard Desa
            </button>
        </form>
    </div>
</section>
@endsection