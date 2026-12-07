@extends('layouts.admin')

@section('title', 'Manajemen Admin & Izin - Superadmin')
@section('page_title', 'Manajemen Akun Admin & Hak Akses Modul')

@section('content')
<div class="bg-white rounded-2xl p-6 border border-gray-200 shadow-sm">
    <h2 class="text-sm font-extrabold mb-4">Buat Akun Admin Baru</h2>
    <form action="{{ route('admin.users.store') }}" method="POST" class="space-y-4 text-xs">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <input type="text" name="username" placeholder="Username *" required class="px-3 py-2 rounded-lg border border-gray-300">
            <input type="email" name="email" placeholder="Email *" required class="px-3 py-2 rounded-lg border border-gray-300">
            <input type="password" name="password" placeholder="Kata Sandi (min. 6 karakter) *" required class="px-3 py-2 rounded-lg border border-gray-300">
        </div>
        <div>
            <p class="font-bold mb-2">Pilih Modul yang Diizinkan:</p>
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-2">
                @foreach($permissions as $perm)
                <label class="flex items-center gap-2 p-2 rounded-lg border border-gray-200 bg-gray-50 cursor-pointer">
                    <input type="checkbox" name="permissions[]" value="{{ $perm->id }}">
                    <span class="font-semibold">{{ $perm->name }}</span>
                </label>
                @endforeach
            </div>
        </div>
        <div class="text-right">
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-cipetir-green text-white font-bold">Buat Akun Admin</button>
        </div>
    </form>
</div>

<div class="space-y-4">
    @foreach($users as $user)
    <div class="bg-white rounded-2xl p-6 border border-gray-200 shadow-sm text-xs space-y-3">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <div>
                <span class="text-sm font-extrabold">{{ $user->username }}</span>
                <span class="text-gray-500 ml-2">({{ $user->email }})</span>
                @if($user->is_superadmin)
                    <span class="ml-2 px-2 py-0.5 rounded bg-cipetir-gold text-cipetir-dark font-bold">SUPERADMIN</span>
                @endif
            </div>
            @if(!$user->is_superadmin)
            <form action="{{ route('admin.users.destroy', $user) }}" method="POST" onsubmit="return confirm('Hapus akun {{ $user->username }}?')">
                @csrf @method('DELETE')
                <button class="text-red-600 font-bold hover:underline">Hapus Akun</button>
            </form>
            @endif
        </div>

        @if(!$user->is_superadmin)
        <form action="{{ route('admin.users.permissions.update', $user) }}" method="POST" class="space-y-3 pt-3 border-t border-gray-100">
            @csrf @method('PUT')
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-2">
                @foreach($permissions as $perm)
                <label class="flex items-center gap-2 p-2 rounded-lg border border-gray-200 cursor-pointer">
                    <input type="checkbox" name="permissions[]" value="{{ $perm->id }}" @checked($user->permissions->contains('id', $perm->id))>
                    <span>{{ $perm->name }}</span>
                </label>
                @endforeach
            </div>
            <button type="submit" class="px-4 py-2 rounded-lg bg-cipetir-dark text-white font-bold">Simpan Hak Akses</button>
        </form>
        @endif
    </div>
    @endforeach
</div>
@endsection
