@extends('layouts.admin')

@section('title', 'Identitas Desa - Superadmin')
@section('page_title', 'Identitas & Kontak Resmi Desa')

@section('content')
<div class="bg-white rounded-2xl p-6 border border-gray-200 shadow-sm">
    <form action="{{ route('admin.infos.update') }}" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
        @csrf @method('PUT')
        <div class="md:col-span-2">
            <label class="block font-bold mb-1">Alamat Kantor Desa *</label>
            <input type="text" name="address" value="{{ $info?->address }}" required class="w-full px-3 py-2 rounded-lg border border-gray-300">
        </div>
        <div>
            <label class="block font-bold mb-1">Telepon *</label>
            <input type="text" name="phone" value="{{ $info?->phone }}" required class="w-full px-3 py-2 rounded-lg border border-gray-300">
        </div>
        <div>
            <label class="block font-bold mb-1">WhatsApp Pelayanan *</label>
            <input type="text" name="whatsapp" value="{{ $info?->whatsapp }}" required class="w-full px-3 py-2 rounded-lg border border-gray-300">
        </div>
        <div>
            <label class="block font-bold mb-1">Email Resmi *</label>
            <input type="email" name="mail" value="{{ $info?->mail }}" required class="w-full px-3 py-2 rounded-lg border border-gray-300">
        </div>
        <div>
            <label class="block font-bold mb-1">Jam Operasional</label>
            <input type="text" name="work_hours_weekday" value="{{ $info?->work_hours['weekday'] ?? '' }}" class="w-full px-3 py-2 rounded-lg border border-gray-300">
        </div>
        <div>
            <label class="block font-bold mb-1">URL Instagram</label>
            <input type="text" name="instagram" value="{{ $info?->socials['instagram'] ?? '' }}" class="w-full px-3 py-2 rounded-lg border border-gray-300">
        </div>
        <div>
            <label class="block font-bold mb-1">URL Facebook</label>
            <input type="text" name="facebook" value="{{ $info?->socials['facebook'] ?? '' }}" class="w-full px-3 py-2 rounded-lg border border-gray-300">
        </div>
        <div class="md:col-span-2 text-right">
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-cipetir-green text-white font-bold">Simpan Identitas Desa</button>
        </div>
    </form>
</div>
@endsection
