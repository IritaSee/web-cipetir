@extends('layouts.admin')

@section('title', 'Pengaduan Warga - Admin Desa Cipetir')
@section('page_title', 'Tindak Lanjut Pengaduan Warga')

@section('content')
<div class="space-y-4">
    @foreach($complaints as $complaint)
    <div class="bg-white rounded-2xl p-6 border border-gray-200 shadow-sm text-xs space-y-3">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <div>
                <span class="px-2.5 py-0.5 rounded bg-cipetir-gold text-cipetir-dark font-mono font-bold">{{ $complaint->ticket_code }}</span>
                <span class="ml-2 font-bold text-cipetir-emerald">{{ $complaint->category }}</span>
            </div>
            <span class="text-gray-500">Pelapor: <strong>{{ $complaint->sender_name }}</strong> ({{ $complaint->sender_phone }})</span>
        </div>
        <h3 class="text-sm font-extrabold">{{ $complaint->subject }}</h3>
        <p class="text-gray-600">{{ $complaint->message }}</p>

        <form action="{{ route('admin.complaints.update', $complaint) }}" method="POST" class="grid grid-cols-1 md:grid-cols-4 gap-3 pt-3 border-t border-gray-100">
            @csrf @method('PUT')
            <select name="status" class="px-3 py-2 rounded-lg border border-gray-300 font-bold">
                @foreach(['Menunggu Verifikasi', 'Diproses', 'Selesai', 'Ditolak'] as $status)
                    <option value="{{ $status }}" @selected($complaint->status === $status)>{{ $status }}</option>
                @endforeach
            </select>
            <input type="text" name="admin_response" value="{{ $complaint->admin_response }}" placeholder="Tanggapan resmi perangkat desa..." class="px-3 py-2 rounded-lg border border-gray-300 md:col-span-2">
            <button type="submit" class="px-4 py-2 rounded-lg bg-cipetir-green text-white font-bold">Simpan Tanggapan</button>
        </form>
    </div>
    @endforeach
</div>
@endsection
